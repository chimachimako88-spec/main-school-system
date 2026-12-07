@extends($layout ?? 'layouts.accountants')

@section('title', 'Transaction History')

@section('content')

    @php
        use Carbon\Carbon;
        use Illuminate\Support\Facades\Route;
        use Illuminate\Support\Str;

        $roleValue = auth()->user()?->role;
        $role = $roleValue instanceof \BackedEnum ? (string) $roleValue->value : (string) $roleValue;

        // First named route that exists: the user's own area, then admin
$resolveRoute = function (string $resource, string $action) use ($role) {
    foreach (["{$role}.{$resource}.{$action}", "admin.{$resource}.{$action}"] as $name) {
        if (Route::has($name)) {
            return $name;
        }
    }

    return null;
};

$indexRoute = $resolveRoute('transactions', 'index');
$showRoute = $resolveRoute('transactions', 'show');
$paymentShowRoute = $resolveRoute('payments', 'show');

$plain = fn($value) => $value instanceof \BackedEnum ? (string) $value->value : (string) $value;

$labelOf = function ($value) use ($plain) {
    if ($value instanceof \BackedEnum && method_exists($value, 'label')) {
        return $value->label();
    }

    return Str::headline($plain($value));
};

$isCredit = fn($value) => in_array(
    strtolower($plain($value)),
    ['credit', 'income', 'payment', 'deposit', 'in'],
    true,
);

$hasFilters = request()->hasAny(['search', 'student_id', 'type', 'status', 'from_date', 'to_date']);

