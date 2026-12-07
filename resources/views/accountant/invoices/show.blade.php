@extends('layouts.accountants')

@section('title', 'Invoice Details')

@section('content')

    <style>
        .invoice-page {
            background: #f5f7fb;
            color: #1f2937;
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }

        .invoice-page * {
            box-sizing: border-box;
        }

        .invoice-page a {
            text-decoration: none;
            color: inherit;
        }

        .invoice-page .main {
            width: 100%;
            min-height: 100vh;
        }

        .invoice-page .topbar {
            min-height: 70px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 30px;
        }

        .invoice-page .topbar h1 {
            font-size: 21px;
            margin: 0;
        }

        .invoice-page .avatar {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .invoice-page .content {
            padding: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .invoice-page .breadcrumb {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .invoice-page .breadcrumb a {
            color: #2563eb;
        }

        .invoice-page .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .invoice-page .page-heading h2 {
            font-size: 24px;
            margin: 0;
        }

        .invoice-page .page-heading p {
            color: #6b7280;
            font-size: 12px;
            margin-top: 7px;
        }

        .invoice-page .buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .invoice-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: 12px;
            white-space: nowrap;
        }

        .invoice-page .btn-primary {
            background: #2563eb;
            color: white;
        }

        .invoice-page .btn-primary:hover {
            background: #1d4ed8;
        }

        .invoice-page .btn-secondary {
            background: white;
            border: 1px solid #d1d5db;
            color: #374151;
        }

        .invoice-page .btn-danger {
            background: #dc2626;
            color: white;
        }

        .invoice-page .invoice {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .invoice-page .invoice-header {
            padding: 35px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            gap: 25px;
        }

        .invoice-page .school {
            display: flex;
            gap: 14px;
            align-items: center;
        }

        .invoice-page .school-logo {
            width: 55px;
            height: 55px;
            flex-shrink: 0;
            background: #2563eb;
            color: white;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 22px;
        }

        .invoice-page .school h3 {
            font-size: 19px;
            margin: 0;
        }

        .invoice-page .school p {
            color: #6b7280;
            font-size: 11px;
            margin-top: 5px;
            overflow-wrap: anywhere;
        }

        .invoice-page .invoice-title {
            text-align: right;
        }

        .invoice-page .invoice-title h1 {
            font-size: 28px;
            color: #2563eb;
            margin: 0 0 8px;
        }

        .invoice-page .invoice-title p {
            font-size: 12px;
            color: #6b7280;
            margin: 5px 0;
        }

        .invoice-page .invoice-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 25px;
            padding: 30px 35px;
        }

        .invoice-page .meta-section h4 {
            color: #6b7280;
            text-transform: uppercase;
            font-size: 10px;
            margin: 0 0 9px;
        }

        .invoice-page .meta-section strong {
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .invoice-page .meta-section p {
            color: #6b7280;
            font-size: 11px;
            line-height: 1.6;
            margin: 3px 0;
            overflow-wrap: anywhere;
        }

        .invoice-page .status {
            display: inline-block;
            margin-top: 8px;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .invoice-page .status-paid {
            background: #dcfce7;
            color: #15803d;
        }

        .invoice-page .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .invoice-page .status-overdue {
            background: #fee2e2;
            color: #b91c1c;
        }

        .invoice-page .status-partial {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .invoice-page .status-default {
            background: #e5e7eb;
            color: #374151;
        }

        .invoice-page .invoice-items {
            padding: 0 35px;
            overflow-x: auto;
        }

        .invoice-page .invoice-table {
            width: 100%;
            border-collapse: collapse;
        }

        .invoice-page .invoice-table th,
        .invoice-page .invoice-table td {
            padding: 14px 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 12px;
            text-align: left;
        }

        .invoice-page .invoice-table th {
            background: #f8fafc;
            color: #6b7280;
            text-transform: uppercase;
            font-size: 10px;
        }

        .invoice-page .right {
            text-align: right !important;
            white-space: nowrap;
        }

        .invoice-page .invoice-bottom {
            display: flex;
            justify-content: flex-end;
            padding: 30px 35px;
        }

        .invoice-page .totals {
            width: 330px;
            max-width: 100%;
        }

        .invoice-page .total-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 9px 0;
            font-size: 12px;
        }

        .invoice-page .total-row span:first-child {
            color: #6b7280;
        }

        .invoice-page .total-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .invoice-page .grand-total {
            border-top: 2px solid #1f2937;
            margin-top: 8px;
            padding-top: 13px;
            font-size: 18px;
            font-weight: bold;
        }

        .invoice-page .balance-row {
            color: #dc2626;
            font-weight: bold;
        }

        .invoice-page .invoice-notes {
            margin: 0 35px 30px;
            padding: 18px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .invoice-page .invoice-notes h4 {
            font-size: 12px;
            margin: 0 0 7px;
        }

        .invoice-page .invoice-notes p {
            color: #6b7280;
            font-size: 11px;
            line-height: 1.6;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .invoice-page .invoice-footer {
            padding: 20px 35px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #9ca3af;
            font-size: 10px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .invoice-page .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .invoice-page .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .invoice-page .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 700px) {
            .invoice-page .topbar {
                padding: 15px 18px;
            }

            .invoice-page .content {
                padding: 18px;
            }

            .invoice-page .page-heading {
                flex-direction: column;
                align-items: flex-start;
            }

            .invoice-page .invoice-header {
                flex-direction: column;
                padding: 24px;
            }

            .invoice-page .invoice-title {
                text-align: left;
            }

            .invoice-page .invoice-meta {
                grid-template-columns: 1fr;
                padding: 24px;
            }

            .invoice-page .invoice-items {
                padding: 0 20px;
            }

            .invoice-page .invoice-table {
                min-width: 550px;
            }

            .invoice-page .invoice-bottom {
                padding: 24px;
            }

            .invoice-page .invoice-notes {
                margin: 0 24px 24px;
            }

            .invoice-page .invoice-footer {
                padding: 18px 24px;
            }
        }

        @media print {
            body {
                background: white !important;
            }

            .invoice-page {
                background: white !important;
            }

            .invoice-page .sidebar,
            .invoice-page .topbar,
            .invoice-page .breadcrumb,
            .invoice-page .page-heading,
            .invoice-page .alert {
                display: none !important;
            }

            .invoice-page .main {
                margin: 0 !important;
                width: 100% !important;
            }

            .invoice-page .content {
                max-width: none;
                padding: 0;
            }

            .invoice-page .invoice {
                border: none;
                border-radius: 0;
            }

            .invoice-page .invoice-header,
            .invoice-page .invoice-meta,
            .invoice-page .invoice-items,
            .invoice-page .invoice-bottom,
            .invoice-page .invoice-notes,
            .invoice-page .invoice-footer {
                break-inside: avoid;
            }

            @page {
                margin: 12mm;
            }
        }
    </style>

    @php
        $student = $invoice->student;
        $academicYear = $invoice->academicYear;

        $invoiceNumber = $invoice->invoice_number ?? 'INV-' . $invoice->id;

        $amount = (float) ($invoice->amount ?? 0);
        $amountPaid = (float) ($invoice->amount_paid ?? 0);
        $balance = max(0, $amount - $amountPaid);

        $rawStatus = $invoice->status instanceof \BackedEnum ? $invoice->status->value : (string) $invoice->status;

        $statusLabel =
            $invoice->status instanceof \BackedEnum && method_exists($invoice->status, 'label')
                ? $invoice->status->label()
                : \Illuminate\Support\Str::headline(str_replace('_', ' ', $rawStatus));

        $statusClass = match (strtolower($rawStatus)) {
            'paid' => 'status-paid',
            'pending', 'unpaid' => 'status-pending',
            'overdue' => 'status-overdue',
            'partial', 'partially_paid', 'part_paid' => 'status-partial',
            default => 'status-default',
        };

        $studentName = $student
            ? trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''))
            : 'Student not available';

        $studentName = $studentName !== '' ? $studentName : 'Student not available';
    @endphp

    <div class="invoice-page">
        <main class="main">

            <header class="topbar">
                <h1>Invoice Details</h1>

                <div class="avatar">
                    AU
                </div>
            </header>

            <section class="content">

                <div class="breadcrumb">
                    <a href="{{ route('admin.invoices.index') }}">Invoices</a>
                    &nbsp; / &nbsp;
                    Invoice Details
                </div>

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

                <div class="page-heading">
                    <div>
                        <h2>Invoice Details</h2>
                        <p>
                            Complete information for invoice
                            {{ $invoiceNumber }}.
                        </p>
                    </div>

                    <div class="buttons">
                        <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">
                            Back to Invoices
                        </a>

                        <a href="{{ route('admin.invoices.edit', $invoice) }}" class="btn btn-secondary">
                            Edit
                        </a>

                        <a href="{{ route('invoices.receipt.download', $invoice) }}" class="btn btn-secondary">
                            Download PDF
                        </a>

                        <button type="button" class="btn btn-primary" onclick="window.print()">
                            Print Invoice
                        </button>
                    </div>
                </div>

                <div class="invoice">

                    {{-- Invoice header --}}
                    <div class="invoice-header">
                        <div class="school">
                            <div class="school-logo">B</div>

                            <div>
                                <h3>BANG HS</h3>
                                <p>School Management System</p>
                                <p>Nigeria</p>
                            </div>
                        </div>

                        <div class="invoice-title">
                            <h1>INVOICE</h1>
                            <p>{{ $invoiceNumber }}</p>
                            <p>
                                Created:
                                {{ $invoice->created_at?->format('d F Y') ?? 'N/A' }}
                            </p>
                        </div>
                    </div>

                    {{-- Student and invoice information --}}
                    <div class="invoice-meta">

                        <div class="meta-section">
                            <h4>Bill To</h4>

                            <strong>{{ $studentName }}</strong>

                            <p>
                                Admission Number:
                                {{ $student->admission_no ?? 'N/A' }}
                            </p>

                            @if ($student)
                                <p>
                                    Student ID:
                                    {{ $student->id }}
                                </p>

                                @if (!empty($student->email))
                                    <p>Email: {{ $student->email }}</p>
                                @endif
                            @endif
                        </div>

                        <div class="meta-section">
                            <h4>Invoice Information</h4>

                            <strong>
                                Academic Year:
                                {{ $academicYear->name ?? ($academicYear->year ?? 'N/A') }}
                            </strong>

                            <p>
                                Term:
                                {{ $invoice->term instanceof \BackedEnum
                                    ? \Illuminate\Support\Str::headline($invoice->term->value)
                                    : \Illuminate\Support\Str::headline(str_replace('_', ' ', (string) $invoice->term)) }}
                            </p>

                            <p>
                                Due Date:
                                {{ $invoice->due_date ? \Illuminate\Support\Carbon::parse($invoice->due_date)->format('d F Y') : 'N/A' }}
                            </p>

                            <span class="status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                    </div>

                    {{-- Invoice amount --}}
                    <div class="invoice-items">
                        <table class="invoice-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Description</th>
                                    <th class="right">Quantity</th>
                                    <th class="right">Unit Price</th>
                                    <th class="right">Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>
                                        School fees — {{ $invoiceNumber }}
                                    </td>
                                    <td class="right">1</td>
                                    <td class="right">
                                        ₦{{ number_format($amount, 2) }}
                                    </td>
                                    <td class="right">
                                        ₦{{ number_format($amount, 2) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Totals --}}
                    <div class="invoice-bottom">
                        <div class="totals">

                            <div class="total-row">
                                <span>Subtotal</span>
                                <strong>
                                    ₦{{ number_format($amount, 2) }}
                                </strong>
                            </div>

                            <div class="total-row">
                                <span>Discount</span>
                                <strong>₦0.00</strong>
                            </div>

                            <div class="total-row grand-total">
                                <span>Total</span>
                                <strong>
                                    ₦{{ number_format($amount, 2) }}
                                </strong>
                            </div>

                            <div class="total-row">
                                <span>Amount Paid</span>
                                <strong>
                                    ₦{{ number_format($amountPaid, 2) }}
                                </strong>
                            </div>

                            <div class="total-row balance-row">
                                <span>Balance Due</span>
                                <strong>
                                    ₦{{ number_format($balance, 2) }}
                                </strong>
                            </div>

                        </div>
                    </div>

                    {{-- Notes --}}
                    <div class="invoice-notes">
                        <h4>Notes & Payment Instructions</h4>

                        <p>
                            Thank you for your payment and for choosing BANG HS.
                            Please retain this invoice for your records.
                            Use the invoice number when making payment enquiries.
                        </p>
                    </div>

                    {{-- Footer --}}
                    <div class="invoice-footer">
                        This is a computer-generated invoice and does not
                        require a physical signature.
                        <br>
                        Invoice Reference: {{ $invoiceNumber }}
                    </div>

                </div>
            </section>
        </main>
    </div>

@endsection
