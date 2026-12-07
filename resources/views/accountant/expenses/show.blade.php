@extends('layouts.accountants')

@section('title', 'Expense Details')

@section('content')

    <style>
        .expense-show {
            padding: 30px;
            min-height: 100vh;
            background: #f5f7fb;
            color: #111827;
            font-family: Arial, Helvetica, sans-serif;
        }

        .expense-show *,
        .expense-show *::before,
        .expense-show *::after {
            box-sizing: border-box;
        }

        .expense-show .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 25px;
        }

        .expense-show .page-header h1 {
            font-size: 25px;
            margin: 0 0 6px;
        }

        .expense-show .page-header p {
            color: #6b7280;
            font-size: 13px;
            margin: 0;
        }

        .expense-show .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .expense-show .btn {
            border: none;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
        }

        .expense-show .btn-primary {
            background: #2563eb;
            color: white;
        }

        .expense-show .btn-primary:hover {
            background: #1d4ed8;
        }

        .expense-show .btn-light {
            background: #f3f4f6;
            color: #374151;
        }

        .expense-show .btn-light:hover {
            background: #e5e7eb;
        }

        .expense-show .expense-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            max-width: 1000px;
        }

        .expense-show .expense-header {
            padding: 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .expense-show .expense-title {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
        }

        .expense-show .expense-icon {
            width: 58px;
            height: 58px;
            flex-shrink: 0;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 25px;
        }

        .expense-show .expense-title h2 {
            font-size: 21px;
            margin: 0 0 5px;
            overflow-wrap: anywhere;
        }

        .expense-show .expense-title p {
            color: #6b7280;
            font-size: 12px;
            margin: 0;
        }

        .expense-show .status {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .expense-show .paid {
            background: #dcfce7;
            color: #15803d;
        }

        .expense-show .pending {
            background: #fef3c7;
            color: #b45309;
        }

        .expense-show .cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .expense-show .status-default {
            background: #f3f4f6;
            color: #374151;
        }

        .expense-show .amount-section {
            padding: 30px 25px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        .expense-show .amount-label {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .expense-show .amount {
            font-size: 32px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .expense-show .details-title {
            padding: 20px 25px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 16px;
            margin: 0;
        }

        .expense-show .details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .expense-show .detail {
            padding: 18px 25px;
            border-bottom: 1px solid #f0f0f0;
            min-width: 0;
        }

        .expense-show .detail:nth-child(odd) {
            border-right: 1px solid #f0f0f0;
        }

        .expense-show .detail-label {
            display: block;
            color: #6b7280;
            text-transform: uppercase;
            font-size: 10px;
            margin-bottom: 7px;
            letter-spacing: .4px;
        }

        .expense-show .detail-value {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .expense-show .description {
            padding: 22px 25px;
            border-top: 1px solid #e5e7eb;
        }

        .expense-show .description h4 {
            font-size: 13px;
            margin: 0 0 8px;
        }

        .expense-show .description p {
            color: #6b7280;
            line-height: 1.7;
            font-size: 13px;
            margin: 0;
            white-space: pre-line;
        }

        .expense-show .footer {
            padding: 20px 25px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 11px;
        }

        .expense-show .alert-success {
            padding: 13px 16px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            font-size: 13px;
            max-width: 1000px;
        }

        @media (max-width: 750px) {
            .expense-show {
                padding: 20px 15px;
            }

            .expense-show .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .expense-show .expense-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .expense-show .details {
                grid-template-columns: 1fr;
            }

            .expense-show .detail:nth-child(odd) {
                border-right: none;
            }

            .expense-show .amount {
                font-size: 27px;
            }
        }

        @media print {
            .expense-show {
                padding: 0;
                background: white;
                min-height: auto;
            }

            .expense-show .page-header,
            .expense-show .no-print {
                display: none !important;
            }

            .expense-show .expense-card {
                border: none;
                max-width: 100%;
            }
        }
    </style>

    <main class="expense-show">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h1>Expense Details</h1>
                <p>View complete information about this expense.</p>
            </div>

            <div class="actions no-print">
                <a href="{{ route('accountant.expenses.index') }}" class="btn btn-light">
                    &larr; Back
                </a>

                <a href="{{ route('accountant.expenses.edit', $expense) }}" class="btn btn-primary">
                    Edit Expense
                </a>

                <button type="button" class="btn btn-light" onclick="window.print()">
                    Print
                </button>
            </div>
        </div>

        @if (session('success'))
            <div class="alert-success no-print">
                {{ session('success') }}
            </div>
        @endif

        @php
            $status = $expense->status instanceof \BackedEnum ? $expense->status->value : (string) $expense->status;

            $statusClass = match (strtolower($status)) {
                'paid' => 'paid',
                'pending' => 'pending',
                'cancelled' => 'cancelled',
                default => 'status-default',
            };

            $paymentMethod = $expense->payment_method;

            if ($paymentMethod instanceof \BackedEnum) {
                $paymentMethod = $paymentMethod->value;
            }

            $expenseDate = $expense->expense_date;
        @endphp

        {{-- Expense Receipt / Details --}}
        <div class="expense-card">

            <div class="expense-header">
                <div class="expense-title">
                    <div class="expense-icon">💸</div>

                    <div>
                        <h2>{{ $expense->title }}</h2>

                        <p>
                            Expense No:
                            {{ $expense->expense_no ?: 'EXP-' . $expense->id }}
                        </p>
                    </div>
                </div>

                <span class="status {{ $statusClass }}">
                    {{ ucfirst($status) }}
                </span>
            </div>

            <div class="amount-section">
                <div class="amount-label">Expense Amount</div>

                <div class="amount">
                    ₦{{ number_format((float) $expense->amount, 2) }}
                </div>
            </div>

            <h3 class="details-title">Expense Information</h3>

            <div class="details">

                <div class="detail">
                    <span class="detail-label">Expense Category</span>
                    <span class="detail-value">
                        {{ $expense->category?->name ?? 'Uncategorized' }}
                    </span>
                </div>

                <div class="detail">
                    <span class="detail-label">Expense Date</span>
                    <span class="detail-value">
                        @if ($expenseDate)
                            {{ \Illuminate\Support\Carbon::parse($expenseDate)->format('d F Y') }}
                        @else
                            —
                        @endif
                    </span>
                </div>

                <div class="detail">
                    <span class="detail-label">Vendor / Payee</span>
                    <span class="detail-value">
                        {{ $expense->vendor ?: 'Not provided' }}
                    </span>
                </div>

                <div class="detail">
                    <span class="detail-label">Payment Method</span>
                    <span class="detail-value">
                        {{ $paymentMethod ?: 'Not provided' }}
                    </span>
                </div>

                <div class="detail">
                    <span class="detail-label">Reference Number</span>
                    <span class="detail-value">
                        {{ $expense->reference ?: 'N/A' }}
                    </span>
                </div>

                <div class="detail">
                    <span class="detail-label">Recorded By</span>
                    <span class="detail-value">
                        {{ $expense->recorder?->name ?? 'Unknown' }}
                    </span>
                </div>

                <div class="detail">
                    <span class="detail-label">Date Created</span>
                    <span class="detail-value">
                        {{ $expense->created_at?->format('d F Y, h:i A') ?? '—' }}
                    </span>
                </div>

                <div class="detail">
                    <span class="detail-label">Last Updated</span>
                    <span class="detail-value">
                        {{ $expense->updated_at?->format('d F Y, h:i A') ?? '—' }}
                    </span>
                </div>

            </div>

            <div class="description">
                <h4>Description</h4>

                <p>{{ $expense->description ?: 'No description provided.' }}</p>
            </div>

            <div class="footer">
                School Management System &middot; Expense Record
            </div>

        </div>

    </main>

@endsection
