@extends('layouts.admin')

@section('title', 'Fees')

@section('content')

    <style>
        .fees-page {
            width: 100%;
            color: #1f2937;
        }

        .fees-page * {
            box-sizing: border-box;
        }

        .fees-page .content {
            padding: 28px;
        }

        .fees-page .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .fees-page .page-header h1 {
            font-size: 26px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .fees-page .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .fees-page .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            border: none;
            padding: 11px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .fees-page .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .fees-page .btn-primary:hover {
            background: #1d4ed8;
        }

        .fees-page .btn-secondary {
            background: #e5e7eb;
            color: #1f2937;
        }

        .fees-page .btn-secondary:hover {
            background: #d1d5db;
        }

        .fees-page .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .fees-page .stat-card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }

        .fees-page .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .fees-page .stat-icon {
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            border-radius: 8px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .fees-page .stat-card h3 {
            font-size: 22px;
            font-weight: 700;
            margin: 12px 0 0;
            overflow-wrap: anywhere;
        }

        .fees-page .stat-card p {
            color: #6b7280;
            font-size: 13px;
            margin: 0;
        }

        .fees-page .table-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .fees-page .table-header {
            padding: 20px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
        }

        .fees-page .table-header h3 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
            white-space: nowrap;
        }

        .fees-page .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .fees-page .filters input,
        .fees-page .filters select {
            height: 40px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 0 12px;
            outline: none;
            background: #fff;
            font-size: 13px;
            color: #1f2937;
        }

        .fees-page .filters input {
            width: 230px;
        }

        .fees-page .filters input:focus,
        .fees-page .filters select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .fees-page .table-wrapper {
            overflow-x: auto;
        }

        .fees-page table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        .fees-page th,
        .fees-page td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
            vertical-align: middle;
        }

        .fees-page th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .fees-page tbody tr:hover {
            background: #fafafa;
        }

        .fees-page .fee-reference {
            color: #2563eb;
            font-weight: 700;
            white-space: nowrap;
        }

        .fees-page .student {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 180px;
        }

        .fees-page .student-avatar {
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e0e7ff;
            color: #3730a3;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 11px;
        }

        .fees-page .student-name {
            font-weight: 600;
            color: #1f2937;
        }

        .fees-page .student-class {
            color: #6b7280;
            font-size: 11px;
            margin-top: 3px;
        }

        .fees-page .badge {
            display: inline-block;
            padding: 5px 9px;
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

        .fees-page .amount {
            white-space: nowrap;
            font-weight: 600;
        }

        .fees-page .balance {
            color: #b45309;
            font-weight: 700;
        }

        .fees-page .actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .fees-page .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e5e7eb;
            background: #fff;
            color: #4b5563;
            width: 33px;
            height: 33px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            transition: .2s ease;
        }

        .fees-page .action-btn:hover {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #2563eb;
        }

        .fees-page .delete-btn:hover {
            background: #fee2e2;
            border-color: #fecaca;
            color: #dc2626;
        }

        .fees-page .inline-form {
            display: inline-flex;
            margin: 0;
        }

        .fees-page .alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 7px;
            font-size: 14px;
        }

        .fees-page .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .fees-page .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .fees-page .empty {
            text-align: center;
            padding: 40px 20px;
            color: #6b7280;
            font-size: 14px;
        }

        .fees-page .empty i {
            display: block;
            font-size: 28px;
            margin-bottom: 10px;
            color: #9ca3af;
        }

        .fees-page .pagination {
            padding: 18px 20px;
            border-top: 1px solid #e5e7eb;
        }

        .fees-page .pagination nav p {
            font-size: 12px;
            color: #6b7280;
        }

        .fees-page .pagination svg {
            width: 18px;
            height: 18px;
        }

        @media (max-width: 1100px) {
            .fees-page .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .fees-page .table-header {
                flex-direction: column;
                align-items: stretch;
            }

            .fees-page .filters input {
                flex: 1;
                min-width: 180px;
            }
        }

        @media (max-width: 800px) {
            .fees-page .content {
                padding: 18px;
            }
        }

        @media (max-width: 550px) {
            .fees-page .stats {
                grid-template-columns: 1fr;
            }

            .fees-page .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .fees-page .filters {
                flex-direction: column;
            }

            .fees-page .filters input,
            .fees-page .filters select {
                width: 100%;
            }
        }
    </style>

    @php
        /*
         * Summary figures are calculated from all fee records.
         * These can later be moved into FeeController for larger datasets.
         */
        $feeStats = \App\Models\Fee::query();

        $totalFeeRecords = (clone $feeStats)->count();
        $totalExpected = (clone $feeStats)->sum('total_amount');
        $totalCollected = (clone $feeStats)->sum('amount_paid');
        $totalOutstanding = max(0, (float) $totalExpected - (float) $totalCollected);

        $formatNaira = fn($amount) => '₦' . number_format((float) $amount, 2);

        $formatCompactNaira = function ($amount) {
            $amount = (float) $amount;

            if ($amount >= 1000000) {
                return '₦' . rtrim(rtrim(number_format($amount / 1000000, 2), '0'), '.') . 'M';
            }

            if ($amount >= 1000) {
                return '₦' . rtrim(rtrim(number_format($amount / 1000, 2), '0'), '.') . 'K';
            }

            return '₦' . number_format($amount, 2);
        };
    @endphp

    <div class="fees-page">
        <main class="content">

            {{-- Page heading --}}
            <div class="page-header">
                <div>
                    <h1>Fees</h1>
                    <p>Manage student fee records and outstanding balances.</p>
                </div>

                <a href="{{ route('admin.fees.create') }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Create Fee
                </a>
            </div>

            {{-- Feedback messages --}}
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Statistics --}}
            <section class="stats">

                <div class="stat-card">
                    <div class="stat-top">
                        <div>
                            <p>Total Fee Records</p>
                            <h3>{{ number_format($totalFeeRecords) }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div>
                            <p>Total Expected</p>
                            <h3>{{ $formatCompactNaira($totalExpected) }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div>
                            <p>Total Collected</p>
                            <h3>{{ $formatCompactNaira($totalCollected) }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fa-solid fa-money-bill-transfer"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div>
                            <p>Outstanding</p>
                            <h3>{{ $formatCompactNaira($totalOutstanding) }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                    </div>
                </div>

            </section>

            {{-- Fee records --}}
            <section class="table-card">

                <div class="table-header">
                    <h3>Fee Records</h3>

                    <form action="{{ route('admin.fees.index') }}" method="GET" class="filters">

                        <input type="search" name="search" value="{{ request('search') }}"
                            placeholder="Search student or admission no..." aria-label="Search fee records">

                        <select name="status" aria-label="Filter by status">
                            <option value="">All Statuses</option>
                            <option value="paid" @selected(request('status') === 'paid')>Paid</option>
                            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                            <option value="partially_paid" @selected(request('status') === 'partially_paid')>Partially Paid</option>
                            <option value="overdue" @selected(request('status') === 'overdue')>Overdue</option>
                        </select>

                        <select name="term" aria-label="Filter by term">
                            <option value="">All Terms</option>
                            <option value="first_term" @selected(request('term') === 'first_term')>First Term</option>
                            <option value="second_term" @selected(request('term') === 'second_term')>Second Term</option>
                            <option value="third_term" @selected(request('term') === 'third_term')>Third Term</option>
                        </select>

                        <select name="school_class_id" aria-label="Filter by class">
                            <option value="">All Classes</option>

                            @foreach ($classes ?? collect() as $class)
                                <option value="{{ $class->id }}" @selected((string) request('school_class_id') === (string) $class->id)>
                                    {{ $class->class_name ?? ($class->name ?? 'Class #' . $class->id) }}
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
                            <i class="fa-solid fa-filter"></i>
                            Filter
                        </button>

                        @if (request()->hasAny(['search', 'status', 'term', 'school_class_id', 'academic_year_id', 'student_id', 'overdue']))
                            <a href="{{ route('admin.fees.index') }}" class="btn btn-secondary">
                                <i class="fa-solid fa-xmark"></i>
                                Clear
                            </a>
                        @endif
                    </form>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>

                                <th>Fee ID</th>
                                <th>Student</th>
                                <th>Class</th>
                                <th>Term</th>
                                <th>Academic Year</th>
                                <th>Amount</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($fees as $fee)

                                @php
                                    /*
                                     * Student information
                                     */
                                    $student = $fee->student;

                                    $studentName = trim(
                                        ($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''),
                                    );

                                    if ($studentName === '') {
                                        $studentName = 'Unknown Student';
                                    }

                                    $initials = collect(explode(' ', $studentName))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn($name) => strtoupper(substr($name, 0, 1)))
                                        ->implode('');

                                    if ($initials === '') {
                                        $initials = 'ST';
                                    }

                                    $admissionNumber =
                                        $student?->admission_no ?? ($student?->admission_id ?? 'No admission number');

                                    /*
                                     * Fee amounts
                                     */
                                    $subtotal = (float) ($fee->subtotal ?? 0);
                                    $discount = (float) ($fee->discount ?? 0);

                                    $amount = (float) ($fee->total_amount ?? max(0, $subtotal - $discount));

                                    $amountPaid = (float) ($fee->amount_paid ?? 0);

                                    $balance = (float) ($fee->balance ?? max(0, $amount - $amountPaid));

                                    /*
                                     * Safely extract status enum value.
                                     */
                                    $rawStatus =
                                        $fee->status instanceof \BackedEnum
                                            ? $fee->status->value
                                            : $fee->status ?? 'pending';

                                    $status = \Illuminate\Support\Str::lower(
                                        str_replace('_', ' ', (string) $rawStatus),
                                    );

                                    $statusLabel = \Illuminate\Support\Str::headline($status);

                                    $statusClass = match ($status) {
                                        'paid' => 'paid',
                                        'pending' => 'pending',
                                        'partially paid', 'partial' => 'partially-paid',
                                        'overdue' => 'overdue',
                                        default => 'unknown-status',
                                    };

                                    /*
                                     * Safely extract term enum value.
                                     */
                                    $rawTerm = $fee->term instanceof \BackedEnum ? $fee->term->value : $fee->term ?? '';

                                    $termValue = (string) $rawTerm;
                                    $termLabel =
                                        $termValue !== ''
                                            ? \Illuminate\Support\Str::headline(str_replace('_', ' ', $termValue))
                                            : '—';

                                    /*
                                     * Class and academic year
                                     */
                                    $className =
                                        $fee->schoolClass?->class_name ?? ($fee->schoolClass?->name ?? 'Not assigned');

                                    $academicYearName =
                                        $fee->academicYear?->name ??
                                        ($fee->academicYear?->year ?? ($fee->academicYear?->academic_year ?? '—'));
                                @endphp

                                <tr>
                                    {{-- Fee reference --}}
                                    <td>
                                        <span class="fee-reference">
                                            FEE-{{ str_pad((string) $fee->id, 6, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </td>

                                    {{-- Student --}}
                                    <td>
                                        <div class="student">
                                            <div class="student-avatar">
                                                {{ $initials }}
                                            </div>

                                            <div>
                                                <div class="student-name">
                                                    {{ $studentName }}
                                                </div>

                                                <div class="student-class">
                                                    {{ $admissionNumber }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Class --}}
                                    <td>{{ $className }}</td>

                                    {{-- Term --}}
                                    <td>{{ $termLabel }}</td>

                                    {{-- Academic year --}}
                                    <td>{{ $academicYearName }}</td>

                                    {{-- Total amount --}}
                                    <td class="amount">
                                        {{ $formatNaira($amount) }}
                                    </td>

                                    {{-- Amount paid --}}
                                    <td class="amount">
                                        {{ $formatNaira($amountPaid) }}
                                    </td>

                                    {{-- Outstanding balance --}}
                                    <td>
                                        <strong class="balance">
                                            {{ $formatNaira($balance) }}
                                        </strong>
                                    </td>

                                    {{-- Payment status --}}
                                    <td>
                                        <span class="badge {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td>
                                        <div class="actions">

                                            <a href="{{ route('admin.fees.show', $fee) }}" class="action-btn"
                                                title="View fee" aria-label="View fee">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>

                                            <a href="{{ route('admin.fees.edit', $fee) }}" class="action-btn"
                                                title="Edit fee" aria-label="Edit fee">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>

                                            <form action="{{ route('admin.fees.destroy', $fee) }}" method="POST"
                                                class="inline-form"
                                                onsubmit="return confirm('Are you sure you want to delete this fee record? A fee with a recorded payment cannot be deleted.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-btn delete-btn" title="Delete fee"
                                                    aria-label="Delete fee">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="10" class="empty">
                                        <i class="fa-solid fa-file-invoice"></i>
                                        No fee records found. Create a fee or change your filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($fees->hasPages())
                    <div class="pagination">
                        {{ $fees->withQueryString()->links() }}
                    </div>
                @endif

            </section>

        </main>
    </div>

@endsection
