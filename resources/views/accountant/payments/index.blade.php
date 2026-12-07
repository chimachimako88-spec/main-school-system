@extends($layout ?? 'layouts.admin')

@section('title', 'Payments')

@section('content')

    @php
        use Carbon\Carbon;
        use Illuminate\Support\Facades\Route;
        use Illuminate\Support\Str;

        $roleValue = auth()->user()?->role;
        $role = $roleValue instanceof \BackedEnum ? (string) $roleValue->value : (string) $roleValue;

        // First named route that exists: the user's own area, then admin
$resolveRoute = function (string $action) use ($role) {
    foreach (["{$role}.payments.{$action}", "admin.payments.{$action}"] as $name) {
        if (Route::has($name)) {
            return $name;
        }
    }

    return null;
};

$indexRoute = $resolveRoute('index');
$createRoute = $resolveRoute('create');
$showRoute = $resolveRoute('show');
$editRoute = $resolveRoute('edit');
$destroyRoute = $resolveRoute('destroy');

$plain = fn($value) => $value instanceof \BackedEnum ? (string) $value->value : (string) $value;

$labelOf = function ($value) use ($plain) {
    if ($value instanceof \BackedEnum && method_exists($value, 'label')) {
        return $value->label();
    }

    return Str::headline($plain($value));
};