// Totals for the filtered result set (passed by the controller), with a safe fallback
$totals = $totals ?? [];
$totalCredits = (float) ($totals['credits'] ?? 0);
$totalDebits = (float) ($totals['debits'] ?? 0);
        $netBalance = $totalCredits - $totalDebits;
    @endphp

    <style>
        .tx-page {
            color: #1f2937;
            padding: 30px;
            font-family: Arial, sans-serif;
        }

        .tx-page * {
            box-sizing: border-box;
        }

        .tx-page a {
            text-decoration: none;
        }

        .tx-page .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .tx-page .page-heading h1 {
            font-size: 25px;
            margin: 0 0 5px;
        }

        .tx-page .page-heading p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .tx-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .tx-page .btn-primary {
            background: #4f46e5;
            color: #fff;
        }

        .tx-page .btn-primary:hover {
            background: #4338ca;
        }

        .tx-page .btn-light {
            background: #e5e7eb;
            color: #374151;
        }

        .tx-page .btn-light:hover {
            background: #d1d5db;
        }

        .tx-page .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .tx-page .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .tx-page .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .tx-page .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .tx-page .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .tx-page .stat {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px 20px;
        }

        .tx-page .stat span {
            display: block;
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .tx-page .stat strong {
            font-size: 22px;
            overflow-wrap: anywhere;
        }

        .tx-page .stat.credit strong {
            color: #166534;
        }

        .tx-page .stat.debit strong {
            color: #991b1b;
        }

        .tx-page .stat.net strong {
            color: #4f46e5;
        }

        .tx-page .filter-area {
            padding: 20px;
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .tx-page .filter-field.wide {
            grid-column: span 2;
        }

        .tx-page .filter-field label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .tx-page input,
        .tx-page select {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            background: #fff;
            color: #1f2937;
        }

        .tx-page input:focus,
        .tx-page select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgb(79 70 229 / 10%);
        }

        .tx-page .filter-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            padding: 0 20px 20px;
        }

        .tx-page .table-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .tx-page .table-header h3 {
            font-size: 16px;
            margin: 0;
        }

        .tx-page .table-header span {
            color: #6b7280;
            font-size: 12px;
        }

        .tx-page .table-container {
            overflow-x: auto;
        }

        .tx-page table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        .tx-page th,
        .tx-page td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #eef0f3;
            font-size: 13px;
            vertical-align: middle;
        }

        .tx-page th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .tx-page tbody tr:hover {
            background: #f9fafb;
        }

        .tx-page .reference {
            color: #4f46e5;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .tx-page .muted {
            color: #9ca3af;
            font-size: 11px;
            margin-top: 3px;
        }

        .tx-page .student-name {
            font-weight: 600;
        }

        .tx-page .description {
            max-width: 260px;
            overflow-wrap: anywhere;
        }

        .tx-page .amount {
            font-weight: bold;
            white-space: nowrap;
        }

        .tx-page .amount.credit {
            color: #166534;
        }

        .tx-page .amount.debit {
            color: #991b1b;
        }

        .tx-page .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .tx-page .badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .tx-page .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .tx-page .badge-failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .tx-page .badge-default {
            background: #f3f4f6;
            color: #374151;
        }

        .tx-page .badge-credit {
            background: #dcfce7;
            color: #166534;
        }

        .tx-page .badge-debit {
            background: #fee2e2;
            color: #991b1b;
        }

        .tx-page .action-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #e5e7eb;
            background: #fff;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #4f46e5;
            font-size: 15px;
        }

        .tx-page .action-btn:hover {
            background: #f3f4f6;
        }

        .tx-page .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: #6b7280;
        }

        .tx-page .empty-state strong {
            display: block;
            color: #374151;
            margin-bottom: 7px;
            font-size: 15px;
        }

        .tx-page .pagination-bar {
            padding: 18px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .tx-page .pagination-text {
            color: #6b7280;
            font-size: 12px;
        }

        @media (max-width: 1100px) {
            .tx-page .filter-area {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .tx-page {
                padding: 15px;
            }

            .tx-page .page-heading {
                flex-direction: column;
                align-items: flex-start;
            }

            .tx-page .stats {
                grid-template-columns: 1fr;
            }

            .tx-page .filter-area {
                grid-template-columns: 1fr;
                padding: 15px;
            }

            .tx-page .filter-field.wide {
                grid-column: auto;
            }

            .tx-page .filter-actions {
                padding: 0 15px 15px;
            }
        }

        @media print {
            body {
                background: #fff !important;
            }

            aside,
            nav,
            header,
            footer,
            .sidebar,
            .topbar,
            .tx-page .page-heading .btn,
            .tx-page .filter-card,
            .tx-page .action-col {
                display: none !important;
            }

            .tx-page {
                padding: 0;
            }
        }
    </style>

    <main class="tx-page">

        <div class="page-heading">
            <div>
                <h1>Transaction History</h1>
                <p>A read-only record of all money received and paid out.</p>
            </div>

            <button type="button" class="btn btn-primary" onclick="window.print()">🖨 Print</button>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        {{-- SUMMARY --}}
        <div class="stats">
            <div class="stat credit">
                <span>Total Credits{{ $hasFilters ? ' (filtered)' : '' }}</span>
                <strong>₦{{ number_format($totalCredits, 2) }}</strong>
            </div>

            <div class="stat debit">
                <span>Total Debits{{ $hasFilters ? ' (filtered)' : '' }}</span>
                <strong>₦{{ number_format($totalDebits, 2) }}</strong>
            </div>

            <div class="stat net">
                <span>Net Balance</span>
                <strong>{{ $netBalance < 0 ? '-' : '' }}₦{{ number_format(abs($netBalance), 2) }}</strong>
            </div>
        </div>

        {{-- FILTERS --}}
        <div class="card filter-card">
            <form method="GET" action="{{ $indexRoute ? route($indexRoute) : '#' }}">

                <div class="filter-area">

                    <div class="filter-field wide">
                        <label for="search">Search</label>
                        <input type="search" id="search" name="search" value="{{ request('search') }}"
                            placeholder="Reference, description or student...">
                    </div>

                    <div class="filter-field">
                        <label for="student_id">Student</label>
                        <select name="student_id" id="student_id">
                            <option value="">All Students</option>

                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" @selected((string) request('student_id') === (string) $student->id)>
                                    {{ trim($student->first_name . ' ' . $student->last_name) }}
                                    @if ($student->admission_no)
                                        — {{ $student->admission_no }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-field">
                        <label for="type">Type</label>
                        <select name="type" id="type">
                            <option value="">All Types</option>

                            @foreach ($types as $typeCase)
                                <option value="{{ $typeCase->value }}" @selected(request('type') === $typeCase->value)>
                                    {{ $labelOf($typeCase) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-field">
                        <label for="status">Status</label>
                        <select name="status" id="status">
                            <option value="">All Statuses</option>

                            @foreach ($statuses as $statusCase)
                                <option value="{{ $statusCase->value }}" @selected(request('status') === $statusCase->value)>
                                    {{ $labelOf($statusCase) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-field">
                        <label for="from_date">From Date</label>
                        <input type="date" id="from_date" name="from_date" value="{{ request('from_date') }}">
                    </div>

                    <div class="filter-field">
                        <label for="to_date">To Date</label>
                        <input type="date" id="to_date" name="to_date" value="{{ request('to_date') }}">
                    </div>

                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Apply Filters</button>

                    @if ($hasFilters && $indexRoute)
                        <a href="{{ route($indexRoute) }}" class="btn btn-light">Clear Filters</a>
                    @endif
                </div>

            </form>
        </div>

        {{-- TRANSACTIONS TABLE --}}
        <div class="card">

            <div class="table-header">
                <h3>Transactions</h3>
                <span>{{ $transactions->total() }} {{ Str::plural('transaction', $transactions->total()) }} found</span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Reference</th>
                            <th>Student</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th class="action-col">Details</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transactions as $transaction)
                            @php
                                $student = $transaction->student ?? $transaction->payment?->student;
                                $payment = $transaction->payment;

                                $studentName = trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''));
                                $studentName = $studentName !== '' ? $studentName : '—';

                                $credit = $isCredit($transaction->type);

                                $statusValue = strtolower($plain($transaction->status ?? 'completed'));
                                $statusLabel = $labelOf($transaction->status ?? 'completed');

                                $statusClass = match ($statusValue) {
                                    'completed', 'successful', 'paid', 'posted' => 'badge-success',
                                    'pending', 'processing' => 'badge-pending',
                                    'failed', 'cancelled', 'rejected', 'reversed' => 'badge-failed',
                                    default => 'badge-default',
                                };

                                $reference =
                                    $transaction->reference ?:
                                    'TXN-' . str_pad((string) $transaction->id, 6, '0', STR_PAD_LEFT);

                                $dateValue = $transaction->transaction_date ?? $transaction->created_at;
                                $date = $dateValue ? Carbon::parse($dateValue) : null;
                            @endphp

                            <tr>
                                <td>
                                    {{ $date ? $date->format('d M Y') : '—' }}
                                    <div class="muted">{{ $date ? $date->format('h:i A') : '' }}</div>
                                </td>

                                <td>
                                    @if ($payment && $paymentShowRoute)
                                        <a href="{{ route($paymentShowRoute, $payment) }}"
                                            class="reference">{{ $reference }}</a>
                                    @else
                                        <span class="reference">{{ $reference }}</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="student-name">{{ $studentName }}</div>
                                    @if ($student?->admission_no)
                                        <div class="muted">{{ $student->admission_no }}</div>
                                    @endif
                                </td>

                                <td class="description">
                                    {{ filled($transaction->description) ? $transaction->description : '—' }}
                                </td>

                                <td>
                                    <span class="badge {{ $credit ? 'badge-credit' : 'badge-debit' }}">
                                        {{ $labelOf($transaction->type) }}
                                    </span>
                                </td>

                                <td class="amount {{ $credit ? 'credit' : 'debit' }}">
                                    {{ $credit ? '+' : '-' }}₦{{ number_format(abs((float) $transaction->amount), 2) }}
                                </td>

                                <td><span class="badge {{ $statusClass }}">{{ $statusLabel }}</span></td>

                                <td class="action-col">
                                    @if ($showRoute)
                                        <a href="{{ route($showRoute, $transaction) }}" class="action-btn"
                                            title="View transaction" aria-label="View transaction">&#128065;</a>
                                    @elseif ($payment && $paymentShowRoute)
                                        <a href="{{ route($paymentShowRoute, $payment) }}" class="action-btn"
                                            title="View payment receipt" aria-label="View payment receipt">&#128065;</a>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <strong>No transactions found</strong>
                                        {{ $hasFilters ? 'No transactions match your search or filters.' : 'No transactions have been recorded yet.' }}
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-bar">
                <div class="pagination-text">
                    @if ($transactions->total() > 0)
                        Showing {{ $transactions->firstItem() }} to {{ $transactions->lastItem() }}
                        of {{ $transactions->total() }} transactions
                    @else
                        Showing 0 transactions
                    @endif
                </div>

                <div>{{ $transactions->onEachSide(1)->links() }}</div>
            </div>

        </div>

    </main>

@endsection
