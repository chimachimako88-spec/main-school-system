<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Currency;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class InvoiceReceiptController extends Controller
{
    public function show(Request $request, Invoice $invoice): View
    {
        return view('invoices.receipt', $this->receiptData($request, $invoice));
    }

    public function download(Request $request, Invoice $invoice): Response
    {
        return Pdf::loadView('invoices.receipt', array_merge(
            $this->receiptData($request, $invoice),
            ['isPdf' => true]
        ))
            ->setPaper('a4')
            ->download('invoice-'.$invoice->invoice_number.'.pdf');
    }

    /**
     * @return array<string, mixed>
     */
    private function receiptData(Request $request, Invoice $invoice): array
    {
        $user = $request->user();
        $role = $user->role instanceof UserRole ? $user->role->value : (string) $user->role;
        $canView = match ($role) {
            UserRole::Admin->value, UserRole::Accountant->value => true,
            UserRole::Student->value => $invoice->student()
                ->where('user_id', $user->getAuthIdentifier())
                ->exists(),
            UserRole::Parent->value => $invoice->student()
                ->whereHas('parentGuardian', fn ($query) => $query
                    ->where('user_id', $user->getAuthIdentifier())
                    ->orWhere('email', $user->email))
                ->exists(),
            default => false,
        };

        abort_unless($canView, 403, 'You cannot view this invoice.');

        $invoice->load(['student.academicYear', 'academicYear']);

        $payments = Payment::query()
            ->where('invoice_id', $invoice->id)
            ->where('status', PaymentStatus::Completed->value)
            ->orderBy('payment_date')
            ->orderBy('id')
            ->get();

        $paidAmount = (float) $payments->sum('amount');
        $settings = Setting::current();
        $currency = $settings->currency;
        $currencySymbol = $currency instanceof Currency ? $currency->symbol() : '₦';

        return [
            'invoice' => $invoice,
            'student' => $invoice->student,
            'payments' => $payments,
            'paidAmount' => $paidAmount,
            'balance' => max(0, (float) $invoice->total_amount - $paidAmount),
            'settings' => $settings,
            'currencySymbol' => $currencySymbol,
            'isPdf' => false,
            'layout' => match ($role) {
                UserRole::Admin->value => 'layouts.admin',
                UserRole::Accountant->value => 'layouts.accountants',
                UserRole::Student->value => 'layouts.student',
                UserRole::Parent->value => 'layouts.parent',
                default => abort(403, 'You cannot view this invoice.'),
            },
        ];
    }
}
