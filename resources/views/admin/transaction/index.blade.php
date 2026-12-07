@extends('layouts.admin')

@section('title', 'Transaction History')

@section('content')

    <style>
        .transactions-page {
            padding: 30px;
            background: #f5f7fb;
            min-height: 100vh;
            color: #1f2937;
            font-family: Arial, Helvetica, sans-serif;
        }

        .transactions-page * {
            box-sizing: border-box;
        }

        .transactions-page a {
            text-decoration: none;
        }

        .transactions-page .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .transactions-page .page-heading h2 {
            font-size: 24px;
            margin: 0 0 7px;
        }

        .transactions-page .page-heading p {
            color: #6b7280;
            font-size: 13px;
            margin: 0;
        }

        .transactions-page .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            cursor: pointer;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            white-space: nowrap;
        }

        .transactions-page .btn-primary {
            background: #2563eb;
            color: white;
        }

        .transactions-page .btn-primary:hover {
            background: #1d4ed8;
        }

        .transactions-page .btn-secondary {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .transactions-page .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .transactions-page .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .transactions-page .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .transactions-page .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .transactions-page .validation-errors {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .transactions-page .filter-area {
            padding: 18px;
            display: grid;
            grid-template-columns: minmax(200px, 2fr) repeat(3, minmax(130px, 1fr));
            gap: 12px;
        }

        .transactions-page .filter-dates {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: repeat(2, minmax(150px, 1fr));
            gap: 12px;
        }

        .transactions-page .filter-actions {
            grid-column: 1 / -1;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .transactions-page .input,
        .transactions-page select {
            width: 100%;
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            background: white;
            color: #1f2937;
        }

        .transactions-page .input:focus,
        .transactions-page select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px #dbeafe;
        }

        .transactions-page .table-header {
            padding: 18px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .transactions-page .table-header h3 {
            font-size: 15px;
            margin: 0;
        }

        .transactions-page .table-header span {
            font-size: 12px;
            color: #6b7280;
        }

        .transactions-page .table-container {
            overflow-x: auto;
        }

        .transactions-page table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        .transactions-page th,
        .transactions-page td {
            padding: 15px 18px;
            text-align: left;
            border-bottom: 1px solid #eef0f3;
            font-size: 13px;
            vertical-align: middle;
        }

        .transactions-page th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .3px;
            white-space: nowrap;
        }

        .transactions-page tbody tr:hover {
            background: #f9fafb;
        }

        .transactions-page .transaction-id {
            color: #2563eb;
            font-weight: bold;
            white-space: nowrap;
        }

        .transactions-page .student {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 150px;
        }

        .transactions-page .student-avatar {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 12px;
        }

        .transactions-page .student-name {
            font-weight: 600;
        }

        .transactions-page .muted {
            color: #6b7280;
        }

        .transactions-page .amount {
            font-weight: bold;
            white-space: nowrap;
        }

        .transactions-page .credit {
            color: #16a34a;
        }

        .transactions-page .debit {
            color: #dc2626;
        }

        .transactions-page .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .transactions-page .status-completed {
            background: #dcfce7;
            color: #15803d;
        }

        .transactions-page .status-pending {
            background: #fef3c7;
            color: #b45309;
        }

        .transactions-page .status-failed {
            background: #fee2e2;
            color: #b91c1c;
        }

        .transactions-page .status-other {
            background: #e5e7eb;
            color: #374151;
        }

        .transactions-page .action-buttons {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .transactions-page .action-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #e5e7eb;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .transactions-page .action-btn:hover {
            background: #f3f4f6;
        }

        .transactions-page .view {
            color: #2563eb;
        }

        .transactions-page .edit {
            color: #d97706;
        }

        .transactions-page .delete {
            color: #dc2626;
        }

        .transactions-page .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: #6b7280;
            font-size: 13px;
        }

        .transactions-page .empty-state strong {
            display: block;
            color: #374151;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .transactions-page .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 18px;
            flex-wrap: wrap;
        }

        .transactions-page .pagination-text {
            font-size: 12px;
            color: #6b7280;
        }

        .transactions-page .pagination nav {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .transactions-page .pagination nav svg {
            width: 16px;
            height: 16px;
        }

        .transactions-page .pagination nav a,
        .transactions-page .pagination nav span {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 32px;
            min-height: 32px;
            padding: 6px 10px;
            border: 1px solid #e5e7eb;
            background: white;
            border-radius: 6px;
            font-size: 12px;
            color: #374151;
        }

        .transactions-page .pagination nav span[aria-current="page"] {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        .transactions-page .pagination nav span[aria-disabled="true"] {
            color: #9ca3af;
            background: #f9fafb;
        }

        /* Paystack */
        .transactions-page .gateway-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 20px;
            background: #e0f4fc;
            color: #0369a1;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .transactions-page .channel {
            display: block;
            margin-top: 4px;
            font-size: 11px;
        }

        .transactions-page .payment-link {
            display: block;
            margin-top: 4px;
            font-size: 11px;
            color: #6b7280;
        }

        .transactions-page .payment-link:hover {
            color: #2563eb;
        }

        .transactions-page .quick-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .transactions-page .quick-tabs a {
            padding: 8px 14px;
            border: 1px solid #e5e7eb;
            border-radius: 999px;
            background: white;
            color: #374151;
            font-size: 12px;
            font-weight: 600;
        }

        .transactions-page .quick-tabs a.active {
            background: #2563eb;
            border-color: #2563eb;
            color: white;
        }

        .transactions-page .quick-tabs a.active.paystack {
            background: #0ba4db;
            border-color: #0ba4db;
        }

        .transactions-page .action-btn i {
            font-size: 13px;
        }

        .transactions-page .action-buttons form {
            margin: 0;
        }

        /* Dark mode */
        body.dark .transactions-page {
            background: transparent;
            color: #e8eaed;
        }

        body.dark .transactions-page .card,
        body.dark .transactions-page .action-btn,
        body.dark .transactions-page .quick-tabs a,
        body.dark .transactions-page .input,
        body.dark .transactions-page select,
        body.dark .transactions-page .pagination nav a,
        body.dark .transactions-page .pagination nav span {
            background: #1b1f24;
            border-color: #2c323b;
            color: #e8eaed;
        }

        body.dark .transactions-page th {
            background: #12151a;
            color: #9aa1ac;
        }

        body.dark .transactions-page td,
        body.dark .transactions-page th,
        body.dark .transactions-page .table-header {
            border-color: #2c323b;
        }

        body.dark .transactions-page tbody tr:hover {
            background: #12151a;
        }

        body.dark .transactions-page .btn-secondary {
            background: #1b1f24;
            border-color: #2c323b;
            color: #e8eaed;
        }

        body.dark .transactions-page .gateway-badge {
            background: #0c3447;
            color: #7dd3fc;
        }

        @media (max-width: 1100px) {
            .transactions-page .filter-area {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .transactions-page {
                padding: 18px;
            }

            .transactions-page .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .transactions-page .filter-area,
            .transactions-page .filter-dates {
                grid-template-columns: 1fr;
            }

            .transactions-page .table-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .transactions-page .pagination {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="transactions-page">

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="validation-errors">
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Page heading --}}
        <div class="page-heading">
            <div>
                <h2>Transaction History</h2>
                <p>Monitor and manage your school's financial transactions.</p>
            </div>

            <a href="{{ route('admin.transactions.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> New Transaction
            </a>
        </div>

        {{-- Quick tabs: all transactions or only the ones paid through Paystack --}}
        @php
            $hasPaystackMethod = collect($methods)->contains(
                fn($m) => ($m instanceof \BackedEnum ? $m->value : (string) $m) === 'paystack',
            );
        @endphp

        @if ($hasPaystackMethod)
            <div class="quick-tabs">
                <a href="{{ route('admin.transactions.index') }}"
                    class="{{ request('method') === null || request('method') === '' ? 'active' : '' }}">
                    All transactions
                </a>

                <a href="{{ route('admin.transactions.index', ['method' => 'paystack']) }}"
                    class="paystack {{ request('method') === 'paystack' ? 'active' : '' }}">
                    <i class="fa-solid fa-bolt"></i> Paystack
                </a>
            </div>
        @endif

        {{-- Search and filters --}}
        <div class="card">
            <form method="GET" action="{{ route('admin.transactions.index') }}">
                <div class="filter-area">

                    <input type="search" name="search" class="input" value="{{ request('search') }}"
                        placeholder="Search transaction ID, student or description..." aria-label="Search transactions">

                    <select name="type" aria-label="Filter by transaction type">
                        <option value="">All Types</option>

                        @foreach ($types as $type)
                            @php
                                $typeValue = $type instanceof \BackedEnum ? $type->value : (string) $type;

                                $typeLabel = method_exists($type, 'label')
                                    ? $type->label()
                                    : \Illuminate\Support\Str::headline($typeValue);
                            @endphp

                            <option value="{{ $typeValue }}" @selected((string) request('type') === (string) $typeValue)>
                                {{ $typeLabel }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" aria-label="Filter by transaction status">
                        <option value="">All Statuses</option>

                        @foreach ($statuses as $status)
                            @php
                                $statusValue = $status instanceof \BackedEnum ? $status->value : (string) $status;

                                $statusLabel = method_exists($status, 'label')
                                    ? $status->label()
                                    : \Illuminate\Support\Str::headline($statusValue);
                            @endphp

                            <option value="{{ $statusValue }}" @selected((string) request('status') === (string) $statusValue)>
                                {{ $statusLabel }}
                            </option>
                        @endforeach
                    </select>

                    <select name="method" aria-label="Filter by payment method">
                        <option value="">All Methods</option>

                        @foreach ($methods as $method)
                            @php
                                $methodValue = $method instanceof \BackedEnum ? $method->value : (string) $method;

                                $methodLabel = method_exists($method, 'label')
                                    ? $method->label()
                                    : \Illuminate\Support\Str::headline($methodValue);
                            @endphp

                            <option value="{{ $methodValue }}" @selected((string) request('method') === (string) $methodValue)>
                                {{ $methodLabel }}
                            </option>
                        @endforeach
                    </select>

                    <div class="filter-dates">
                        <div>
                            <label for="from" style="display:block;font-size:12px;margin-bottom:6px;">
                                From date
                            </label>

                            <input type="date" id="from" name="from" class="input"
                                value="{{ request('from') }}">
                        </div>

                        <div>
                            <label for="to" style="display:block;font-size:12px;margin-bottom:6px;">
                                To date
                            </label>

                            <input type="date" id="to" name="to" class="input" value="{{ request('to') }}">
                        </div>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            Filter Transactions
                        </button>

                        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">
                            Reset Filters
                        </a>
                    </div>

                </div>
            </form>
        </div>

        {{-- Transactions table --}}
        <div class="card">

            <div class="table-header">
                <h3>Transactions</h3>

                <span>
                    {{ $transactions->total() }}
                    {{ \Illuminate\Support\Str::plural('transaction', $transactions->total()) }} found
                </span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Student</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transactions as $transaction)
                            @php
                                $typeValue =
                                    $transaction->type instanceof \BackedEnum
                                        ? $transaction->type->value
                                        : (string) $transaction->type;

                                $statusValue =
                                    $transaction->status instanceof \BackedEnum
                                        ? $transaction->status->value
                                        : (string) $transaction->status;

                                $methodValue =
                                    $transaction->method instanceof \BackedEnum
                                        ? $transaction->method->value
                                        : (string) $transaction->method;

                                $typeLabel =
                                    $transaction->type instanceof \BackedEnum &&
                                    method_exists($transaction->type, 'label')
                                        ? $transaction->type->label()
                                        : \Illuminate\Support\Str::headline($typeValue);

                                $statusLabel =
                                    $transaction->status instanceof \BackedEnum &&
                                    method_exists($transaction->status, 'label')
                                        ? $transaction->status->label()
                                        : \Illuminate\Support\Str::headline($statusValue);

                                $methodLabel =
                                    $transaction->method instanceof \BackedEnum &&
                                    method_exists($transaction->method, 'label')
                                        ? $transaction->method->label()
                                        : \Illuminate\Support\Str::headline($methodValue);

                                $statusClass = match (strtolower($statusValue)) {
                                    'completed' => 'status-completed',
                                    'pending' => 'status-pending',
                                    'failed' => 'status-failed',
                                    default => 'status-other',
                                };

                                $student = $transaction->student;

                                $studentName = $student
                                    ? trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''))
                                    : '';

                                $studentInitials = $student
                                    ? strtoupper(
                                        substr($student->first_name ?? '', 0, 1) .
                                            substr($student->last_name ?? '', 0, 1),
                                    )
                                    : '';

                                // Money coming in: credits and fee payments (the type a payment creates).
                                $isCredit = in_array(
                                    strtolower($typeValue),
                                    ['credit', 'payment', 'fee_payment', 'fees', 'income', 'deposit'],
                                    true,
                                );

                                // Details that come from the linked payment
                                $payment = $transaction->payment;

                                $isPaystack =
                                    strtolower($methodValue) === 'paystack' ||
                                    ($payment->gateway ?? null) === 'paystack';

                                $channel = $isPaystack ? $payment->channel ?? null : null;

                                $paymentUrl =
                                    $payment && \Illuminate\Support\Facades\Route::has('admin.payments.show')
                                        ? route('admin.payments.show', $payment)
                                        : null;
                            @endphp

                            <tr>
                                <td>
                                    <span class="transaction-id">
                                        {{ $transaction->transaction_id }}
                                    </span>

                                    @if ($paymentUrl)
                                        <a href="{{ $paymentUrl }}" class="payment-link">
                                            <i class="fa-solid fa-link"></i> View payment
                                        </a>
                                    @endif
                                </td>

                                <td>
                                    @if ($student && $studentName !== '')
                                        <div class="student">
                                            <div class="student-avatar">
                                                {{ $studentInitials ?: '?' }}
                                            </div>

                                            <div class="student-name">
                                                {{ $studentName }}
                                            </div>
                                        </div>
                                    @else
                                        <span class="muted">No student linked</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $transaction->description ?: '—' }}
                                </td>

                                <td>{{ $typeLabel }}</td>

                                <td class="amount {{ $isCredit ? 'credit' : 'debit' }}">
                                    {{ $isCredit ? '+' : '-' }}₦{{ number_format((float) ($transaction->amount ?? 0), 2) }}
                                </td>

                                <td>
                                    @if ($isPaystack)
                                        <span class="gateway-badge"
                                            title="{{ $payment->gateway_response ?? 'Paid through Paystack' }}">
                                            <i class="fa-solid fa-bolt"></i> Paystack
                                        </span>

                                        @if ($channel)
                                            <small class="muted channel">
                                                {{ \Illuminate\Support\Str::headline($channel) }}
                                            </small>
                                        @endif
                                    @else
                                        {{ $methodLabel }}
                                    @endif
                                </td>

                                <td>
                                    @if ($transaction->transaction_date)
                                        {{ \Illuminate\Support\Carbon::parse($transaction->transaction_date)->format('d M Y') }}
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    <span class="badge {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.transactions.show', $transaction) }}"
                                            class="action-btn view" title="View transaction" aria-label="View transaction">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.transactions.edit', $transaction) }}"
                                            class="action-btn edit" title="Edit transaction" aria-label="Edit transaction">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        @if (method_exists($transaction, 'isCompleted') && !$transaction->isCompleted())
                                            <form action="{{ route('admin.transactions.destroy', $transaction) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this transaction?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-btn delete" title="Delete transaction"
                                                    aria-label="Delete transaction">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state">
                                        <strong>No transactions found</strong>
                                        There are no transactions matching your search or filter criteria.
                                        <div style="margin-top:14px;">
                                            <a href="{{ route('admin.transactions.create') }}" class="btn btn-primary">
                                                Create Transaction
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Laravel pagination --}}
            <div class="pagination">
                <div class="pagination-text">
                    @if ($transactions->total() > 0)
                        Showing {{ $transactions->firstItem() }}
                        to {{ $transactions->lastItem() }}
                        of {{ $transactions->total() }} transactions
                    @else
                        Showing 0 transactions
                    @endif
                </div>

                <div>
                    {{ $transactions->links() }}
                </div>
            </div>

        </div>

    </div>

@endsection
