<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\InvoiceStatus;
use App\Enums\Term;
use App\Http\Requests\InvoiceRequest;
use App\Models\AcademicYear;
use App\Models\Invoice;
use App\Models\Student;
use App\Services\InvoiceNotificationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    /**
     * Display invoices with searching and filtering.
     */
    public function index(Request $request): View
    {
        $query = Invoice::query()
            ->with(['student', 'academicYear'])
            ->withSum('completedPayments as amount_paid', 'amount')
            ->latest('id');

        // Search by invoice number or student details.
        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            if ($search !== '') {
                $query->where(function (Builder $builder) use ($search): void {
                    $builder
                        ->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas(
                            'student',
                            function (Builder $studentQuery) use ($search): void {
                                $studentQuery
                                    ->where('first_name', 'like', "%{$search}%")
                                    ->orWhere('last_name', 'like', "%{$search}%")
                                    ->orWhere('admission_no', 'like', "%{$search}%");
                            }
                        );
                });
            }
        }

        // Filter by student.
        if ($request->filled('student_id')) {
            $query->where(
                'student_id',
                $request->integer('student_id')
            );
        }

        // Filter by academic year.
        if ($request->filled('academic_year_id')) {
            $query->where(
                'academic_year_id',
                $request->integer('academic_year_id')
            );
        }

        // Filter by term.
        if ($request->filled('term')) {
            $term = Term::tryFrom($request->input('term'));

            if ($term !== null) {
                $query->where('term', $term->value);
            }
        }

        // Filter by invoice status.
        if ($request->filled('status')) {
            $status = InvoiceStatus::tryFrom(
                $request->input('status')
            );

            if ($status !== null) {
                $query->where('status', $status->value);
            }
        }

        // Show overdue invoices when requested.
        if ($request->boolean('overdue')) {
            $query->pastDue();
        }

        $invoices = $query
            ->paginateForIndex(15)
            ->withQueryString();

        return view($this->invoiceView('index'), [
            'invoices' => $invoices,
            'students' => Student::query()
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get(),
            'academicYears' => AcademicYear::query()
                ->orderByDesc('id')
                ->get(),
            'statuses' => InvoiceStatus::cases(),
            'terms' => Term::cases(),
        ]);
    }

    /**
     * Show the invoice creation form.
     */
    public function create(): View
    {
        return view($this->invoiceView('create'), [
            'students' => Student::query()
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get(),
            'academicYears' => AcademicYear::query()
                ->orderByDesc('id')
                ->get(),
            'statuses' => InvoiceStatus::cases(),
            'terms' => Term::cases(),
        ]);
    }

    /**
     * Store a new invoice.
     */
    public function store(InvoiceRequest $request): RedirectResponse
    {
        $invoiceNotifications = app(InvoiceNotificationService::class);

        $invoice = DB::transaction(function () use ($request, $invoiceNotifications): Invoice {
            $data = $request->validated();
            $data['status'] = InvoiceStatus::Pending;

            $invoice = Invoice::create($data);
            $invoiceNotifications->notifyCreated($invoice);

            return $invoice;
        });

        return redirect()
            ->route($this->invoiceRoute('show'), $invoice)
            ->with('success', 'Invoice created successfully.');
    }

    /**
     * Display one invoice.
     */
    public function show(Invoice $invoice): RedirectResponse
    {
        return redirect()->route('invoices.receipt', $invoice);
    }

    /**
     * Show the invoice editing form.
     */
    public function edit(Invoice $invoice): View
    {
        $invoice->load([
            'student',
            'academicYear',
        ]);

        return view($this->invoiceView('edit'), [
            'invoice' => $invoice,
            'paidAmount' => (float) $invoice->completedPayments()->sum('amount'),
            'students' => Student::query()
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get(),
            'academicYears' => AcademicYear::query()
                ->orderByDesc('id')
                ->get(),
            'statuses' => InvoiceStatus::cases(),
            'terms' => Term::cases(),
        ]);
    }

    /**
     * Update an existing invoice.
     */
    public function update(
        InvoiceRequest $request,
        Invoice $invoice
    ): RedirectResponse {
        DB::transaction(function () use ($request, $invoice): void {
            $invoice->update($request->validated());
            $invoice->refreshPaymentStatus();
        });

        return redirect()
            ->route($this->invoiceRoute('show'), $invoice)
            ->with('success', 'Invoice updated successfully.');
    }

    /**
     * Delete an invoice if no payments reference it.
     */
    public function destroy(Invoice $invoice): RedirectResponse
    {
        // An invoice with payments should not be deleted.
        if (
            method_exists($invoice, 'payments')
            && $invoice->payments()->exists()
        ) {
            return redirect()
                ->route($this->invoiceRoute('index'))
                ->with(
                    'error',
                    'This invoice has recorded payments and cannot be deleted.'
                );
        }

        $invoice->delete();

        return redirect()
            ->route($this->invoiceRoute('index'))
            ->with('success', 'Invoice deleted successfully.');
    }

    /**
     * Determine whether the request belongs to the admin or accountant area.
     */
    private function routeArea(): string
    {
        return request()->routeIs('accountant.*')
            ? 'accountant'
            : 'admin';
    }

    /**
     * Resolve the Blade view for the current area.
     */
    private function invoiceView(string $page): string
    {
        return $this->routeArea().'.invoices.'.$page;
    }

    /**
     * Resolve the named route for the current area.
     */
    private function invoiceRoute(string $action): string
    {
        return $this->routeArea().'.invoices.'.$action;
    }
}
