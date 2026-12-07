@extends('layouts.accountants')

@section('title', 'Invoice Management')

@section('content')

    @php
        use Illuminate\Support\Str;
        use Illuminate\Support\Carbon;

        $routePrefix = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        $indexRoute = $routePrefix . '.invoices.index';
        $createRoute = $routePrefix . '.invoices.create';
        $showRoute = $routePrefix . '.invoices.show';
        $editRoute = $routePrefix . '.invoices.edit';
        $destroyRoute = $routePrefix . '.invoices.destroy';

        $roleLabel = $routePrefix === 'accountant' ? 'Accountant' : 'Administrator';
        $userName = auth()->user()?->first_name ?? (auth()->user()?->name ?? 'User');

        $plain = fn($value) => $value instanceof \BackedEnum ? (string) $value->value : (string) $value;

        $labelOf = function ($value) use ($plain) {
            if ($value instanceof \BackedEnum && method_exists($value, 'label')) {
                return $value->label();
            }

            return Str::headline($plain($value));
        };

        /*
    |--------------------------------------------------------------------------
    | Invoice amount calculations
    |--------------------------------------------------------------------------
    | Your Invoice model uses total_amount, subtotal and discount.
    | Paid amount supports the existing amount_paid / paid_amount fields.
    */
        $getInvoiceAmounts = function ($invoice) {
            $subtotal = (float) ($invoice->subtotal ?? 0);
            $discount = (float) ($invoice->discount ?? 0);

            $total =
                $invoice->total_amount !== null
                    ? (float) $invoice->total_amount
                    : ($subtotal > 0
                        ? max(0, $subtotal - $discount)
                        : (float) ($invoice->amount ?? 0));

            $paid = (float) ($invoice->amount_paid ?? ($invoice->paid_amount ?? 0));

            $paid = min(max(0, $paid), max(0, $total));
            $balance = max(0, $total - $paid);

            return [
                'total' => $total,
                'paid' => $paid,
                'balance' => $balance,
            ];
        };

        // Totals for the invoices currently displayed on this page.
        $pageTotal = 0;
        $pagePaid = 0;
        $pageBalance = 0;

        foreach ($invoices as $summaryInvoice) {
            $summaryAmounts = $getInvoiceAmounts($summaryInvoice);

            $pageTotal += $summaryAmounts['total'];
            $pagePaid += $summaryAmounts['paid'];
            $pageBalance += $summaryAmounts['balance'];
        }
    @endphp

    <style>
        .invoice-page,
        .invoice-page * {
            box-sizing: border-box;
        }

        .invoice-page {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --background: #f5f7fb;
            --surface: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
            --green: #15803d;
            --red: #dc2626;
            --amber: #b45309;

            min-height: 100vh;
            padding: 28px;
            background: var(--background);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
        }

        .invoice-page a {
            text-decoration: none;
        }

        .invoice-page .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 18px 24px;
            margin-bottom: 28px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .invoice-page .topbar h1 {
            margin: 0;
            font-size: 19px;
            font-weight: 700;
        }

        .invoice-page .user-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .invoice-page .user-info {
            text-align: right;
        }

        .invoice-page .user-info strong {
            display: block;
            font-size: 13px;
        }

        .invoice-page .user-info span {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
        }

        .invoice-page .avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #dbeafe;
            color: var(--primary);
            font-size: 16px;
            font-weight: 700;
        }

        .invoice-page .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 22px;
        }

        .invoice-page .page-heading h2 {
            margin: 0 0 7px;
            font-size: 25px;
            font-weight: 700;
        }

        .invoice-page .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .invoice-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 10px 16px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s ease;
        }

        .invoice-page .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .invoice-page .btn-primary:hover {
            background: var(--primary-dark);
        }

        .invoice-page .btn-light {
            background: #f3f4f6;
            color: #374151;
        }

        .invoice-page .btn-light:hover {
            background: #e5e7eb;
        }

        .invoice-page .card {
            margin-bottom: 22px;
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .invoice-page .alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 8px;
            font-size: 13px;
        }

        .invoice-page .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .invoice-page .alert-danger,
        .invoice-page .validation-errors {
            background: #fee2e2;
            color: #991b1b;
        }

        .invoice-page .validation-errors {
            padding: 15px 20px;
            margin-bottom: 18px;
            border-radius: 8px;
            font-size: 13px;
        }

        .invoice-page .validation-errors ul {
            margin: 8px 0 0 20px;
        }

        /* Filters */
        .invoice-page .filter-area {
            display: grid;
            grid-template-columns: minmax(190px, 2fr) repeat(4, minmax(130px, 1fr));
            gap: 14px;
            align-items: end;
            padding: 20px;
        }

        .invoice-page .filter-field label {
            display: block;
            margin-bottom: 7px;
            font-size: 11px;
            font-weight: 700;
            color: #374151;
        }

        .invoice-page .input,
        .invoice-page select {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: var(--text);
            font-size: 12px;
        }

        .invoice-page .input:focus,
        .invoice-page select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
        }

        .invoice-page .overdue-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 20px 15px;
            color: #4b5563;
            font-size: 12px;
        }

        .invoice-page .overdue-option input {
            accent-color: var(--primary);
        }

        .invoice-page .filter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            padding: 0 20px 20px;
        }

        /* Table heading */
        .invoice-page .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 19px 22px;
            border-bottom: 1px solid var(--border);
        }

        .invoice-page .table-header h3 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
        }

        .invoice-page .table-header span {
            color: var(--muted);
            font-size: 12px;
        }

        .invoice-page .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .invoice-page table {
            width: 100%;
            min-width: 1120px;
            border-collapse: collapse;
        }

        .invoice-page th,
        .invoice-page td {
            padding: 15px 16px;
            border-bottom: 1px solid #eef0f3;
            text-align: left;
            vertical-align: middle;
            font-size: 12px;
        }

        .invoice-page th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .invoice-page tbody tr {
            transition: background .15s ease;
        }

        .invoice-page tbody tr:hover {
            background: #f8faff;
        }

        .invoice-page .invoice-number {
            color: var(--primary);
            font-weight: 700;
            white-space: nowrap;
        }

        .invoice-page .invoice-number:hover {
            text-decoration: underline;
        }

        .invoice-page .student {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 180px;
        }

        .invoice-page .student-avatar {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 700;
        }

        .invoice-page .student-name {
            color: #1f2937;
            font-weight: 600;
        }

        .invoice-page .student-id {
            margin-top: 4px;
            color: #9ca3af;
            font-size: 10px;
        }

        .invoice-page .amount {
            color: #1f2937;
            font-weight: 700;
            white-space: nowrap;
        }

        .invoice-page .paid {
            color: var(--green);
            font-weight: 700;
            white-space: nowrap;
        }

        .invoice-page .balance {
            color: var(--amber);
            font-weight: 700;
            white-space: nowrap;
        }

        .invoice-page .balance-zero {
            color: var(--green);
            font-weight: 700;
            white-space: nowrap;
        }

        .invoice-page .due {
            color: var(--red);
            font-weight: 700;
        }

        .invoice-page .badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .invoice-page .paid-badge {
            background: #dcfce7;
            color: #15803d;
        }

        .invoice-page .pending-badge {
            background: #fef3c7;
            color: #b45309;
        }

        .invoice-page .overdue-badge {
            background: #fee2e2;
            color: #b91c1c;
        }

        .invoice-page .partial-badge {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .invoice-page .default-badge {
            background: #f3f4f6;
            color: #374151;
        }

        /* Table totals */
        .invoice-page tfoot td {
            padding: 17px 16px;
            background: #f8fafc;
            border-top: 2px solid #e5e7eb;
            border-bottom: 0;
            font-weight: 700;
            white-space: nowrap;
        }

        .invoice-page tfoot .total-value {
            color: #1f2937;
        }

        .invoice-page tfoot .paid-value {
            color: var(--green);
        }

        .invoice-page tfoot .balance-value {
            color: var(--amber);
        }

        .invoice-page .summary-note {
            padding: 12px 20px;
            border-top: 1px solid #eef0f3;
            color: var(--muted);
            font-size: 11px;
        }

        /* Actions */
        .invoice-page .action-buttons {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .invoice-page .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #fff;
            cursor: pointer;
            font-size: 12px;
            transition: .2s ease;
        }

        .invoice-page .action-btn:hover {
            background: #f3f4f6;
        }

        .invoice-page .view {
            color: var(--primary);
        }

        .invoice-page .edit {
            color: #d97706;
        }

        .invoice-page .delete {
            color: var(--red);
        }

        .invoice-page .empty-state {
            padding: 48px 20px;
            color: var(--muted);
            text-align: center;
        }

        .invoice-page .empty-state i {
            display: block;
            margin-bottom: 13px;
            color: #9ca3af;
            font-size: 32px;
        }

        .invoice-page .empty-state strong {
            display: block;
            margin-bottom: 7px;
            color: #374151;
            font-size: 15px;
        }

        .invoice-page .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            padding: 18px 20px;
        }

        .invoice-page .pagination-text {
            color: var(--muted);
            font-size: 11px;
        }

        .invoice-page .pagination nav {
            display: flex;
            justify-content: flex-end;
        }

        @media (max-width: 1200px) {
            .invoice-page .filter-area {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .invoice-page {
                padding: 14px;
            }

            .invoice-page .topbar {
                padding: 15px;
            }

            .invoice-page .user-info {
                display: none;
            }

            .invoice-page .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .invoice-page .page-heading h2 {
                font-size: 21px;
            }

            .invoice-page .filter-area {
                grid-template-columns: 1fr;
                padding: 15px;
            }

            .invoice-page .filter-actions {
                padding: 0 15px 15px;
            }

            .invoice-page .overdue-option {
                padding: 0 15px 15px;
            }

            .invoice-page .table-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 16px;
            }

            .invoice-page .pagination {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="invoice-page">

        {{-- Top bar --}}
        <header class="topbar">
            <h1>
                <i class="fas fa-file-invoice-dollar" style="color:#2563eb;margin-right:8px;"></i>
                Invoice Management
            </h1>

            <div class="user-area">
                <div class="user-info">
                    <strong>{{ $userName }}</strong>
                    <span>{{ $roleLabel }}</span>
                </div>

                <div class="avatar">
                    {{ strtoupper(substr($userName, 0, 1)) }}
                </div>
            </div>
        </header>

        {{-- Alerts --}}
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="validation-errors">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="content">

            {{-- Page heading --}}
            <div class="page-heading">
                <div>
                    <h2>Invoices</h2>
                    <p>Manage student invoices, monitor payments and track outstanding balances.</p>
                </div>

                <a href="{{ route($createRoute) }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Create Invoice
                </a>
            </div>

            {{-- Search and filters --}}
            <div class="card">
                <form method="GET" action="{{ route($indexRoute) }}">

                    <div class="filter-area">

                        <div class="filter-field">
                            <label for="search">Search invoices</label>
                            <input type="search" id="search" name="search" class="input"
                                value="{{ request('search') }}" placeholder="Invoice number or student name...">
                        </div>

                        <div class="filter-field">
                            <label for="student_id">Student</label>
                            <select name="student_id" id="student_id">
                                <option value="">All Students</option>

                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}" @selected((string) request('student_id') === (string) $student->id)>
                                        {{ $student->first_name }} {{ $student->last_name }}
                                        @if ($student->admission_no)
                                            — {{ $student->admission_no }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-field">
                            <label for="academic_year_id">Academic Year</label>
                            <select name="academic_year_id" id="academic_year_id">
                                <option value="">All Academic Years</option>

                                @foreach ($academicYears as $academicYear)
                                    <option value="{{ $academicYear->id }}" @selected((string) request('academic_year_id') === (string) $academicYear->id)>
                                        {{ $academicYear->name ?? ($academicYear->year ?? ($academicYear->academic_year ?? 'Academic Year ' . $academicYear->id)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-field">
                            <label for="term">Term</label>
                            <select name="term" id="term">
                                <option value="">All Terms</option>

                                @foreach ($terms as $termCase)
                                    <option value="{{ $termCase->value }}" @selected((string) request('term') === (string) $termCase->value)>
                                        {{ $labelOf($termCase) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-field">
                            <label for="status">Payment Status</label>
                            <select name="status" id="status">
                                <option value="">All Statuses</option>

                                @foreach ($statuses as $statusCase)
                                    <option value="{{ $statusCase->value }}" @selected((string) request('status') === (string) $statusCase->value)>
                                        {{ $labelOf($statusCase) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <label class="overdue-option">
                        <input type="checkbox" name="overdue" value="1" @checked(request()->boolean('overdue'))>
                        Show overdue invoices only
                    </label>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i>
                            Apply Filters
                        </button>

                        <a href="{{ route($indexRoute) }}" class="btn btn-light">
                            <i class="fas fa-rotate-left"></i>
                            Clear Filters
                        </a>
                    </div>

                </form>
            </div>

            {{-- Invoice list --}}
            <div class="card">

                <div class="table-header">
                    <h3>
                        <i class="fas fa-list" style="color:#2563eb;margin-right:7px;"></i>
                        Invoice Records
                    </h3>

                    <span>
                        {{ $invoices->total() }}
                        {{ Str::plural('invoice', $invoices->total()) }} found
                    </span>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Invoice Number</th>
                                <th>Student</th>
                                <th>Academic Year</th>
                                <th>Term</th>
                                <th>Total Amount</th>
                                <th>Amount Paid</th>
                                <th>Outstanding Balance</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($invoices as $invoice)
                                @php
                                    $student = $invoice->student;
                                    $academicYear = $invoice->academicYear;

                                    $studentName = trim(
                                        ($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''),
                                    );

                                    $studentName = $studentName !== '' ? $studentName : 'Student not assigned';

                                    $initials = collect(explode(' ', $studentName))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                        ->implode('');

                                    $amounts = $getInvoiceAmounts($invoice);

                                    $totalAmount = $amounts['total'];
                                    $paidAmount = $amounts['paid'];
                                    $balanceAmount = $amounts['balance'];

                                    $statusValue = strtolower(str_replace([' ', '-'], '_', $plain($invoice->status)));

                                    $statusLabel = $labelOf($invoice->status);

                                    $dueDate = $invoice->due_date ?? null;

                                    $isPastDue =
                                        $dueDate &&
                                        Carbon::parse($dueDate)->startOfDay()->isPast() &&
                                        $balanceAmount > 0;

                                    $statusClass = match (true) {
                                        $isPastDue => 'overdue-badge',
                                        $balanceAmount <= 0 && $totalAmount > 0 => 'paid-badge',
                                        in_array($statusValue, ['partial', 'partially_paid', 'part_paid'])
                                            => 'partial-badge',
                                        in_array($statusValue, ['overdue', 'past_due']) => 'overdue-badge',
                                        in_array($statusValue, ['pending', 'unpaid']) => 'pending-badge',
                                        $statusValue === 'paid' => 'paid-badge',
                                        default => 'default-badge',
                                    };

                                    $termLabel = $invoice->term ? $labelOf($invoice->term) : '—';
                                @endphp

                                <tr>
                                    {{-- Invoice number --}}
                                    <td>
                                        <a href="{{ route($showRoute, $invoice) }}" class="invoice-number">
                                            {{ $invoice->invoice_number ?? 'INV-' . $invoice->id }}
                                        </a>
                                    </td>

                                    {{-- Student --}}
                                    <td>
                                        <div class="student">
                                            <div class="student-avatar">
                                                {{ $initials !== '' ? $initials : 'ST' }}
                                            </div>

                                            <div>
                                                <div class="student-name">
                                                    {{ $studentName }}
                                                </div>

                                                <div class="student-id">
                                                    {{ $student?->admission_no ?? 'No admission number' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Academic year --}}
                                    <td>
                                        {{ $academicYear?->name ?? ($academicYear?->year ?? ($academicYear?->academic_year ?? '—')) }}
                                    </td>

                                    {{-- Term --}}
                                    <td>{{ $termLabel }}</td>

                                    {{-- Total --}}
                                    <td class="amount">
                                        ₦{{ number_format($totalAmount, 2) }}
                                    </td>

                                    {{-- Paid --}}
                                    <td class="paid">
                                        ₦{{ number_format($paidAmount, 2) }}
                                    </td>

                                    {{-- Balance --}}
                                    <td
                                        class="{{ $balanceAmount <= 0 ? 'balance-zero' : ($isPastDue ? 'due' : 'balance') }}">
                                        ₦{{ number_format($balanceAmount, 2) }}
                                    </td>

                                    {{-- Due date --}}
                                    <td class="{{ $isPastDue ? 'due' : '' }}">
                                        {{ $dueDate ? Carbon::parse($dueDate)->format('d M Y') : '—' }}
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        <span class="badge {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td>
                                        <div class="action-buttons">

                                            <a href="{{ route($showRoute, $invoice) }}" class="action-btn view"
                                                title="View invoice" aria-label="View invoice">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route($editRoute, $invoice) }}" class="action-btn edit"
                                                title="Edit invoice" aria-label="Edit invoice">
                                                <i class="fas fa-pen"></i>
                                            </a>

                                            <form action="{{ route($destroyRoute, $invoice) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this invoice? This action cannot be undone.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-btn delete" title="Delete invoice"
                                                    aria-label="Delete invoice">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="10">
                                        <div class="empty-state">
                                            <i class="fas fa-file-invoice"></i>
                                            <strong>No invoices found</strong>
                                            There are no invoices matching your search or selected filters.

                                            <div style="margin-top:16px;">
                                                <a href="{{ route($createRoute) }}" class="btn btn-primary">
                                                    <i class="fas fa-plus"></i>
                                                    Create an Invoice
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        @if ($invoices->count() > 0)
                            <tfoot>
                                <tr>
                                    <td colspan="4">
                                        Current Page Total
                                    </td>

                                    <td class="total-value">
                                        ₦{{ number_format($pageTotal, 2) }}
                                    </td>

                                    <td class="paid-value">
                                        ₦{{ number_format($pagePaid, 2) }}
                                    </td>

                                    <td class="balance-value">
                                        ₦{{ number_format($pageBalance, 2) }}
                                    </td>

                                    <td colspan="3"></td>
                                </tr>
                            </tfoot>
                        @endif

                    </table>
                </div>

                @if ($invoices->count() > 0)
                    <div class="summary-note">
                        <i class="fas fa-info-circle"></i>
                        The summary above represents the invoices displayed on this page. Use the filters to narrow down the
                        records.
                    </div>
                @endif

                {{-- Pagination --}}
                <div class="pagination">
                    <div class="pagination-text">
                        @if ($invoices->total() > 0)
                            Showing {{ $invoices->firstItem() }}
                            to {{ $invoices->lastItem() }}
                            of {{ $invoices->total() }} invoices
                        @else
                            Showing 0 invoices
                        @endif
                    </div>

                    <div>
                        {{ $invoices->onEachSide(1)->links() }}
                    </div>
                </div>

            </div>

        </section>
    </div>

@endsection
