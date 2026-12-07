@extends('layouts.admin')

@section('title', 'Fee Details')

@section('content')

    <style>
        .fee-show {
            width: 100%;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .fee-show * {
            box-sizing: border-box;
        }

        .fee-show .content {
            padding: 28px;
        }

        .fee-show .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .fee-show .page-header h1 {
            font-size: 26px;
            margin-bottom: 5px;
        }

        .fee-show .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .fee-show .actions {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .fee-show .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            white-space: nowrap;
        }

        .fee-show .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .fee-show .btn-primary:hover {
            background: #4338ca;
        }

        .fee-show .btn-secondary {
            background: white;
            border: 1px solid #d1d5db;
            color: #1f2937;
        }

        .fee-show .btn-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .fee-show .alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 7px;
            font-size: 14px;
        }

        .fee-show .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .fee-show .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .fee-show .fee-document {
            background: white;
            max-width: 1000px;
            margin: auto;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .fee-show .fee-header {
            padding: 30px;
            display: flex;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .fee-show .school h2 {
            font-size: 23px;
            color: #111827;
            margin-bottom: 7px;
        }

        .fee-show .school p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.7;
        }

        .fee-show .fee-title {
            text-align: right;
        }

        .fee-show .fee-title h2 {
            font-size: 28px;
            color: #4f46e5;
            margin-bottom: 8px;
        }

        .fee-show .fee-number {
            font-size: 13px;
            color: #6b7280;
        }

        .fee-show .fee-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding: 25px 30px;
            background: #fafafa;
        }

        .fee-show .info-box h4 {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .fee-show .info-box strong {
            display: block;
            margin-bottom: 4px;
        }

        .fee-show .info-box p {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .fee-show .status {
            display: inline-block;
            padding: 6px 12px;
            background: #fef3c7;
            color: #92400e;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            margin-top: 9px;
        }

        .fee-show .status.paid {
            background: #dcfce7;
            color: #166534;
        }

        .fee-show .status.partially-paid {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .fee-show .status.overdue {
            background: #fee2e2;
            color: #991b1b;
        }

        .fee-show .status.unknown {
            background: #f3f4f6;
            color: #374151;
        }

        .fee-show .items {
            padding: 25px 30px;
        }

        .fee-show .items h3 {
            font-size: 16px;
            margin-bottom: 15px;
        }

        .fee-show .table-wrapper {
            overflow-x: auto;
        }

        .fee-show .items table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        .fee-show .items th,
        .fee-show .items td {
            padding: 13px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 13px;
        }

        .fee-show .items th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
        }

        .fee-show .items td:last-child,
        .fee-show .items th:last-child {
            text-align: right;
        }

        .fee-show .totals {
            display: flex;
            justify-content: flex-end;
            padding: 0 30px 30px;
        }

        .fee-show .total-box {
            width: 350px;
            max-width: 100%;
        }

        .fee-show .total-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px 0;
            font-size: 13px;
            border-bottom: 1px solid #e5e7eb;
        }

        .fee-show .total-row span {
            color: #6b7280;
        }

        .fee-show .total-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .fee-show .total-row.final {
            font-size: 18px;
            font-weight: bold;
            border-bottom: none;
            padding-top: 16px;
        }

        .fee-show .total-row.balance {
            color: #dc2626;
            font-weight: bold;
        }

        .fee-show .total-row.balance span {
            color: #dc2626;
        }

        .fee-show .notes {
            padding: 22px 30px;
            background: #fafafa;
            border-top: 1px solid #e5e7eb;
        }

        .fee-show .notes h4 {
            font-size: 13px;
            margin-bottom: 7px;
        }

        .fee-show .notes p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .fee-show .footer {
            text-align: center;
            padding: 25px;
            color: #9ca3af;
            font-size: 11px;
        }

        .fee-show .bottom-actions {
            max-width: 1000px;
            margin: 18px auto 0;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 800px) {
            .fee-show .content {
                padding: 18px;
            }

            .fee-show .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .fee-show .fee-header {
                flex-direction: column;
            }

            .fee-show .fee-title {
                text-align: left;
            }
        }

        @media (max-width: 600px) {
            .fee-show .content {
                padding: 12px;
            }

            .fee-show .fee-info {
                grid-template-columns: 1fr;
            }

            .fee-show .fee-header,
            .fee-show .fee-info,
            .fee-show .items,
            .fee-show .notes {
                padding-left: 18px;
                padding-right: 18px;
            }

            .fee-show .totals {
                padding: 0 18px 25px;
            }

            .fee-show .bottom-actions {
                flex-direction: column;
            }

            .fee-show .bottom-actions .btn {
                width: 100%;
            }
        }

        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }

            body {
                background: white !important;
            }

            .fee-show .no-print,
            .sidebar,
            .topbar {
                display: none !important;
            }

            .fee-show .content {
                padding: 0 !important;
            }

            .fee-show .fee-document {
                border: none;
                border-radius: 0;
                max-width: none;
            }

            .fee-show .fee-header {
                padding-top: 0;
            }

            .fee-show .items tr,
            .fee-show .total-row {
                break-inside: avoid;
            }
        }
    </style>

    @php
        $student = $fee->student;
        $schoolClass = $fee->schoolClass;
        $academicYear = $fee->academicYear;

        $studentName = trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''));

        if ($studentName === '') {
            $studentName = 'Student not available';
        }

        $amount = (float) ($fee->amount ?? 0);
        $amountPaid = (float) ($fee->amount_paid ?? 0);
        $balance = max(0, $amount - $amountPaid);

        $status = (string) ($fee->status ?? 'Pending');

        $statusClass = match (mb_strtolower($status)) {
            'paid' => 'paid',
            'partially paid', 'partial' => 'partially-paid',
            'overdue' => 'overdue',
            'pending' => '',
            default => 'unknown',
        };

        $academicYearName =
            $academicYear?->name ?? ($academicYear?->year ?? ($academicYear?->academic_year ?? 'Not assigned'));

        $formatNaira = fn($value) => '₦' . number_format((float) $value, 2);
    @endphp

    <div class="fee-show">
        <main class="content">

            {{-- Page heading --}}
            <div class="page-header no-print">
                <div>
                    <h1>Fee Details</h1>
                    <p>View complete information about this fee record.</p>
                </div>

                <div class="actions">
                    <a href="{{ route('admin.fees.index') }}" class="btn btn-secondary">
                        ← Back
                    </a>

                    <a href="{{ route('admin.fees.edit', $fee) }}" class="btn btn-secondary">
                        ✎ Edit
                    </a>

                    <button type="button" class="btn btn-primary" onclick="window.print()">
                        🖨 Print
                    </button>
                </div>
            </div>

            {{-- Feedback messages --}}
            @if (session('success'))
                <div class="alert alert-success no-print">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error no-print">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Printable fee document --}}
            <section class="fee-document">

                {{-- Document header --}}
                <div class="fee-header">
                    <div class="school">
                        <h2>School Management System</h2>

                        <p>
                            Fee Record<br>
                            Generated: {{ now()->format('d M Y, h:i A') }}
                        </p>
                    </div>

                    <div class="fee-title">
                        <h2>FEE RECORD</h2>

                        <div class="fee-number">
                            Fee ID:
                            <strong>
                                FEE-{{ str_pad((string) $fee->id, 6, '0', STR_PAD_LEFT) }}
                            </strong>
                        </div>

                        <div class="fee-number" style="margin-top: 6px;">
                            Record ID: {{ $fee->id }}
                        </div>
                    </div>
                </div>

                {{-- Student and fee information --}}
                <div class="fee-info">

                    <div class="info-box">
                        <h4>Student Information</h4>

                        <strong>{{ $studentName }}</strong>

                        <p>
                            Admission Number:
                            {{ $student?->admission_no ?? 'Not available' }}
                            <br>

                            Class:
                            {{ $schoolClass?->name ?? 'Not assigned' }}
                            <br>

                            Academic Year:
                            {{ $academicYearName }}
                        </p>
                    </div>

                    <div class="info-box">
                        <h4>Fee Information</h4>

                        <strong>{{ $fee->term ?? 'Fee Record' }}</strong>

                        <p>
                            Fee ID:
                            FEE-{{ str_pad((string) $fee->id, 6, '0', STR_PAD_LEFT) }}
                            <br>

                            Due Date:
                            @if ($fee->due_date)
                                {{ \Illuminate\Support\Carbon::parse($fee->due_date)->format('d F Y') }}
                            @else
                                Not specified
                            @endif
                            <br>

                            Created:
                            {{ $fee->created_at?->format('d M Y') ?? 'Not available' }}
                        </p>

                        <span class="status {{ $statusClass }}">
                            {{ $status }}
                        </span>
                    </div>

                </div>

                {{-- Fee amount table --}}
                <div class="items">
                    <h3>Fee Details</h3>

                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Description</th>
                                    <th>Quantity</th>
                                    <th>Unit Amount</th>
                                    <th>Total</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>1</td>

                                    <td>
                                        <strong>
                                            {{ $fee->description ?? 'School Fee' }}
                                        </strong>
                                    </td>

                                    <td>1</td>

                                    <td>{{ $formatNaira($amount) }}</td>

                                    <td>{{ $formatNaira($amount) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Amount summary --}}
                <div class="totals">
                    <div class="total-box">

                        <div class="total-row">
                            <span>Fee Amount</span>
                            <strong>{{ $formatNaira($amount) }}</strong>
                        </div>

                        <div class="total-row final">
                            <span>Total Fee</span>
                            <strong>{{ $formatNaira($amount) }}</strong>
                        </div>

                        <div class="total-row">
                            <span>Amount Paid</span>
                            <strong>{{ $formatNaira($amountPaid) }}</strong>
                        </div>

                        <div class="total-row balance">
                            <span>Outstanding Balance</span>
                            <strong>{{ $formatNaira($balance) }}</strong>
                        </div>

                    </div>
                </div>

                {{-- Notes --}}
                <div class="notes">
                    <h4>Notes</h4>

                    <p>
                        @if (filled($fee->notes ?? null))
                            {{ $fee->notes }}
                        @else
                            No additional notes have been provided for this fee record.
                        @endif
                    </p>
                </div>

                <div class="footer">
                    This fee record was generated by the School Management System.
                    <br>
                    Fee record reference:
                    FEE-{{ str_pad((string) $fee->id, 6, '0', STR_PAD_LEFT) }}
                </div>

            </section>

            {{-- Bottom actions --}}
            <div class="bottom-actions no-print">

                <a href="{{ route('admin.fees.index') }}" class="btn btn-secondary">
                    ← Back to Fees
                </a>

                <div class="actions">
                    <a href="{{ route('admin.fees.edit', $fee) }}" class="btn btn-primary">
                        Edit Fee
                    </a>

                    <form action="{{ route('admin.fees.destroy', $fee) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this fee? A fee with a recorded payment cannot be deleted.');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Delete Fee
                        </button>
                    </form>
                </div>

            </div>

        </main>
    </div>

@endsection
