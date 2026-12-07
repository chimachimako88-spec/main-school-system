@extends('layouts.admin')

@section('title', 'Edit Fee')

@section('content')

    <style>
        .fee-page {
            width: 100%;
            color: #1f2937;
        }

        .fee-page * {
            box-sizing: border-box;
        }

        .fee-page .content {
            padding: 28px;
        }

        .fee-page .page-header {
            margin-bottom: 22px;
        }

        .fee-page .page-header h1 {
            font-size: 26px;
            margin-bottom: 6px;
        }

        .fee-page .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .fee-page .form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 20px;
        }

        .fee-page .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .fee-page .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .fee-page .card-header h3 {
            font-size: 16px;
            margin: 0;
        }

        .fee-page .card-header p {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
        }

        .fee-page .card-body,
        .fee-page .summary {
            padding: 20px;
        }

        .fee-page .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .fee-page .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 16px;
        }

        .fee-page .form-group:last-child {
            margin-bottom: 0;
        }

        .fee-page label {
            font-size: 13px;
            font-weight: 600;
        }

        .fee-page input,
        .fee-page select,
        .fee-page textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 11px 12px;
            outline: none;
            font-size: 13px;
            background: #fff;
            color: #1f2937;
        }

        .fee-page input:focus,
        .fee-page select:focus,
        .fee-page textarea:focus {
            border-color: #4f46e5;
        }

        .fee-page input[readonly] {
            background: #f9fafb;
            color: #6b7280;
        }

        .fee-page .field-error {
            color: #dc2626;
            font-size: 12px;
        }

        .fee-page .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        .fee-page .summary-row.total {
            font-size: 17px;
            font-weight: bold;
            border-bottom: none;
        }

        .fee-page .balance {
            color: #dc2626;
            font-weight: bold;
        }

        .fee-page .status-box {
            margin-top: 15px;
            padding: 12px;
            border-radius: 7px;
            background: #f9fafb;
            text-align: center;
            font-size: 13px;
        }

        .fee-page .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
            margin-bottom: 25px;
        }

        .fee-page .left-actions,
        .fee-page .right-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .fee-page .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: none;
            padding: 11px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            white-space: nowrap;
        }

        .fee-page .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .fee-page .btn-primary:hover {
            background: #4338ca;
        }

        .fee-page .btn-secondary {
            background: #e5e7eb;
            color: #1f2937;
        }

        .fee-page .btn-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .fee-page .alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 7px;
            font-size: 14px;
        }

        .fee-page .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .fee-page .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 950px) {
            .fee-page .form-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .fee-page .content {
                padding: 18px;
            }

            .fee-page .form-grid {
                grid-template-columns: 1fr;
            }

            .fee-page .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .fee-page .left-actions,
            .fee-page .right-actions {
                width: 100%;
            }

            .fee-page .right-actions {
                flex-direction: column;
            }

            .fee-page .btn {
                width: 100%;
            }
        }
    </style>

    <div class="fee-page">
        <main class="content">

            <div class="page-header">
                <h1>Edit Fee</h1>
                <p>
                    Update fee record
                    FEE-{{ str_pad((string) $fee->id, 6, '0', STR_PAD_LEFT) }}.
                </p>
            </div>

            {{-- Success message --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error message --}}
            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Please correct the following errors:</strong>
                    <ul style="margin: 8px 0 0 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="editFeeForm" action="{{ route('admin.fees.update', $fee) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-layout">

                    {{-- Main form column --}}
                    <div>

                        {{-- Student and academic information --}}
                        <div class="card">
                            <div class="card-header">
                                <h3>Student Information</h3>
                                <p>Update the student and academic details for this fee.</p>
                            </div>

                            <div class="card-body">
                                <div class="form-grid">

                                    <div class="form-group">
                                        <label for="fee_id">Fee ID</label>

                                        <input type="text" id="fee_id"
                                            value="FEE-{{ str_pad((string) $fee->id, 6, '0', STR_PAD_LEFT) }}" readonly>
                                    </div>

                                    <div class="form-group">
                                        <label for="student_id">Student</label>

                                        <select name="student_id" id="student_id" required>
                                            <option value="">Select student</option>

                                            @foreach ($students as $student)
                                                <option value="{{ $student->id }}" @selected(old('student_id', $fee->student_id) == $student->id)>
                                                    {{ $student->first_name }}
                                                    {{ $student->last_name }}
                                                    @if ($student->admission_no)
                                                        — {{ $student->admission_no }}
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('student_id')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="school_class_id">Class</label>

                                        <select name="school_class_id" id="school_class_id" required>
                                            <option value="">Select class</option>

                                            @foreach ($classes as $class)
                                                <option value="{{ $class->id }}" @selected(old('school_class_id', $fee->school_class_id) == $class->id)>
                                                    {{ $class->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('school_class_id')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="academic_year_id">Academic Year</label>

                                        <select name="academic_year_id" id="academic_year_id" required>
                                            <option value="">Select academic year</option>

                                            @foreach ($academicYears as $academicYear)
                                                <option value="{{ $academicYear->id }}" @selected(old('academic_year_id', $fee->academic_year_id) == $academicYear->id)>
                                                    {{ $academicYear->name ??
                                                        ($academicYear->year ?? ($academicYear->academic_year ?? 'Academic Year #' . $academicYear->id)) }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('academic_year_id')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="term">Term</label>

                                        <select name="term" id="term" required>
                                            <option value="">Select term</option>

                                            @foreach ([
            'First Term' => 'First Term',
            'Second Term' => 'Second Term',
            'Third Term' => 'Third Term',
        ] as $value => $label)
                                                <option value="{{ $value }}" @selected(old('term', $fee->term) == $value)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('term')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Fee amount information --}}
                        <div class="card">
                            <div class="card-header">
                                <h3>Fee Details</h3>
                                <p>Enter the total fee amount and any payment already recorded.</p>
                            </div>

                            <div class="card-body">

                                <div class="form-grid">

                                    <div class="form-group">
                                        <label for="amount">Fee Amount (₦)</label>

                                        <input type="number" name="amount" id="amount" min="0" step="0.01"
                                            value="{{ old('amount', $fee->amount) }}" required>

                                        @error('amount')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="amount_paid">Amount Paid (₦)</label>

                                        <input type="number" name="amount_paid" id="amount_paid" min="0"
                                            step="0.01" value="{{ old('amount_paid', $fee->amount_paid ?? 0) }}"
                                            required>

                                        @error('amount_paid')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="due_date">Due Date</label>

                                        <input type="date" name="due_date" id="due_date"
                                            value="{{ old('due_date', $fee->due_date ? \Illuminate\Support\Carbon::parse($fee->due_date)->format('Y-m-d') : '') }}">

                                        @error('due_date')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="status">Status</label>

                                        <select name="status" id="status" required>
                                            @foreach ([
            'Pending' => 'Pending',
            'Partially Paid' => 'Partially Paid',
            'Paid' => 'Paid',
            'Overdue' => 'Overdue',
        ] as $value => $label)
                                                <option value="{{ $value }}" @selected(old('status', $fee->status) == $value)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('status')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                            </div>
                        </div>

                    </div>

                    {{-- Summary column --}}
                    <div>
                        <div class="card">
                            <div class="card-header">
                                <h3>Fee Summary</h3>
                            </div>

                            <div class="summary">

                                <div class="summary-row">
                                    <span>Fee Amount</span>
                                    <strong id="summaryAmount">₦0.00</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Amount Paid</span>
                                    <strong id="summaryPaid">₦0.00</strong>
                                </div>

                                <div class="summary-row total">
                                    <span>Balance</span>
                                    <strong id="summaryBalance" class="balance">₦0.00</strong>
                                </div>

                                <div class="status-box">
                                    Status:
                                    <strong id="summaryStatus">
                                        {{ $fee->status }}
                                    </strong>
                                </div>

                                <p style="font-size:12px;color:#6b7280;margin-top:14px;line-height:1.6;">
                                    This summary is a preview. The saved values depend on the
                                    validation and business rules in your controller and
                                    FeeRequest.
                                </p>

                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h3>Record Information</h3>
                            </div>

                            <div class="card-body">
                                <div class="form-group">
                                    <label>Created At</label>
                                    <input type="text"
                                        value="{{ $fee->created_at?->format('d M Y, h:i A') ?? 'N/A' }}" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Last Updated</label>
                                    <input type="text"
                                        value="{{ $fee->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Form actions --}}
                <div class="form-actions">

                    <div class="left-actions">
                        <button type="submit" form="deleteFeeForm" class="btn btn-danger">
                            Delete Fee
                        </button>
                    </div>

                    <div class="right-actions">
                        <a href="{{ route('admin.fees.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Update Fee
                        </button>
                    </div>

                </div>

            </form>

            {{-- Separate delete form: do not nest forms --}}
            <form id="deleteFeeForm" action="{{ route('admin.fees.destroy', $fee) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this fee? A fee with a recorded payment cannot be deleted.');">
                @csrf
                @method('DELETE')
            </form>

        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const amountInput = document.getElementById('amount');
            const paidInput = document.getElementById('amount_paid');
            const statusInput = document.getElementById('status');

            const summaryAmount = document.getElementById('summaryAmount');
            const summaryPaid = document.getElementById('summaryPaid');
            const summaryBalance = document.getElementById('summaryBalance');
            const summaryStatus = document.getElementById('summaryStatus');

            function money(value) {
                return new Intl.NumberFormat('en-NG', {
                    style: 'currency',
                    currency: 'NGN',
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(value);
            }

            function calculateSummary() {
                const amount = Math.max(0, Number(amountInput.value) || 0);
                const paid = Math.max(0, Number(paidInput.value) || 0);
                const balance = Math.max(0, amount - paid);

                summaryAmount.textContent = money(amount);
                summaryPaid.textContent = money(paid);
                summaryBalance.textContent = money(balance);

                // Preview only. The server remains responsible for saved status.
                let status = 'Pending';

                if (amount > 0 && paid >= amount) {
                    status = 'Paid';
                } else if (paid > 0) {
                    status = 'Partially Paid';
                }

                const selectedStatus = statusInput.value;

                summaryStatus.textContent = selectedStatus || status;
            }

            amountInput.addEventListener('input', calculateSummary);
            paidInput.addEventListener('input', calculateSummary);
            statusInput.addEventListener('change', calculateSummary);

            calculateSummary();
        });
    </script>

@endsection
