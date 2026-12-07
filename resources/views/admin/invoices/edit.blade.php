@extends('layouts.admin')

@section('title', 'Edit Invoice')

@section('content')

    <style>
        .invoice-edit {
            padding: 30px;
            max-width: 1200px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .invoice-edit * {
            box-sizing: border-box;
        }

        .invoice-edit a {
            text-decoration: none;
        }

        .invoice-edit .breadcrumb {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .invoice-edit .breadcrumb a {
            color: #2563eb;
        }

        .invoice-edit .page-title {
            margin-bottom: 25px;
        }

        .invoice-edit .page-title h2 {
            font-size: 24px;
            margin: 0 0 6px;
        }

        .invoice-edit .page-title p {
            color: #6b7280;
            font-size: 13px;
            margin: 0;
        }

        .invoice-edit .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .invoice-edit .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .invoice-edit .card-header h3 {
            font-size: 15px;
            margin: 0;
        }

        .invoice-edit .card-header p {
            color: #6b7280;
            font-size: 11px;
            margin: 5px 0 0;
        }

        .invoice-edit .card-body {
            padding: 22px;
        }

        .invoice-edit .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .invoice-edit .form-group {
            min-width: 0;
        }

        .invoice-edit .full {
            grid-column: 1 / -1;
        }

        .invoice-edit label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .invoice-edit .required {
            color: #dc2626;
        }

        .invoice-edit input,
        .invoice-edit select {
            display: block;
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-size: 13px;
        }

        .invoice-edit input:focus,
        .invoice-edit select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, .1);
        }

        .invoice-edit .readonly {
            background: #f3f4f6;
            font-weight: bold;
        }

        .invoice-edit .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .invoice-edit .hint {
            color: #6b7280;
            font-size: 11px;
            line-height: 1.5;
            margin-top: 6px;
        }

        .invoice-edit .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .invoice-edit .summary-item {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
        }

        .invoice-edit .summary-item span {
            display: block;
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .invoice-edit .summary-item strong {
            display: block;
            font-size: 18px;
            overflow-wrap: anywhere;
        }

        .invoice-edit .actions {
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
        }

        .invoice-edit .right-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .invoice-edit .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 7px;
            padding: 11px 18px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .invoice-edit .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .invoice-edit .btn-primary:hover {
            background: #1d4ed8;
        }

        .invoice-edit .btn-secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .invoice-edit .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .invoice-edit .btn-danger:hover {
            background: #fecaca;
        }

        .invoice-edit .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .invoice-edit .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .invoice-edit .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 700px) {
            .invoice-edit {
                padding: 18px;
            }

            .invoice-edit .form-grid,
            .invoice-edit .summary {
                grid-template-columns: 1fr;
            }

            .invoice-edit .full {
                grid-column: auto;
            }

            .invoice-edit .card-body {
                padding: 16px;
            }

            .invoice-edit .actions {
                align-items: stretch;
                flex-direction: column;
            }

            .invoice-edit .right-actions {
                justify-content: flex-end;
            }
        }
    </style>

    @php
        $currentStatus = old(
            'status',
            $invoice->status instanceof \App\Enums\InvoiceStatus ? $invoice->status->value : (string) $invoice->status,
        );

        $invoiceDate = old(
            'invoice_date',
            $invoice->invoice_date ? \Illuminate\Support\Carbon::parse($invoice->invoice_date)->format('Y-m-d') : '',
        );

        $dueDate = old(
            'due_date',
            $invoice->due_date ? \Illuminate\Support\Carbon::parse($invoice->due_date)->format('Y-m-d') : '',
        );

        $studentName = trim(($invoice->student->first_name ?? '') . ' ' . ($invoice->student->last_name ?? ''));

        $academicYearName =
            $invoice->academicYear->name ??
            ($invoice->academicYear->year ?? ($invoice->academicYear->academic_year ?? 'Not assigned'));
    @endphp

    <div class="invoice-edit">

        <div class="breadcrumb">
            <a href="{{ route('admin.invoices.index') }}">Invoices</a>
            &nbsp; / &nbsp;
            Edit Invoice
        </div>

        <div class="page-title">
            <h2>Edit Invoice</h2>
            <p>
                Update invoice {{ $invoice->invoice_number }}.
            </p>
        </div>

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

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Please correct the following errors:</strong>

                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="editInvoiceForm" action="{{ route('admin.invoices.update', $invoice) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- INVOICE INFORMATION --}}
            <div class="card">

                <div class="card-header">
                    <h3>Invoice Information</h3>
                    <p>Modify the invoice details.</p>
                </div>

                <div class="card-body">

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="invoice_number">
                                Invoice Number
                            </label>

                            <input type="text" id="invoice_number" name="invoice_number" class="readonly"
                                value="{{ old('invoice_number', $invoice->invoice_number) }}" readonly>

                            @error('invoice_number')
                                <div class="field-error">{{ $message }}</div>
                            @enderror

                            <div class="hint">
                                The invoice number is read-only on this page.
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="invoice_date">
                                Invoice Date
                                <span class="required">*</span>
                            </label>

                            <input type="date" id="invoice_date" name="invoice_date" value="{{ $invoiceDate }}"
                                required>

                            @error('invoice_date')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="student_id">
                                Student
                                <span class="required">*</span>
                            </label>

                            <select id="student_id" name="student_id" required>
                                <option value="">Select student</option>

                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}" @selected((string) old('student_id', $invoice->student_id) === (string) $student->id)>
                                        {{ $student->first_name }}
                                        {{ $student->last_name }}
                                        — {{ $student->admission_no }}
                                    </option>
                                @endforeach
                            </select>

                            @error('student_id')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="academic_year_id">
                                Academic Year
                                <span class="required">*</span>
                            </label>

                            <select id="academic_year_id" name="academic_year_id" required>
                                <option value="">Select academic year</option>

                                @foreach ($academicYears as $academicYear)
                                    <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id', $invoice->academic_year_id) === (string) $academicYear->id)>
                                        {{ $academicYear->name ??
                                            ($academicYear->year ?? ($academicYear->academic_year ?? 'Academic Year #' . $academicYear->id)) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('academic_year_id')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="term">
                                Term
                                <span class="required">*</span>
                            </label>

                            <select id="term" name="term" required>
                                <option value="">Select term</option>

                                <option value="First Term" @selected(old('term', $invoice->term) === 'First Term')>
                                    First Term
                                </option>

                                <option value="Second Term" @selected(old('term', $invoice->term) === 'Second Term')>
                                    Second Term
                                </option>

                                <option value="Third Term" @selected(old('term', $invoice->term) === 'Third Term')>
                                    Third Term
                                </option>
                            </select>

                            @error('term')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="due_date">
                                Due Date
                                <span class="required">*</span>
                            </label>

                            <input type="date" id="due_date" name="due_date" value="{{ $dueDate }}" required>

                            @error('due_date')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status_display">Invoice Status</label>
                            <input id="status_display" type="text"
                                value="{{ $invoice->status?->label() ?? 'Pending' }}" readonly>
                            <div class="hint">Status is updated automatically from completed payments.</div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- INVOICE AMOUNT --}}
            <div class="card">

                <div class="card-header">
                    <h3>Invoice Amount</h3>
                    <p>Update the invoice amount and any payment already recorded.</p>
                </div>

                <div class="card-body">

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="amount">
                                Total Amount (₦)
                                <span class="required">*</span>
                            </label>

                            <input type="number" id="amount" name="amount"
                                value="{{ old('amount', $invoice->amount) }}" min="0.01" step="0.01" required>

                            @error('amount')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="amount_paid">Amount Paid (₦)</label>

                            <input type="number" id="amount_paid"
                                value="{{ number_format($paidAmount, 2, '.', '') }}" min="0" step="0.01" readonly>

                            <div class="hint">
                                Calculated from completed payments.
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </form>

        {{-- SUMMARY --}}
        <div class="card">

            <div class="card-header">
                <h3>Invoice Summary</h3>
                <p>Review the current invoice before saving your changes.</p>
            </div>

            <div class="card-body">

                <div class="summary">

                    <div class="summary-item">
                        <span>Student</span>
                        <strong id="summaryStudent">
                            {{ $studentName !== '' ? $studentName : 'Not assigned' }}
                        </strong>
                    </div>

                    <div class="summary-item">
                        <span>Academic Year</span>
                        <strong id="summaryYear">
                            {{ $academicYearName }}
                        </strong>
                    </div>

                    <div class="summary-item">
                        <span>Term</span>
                        <strong id="summaryTerm">
                            {{ $invoice->term }}
                        </strong>
                    </div>

                    <div class="summary-item">
                        <span>Invoice Amount</span>
                        <strong id="summaryAmount">
                            ₦{{ number_format((float) $invoice->amount, 2) }}
                        </strong>
                    </div>

                    <div class="summary-item">
                        <span>Amount Paid</span>
                        <strong id="summaryPaid">
                            ₦{{ number_format($paidAmount, 2) }}
                        </strong>
                    </div>

                    <div class="summary-item">
                        <span>Balance</span>
                        <strong id="summaryBalance">
                            ₦{{ number_format(max(0, (float) $invoice->total_amount - $paidAmount), 2) }}
                        </strong>
                    </div>

                </div>

                <p class="hint" style="margin-top: 15px;">
                    This summary is a preview. Payment and invoice totals should
                    also be validated by your Laravel request and business logic.
                </p>

            </div>
        </div>

        {{-- ACTIONS --}}
        <div class="card">
            <div class="actions">

                {{-- Separate DELETE form: do not nest it inside the update form. --}}
                <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete invoice {{ $invoice->invoice_number }}? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Delete Invoice
                    </button>
                </form>

                <div class="right-actions">

                    <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" form="editInvoiceForm" class="btn btn-primary">
                        Update Invoice
                    </button>

                </div>

            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editInvoiceForm');
            const studentSelect = document.getElementById('student_id');
            const academicYearSelect = document.getElementById('academic_year_id');
            const termSelect = document.getElementById('term');
            const amountInput = document.getElementById('amount');
            const amountPaidInput = document.getElementById('amount_paid');

            const money = new Intl.NumberFormat('en-NG', {
                style: 'currency',
                currency: 'NGN',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            function updateSummary() {
                const studentOption =
                    studentSelect.options[studentSelect.selectedIndex];

                const yearOption =
                    academicYearSelect.options[academicYearSelect.selectedIndex];

                const amount = Math.max(0, Number(amountInput.value) || 0);
                const paid = Math.max(0, Number(amountPaidInput.value) || 0);
                const balance = Math.max(0, amount - paid);

                document.getElementById('summaryStudent').textContent =
                    studentOption && studentOption.value ?
                    studentOption.textContent.trim().split(' — ')[0] :
                    'Not assigned';

                document.getElementById('summaryYear').textContent =
                    yearOption && yearOption.value ?
                    yearOption.textContent.trim() :
                    'Not assigned';

                document.getElementById('summaryTerm').textContent =
                    termSelect.value || 'Not selected';

                document.getElementById('summaryAmount').textContent =
                    money.format(amount);

                document.getElementById('summaryPaid').textContent =
                    money.format(paid);

                document.getElementById('summaryBalance').textContent =
                    money.format(balance);
            }

            [
                studentSelect,
                academicYearSelect,
                termSelect,
                amountInput,
                amountPaidInput
            ].forEach(function(element) {
                element.addEventListener('change', updateSummary);
                element.addEventListener('input', updateSummary);
            });

            form.addEventListener('submit', function(event) {
                const amount = Number(amountInput.value) || 0;
                const paid = Number(amountPaidInput.value) || 0;

                if (amount <= 0) {
                    event.preventDefault();
                    alert('Invoice amount must be greater than zero.');
                    amountInput.focus();
                    return;
                }

                if (paid < 0 || paid > amount) {
                    event.preventDefault();
                    alert('Amount paid must be between zero and the invoice amount.');
                    amountPaidInput.focus();
                }
            });

            updateSummary();
        });
    </script>

@endsection
