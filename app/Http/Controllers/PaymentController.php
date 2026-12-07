<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Student;
use App\Services\PaymentNotificationService;
use App\Services\TransactionRecorder;
use BackedEnum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /** Roles allowed to view a payment. */
    private const ALLOWED_ROLES = ['admin', 'accountant', 'parent', 'teacher'];

    /** Roles allowed to list, edit and delete payments. */
    private const FINANCE_ROLES = ['admin', 'accountant'];

    /** Roles allowed to open the payment form and submit a payment. */
    private const PAYER_ROLES = ['admin', 'accountant', 'parent', 'teacher'];

    /** Roles that may only pay for students linked to them. */
    private const LINKED_ROLES = ['parent', 'teacher'];

    /**
     * Display payments with searching and filters.
     */
    public function index(Request $request): View
    {
        $this->authorizeRole(self::FINANCE_ROLES);

        $query = Payment::with(['student', 'invoice'])
            ->newestFirst();

        $search = trim($request->string('search')->toString());

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery
                            ->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('admission_no', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('student_id')) {
            $query->forStudent($request->integer('student_id'));
        }

        if ($request->filled('invoice_id')) {
            $query->forInvoice($request->integer('invoice_id'));
        }

        $status = PaymentStatus::tryFrom($request->string('status')->toString());

        if ($status !== null) {
            $query->withStatus($status);
        }

        $method = PaymentMethod::tryFrom($request->string('payment_method')->toString());

        if ($method !== null) {
            $query->where('payment_method', $method);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('payment_date', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('payment_date', '<=', $request->input('to_date'));
        }

        return view('admin.payments.index', [
            'payments' => $query->paginateForIndex(15),
            'students' => Student::orderBy('first_name')->get(),
            'invoices' => Invoice::orderByDesc('id')->get(),
            'statuses' => PaymentStatus::cases(),
            'paymentMethods' => PaymentMethod::cases(),
        ]);
    }

    /**
     * Show the payment creation form.
     */
    public function create(): View
    {
        $this->authorizeRole(self::PAYER_ROLES);

        $role = $this->currentRole();
        $isFinance = $this->isFinance();

        // Admin and accountant see every student; parents and teachers
        // only the students linked to them.
        $students = $isFinance
            ? Student::orderBy('first_name')->get()
            : $this->linkedStudents();

        $invoices = Invoice::with('student')
            ->when(! $isFinance, fn ($q) => $q->whereIn('student_id', $students->pluck('id')))
            ->orderByDesc('id')
            ->get();

        return view('admin.payments.create', [
            'students' => $students,
            'invoices' => $invoices,
            'balances' => $this->invoiceBalances($invoices),
            'paymentMethods' => PaymentMethod::cases(),
            'statuses' => PaymentStatus::cases(),
            // Finance users may choose the status; others always submit as pending.
            'canRecord' => $isFinance,
            'layout' => $this->layoutFor($role),
        ]);
    }

    /**
     * Store a payment record.
     */
    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $this->authorizeRole(self::PAYER_ROLES);

        $data = $request->validated();
        $studentId = (int) $data['student_id'];

        // Parents and teachers may only pay for students linked to them.
        if (! $this->isFinance()) {
            $this->assertLinkedStudent($studentId);

            // Never trust a status sent by a non-finance user. The payment is
            // marked completed only after the funds are verified as received.
            $data['status'] = PaymentStatus::Pending->value;
        }

        $this->validateInvoiceStudent($data['invoice_id'] ?? null, $studentId);

        if (
            ($data['status'] ?? null) === PaymentStatus::Completed->value
            && ! $this->userCanRecordCompletedPayment()
        ) {
            throw ValidationException::withMessages([
                'status' => 'You are not authorized to record a completed payment.',
            ]);
        }

        $data['paid_by_user_id'] = $request->user()->getAuthIdentifier();

        $payment = DB::transaction(function () use ($data): Payment {
            $payment = Payment::create($data);

            if ($payment->invoice_id !== null) {
                Invoice::query()
                    ->findOrFail($payment->invoice_id)
                    ->refreshPaymentStatus();
            }

            app(PaymentNotificationService::class)->notifyIfCompleted($payment);

            return $payment;
        });

        $this->recordTransaction($payment);

        return $this->redirectAfterStore($payment)
            ->with('success', 'Payment record created successfully.');
    }

    /**
     * Display one payment.
     */
    public function show(Payment $payment): RedirectResponse
    {
        $this->authorizeRole(self::ALLOWED_ROLES);

        $payment->load(['student', 'invoice']);

        abort_unless($this->canView($payment), 403, 'You cannot view this payment.');

        return redirect()->route('payments.receipt.show', $payment);
    }

    /**
     * Show the payment editing form.
     */
    public function edit(Payment $payment): View|RedirectResponse
    {
        $this->authorizeRole(self::FINANCE_ROLES);

        if ($payment->isCompleted()) {
            return redirect()
                ->route($this->financeRoute('show'), $payment)
                ->with('error', 'Completed payments cannot be edited. Use an audited adjustment or reversal.');
        }

        return view('admin.payments.edit', [
            'payment' => $payment->load(['student', 'invoice']),
            'students' => Student::orderBy('first_name')->get(),
            'invoices' => Invoice::with('student')->orderByDesc('id')->get(),
            'paymentMethods' => PaymentMethod::cases(),
            'statuses' => PaymentStatus::cases(),
        ]);
    }

    /**
     * Update a payment that has not been completed.
     */
    public function update(StorePaymentRequest $request, Payment $payment): RedirectResponse
    {
        $this->authorizeRole(self::FINANCE_ROLES);

        if ($payment->isCompleted()) {
            return redirect()
                ->route($this->financeRoute('show'), $payment)
                ->with('error', 'Completed payments cannot be edited.');
        }

        $data = $request->validated();

        $studentId = (int) ($data['student_id'] ?? $payment->student_id);

        $invoiceId = array_key_exists('invoice_id', $data)
            ? $data['invoice_id']
            : $payment->invoice_id;

        $this->validateInvoiceStudent($invoiceId, $studentId);

        if (
            ($data['status'] ?? null) === PaymentStatus::Completed->value
            && ! $this->userCanRecordCompletedPayment()
        ) {
            throw ValidationException::withMessages([
                'status' => 'You are not authorized to record a completed payment.',
            ]);
        }

        DB::transaction(function () use ($payment, $data): void {
            if (
                ($data['status'] ?? null) === PaymentStatus::Completed->value
                && $payment->paid_by_user_id === null
            ) {
                $data['paid_by_user_id'] = auth()->id();
            }

            $payment->update($data);

            if ($payment->invoice_id !== null) {
                Invoice::query()
                    ->findOrFail($payment->invoice_id)
                    ->refreshPaymentStatus();
            }

            app(PaymentNotificationService::class)->notifyIfCompleted($payment);
        });

        $this->recordTransaction($payment->refresh());

        return redirect()
            ->route($this->financeRoute('show'), $payment)
            ->with('success', 'Payment record updated successfully.');
    }

    /**
     * Delete a payment that has not been completed.
     */
    public function destroy(Payment $payment): RedirectResponse
    {
        $this->authorizeRole(self::FINANCE_ROLES);

        if ($payment->isCompleted()) {
            return redirect()
                ->route($this->financeRoute('show'), $payment)
                ->with('error', 'Completed payments cannot be deleted. Record a reversal instead.');
        }

        $payment->delete();

        return redirect()
            ->route($this->financeRoute('index'))
            ->with('success', 'Payment record deleted successfully.');
    }

    /**
     * Completed payments get a ledger transaction built from the payment.
     */
    private function recordTransaction(Payment $payment): void
    {
        if (! $payment->isCompleted()) {
            return;
        }

        try {
            app(TransactionRecorder::class)->recordForPayment($payment);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Outstanding balance per invoice (total minus completed payments).
     *
     * @param  Collection<int, Invoice>  $invoices
     * @return array<int, float>
     */
    private function invoiceBalances(Collection $invoices): array
    {
        $paid = Payment::query()
            ->where('status', PaymentStatus::Completed)
            ->whereIn('invoice_id', $invoices->pluck('id'))
            ->selectRaw('invoice_id, SUM(amount) as paid')
            ->groupBy('invoice_id')
            ->pluck('paid', 'invoice_id');

        return $invoices
            ->mapWithKeys(fn (Invoice $invoice) => [
                $invoice->id => max(
                    0,
                    round(
                        (float) ($invoice->total_amount ?? $invoice->amount ?? 0)
                        - (float) ($paid[$invoice->id] ?? 0),
                        2
                    )
                ),
            ])
            ->all();
    }

    /**
     * Ensure an invoice belongs to the selected student.
     */
    private function validateInvoiceStudent(mixed $invoiceId, int $studentId): void
    {
        if ($invoiceId === null || $invoiceId === '') {
            return;
        }

        $invoice = Invoice::query()->find($invoiceId);

        if (! $invoice || (int) $invoice->student_id !== $studentId) {
            throw ValidationException::withMessages([
                'invoice_id' => 'The selected invoice does not belong to the selected student.',
            ]);
        }
    }

    /**
     * Role of the signed-in user as a plain string ('' when signed out).
     */
    private function currentRole(): string
    {
        $role = auth()->user()?->role;

        return $role instanceof BackedEnum ? (string) $role->value : (string) $role;
    }

    private function isFinance(): bool
    {
        return in_array($this->currentRole(), self::FINANCE_ROLES, true);
    }

    /**
     * Abort with 403 unless the signed-in user has one of the given roles.
     *
     * @param  array<int, string>  $roles
     */
    private function authorizeRole(array $roles): void
    {
        abort_unless(
            in_array($this->currentRole(), $roles, true),
            403,
            'You are not allowed to do this.'
        );
    }

    /**
     * Students linked to the signed-in parent or teacher.
     *
     * @return Collection<int, Student>
     */
    private function linkedStudents(): Collection
    {
        $user = auth()->user();

        // Adjust to your parent/guardian relationship if it is named differently.
        if ($user === null || ! method_exists(Student::class, 'parentGuardian')) {
            return new Collection;
        }

        return Student::query()
            ->whereHas('parentGuardian', function ($q) use ($user) {
                $q->where('user_id', $user->getAuthIdentifier())
                    ->orWhere('email', $user->email);
            })
            ->orderBy('first_name')
            ->get();
    }

    /**
     * Abort the request unless the student is linked to the signed-in user.
     */
    private function assertLinkedStudent(int $studentId): void
    {
        if (! $this->linkedStudents()->contains('id', $studentId)) {
            throw ValidationException::withMessages([
                'student_id' => 'You can only make payments for students linked to your account.',
            ]);
        }
    }

    /**
     * Admin and accountant can view any payment; a parent or teacher only
     * payments for a student linked to them.
     */
    private function canView(Payment $payment): bool
    {
        if ($this->isFinance()) {
            return true;
        }

        if (! in_array($this->currentRole(), self::LINKED_ROLES, true)) {
            return false;
        }

        return $payment->student_id !== null
            && $this->linkedStudents()->contains('id', $payment->student_id);
    }

    /**
     * Layout for the create page, based on role.
     */
    private function layoutFor(string $role): string
    {
        $layout = match ($role) {
            'parent' => 'layouts.parent',
            'teacher' => 'layouts.teacher',
            'accountant' => 'layouts.accountants',
            default => 'layouts.admin',
        };

        return view()->exists($layout) ? $layout : 'layouts.admin';
    }

    /**
     * Named route for a finance action, preferring the accountant area
     * for accountants and falling back to the admin area.
     */
    private function financeRoute(string $action): string
    {
        $prefix = $this->currentRole() === 'accountant' ? 'accountant' : 'admin';
        $name = "{$prefix}.payments.{$action}";

        return Route::has($name) ? $name : "admin.payments.{$action}";
    }

    /**
     * Redirect after a payment is stored. Falls back to the create form
     * when the role has no page to view the payment, which avoids a 403.
     */
    private function redirectAfterStore(Payment $payment): RedirectResponse
    {
        $role = $this->currentRole();

        $candidates = match ($role) {
            'admin' => ['admin.payments.show'],
            'accountant' => ['accountant.payments.show', 'admin.payments.show'],
            'parent' => ['parent.payments.show', 'parent.payments.create'],
            'teacher' => ['teacher.payments.show', 'teacher.payments.create'],
            default => [],
        };

        foreach ($candidates as $name) {
            if (Route::has($name)) {
                return str_ends_with($name, '.show')
                    ? redirect()->route($name, $payment)
                    : redirect()->route($name);
            }
        }

        return redirect()->back();
    }

    /**
     * Only authorized finance users can record completed payments.
     */
    private function userCanRecordCompletedPayment(): bool
    {
        return $this->isFinance();
    }
}
