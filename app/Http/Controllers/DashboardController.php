<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ParentGuardian;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    /** Number of days shown in the "today" card charts. */
    private const DAILY_TREND_DAYS = 7;

    /** Number of months shown in the people card charts. */
    private const PEOPLE_TREND_MONTHS = 6;

    public function index(): View
    {
        $today = Carbon::today();

        /*
        |--------------------------------------------------------------------------
        | School Statistics
        |--------------------------------------------------------------------------
        */

        $totalStudents = class_exists(Student::class) ? Student::count() : 0;
        $totalTeachers = class_exists(Teacher::class) ? Teacher::count() : 0;
        $totalParents = class_exists(ParentGuardian::class) ? ParentGuardian::count() : 0;

        /*
        |--------------------------------------------------------------------------
        | Financial Statistics
        |--------------------------------------------------------------------------
        | Assumes payments and expenses have an amount column.
        | Adjust the payment status condition to match your schema.
        */

        $dailyIncome = 0;
        $totalIncome = 0;
        $dailyExpenses = 0;
        $totalExpenses = 0;

        if (class_exists(Payment::class)) {
            $totalIncome = Payment::query()->sum('amount');

            $dailyIncome = Payment::query()
                ->whereDate('created_at', $today)
                ->sum('amount');
        }

        if (class_exists(Expense::class)) {
            $totalExpenses = Expense::query()->sum('amount');

            $dailyExpenses = Expense::query()
                ->whereDate('created_at', $today)
                ->sum('amount');
        }

        $netBalance = $totalIncome - $totalExpenses;

        /*
        |--------------------------------------------------------------------------
        | Monthly chart data (January up to the current month)
        |--------------------------------------------------------------------------
        */

        $monthlyLabels = [];
        $monthlyIncome = [];
        $monthlyExpenses = [];

        for ($month = 1; $month <= $today->month; $month++) {
            $start = Carbon::create($today->year, $month, 1)->startOfMonth();
            $end = $start->copy()->endOfMonth();

            $monthlyLabels[] = $start->format('M');
            $monthlyIncome[] = $this->sumBetween(Payment::class, $start, $end);
            $monthlyExpenses[] = $this->sumBetween(Expense::class, $start, $end);
        }

        /*
        |--------------------------------------------------------------------------
        | Stat card trend charts
        |--------------------------------------------------------------------------
        | Today's income / expenses: the last 7 days, oldest to newest.
        | Students / teachers / parents: running total at the end of each of
        | the last 6 months, oldest to newest.
        */

        $dailyIncomeTrend = [];
        $dailyExpensesTrend = [];

        for ($i = self::DAILY_TREND_DAYS - 1; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);

            $dailyIncomeTrend[] = $this->sumBetween(
                Payment::class,
                $day->copy()->startOfDay(),
                $day->copy()->endOfDay()
            );

            $dailyExpensesTrend[] = $this->sumBetween(
                Expense::class,
                $day->copy()->startOfDay(),
                $day->copy()->endOfDay()
            );
        }

        $studentsTrend = $this->cumulativeMonthlyCounts(Student::class, $today);
        $teachersTrend = $this->cumulativeMonthlyCounts(Teacher::class, $today);
        $parentsTrend = $this->cumulativeMonthlyCounts(ParentGuardian::class, $today);

        /*
        |--------------------------------------------------------------------------
        | Recent activity
        |--------------------------------------------------------------------------
        */

        $recentPayments = class_exists(Payment::class)
            ? Payment::latest()->take(5)->get()
            : collect();

        $recentExpenses = class_exists(Expense::class)
            ? Expense::latest()->take(5)->get()
            : collect();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalParents',
            'dailyIncome',
            'totalIncome',
            'dailyExpenses',
            'totalExpenses',
            'netBalance',
            'recentPayments',
            'recentExpenses',
            'monthlyLabels',
            'monthlyIncome',
            'monthlyExpenses',
            'dailyIncomeTrend',
            'dailyExpensesTrend',
            'studentsTrend',
            'teachersTrend',
            'parentsTrend',
        ));
    }

    /**
     * Sum of the amount column for a model between two moments.
     *
     * @param  class-string  $model
     */
    private function sumBetween(string $model, Carbon $start, Carbon $end): float
    {
        if (! class_exists($model)) {
            return 0.0;
        }

        return (float) $model::query()
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount');
    }

    /**
     * Running total of records at the end of each recent month.
     *
     * @param  class-string  $model
     * @return array<int, int>
     */
    private function cumulativeMonthlyCounts(string $model, Carbon $today): array
    {
        if (! class_exists($model)) {
            return [];
        }

        $series = [];

        for ($i = self::PEOPLE_TREND_MONTHS - 1; $i >= 0; $i--) {
            $endOfMonth = $today->copy()->subMonthsNoOverflow($i)->endOfMonth();

            // For the current month, count up to now rather than a future date.
            if ($endOfMonth->greaterThan($today->copy()->endOfDay())) {
                $endOfMonth = $today->copy()->endOfDay();
            }

            $series[] = $model::query()
                ->where('created_at', '<=', $endOfMonth)
                ->count();
        }

        return $series;
    }
}
