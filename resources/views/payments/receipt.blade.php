@extends($isPdf ? 'layouts.pdf' : $layout)

@section('title', 'Payment Receipt ' . $payment->reference)

@section('content')
    <style>
        .receipt-content {
            color: #172033;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.5;
        }

        .receipt-content .header {
            border-bottom: 2px solid #1d4ed8;
            padding-bottom: 16px;
            text-align: center;
        }

        .receipt-content .school-name {
            color: #1e3a8a;
            font-size: 20px;
            font-weight: bold;
        }

        .receipt-content .school-meta {
            color: #475569;
            margin-top: 3px;
        }

        .receipt-content .receipt-title {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-top: 14px;
        }

        .receipt-content .reference {
            color: #475569;
            font-size: 11px;
            margin-top: 4px;
        }

        .receipt-content .status {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 4px;
            margin: 16px 0;
            padding: 9px 12px;
        }

        .receipt-content .section {
            margin-top: 16px;
        }

        .receipt-content .section-title {
            background: #f1f5f9;
            border-bottom: 1px solid #cbd5e1;
            color: #1e3a8a;
            font-size: 11px;
            font-weight: bold;
            padding: 7px 9px;
        }

        .receipt-content table {
            border-collapse: collapse;
            width: 100%;
        }

        .receipt-content td {
            border-bottom: 1px solid #e2e8f0;
            padding: 7px 9px;
            vertical-align: top;
            width: 50%;
        }

        .receipt-content .label {
            color: #64748b;
            display: block;
            font-size: 8px;
            text-transform: uppercase;
        }

        .receipt-content .value {
            display: block;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .receipt-content .amount {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            font-size: 15px;
            font-weight: bold;
            margin-top: 16px;
            padding: 12px;
            text-align: right;
        }

        .receipt-content .notes {
            white-space: pre-wrap;
        }

        .receipt-content .footer {
            border-top: 1px solid #cbd5e1;
            color: #64748b;
            margin-top: 24px;
            padding-top: 10px;
            text-align: center;
        }

        .receipt-content .screen-actions {
            margin: 0 auto 18px;
            max-width: 900px;
            text-align: right;
        }

        .receipt-content .screen-actions a {
            background: #1d4ed8;
            border-radius: 6px;
            color: #fff;
            display: inline-block;
            font: 600 14px Arial, sans-serif;
            padding: 10px 16px;
            text-decoration: none;
        }

        @media screen {
            .receipt-content {
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 4px 16px rgba(15, 23, 42, .08);
                margin: 0 auto;
                max-width: 900px;
                padding: 28px;
            }

            .receipt-content .school-name {
                font-size: 24px;
            }

            .receipt-content .receipt-title {
                font-size: 20px;
            }

            .receipt-content .section-title {
                font-size: 14px;
            }

            .receipt-content .label {
                font-size: 10px;
            }
        }

        @media print {
            .receipt-content .screen-actions {
                display: none;
            }
        }
    </style>
    <section class="receipt-content">
        @unless ($isPdf)
            <div class="screen-actions">
                <a href="{{ route('payments.receipt.download', $payment) }}">Download PDF</a>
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
            <div class="receipt-title">PAYMENT RECEIPT</div>
            <div class="reference">Receipt / Payment reference: {{ $payment->reference }}</div>
        </header>

        <div class="status">
            <strong>Payment status:</strong>
            {{ $payment->status?->label() ?? ucfirst((string) $payment->getRawOriginal('status')) }}
            <span> · Generated {{ now()->format('d M Y, h:i A') }}</span>
        </div>

        <section class="section">
            <div class="section-title">Student information</div>
            <table>
                <tr>
                    <td><span class="label">Student name</span><span
                            class="value">{{ $student?->full_name ?? 'Unavailable' }}</span></td>
                    <td><span class="label">Student number</span><span
                            class="value">{{ $student?->student_no ?? '—' }}</span></td>
                </tr>
                <tr>
                    <td><span class="label">Class / section</span><span
                            class="value">{{ $student?->schoolClass?->class_name ?? '—' }}{{ $student?->section ? ' · ' . $student->section : '' }}</span>
                    </td>
                    <td><span class="label">Academic year</span><span
                            class="value">{{ $student?->academicYear?->name ?? ($student?->schoolClass?->academicYear?->name ?? '—') }}</span>
                    </td>
                </tr>
                <tr>
                    <td><span class="label">Student email</span><span class="value">{{ $student?->email ?? '—' }}</span>
                    </td>
                    <td><span class="label">Student phone</span><span
                            class="value">{{ $student?->phone_number ?? '—' }}</span></td>
                </tr>
                <tr>
                    <td><span class="label">Parent / guardian</span><span
                            class="value">{{ $student?->parentGuardian?->full_name ?? '—' }}</span></td>
                    <td><span class="label">Guardian contact</span><span
                            class="value">{{ $student?->parentGuardian?->phone_number ?? '—' }}{{ $student?->parentGuardian?->email ? ' · ' . $student->parentGuardian->email : '' }}</span>
                    </td>
                </tr>
            </table>
        </section>

        <section class="section">
            <div class="section-title">Payment information</div>
            <table>
                <tr>
                    <td><span class="label">Payment record ID</span><span class="value">{{ $payment->id }}</span></td>
                    <td><span class="label">Reference</span><span class="value">{{ $payment->reference }}</span></td>
                </tr>
                <tr>
                    <td><span class="label">Payment date</span><span
                            class="value">{{ $payment->payment_date?->format('d M Y') ?? '—' }}</span></td>
                    <td><span class="label">Date received</span><span
                            class="value">{{ $payment->paid_at?->format('d M Y, h:i A') ?? '—' }}</span></td>
                </tr>
                <tr>
                    <td><span class="label">Payment method</span><span
                            class="value">{{ $payment->payment_method?->label() ?? '—' }}</span></td>
                    <td><span class="label">Gateway / channel</span><span
                            class="value">{{ $payment->gateway ?: '—' }}{{ $payment->channel ? ' / ' . $payment->channel : '' }}</span>
                    </td>
                </tr>
                <tr>
                    <td><span class="label">Recorded by</span><span
                            class="value">{{ $payer?->full_name ?? 'Not recorded' }}{{ $payer?->email ? ' · ' . $payer->email : '' }}</span>
                    </td>
                    <td><span class="label">Description</span><span
                            class="value">{{ $payment->description ?: '—' }}</span></td>
                </tr>
                <tr>
                    <td colspan="2"><span class="label">Recorded on</span><span
                            class="value">{{ $payment->created_at?->format('d M Y, h:i A') ?? '—' }}</span></td>
                </tr>
            </table>
        </section>

        @if ($invoice)
            @php
                $rawTerm = (string) $invoice->getRawOriginal('term');
                $term = \App\Enums\Term::tryFrom($rawTerm)?->label() ?? $rawTerm;
            @endphp
            <section class="section">
                <div class="section-title">Invoice information</div>
                <table>
                    <tr>
                        <td><span class="label">Invoice number</span><span
                                class="value">{{ $invoice->invoice_number }}</span></td>
                        <td><span class="label">Invoice status</span><span
                                class="value">{{ $invoice->status?->label() ?? ucfirst((string) $invoice->getRawOriginal('status')) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td><span class="label">Academic year / term</span><span
                                class="value">{{ $invoice->academicYear?->name ?? '—' }} · {{ $term }}</span>
                        </td>
                        <td><span class="label">Invoice date / due date</span><span
                                class="value">{{ $invoice->invoice_date?->format('d M Y') ?? '—' }} /
                                {{ $invoice->due_date?->format('d M Y') ?? '—' }}</span></td>
                    </tr>
                    <tr>
                        <td><span class="label">Subtotal</span><span
                                class="value">{{ $currencySymbol }}{{ number_format((float) $invoice->subtotal, 2) }}</span>
                        </td>
                        <td><span class="label">Discount</span><span
                                class="value">{{ $currencySymbol }}{{ number_format((float) $invoice->discount, 2) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td><span class="label">Invoice total</span><span
                                class="value">{{ $currencySymbol }}{{ number_format((float) $invoice->total_amount, 2) }}</span>
                        </td>
                        <td><span class="label">Completed payments / balance</span><span
                                class="value">{{ $currencySymbol }}{{ number_format((float) $paidAmount, 2) }} /
                                {{ $currencySymbol }}{{ number_format(max(0, (float) $invoice->total_amount - (float) $paidAmount), 2) }}</span>
                        </td>
                    </tr>
                    @if ($invoice->notes)
                        <tr>
                            <td colspan="2"><span class="label">Invoice notes</span><span
                                    class="value notes">{{ $invoice->notes }}</span></td>
                        </tr>
                    @endif
                </table>
            </section>
        @endif

        <div class="amount">
            Amount {{ $payment->isCompleted() ? 'paid' : 'recorded' }}:
            {{ $currencySymbol }}{{ number_format((float) $payment->amount, 2) }}
        </div>

        <footer class="footer">
            Thank you. This receipt was generated by {{ $settings->school_name }}.
        </footer>
    </section>
@endsection
