@extends($layout ?? 'layouts.admin')

@section('title', 'Make a Payment')

@section('content')

    <style>
        /* Everything is scoped to .pay-page so the admin layout is untouched */
        .pay-page {
            --p-bg: #f5f7fb;
            --p-card: #ffffff;
            --p-soft: #f9fafb;
            --p-text: #111827;
            --p-muted: #6b7280;
            --p-border: #e5e7eb;
            --p-input: #ffffff;
            --p-primary: #4f46e5;
            --p-primary-hover: #4338ca;
            --p-paystack: #0ba4db;
            --p-paystack-hover: #0891c2;
            --p-danger: #dc2626;
            --p-ok: #16a34a;

            max-width: 1180px;
            margin: 0 auto;
            padding: 30px 20px;
            color: var(--p-text);
        }

        body.dark .pay-page {
            --p-card: #1b1f24;
            --p-soft: #12151a;
            --p-text: #e8eaed;
            --p-muted: #9aa1ac;
            --p-border: #2c323b;
            --p-input: #12151a;
        }

        .pay-page *,
        .pay-page *::before,
        .pay-page *::after {
            box-sizing: border-box;
        }

        .pay-page a {
            text-decoration: none;
            color: inherit;
        }

        /* Header */
        .pay-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .pay-head h1 {
            font-size: 26px;
            margin: 0 0 6px;
        }

        .pay-head p {
            margin: 0;
            color: var(--p-muted);
            font-size: 14px;
        }

        /* Mode switch */
        .mode-switch {
            display: inline-flex;
            padding: 4px;
            gap: 4px;
            background: var(--p-card);
            border: 1px solid var(--p-border);
            border-radius: 10px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .mode-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border: none;
            border-radius: 7px;
            background: transparent;
            color: var(--p-muted);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .mode-btn:hover {
            color: var(--p-text);
        }

        .mode-btn[aria-selected="true"] {
            background: var(--p-primary);
            color: #fff;
        }

        .mode-btn[aria-selected="true"].is-online {
            background: var(--p-paystack);
        }

        .mode-btn:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        /* Layout */
        .pay-panel {
            display: none;
        }

        .pay-panel.active {
            display: block;
        }

        .pay-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 360px;
            gap: 22px;
            align-items: start;
        }

        .pay-aside {
            position: sticky;
            top: 20px;
        }

        .pay-card {
            background: var(--p-card);
            border: 1px solid var(--p-border);
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .pay-card-head {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 20px;
            border-bottom: 1px solid var(--p-border);
        }

        .pay-card-head i {
            color: var(--p-primary);
        }

        .pay-card-head h3 {
            margin: 0;
            font-size: 16px;
        }

        .pay-card-body {
            padding: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .pay-page label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .required {
            color: var(--p-danger);
        }

        .pay-page input,
        .pay-page select,
        .pay-page textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid var(--p-border);
            border-radius: 8px;
            outline: none;
            background: var(--p-input);
            color: var(--p-text);
            font-size: 14px;
            font-family: inherit;
        }

        .pay-page input:focus,
        .pay-page select:focus,
        .pay-page textarea:focus {
            border-color: var(--p-primary);
            box-shadow: 0 0 0 3px rgb(79 70 229 / 12%);
        }

        .pay-page select:disabled {
            opacity: .65;
            cursor: not-allowed;
        }

        .pay-page textarea {
            resize: vertical;
            min-height: 90px;
        }

        .field-error {
            color: var(--p-danger);
            font-size: 12px;
            margin-top: 6px;
        }

        .help-text {
            color: var(--p-muted);
            font-size: 12px;
            margin: 6px 0 0;
            line-height: 1.5;
        }

        /* Amount input with currency prefix */
        .money {
            position: relative;
        }

        .money span {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--p-muted);
            font-weight: 600;
        }

        .money input {
            padding-left: 32px;
            font-size: 18px;
            font-weight: 700;
        }

        .link-btn {
            align-self: flex-start;
            margin-top: 8px;
            padding: 0;
            border: none;
            background: none;
            color: var(--p-paystack);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .link-btn:hover {
            text-decoration: underline;
        }

        /* Balance box */
        .balance-box {
            display: none;
            margin-top: 14px;
            padding: 14px 16px;
            border: 1px dashed var(--p-border);
            border-radius: 10px;
            background: var(--p-soft);
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .balance-box.show {
            display: flex;
        }

        .balance-box small {
            display: block;
            color: var(--p-muted);
            font-size: 12px;
        }

        .balance-box strong {
            font-size: 20px;
        }

        /* Summary */
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            padding: 10px 0;
            font-size: 14px;
            border-bottom: 1px solid var(--p-border);
        }

        .summary-row span {
            color: var(--p-muted);
        }

        .summary-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            padding: 16px 0 6px;
        }

        .summary-total span {
            color: var(--p-muted);
            font-size: 14px;
        }

        .summary-total strong {
            font-size: 26px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            border: none;
            border-radius: 9px;
            padding: 13px 18px;
            cursor: pointer;
            font-weight: 700;
            font-size: 15px;
            font-family: inherit;
            width: 100%;
            margin-top: 14px;
        }

        .btn-paystack {
            background: var(--p-paystack);
            color: #fff;
        }

        .btn-paystack:hover {
            background: var(--p-paystack-hover);
        }

        .btn-primary {
            background: var(--p-primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--p-primary-hover);
        }

        .btn-secondary {
            background: var(--p-soft);
            color: var(--p-text);
            border: 1px solid var(--p-border);
            font-size: 14px;
        }

        .btn:disabled {
            opacity: .65;
            cursor: not-allowed;
        }

        /* Trust strip */
        .secure-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 14px;
            color: var(--p-muted);
            font-size: 12px;
        }

        .secure-note i {
            color: var(--p-ok);
        }

        .channels {
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        .channels span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border: 1px solid var(--p-border);
            border-radius: 999px;
            font-size: 11px;
            color: var(--p-muted);
            background: var(--p-soft);
        }

        .notice {
            display: flex;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 9px;
            background: rgb(11 164 219 / 10%);
            color: var(--p-text);
            font-size: 13px;
            line-height: 1.55;
            margin-bottom: 20px;
        }

        .notice i {
            color: var(--p-paystack);
            margin-top: 2px;
        }

        /* Alerts */
        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .alert-warning {
            background: #fef3c7;
            border: 1px solid #fde68a;
            color: #92400e;
        }

        .alert ul {
            margin: 8px 0 0 20px;
            padding: 0;
        }

        @media (max-width: 960px) {
            .pay-layout {
                grid-template-columns: 1fr;
            }

            .pay-aside {
                position: static;
            }
        }

        @media (max-width: 640px) {
            .pay-page {
                padding: 16px 12px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .mode-switch,
            .mode-btn {
                width: 100%;
            }

            .mode-btn {
                justify-content: center;
            }
        }
    </style>

    @php
        $paystackEnabled = filled(config('services.paystack.secret_key'));
        $balances = $balances ?? [];
        // Only admin and accountant can record manual payments; parents pay online only.
        $canRecord = $canRecord ?? true;
        $mode = $canRecord ? old('_mode', $paystackEnabled ? 'online' : 'manual') : 'online';
        $fullName = fn($student) => $student
            ? trim($student->first_name . ' ' . $student->last_name)
            : 'Unknown student';

        /*
        |--------------------------------------------------------------------------
        | Students that can be selected
        |--------------------------------------------------------------------------
        | Manual tab : students who have at least one invoice.
        | Online tab : students who have at least one invoice that still has an
        |              outstanding balance (a fully paid invoice cannot be paid again).
        */

        $isPayable = function ($invoice) use ($balances) {
            $balance = $balances[$invoice->id] ?? null;

            return $balance === null || $balance > 0;
        };

        $invoiceStudentIds = collect($invoices)->pluck('student_id')->filter()->unique()->values()->all();

        $payableStudentIds = collect($invoices)
            ->filter($isPayable)
            ->pluck('student_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $manualStudents = collect($students)
            ->filter(fn($student) => in_array($student->id, $invoiceStudentIds))
            ->values();

        $onlineStudents = collect($students)
            ->filter(fn($student) => in_array($student->id, $payableStudentIds))
            ->values();
    @endphp

    <main class="pay-page">

        <div class="pay-head">
            <div>
                <h1>Make a Payment</h1>
                <p>Collect school fees online with Paystack, or record a payment received another way.</p>
            </div>

            @if ($canRecord)
                <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary" style="width:auto;margin:0">
                    <i class="fa-solid fa-arrow-left"></i> All payments
                </a>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Please correct the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- MODE SWITCH (finance users only; parents just pay online) --}}
        @if ($canRecord)
            <div class="mode-switch" role="tablist" aria-label="Payment type">
                <button type="button" class="mode-btn is-online" role="tab" data-mode="online"
                    aria-selected="{{ $mode === 'online' ? 'true' : 'false' }}" @disabled(!$paystackEnabled)>
                    <i class="fa-solid fa-credit-card"></i> Pay online (Paystack)
                </button>

                <button type="button" class="mode-btn" role="tab" data-mode="manual"
                    aria-selected="{{ $mode === 'manual' ? 'true' : 'false' }}">
                    <i class="fa-solid fa-pen-to-square"></i> Record manual payment
                </button>
            </div>
        @endif

        @unless ($paystackEnabled)
            <div class="alert alert-error" role="alert">
                Online payment is not set up yet. Add <code>PAYSTACK_SECRET_KEY</code> to your <code>.env</code> file,
                then run <code>php artisan config:clear</code>.
            </div>
        @endunless

        {{-- ====================== ONLINE (PAYSTACK) ====================== --}}
        @if ($paystackEnabled)
            <section class="pay-panel {{ $mode === 'online' ? 'active' : '' }}" id="panel-online" role="tabpanel">

                <form id="onlineForm" action="{{ route('payments.paystack.initialize') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_mode" value="online">

                    <div class="pay-layout">

                        <div>
                            <div class="notice">
                                <i class="fa-solid fa-circle-info"></i>
                                <span>You will be taken to Paystack's secure page to pay by card, bank transfer or USSD.
                                    The payment is confirmed automatically, so there is nothing to record by hand.</span>
                            </div>

                            @if ($onlineStudents->isEmpty())
                                <div class="alert alert-warning" role="status">
                                    There are no students with an unpaid invoice at the moment.
                                </div>
                            @endif

                            <section class="pay-card">
                                <div class="pay-card-head">
                                    <i class="fa-solid fa-user-graduate"></i>
                                    <h3>Student &amp; invoice</h3>
                                </div>

                                <div class="pay-card-body">
                                    <div class="form-grid">

                                        <div class="form-group">
                                            <label for="on_student">Student <span class="required">*</span></label>
                                            <select id="on_student" required @disabled($onlineStudents->isEmpty())>
                                                <option value="">
                                                    {{ $onlineStudents->isEmpty() ? 'No students with invoices' : 'Select student' }}
                                                </option>
                                                @foreach ($onlineStudents as $student)
                                                    <option value="{{ $student->id }}"
                                                        data-name="{{ $fullName($student) }}" @selected((string) old('student_id') === (string) $student->id)>
                                                        {{ $fullName($student) }} —
                                                        {{ $student->admission_no ?? 'No admission no.' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <p class="help-text">Only students with an unpaid invoice are listed.</p>
                                        </div>

                                        <div class="form-group">
                                            <label for="on_invoice">Invoice <span class="required">*</span></label>
                                            <select name="invoice_id" id="on_invoice" required>
                                                <option value="">Select invoice</option>
                                                @foreach ($invoices as $invoice)
                                                    @php($balance = $balances[$invoice->id] ?? null)
                                                    @continue($balance !== null && $balance <= 0)
                                                    <option value="{{ $invoice->id }}"
                                                        data-student-id="{{ $invoice->student_id }}"
                                                        data-balance="{{ $balance }}" @selected((string) old('invoice_id') === (string) $invoice->id)>
                                                        Invoice #{{ $invoice->invoice_number ?? $invoice->id }}
                                                        @if ($balance !== null)
                                                            — ₦{{ number_format($balance, 2) }} due
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('invoice_id')
                                                <span class="field-error">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>

                                    <div class="balance-box" id="on_balanceBox">
                                        <div>
                                            <small>Outstanding balance</small>
                                            <strong id="on_balance">₦0.00</strong>
                                        </div>
                                        <i class="fa-solid fa-file-invoice-dollar"
                                            style="font-size:24px;color:var(--p-muted)"></i>
                                    </div>
                                </div>
                            </section>

                            <section class="pay-card">
                                <div class="pay-card-head">
                                    <i class="fa-solid fa-naira-sign"></i>
                                    <h3>Amount to pay</h3>
                                </div>

                                <div class="pay-card-body">
                                    <div class="form-group">
                                        <label for="on_amount">Amount</label>
                                        <div class="money">
                                            <span>₦</span>
                                            <input type="number" name="amount" id="on_amount" min="1"
                                                step="0.01" value="{{ old('amount') }}" placeholder="Full balance">
                                        </div>

                                        <button type="button" class="link-btn" id="on_full">Pay full balance</button>

                                        @error('amount')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror

                                        <p class="help-text">Leave empty to pay the whole balance, or enter a smaller amount
                                            to pay in part.</p>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <aside class="pay-aside">
                            <section class="pay-card">
                                <div class="pay-card-head">
                                    <i class="fa-solid fa-receipt"></i>
                                    <h3>Payment summary</h3>
                                </div>

                                <div class="pay-card-body">
                                    <div class="summary-row"><span>Student</span><strong id="on_sStudent">—</strong></div>
                                    <div class="summary-row"><span>Invoice</span><strong id="on_sInvoice">—</strong></div>
                                    <div class="summary-row"><span>Balance</span><strong id="on_sBalance">—</strong></div>

                                    <div class="summary-total">
                                        <span>You pay</span>
                                        <strong id="on_sTotal">₦0.00</strong>
                                    </div>

                                    <button type="submit" class="btn btn-paystack" id="on_submit"
                                        @disabled($onlineStudents->isEmpty())>
                                        <i class="fa-solid fa-lock"></i>
                                        <span id="on_submitText">Pay with Paystack</span>
                                    </button>

                                    <div class="secure-note">
                                        <i class="fa-solid fa-shield-halved"></i>
                                        Secured by Paystack. Card details never touch this site.
                                    </div>

                                    <div class="channels">
                                        <span><i class="fa-regular fa-credit-card"></i> Card</span>
                                        <span><i class="fa-solid fa-building-columns"></i> Bank transfer</span>
                                        <span><i class="fa-solid fa-mobile-screen"></i> USSD</span>
                                    </div>
                                </div>
                            </section>
                        </aside>

                    </div>
                </form>
            </section>
        @endif

        {{-- ====================== MANUAL RECORD (finance users only) ====================== --}}
        @if ($canRecord)
            <section class="pay-panel {{ $mode === 'manual' ? 'active' : '' }}" id="panel-manual" role="tabpanel">

                <form id="manualForm" action="{{ route('admin.payments.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_mode" value="manual">

                    <div class="pay-layout">

                        <div>
                            @if ($manualStudents->isEmpty())
                                <div class="alert alert-warning" role="status">
                                    There are no students with an invoice yet. Create an invoice first, then record the
                                    payment.
                                </div>
                            @endif

                            <section class="pay-card">
                                <div class="pay-card-head">
                                    <i class="fa-solid fa-user-graduate"></i>
                                    <h3>Student information</h3>
                                </div>

                                <div class="pay-card-body">
                                    <div class="form-grid">

                                        <div class="form-group">
                                            <label for="man_student">Student <span class="required">*</span></label>
                                            <select name="student_id" id="man_student" required
                                                @disabled($manualStudents->isEmpty())>
                                                <option value="">
                                                    {{ $manualStudents->isEmpty() ? 'No students with invoices' : 'Select student' }}
                                                </option>
                                                @foreach ($manualStudents as $student)
                                                    <option value="{{ $student->id }}"
                                                        data-name="{{ $fullName($student) }}"
                                                        @selected((string) old('student_id') === (string) $student->id)>
                                                        {{ $fullName($student) }} —
                                                        {{ $student->admission_no ?? 'No admission no.' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('student_id')
                                                <span class="field-error">{{ $message }}</span>
                                            @enderror
                                            <p class="help-text">Only students who have an invoice are listed.</p>
                                        </div>

                                        <div class="form-group">
                                            <label for="man_invoice">Invoice</label>
                                            <select name="invoice_id" id="man_invoice">
                                                <option value="">No invoice selected</option>
                                                @foreach ($invoices as $invoice)
                                                    <option value="{{ $invoice->id }}"
                                                        data-student-id="{{ $invoice->student_id }}"
                                                        @selected((string) old('invoice_id') === (string) $invoice->id)>
                                                        Invoice #{{ $invoice->invoice_number ?? $invoice->id }} —
                                                        {{ $fullName($invoice->student) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('invoice_id')
                                                <span class="field-error">{{ $message }}</span>
                                            @enderror
                                            <p class="help-text">Only invoices of the chosen student are shown.</p>
                                        </div>

                                    </div>
                                </div>
                            </section>

                            <section class="pay-card">
                                <div class="pay-card-head">
                                    <i class="fa-solid fa-money-check-dollar"></i>
                                    <h3>Payment information</h3>
                                </div>

                                <div class="pay-card-body">
                                    <div class="form-grid">

                                        <div class="form-group">
                                            <label for="man_amount">Amount (₦) <span class="required">*</span></label>
                                            <input type="number" name="amount" id="man_amount" min="0.01"
                                                step="0.01" value="{{ old('amount') }}" placeholder="Enter amount"
                                                required>
                                            @error('amount')
                                                <span class="field-error">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="payment_date">Payment date <span class="required">*</span></label>
                                            <input type="date" name="payment_date" id="payment_date"
                                                value="{{ old('payment_date', now()->toDateString()) }}" required>
                                            @error('payment_date')
                                                <span class="field-error">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="man_method">Payment method <span class="required">*</span></label>
                                            <select name="payment_method" id="man_method" required>
                                                <option value="">Select method</option>
                                                @foreach ($paymentMethods as $method)
                                                    {{-- Online payments are made on the Paystack tab, not recorded by hand --}}
                                                    @continue($method->value === 'paystack')
                                                    <option value="{{ $method->value }}" @selected(old('payment_method') === $method->value)>
                                                        {{ ucfirst(str_replace('_', ' ', $method->value)) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('payment_method')
                                                <span class="field-error">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="reference">Transaction reference <span
                                                    class="required">*</span></label>
                                            <input type="text" name="reference" id="reference"
                                                value="{{ old('reference') }}" placeholder="Receipt or bank reference"
                                                maxlength="255" required>
                                            @error('reference')
                                                <span class="field-error">{{ $message }}</span>
                                            @enderror
                                            <p class="help-text">Use the real reference from the receipt or bank. Do not
                                                invent one.</p>
                                        </div>

                                        <div class="form-group">
                                            <label for="man_status">Payment status <span class="required">*</span></label>
                                            <select name="status" id="man_status" required>
                                                <option value="">Select status</option>
                                                @foreach ($statuses as $status)
                                                    <option value="{{ $status->value }}" @selected(old('status') === $status->value)>
                                                        {{ ucfirst(str_replace('_', ' ', $status->value)) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('status')
                                                <span class="field-error">{{ $message }}</span>
                                            @enderror
                                            <p class="help-text">Mark as completed only after the money has been received.
                                            </p>
                                        </div>

                                        <div class="form-group full">
                                            <label for="description">Description / note</label>
                                            <textarea name="description" id="description" maxlength="1000" placeholder="Optional note about this payment...">{{ old('description') }}</textarea>
                                            @error('description')
                                                <span class="field-error">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>
                                </div>
                            </section>
                        </div>

                        <aside class="pay-aside">
                            <section class="pay-card">
                                <div class="pay-card-head">
                                    <i class="fa-solid fa-receipt"></i>
                                    <h3>Payment summary</h3>
                                </div>

                                <div class="pay-card-body">
                                    <div class="summary-row"><span>Student</span><strong id="man_sStudent">—</strong>
                                    </div>
                                    <div class="summary-row"><span>Invoice</span><strong id="man_sInvoice">No
                                            invoice</strong>
                                    </div>
                                    <div class="summary-row"><span>Method</span><strong id="man_sMethod">—</strong></div>
                                    <div class="summary-row"><span>Status</span><strong id="man_sStatus">—</strong></div>

                                    <div class="summary-total">
                                        <span>Total</span>
                                        <strong id="man_sTotal">₦0.00</strong>
                                    </div>

                                    <button type="submit" class="btn btn-primary" @disabled($manualStudents->isEmpty())>
                                        <i class="fa-solid fa-floppy-disk"></i> Save payment
                                    </button>

                                    <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </section>
                        </aside>

                    </div>
                </form>
            </section>
        @endif

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var root = document.querySelector('.pay-page');
            if (!root) return;

            var $ = function(id) {
                return document.getElementById(id);
            };

            var money = new Intl.NumberFormat('en-NG', {
                style: 'currency',
                currency: 'NGN',
                minimumFractionDigits: 2
            });

            var label = function(select) {
                var option = select.options[select.selectedIndex];
                return select.value && option ? option.textContent.trim().replace(/\s+/g, ' ') : '';
            };

            // Show only the invoices of the chosen student
            function filterInvoices(studentSelect, invoiceSelect) {
                Array.prototype.forEach.call(invoiceSelect.options, function(option, index) {
                    if (index === 0) return;
                    var match = !!studentSelect.value && option.dataset.studentId === studentSelect.value;
                    option.hidden = !match;
                    option.disabled = !match;
                });

                var chosen = invoiceSelect.options[invoiceSelect.selectedIndex];
                if (chosen && chosen.value && chosen.disabled) invoiceSelect.value = '';
            }

            // ---------- Mode tabs ----------
            var tabs = root.querySelectorAll('.mode-btn');
            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    if (tab.disabled) return;
                    tabs.forEach(function(t) {
                        t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
                    });
                    root.querySelectorAll('.pay-panel').forEach(function(panel) {
                        panel.classList.toggle('active', panel.id === 'panel-' + tab.dataset
                            .mode);
                    });
                });
            });

            // ---------- Online (Paystack) ----------
            var onForm = $('onlineForm');
            if (onForm) {
                var onStudent = $('on_student'),
                    onInvoice = $('on_invoice'),
                    onAmount = $('on_amount');
                var onBox = $('on_balanceBox'),
                    onBalance = $('on_balance');

                function currentBalance() {
                    var option = onInvoice.options[onInvoice.selectedIndex];
                    if (!onInvoice.value || !option || option.dataset.balance === '') return null;
                    return Number(option.dataset.balance);
                }

                function onRefresh() {
                    var balance = currentBalance();

                    if (balance !== null) {
                        onBalance.textContent = money.format(balance);
                        onBox.classList.add('show');
                        onAmount.max = balance;
                    } else {
                        onBox.classList.remove('show');
                        onAmount.removeAttribute('max');
                    }

                    var entered = Number(onAmount.value) || 0;
                    var pay = entered > 0 ? entered : (balance || 0);

                    $('on_sStudent').textContent = label(onStudent) ? onStudent.options[onStudent.selectedIndex]
                        .dataset.name : '—';
                    $('on_sInvoice').textContent = label(onInvoice) ? label(onInvoice).split(' — ')[0] : '—';
                    $('on_sBalance').textContent = balance !== null ? money.format(balance) : '—';
                    $('on_sTotal').textContent = money.format(pay);
                    $('on_submitText').textContent = pay > 0 ? 'Pay ' + money.format(pay) + ' with Paystack' :
                        'Pay with Paystack';
                }

                onStudent.addEventListener('change', function() {
                    filterInvoices(onStudent, onInvoice);
                    onAmount.value = '';
                    onRefresh();
                });
                onInvoice.addEventListener('change', function() {
                    onAmount.value = '';
                    onRefresh();
                });
                onAmount.addEventListener('input', onRefresh);

                $('on_full').addEventListener('click', function() {
                    var balance = currentBalance();
                    if (balance !== null) {
                        onAmount.value = balance.toFixed(2);
                        onRefresh();
                    }
                });

                // Block double clicks while redirecting to Paystack
                onForm.addEventListener('submit', function() {
                    var button = $('on_submit');
                    button.disabled = true;
                    $('on_submitText').textContent = 'Redirecting to Paystack…';
                });

                filterInvoices(onStudent, onInvoice);
                onRefresh();
            }

            // ---------- Manual ----------
            var manStudent = $('man_student'),
                manInvoice = $('man_invoice');
            var manAmount = $('man_amount'),
                manMethod = $('man_method'),
                manStatus = $('man_status');

            // The manual form is not rendered for parents
            if (manStudent) {
                function manRefresh() {
                    var option = manStudent.options[manStudent.selectedIndex];
                    $('man_sStudent').textContent = manStudent.value && option ? option.dataset.name : '—';
                    $('man_sInvoice').textContent = label(manInvoice) || 'No invoice';
                    $('man_sMethod').textContent = label(manMethod) || '—';
                    $('man_sStatus').textContent = label(manStatus) || '—';
                    $('man_sTotal').textContent = money.format(Number(manAmount.value) || 0);
                }

                manStudent.addEventListener('change', function() {
                    filterInvoices(manStudent, manInvoice);
                    manRefresh();
                });
                [manInvoice, manMethod, manStatus].forEach(function(el) {
                    el.addEventListener('change', manRefresh);
                });
                manAmount.addEventListener('input', manRefresh);

                filterInvoices(manStudent, manInvoice);
                manRefresh();
            }
        });
    </script>

@endsection
