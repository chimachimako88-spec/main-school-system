@extends($layout ?? 'layouts.admin')

@section('title', 'Payment Receipt')

@section('content')

    @php
        use Carbon\Carbon;
        use Illuminate\Support\Facades\Route;
        use Illuminate\Support\Str;

        // Role as a plain string (works whether `role` is an enum or a string)
        $roleValue = auth()->user()?->role;
        $role = $roleValue instanceof \BackedEnum ? (string) $roleValue->value : (string) $roleValue;

        $isFinance = in_array($role, ['admin', 'accountant'], true);

        // First named route that exists: the user's own area, then admin
$resolveRoute = function (string $action) use ($role) {
    foreach (["{$role}.payments.{$action}", "admin.payments.{$action}"] as $name) {
        if (Route::has($name)) {
            return $name;
        }
    }

    return null;
};

$plain = fn($value) => $value instanceof \BackedEnum ? (string) $value->value : (string) $value;

$labelOf = function ($value) use ($plain) {
    if ($value instanceof \BackedEnum && method_exists($value, 'label')) {
        return $value->label();
    }

    return Str::headline($plain($value));
};

$student = $payment->student;
$invoice = $payment->invoice;

$studentName = trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''));
$studentName = $studentName !== '' ? $studentName : 'Student not available';

$academicYear = $invoice?->academicYear;
$academicYearName = $academicYear?->name ?? ($academicYear?->year ?? ($academicYear?->academic_year ?? '—'));

$className = $student?->schoolClass?->name ?? ($student?->class?->name ?? '—');

$statusValue = strtolower($plain($payment->status));
$statusLabel = $labelOf($payment->status);

[$statusClass, $statusIcon, $statusHeading, $statusMessage] = match ($statusValue) {
    'completed', 'successful', 'paid' => [
        'is-success',
        '✓',
        'Payment Successful',
        'Payment was successfully recorded.',
    ],
    'pending', 'processing' => [
        'is-pending',
        '…',
        'Payment Pending',
        'This payment is awaiting confirmation by the finance office.',
    ],
    'failed', 'cancelled', 'rejected' => [
        'is-failed',
        '✕',
        'Payment ' . $statusLabel,
        'This payment was not completed.',
    ],
    default => ['is-pending', '•', 'Payment ' . $statusLabel, 'Current status: ' . $statusLabel . '.'],
};

$isCompleted = in_array($statusValue, ['completed', 'successful', 'paid'], true);

$receiptNo = $payment->reference ?: 'PAY-' . str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT);
$paymentDate = $payment->payment_date ? Carbon::parse($payment->payment_date)->format('d F Y') : '—';

$schoolName = config('school.name', config('app.name', 'School'));
$schoolAddress = config('school.address');

// Only finance users get the list and edit buttons
$indexRoute = $isFinance ? $resolveRoute('index') : null;
$editRoute = $isFinance && !$isCompleted ? $resolveRoute('edit') : null;

// Parents go to their own payment form when it exists, otherwise back
$parentHome =
    $role === 'parent' && Route::has('parent.payments.create') ? route('parent.payments.create') : null;

