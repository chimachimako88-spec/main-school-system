<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AccountantDashboardController extends Controller
{
    private const PERIODS = ['month', 'quarter', 'year'];

    /** Payments that count as money received. */
    private const RECEIVED_PAYMENT_STATUSES = ['completed'];

    /** Invoice statuses (match your invoices.status values). */
    private const PAID_INVOICE = 'paid';

    private const PENDING_INVOICES = ['unpaid', 'pending'];

    private const OVERDUE_INVOICE = 'overdue';

    /** Columns that decide which period a payment/expense falls in (table-qualified because of joins). */
    private const PAYMENT_DATE = 'payments.created_at';

    private const EXPENSE_DATE = 'expenses.created_at';

    public function index(Request $request): View
    {
        $user = $request->user();

        // The route already has role:accountant; this is a second safety check
        abort_unless($user?->role === UserRole::Accountant, 403);

        $period = $request->query('period', 'month');
        $period = in_array($period, self::PERIODS, true) ? $period : 'month';

        [$periodStart, $periodEnd, $previousStart, $previousEnd] = $this->periodRanges($period);

        /*
        |----------------------------------------------------------------------
        | Income, expenses and balance
        |----------------------------------------------------------------------
        */
        $totalIncome = (float) $this->income($periodStart, $periodEnd)->sum('amount');
        $previousIncome = (float) $this->income($previousStart, $previousEnd)->sum('amount');

        $totalExpenses = (float) $this->expenses($periodStart, $periodEnd)->sum('amount');
        $previousExpenses = (float) $this->expenses($previousStart, $previousEnd)->sum('amount');

        /*
        |----------------------------------------------------------------------
        | Invoices (one grouped query for counts and the outstanding total)
        |----------------------------------------------------------------------
        */
        $invoiceStats = $this->invoiceStats();

        /*
        |----------------------------------------------------------------------
        | Charts
        |----------------------------------------------------------------------
        */
        $yearStart = Carbon::now()->startOfYear();
        $yearEnd = Carbon::now()->endOfYear();

        $incomeByMonth = $this->totalsByPart($this->income($yearStart, $yearEnd), self::PAYMENT_DATE, 'month');
        $expensesByMonth = $this->totalsByPart($this->expenses($yearStart, $yearEnd), self::EXPENSE_DATE, 'month');

        $monthlyLabels = [];
        $monthlyIncome = [];
        $monthlyExpenses = [];

        foreach (range(1, 12) as $month) {
            $monthlyLabels[] = Carbon::create($yearStart->year, $month, 1)->format('M');
            $monthlyIncome[] = (float) ($incomeByMonth[$month] ?? 0);
            $monthlyExpenses[] = (float) ($expensesByMonth[$month] ?? 0);
        }

        [$chartLabels, $chartIncome, $chartExpenses] = $this->periodChart(
            $period,
            $periodStart,
            $periodEnd,
            $monthlyLabels,
            $monthlyIncome,
            $monthlyExpenses
        );

        [$expenseCategoryLabels, $expenseCategoryTotals] = $this->expenseByCategory($periodStart, $periodEnd);
        [$feeCategoryLabels, $feeCategoryTotals] = $this->feeByCategory($periodStart, $periodEnd);

        return view('accountant.dashboard', [
            'period' => $period,
            'accountantName' => trim(($user->first_name ?? '').' '.($user->last_name ?? ''))
                ?: ($user->name ?? 'Accountant'),

            'totalIncome' => $totalIncome,
            'totalExpenses' => $totalExpenses,
            'netBalance' => $totalIncome - $totalExpenses,
            'outstandingFees' => $invoiceStats['outstanding_amount'],
            'unpaidInvoiceCount' => $invoiceStats['outstanding_count'],

            'incomeChange' => $this->percentageChange($previousIncome, $totalIncome),
            'expenseChange' => $this->percentageChange($previousExpenses, $totalExpenses),

            'paidInvoiceCount' => $invoiceStats['paid'],
            'pendingInvoiceCount' => $invoiceStats['pending'],
            'overdueInvoiceCount' => $invoiceStats['overdue'],

            'paidPercentage' => $this->share($invoiceStats['paid'], $invoiceStats['total']),
            'pendingPercentage' => $this->share($invoiceStats['pending'], $invoiceStats['total']),
            'overduePercentage' => $this->share($invoiceStats['overdue'], $invoiceStats['total']),

            'chartLabels' => $chartLabels,
            'chartIncome' => $chartIncome,
            'chartExpenses' => $chartExpenses,

            'monthlyLabels' => $monthlyLabels,
            'monthlyIncome' => $monthlyIncome,
            'monthlyExpenses' => $monthlyExpenses,

            'expenseCategoryLabels' => $expenseCategoryLabels,
            'expenseCategoryTotals' => $expenseCategoryTotals,

            'feeCategoryLabels' => $feeCategoryLabels,
            'feeCategoryTotals' => $feeCategoryTotals,
        ]);
    }

    /**
     * Start/end of the selected period and of the period before it.
     * The previous period covers the same number of elapsed days, so a
     * half-finished month is compared with the first half of last month.
     *
     * @return array{0: Carbon, 1: Carbon, 2: Carbon, 3: Carbon}
     */
    private function periodRanges(string $period): array
    {
        $now = Carbon::now();

        $periodStart = match ($period) {
            'quarter' => $now->copy()->startOfQuarter(),
            'year' => $now->copy()->startOfYear(),
            default => $now->copy()->startOfMonth(),
        };

        $periodEnd = $now->copy()->endOfDay();

        $previousStart = match ($period) {
            'quarter' => $periodStart->copy()->subQuarter(),
            'year' => $periodStart->copy()->subYear(),
            default => $periodStart->copy()->subMonth(),
        };

        $elapsed = $periodStart->diffInSeconds($periodEnd);

        $previousEnd = $previousStart->copy()->addSeconds($elapsed);
        $lastMoment = $periodStart->copy()->subSecond();

        if ($previousEnd->greaterThan($lastMoment)) {
            $previousEnd = $lastMoment;
        }

        return [$periodStart, $periodEnd, $previousStart, $previousEnd];
    }

    private function income(Carbon $from, Carbon $to): Builder
    {
        return Payment::query()
            ->whereIn('payments.status', self::RECEIVED_PAYMENT_STATUSES)
            ->whereBetween(self::PAYMENT_DATE, [$from, $to]);
    }

    private function expenses(Carbon $from, Carbon $to): Builder
    {
        return Expense::query()->whereBetween(self::EXPENSE_DATE, [$from, $to]);
    }

    /**
     * Invoice counts per bucket, plus the unpaid total, in one query.
     *
     * @return array{paid: int, pending: int, overdue: int, total: int, outstanding_count: int, outstanding_amount: float}
     */
    private function invoiceStats(): array
    {
        // toBase() returns raw status strings instead of enum casts
        $rows = Invoice::query()
            ->toBase()
            ->selectRaw('status, COUNT(*) as invoice_count, COALESCE(SUM(total_amount), 0) as amount')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $count = fn (array $statuses): int => (int) collect($statuses)
            ->sum(fn (string $status) => $rows[$status]->invoice_count ?? 0);

        $amount = fn (array $statuses): float => (float) collect($statuses)
            ->sum(fn (string $status) => $rows[$status]->amount ?? 0);

        $outstanding = [...self::PENDING_INVOICES, self::OVERDUE_INVOICE];

        $paid = $count([self::PAID_INVOICE]);
        $pending = $count(self::PENDING_INVOICES);
        $overdue = $count([self::OVERDUE_INVOICE]);

        return [
            'paid' => $paid,
            'pending' => $pending,
            'overdue' => $overdue,
            'total' => $paid + $pending + $overdue,
            'outstanding_count' => $count($outstanding),
            'outstanding_amount' => $amount($outstanding),
        ];
    }

    /**
     * Chart data for the selected period: days of the month, or months of the
     * quarter / year.
     *
     * @param  list<string>  $monthlyLabels
     * @param  list<float>  $monthlyIncome
     * @param  list<float>  $monthlyExpenses
     * @return array{0: list<string>, 1: list<float>, 2: list<float>}
     */
    private function periodChart(
        string $period,
        Carbon $periodStart,
        Carbon $periodEnd,
        array $monthlyLabels,
        array $monthlyIncome,
        array $monthlyExpenses
    ): array {
        if ($period === 'month') {
            $incomeByDay = $this->totalsByPart($this->income($periodStart, $periodEnd), self::PAYMENT_DATE, 'day');
            $expensesByDay = $this->totalsByPart($this->expenses($periodStart, $periodEnd), self::EXPENSE_DATE, 'day');

            $labels = [];
            $income = [];
            $expenses = [];

            for ($day = 1; $day <= $periodStart->daysInMonth; $day++) {
                $labels[] = (string) $day;
                $income[] = (float) ($incomeByDay[$day] ?? 0);
                $expenses[] = (float) ($expensesByDay[$day] ?? 0);
            }

            return [$labels, $income, $expenses];
        }

        // Quarter = its three months; year = all twelve (re-using the monthly series)
        $firstIndex = $period === 'quarter' ? $periodStart->month - 1 : 0;
        $length = $period === 'quarter' ? 3 : 12;

        return [
            array_slice($monthlyLabels, $firstIndex, $length),
            array_slice($monthlyIncome, $firstIndex, $length),
            array_slice($monthlyExpenses, $firstIndex, $length),
        ];
    }

    /**
     * Sum of amount grouped by month number (1-12) or day number (1-31).
     *
     * @return Collection<int, float>
     */
    private function totalsByPart(Builder $query, string $column, string $part): Collection
    {
        $expression = $this->datePart($column, $part);

        return $query
            ->toBase()
            ->selectRaw("{$expression} as part_number, SUM(amount) as total")
            ->groupByRaw($expression)
            ->pluck('total', 'part_number')
            ->mapWithKeys(fn ($total, $number) => [(int) $number => (float) $total]);
    }

    /**
     * Month/day SQL for the current database driver.
     */
    private function datePart(string $column, string $part): string
    {
        $column = DB::getQueryGrammar()->wrap($column);

        return match (DB::connection()->getDriverName()) {
            'sqlite' => 'CAST(strftime("'.($part === 'month' ? '%m' : '%d')."\", {$column}) AS INTEGER)",
            'pgsql' => 'EXTRACT('.strtoupper($part)." FROM {$column})",
            default => strtoupper($part)."({$column})",
        };
    }

    /**
     * Expenses in the period, grouped by category.
     *
     * @return array{0: list<string>, 1: list<float>}
     */
    private function expenseByCategory(Carbon $from, Carbon $to): array
    {
        $query = $this->expenses($from, $to)->toBase();

        if (Schema::hasColumn('expenses', 'expense_category_id') && Schema::hasTable('expense_categories')) {
            $rows = $query
                ->leftJoin('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
                ->selectRaw('expense_categories.name as label, SUM(expenses.amount) as total')
                ->groupBy('expense_categories.name');
        } elseif (Schema::hasColumn('expenses', 'category')) {
            $rows = $query
                ->selectRaw('category as label, SUM(amount) as total')
                ->groupBy('category');
        } else {
            return [[], []];
        }

        $rows = $rows->orderByDesc('total')->get();

        return [
            $rows->map(fn ($row) => $row->label ?: 'Uncategorised')->all(),
            $rows->map(fn ($row) => (float) $row->total)->all(),
        ];
    }

    /**
     * Fees received in the period, grouped by fee category.
     * Needs payments.fee_category_id; change this if payments reach a
     * category through invoices or fee structures instead.
     *
     * @return array{0: list<string>, 1: list<float>}
     */
    private function feeByCategory(Carbon $from, Carbon $to): array
    {
        if (! Schema::hasColumn('payments', 'fee_category_id') || ! Schema::hasTable('fee_categories')) {
            return [[], []];
        }

        $rows = $this->income($from, $to)
            ->toBase()
            ->join('fee_categories', 'fee_categories.id', '=', 'payments.fee_category_id')
            ->selectRaw('fee_categories.name as label, SUM(payments.amount) as total')
            ->groupBy('fee_categories.name')
            ->orderByDesc('total')
            ->get();

        return [
            $rows->pluck('label')->all(),
            $rows->map(fn ($row) => (float) $row->total)->all(),
        ];
    }

    private function percentageChange(float $previous, float $current): float
    {
        if ($previous === 0.0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    private function share(int $part, int $total): float
    {
        return $total > 0 ? round(($part / $total) * 100, 1) : 0.0;
    }
}
