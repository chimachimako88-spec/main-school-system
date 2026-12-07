@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')

    {{-- External assets --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @php
        use Illuminate\Support\Facades\Route;
        use Illuminate\Support\Str;

        /*
        |--------------------------------------------------------------------------
        | Money formatter
        |--------------------------------------------------------------------------
        | Always shows the full amount, e.g. ₦1,500,000.00
        */

        $money = fn($amount) => '₦' . number_format((float) ($amount ?? 0), 2);

        /*
        |--------------------------------------------------------------------------
        | Dashboard financial values
        |--------------------------------------------------------------------------
        */

        $totalIncomeValue = (float) ($totalIncome ?? 0);
        $totalExpensesValue = (float) ($totalExpenses ?? 0);
        $dailyIncomeValue = (float) ($dailyIncome ?? 0);
        $dailyExpensesValue = (float) ($dailyExpenses ?? 0);

        $netBalanceValue = (float) ($netBalance ?? $totalIncomeValue - $totalExpensesValue);

        $totalStudentsValue = (int) ($totalStudents ?? 0);
        $totalTeachersValue = (int) ($totalTeachers ?? 0);
        $totalParentsValue = (int) ($totalParents ?? 0);

        $financialTotal = $totalIncomeValue + $totalExpensesValue;

        $incomePercentage = $financialTotal > 0 ? ($totalIncomeValue / $financialTotal) * 100 : 0;
        $expensePercentage = $financialTotal > 0 ? ($totalExpensesValue / $financialTotal) * 100 : 0;

        /*
        |--------------------------------------------------------------------------
        | Dashboard collections
        |--------------------------------------------------------------------------
        */

        $recentPayments = $recentPayments ?? collect();
        $recentExpenses = $recentExpenses ?? collect();

        /*
        |--------------------------------------------------------------------------
        | Helper for safely reading enum values
        |--------------------------------------------------------------------------
        */

        $enumValue = function ($value, $fallback = 'pending') {
            if ($value instanceof \BackedEnum) {
                return $value->value;
            }

            if ($value instanceof \UnitEnum) {
                return $value->name;
            }

            return $value !== null && $value !== '' ? (string) $value : $fallback;
        };

        /*
        |--------------------------------------------------------------------------
        | Trend series for the stat card charts (oldest -> newest)
        |--------------------------------------------------------------------------
        | Income, expenses and net balance reuse the monthly data.
        | The rest are supplied by the controller; when a series is missing the
        | card shows "No trend data yet" instead of invented figures.
        */

        $cleanSeries = fn($series) => array_map('floatval', array_values((array) ($series ?? [])));

        $monthlyLabelList = array_values((array) ($monthlyLabels ?? []));
        $monthlyIncomeSeries = $cleanSeries($monthlyIncome ?? []);
        $monthlyExpenseSeries = $cleanSeries($monthlyExpenses ?? []);

        $netSeries = collect($monthlyIncomeSeries)
            ->map(fn($value, $index) => $value - (float) ($monthlyExpenseSeries[$index] ?? 0))
            ->values()
            ->all();

        $dailyIncomeSeries = $cleanSeries($dailyIncomeTrend ?? []);
        $dailyExpensesSeries = $cleanSeries($dailyExpensesTrend ?? []);
        $studentsSeries = $cleanSeries($studentsTrend ?? []);
        $teachersSeries = $cleanSeries($teachersTrend ?? []);
        $parentsSeries = $cleanSeries($parentsTrend ?? []);

        // Axis labels for the card charts: days (e.g. "02 Nov") and months (e.g. "Nov").
        $dayLabels = fn(int $count) => $count > 0
            ? collect(range($count - 1, 0))->map(fn($i) => now()->subDays($i)->format('d M'))->all()
            : [];

        $monthLabelsBack = fn(int $count) => $count > 0
            ? collect(range($count - 1, 0))->map(fn($i) => now()->subMonthsNoOverflow($i)->format('M'))->all()
            : [];

        /*
        |--------------------------------------------------------------------------
        | Percent change between the last two points of a series
        |--------------------------------------------------------------------------
        | $inverse = true means "up" is bad (for expenses).
        | Returns null when there are fewer than two data points.
        */

        $trend = function (array $series, bool $inverse = false) {
            $count = count($series);

            if ($count < 2) {
                return null;
            }

            $last = (float) $series[$count - 1];
            $previous = (float) $series[$count - 2];
            $delta = $last - $previous;

            if ($previous == 0.0) {
                $percent = $last == 0.0 ? 0.0 : null; // null = no baseline ("New")
            } else {
                $percent = ($delta / abs($previous)) * 100;
            }

            if ($percent === null) {
                $direction = $last > $previous ? 'up' : 'flat';
            } elseif ($percent > 0.05) {
                $direction = 'up';
            } elseif ($percent < -0.05) {
                $direction = 'down';
            } else {
                $direction = 'flat';
            }

            $tone = match ($direction) {
                'up' => $inverse ? 'negative' : 'positive',
                'down' => $inverse ? 'positive' : 'negative',
                default => 'neutral',
            };

            $label =
                $percent === null
                    ? 'New'
                    : ($percent > 0.05 ? '+' : ($percent < -0.05 ? '−' : '')) . number_format(abs($percent), 1) . '%';

            return [
                'direction' => $direction,
                'tone' => $tone,
                'label' => $label,
                'delta' => $delta,
                'last' => $last,
            ];
        };

        // Share of a whole as a percentage string.
        $shareOf = fn($part, $whole) => $whole > 0 ? number_format(($part / $whole) * 100, 1) . '%' : '0.0%';

        /*
        |--------------------------------------------------------------------------
        | Stat cards
        |--------------------------------------------------------------------------
        */

        $netTrend = $trend($netSeries);
        $studentsTrendInfo = $trend($studentsSeries);
        $teachersTrendInfo = $trend($teachersSeries);
        $parentsTrendInfo = $trend($parentsSeries);

        $signedCount = fn($info) => $info === null
            ? null
            : ($info['delta'] > 0 ? '+' : ($info['delta'] < 0 ? '−' : '')) . number_format(abs($info['delta']));

        $statCards = [
            [
                'label' => 'Total Income',
                'value' => $money($totalIncomeValue),
                'note' => 'All recorded income',
                'icon' => 'fa-wallet',
                'iconClass' => 'green',
                'series' => $monthlyIncomeSeries,
                'labels' => $monthlyLabelList,
                'color' => '#16a34a',
                'format' => 'money',
                'period' => 'vs last month',
                'trend' => $trend($monthlyIncomeSeries),
                'extra' => count($monthlyIncomeSeries) ? 'This month: ' . $money(end($monthlyIncomeSeries)) : null,
            ],
            [
                'label' => 'Net Balance',
                'value' => $money($netBalanceValue),
                'note' => 'Total income less expenses',
                'icon' => 'fa-scale-balanced',
                'iconClass' => $netBalanceValue >= 0 ? 'green' : 'red',
                'series' => $netSeries,
                'labels' => $monthlyLabelList,
                'color' => $netBalanceValue >= 0 ? '#16a34a' : '#dc2626',
                'format' => 'money',
                'period' => 'vs last month',
                'trend' => $netTrend,
                'extra' => 'Margin: ' . $shareOf($netBalanceValue, $totalIncomeValue) . ' of income',
            ],
            [
                'label' => "Today's Income",
                'value' => $money($dailyIncomeValue),
                'note' => 'Payments recorded today',
                'icon' => 'fa-money-bill-transfer',
                'iconClass' => 'orange',
                'series' => $dailyIncomeSeries,
                'labels' => $dayLabels(count($dailyIncomeSeries)),
                'color' => '#ea580c',
                'format' => 'money',
                'period' => 'vs yesterday',
                'trend' => $trend($dailyIncomeSeries),
                'extra' => $shareOf($dailyIncomeValue, $totalIncomeValue) . ' of total income',
            ],
            [
                'label' => "Today's Expenses",
                'value' => $money($dailyExpensesValue),
                'note' => 'Expenses recorded today',
                'icon' => 'fa-file-invoice-dollar',
                'iconClass' => 'red',
                'series' => $dailyExpensesSeries,
                'labels' => $dayLabels(count($dailyExpensesSeries)),
                'color' => '#dc2626',
                'format' => 'money',
                'period' => 'vs yesterday',
                'trend' => $trend($dailyExpensesSeries, true),
                'extra' => $shareOf($dailyExpensesValue, $totalExpensesValue) . ' of total expenses',
            ],
            [
                'label' => 'Total Expenses',
                'value' => $money($totalExpensesValue),
                'note' => 'All recorded expenses',
                'icon' => 'fa-receipt',
                'iconClass' => 'red',
                'series' => $monthlyExpenseSeries,
                'labels' => $monthlyLabelList,
                'color' => '#dc2626',
                'format' => 'money',
                'period' => 'vs last month',
                'trend' => $trend($monthlyExpenseSeries, true),
                'extra' => $shareOf($totalExpensesValue, $totalIncomeValue) . ' of income spent',
            ],
            [
                'label' => 'Total Students',
                'value' => number_format($totalStudentsValue),
                'note' => 'Registered students',
                'icon' => 'fa-user-graduate',
                'iconClass' => '',
                'series' => $studentsSeries,
                'labels' => $monthLabelsBack(count($studentsSeries)),
                'color' => '#2563eb',
                'format' => 'number',
                'period' => 'vs last month',
                'trend' => $studentsTrendInfo,
                'extra' =>
                    $signedCount($studentsTrendInfo) !== null ? $signedCount($studentsTrendInfo) . ' this month' : null,
            ],
            [
                'label' => 'Total Teachers',
                'value' => number_format($totalTeachersValue),
                'note' => 'Registered teachers',
                'icon' => 'fa-chalkboard-user',
                'iconClass' => 'green',
                'series' => $teachersSeries,
                'labels' => $monthLabelsBack(count($teachersSeries)),
                'color' => '#059669',
                'format' => 'number',
                'period' => 'vs last month',
                'trend' => $teachersTrendInfo,
                'extra' =>
                    $signedCount($teachersTrendInfo) !== null ? $signedCount($teachersTrendInfo) . ' this month' : null,
            ],
            [
                'label' => 'Total Parents',
                'value' => number_format($totalParentsValue),
                'note' => 'Registered parents',
                'icon' => 'fa-people-roof',
                'iconClass' => 'purple',
                'series' => $parentsSeries,
                'labels' => $monthLabelsBack(count($parentsSeries)),
                'color' => '#7c3aed',
                'format' => 'number',
                'period' => 'vs last month',
                'trend' => $parentsTrendInfo,
                'extra' =>
                    $signedCount($parentsTrendInfo) !== null ? $signedCount($parentsTrendInfo) . ' this month' : null,
            ],
        ];
    @endphp

    <style>
        .admin-dashboard,
        .admin-dashboard * {
            box-sizing: border-box;
        }

        .admin-dashboard {
            width: 100%;
            min-height: 100%;
            padding: 26px;
            background: #f5f7fb;
            color: #1f2937;
            font-family: 'Inter', sans-serif;
        }

        .admin-dashboard a {
            text-decoration: none;
        }

        .dashboard-container {
            width: 100%;
            max-width: 1700px;
            margin: 0 auto;
        }

        /* ---------- Header ---------- */

        .dashboard-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 26px;
        }

        .dashboard-heading h1 {
            margin: 0;
            color: #111827;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .dashboard-heading p {
            margin: 7px 0 0;
            color: #6b7280;
            font-size: 13px;
        }

        .dashboard-date {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .dashboard-date span {
            display: block;
            margin-bottom: 4px;
            color: #9ca3af;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .dashboard-date strong {
            color: #111827;
            font-size: 12px;
            font-weight: 700;
        }

        /* ---------- General section ---------- */

        .dashboard-section {
            margin-bottom: 27px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 16px;
        }

        .section-heading h2 {
            margin: 0;
            color: #111827;
            font-size: 17px;
            font-weight: 700;
        }

        .section-heading p {
            margin: 5px 0 0;
            color: #9ca3af;
            font-size: 12px;
        }

        .section-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #2563eb;
            font-size: 12px;
            font-weight: 600;
        }

        .section-link:hover {
            color: #1d4ed8;
        }

        /* ---------- Quick actions ---------- */

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 26px;
        }

        .quick-action {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            padding: 15px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
            color: #374151;
            transition: .2s ease;
        }

        .quick-action:hover {
            border-color: #93c5fd;
            background: #fafdff;
            transform: translateY(-2px);
        }

        .quick-action-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 9px;
            font-size: 16px;
        }

        .quick-action span:last-child {
            font-size: 12px;
            font-weight: 700;
        }

        /* ---------- Statistics ---------- */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            min-width: 0;
            padding: 20px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
            transition: .2s ease;
        }

        .stat-card:hover {
            border-color: #bfdbfe;
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 17px;
        }

        .stat-icon.green {
            background: #ecfdf5;
            color: #059669;
        }

        .stat-icon.purple {
            background: #f5f3ff;
            color: #7c3aed;
        }

        .stat-icon.orange {
            background: #fff7ed;
            color: #ea580c;
        }

        .stat-icon.red {
            background: #fef2f2;
            color: #dc2626;
        }

        .stat-content {
            min-width: 0;
            flex: 1;
        }

        .stat-content p {
            margin: 1px 0 8px;
            color: #6b7280;
            font-size: 11px;
            font-weight: 600;
        }

        .stat-content h2 {
            margin: 0;
            color: #111827;
            font-size: 21px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .stat-content small {
            display: block;
            margin-top: 7px;
            color: #9ca3af;
            font-size: 10px;
        }

        .stat-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin-top: 11px;
        }

        .trend-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border-radius: 20px;
            background: #f3f4f6;
            color: #4b5563;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .trend-badge i {
            font-size: 9px;
        }

        .trend-badge.positive {
            background: #dcfce7;
            color: #166534;
        }

        .trend-badge.negative {
            background: #fee2e2;
            color: #991b1b;
        }

        .trend-period {
            color: #9ca3af;
            font-size: 10px;
        }

        .stat-spark {
            position: relative;
            width: 100%;
            height: 84px;
            margin-top: 10px;
        }

        .stat-spark canvas {
            display: block;
            width: 100% !important;
        }

        .stat-spark .spark-empty {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-top: 1px dashed #e5e7eb;
            color: #c4c9d1;
            font-size: 9px;
        }

        .stat-extra {
            display: block;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid #f0f1f3;
            color: #6b7280;
            font-size: 10px;
            font-weight: 600;
        }

        /* Card 1: largest */
        .stats-grid>.stat-card:nth-child(1) {
            grid-column: span 7;
        }

        /* Card 2: large, but smaller than card 1 */
        .stats-grid>.stat-card:nth-child(2) {
            grid-column: span 5;
        }

        /* Remaining cards: three equal columns */
        .stats-grid>.stat-card:nth-child(n + 3) {
            grid-column: span 4;
        }

        /* Featured cards are bigger inside, too */
        .stats-grid>.stat-card:nth-child(-n + 2) {
            padding: 28px;
            gap: 18px;
        }

        .stats-grid>.stat-card:nth-child(-n + 2) .stat-icon {
            width: 56px;
            height: 56px;
            min-width: 56px;
            font-size: 22px;
        }

        .stats-grid>.stat-card:nth-child(1) .stat-content h2 {
            font-size: 30px;
        }

        .stats-grid>.stat-card:nth-child(2) .stat-content h2 {
            font-size: 26px;
        }

        .stats-grid>.stat-card:nth-child(-n + 2) .stat-spark {
            height: 110px;
        }

        /* ---------- Cards ---------- */

        .dashboard-card {
            min-width: 0;
            padding: 20px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 15px;
            margin-bottom: 15px;
            border-bottom: 1px solid #f0f1f3;
        }

        .card-header h3 {
            margin: 0;
            color: #111827;
            font-size: 14px;
            font-weight: 700;
        }

        .card-header p {
            margin: 5px 0 0;
            color: #9ca3af;
            font-size: 11px;
        }

        /* ---------- Financial overview ---------- */

        .financial-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(280px, 1fr);
            gap: 16px;
            margin-bottom: 17px;
        }

        .chart-card {
            min-width: 0;
            padding: 20px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
        }

        .chart-container {
            position: relative;
            width: 100%;
            height: 285px;
        }

        .chart-card .card-header {
            margin-bottom: 18px;
        }

        .finance-summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .finance-summary {
            min-width: 0;
            padding: 14px;
            background: #ecfdf5;
            border-radius: 9px;
        }

        .finance-summary.expense {
            background: #fef2f2;
        }

        .finance-summary span {
            display: block;
            margin-bottom: 7px;
            color: #6b7280;
            font-size: 10px;
            font-weight: 600;
        }

        .finance-summary strong {
            display: block;
            font-size: 15px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .text-green {
            color: #15803d !important;
        }

        .text-red {
            color: #dc2626 !important;
        }

        .net-balance {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 22px 10px 8px;
        }

        .balance-donut {
            position: relative;
            width: 170px;
            height: 170px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .balance-donut::before {
            content: "";
            position: absolute;
            width: 125px;
            height: 125px;
            border-radius: 50%;
            background: #fff;
        }

        .balance-donut-center {
            position: relative;
            z-index: 1;
            max-width: 105px;
            text-align: center;
        }

        /* Full amounts are longer, so the centre text is slightly smaller and wraps if needed. */
        .balance-donut-center strong {
            display: block;
            color: #111827;
            font-size: 13px;
            font-weight: 800;
            overflow-wrap: anywhere;
            line-height: 1.25;
        }

        .balance-donut-center span {
            display: block;
            margin-top: 5px;
            color: #9ca3af;
            font-size: 10px;
        }

        .finance-legend {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 16px;
            margin-top: 15px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #6b7280;
            font-size: 10px;
        }

        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .monthly-chart {
            margin-bottom: 27px;
        }

        .monthly-chart .chart-container {
            height: 315px;
        }

        /* ---------- Bottom grid ---------- */

        .bottom-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(260px, .9fr);
            gap: 16px;
            margin-bottom: 27px;
        }

        .bottom-grid .dashboard-card {
            min-width: 0;
        }

        /* ---------- Tables ---------- */

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .dashboard-table {
            width: 100%;
            min-width: 450px;
            border-collapse: collapse;
        }

        .dashboard-table th,
        .dashboard-table td {
            padding: 12px 9px;
            border-bottom: 1px solid #f0f1f3;
            text-align: left;
            vertical-align: middle;
            font-size: 11px;
        }

        .dashboard-table th {
            color: #9ca3af;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .dashboard-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .dashboard-table td strong {
            display: block;
            color: #374151;
            font-size: 11px;
            font-weight: 700;
        }

        .dashboard-table td small {
            display: block;
            margin-top: 4px;
            color: #9ca3af;
            font-size: 10px;
        }

        .payment-status {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 20px;
            background: #fef3c7;
            color: #92400e;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .payment-status.success {
            background: #dcfce7;
            color: #166534;
        }

        .payment-status.failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .payment-status.neutral {
            background: #f3f4f6;
            color: #4b5563;
        }

        /* ---------- Expenses and activity ---------- */

        .activity-list {
            display: flex;
            flex-direction: column;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 0;
            border-bottom: 1px solid #f0f1f3;
        }

        .activity-item:last-child {
            border-bottom: 0;
        }

        .activity-icon {
            width: 37px;
            height: 37px;
            min-width: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 14px;
        }

        .activity-icon.expense-icon {
            background: #fef2f2;
            color: #dc2626;
        }

        .activity-icon.warning-icon {
            background: #fff7ed;
            color: #ea580c;
        }

        .activity-details {
            flex: 1;
            min-width: 0;
        }

        .activity-details strong {
            display: block;
            color: #374151;
            font-size: 11px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .activity-details small {
            display: block;
            margin-top: 5px;
            color: #9ca3af;
            font-size: 10px;
        }

        .activity-amount {
            color: #dc2626;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* ---------- Attendance placeholder ---------- */

        .attendance-placeholder {
            min-height: 190px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
        }

        .attendance-placeholder i {
            margin-bottom: 13px;
            color: #9ca3af;
            font-size: 30px;
        }

        .attendance-placeholder strong {
            color: #374151;
            font-size: 13px;
        }

        .attendance-placeholder p {
            max-width: 230px;
            margin: 7px 0 0;
            color: #9ca3af;
            font-size: 11px;
            line-height: 1.6;
        }

        /* ---------- Events ---------- */

        .events-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .event-card {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            min-width: 0;
            padding: 17px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .event-date {
            width: 49px;
            min-width: 49px;
            height: 55px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #eff6ff;
            color: #2563eb;
        }

        .event-date strong {
            font-size: 18px;
            font-weight: 800;
        }

        .event-date span {
            margin-top: 2px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .event-content {
            min-width: 0;
        }

        .event-label {
            display: inline-block;
            padding: 4px 7px;
            border-radius: 5px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 9px;
            font-weight: 700;
        }

        .event-content h3 {
            margin: 7px 0 5px;
            color: #1f2937;
            font-size: 12px;
            font-weight: 700;
        }

        .event-content p {
            margin: 0;
            color: #6b7280;
            font-size: 10px;
            line-height: 1.6;
        }

        /* ---------- Empty states ---------- */

        .empty-state {
            padding: 28px 12px !important;
            color: #9ca3af !important;
            font-size: 11px !important;
            text-align: center !important;
        }

        .empty-state i {
            display: block;
            margin-bottom: 9px;
            font-size: 23px;
        }

        /* ---------- Responsive ---------- */

        @media (max-width: 1250px) {
            .quick-actions {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .events-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 950px) {
            .financial-grid {
                grid-template-columns: 1fr;
            }

            .bottom-grid {
                grid-template-columns: 1fr 1fr;
            }

            .bottom-grid>.dashboard-card:first-child {
                grid-column: 1 / -1;
            }

            /* Tablet: featured cards take a full row each, the rest sit in two columns */
            .stats-grid>.stat-card:nth-child(-n + 2) {
                grid-column: span 12;
            }

            .stats-grid>.stat-card:nth-child(n + 3) {
                grid-column: span 6;
            }
        }

        @media (max-width: 650px) {
            .admin-dashboard {
                padding: 15px;
            }

            .dashboard-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .dashboard-heading h1 {
                font-size: 23px;
            }

            .dashboard-date {
                width: 100%;
            }

            .quick-actions,
            .financial-grid,
            .bottom-grid,
            .events-grid {
                grid-template-columns: 1fr;
            }

            .bottom-grid>.dashboard-card:first-child {
                grid-column: auto;
            }

            .section-heading {
                align-items: flex-start;
            }

            .chart-container {
                height: 250px;
            }

            .monthly-chart .chart-container {
                height: 260px;
            }

            .dashboard-card,
            .chart-card {
                padding: 16px;
            }

            /* Mobile: one column */
            .stats-grid>.stat-card:nth-child(n) {
                grid-column: span 12;
            }
        }

        @media (max-width: 380px) {
            .stat-card {
                padding: 15px;
            }

            .stat-content h2 {
                font-size: 18px;
            }

            .finance-summary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="admin-dashboard">
        <div class="dashboard-container">

            {{-- ==================================================
                 PAGE HEADER
            ================================================== --}}
            <header class="dashboard-header">
                <div class="dashboard-heading">
                    <h1>Admin Dashboard</h1>
                    <p>Welcome back, Administrator. Here's an overview of your school.</p>
                </div>

                <div class="dashboard-date">
                    <div>
                        <span>Today's Date</span>
                        <strong>{{ now()->format('l, F j, Y') }}</strong>
                    </div>
                </div>
            </header>

            {{-- ==================================================
                 QUICK ACTIONS
            ================================================== --}}
            <section class="quick-actions">

                @if (Route::has('admin.students.create'))
                    <a href="{{ route('admin.students.create') }}" class="quick-action">
                        <span class="quick-action-icon">
                            <i class="fa-solid fa-user-plus"></i>
                        </span>
                        <span>Add Student</span>
                    </a>
                @endif

                @if (Route::has('admin.teachers.create'))
                    <a href="{{ route('admin.teachers.create') }}" class="quick-action">
                        <span class="quick-action-icon">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </span>
                        <span>Add Teacher</span>
                    </a>
                @endif

                @if (Route::has('admin.payments.create'))
                    <a href="{{ route('admin.payments.create') }}" class="quick-action">
                        <span class="quick-action-icon">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </span>
                        <span>Record Payment</span>
                    </a>
                @endif

                @if (Route::has('admin.expenses.create'))
                    <a href="{{ route('admin.expenses.create') }}" class="quick-action">
                        <span class="quick-action-icon">
                            <i class="fa-solid fa-receipt"></i>
                        </span>
                        <span>Record Expense</span>
                    </a>
                @endif

            </section>

            {{-- ==================================================
                 STATISTICS
                 Each card shows: value, percent change badge,
                 comparison period, a trend chart and an extra indicator.
            ================================================== --}}
            <section class="stats-grid">

                @foreach ($statCards as $card)
                    @php
                        $cardTrend = $card['trend'];
                        $arrowIcon = match ($cardTrend['direction'] ?? 'flat') {
                            'up' => 'fa-arrow-trend-up',
                            'down' => 'fa-arrow-trend-down',
                            default => 'fa-minus',
                        };
                    @endphp

                    <div class="stat-card">
                        <div class="stat-icon {{ $card['iconClass'] }}">
                            <i class="fa-solid {{ $card['icon'] }}"></i>
                        </div>

                        <div class="stat-content">
                            <p>{{ $card['label'] }}</p>
                            <h2>{{ $card['value'] }}</h2>
                            <small>{{ $card['note'] }}</small>

                            @if ($cardTrend)
                                <div class="stat-meta">
                                    <span class="trend-badge {{ $cardTrend['tone'] }}">
                                        <i class="fa-solid {{ $arrowIcon }}"></i>
                                        {{ $cardTrend['label'] }}
                                    </span>
                                    <span class="trend-period">{{ $card['period'] }}</span>
                                </div>
                            @endif

                            {{-- Mini charts are hidden on the student, teacher and parent cards. --}}
                            @unless (in_array($card['label'], ['Total Students', 'Total Teachers', 'Total Parents'], true))
                                <div class="stat-spark">
                                    <canvas data-spark='@json($card['series'])' data-labels='@json($card['labels'])'
                                        data-color="{{ $card['color'] }}" data-format="{{ $card['format'] }}">
                                    </canvas>
                                </div>
                            @endunless

                            @if (!empty($card['extra']))
                                <span class="stat-extra">{{ $card['extra'] }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach

            </section>

            {{-- ==================================================
                 FINANCIAL OVERVIEW
            ================================================== --}}
            <section class="dashboard-section">

                <div class="section-heading">
                    <div>
                        <h2>Financial Overview</h2>
                        <p>Review your school's income and expenditure.</p>
                    </div>

                    @if (Route::has('admin.reports.index'))
                        <a href="{{ route('admin.reports.index') }}" class="section-link">
                            View Reports
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @endif
                </div>

                <div class="financial-grid">

                    {{-- Income and expenses chart --}}
                    <div class="chart-card">
                        <div class="card-header">
                            <div>
                                <h3>Income vs Expenses</h3>
                                <p>Daily and cumulative financial figures</p>
                            </div>
                        </div>

                        <div class="chart-container">
                            <canvas id="financeChart"></canvas>
                        </div>
                    </div>

                    {{-- Financial summary --}}
                    <div class="chart-card">
                        <div class="card-header">
                            <div>
                                <h3>Financial Summary</h3>
                                <p>Overall income and expenditure breakdown</p>
                            </div>
                        </div>

                        <div class="finance-summary-grid">
                            <div class="finance-summary">
                                <span>Total Income</span>
                                <strong class="text-green">{{ $money($totalIncomeValue) }}</strong>
                            </div>

                            <div class="finance-summary expense">
                                <span>Total Expenses</span>
                                <strong class="text-red">{{ $money($totalExpensesValue) }}</strong>
                            </div>
                        </div>

                        <div class="net-balance">
                            <div class="balance-donut"
                                style="background: conic-gradient(
                                    #16a34a 0% {{ $incomePercentage }}%,
                                    #dc2626 {{ $incomePercentage }}% 100%
                                );">
                                <div class="balance-donut-center">
                                    <strong>{{ $money($netBalanceValue) }}</strong>
                                    <span>Net Balance</span>
                                </div>
                            </div>

                            <div class="finance-legend">
                                <div class="legend-item">
                                    <span class="legend-dot" style="background:#16a34a"></span>
                                    Income {{ number_format($incomePercentage, 1) }}%
                                </div>

                                <div class="legend-item">
                                    <span class="legend-dot" style="background:#dc2626"></span>
                                    Expenses {{ number_format($expensePercentage, 1) }}%
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Monthly financial chart --}}
                <div class="chart-card monthly-chart">
                    <div class="card-header">
                        <div>
                            <h3>Monthly Financial Performance</h3>
                            <p>Monthly income and expenses for the current year</p>
                        </div>
                    </div>

                    <div class="chart-container">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>

            </section>

            {{-- ==================================================
                 RECENT ACTIVITY
            ================================================== --}}
            <section class="bottom-grid">

                {{-- Recent payments --}}
                <div class="dashboard-card">
                    <div class="card-header">
                        <div>
                            <h3>Recent Payments</h3>
                            <p>Latest payment transactions</p>
                        </div>

                        @if (Route::has('admin.payments.index'))
                            <a href="{{ route('admin.payments.index') }}" class="section-link">View All</a>
                        @endif
                    </div>

                    <div class="table-container">
                        <table class="dashboard-table">
                            <thead>
                                <tr>
                                    <th>Reference</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($recentPayments as $payment)
                                    @php
                                        $paymentStatus = Str::lower(
                                            str_replace('_', ' ', $enumValue($payment->status ?? null)),
                                        );

                                        $isSuccessful = in_array(
                                            $paymentStatus,
                                            ['paid', 'success', 'successful', 'completed'],
                                            true,
                                        );

                                        $isFailed = in_array(
                                            $paymentStatus,
                                            ['failed', 'cancelled', 'canceled', 'rejected'],
                                            true,
                                        );

                                        $paymentStatusClass = $isSuccessful
                                            ? 'success'
                                            : ($isFailed
                                                ? 'failed'
                                                : 'neutral');
                                        $paymentStatusLabel = Str::headline($paymentStatus);
                                    @endphp

                                    <tr>
                                        <td>
                                            <strong>{{ $payment->reference ?? 'PAY-' . $payment->id }}</strong>
                                            <small>{{ $payment->description ?? 'School payment' }}</small>
                                        </td>

                                        <td>
                                            <strong>{{ $money($payment->amount ?? 0) }}</strong>
                                        </td>

                                        <td>
                                            <span class="payment-status {{ $paymentStatusClass }}">
                                                {{ $paymentStatusLabel }}
                                            </span>
                                        </td>

                                        <td>{{ $payment->created_at?->format('d M Y') ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="empty-state">
                                            <i class="fa-solid fa-money-bill-transfer"></i>
                                            No payment records are available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Recent expenses --}}
                <div class="dashboard-card">
                    <div class="card-header">
                        <div>
                            <h3>Recent Expenses</h3>
                            <p>Latest school expenditure</p>
                        </div>

                        @if (Route::has('admin.expenses.index'))
                            <a href="{{ route('admin.expenses.index') }}" class="section-link">View All</a>
                        @endif
                    </div>

                    <div class="activity-list">
                        @forelse ($recentExpenses as $expense)
                            <div class="activity-item">
                                <div class="activity-icon expense-icon">
                                    <i class="fa-solid fa-receipt"></i>
                                </div>

                                <div class="activity-details">
                                    <strong>{{ $expense->title ?? ($expense->description ?? 'School Expense') }}</strong>
                                    <small>{{ $expense->created_at?->format('d M Y') ?? '—' }}</small>
                                </div>

                                <span class="activity-amount">{{ $money($expense->amount ?? 0) }}</span>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fa-solid fa-receipt"></i>
                                No expense records are available.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Attendance --}}
                <div class="dashboard-card">
                    <div class="card-header">
                        <div>
                            <h3>Today's Attendance</h3>
                            <p>Student attendance overview</p>
                        </div>

                        @if (Route::has('admin.attendance.index'))
                            <a href="{{ route('admin.attendance.index') }}" class="section-link">View Report</a>
                        @endif
                    </div>

                    <div class="attendance-placeholder">
                        <i class="fa-solid fa-clipboard-user"></i>
                        <strong>Attendance summary</strong>
                        <p>
                            Attendance figures will appear here when today's
                            attendance statistics are supplied by the controller.
                        </p>
                    </div>
                </div>

            </section>

            {{-- ==================================================
                 EVENTS AND ANNOUNCEMENTS
            ================================================== --}}
            <section class="dashboard-section">

                <div class="section-heading">
                    <div>
                        <h2>Upcoming Events &amp; Announcements</h2>
                        <p>Stay informed about important school activities.</p>
                    </div>

                    @if (Route::has('admin.events.index'))
                        <a href="{{ route('admin.events.index') }}" class="section-link">
                            View All Events
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @endif
                </div>

                <div class="events-grid">
                    <div class="event-card">
                        <div class="event-date">
                            <strong>--</strong>
                            <span>Event</span>
                        </div>

                        <div class="event-content">
                            <span class="event-label">School Activities</span>
                            <h3>Upcoming Events</h3>
                            <p>
                                Upcoming school events will appear here when
                                event records are supplied by the dashboard controller.
                            </p>
                        </div>
                    </div>
                </div>

            </section>

        </div>
    </div>

    {{-- ======================================================
         DASHBOARD CHARTS
    ====================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            if (typeof Chart === 'undefined') {
                console.error('Chart.js could not be loaded.');
                return;
            }

            /*
             * Money formatter (same output as the PHP $money helper):
             * always the full amount, e.g. ₦1,500,000.00
             * `decimals` lets chart axes drop the ".00".
             */
            const formatMoney = function(value, decimals = 2) {
                return '₦' + Number(value || 0).toLocaleString('en-NG', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals
                });
            };

            const formatNumber = function(value) {
                return Number(value || 0).toLocaleString('en-NG', {
                    maximumFractionDigits: 0
                });
            };

            /*
             * Mini trend charts inside the stat cards.
             * The latest point is highlighted, and hovering shows the period
             * and value. Cards without at least two data points show a
             * placeholder instead of invented figures.
             */
            document.querySelectorAll('.stat-spark canvas').forEach(function(canvas) {
                const parse = function(raw) {
                    try {
                        const parsed = JSON.parse(raw || '[]');
                        return Array.isArray(parsed) ? parsed : Object.values(parsed || {});
                    } catch (e) {
                        return [];
                    }
                };

                const series = parse(canvas.dataset.spark)
                    .map(Number)
                    .filter(function(value) {
                        return !isNaN(value);
                    });

                if (series.length < 2) {
                    const note = document.createElement('div');
                    note.className = 'spark-empty';
                    note.textContent = 'No trend data yet';
                    canvas.replaceWith(note);
                    return;
                }

                let labels = parse(canvas.dataset.labels);

                if (labels.length !== series.length) {
                    labels = series.map(function(_, index) {
                        return 'Period ' + (index + 1);
                    });
                }

                const color = canvas.dataset.color || '#2563eb';
                const format = canvas.dataset.format === 'number' ? formatNumber : formatMoney;
                const lastIndex = series.length - 1;

                const ctx = canvas.getContext('2d');
                const gradient = ctx.createLinearGradient(
                    0, 0, 0, canvas.parentElement.clientHeight || 84
                );
                gradient.addColorStop(0, color + '40');
                gradient.addColorStop(1, color + '00');

                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: series,
                            borderColor: color,
                            backgroundColor: gradient,
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointRadius: series.map(function(_, index) {
                                return index === lastIndex ? 4 : 0;
                            }),
                            pointBackgroundColor: color,
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointHoverRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: {
                            padding: {
                                right: 6,
                                top: 4
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                displayColors: false,
                                padding: 8,
                                titleFont: {
                                    family: 'Inter',
                                    size: 10
                                },
                                bodyFont: {
                                    family: 'Inter',
                                    size: 11,
                                    weight: '700'
                                },
                                callbacks: {
                                    label: function(context) {
                                        return format(context.raw);
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                display: true,
                                grid: {
                                    display: false
                                },
                                border: {
                                    display: false
                                },
                                ticks: {
                                    color: '#9ca3af',
                                    autoSkip: false,
                                    maxRotation: 0,
                                    minRotation: 0,
                                    padding: 4,
                                    font: {
                                        family: 'Inter',
                                        size: 9,
                                        weight: '600'
                                    }
                                }
                            },
                            y: {
                                display: false,
                                beginAtZero: false
                            }
                        }
                    }
                });
            });

            const financeCanvas = document.getElementById('financeChart');
            const monthlyCanvas = document.getElementById('monthlyChart');

            const dailyIncome = Number(@json($dailyIncomeValue));
            const dailyExpenses = Number(@json($dailyExpensesValue));
            const totalIncome = Number(@json($totalIncomeValue));
            const totalExpenses = Number(@json($totalExpensesValue));

            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 20,
                            font: {
                                family: 'Inter',
                                size: 10
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + formatMoney(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            // Whole naira on the axis keeps the labels compact.
                            callback: function(value) {
                                return formatMoney(value, 0);
                            },
                            font: {
                                family: 'Inter',
                                size: 10
                            }
                        },
                        grid: {
                            color: '#f0f1f3',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                family: 'Inter',
                                size: 10
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            };

            /*
             * Financial comparison chart.
             * Compares today's totals with cumulative totals.
             */
            if (financeCanvas) {
                new Chart(financeCanvas, {
                    type: 'bar',
                    data: {
                        labels: ['Income', 'Expenses'],
                        datasets: [{
                                label: "Today's Figures",
                                data: [dailyIncome, dailyExpenses],
                                backgroundColor: ['#16a34a', '#dc2626'],
                                borderRadius: 6,
                                maxBarThickness: 38
                            },
                            {
                                label: 'Cumulative Figures',
                                data: [totalIncome, totalExpenses],
                                backgroundColor: ['rgba(22,163,74,.25)', 'rgba(220,38,38,.25)'],
                                borderColor: ['#16a34a', '#dc2626'],
                                borderWidth: 1,
                                borderRadius: 6,
                                maxBarThickness: 38
                            }
                        ]
                    },
                    options: commonOptions
                });
            }

            /*
             * Monthly chart.
             * Actual monthly values must be supplied by the controller.
             * Until then, no fabricated monthly figures are displayed.
             */
            if (monthlyCanvas) {
                const monthlyLabels = @json($monthlyLabels ?? []);
                const monthlyIncome = @json($monthlyIncome ?? []);
                const monthlyExpenses = @json($monthlyExpenses ?? []);

                const hasMonthlyData = Array.isArray(monthlyLabels) && monthlyLabels.length > 0;

                new Chart(monthlyCanvas, {
                    type: 'bar',
                    data: {
                        labels: hasMonthlyData ? monthlyLabels : ['No monthly data available'],
                        datasets: [{
                                label: 'Income',
                                data: hasMonthlyData ? monthlyIncome : [0],
                                backgroundColor: '#16a34a',
                                borderRadius: 5,
                                maxBarThickness: 28
                            },
                            {
                                label: 'Expenses',
                                data: hasMonthlyData ? monthlyExpenses : [0],
                                backgroundColor: '#dc2626',
                                borderRadius: 5,
                                maxBarThickness: 28
                            }
                        ]
                    },
                    options: commonOptions
                });
            }

        });
    </script>

@endsection
