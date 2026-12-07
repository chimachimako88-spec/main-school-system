@extends('layouts.accountants')

@section('title', 'Fees')

@section('content')

    @php
        /*
    |--------------------------------------------------------------------------
    | Dynamic Route Prefix
    |--------------------------------------------------------------------------
    | Supports admin and accountant route groups.
    */
        $routePrefix = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        $feeIndexRoute = $routePrefix . '.fees.index';
        $feeCreateRoute = $routePrefix . '.fees.create';
        $feeShowRoute = $routePrefix . '.fees.show';
        $feeEditRoute = $routePrefix . '.fees.edit';
        $feeDestroyRoute = $routePrefix . '.fees.destroy';

        $formatNaira = static function ($amount): string {
            return '₦' . number_format((float) $amount, 2);
        };

        $formatCompactNaira = static function ($amount): string {
            $amount = (float) $amount;

            if ($amount >= 1000000) {
                return '₦' . rtrim(rtrim(number_format($amount / 1000000, 2), '0'), '.') . 'M';
            }

            if ($amount >= 1000) {
                return '₦' . rtrim(rtrim(number_format($amount / 1000, 2), '0'), '.') . 'K';
            }

            return '₦' . number_format($amount, 2);
        };

        $selectedStatus = request('status', '');
        $selectedTerm = request('term', '');
    @endphp

    <style>
        .fees-page,
        .fees-page * {
            box-sizing: border-box;
        }

        .fees-page {
            width: 100%;
            min-width: 0;
            color: #1f2937;
        }

        .fees-page .content {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 28px;
        }

        .fees-page .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .fees-page .page-header h1 {
            margin: 0 0 7px;
            color: #111827;
            font-size: 26px;
            font-weight: 700;
        }

        .fees-page .page-header p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }

        .fees-page .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            min-height: 40px;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: background .2s ease;
        }

        .fees-page .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .fees-page .btn-primary:hover {
            background: #1d4ed8;
        }

        .fees-page .btn-secondary {
            border-color: #d1d5db;
            background: #fff;
            color: #374151;
        }

        .fees-page .btn-secondary:hover {
            background: #f3f4f6;
        }

        .fees-page .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .fees-page .stat-card {
            min-width: 0;
            padding: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
        }

        .fees-page .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .fees-page .stat-icon {
            display: flex;
            flex-shrink: 0;
            justify-content: center;
            align-items: center;
            width: 43px;
            height: 43px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 18px;
        }

        .fees-page .stat-card p {
            margin: 0;
            color: #6b7280;
            font-size: 13px;
        }

        .fees-page .stat-card h3 {
            margin: 12px 0 0;
            color: #111827;
            font-size: 23px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .fees-page .table-card {
            overflow: hidden;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #fff;
        }

        .fees-page .table-header {
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .fees-page .table-header h2 {
            margin: 0;
            color: #111827;
            font-size: 17px;
        }

        .fees-page .filters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            width: 100%;
        }

        .fees-page .filters input,
        .fees-page .filters select {
            min-width: 145px;
            height: 41px;
            padding: 0 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-family: inherit;
            font-size: 13px;
        }

        .fees-page .filters input {
            flex: 1 1 230px;
        }

        .fees-page .filters select {
            flex: 0 1 175px;
        }

        .fees-page .filters input:focus,
        .fees-page .filters select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
        }

        .fees-page .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .fees-page table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
        }

        .fees-page th,
        .fees-page td {
            padding: 14px 16px;
            border-bottom: 1px solid #edf0f4;
            text-align: left;
            vertical-align: middle;
            font-size: 13px;
        }

        .fees-page th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .fees-page tbody tr:hover {
            background: #f9fafb;
        }

        .fees-page tbody tr:last-child td {
            border-bottom: none;
        }

        .fees-page .student {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 175px;
        }

        .fees-page .student-avatar {
            display: flex;
            flex-shrink: 0;
            justify-content: center;
            align-items: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 700;
        }

        .fees-page .student-name {
            color: #111827;
            font-weight: 600;
        }

        .fees-page .student-meta {
            margin-top: 4px;
            color: #6b7280;
            font-size: 11px;
        }

        .fees-page .badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .fees-page .paid {
            background: #dcfce7;
            color: #166534;
        }

        .fees-page .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .fees-page .partially-paid {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .fees-page .overdue {
            background: #fee2e2;
            color: #991b1b;
        }

        .fees-page .unknown-status {
            background: #f3f4f6;
            color: #374151;
        }

        .fees-page .actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .fees-page .action-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 34px;
            height: 34px;
            padding: 0;
            border: 1px solid #e5e7eb;
            border-radius: 7px;
            background: #fff;
            color: #374151;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .fees-page .action-btn:hover {
            background: #f3f4f6;
        }

        .fees-page .action-view {
            color: #2563eb;
        }

        .fees-page .action-edit {
            color: #92400e;
        }

        .fees-page .action-delete {
            color: #b91c1c;
        }

        .fees-page .action-delete:hover {
            border-color: #fecaca;
            background: #fee2e2;
        }

        .fees-page .inline-form {
            display: inline-flex;
            margin: 0;
        }

        .fees-page .alert {
            margin-bottom: 18px;
            padding: 13px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
        }

        .fees-page .alert-success {
            border-color: #bbf7d0;
            background: #dcfce7;
            color: #166534;
        }

        .fees-page .alert-error {
            border-color: #fecaca;
            background: #fee2e2;
            color: #991b1b;
        }

        .fees-page .alert ul {
            margin: 7px 0 0 18px;
            padding: 0;
        }

        .fees-page .empty {
            padding: 45px 20px;
            color: #6b7280;
            text-align: center;
            line-height: 1.7;
        }

        .fees-page .empty i {
            display: block;
            margin-bottom: 12px;
            color: #9ca3af;
            font-size: 30px;
        }

        .fees-page .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 18px 20px;
            border-top: 1px solid #e5e7eb;
        }

        .fees-page .pagination-info {
            color: #6b7280;
            font-size: 12px;
        }

        .fees-page .pagination nav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .fees-page .pagination nav p {
            margin: 0;
            font-size: 12px;
            color: #6b7280;
        }

        .fees-page .pagination svg {
            width: 17px;
            height: 17px;
        }

        @media (max-width: 1100px) {
            .fees-page .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {
            .fees-page .content {
                padding: 18px;
            }
        }

        @media (max-width: 550px) {
            .fees-page .content {
                padding: 14px;
            }

            .fees-page .stats {
                grid-template-columns: 1fr;
            }

            .fees-page .page-header {
                align-items: stretch;
                flex-direction: column;
            }

            .fees-page .page-header .btn {
                width: 100%;
            }

            .fees-page .table-header {
                padding: 15px;
            }

            .fees-page .filters {
                align-items: stretch;
                flex-direction: column;
            }

            .fees-page .filters input,
            .fees-page .filters select,
            .fees-page .filters .btn {
                width: 100%;
                max-width: none;
                flex: auto;
            }

            .fees-page .pagination {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="fees-page">
        <main class="content">

            {{-- Page header --}}
            <header class="page-header">
                <div>
                    <h1>Fees</h1>
                    <p>Manage student fee records, payments and outstanding balances.</p>
                </div>

                <a href="{{ route($feeCreateRoute) }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    Create Fee
                </a>
            </header>

            {{-- Flash messages --}}
            @if (session('success'))
                <div class="alert alert-success" role="status">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Please correct the following errors:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Statistics --}}
            <section class="stats" aria-label="Fee statistics">

                <article class="stat-card">
                    <div class="stat-top">
                        <div>
                            <p>Total Fee Records</p>
                            <h3>{{ number_format($totalFeeRecords ?? $fees->total()) }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i>
                        </div>
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <div>
                            <p>Total Expected</p>
                            <h3>{{ $formatCompactNaira($totalExpected ?? 0) }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fa-solid fa-chart-line" aria-hidden="true"></i>
                        </div>
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <div>
                            <p>Total Collected</p>
                            <h3>{{ $formatCompactNaira($totalCollected ?? 0) }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fa-solid fa-money-bill-transfer" aria-hidden="true"></i>
                        </div>
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <div>
                            <p>Outstanding Balance</p>
                            <h3>{{ $formatCompactNaira($totalOutstanding ?? 0) }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fa-solid fa-wallet" aria-hidden="true"></i>
                        </div>
                    </div>
                </article>

            </section>

            {{-- Fee records --}}
            <section class="table-card">

                <div class="table-header">
                    <h2>Fee Records</h2>

                    <form action="{{ route($feeIndexRoute) }}" method="GET" class="filters">

                        <input type="search" name="search" value="{{ request('search', '') }}"
                            placeholder="Search student or admission number..." aria-label="Search fee records">

                        <select name="status" aria-label="Filter by payment status">
                            <option value="">All Statuses</option>
                            @foreach ([
            'Paid' => 'Paid',
            'Pending' => 'Pending',
            'Partially Paid' => 'Partially Paid',
            'Overdue' => 'Overdue',
        ] as $value => $label)
                                <option value="{{ $value }}" @selected($selectedStatus === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <select name="term" aria-label="Filter by term">
                            <option value="">All Terms</option>
                            @foreach ([
            'First Term' => 'First Term',
            'Second Term' => 'Second Term',
            'Third Term' => 'Third Term',
        ] as $value => $label)
                                <option value="{{ $value }}" @selected($selectedTerm === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <select name="school_class_id" aria-label="Filter by class">
                            <option value="">All Classes</option>
                            @foreach ($classes ?? collect() as $class)
                                <option value="{{ $class->id }}" @selected((string) request('school_class_id') === (string) $class->id)>
                                    {{ $class->class_name ?? ($class->name ?? ($class->code ?? 'Class #' . $class->id)) }}
                                </option>
                            @endforeach
                        </select>

                        <select name="academic_year_id" aria-label="Filter by academic year">
                            <option value="">All Academic Years</option>
                            @foreach ($academicYears ?? collect() as $academicYear)
                                <option value="{{ $academicYear->id }}" @selected((string) request('academic_year_id') === (string) $academicYear->id)>
                                    {{ $academicYear->name ?? ($academicYear->year ?? ($academicYear->academic_year ?? 'Academic Year #' . $academicYear->id)) }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-filter" aria-hidden="true"></i>
                            Filter
                        </button>

                        @if (request()->hasAny(['search', 'status', 'term', 'school_class_id', 'academic_year_id', 'student_id', 'overdue']))
                            <a href="{{ route($feeIndexRoute) }}" class="btn btn-secondary">
                                <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                                Clear
                            </a>
                        @endif

                    </form>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Fee ID</th>
                                <th scope="col">Student</th>
                                <th scope="col">Class</th>
                                <th scope="col">Term</th>
                                <th scope="col">Academic Year</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Paid</th>
                                <th scope="col">Balance</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($fees as $fee)
                                @php
                                    $student = $fee->student;

                                    $firstName = $student?->first_name ?? '';
                                    $lastName = $student?->last_name ?? '';

                                    $studentName = trim($firstName . ' ' . $lastName);

                                    if ($studentName === '') {
                                        $studentName = 'Student not available';
                                    }

                                    $initials = collect(explode(' ', $studentName))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                        ->implode('');

                                    /*
                                     * Use the fee model's actual amount field.
 * The existing FeeController must confirm whether
 * the expected amount is amount or total_amount.
 */
$amount = (float) ($fee->amount ?? ($fee->total_amount ?? 0));
$amountPaid = (float) ($fee->amount_paid ?? 0);
$balance = max(0, $amount - $amountPaid);

$rawStatus = $fee->status ?? 'Pending';

if ($rawStatus instanceof \BackedEnum) {
    $rawStatus = $rawStatus->value;
}

$status = (string) $rawStatus;

$normalizedStatus = strtolower(str_replace('_', ' ', $status));

$statusClass = match ($normalizedStatus) {
    'paid' => 'paid',
    'pending' => 'pending',
    'partially paid', 'partial', 'partially_paid' => 'partially-paid',
    'overdue' => 'overdue',
    default => 'unknown-status',
                                    };

                                    $schoolClass = $fee->schoolClass;
                                    $academicYear = $fee->academicYear;
                                @endphp

                                <tr>
                                    <td>
                                        <strong>
                                            FEE-{{ str_pad((string) $fee->id, 6, '0', STR_PAD_LEFT) }}
                                        </strong>
                                    </td>

                                    <td>
                                        <div class="student">
                                            <div class="student-avatar">
                                                {{ $initials ?: 'ST' }}
                                            </div>

                                            <div>
                                                <div class="student-name">
                                                    {{ $studentName }}
                                                </div>

                                                <div class="student-meta">
                                                    {{ $student?->admission_no ?? ($student?->admission_id ?? 'No admission number') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        {{ $schoolClass?->class_name ?? ($schoolClass?->name ?? 'Not assigned') }}
                                    </td>

                                    <td>{{ $fee->term ?? '—' }}</td>

                                    <td>
                                        {{ $academicYear?->name ?? ($academicYear?->year ?? ($academicYear?->academic_year ?? '—')) }}
                                    </td>

                                    <td>{{ $formatNaira($amount) }}</td>

                                    <td>{{ $formatNaira($amountPaid) }}</td>

                                    <td>
                                        <strong>{{ $formatNaira($balance) }}</strong>
                                    </td>

                                    <td>
                                        <span class="badge {{ $statusClass }}">
                                            {{ ucwords(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="actions">

                                            <a href="{{ route($feeShowRoute, $fee) }}" class="action-btn action-view"
                                                title="View fee" aria-label="View fee">
                                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                            </a>

                                            <a href="{{ route($feeEditRoute, $fee) }}" class="action-btn action-edit"
                                                title="Edit fee" aria-label="Edit fee">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </a>

                                            <form action="{{ route($feeDestroyRoute, $fee) }}" method="POST"
                                                class="inline-form"
                                                onsubmit="return confirm('Are you sure you want to delete this fee record?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-btn action-delete"
                                                    title="Delete fee" aria-label="Delete fee">
                                                    <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="empty">
                                        <i class="fa-solid fa-file-invoice" aria-hidden="true"></i>

                                        <strong>No fee records found.</strong>

                                        <div>
                                            Try adjusting your filters or create a new fee record.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="pagination">
                    <div class="pagination-info">
                        @if ($fees->total() > 0)
                            Showing {{ $fees->firstItem() }}
                            to {{ $fees->lastItem() }}
                            of {{ $fees->total() }} fee records
                        @else
                            No fee records to display
                        @endif
                    </div>

                    <div>
                        {{ $fees->withQueryString()->links() }}
                    </div>
                </div>

            </section>
        </main>
    </div>

@endsection
