@extends(request()->routeIs('admin.*') ? 'layouts.admin' : 'layouts.accountants')

@section('title', 'Financial Report')

@section('content')

    <style>
        /* Scoped to .fr-page so the layout is untouched */
        .fr-page {
            --f-card: #ffffff;
            --f-soft: #f9fafb;
            --f-text: #111827;
            --f-muted: #6b7280;
            --f-border: #e5e7eb;
            --f-input: #ffffff;
            --f-primary: #2563eb;
            --f-primary-hover: #1d4ed8;
            --f-green: #16a34a;
            --f-red: #dc2626;
            --f-amber: #d97706;

            max-width: 1250px;
            margin: 0 auto;
            padding: 30px 20px;
            color: var(--f-text);
        }

        body.dark .fr-page {
            --f-card: #1b1f24;
            --f-soft: #12151a;
            --f-text: #e8eaed;
            --f-muted: #9aa1ac;
            --f-border: #2c323b;
            --f-input: #12151a;
        }

        .fr-page *,
        .fr-page *::before,
        .fr-page *::after {
            box-sizing: border-box;
        }

        .fr-page a {
            text-decoration: none;
            color: inherit;
        }

        .fr-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .fr-head h1 {
            font-size: 25px;
            margin: 0 0 6px;
        }

        .fr-head p {
            margin: 0;
            color: var(--f-muted);
            font-size: 14px;
        }

        .fr-head .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 16px;
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--f-primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--f-primary-hover);
        }

        .btn-secondary {
            background: var(--f-card);
            border-color: var(--f-border);
            color: var(--f-text);
        }

        .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-danger:hover {
            background: #fecaca;
        }

        .card {
            background: var(--f-card);
            border: 1px solid var(--f-border);
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-head {
            padding: 16px 20px;
            border-bottom: 1px solid var(--f-border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-head h3 {
            margin: 0;
            font-size: 16px;
        }

        .card-head i {
            color: var(--f-primary);
        }

        .card-body {
            padding: 20px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .alert ul {
            margin: 8px 0 0 20px;
            padding: 0;
        }

        /* Filters + form controls */
        .filters {
            padding: 18px;
            display: grid;
            grid-template-columns: minmax(200px, 2fr) repeat(3, minmax(140px, 1fr));
            gap: 12px;
        }

        .filters .dates {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: repeat(2, minmax(150px, 1fr));
            gap: 12px;
        }

        .filters .buttons {
            grid-column: 1 / -1;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .fr-page input,
        .fr-page select,
        .fr-page textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid var(--f-border);
            border-radius: 8px;
            background: var(--f-input);
            color: var(--f-text);
            font-size: 14px;
            font-family: inherit;
            outline: none;
        }

        .fr-page input:focus,
        .fr-page select:focus,
        .fr-page textarea:focus {
            border-color: var(--f-primary);
            box-shadow: 0 0 0 3px rgb(37 99 235 / 12%);
        }

        .fr-page textarea {
            resize: vertical;
            min-height: 100px;
        }

        .fr-page label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .req {
            color: var(--f-red);
        }

        .field-error {
            color: var(--f-red);
            font-size: 12px;
            margin-top: 6px;
            display: block;
        }

        .help {
            color: var(--f-muted);
            font-size: 12px;
            margin: 6px 0 0;
            line-height: 1.5;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-grid .full {
            grid-column: 1 / -1;
        }

        .presets {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .presets button {
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid var(--f-border);
            background: var(--f-soft);
            color: var(--f-text);
            font-size: 12px;
            cursor: pointer;
            font-family: inherit;
        }

        .presets button:hover {
            border-color: var(--f-primary);
            color: var(--f-primary);
        }

        .notice {
            display: flex;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 20px;
            background: rgb(37 99 235 / 8%);
            font-size: 13px;
            line-height: 1.55;
        }

        .notice i {
            color: var(--f-primary);
            margin-top: 2px;
        }

        /* Table */
        .table-wrap {
            overflow-x: auto;
        }

        .fr-page table {
            width: 100%;
            border-collapse: collapse;
            min-width: 980px;
        }

        .fr-page th,
        .fr-page td {
            padding: 14px 16px;
            text-align: left;
            font-size: 13px;
            border-bottom: 1px solid var(--f-border);
            vertical-align: middle;
        }

        .fr-page th {
            background: var(--f-soft);
            color: var(--f-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        .fr-page tbody tr:hover {
            background: var(--f-soft);
        }

        .fr-page tbody tr:last-child td {
            border-bottom: none;
        }

        .title-cell strong {
            display: block;
        }

        .title-cell small,
        .muted {
            color: var(--f-muted);
        }

        .num {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .pos {
            color: var(--f-green);
            font-weight: 700;
        }

        .neg {
            color: var(--f-red);
            font-weight: 700;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-published {
            background: #dcfce7;
            color: #166534;
        }

        .badge-draft {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-other {
            background: #e5e7eb;
            color: #374151;
        }

        body.dark .badge-other {
            background: #2c323b;
            color: #e8eaed;
        }

        .row-actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .row-actions form {
            margin: 0;
        }

        .icon-btn {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--f-border);
            border-radius: 7px;
            background: var(--f-card);
            cursor: pointer;
            font-size: 13px;
        }

        .icon-btn:hover {
            background: var(--f-soft);
        }

        .icon-btn.view {
            color: var(--f-primary);
        }

        .icon-btn.edit {
            color: var(--f-amber);
        }

        .icon-btn.delete {
            color: var(--f-red);
        }

        .empty {
            text-align: center;
            padding: 48px 20px !important;
            color: var(--f-muted);
        }

        .empty h3 {
            margin: 0 0 8px;
            color: var(--f-text);
            font-size: 16px;
        }

        .table-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            padding: 16px 18px;
            border-top: 1px solid var(--f-border);
        }

        .table-foot .info {
            color: var(--f-muted);
            font-size: 12px;
        }

        .table-foot nav svg {
            width: 16px;
            height: 16px;
        }

        /* Show page */
        .kpis {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .kpi {
            background: var(--f-card);
            border: 1px solid var(--f-border);
            border-radius: 12px;
            padding: 18px;
        }

        .kpi small {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--f-muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .kpi strong {
            display: block;
            margin-top: 10px;
            font-size: 24px;
        }

        .bar-row {
            margin-bottom: 16px;
        }

        .bar-row .label {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .bar {
            height: 12px;
            border-radius: 999px;
            background: var(--f-soft);
            overflow: hidden;
            border: 1px solid var(--f-border);
        }

        .bar span {
            display: block;
            height: 100%;
            border-radius: 999px;
        }

        .meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 16px;
        }

        .meta small {
            display: block;
            color: var(--f-muted);
            font-size: 12px;
            margin-bottom: 4px;
        }

        .text-block {
            white-space: pre-line;
            line-height: 1.7;
            font-size: 14px;
        }

        @media (max-width: 1000px) {
            .filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .fr-page {
                padding: 16px 12px;
            }

            .filters,
            .filters .dates,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-grid .full {
                grid-column: auto;
            }

            .fr-head .actions,
            .fr-head .actions .btn {
                width: 100%;
            }
        }

        @media print {
            .fr-page {
                padding: 0;
                max-width: none;
            }

            .fr-head .actions,
            .no-print {
                display: none !important;
            }

            .card,
            .kpi {
                break-inside: avoid;
            }
        }
    </style>

    @php
        $area = request()->routeIs('admin.*') ? 'admin' : 'accountant';
        $sym = ['NGN' => '₦', 'USD' => '$'][$report->currency ?? 'NGN'] ?? '₦';

        $income = (float) $report->total_income;
        $expenses = (float) $report->total_expenses;
        $net = (float) $report->net_balance;
        $max = max($income, $expenses, 1);

        $status = $report->status instanceof \BackedEnum ? $report->status->value : (string) $report->status;
        $badge = match (strtolower($status)) {
            'published' => 'badge-published',
            'draft' => 'badge-draft',
            default => 'badge-other',
        };
        $yearName =
            $report->academicYear->name ??
            ($report->academicYear->title ?? ($report->academicYear->year ?? 'All academic years'));
        $money = fn(float $n) => ($n < 0 ? '-' : '') . $sym . number_format(abs($n), 2);
    @endphp

    <main class="fr-page">

        <div class="fr-head">
            <div>
                <h1>{{ $report->title }}</h1>
                <p>
                    {{ $report->report_type }} &middot;
                    {{ \Illuminate\Support\Carbon::parse($report->start_date)->format('d M Y') }}
                    to {{ \Illuminate\Support\Carbon::parse($report->end_date)->format('d M Y') }}
                    &nbsp;<span class="badge {{ $badge }}">{{ \Illuminate\Support\Str::headline($status) }}</span>
                </p>
            </div>

            <div class="actions">
                <a href="{{ route($area . '.finance-report.index') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> All reports
                </a>
                <button type="button" class="btn btn-secondary" onclick="window.print()">
                    <i class="fa-solid fa-print"></i> Print
                </button>
                <a href="{{ route($area . '.finance-report.edit', request()->route('finance_report')) }}"
                    class="btn btn-primary">
                    <i class="fa-solid fa-rotate"></i> Edit &amp; recalculate
                </a>

            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        {{-- Key figures --}}
        <div class="kpis">
            <div class="kpi">
                <small><i class="fa-solid fa-arrow-trend-up" style="color:var(--f-green)"></i> Total income</small>
                <strong>{{ $money($income) }}</strong>
            </div>
            <div class="kpi">
                <small><i class="fa-solid fa-arrow-trend-down" style="color:var(--f-red)"></i> Total expenses</small>
                <strong>{{ $money($expenses) }}</strong>
            </div>
            <div class="kpi">
                <small><i class="fa-solid fa-scale-balanced" style="color:var(--f-primary)"></i> Net balance</small>
                <strong class="{{ $net >= 0 ? 'pos' : 'neg' }}">{{ $money($net) }}</strong>
            </div>
            <div class="kpi">
                <small><i class="fa-solid fa-hourglass-half" style="color:var(--f-amber)"></i> Outstanding fees</small>
                <strong>{{ $money((float) $report->outstanding_fees) }}</strong>
            </div>
            <div class="kpi">
                <small><i class="fa-solid fa-file-invoice" style="color:var(--f-muted)"></i> Invoices issued</small>
                <strong>{{ number_format((int) $report->invoice_count) }}</strong>
            </div>
        </div>

        {{-- Income vs expenses --}}
        <section class="card">
            <div class="card-head"><i class="fa-solid fa-chart-simple"></i>
                <h3>Income vs expenses</h3>
            </div>
            <div class="card-body">
                <div class="bar-row">
                    <div class="label"><span>Income</span><strong>{{ $money($income) }}</strong></div>
                    <div class="bar"><span
                            style="width: {{ round(($income / $max) * 100, 1) }}%; background: var(--f-green)"></span>
                    </div>
                </div>
                <div class="bar-row" style="margin-bottom:0">
                    <div class="label"><span>Expenses</span><strong>{{ $money($expenses) }}</strong></div>
                    <div class="bar"><span
                            style="width: {{ round(($expenses / $max) * 100, 1) }}%; background: var(--f-red)"></span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Details --}}
        <section class="card">
            <div class="card-head"><i class="fa-solid fa-circle-info"></i>
                <h3>Report details</h3>
            </div>
            <div class="card-body">
                <div class="meta">
                    <div><small>Academic year</small><strong>{{ $yearName }}</strong></div>
                    <div><small>Currency</small><strong>{{ $report->currency ?? 'NGN' }}</strong></div>
                    <div><small>Prepared by</small><strong>{{ $report->creator->name ?? '—' }}</strong></div>
                    <div><small>Generated</small><strong>{{ $report->created_at?->format('d M Y, h:i A') ?? '—' }}</strong>
                    </div>
                    <div><small>Last
                            recalculated</small><strong>{{ $report->updated_at?->format('d M Y, h:i A') ?? '—' }}</strong>
                    </div>
                </div>
            </div>
        </section>

        @if (filled($report->summary))
            <section class="card">
                <div class="card-head"><i class="fa-solid fa-align-left"></i>
                    <h3>Summary</h3>
                </div>
                <div class="card-body text-block">{{ $report->summary }}</div>
            </section>
        @endif

        @if (filled($report->notes))
            <section class="card">
                <div class="card-head"><i class="fa-solid fa-note-sticky"></i>
                    <h3>Notes</h3>
                </div>
                <div class="card-body text-block">{{ $report->notes }}</div>
            </section>
        @endif

        <div class="no-print" style="text-align: right;">


            <form method="POST" action="{{ route('accountant.finance-report.destroy', $report) }}"
                onsubmit="return confirm('Are you sure you want to delete this report? This action cannot be undone.');"
                style="display: inline-block;">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    <i class="fa-solid fa-trash"></i>
                    Delete Report
                </button>
            </form>

        </div>

    </main>

@endsection
