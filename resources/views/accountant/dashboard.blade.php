@extends('layouts.accountants')

@section('title', 'Accountant Dashboard')

@section('content')

    {{-- External assets --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @php
        use Illuminate\Support\Facades\Route;

        /*
        |--------------------------------------------------------------------------
        | Financial dashboard values
        |--------------------------------------------------------------------------
        */

        /*
        | Money formatter
        | Always shows the full, real amount (no K / M / B abbreviations).
        | e.g. ₦85,000.00  |  ₦150,000.00  |  ₦2,500,000.00  |  ₦-12,500.50
        */
        $money = function ($amount) {
            $amount = (float) ($amount ?? 0);

            return '₦' . ($amount < 0 ? '-' : '') . number_format(abs($amount), 2);
        };

        $totalIncomeValue = (float) ($totalIncome ?? 0);
        $totalExpensesValue = (float) ($totalExpenses ?? 0);
        $outstandingFeesValue = (float) ($outstandingFees ?? 0);
        $netBalanceValue = (float) ($netBalance ?? $totalIncomeValue - $totalExpensesValue);

        $incomeChangeValue = (float) ($incomeChange ?? 0);
        $expenseChangeValue = (float) ($expenseChange ?? 0);
        $pendingPercentageValue = (float) ($pendingPercentage ?? 0);

        $unpaidInvoiceCountValue = (int) ($unpaidInvoiceCount ?? 0);
        $paidInvoiceCountValue = (int) ($paidInvoiceCount ?? 0);
        $pendingInvoiceCountValue = (int) ($pendingInvoiceCount ?? 0);
        $overdueInvoiceCountValue = (int) ($overdueInvoiceCount ?? 0);

        $financialTotal = $totalIncomeValue + $totalExpensesValue;
        $incomePercentage = $financialTotal > 0 ? ($totalIncomeValue / $financialTotal) * 100 : 0;
        $expensePercentage = $financialTotal > 0 ? ($totalExpensesValue / $financialTotal) * 100 : 0;

        /*
        |--------------------------------------------------------------------------
        | Chart data
        |--------------------------------------------------------------------------
        | These arrays are supplied by AccountantDashboardController.
        | Empty arrays remain empty; the dashboard does not invent records.
        */

        $chartLabelsData = array_values((array) ($chartLabels ?? []));
        $chartIncomeData = array_values((array) ($chartIncome ?? []));
        $chartExpensesData = array_values((array) ($chartExpenses ?? []));

        $monthlyLabelsData = array_values((array) ($monthlyLabels ?? []));
        $monthlyIncomeData = array_values((array) ($monthlyIncome ?? []));
        $monthlyExpensesData = array_values((array) ($monthlyExpenses ?? []));

        $expenseCategoryLabelsData = array_values((array) ($expenseCategoryLabels ?? []));
        $expenseCategoryTotalsData = array_values((array) ($expenseCategoryTotals ?? []));

        $feeCategoryLabelsData = array_values((array) ($feeCategoryLabels ?? []));
        $feeCategoryTotalsData = array_values((array) ($feeCategoryTotals ?? []));

        /*
        |--------------------------------------------------------------------------
        | Summary cards
        |--------------------------------------------------------------------------
        | Order matters: Total Income is the featured card, followed by Net Balance.
        | Each card's "key" maps to a CSS grid area in the overview grid.
        */

        $statCards = [
            [
                'key' => 'income',
                'label' => 'Total Income',
                'value' => $money($totalIncomeValue),
                'note' => 'Income recorded for the selected period',
                'icon' => 'fa-wallet',
                'iconClass' => 'green',
                'change' => $incomeChangeValue,
                'changeLabel' => 'vs previous period',
                'tone' => $incomeChangeValue >= 0 ? 'positive' : 'negative',
                'featured' => true,
            ],
            [
                'key' => 'net',
                'label' => 'Net Balance',
                'value' => $money($netBalanceValue),
                'note' => 'Total income less total expenses',
                'icon' => 'fa-scale-balanced',
                'iconClass' => $netBalanceValue >= 0 ? 'green' : 'red',
                'change' => null,
                'changeLabel' => $netBalanceValue >= 0 ? 'Positive balance' : 'Negative balance',
                'tone' => $netBalanceValue >= 0 ? 'positive' : 'negative',
            ],
            [
                'key' => 'expenses',
                'label' => 'Total Expenses',
                'value' => $money($totalExpensesValue),
                'note' => 'Expenses recorded for the selected period',
                'icon' => 'fa-receipt',
                'iconClass' => 'red',
                'change' => $expenseChangeValue,
                'changeLabel' => 'vs previous period',
                'tone' => $expenseChangeValue <= 0 ? 'positive' : 'negative',
            ],
            [
                'key' => 'outstanding',
                'label' => 'Outstanding Fees',
                'value' => $money($outstandingFeesValue),
                'note' => number_format($unpaidInvoiceCountValue) . ' outstanding invoices',
                'icon' => 'fa-file-invoice-dollar',
                'iconClass' => 'orange',
                'change' => $pendingPercentageValue,
                'changeLabel' => 'pending',
                'tone' => 'warning',
                'isPending' => true,
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Quick actions (only routes that exist are shown)
        |--------------------------------------------------------------------------
        */

        $quickActions = collect([
            ['route' => 'accountant.payments.create', 'icon' => 'fa-money-bill-transfer', 'label' => 'Record Payment'],
            ['route' => 'accountant.expenses.create', 'icon' => 'fa-receipt', 'label' => 'Record Expense'],
            ['route' => 'accountant.invoices.index', 'icon' => 'fa-file-invoice', 'label' => 'Manage Invoices'],
        ])->filter(fn($action) => Route::has($action['route']));
    @endphp

    <style>
        .accountant-dashboard,
        .accountant-dashboard * {
            box-sizing: border-box;
        }

        .accountant-dashboard {
            width: 100%;
            min-height: 100%;
            padding: 26px;
            background: #f5f7fb;
            color: #1f2937;
            font-family: 'Inter', sans-serif;
        }

        .accountant-dashboard a {
            text-decoration: none;
        }

        .accountant-dashboard button,
        .accountant-dashboard select {
            font: inherit;
        }

        .accountant-container {
            width: 100%;
            max-width: 1700px;
            margin: 0 auto;
        }

        /* --------------------------------------------------
                   HEADER
                -------------------------------------------------- */

        .accountant-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 26px;
        }

        .accountant-heading h1 {
            margin: 0;
            color: #111827;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .accountant-heading p {
            margin: 7px 0 0;
            color: #6b7280;
            font-size: 13px;
            line-height: 1.6;
        }

        .accountant-eyebrow {
            display: block;
            margin-bottom: 7px;
            color: #2563eb;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .accountant-header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .period-select {
            min-width: 165px;
            height: 42px;
            padding: 0 35px 0 13px;
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            outline: none;
            background: #fff;
            color: #374151;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .period-select:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
        }

        /* --------------------------------------------------
                   SECTION HEADINGS
                -------------------------------------------------- */

        .accountant-section {
            margin-bottom: 27px;
        }

        .accountant-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 16px;
        }

        .accountant-section-heading h2 {
            margin: 0;
            color: #111827;
            font-size: 17px;
            font-weight: 700;
        }

        .accountant-section-heading p {
            margin: 5px 0 0;
            color: #9ca3af;
            font-size: 11px;
        }

        .accountant-section-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #2563eb;
            font-size: 11px;
            font-weight: 700;
        }

        .accountant-section-link:hover {
            color: #1d4ed8;
        }

        /* --------------------------------------------------
                   OVERVIEW GRID (two columns)

                   Left column : Total Income (featured, full height)
                   Right column: Net Balance, then the three quick actions
                                 stacked with equal heights
                   Second row  : Total Expenses | Outstanding Fees
                -------------------------------------------------- */

        .accountant-overview-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            grid-template-areas:
                "income net"
                "income actions"
                "expenses outstanding";
            gap: 16px;
            margin-bottom: 28px;
        }

        .accountant-stat-card[data-area="income"] {
            grid-area: income;
        }

        .accountant-stat-card[data-area="net"] {
            grid-area: net;
        }

        .accountant-stat-card[data-area="expenses"] {
            grid-area: expenses;
        }

        .accountant-stat-card[data-area="outstanding"] {
            grid-area: outstanding;
        }

        .accountant-actions {
            display: grid;
            grid-area: actions;
            grid-auto-rows: 1fr;
            gap: 10px;
            min-width: 0;
        }

        .accountant-quick-action {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            min-height: 64px;
            padding: 12px 15px;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
            background: #fff;
            color: #374151;
            transition: .2s ease;
        }

        .accountant-quick-action:hover {
            border-color: #93c5fd;
            background: #fafdff;
            transform: translateY(-2px);
        }

        .accountant-quick-action-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 9px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 15px;
        }

        .accountant-quick-action-label {
            flex: 1;
            font-size: 12px;
            font-weight: 700;
        }

        .accountant-quick-action-arrow {
            color: #9ca3af;
            font-size: 11px;
        }

        /* --------------------------------------------------
                   SUMMARY CARDS
                -------------------------------------------------- */

        .accountant-stat-card {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            min-width: 0;
            padding: 19px;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
            background: #fff;
            transition: .2s ease;
        }

        .accountant-stat-card:hover {
            border-color: #bfdbfe;
            transform: translateY(-2px);
        }

        .accountant-stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            min-width: 43px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 16px;
        }

        .accountant-stat-icon.green {
            background: #ecfdf5;
            color: #059669;
        }

        .accountant-stat-icon.red {
            background: #fef2f2;
            color: #dc2626;
        }

        .accountant-stat-icon.orange {
            background: #fff7ed;
            color: #ea580c;
        }

        .accountant-stat-content {
            display: flex;
            flex: 1;
            flex-direction: column;
            align-self: stretch;
            min-width: 0;
        }

        .accountant-stat-content p {
            margin: 1px 0 8px;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
        }

        .accountant-stat-content h2 {
            margin: 0;
            color: #111827;
            font-size: 20px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .accountant-stat-content small {
            display: block;
            margin-top: 7px;
            color: #9ca3af;
            font-size: 10px;
            line-height: 1.5;
        }

        .accountant-stat-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin-top: 11px;
        }

        .accountant-trend {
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

        .accountant-trend.positive {
            background: #dcfce7;
            color: #166534;
        }

        .accountant-trend.negative {
            background: #fee2e2;
            color: #991b1b;
        }

        .accountant-trend.warning {
            background: #fef3c7;
            color: #92400e;
        }

        .accountant-trend i {
            font-size: 8px;
        }

        .accountant-trend-period {
            color: #9ca3af;
            font-size: 10px;
        }

        /* Featured (Total Income) card */

        .accountant-stat-card.featured {
            flex-direction: column;
            gap: 18px;
            padding: 28px;
            border-color: #bbf7d0;
            background: linear-gradient(160deg, #f0fdf4 0%, #fff 60%);
        }

        .accountant-stat-card.featured .accountant-stat-icon {
            width: 54px;
            height: 54px;
            min-width: 54px;
            border-radius: 13px;
            font-size: 21px;
        }

        .accountant-stat-card.featured .accountant-stat-content {
            width: 100%;
        }

        .accountant-stat-card.featured .accountant-stat-content p {
            font-size: 12px;
        }

        /* Full amounts are longer than abbreviated ones, so the size scales with the viewport. */
        .accountant-stat-card.featured .accountant-stat-content h2 {
            font-size: clamp(24px, 2.6vw, 33px);
            letter-spacing: -.6px;
        }

        .accountant-stat-card.featured .accountant-stat-content small {
            font-size: 11px;
        }

        .accountant-income-share {
            margin-top: auto;
            padding-top: 22px;
        }

        .accountant-income-share-bar {
            display: flex;
            width: 100%;
            height: 9px;
            overflow: hidden;
            border-radius: 20px;
            background: #fee2e2;
        }

        .accountant-income-share-bar span {
            display: block;
            height: 100%;
            background: #16a34a;
        }

        .accountant-income-share-labels {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 8px;
            color: #6b7280;
            font-size: 10px;
            font-weight: 600;
        }

        /* --------------------------------------------------
                   DASHBOARD PANELS AND CHARTS
                -------------------------------------------------- */

        .accountant-panel {
            min-width: 0;
            padding: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
            background: #fff;
        }

        .accountant-panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 15px;
            margin-bottom: 17px;
            border-bottom: 1px solid #f0f1f3;
        }

        .accountant-panel-header h3 {
            margin: 0;
            color: #111827;
            font-size: 13px;
            font-weight: 700;
        }

        .accountant-panel-header p {
            margin: 5px 0 0;
            color: #9ca3af;
            font-size: 10px;
        }

        .accountant-chart-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(280px, 1fr);
            gap: 16px;
            margin-bottom: 17px;
        }

        .accountant-chart-container {
            position: relative;
            width: 100%;
            height: 290px;
        }

        .accountant-chart-container.medium {
            height: 280px;
        }

        .accountant-chart-container.small {
            height: 265px;
        }

        .accountant-donut-container {
            position: relative;
            width: 100%;
            height: 260px;
        }

        .accountant-chart-legend {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
        }

        .accountant-legend-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #6b7280;
            font-size: 10px;
        }

        .accountant-legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .accountant-legend-dot.income {
            background: #16a34a;
        }

        .accountant-legend-dot.expenses {
            background: #dc2626;
        }

        .accountant-two-column-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 17px;
        }

        .accountant-monthly-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        /* --------------------------------------------------
                   FINANCIAL SUMMARY
                -------------------------------------------------- */

        .accountant-finance-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .accountant-finance-summary-item {
            min-width: 0;
            padding: 13px;
            border-radius: 9px;
            background: #ecfdf5;
        }

        .accountant-finance-summary-item.expense {
            background: #fef2f2;
        }

        .accountant-finance-summary-item span {
            display: block;
            margin-bottom: 7px;
            color: #6b7280;
            font-size: 10px;
            font-weight: 600;
        }

        .accountant-finance-summary-item strong {
            display: block;
            color: #15803d;
            font-size: 13px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .accountant-finance-summary-item.expense strong {
            color: #dc2626;
        }

        .accountant-balance-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 8px 5px;
        }

        .accountant-balance-donut {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 165px;
            height: 165px;
            border-radius: 50%;
        }

        .accountant-balance-donut::before {
            position: absolute;
            width: 121px;
            height: 121px;
            border-radius: 50%;
            background: #fff;
            content: "";
        }

        .accountant-balance-center {
            position: relative;
            z-index: 1;
            max-width: 104px;
            text-align: center;
        }

        /* Full amounts must fit inside the donut hole, so the text is smaller and wraps if needed. */
        .accountant-balance-center strong {
            display: block;
            color: #111827;
            font-size: 11px;
            font-weight: 800;
            line-height: 1.35;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .accountant-balance-center span {
            display: block;
            margin-top: 5px;
            color: #9ca3af;
            font-size: 10px;
        }

        .accountant-balance-legend {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 14px;
            margin-top: 14px;
        }

        /* --------------------------------------------------
                   INSIGHT PANEL
                -------------------------------------------------- */

        .accountant-insight {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 19px;
            border: 1px solid #dbeafe;
            border-radius: 11px;
            background: #eff6ff;
        }

        .accountant-insight-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 9px;
            background: #fff;
            color: #2563eb;
            font-size: 16px;
        }

        .accountant-insight h3 {
            margin: 1px 0 6px;
            color: #1e3a8a;
            font-size: 12px;
            font-weight: 800;
        }

        .accountant-insight p {
            margin: 0;
            color: #4b5563;
            font-size: 11px;
            line-height: 1.8;
        }

        /* --------------------------------------------------
                   EMPTY STATES
                -------------------------------------------------- */

        .accountant-empty {
            display: none;
            padding: 25px 12px;
            color: #9ca3af;
            font-size: 11px;
            line-height: 1.6;
            text-align: center;
        }

        .accountant-empty i {
            display: block;
            margin-bottom: 9px;
            font-size: 23px;
        }

        /* --------------------------------------------------
                   RESPONSIVE DESIGN
                -------------------------------------------------- */

        @media (max-width: 950px) {
            .accountant-chart-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 800px) {
            .accountant-overview-grid {
                grid-template-columns: 1fr;
                grid-template-areas:
                    "income"
                    "net"
                    "actions"
                    "expenses"
                    "outstanding";
            }

            .accountant-two-column-grid,
            .accountant-monthly-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .accountant-dashboard {
                padding: 15px;
            }

            .accountant-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .accountant-heading h1 {
                font-size: 23px;
            }

            .accountant-header-actions,
            .period-select {
                width: 100%;
            }

            .accountant-panel {
                padding: 16px;
            }

            .accountant-stat-card.featured {
                padding: 22px;
            }

            .accountant-stat-card.featured .accountant-stat-content h2 {
                font-size: 26px;
            }

            .accountant-chart-container {
                height: 255px;
            }

            .accountant-chart-container.medium,
            .accountant-chart-container.small {
                height: 245px;
            }

            .accountant-section-heading {
                align-items: flex-start;
            }
        }

        @media (max-width: 380px) {
            .accountant-stat-card {
                padding: 15px;
            }

            .accountant-stat-content h2 {
                font-size: 17px;
            }

            .accountant-finance-summary {
                grid-template-columns: 1fr;
            }

            .accountant-panel-header {
                flex-direction: column;
            }
        }
    </style>

    <div class="accountant-dashboard">
        <div class="accountant-container">

            {{-- ==================================================
                 PAGE HEADER
            ================================================== --}}
            <header class="accountant-header">
                <div class="accountant-heading">
                    <span class="accountant-eyebrow">Financial Overview</span>
                    <h1>Accountant Dashboard</h1>
                    <p>
                        Welcome,
                        {{ $accountantName ?? (auth()->user()->first_name ?? (auth()->user()->name ?? 'Accountant')) }}.
                        Monitor school income, expenses, fee collection and financial performance.
                    </p>
                </div>

                <form class="accountant-header-actions" method="GET" action="{{ route('accountant.dashboard') }}">
                    <select class="period-select" name="period" onchange="this.form.submit()"
                        aria-label="Select financial period">
                        <option value="month" @selected(($period ?? 'month') === 'month')>This Month</option>
                        <option value="quarter" @selected(($period ?? 'month') === 'quarter')>This Quarter</option>
                        <option value="year" @selected(($period ?? 'month') === 'year')>This Year</option>
                    </select>
                </form>
            </header>

            {{-- ==================================================
                 OVERVIEW: STATISTICS + QUICK ACTIONS (two columns)
            ================================================== --}}
            <section class="accountant-overview-grid" aria-label="Financial overview">

                @foreach ($statCards as $card)
                    @php
                        $isFeatured = !empty($card['featured']);
                        $changeValue = (float) ($card['change'] ?? 0);
                        $changeIcon =
                            $changeValue > 0
                                ? 'fa-arrow-trend-up'
                                : ($changeValue < 0
                                    ? 'fa-arrow-trend-down'
                                    : 'fa-minus');

                        $changeText = ($changeValue > 0 ? '+' : '') . number_format($changeValue, 1) . '%';
                    @endphp

                    <article class="accountant-stat-card {{ $isFeatured ? 'featured' : '' }}"
                        data-area="{{ $card['key'] }}">
                        <div class="accountant-stat-icon {{ $card['iconClass'] }}">
                            <i class="fa-solid {{ $card['icon'] }}"></i>
                        </div>

                        <div class="accountant-stat-content">
                            <p>{{ $card['label'] }}</p>
                            <h2>{{ $card['value'] }}</h2>
                            <small>{{ $card['note'] }}</small>

                            <div class="accountant-stat-meta">
                                @if (!empty($card['isPending']))
                                    <span class="accountant-trend warning">
                                        <i class="fa-solid fa-clock"></i>
                                        {{ number_format($changeValue, 1) }}% pending
                                    </span>
                                @elseif ($card['change'] !== null)
                                    <span class="accountant-trend {{ $card['tone'] }}">
                                        <i class="fa-solid {{ $changeIcon }}"></i>
                                        {{ $changeText }}
                                    </span>
                                    <span class="accountant-trend-period">{{ $card['changeLabel'] }}</span>
                                @else
                                    <span class="accountant-trend {{ $card['tone'] }}">
                                        <i class="fa-solid fa-scale-balanced"></i>
                                        {{ $card['changeLabel'] }}
                                    </span>
                                @endif
                            </div>

                            @if ($isFeatured)
                                <div class="accountant-income-share">
                                    <div class="accountant-income-share-bar" role="img"
                                        aria-label="Income is {{ number_format($incomePercentage, 1) }}% of total income and expenses">
                                        <span style="width: {{ $incomePercentage }}%"></span>
                                    </div>
                                    <div class="accountant-income-share-labels">
                                        <span>Income {{ number_format($incomePercentage, 1) }}%</span>
                                        <span>Expenses {{ number_format($expensePercentage, 1) }}%</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach

                {{-- Quick actions: equal-height rows filling the space beside Total Income --}}
                @if ($quickActions->isNotEmpty())
                    <nav class="accountant-actions" aria-label="Quick actions">
                        @foreach ($quickActions as $action)
                            <a href="{{ route($action['route']) }}" class="accountant-quick-action">
                                <span class="accountant-quick-action-icon">
                                    <i class="fa-solid {{ $action['icon'] }}"></i>
                                </span>
                                <span class="accountant-quick-action-label">{{ $action['label'] }}</span>
                                <i class="fa-solid fa-chevron-right accountant-quick-action-arrow"></i>
                            </a>
                        @endforeach
                    </nav>
                @endif

            </section>

            {{-- ==================================================
                 FINANCIAL OVERVIEW
            ================================================== --}}
            <section class="accountant-section">

                <div class="accountant-section-heading">
                    <div>
                        <h2>Financial Overview</h2>
                        <p>Income and expenses for the selected financial period.</p>
                    </div>

                    @if (Route::has('accountant.reports.index'))
                        <a href="{{ route('accountant.reports.index') }}" class="accountant-section-link">
                            View Reports
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @endif
                </div>

                <div class="accountant-chart-grid">

                    {{-- Income and expenses chart --}}
                    <article class="accountant-panel">
                        <div class="accountant-panel-header">
                            <div>
                                <h3>Income vs Expenses</h3>
                                <p>Financial performance for the selected period</p>
                            </div>

                            <div class="accountant-chart-legend">
                                <span class="accountant-legend-item">
                                    <i class="accountant-legend-dot income"></i>
                                    Income
                                </span>
                                <span class="accountant-legend-item">
                                    <i class="accountant-legend-dot expenses"></i>
                                    Expenses
                                </span>
                            </div>
                        </div>

                        <div class="accountant-chart-container">
                            <canvas id="incomeExpenseChart"></canvas>
                        </div>

                        <div id="financialChartEmpty" class="accountant-empty">
                            <i class="fa-solid fa-chart-line"></i>
                            No financial chart data is available for this period.
                        </div>
                    </article>

                    {{-- Financial summary --}}
                    <article class="accountant-panel">
                        <div class="accountant-panel-header">
                            <div>
                                <h3>Financial Summary</h3>
                                <p>Income, expenses and net balance</p>
                            </div>
                        </div>

                        <div class="accountant-finance-summary">
                            <div class="accountant-finance-summary-item">
                                <span>Total Income</span>
                                <strong>{{ $money($totalIncomeValue) }}</strong>
                            </div>

                            <div class="accountant-finance-summary-item expense">
                                <span>Total Expenses</span>
                                <strong>{{ $money($totalExpensesValue) }}</strong>
                            </div>
                        </div>

                        <div class="accountant-balance-wrap">
                            <div class="accountant-balance-donut"
                                style="background: conic-gradient(
                                    #16a34a 0% {{ $incomePercentage }}%,
                                    #dc2626 {{ $incomePercentage }}% 100%
                                );">
                                <div class="accountant-balance-center">
                                    <strong>{{ $money($netBalanceValue) }}</strong>
                                    <span>Net Balance</span>
                                </div>
                            </div>

                            <div class="accountant-balance-legend">
                                <span class="accountant-legend-item">
                                    <i class="accountant-legend-dot income"></i>
                                    Income {{ number_format($incomePercentage, 1) }}%
                                </span>

                                <span class="accountant-legend-item">
                                    <i class="accountant-legend-dot expenses"></i>
                                    Expenses {{ number_format($expensePercentage, 1) }}%
                                </span>
                            </div>
                        </div>
                    </article>

                </div>
            </section>

            {{-- ==================================================
                 FEE COLLECTION AND INVOICE STATUS
            ================================================== --}}
            <section class="accountant-section">

                <div class="accountant-section-heading">
                    <div>
                        <h2>Fee Collection</h2>
                        <p>Track collections by fee category and invoice status.</p>
                    </div>
                </div>

                <div class="accountant-two-column-grid">

                    <article class="accountant-panel">
                        <div class="accountant-panel-header">
                            <div>
                                <h3>Fee Collection by Category</h3>
                                <p>Successful payments grouped by fee category</p>
                            </div>
                        </div>

                        <div class="accountant-chart-container medium" id="feeChartContainer">
                            <canvas id="feeChart"></canvas>
                        </div>

                        <div id="feeChartEmpty" class="accountant-empty">
                            <i class="fa-solid fa-money-check-dollar"></i>
                            No fee category data is available. Check the payment-to-fee-category relationship.
                        </div>
                    </article>

                    <article class="accountant-panel">
                        <div class="accountant-panel-header">
                            <div>
                                <h3>Invoice Collection Status</h3>
                                <p>Paid, pending and overdue invoices</p>
                            </div>
                        </div>

                        <div class="accountant-chart-container medium">
                            <canvas id="collectionChart"></canvas>
                        </div>
                    </article>

                </div>
            </section>

            {{-- ==================================================
                 EXPENSE BREAKDOWN AND MONTHLY TRENDS
            ================================================== --}}
            <section class="accountant-section">

                <div class="accountant-section-heading">
                    <div>
                        <h2>Expense Analysis</h2>
                        <p>Review spending categories and monthly financial movement.</p>
                    </div>
                </div>

                <div class="accountant-two-column-grid">

                    <article class="accountant-panel">
                        <div class="accountant-panel-header">
                            <div>
                                <h3>Expense Breakdown</h3>
                                <p>Expenses grouped by category</p>
                            </div>
                        </div>

                        <div class="accountant-donut-container" id="expenseChartContainer">
                            <canvas id="expenseChart"></canvas>
                        </div>

                        <div id="expenseChartEmpty" class="accountant-empty">
                            <i class="fa-solid fa-chart-pie"></i>
                            No expense category data is available for this period.
                        </div>
                    </article>

                    <article class="accountant-panel">
                        <div class="accountant-panel-header">
                            <div>
                                <h3>Monthly Income</h3>
                                <p>Income trend for the current year</p>
                            </div>
                        </div>

                        <div class="accountant-chart-container small">
                            <canvas id="monthlyIncomeChart"></canvas>
                        </div>
                    </article>

                </div>

                <div class="accountant-monthly-grid">
                    <article class="accountant-panel">
                        <div class="accountant-panel-header">
                            <div>
                                <h3>Monthly Expenses</h3>
                                <p>Expense trend for the current year</p>
                            </div>
                        </div>

                        <div class="accountant-chart-container small">
                            <canvas id="monthlyExpenseChart"></canvas>
                        </div>
                    </article>

                    <article class="accountant-panel">
                        <div class="accountant-panel-header">
                            <div>
                                <h3>Financial Performance</h3>
                                <p>Selected period summary</p>
                            </div>
                        </div>

                        <div class="accountant-finance-summary">
                            <div class="accountant-finance-summary-item">
                                <span>Income</span>
                                <strong>{{ $money($totalIncomeValue) }}</strong>
                            </div>

                            <div class="accountant-finance-summary-item expense">
                                <span>Expenses</span>
                                <strong>{{ $money($totalExpensesValue) }}</strong>
                            </div>

                            <div class="accountant-finance-summary-item">
                                <span>Paid Invoices</span>
                                <strong>{{ number_format($paidInvoiceCountValue) }}</strong>
                            </div>

                            <div class="accountant-finance-summary-item expense">
                                <span>Overdue Invoices</span>
                                <strong>{{ number_format($overdueInvoiceCountValue) }}</strong>
                            </div>
                        </div>
                    </article>
                </div>
            </section>

            {{-- ==================================================
                 FINANCIAL INSIGHT
            ================================================== --}}
            <section class="accountant-insight">
                <div class="accountant-insight-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <div>
                    <h3>Financial Performance Insight</h3>
                    <p>
                        For the selected period, recorded income is
                        <strong>{{ $money($totalIncomeValue) }}</strong>,
                        expenses are
                        <strong>{{ $money($totalExpensesValue) }}</strong>,
                        and the net balance is
                        <strong>{{ $money($netBalanceValue) }}</strong>.
                        There are {{ number_format($unpaidInvoiceCountValue) }} outstanding invoices
                        totalling <strong>{{ $money($outstandingFeesValue) }}</strong>.
                        These figures reflect the records and status values included in the controller queries.
                    </p>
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

            Chart.defaults.font.family = 'Inter';
            Chart.defaults.font.size = 10;
            Chart.defaults.plugins.legend.labels.usePointStyle = true;

            const chartLabels = @json($chartLabelsData);
            const chartIncome = @json($chartIncomeData);
            const chartExpenses = @json($chartExpensesData);

            const monthlyLabels = @json($monthlyLabelsData);
            const monthlyIncome = @json($monthlyIncomeData);
            const monthlyExpenses = @json($monthlyExpensesData);

            const expenseLabels = @json($expenseCategoryLabelsData);
            const expenseTotals = @json($expenseCategoryTotalsData);

            const feeLabels = @json($feeCategoryLabelsData);
            const feeTotals = @json($feeCategoryTotalsData);

            const collectionValues = @json([$paidInvoiceCountValue, $pendingInvoiceCountValue, $overdueInvoiceCountValue]);

            /*
             * Money formatter (same rule as the PHP $money helper):
             * always the full, real amount with thousands separators, never K / M / B.
             * Tooltips use 2 decimals; axis ticks use 0 decimals to stay compact.
             */
            const formatMoney = function(value, decimals = 2) {
                const amount = Number(value || 0);
                const sign = amount < 0 ? '-' : '';

                return '₦' + sign + Math.abs(amount).toLocaleString('en-NG', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals
                });
            };

            const moneyAxis = {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return formatMoney(value, 0);
                    },
                    color: '#9ca3af',
                    font: {
                        family: 'Inter',
                        size: 9
                    }
                },
                grid: {
                    color: '#f0f1f3',
                    drawBorder: false
                }
            };

            const noXGrid = {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#9ca3af',
                    font: {
                        family: 'Inter',
                        size: 9
                    }
                }
            };

            const baseOptions = {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + formatMoney(context.raw);
                            }
                        }
                    },
                    legend: {
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 16,
                            font: {
                                family: 'Inter',
                                size: 9
                            }
                        }
                    }
                }
            };

            /*
             * Income and expenses for the selected financial period.
             */
            const incomeExpenseCanvas = document.getElementById('incomeExpenseChart');

            if (incomeExpenseCanvas && chartLabels.length > 0) {
                new Chart(incomeExpenseCanvas, {
                    type: 'line',
                    data: {
                        labels: chartLabels,
                        datasets: [{
                                label: 'Income',
                                data: chartIncome,
                                borderColor: '#16a34a',
                                backgroundColor: 'rgba(22,163,74,.10)',
                                borderWidth: 2.5,
                                tension: .35,
                                fill: true,
                                pointRadius: 2,
                                pointHoverRadius: 5
                            },
                            {
                                label: 'Expenses',
                                data: chartExpenses,
                                borderColor: '#dc2626',
                                backgroundColor: 'rgba(220,38,38,.08)',
                                borderWidth: 2.5,
                                tension: .35,
                                fill: true,
                                pointRadius: 2,
                                pointHoverRadius: 5
                            }
                        ]
                    },
                    options: {
                        ...baseOptions,
                        plugins: {
                            ...baseOptions.plugins,
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: moneyAxis,
                            x: noXGrid
                        }
                    }
                });
            } else {
                const empty = document.getElementById('financialChartEmpty');
                if (empty) empty.style.display = 'block';
                if (incomeExpenseCanvas) incomeExpenseCanvas.style.display = 'none';
            }

            /*
             * Expense category breakdown.
             */
            const expenseCanvas = document.getElementById('expenseChart');

            if (expenseCanvas && expenseLabels.length > 0) {
                new Chart(expenseCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: expenseLabels,
                        datasets: [{
                            label: 'Expenses',
                            data: expenseTotals,
                            backgroundColor: [
                                '#2563eb', '#16a34a', '#f59e0b', '#dc2626',
                                '#7c3aed', '#0891b2', '#ea580c', '#64748b'
                            ],
                            borderWidth: 0,
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        ...baseOptions,
                        cutout: '68%',
                        plugins: {
                            ...baseOptions.plugins,
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            } else {
                const empty = document.getElementById('expenseChartEmpty');
                if (empty) empty.style.display = 'block';
                if (expenseCanvas) expenseCanvas.style.display = 'none';
            }

            /*
             * Successful payments grouped by fee category.
             */
            const feeCanvas = document.getElementById('feeChart');

            if (feeCanvas && feeLabels.length > 0) {
                new Chart(feeCanvas, {
                    type: 'bar',
                    data: {
                        labels: feeLabels,
                        datasets: [{
                            label: 'Amount Collected',
                            data: feeTotals,
                            backgroundColor: '#2563eb',
                            borderRadius: 6,
                            maxBarThickness: 42
                        }]
                    },
                    options: {
                        ...baseOptions,
                        plugins: {
                            ...baseOptions.plugins,
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: moneyAxis,
                            x: noXGrid
                        }
                    }
                });
            } else {
                const empty = document.getElementById('feeChartEmpty');
                if (empty) empty.style.display = 'block';
                if (feeCanvas) feeCanvas.style.display = 'none';
            }

            /*
             * Invoice counts by status.
             */
            const collectionCanvas = document.getElementById('collectionChart');

            if (collectionCanvas) {
                new Chart(collectionCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: ['Paid', 'Pending', 'Overdue'],
                        datasets: [{
                            data: collectionValues,
                            backgroundColor: ['#16a34a', '#f59e0b', '#ef4444'],
                            borderWidth: 0,
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        ...baseOptions,
                        cutout: '65%',
                        plugins: {
                            ...baseOptions.plugins,
                            legend: {
                                position: 'bottom'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.label + ': ' + Number(context.raw || 0)
                                            .toLocaleString('en-NG');
                                    }
                                }
                            }
                        }
                    }
                });
            }

            /*
             * Monthly income chart.
             * Values are taken directly from the controller.
             */
            const monthlyIncomeCanvas = document.getElementById('monthlyIncomeChart');

            if (monthlyIncomeCanvas) {
                new Chart(monthlyIncomeCanvas, {
                    type: 'line',
                    data: {
                        labels: monthlyLabels,
                        datasets: [{
                            label: 'Income',
                            data: monthlyIncome,
                            borderColor: '#16a34a',
                            backgroundColor: 'rgba(22,163,74,.12)',
                            borderWidth: 2.5,
                            tension: .35,
                            fill: true,
                            pointRadius: 2,
                            pointHoverRadius: 5
                        }]
                    },
                    options: {
                        ...baseOptions,
                        plugins: {
                            ...baseOptions.plugins,
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: moneyAxis,
                            x: noXGrid
                        }
                    }
                });
            }

            /*
             * Monthly expenses chart.
             */
            const monthlyExpenseCanvas = document.getElementById('monthlyExpenseChart');

            if (monthlyExpenseCanvas) {
                new Chart(monthlyExpenseCanvas, {
                    type: 'line',
                    data: {
                        labels: monthlyLabels,
                        datasets: [{
                            label: 'Expenses',
                            data: monthlyExpenses,
                            borderColor: '#dc2626',
                            backgroundColor: 'rgba(220,38,38,.10)',
                            borderWidth: 2.5,
                            tension: .35,
                            fill: true,
                            pointRadius: 2,
                            pointHoverRadius: 5
                        }]
                    },
                    options: {
                        ...baseOptions,
                        plugins: {
                            ...baseOptions.plugins,
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: moneyAxis,
                            x: noXGrid
                        }
                    }
                });
            }

        });
    </script>

@endsection
