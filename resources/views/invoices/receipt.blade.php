@extends($isPdf ? 'layouts.pdf' : $layout)

@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
    <style>
        .invoice-content {
            color: #172033;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.5;
        }

        .invoice-content .header {
            border-bottom: 2px solid #1d4ed8;
            padding-bottom: 16px;
            text-align: center;
        }

        .invoice-content .school-name {
            color: #1e3a8a;
            font-size: 20px;
            font-weight: bold;
        }

        .invoice-content .school-meta {
            color: #475569;
            margin-top: 3px;
        }

        .invoice-content .title {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-top: 14px;
        }

        .invoice-content .section {
            margin-top: 16px;
        }

        .invoice-content .section-title {
            background: #f1f5f9;
            border-bottom: 1px solid #cbd5e1;
            color: #1e3a8a;
            font-size: 11px;
            font-weight: bold;
            padding: 7px 9px;
        }

        .invoice-content table {
            border-collapse: collapse;
            width: 100%;
        }

        .invoice-content td,
        .invoice-content th {
            border-bottom: 1px solid #e2e8f0;
            padding: 7px 9px;
            text-align: left;
        }

        .invoice-content th {
            background: #f8fafc;
        }

        .invoice-content .label {
            color: #64748b;
            display: block;
            font-size: 8px;
            text-transform: uppercase;
        }

        .invoice-content .value {
            display: block;
            font-weight: bold;
        }

        .invoice-content .right {
            text-align: right;
        }

        .invoice-content .total {
            background: #eff6ff;
            font-weight: bold;
        }

        .invoice-content .footer {
            border-top: 1px solid #cbd5e1;
            color: #64748b;
            margin-top: 24px;
            padding-top: 10px;
            text-align: center;
        }

        .invoice-content .screen-actions {
            margin: 0 auto 18px;
            max-width: 900px;
            text-align: right;
        }

        .invoice-content .screen-actions a {
            background: #1d4ed8;
            border-radius: 6px;
            color: #fff;
            display: inline-block;
            font: 600 14px Arial, sans-serif;
            padding: 10px 16px;
            text-decoration: none;
        }

        @media screen {
            .invoice-content {
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 4px 16px rgba(15, 23, 42, .08);
                margin: 0 auto;
                max-width: 900px;
                padding: 28px;
            }

            .invoice-content .school-name {
                font-size: 24px;
            }

            .invoice-content .title {
                font-size: 20px;
            }

            .invoice-content .section-title {
                font-size: 14px;
            }

            .invoice-content .label {
                font-size: 10px;
            }
        }

        @media print {
            .invoice-content .screen-actions {
                display: none;
            }
        }
    </style>
    <section class="invoice-content">
        @unless ($isPdf)
            <div class="screen-actions">
                <a href="{{ route('invoices.receipt.download', $invoice) }}">Download PDF</a>
            </div>
        @endunless
        <header class="headr">
            <div class="school-name">{{ $settings->school_name }}</div>
            @if ($settings->school_code)
                <div class="school-meta">School code: {{ $settings->school_code }}</div>
            @endif
            @if ($settings->school_address)
                <div class="school-meta">{{ $settings->school_address }}</div>
            @endif
            <div class="school-meta">
                @if ($settings->school_phone)
                    {{ $settings->school_phone }}
                @endif
                @if ($settings->school_phone && $settings->school_email)
                    ·
                @endif
                @if ($settings->school_email)
                    {{ $settings->school_email }}
                @endif
            </div>
            <div class="title">INVOICE</div>
            <div>{{ $invoice->invoice_number }}</div>
        </header>

        <section class="section">
            <div class="section-title">Invoice details</div>
            <table>
                <tr>
                    <td><span class="label">Student</span><span
                            class="value">{{ $student?->full_name ?? 'Unavailable' }}</span></td>
                    <td><span class="label">Student number</span><span
                            class="value">{{ $student?->student_no ?? '—' }}</span></td>
                </tr>
                <tr>
                    <td><span class="label">Academic year</span><span
                            class="value">{{ $invoice->academicYear?->name ?? ($student?->academicYear?->name ?? '—') }}</span>
                    </td>
                    <td><span class="label">Term</span><span class="value">{{ $invoice->term?->label() ?? '—' }}</span>
                    </td>
                </tr>
                <tr>
                    <td><span class="label">Invoice date</span><span
                            class="value">{{ $invoice->invoice_date?->format('d M Y') ?? '—' }}</span></td>
                    <td><span class="label">Due date</span><span
                            class="value">{{ $invoice->due_date?->format('d M Y') ?? '—' }}</span></td>
                </tr>
                <tr>
                    <td><span class="label">Status</span><span
                            class="value">{{ $invoice->status?->label() ?? '—' }}</span></td>
                    <td><span class="label">Generated</span><span
                            class="value">{{ now()->format('d M Y, h:i A') }}</span></td>
                </tr>
            </table>
        </section>

        <section class="section">
            <div class="section-title">Invoice summary</div>
            <table>
                <tr>
                    <td>Subtotal</td>
                    <td class="right">{{ $currencySymbol }}{{ number_format((float) $invoice->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td>Discount</td>
                    <td class="right">{{ $currencySymbol }}{{ number_format((float) $invoice->discount, 2) }}</td>
                </tr>
                <tr class="total">
                    <td>Total</td>
                    <td class="right">{{ $currencySymbol }}{{ number_format((float) $invoice->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td>Amount paid</td>
                    <td class="right">{{ $currencySymbol }}{{ number_format($paidAmount, 2) }}</td>
                </tr>
                <tr class="total">
                    <td>Balance due</td>
                    <td class="right">{{ $currencySymbol }}{{ number_format($balance, 2) }}</td>
                </tr>
            </table>
            @if ($invoice->notes)
                <p><strong>Notes:</strong> {{ $invoice->notes }}</p>
            @endif
        </section>

        @if ($payments->isNotEmpty())
            <section class="section">
                <div class="section-title">Completed payments</div>
                <table>
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th class="right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr>
                                <td>{{ $payment->reference }}</td>
                                <td>{{ $payment->payment_date?->format('d M Y') ?? '—' }}</td>
                                <td>{{ $payment->payment_method?->label() ?? '—' }}</td>
                                <td class="right">{{ $currencySymbol }}{{ number_format((float) $payment->amount, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @endif

        <div class="footer">This is a computer-generated invoice and does not require a physical signature.</div>
    </section>
@endsection
