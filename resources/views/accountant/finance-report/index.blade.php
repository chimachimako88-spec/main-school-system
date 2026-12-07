@extends(request()->routeIs('admin.*') ? 'layouts.admin' : 'layouts.accountants')

@section('title', 'Financial Reports')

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
        $symbols = ['NGN' => '₦', 'USD' => '$'];
        $hasFilters = request()->hasAny([
            'search',
            'status',
            'report_type',
            'academic_year_id',
            'start_date',
            'end_date',
        ]);
    @endphp

    <main class="fr-page">
        <div class="fr-head">
            <div>
                <h1>Financial Reports</h1>
                <p>Income, expenses and outstanding fees, calculated from your payments, expenses and invoices.</p>
            </div>

            <div class="actions">
                <a href="{{ route($area . '.finance-report.create') }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Generate report
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        {{-- Filters --}}
        <div class="card">
            <form method="GET" action="{{ route($area . '.finance-report.index') }}" class="filters">

                <input type="search" name="search" value="{{ request('search') }}"
                    placeholder="Search report title or type..." aria-label="Search reports">

                <select name="report_type" aria-label="Report type">
                    <option value="">All types</option>
                    @foreach ($reportTypes as $value => $label)
                        <option value="{{ $value }}" @selected(request('report_type') === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <select name="status" aria-label="Status">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <select name="academic_year_id" aria-label="Academic year">
                    <option value="">All academic years</option>
                    @foreach ($academicYears as $year)
                        <option value="{{ $year->id }}" @selected((string) request('academic_year_id') === (string) $year->id)>
                            {{ $year->name ?? ($year->title ?? ($year->year ?? 'Year #' . $year->id)) }}
                        </option>
                    @endforeach
                </select>

                <div class="dates">
                    <div>
                        <label for="start_date">Period starts on or after</label>
                        <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}">
                    </div>
                    <div>
                        <label for="end_date">Period ends on or before</label>
                        <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}">
                    </div>
                </div>

                <div class="buttons">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
                    @if ($hasFilters)
                        <a href="{{ route($area . '.finance-report.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Reports --}}
        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Report</th>
                            <th>Period</th>
                            <th class="num">Income</th>
                            <th class="num">Expenses</th>
                            <th class="num">Net balance</th>
                            <th class="num">Outstanding</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($reports as $report)
                            @php
                                $sym = $symbols[$report->currency ?? 'NGN'] ?? '₦';
                                $status =
                                    $report->status instanceof \BackedEnum
                                        ? $report->status->value
                                        : (string) $report->status;
                                $badge = match (strtolower($status)) {
                                    'published' => 'badge-published',
                                    'draft' => 'badge-draft',
                                    default => 'badge-other',
                                };
                                $net = (float) $report->net_balance;
                                $yearName =
                                    $report->academicYear->name ??
                                    ($report->academicYear->title ?? ($report->academicYear->year ?? null));
                            @endphp

                            <tr>
                                <td class="title-cell">
                                    <strong>{{ $report->title }}</strong>
                                    <small>{{ $report->report_type }}@if ($yearName)
                                            · {{ $yearName }}
                                        @endif
                                    </small>
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Carbon::parse($report->start_date)->format('d M Y') }}
                                    <span class="muted">to</span>
                                    {{ \Illuminate\Support\Carbon::parse($report->end_date)->format('d M Y') }}
                                </td>

                                <td class="num">
                                    {{ $sym }}{{ number_format((float) $report->total_income, 2) }}</td>
                                <td class="num">
                                    {{ $sym }}{{ number_format((float) $report->total_expenses, 2) }}</td>
                                <td class="num {{ $net >= 0 ? 'pos' : 'neg' }}">
                                    {{ $net < 0 ? '-' : '' }}{{ $sym }}{{ number_format(abs($net), 2) }}
                                </td>
                                <td class="num">
                                    {{ $sym }}{{ number_format((float) $report->outstanding_fees, 2) }}</td>

                                <td><span
                                        class="badge {{ $badge }}">{{ \Illuminate\Support\Str::headline($status) }}</span>
                                </td>

                                <td>
                                    <div class="row-actions">
                                        <a class="icon-btn view" title="View"
                                            href="{{ route($area . '.finance-report.show', $report) }}"><i
                                                class="fa-solid fa-eye"></i></a>
                                        <a class="icon-btn edit" title="Edit and recalculate"
                                            href="{{ route($area . '.finance-report.edit', $report) }}"><i
                                                class="fa-solid fa-pen"></i></a>
                                        <form method="POST"
                                            action="{{ route($area . '.finance-report.destroy', $report) }}"
                                            onsubmit="return confirm('Delete this report? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn delete" title="Delete"><i
                                                    class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty">
                                        <h3>No financial reports found</h3>
                                        {{ $hasFilters ? 'Try changing or resetting your filters.' : 'Generate your first report to see it here.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="table-foot">
                    <div class="info">
                        @if ($reports->total() > 0)
                            Showing {{ $reports->firstItem() }} to {{ $reports->lastItem() }} of {{ $reports->total() }}
                            reports
                        @else
                            No reports to display
                        @endif
                    </div>
                    <div>{{ $reports->links() }}</div>
                </div>
            </div>

        </main>

    @endsection
