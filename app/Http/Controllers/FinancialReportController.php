<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ExpenseStatus;
use App\Enums\PaymentStatus;
use App\Models\AcademicYear;
use App\Models\Expense;
use App\Models\FinancialReport;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FinancialReportController extends Controller
{
    /**
     * Determine whether the current request belongs to the admin
     * or accountant section.
     */
    private function routeArea(): string
    {
        return request()->routeIs('admin.*') ? 'admin' : 'accountant';
    }

    /**
     * Resolve a financial report view.
     */
    private function reportView(string $page): string
    {
        return $this->routeArea().'.finance-report.'.$page;
    }

    /**
     * Generate a named financial report route.
     */
    private function reportRoute(
        string $action,
        mixed $report = null
    ): string {
        $routeName = $this->routeArea().'.finance-report.'.$action;

        return $report === null
            ? route($routeName)
            : route($routeName, $report);
    }

    /**
     * Available financial report types.
     */
    private function reportTypes(): array
    {
        return [
            'Monthly Finance' => 'Monthly Finance',
            'Quarterly Finance' => 'Quarterly Finance',
            'Annual Finance' => 'Annual Finance',
            'Income Report' => 'Income Report',
            'Expense Report' => 'Expense Report',
        ];
    }

    /**
     * Retrieve academic years for the report forms.
     */
    private function academicYears()
    {
        return AcademicYear::query()
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Display financial reports.
     */
    public function index(Request $request): View
    {
        $reports = FinancialReport::query()
            ->with(['academicYear', 'creator'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->input('search'));

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('report_type', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->when($request->filled('report_type'), function ($query) use ($request) {
                $query->where('report_type', $request->input('report_type'));
            })
            ->when($request->filled('academic_year_id'), function ($query) use ($request) {
                $query->where('academic_year_id', $request->input('academic_year_id'));
            })
            ->when($request->filled('start_date'), function ($query) use ($request) {
                $query->whereDate('start_date', '>=', $request->input('start_date'));
            })
            ->when($request->filled('end_date'), function ($query) use ($request) {
                $query->whereDate('end_date', '<=', $request->input('end_date'));
            })
            ->latest()
            ->paginateForIndex(15)
            ->withQueryString();

        $academicYears = AcademicYear::query()
            ->orderByDesc('id')
            ->get();

        $statuses = [
            'draft' => 'Draft',
            'published' => 'Published',
        ];

        // Same list the create/edit forms save, so the filter matches stored values.
        $reportTypes = $this->reportTypes();

        return view($this->reportView('index'), [
            'reports' => $reports,
            'academicYears' => $academicYears,
            'statuses' => $statuses,
            'reportTypes' => $reportTypes,
            'routeArea' => $this->routeArea(),
        ]);
    }

    /**
     * Display the create report form.
     */
    public function create(): View
    {
        return view($this->reportView('create'), [
            'academicYears' => $this->academicYears(),
            'reportTypes' => $this->reportTypes(),
            'routeArea' => $this->routeArea(),
        ]);
    }

    /**
     * Create a financial report using automatically calculated figures.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateReport($request);

        DB::transaction(function () use ($validated, $request): void {
            $figures = $this->calculateFigures(
                $validated['start_date'],
                $validated['end_date'],
                $validated['academic_year_id'] ?? null
            );

            FinancialReport::create(array_merge(
                $validated,
                $figures,
                [
                    'created_by' => $request->user()->id,
                ]
            ));
        });

        return redirect()
            ->to($this->reportRoute('index'))
            ->with(
                'success',
                'Financial report generated successfully.'
            );
    }

    /**
     * Display one financial report.
     */
    public function show(FinancialReport $finance_report): View
    {
        $finance_report->load(['academicYear', 'creator']);

        // Uses the admin or accountant view, depending on the route.
        return view($this->reportView('show'), [
            'report' => $finance_report,
            'routeArea' => $this->routeArea(),
        ]);
    }

    /**
     * Display the edit report form.
     */
    public function edit(FinancialReport $financialReport): View
    {
        return view($this->reportView('edit'), [
            'report' => $financialReport,
            'academicYears' => $this->academicYears(),
            'reportTypes' => $this->reportTypes(),
            'routeArea' => $this->routeArea(),
        ]);
    }

    /**
     * Update a financial report and recalculate its figures.
     */
    public function update(
        Request $request,
        FinancialReport $financialReport
    ): RedirectResponse {
        $validated = $this->validateReport($request);

        DB::transaction(function () use (
            $validated,
            $financialReport
        ): void {
            $figures = $this->calculateFigures(
                $validated['start_date'],
                $validated['end_date'],
                $validated['academic_year_id'] ?? null
            );

            $financialReport->update(array_merge(
                $validated,
                $figures
            ));
        });

        return redirect()
            ->to($this->reportRoute('show', $financialReport))
            ->with(
                'success',
                'Financial report updated and recalculated successfully.'
            );
    }

    /**
     * Delete a financial report.
     */
    public function destroy(
        FinancialReport $financialReport
    ): RedirectResponse {
        $financialReport->delete();

        return redirect()
            ->to($this->reportRoute('index'))
            ->with(
                'success',
                'Financial report deleted successfully.'
            );
    }

    /**
     * Validate report information.
     */
    private function validateReport(Request $request): array
    {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'report_type' => [
                'required',
                Rule::in(array_keys($this->reportTypes())),
            ],

            'academic_year_id' => [
                'nullable',
                'integer',
                'exists:academic_years,id',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],

            'status' => [
                'required',
                Rule::in(['draft', 'published']),
            ],

            'currency' => [
                'required',
                Rule::in(['NGN', 'USD']),
            ],

            'summary' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);
    }

    /**
     * Calculate income, expenses, invoice count, outstanding fees,
     * and net balance from existing database records.
     *
     * Completed payments count as income.
     * Paid expenses count as expenses.
     * Outstanding fees are calculated as of the report end date.
     *
     * The academic year ID accepts an integer or numeric string because
     * HTML forms submit select values as strings.
     */
    private function calculateFigures(
        string $startDate,
        string $endDate,
        int|string|null $academicYearId = null
    ): array {
        // FIX: safely convert HTML form values such as "1" into integer 1.
        $academicYearId = (
            $academicYearId !== null
            && $academicYearId !== ''
        )
            ? (int) $academicYearId
            : null;

        /*
         * Total income:
         * Completed payments received during the report period.
         */
        $totalIncome = Payment::query()
            ->where('status', PaymentStatus::Completed->value)
            ->whereBetween('payment_date', [
                $startDate,
                $endDate,
            ])
            ->sum('amount');

        /*
         * Total expenses:
         * Expenses marked as paid during the report period.
         */
        $totalExpenses = Expense::query()
            ->where('status', ExpenseStatus::PAID->value)
            ->whereBetween('expense_date', [
                $startDate,
                $endDate,
            ])
            ->sum('amount');

        /*
         * Invoice count:
         * Invoices issued during the report period.
         * If an academic year is selected, restrict this count to it.
         */
        $invoiceQuery = Invoice::query()
            ->whereBetween('invoice_date', [
                $startDate,
                $endDate,
            ]);

        if ($academicYearId !== null) {
            $invoiceQuery->where(
                'academic_year_id',
                $academicYearId
            );
        }

        $invoiceCount = (clone $invoiceQuery)->count();

        /*
         * Outstanding fees:
         * Consider invoices issued on or before the report end date.
         * Subtract completed payments received on or before that date.
         * Exclude paid and cancelled invoices using the model's scope.
         */
        $outstandingQuery = Invoice::query()
            ->outstanding()
            ->whereDate('invoice_date', '<=', $endDate)
            ->addSelect([
                'paid_to_date' => Payment::query()
                    ->selectRaw('COALESCE(SUM(amount), 0)')
                    ->whereColumn('invoice_id', 'invoices.id')
                    ->where(
                        'status',
                        PaymentStatus::Completed->value
                    )
                    ->whereDate('payment_date', '<=', $endDate),
            ]);

        if ($academicYearId !== null) {
            $outstandingQuery->where(
                'academic_year_id',
                $academicYearId
            );
        }

        $outstandingInvoices = $outstandingQuery
            ->get(['id', 'total_amount']);

        $outstandingFees = $outstandingInvoices->sum(
            function (Invoice $invoice): float {
                $totalAmount = (float) $invoice->total_amount;
                $paidAmount = (float) ($invoice->paid_to_date ?? 0);

                return max(0, $totalAmount - $paidAmount);
            }
        );

        /*
         * Round calculated totals to two decimal places.
         */
        $totalIncome = round((float) $totalIncome, 2);
        $totalExpenses = round((float) $totalExpenses, 2);
        $outstandingFees = round((float) $outstandingFees, 2);

        return [
            'total_income' => $totalIncome,
            'total_expenses' => $totalExpenses,
            'outstanding_fees' => $outstandingFees,
            'invoice_count' => $invoiceCount,
            'net_balance' => round(
                $totalIncome - $totalExpenses,
                2
            ),
        ];
    }
}
