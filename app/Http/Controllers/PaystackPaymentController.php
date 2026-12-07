<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Concerns\ResolvesPaymentAccess;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\PaymentNotificationService;
use App\Services\PaystackService;
use App\Services\TransactionRecorder;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PaystackPaymentController extends Controller
{
    use ResolvesPaymentAccess;

    /** Roles allowed to pay through Paystack. */
    private const ALLOWED_ROLES = ['admin', 'accountant', 'parent'];

    public function __construct(
        private readonly PaystackService $paystack,
        private readonly TransactionRecorder $recorder
    ) {}

    /**
     * Create a pending payment for an invoice and send the payer to Paystack.
     * The amount is always checked against the invoice on the server.
     */
    public function initialize(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'invoice_id' => ['required', 'integer', 'exists:invoices,id'],
            'amount' => ['nullable', 'numeric', 'min:1'],
        ]);

        $user = $request->user();
        $invoice = Invoice::with('student')->findOrFail($validated['invoice_id']);

        abort_unless($this->canPay($user, $invoice), 403, 'You cannot pay this invoice.');

        $balance = $this->outstandingBalance($invoice);

        if ($balance <= 0) {
            return back()->with('error', 'This invoice has no outstanding balance.');
        }

        $amount = isset($validated['amount']) && $validated['amount'] !== ''
            ? round((float) $validated['amount'], 2)
            : $balance;

        if ($amount > $balance) {
            throw ValidationException::withMessages([
                'amount' => 'The amount is more than the outstanding balance of '.number_format($balance, 2).'.',
            ]);
        }

        $email = trim((string) ($user->email ?? '')) ?: (string) config('services.paystack.merchant_email');

        if ($email === '') {
            return back()->with('error', 'An email address is required to pay online.');
        }

        $payment = new Payment;
        $payment->forceFill([
            'student_id' => $invoice->student_id,
            'paid_by_user_id' => $user->getAuthIdentifier(),
            'invoice_id' => $invoice->id,
            'reference' => $this->newReference(),
            'amount' => $amount,
            'payment_method' => PaymentMethod::Paystack,
            'status' => PaymentStatus::Pending,
            'payment_date' => now(),
            'description' => 'Online payment for invoice #'.($invoice->invoice_number ?? $invoice->id),
            'gateway' => 'paystack',
        ])->save();

        try {
            $data = $this->paystack->initialize(
                $email,
                $this->toKobo($amount),
                $payment->reference,
                route('payments.paystack.callback'),
                [
                    'payment_id' => $payment->id,
                    'invoice_id' => $invoice->id,
                    'student_id' => $invoice->student_id,
                    'paid_by' => $user->getAuthIdentifier(),
                ]
            );
        } catch (RuntimeException $e) {
            $payment->forceFill([
                'status' => PaymentStatus::Failed,
                'gateway_response' => $e->getMessage(),
            ])->save();

            return back()->with('error', $e->getMessage());
        }

        return redirect()->away($data['authorization_url']);
    }

    /**
     * Paystack sends the payer back here. Never trust the URL:
     * the result is confirmed with Paystack before anything is saved.
     */
    public function callback(Request $request): RedirectResponse
    {
        $reference = (string) ($request->query('reference') ?? $request->query('trxref') ?? '');

        $payment = $reference === ''
            ? null
            : Payment::where('reference', $reference)->where('gateway', 'paystack')->first();

        if ($payment === null) {
            return $this->finish('error', 'We could not find that payment.');
        }

        try {
            $result = $this->settle($payment, $this->paystack->verify($reference));
        } catch (Throwable $e) {
            report($e);

            return $this->finish(
                'error',
                'We could not confirm your payment yet. If money left your account it will be updated automatically.',
                $payment
            );
        }

        return match ($result) {
            'completed' => redirect()
                ->route('payments.receipt.show', $payment)
                ->with('success', 'Payment received. Thank you!'),
            'failed' => $this->finish('error', 'The payment was not successful. Please try again.', $payment),
            default => $this->finish('error', 'Your payment is still pending. It will update once Paystack confirms it.', $payment),
        };
    }

    /**
     * Paystack webhook: a backup that still works if the payer closes the
     * browser before the callback. Must be public (no auth, no CSRF).
     */
    public function webhook(Request $request): Response
    {
        $payload = $request->getContent();

        if (! $this->paystack->isValidWebhookSignature($payload, $request->header('x-paystack-signature'))) {
            return response('Invalid signature', 401);
        }

        $event = json_decode($payload, true);

        if (($event['event'] ?? null) === 'charge.success') {
            $data = $event['data'] ?? [];

            $payment = Payment::where('reference', (string) ($data['reference'] ?? ''))
                ->where('gateway', 'paystack')
                ->first();

            if ($payment !== null) {
                try {
                    $this->settle($payment, $data);
                } catch (Throwable $e) {
                    report($e);

                    // A non-2xx reply makes Paystack retry later.
                    return response('Error', 500);
                }
            }
        }

        return response('OK', 200);
    }

    /**
     * Apply a Paystack transaction to a payment. Safe to run many times
     * (callback and webhook can both arrive): a completed payment is never
     * changed again.
     *
     * @param  array<string, mixed>  $data
     * @return 'completed'|'failed'|'pending'
     */
    private function settle(Payment $payment, array $data): string
    {
        return DB::transaction(function () use ($payment, $data): string {
            $payment = Payment::whereKey($payment->getKey())->lockForUpdate()->firstOrFail();

            if ($payment->isCompleted()) {
                return 'completed';
            }

            $gatewayStatus = (string) ($data['status'] ?? '');

            if ($gatewayStatus === 'success') {
                $expectedKobo = $this->toKobo((float) $payment->amount);
                $paidKobo = (int) ($data['amount'] ?? 0);
                $currency = strtoupper((string) ($data['currency'] ?? ''));
                $reference = (string) ($data['reference'] ?? '');

                if (
                    $paidKobo !== $expectedKobo
                    || $currency !== $this->paystack->currency()
                    || $reference !== $payment->reference
                ) {
                    Log::critical('Paystack payment mismatch: review manually', [
                        'payment_id' => $payment->id,
                        'expected' => $expectedKobo,
                        'paid' => $paidKobo,
                        'currency' => $currency,
                        'reference' => $reference,
                    ]);

                    $payment->forceFill([
                        'gateway_response' => 'AMOUNT/CURRENCY MISMATCH - review manually',
                    ])->save();

                    return 'pending';
                }

                $payment->forceFill([
                    'status' => PaymentStatus::Completed,
                    'channel' => $data['channel'] ?? null,
                    'paid_at' => isset($data['paid_at']) ? Carbon::parse($data['paid_at']) : now(),
                    'gateway_response' => (string) ($data['gateway_response'] ?? 'Successful'),
                ])->save();

                app(PaymentNotificationService::class)->notifyIfCompleted($payment);

                $invoice = $payment->invoice;

                if ($invoice !== null) {
                    $invoice->refreshPaymentStatus();
                }

                // Ledger entry, built from the payment. A failure here must not undo the payment.
                try {
                    $this->recorder->recordForPayment($payment);
                } catch (Throwable $e) {
                    report($e);
                }

                return 'completed';
            }

            if ($gatewayStatus === 'failed') {
                $payment->forceFill([
                    'status' => PaymentStatus::Failed,
                    'gateway_response' => (string) ($data['gateway_response'] ?? 'Failed'),
                ])->save();

                return 'failed';
            }

            // abandoned / ongoing / pending: the payer may still finish.
            return 'pending';
        });
    }

    private function canPay(?Authenticatable $user, Invoice $invoice): bool
    {
        if ($user === null) {
            return false;
        }

        $role = $this->roleOf($user);

        // Only admin, accountant and parent may use Paystack.
        if (! in_array($role, self::ALLOWED_ROLES, true)) {
            return false;
        }

        if (in_array($role, ['admin', 'accountant'], true)) {
            return true;
        }

        $student = $invoice->student;

        if ($student === null) {
            return false;
        }

        if ($role === 'parent') {
            return $this->isGuardianOf($user, $student);
        }

        return false;
    }

    private function outstandingBalance(Invoice $invoice): float
    {
        $total = (float) ($invoice->total_amount ?? $invoice->amount ?? 0);

        $paid = (float) Payment::where('invoice_id', $invoice->id)
            ->where('status', PaymentStatus::Completed)
            ->sum('amount');

        return max(0, round($total - $paid, 2));
    }

    private function newReference(): string
    {
        do {
            $reference = 'PSK-'.now()->format('ymd').'-'.Str::upper(Str::random(10));
        } while (Payment::where('reference', $reference)->exists());

        return $reference;
    }

    private function toKobo(float $amount): int
    {
        return (int) round($amount * 100);
    }

    private function finish(string $type, string $message, ?Payment $payment = null): RedirectResponse
    {
        $role = $this->currentRole();

        $view = $payment !== null ? $this->paymentView($role, $payment) : null;

        if ($view !== null) {
            return $view->with($type, $message);
        }

        $dashboard = $role.'.dashboard';

        return ($role !== '' && Route::has($dashboard))
            ? redirect()->route($dashboard)->with($type, $message)
            : redirect('/')->with($type, $message);
    }
}
