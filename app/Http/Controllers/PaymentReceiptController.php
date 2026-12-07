<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Currency;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Payment;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PaymentReceiptController extends Controller
{
    public function show(Request $request, Payment $payment): View
    {
        return view('payments.receipt', $this->receiptData($request, $payment));
    }

    public function download(Request $request, Payment $payment): Response
    {
        return Pdf::loadView('payments.receipt', array_merge(
            $this->receiptData($request, $payment),
            ['isPdf' => true]
        ))
            ->setPaper('a4')
            ->download('payment-receipt-'.$payment->reference.'.pdf');
    }

    /**
     * @return array<string, mixed>
     */
    private function receiptData(Request $request, Payment $payment): array
    {
        $user = $request->user();
        $role = $user->role instanceof UserRole ? $user->role->value : (string) $user->role;

        $canView = match ($role) {
            UserRole::Admin->value, UserRole::Accountant->value => true,
            UserRole::Student->value => $payment->student()
                ->where('user_id', $user->getAuthIdentifier())
                ->exists(),
            UserRole::Parent->value, UserRole::Teacher->value => $payment->student()
                ->whereHas('parentGuardian', fn ($query) => $query
                    ->where('user_id', $user->getAuthIdentifier())
                    ->orWhere('email', $user->email))
                ->exists(),
            default => false,
        };

        abort_unless($canView, 403, 'You cannot view this payment receipt.');

        $payment->load([
            'student.schoolClass',
            'student.academicYear',
            'student.parentGuardian',
            'invoice.academicYear',
            'paidBy',
        ]);

        $invoice = (int) $payment->invoice?->student_id === (int) $payment->student_id
            ? $payment->invoice
            : null;
        $paidAmount = $invoice === null
            ? null
            : Payment::query()
                ->where('invoice_id', $invoice->id)
                ->where('status', PaymentStatus::Completed->value)
                ->sum('amount');

        $settings = Setting::current();
        $currency = $settings->currency;
        $currencySymbol = $currency instanceof Currency ? $currency->symbol() : '₦';

        return [
            'payment' => $payment,
            'student' => $payment->student,
            'invoice' => $invoice,
            'payer' => $payment->paidBy,
            'settings' => $settings,
            'currencySymbol' => $currencySymbol,
            'paidAmount' => $paidAmount,
            'isPdf' => false,
            'layout' => $this->layoutForRole($role),
        ];
    }

    private function layoutForRole(string $role): string
    {
        return match ($role) {
            UserRole::Admin->value => 'layouts.admin',
            UserRole::Accountant->value => 'layouts.accountants',
            UserRole::Student->value => 'layouts.student',
            UserRole::Parent->value => 'layouts.parent',
            UserRole::Teacher->value => 'layouts.teacher',
            default => abort(403, 'You cannot view this payment receipt.'),
        };
    }
}