$hasFilters = request()->hasAny([
    'search',
    'student_id',
    'invoice_id',
    'status',
    'payment_method',
    'from_date',
    'to_date',
        ]);
    @endphp

    <style>
        .payments-page {
            color: #1f2937;
            padding: 30px;
            font-family: Arial, sans-serif;
        }

        .payments-page * {
            box-sizing: border-box;
        }

        .payments-page a {
            text-decoration: none;
        }

        .payments-page .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .payments-page .page-heading h1 {
            font-size: 25px;
            margin: 0 0 5px;
        }

        .payments-page .page-heading p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .payments-page .btn {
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

        .payments-page .btn-primary {
            background: #4f46e5;
            color: #fff;
        }

        .payments-page .btn-primary:hover {
            background: #4338ca;
        }

        .payments-page .btn-light {
            background: #e5e7eb;
            color: #374151;
        }

        .payments-page .btn-light:hover {
            background: #d1d5db;
        }

        .payments-page .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .payments-page .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .payments-page .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .payments-page .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .payments-page .filter-area {
            padding: 20px;
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .payments-page .filter-field.wide {
            grid-column: span 2;
        }

        .payments-page .filter-field label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .payments-page input,
        .payments-page select {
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

        .payments-page input:focus,
        .payments-page select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgb(79 70 229 / 10%);
        }

        .payments-page .filter-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            padding: 0 20px 20px;
        }

        .payments-page .table-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .payments-page .table-header h3 {
            font-size: 16px;
            margin: 0;
        }

        .payments-page .table-header span {
            color: #6b7280;
            font-size: 12px;
        }

        .payments-page .table-container {
            overflow-x: auto;
        }

        .payments-page table {
            width: 100%;
            border-collapse: collapse;
            min-width: 980px;
        }

        .payments-page th,
        .payments-page td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #eef0f3;
            font-size: 13px;
            vertical-align: middle;
        }

        .payments-page th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .payments-page tbody tr:hover {
            background: #f9fafb;
        }

        .payments-page .reference {
            color: #4f46e5;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .payments-page .student-name {
            font-weight: 600;
        }

        .payments-page .student-id {
            color: #9ca3af;
            font-size: 11px;
            margin-top: 3px;
        }

        .payments-page .amount {
            font-weight: bold;
            white-space: nowrap;
        }

        .payments-page .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .payments-page .badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .payments-page .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .payments-page .badge-failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .payments-page .badge-default {
            background: #f3f4f6;
            color: #374151;
        }

        .payments-page .action-buttons {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .payments-page .action-buttons form {
            margin: 0;
        }

        .payments-page .action-btn {
            width: 32px;
            height: 32px;
            padding: 0;
            border: 1px solid #e5e7eb;
            background: #fff;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 15px;
        }

        .payments-page .action-btn:hover {
            background: #f3f4f6;
        }

        .payments-page .action-btn.view {
            color: #4f46e5;
        }

        .payments-page .action-btn.edit {
            color: #d97706;
        }

        .payments-page .action-btn.delete {
            color: #dc2626;
        }

        .payments-page .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: #6b7280;
        }

        .payments-page .empty-state strong {
            display: block;
            color: #374151;
            margin-bottom: 7px;
            font-size: 15px;
        }

        .payments-page .pagination-bar {
            padding: 18px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .payments-page .pagination-text {
            color: #6b7280;
            font-size: 12px;
        }

        @media (max-width: 1100px) {
            .payments-page .filter-area {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .payments-page {
                padding: 15px;
            }

            .payments-page .page-heading {
                flex-direction: column;
                align-items: flex-start;
            }

            .payments-page .filter-area {
                grid-template-columns: 1fr;
                padding: 15px;
            }

            .payments-page .filter-field.wide {
                grid-column: auto;
            }

            .payments-page .filter-actions {
                padding: 0 15px 15px;
            }
        }
    </style>

    <main class="payments-page">

        <div class="page-heading">
            <div>
                <h1>Payments</h1>
                <p>View, search and manage recorded payments.</p>
            </div>

            @if ($createRoute)
                <a href="{{ route($createRoute) }}" class="btn btn-primary">+ Record Payment</a>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        {{-- FILTERS --}}
        <div class="card">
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
                        <label for="invoice_id">Invoice</label>
                        <select name="invoice_id" id="invoice_id">
                            <option value="">All Invoices</option>

                            @foreach ($invoices as $invoiceOption)
                                <option value="{{ $invoiceOption->id }}" @selected((string) request('invoice_id') === (string) $invoiceOption->id)>
                                    {{ $invoiceOption->invoice_number ?? 'INV-' . $invoiceOption->id }}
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
                        <label for="payment_method">Payment Method</label>
                        <select name="payment_method" id="payment_method">
                            <option value="">All Methods</option>

                            @foreach ($paymentMethods as $methodCase)
                                <option value="{{ $methodCase->value }}" @selected(request('payment_method') === $methodCase->value)>
                                    {{ $labelOf($methodCase) }}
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

        {{-- PAYMENTS TABLE --}}
        <div class="card">

            <div class="table-header">
                <h3>Payment List</h3>
                <span>{{ $payments->total() }} {{ Str::plural('payment', $payments->total()) }} found</span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Student</th>
                            <th>Invoice</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($payments as $payment)
                            @php
                                $student = $payment->student;
                                $invoice = $payment->invoice;

                                $studentName = trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''));
                                $studentName = $studentName !== '' ? $studentName : 'Student not available';

                                $statusValue = strtolower($plain($payment->status));
                                $statusLabel = $labelOf($payment->status);

                                $statusClass = match ($statusValue) {
                                    'completed', 'successful', 'paid' => 'badge-success',
                                    'pending', 'processing' => 'badge-pending',
                                    'failed', 'cancelled', 'rejected' => 'badge-failed',
                                    default => 'badge-default',
                                };

                                $isCompleted = in_array($statusValue, ['completed', 'successful', 'paid'], true);

                                $reference =
                                    $payment->reference ?:
                                    'PAY-' . str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT);
                                $paymentDate = $payment->payment_date
                                    ? Carbon::parse($payment->payment_date)->format('d M Y')
                                    : '—';
                            @endphp

                            <tr>
                                <td>
                                    @if ($showRoute)
                                        <a href="{{ route($showRoute, $payment) }}"
                                            class="reference">{{ $reference }}</a>
                                    @else
                                        <span class="reference">{{ $reference }}</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="student-name">{{ $studentName }}</div>
                                    <div class="student-id">{{ $student?->admission_no ?? 'No admission number' }}</div>
                                </td>

                                <td>{{ $invoice ? $invoice->invoice_number ?? 'INV-' . $invoice->id : '—' }}</td>

                                <td class="amount">₦{{ number_format((float) $payment->amount, 2) }}</td>

                                <td>{{ $payment->payment_method ? $labelOf($payment->payment_method) : '—' }}</td>

                                <td>{{ $paymentDate }}</td>

                                <td><span class="badge {{ $statusClass }}">{{ $statusLabel }}</span></td>

                                <td>
                                    <div class="action-buttons">

                                        @if ($showRoute)
                                            <a href="{{ route($showRoute, $payment) }}" class="action-btn view"
                                                title="View payment" aria-label="View payment">&#128065;</a>
                                        @endif

                                        {{-- Completed payments cannot be edited or deleted --}}
                                        @if (!$isCompleted && $editRoute)
                                            <a href="{{ route($editRoute, $payment) }}" class="action-btn edit"
                                                title="Edit payment" aria-label="Edit payment">&#9998;</a>
                                        @endif

                                        @if (!$isCompleted && $destroyRoute)
                                            <form action="{{ route($destroyRoute, $payment) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this payment record? This action cannot be undone.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-btn delete" title="Delete payment"
                                                    aria-label="Delete payment">&#128465;</button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <strong>No payments found</strong>
                                        {{ $hasFilters ? 'No payments match your search or filters.' : 'No payments have been recorded yet.' }}
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-bar">
                <div class="pagination-text">
                    @if ($payments->total() > 0)
                        Showing {{ $payments->firstItem() }} to {{ $payments->lastItem() }}
                        of {{ $payments->total() }} payments
                    @else
                        Showing 0 payments
                    @endif
                </div>

                <div>{{ $payments->onEachSide(1)->links() }}</div>
            </div>

        </div>

    </main>

@endsection
