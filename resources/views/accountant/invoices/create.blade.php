@extends('layouts.accountants')

@section('title', 'Create Invoice')

@section('content')

    @php
        use Illuminate\Support\Str;

        $routePrefix = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        $indexRoute = $routePrefix . '.invoices.index';
        $storeRoute = $routePrefix . '.invoices.store';

        // Label for a string or enum value
        $labelOf = function ($value) {
            if ($value instanceof \BackedEnum) {
                return method_exists($value, 'label') ? $value->label() : Str::headline((string) $value->value);
            }

            return Str::headline((string) $value);
        };
    @endphp

    <style>
        .invoice-create {
            padding: 30px;
            max-width: 1400px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .invoice-create * {
            box-sizing: border-box;
        }

        .invoice-create a {
            text-decoration: none;
        }

        .invoice-create .breadcrumb {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .invoice-create .breadcrumb a {
            color: #2563eb;
        }

        .invoice-create .page-title {
            margin-bottom: 25px;
        }

        .invoice-create .page-title h2 {
            font-size: 24px;
            margin: 0 0 7px;
        }

        .invoice-create .page-title p {
            color: #6b7280;
            font-size: 13px;
            margin: 0;
        }

        .invoice-create .layout {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
            gap: 22px;
            align-items: start;
        }

        .invoice-create .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .invoice-create .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .invoice-create .card-header h3 {
            font-size: 15px;
            margin: 0;
        }

        .invoice-create .card-header p {
            color: #6b7280;
            font-size: 11px;
            margin: 5px 0 0;
        }

        .invoice-create .card-body {
            padding: 22px;
        }

        .invoice-create .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .invoice-create .form-group {
            min-width: 0;
        }

        .invoice-create .full {
            grid-column: 1 / -1;
        }

        .invoice-create label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .invoice-create .required {
            color: #dc2626;
        }

        .invoice-create input,
        .invoice-create select,
        .invoice-create textarea {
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

        .invoice-create input:focus,
        .invoice-create select:focus,
        .invoice-create textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, .1);
        }

        .invoice-create .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .invoice-create .hint {
            color: #6b7280;
            font-size: 11px;
            margin-top: 6px;
            line-height: 1.5;
        }

        .invoice-create .readonly {
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            background: #f3f4f6;
            color: #6b7280;
            font-size: 13px;
        }

        .invoice-create .summary {
            padding: 18px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .invoice-create .summary h4 {
            font-size: 14px;
            margin: 0 0 17px;
        }

        .invoice-create .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 14px;
            font-size: 12px;
        }

        .invoice-create .summary-row span {
            color: #6b7280;
        }

        .invoice-create .summary-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .invoice-create .summary-total {
            border-top: 1px solid #d1d5db;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 18px;
        }

        .invoice-create .summary-total span {
            color: #111827;
            font-weight: bold;
        }

        .invoice-create .info-box {
            background: #eff6ff;
            color: #1e40af;
            border-radius: 7px;
            padding: 12px;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 16px;
        }

        .invoice-create .actions {
            padding: 20px;
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
        }

        .invoice-create .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 7px;
            padding: 11px 18px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .invoice-create .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .invoice-create .btn-primary:hover {
            background: #1d4ed8;
        }

        .invoice-create .btn-secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .invoice-create .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .invoice-create .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .invoice-create .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 900px) {
            .invoice-create .layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .invoice-create {
                padding: 18px;
            }

            .invoice-create .form-grid {
                grid-template-columns: 1fr;
            }

            .invoice-create .full {
                grid-column: auto;
            }

            .invoice-create .card-body {
                padding: 16px;
            }

            .invoice-create .actions {
                padding: 16px;
            }

            .invoice-create .btn {
                flex: 1;
            }
        }
    </style>

    <div class="invoice-create">

        <div class="breadcrumb">
            <a href="{{ route($indexRoute) }}">Invoices</a>
            &nbsp; / &nbsp;
            Create Invoice
        </div>

        <div class="page-title">
            <h2>Create New Invoice</h2>
            <p>Generate an invoice for a student's school fees.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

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

        <form id="invoiceForm" action="{{ route($storeRoute) }}" method="POST">
            @csrf

            <div class="layout">

                {{-- LEFT COLUMN --}}
                <div>

                    {{-- Invoice information --}}
                    <div class="card">
                        <div class="card-header">
                            <h3>Invoice Information</h3>
                            <p>Invoice number is generated automatically when you save.</p>
                        </div>

                        <div class="card-body">
                            <div class="form-grid">

                                <div class="form-group">
                                    <label for="invoice_date">
                                        Invoice Date <span class="required">*</span>
                                    </label>

                                    <input type="date" id="invoice_date" name="invoice_date"
                                        value="{{ old('invoice_date', now()->toDateString()) }}" required>

                                    @error('invoice_date')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="student_id">
                                        Student <span class="required">*</span>
                                    </label>

                                    <select id="student_id" name="student_id" required>
                                        <option value="">Select student</option>

                                        @foreach ($students as $student)
                                            <option value="{{ $student->id }}"
                                                data-student-name="{{ $student->first_name }} {{ $student->last_name }}"
                                                data-admission-no="{{ $student->admission_no }}"
                                                @selected((string) old('student_id') === (string) $student->id)>
                                                {{ $student->first_name }} {{ $student->last_name }}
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
                                        Academic Year <span class="required">*</span>
                                    </label>

                                    <select id="academic_year_id" name="academic_year_id" required>
                                        <option value="">Select academic year</option>

                                        @foreach ($academicYears as $academicYear)
                                            <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id') === (string) $academicYear->id)>
                                                {{ $academicYear->name ?? ($academicYear->year ?? ($academicYear->academic_year ?? 'Academic Year #' . $academicYear->id)) }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('academic_year_id')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="term">
                                        Term <span class="required">*</span>
                                    </label>

                                    <select id="term" name="term" required>
                                        <option value="">Select term</option>

                                        @foreach ($terms as $termOption)
                                            <option value="{{ $termOption->value }}" @selected(old('term') === $termOption->value)>
                                                {{ $labelOf($termOption) }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('term')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="due_date">
                                        Due Date <span class="required">*</span>
                                    </label>

                                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}"
                                        required>

                                    @error('due_date')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Invoice amount --}}
                    <div class="card">
                        <div class="card-header">
                            <h3>Invoice Amount</h3>
                            <p>Enter the total amount for this invoice.</p>
                        </div>

                        <div class="card-body">
                            <div class="form-grid">

                                <div class="form-group">
                                    <label for="amount">
                                        Subtotal (₦) <span class="required">*</span>
                                    </label>

                                    <input type="number" id="amount" name="subtotal"
                                        value="{{ old('subtotal', old('amount')) }}" min="0.01" step="0.01"
                                        placeholder="e.g. 250000" required>

                                    @error('subtotal')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror

                                    <div class="hint">Enter the full amount due for this invoice.</div>
                                </div>

                                <div class="form-group">
                                    <label for="amount_paid">Amount Paid (₦)</label>

                                    <input type="number" id="amount_paid"
                                        value="0.00" min="0" step="0.01" readonly>

                                    <div class="hint">Payments are recorded separately and counted after completion.</div>
                                </div>

                                <div class="form-group full">
                                    <label>Invoice Status</label>
                                    <div class="readonly">Pending — updated after a completed payment.</div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                {{-- RIGHT COLUMN --}}
                <div>
                    <div class="card">
                        <div class="card-header">
                            <h3>Invoice Summary</h3>
                        </div>

                        <div class="card-body">
                            <div class="summary">

                                <h4>Payment Summary</h4>

                                <div class="summary-row">
                                    <span>Student</span>
                                    <strong id="summaryStudent">—</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Admission No.</span>
                                    <strong id="summaryAdmission">—</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Term</span>
                                    <strong id="summaryTerm">—</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Academic Year</span>
                                    <strong id="summaryYear">—</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Invoice Amount</span>
                                    <strong id="summaryAmount">₦0.00</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Amount Paid</span>
                                    <strong id="summaryPaid">₦0.00</strong>
                                </div>

                                <div class="summary-row summary-total">
                                    <span>Balance</span>
                                    <strong id="summaryBalance">₦0.00</strong>
                                </div>

                            </div>

                            <div class="info-box">
                                <strong>Important:</strong>
                                This form creates one invoice with a single total.
                                Individual fee items and discounts require additional
                                database fields or a separate invoice-items table.
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="card">
                <div class="actions">
                    <a href="{{ route($indexRoute) }}" class="btn btn-secondary">Cancel</a>

                    <button type="submit" class="btn btn-primary">Create Invoice</button>
                </div>
            </div>

        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
                const studentOption = studentSelect.options[studentSelect.selectedIndex];
                const yearOption = academicYearSelect.options[academicYearSelect.selectedIndex];
                const termOption = termSelect.options[termSelect.selectedIndex];

                const amount = Math.max(0, Number(amountInput.value) || 0);
                const paid = Math.max(0, Number(amountPaidInput.value) || 0);
                const balance = Math.max(0, amount - paid);

                document.getElementById('summaryStudent').textContent =
                    studentOption?.dataset.studentName || '—';

                document.getElementById('summaryAdmission').textContent =
                    studentOption?.dataset.admissionNo || '—';

                document.getElementById('summaryTerm').textContent =
                    termOption && termOption.value ? termOption.textContent.trim() : '—';

                document.getElementById('summaryYear').textContent =
                    yearOption && yearOption.value ? yearOption.textContent.trim() : '—';

                document.getElementById('summaryAmount').textContent = money.format(amount);
                document.getElementById('summaryPaid').textContent = money.format(paid);
                document.getElementById('summaryBalance').textContent = money.format(balance);
            }

            [studentSelect, academicYearSelect, termSelect, amountInput, amountPaidInput]
            .forEach(function(element) {
                element.addEventListener('change', updateSummary);
                element.addEventListener('input', updateSummary);
            });

            document.getElementById('invoiceForm').addEventListener('submit', function(event) {
                const amount = Number(amountInput.value) || 0;
                const paid = Number(amountPaidInput.value) || 0;

                if (paid > amount) {
                    event.preventDefault();
                    alert('The amount already paid cannot exceed the invoice amount.');
                    amountPaidInput.focus();
                }
            });

            updateSummary();
        });
    </script>

@endsection