$backUrl = $indexRoute ? route($indexRoute) : $parentHome ?? url()->previous();
$backLabel = $isFinance ? 'Back to Payments' : 'Back';
    @endphp

    <style>
        .receipt-page {
            color: #1f2937;
            padding: 30px;
            max-width: 1000px;
            font-family: Arial, sans-serif;
        }

        .receipt-page * {
            box-sizing: border-box;
        }

        .receipt-page a {
            text-decoration: none;
            color: inherit;
        }

        .receipt-page .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .receipt-page .page-header h1 {
            font-size: 25px;
            margin: 0 0 5px;
        }

        .receipt-page .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .receipt-page .buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .receipt-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            padding: 11px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
        }

        .receipt-page .btn-primary {
            background: #4f46e5;
            color: #fff;
        }

        .receipt-page .btn-primary:hover {
            background: #4338ca;
        }

        .receipt-page .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .receipt-page .btn-secondary:hover {
            background: #d1d5db;
        }

        .receipt-page .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .receipt-page .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .receipt-page .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .receipt-page .receipt {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .receipt-page .receipt-header {
            padding: 30px;
            text-align: center;
            border-bottom: 1px solid #e5e7eb;
        }

        .receipt-page .school-name {
            font-size: 25px;
            font-weight: bold;
            color: #111827;
            text-transform: uppercase;
        }

        .receipt-page .school-address {
            color: #6b7280;
            margin-top: 5px;
            font-size: 13px;
        }

        .receipt-page .receipt-title {
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
        }

        .receipt-page .receipt-reference {
            color: #6b7280;
            margin-top: 5px;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .receipt-page .status-section {
            text-align: center;
            padding: 25px;
        }

        .receipt-page .status-icon {
            width: 55px;
            height: 55px;
            margin: auto;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        .receipt-page .status-section h2 {
            margin: 10px 0 0;
        }

        .receipt-page .status-section p {
            color: #6b7280;
            font-size: 13px;
            margin: 5px 0 0;
        }

        .receipt-page .is-success .status-icon {
            background: #dcfce7;
            color: #166534;
        }

        .receipt-page .is-success h2 {
            color: #166534;
        }

        .receipt-page .is-pending .status-icon {
            background: #fef3c7;
            color: #92400e;
        }

        .receipt-page .is-pending h2 {
            color: #92400e;
        }

        .receipt-page .is-failed .status-icon {
            background: #fee2e2;
            color: #991b1b;
        }

        .receipt-page .is-failed h2 {
            color: #991b1b;
        }

        .receipt-page .details {
            padding: 25px;
            border-top: 1px solid #e5e7eb;
        }

        .receipt-page .details h3 {
            font-size: 17px;
            margin: 0 0 18px;
        }

        .receipt-page .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .receipt-page .detail {
            padding-bottom: 12px;
            min-width: 0;
        }

        .receipt-page .detail-label {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .receipt-page .detail-value {
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .receipt-page .amount-section {
            margin: 10px 25px 25px;
            padding: 20px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .receipt-page .amount-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .receipt-page .amount-row span {
            color: #6b7280;
        }

        .receipt-page .amount-row strong {
            font-size: 26px;
        }

        .receipt-page .receipt-footer {
            padding: 20px 25px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 12px;
            line-height: 1.6;
        }

        @media (max-width: 750px) {
            .receipt-page {
                padding: 15px;
            }

            .receipt-page .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .receipt-page .detail-grid {
                grid-template-columns: 1fr;
            }

            .receipt-page .amount-row strong {
                font-size: 22px;
            }
        }

        @media print {
            body {
                background: #fff !important;
            }

            aside,
            nav,
            header,
            footer,
            .sidebar,
            .topbar,
            .receipt-page .page-header,
            .receipt-page .alert {
                display: none !important;
            }

            .receipt-page {
                padding: 0;
                max-width: 100%;
                margin: 0;
            }

            .receipt-page .receipt {
                border: none;
            }
        }
    </style>

    <main class="receipt-page">

        <div class="page-header">
            <div>
                <h1>Payment Details</h1>
                <p>View payment information and print receipt.</p>
            </div>

            <div class="buttons">
                <button type="button" class="btn btn-primary" onclick="window.print()">🖨 Print Receipt</button>

                @if ($editRoute)
                    <a href="{{ route($editRoute, $payment) }}" class="btn btn-secondary">✏ Edit</a>
                @endif

                <a href="{{ $backUrl }}" class="btn btn-secondary">{{ $backLabel }}</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        <div class="receipt">

            <div class="receipt-header">
                <div class="school-name">{{ $schoolName }}</div>

                @if ($schoolAddress)
                    <div class="school-address">{{ $schoolAddress }}</div>
                @endif

                <div class="receipt-title">PAYMENT RECEIPT</div>
                <div class="receipt-reference">Receipt No: {{ $receiptNo }}</div>
            </div>

            <div class="status-section {{ $statusClass }}">
                <div class="status-icon">{{ $statusIcon }}</div>
                <h2>{{ $statusHeading }}</h2>
                <p>{{ $statusMessage }}</p>
            </div>

            <div class="details">
                <h3>Student Information</h3>

                <div class="detail-grid">
                    <div class="detail">
                        <div class="detail-label">Student Name</div>
                        <div class="detail-value">{{ $studentName }}</div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Admission No.</div>
                        <div class="detail-value">{{ $student?->admission_no ?? '—' }}</div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Class</div>
                        <div class="detail-value">{{ $className }}</div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Academic Year</div>
                        <div class="detail-value">{{ $academicYearName }}</div>
                    </div>
                </div>
            </div>

            <div class="details">
                <h3>Payment Information</h3>

                <div class="detail-grid">
                    <div class="detail">
                        <div class="detail-label">Invoice Number</div>
                        <div class="detail-value">
                            {{ $invoice ? $invoice->invoice_number ?? 'INV-' . $invoice->id : 'No invoice' }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Payment Reference</div>
                        <div class="detail-value">{{ $payment->reference ?: '—' }}</div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Payment Method</div>
                        <div class="detail-value">
                            {{ $payment->payment_method ? $labelOf($payment->payment_method) : '—' }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Payment Date</div>
                        <div class="detail-value">{{ $paymentDate }}</div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Status</div>
                        <div class="detail-value">{{ $statusLabel }}</div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Description</div>
                        <div class="detail-value">{{ filled($payment->description) ? $payment->description : '—' }}</div>
                    </div>
                </div>
            </div>

            <div class="amount-section">
                <div class="amount-row">
                    <span>{{ $isCompleted ? 'Amount Paid' : 'Amount Submitted' }}</span>
                    <strong>₦{{ number_format((float) $payment->amount, 2) }}</strong>
                </div>
            </div>

            <div class="receipt-footer">
                @if ($isCompleted)
                    Thank you for your payment.
                @else
                    This is not a confirmed receipt until the payment status is Completed.
                @endif

                <br><br>

                This receipt was generated by the School Management System on
                {{ now()->format('d F Y, h:i A') }}.
            </div>

        </div>

    </main>

@endsection
