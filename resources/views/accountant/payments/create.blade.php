@extends($layout ?? 'layouts.admin')

@section('title', 'Make a Payment')

@section('content')

    @php
        use Illuminate\Support\Facades\Route;
        use Illuminate\Support\Str;

        // Role as a plain string (works whether `role` is an enum or a string)
        $roleValue = auth()->user()?->role;
        $role = $roleValue instanceof \BackedEnum ? (string) $roleValue->value : (string) $roleValue;

        $canRecord = $canRecord ?? false;

        // First named route that exists: the user's own area, then admin
$resolveRoute = function (string $action) use ($role) {
    foreach (["{$role}.payments.{$action}", "admin.payments.{$action}"] as $name) {
        if (Route::has($name)) {
            return $name;
        }
    }

    return null;
};

$storeRoute = $resolveRoute('store');
$indexRoute = $canRecord ? $resolveRoute('index') : null;
$cancelUrl = $indexRoute ? route($indexRoute) : url()->previous();

// Label for a string or backed enum
$labelOf = function ($value) {
    if ($value instanceof \BackedEnum) {
        return method_exists($value, 'label') ? $value->label() : Str::headline((string) $value->value);
    }

    return Str::headline((string) $value);
};

$balances = $balances ?? [];

// Preselect the student when only one is available
$selectedStudent = old('student_id', $students->count() === 1 ? $students->first()->id : null);
    @endphp

    <style>
        .payment-page {
            background: #f5f7fb;
            color: #1f2937;
            padding: 30px;
            max-width: 1100px;
            margin: 0 auto;
            font-family: Arial, sans-serif;
        }

        .payment-page * {
            box-sizing: border-box;
        }

        .payment-page a {
            text-decoration: none;
            color: inherit;
        }

        .payment-page .page-title {
            margin-bottom: 25px;
        }

        .payment-page .page-title h1 {
            font-size: 25px;
            margin: 0 0 5px;
        }

        .payment-page .page-title p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .payment-page .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .payment-page .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .payment-page .card-header h3 {
            font-size: 17px;
            margin: 0;
        }

        .payment-page .card-body {
            padding: 22px;
        }

        .payment-page .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .payment-page .form-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .payment-page .form-group.full {
            grid-column: 1 / -1;
        }

        .payment-page label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .payment-page .required {
            color: #dc2626;
        }

        .payment-page input,
        .payment-page select,
        .payment-page textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-size: 14px;
        }

        .payment-page input:focus,
        .payment-page select:focus,
        .payment-page textarea:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgb(79 70 229 / 10%);
        }

        .payment-page textarea {
            resize: vertical;
            min-height: 100px;
        }

        .payment-page .field-error {
            display: block;
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .payment-page .help-text {
            color: #6b7280;
            font-size: 12px;
            margin: 6px 0 0;
            line-height: 1.5;
        }

        .payment-page .student-preview {
            display: none;
            margin-top: 15px;
            padding: 15px;
            border-radius: 8px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
        }

        .payment-page .student-preview strong {
            display: block;
            margin-bottom: 5px;
        }

        .payment-page .student-preview span {
            color: #6b7280;
            font-size: 13px;
        }

        .payment-page .balance-hint {
            display: none;
            margin-top: 8px;
            padding: 9px 12px;
            border-radius: 7px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 12px;
        }

        .payment-page .notice {
            padding: 12px 14px;
            border-radius: 8px;
            background: #fef3c7;
            color: #92400e;
            font-size: 13px;
            line-height: 1.5;
        }

        .payment-page .summary {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 18px;
        }

        .payment-page .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding: 10px 0;
            font-size: 14px;
        }

        .payment-page .summary-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .payment-page .summary-row.total {
            border-top: 1px solid #d1d5db;
            margin-top: 8px;
            padding-top: 15px;
            font-size: 19px;
            font-weight: bold;
        }

        .payment-page .form-footer {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .payment-page .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: none;
            border-radius: 7px;
            padding: 11px 18px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
        }

        .payment-page .btn-primary {
            background: #4f46e5;
            color: #fff;
        }

        .payment-page .btn-primary:hover {
            background: #4338ca;
        }

        .payment-page .btn-primary:disabled {
            background: #a5b4fc;
            cursor: not-allowed;
        }

        .payment-page .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .payment-page .btn-secondary:hover {
            background: #d1d5db;
        }

        .payment-page .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .payment-page .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .payment-page .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        @media (max-width: 750px) {
            .payment-page {
                padding: 15px;
            }

            .payment-page .form-grid {
                grid-template-columns: 1fr;
            }

            .payment-page .form-group.full {
                grid-column: auto;
            }

            .payment-page .card-body {
                padding: 16px;
            }

            .payment-page .form-footer .btn {
                flex: 1;
            }
        }
    </style>

    <main class="payment-page">

        <div class="page-title">
            <h1>Make Payment</h1>
            <p>
                {{ $canRecord ? 'Record a payment made by a student.' : 'Submit a payment for a student linked to your account.' }}
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Please correct the following errors:</strong>

                <ul style="margin: 10px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($students->isEmpty())
            <div class="alert alert-error" role="alert">
                No students are linked to your account yet, so you cannot make a payment.
                Please contact the school office.
            </div>
        @endif

        @if (!$storeRoute)
            <div class="alert alert-error" role="alert">
                The payment route for your account is not available. Please contact the administrator.
            </div>
        @endif

        <form id="paymentForm" action="{{ $storeRoute ? route($storeRoute) : '#' }}" method="POST">
            @csrf

            {{-- STUDENT INFORMATION --}}
            <section class="card">
                <div class="card-header">
                    <h3>Student Information</h3>
                </div>

                <div class="card-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="student_id">
                                Student <span class="required">*</span>
                            </label>

                            <select name="student_id" id="student_id" required>
                                <option value="">Select Student</option>

                                @foreach ($students as $student)
                                    @php $fullName = trim($student->first_name . ' ' . $student->last_name); @endphp

                                    <option value="{{ $student->id }}" data-name="{{ $fullName }}"
                                        data-admission="{{ $student->admission_no ?? 'N/A' }}" @selected((string) $selectedStudent === (string) $student->id)>
                                        {{ $fullName }} — {{ $student->admission_no ?? 'No admission number' }}
                                    </option>
                                @endforeach
                            </select>

                            @error('student_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror

                            <div class="student-preview" id="studentPreview">
                                <strong id="studentName"></strong>
                                <span id="studentDetails"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="invoice_id">Invoice</label>

                            <select name="invoice_id" id="invoice_id">
                                <option value="">No invoice selected</option>

                                @foreach ($invoices as $invoice)
                                    @php
                                        $invoiceStudent = $invoice->student
                                            ? trim($invoice->student->first_name . ' ' . $invoice->student->last_name)
                                            : 'Unknown student';

                                        $invoiceBalance = (float) ($balances[$invoice->id] ?? 0);
                                        $invoiceLabel = $invoice->invoice_number ?? '#' . $invoice->id;
                                    @endphp

                                    <option value="{{ $invoice->id }}" data-student-id="{{ $invoice->student_id }}"
                                        data-balance="{{ number_format($invoiceBalance, 2, '.', '') }}"
                                        @selected((string) old('invoice_id') === (string) $invoice->id)>
                                        Invoice {{ $invoiceLabel }} — {{ $invoiceStudent }}
                                        (Balance ₦{{ number_format($invoiceBalance, 2) }})
                                    </option>
                                @endforeach
                            </select>

                            @error('invoice_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror

                            <div class="balance-hint" id="balanceHint"></div>

                            <p class="help-text">Select an invoice belonging to the chosen student.</p>
                        </div>

                    </div>
                </div>
            </section>

            {{-- PAYMENT INFORMATION --}}
            <section class="card">
                <div class="card-header">
                    <h3>Payment Information</h3>
                </div>

                <div class="card-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="amount">
                                Amount (₦) <span class="required">*</span>
                            </label>

                            <input type="number" name="amount" id="amount" min="0.01" step="0.01"
                                value="{{ old('amount') }}" placeholder="Enter amount" required>

                            @error('amount')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="payment_date">
                                Payment Date <span class="required">*</span>
                            </label>

                            <input type="date" name="payment_date" id="payment_date"
                                value="{{ old('payment_date', now()->toDateString()) }}" required>

                            @error('payment_date')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="payment_method">
                                Payment Method <span class="required">*</span>
                            </label>

                            <select name="payment_method" id="payment_method" required>
                                <option value="">Select Method</option>

                                @foreach ($paymentMethods as $method)
                                    <option value="{{ $method->value }}" @selected(old('payment_method') === $method->value)>
                                        {{ $labelOf($method) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('payment_method')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="reference">
                                Transaction Reference <span class="required">*</span>
                            </label>

                            <input type="text" name="reference" id="reference" value="{{ old('reference') }}"
                                placeholder="Enter verified transaction reference" maxlength="255" required>

                            @error('reference')
                                <span class="field-error">{{ $message }}</span>
                            @enderror

                            <p class="help-text">
                                Use the actual transaction reference from your bank, payment provider or receipt.
                                Do not invent a reference.
                            </p>
                        </div>

                        {{-- Status: finance users choose it; everyone else submits as pending --}}
                        @if ($canRecord)
                            <div class="form-group">
                                <label for="status">
                                    Payment Status <span class="required">*</span>
                                </label>

                                <select name="status" id="status" required>
                                    <option value="">Select Status</option>

                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}" @selected(old('status') === $status->value)>
                                            {{ $labelOf($status) }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('status')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror

                                <p class="help-text">
                                    Only record a payment as completed after verifying that the funds were received.
                                </p>
                            </div>
                        @else
                            <div class="form-group">
                                <label>Payment Status</label>

                                <div class="notice">
                                    Your payment will be submitted as <strong>Pending</strong> and confirmed by the
                                    school's finance office once the funds are verified.
                                </div>

                                @error('status')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>
                        @endif

                        <div class="form-group full">
                            <label for="description">Description / Note</label>

                            <textarea name="description" id="description" maxlength="1000" placeholder="Enter payment description...">{{ old('description') }}</textarea>

                            @error('description')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </section>

            {{-- PAYMENT SUMMARY --}}
            <section class="card">
                <div class="card-header">
                    <h3>Payment Summary</h3>
                </div>

                <div class="card-body">
                    <div class="summary">

                        <div class="summary-row">
                            <span>Student</span>
                            <strong id="summaryStudent">—</strong>
                        </div>

                        <div class="summary-row">
                            <span>Invoice</span>
                            <strong id="summaryInvoice">No invoice selected</strong>
                        </div>

                        <div class="summary-row">
                            <span>Payment Method</span>
                            <strong id="summaryMethod">—</strong>
                        </div>

                        <div class="summary-row">
                            <span>Payment Status</span>
                            <strong id="summaryStatus">{{ $canRecord ? '—' : 'Pending' }}</strong>
                        </div>

                        <div class="summary-row total">
                            <span>Total Payment</span>
                            <strong id="summaryAmount">₦0.00</strong>
                        </div>

                    </div>
                </div>
            </section>

            {{-- FORM BUTTONS --}}
            <div class="form-footer">
                <a href="{{ $cancelUrl }}" class="btn btn-secondary">Cancel</a>

                <button type="submit" class="btn btn-primary" @disabled($students->isEmpty() || !$storeRoute)>
                    Save Payment
                </button>
            </div>

        </form>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canRecord = @json((bool) $canRecord);

            const studentSelect = document.getElementById('student_id');
            const invoiceSelect = document.getElementById('invoice_id');
            const amountInput = document.getElementById('amount');
            const methodSelect = document.getElementById('payment_method');
            const statusSelect = document.getElementById('status'); // null for non-finance users

            const studentPreview = document.getElementById('studentPreview');
            const studentName = document.getElementById('studentName');
            const studentDetails = document.getElementById('studentDetails');
            const balanceHint = document.getElementById('balanceHint');

            const summaryStudent = document.getElementById('summaryStudent');
            const summaryInvoice = document.getElementById('summaryInvoice');
            const summaryMethod = document.getElementById('summaryMethod');
            const summaryStatus = document.getElementById('summaryStatus');
            const summaryAmount = document.getElementById('summaryAmount');

            const money = new Intl.NumberFormat('en-NG', {
                style: 'currency',
                currency: 'NGN',
                minimumFractionDigits: 2
            });

            // Tracks whether the amount was filled by us, so we never overwrite a typed value
            let amountAutoFilled = false;

            function selectedText(select, empty) {
                const option = select.options[select.selectedIndex];

                return select.value && option ? option.textContent.trim().replace(/\s+/g, ' ') : empty;
            }

            function updateStudent() {
                const option = studentSelect.options[studentSelect.selectedIndex];

                if (!studentSelect.value || !option) {
                    studentPreview.style.display = 'none';
                    summaryStudent.textContent = '—';
                    return;
                }

                const name = option.dataset.name || option.textContent.trim();

                studentName.textContent = name;
                studentDetails.textContent = 'Admission No: ' + (option.dataset.admission || 'N/A');
                studentPreview.style.display = 'block';
                summaryStudent.textContent = name;
            }

            function updateInvoices() {
                const selectedStudentId = studentSelect.value;

                Array.from(invoiceSelect.options).forEach(function(option, index) {
                    if (index === 0) {
                        option.hidden = false;
                        option.disabled = false;
                        return;
                    }

                    const belongs = option.dataset.studentId === selectedStudentId;

                    option.hidden = !belongs;
                    option.disabled = !belongs;
                });

                const selectedInvoice = invoiceSelect.options[invoiceSelect.selectedIndex];

                if (selectedInvoice && selectedInvoice.value &&
                    selectedInvoice.dataset.studentId !== selectedStudentId) {
                    invoiceSelect.value = '';
                }

                updateInvoiceSummary();
            }

            function updateInvoiceSummary() {
                const option = invoiceSelect.options[invoiceSelect.selectedIndex];

                summaryInvoice.textContent = selectedText(invoiceSelect, 'No invoice selected');

                if (!invoiceSelect.value || !option) {
                    balanceHint.style.display = 'none';
                    return;
                }

                const balance = Number(option.dataset.balance) || 0;

                balanceHint.style.display = 'block';
                balanceHint.textContent = balance > 0 ?
                    'Outstanding balance on this invoice: ' + money.format(balance) :
                    'This invoice has no outstanding balance.';

                // Suggest the outstanding balance when the amount is empty or was auto-filled
                if (balance > 0 && (!amountInput.value || amountAutoFilled)) {
                    amountInput.value = balance.toFixed(2);
                    amountAutoFilled = true;
                    updateAmount();
                }
            }

            function updateMethod() {
                summaryMethod.textContent = selectedText(methodSelect, '—');
            }

            function updateStatus() {
                if (statusSelect) {
                    summaryStatus.textContent = selectedText(statusSelect, '—');
                }
            }

            function updateAmount() {
                summaryAmount.textContent = money.format(Number(amountInput.value) || 0);
            }

            studentSelect.addEventListener('change', function() {
                updateStudent();
                updateInvoices();
            });

            invoiceSelect.addEventListener('change', updateInvoiceSummary);
            methodSelect.addEventListener('change', updateMethod);

            if (statusSelect) {
                statusSelect.addEventListener('change', updateStatus);
            }

            amountInput.addEventListener('input', function() {
                amountAutoFilled = false;
                updateAmount();
            });

            // Initialise after Laravel restores old input
            updateStudent();
            updateInvoices();
            updateMethod();
            updateStatus();
            updateAmount();
        });
    </script>

@endsection
