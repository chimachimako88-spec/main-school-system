@extends('layouts.accountants')

@section('title', 'Show Expense Structure')

@section('content')

    <style>
        .expense-show {
            width: 100%;
            max-width: 1100px;
            padding: 30px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .expense-show *,
        .expense-show *::before,
        .expense-show *::after {
            box-sizing: border-box;
        }

        .expense-show a {
            text-decoration: none;
        }

        .expense-show .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .expense-show .page-header h1 {
            font-size: 25px;
            margin: 0 0 6px;
        }

        .expense-show .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .expense-show .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .expense-show .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 17px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .expense-show .btn-back {
            background: #f3f4f6;
            color: #374151;
        }

        .expense-show .btn-back:hover {
            background: #e5e7eb;
        }

        .expense-show .btn-edit {
            background: #2563eb;
            color: #fff;
        }

        .expense-show .btn-edit:hover {
            background: #1d4ed8;
        }

        .expense-show .hero {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .expense-show .hero-left {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .expense-show .structure-icon {
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 14px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 28px;
            font-weight: 700;
        }

        .expense-show .hero h2 {
            font-size: 24px;
            margin: 0 0 6px;
            overflow-wrap: anywhere;
        }

        .expense-show .hero p {
            color: #6b7280;
            font-size: 13px;
            margin: 0;
        }

        .expense-show .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .expense-show .badge-active {
            background: #dcfce7;
            color: #15803d;
        }

        .expense-show .badge-inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .expense-show .badge-other {
            background: #f3f4f6;
            color: #4b5563;
        }

        .expense-show .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .expense-show .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
        }

        .expense-show .card-header h3 {
            font-size: 16px;
            margin: 0;
        }

        .expense-show .details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .expense-show .detail {
            padding: 20px 22px;
            border-bottom: 1px solid #eef0f3;
            min-width: 0;
        }

        .expense-show .detail:nth-child(odd) {
            border-right: 1px solid #eef0f3;
        }

        .expense-show .label {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .expense-show .value {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .expense-show .amount {
            color: #2563eb;
            font-size: 20px;
        }

        .expense-show .description {
            padding: 22px;
            line-height: 1.7;
            color: #4b5563;
            font-size: 14px;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .expense-show .empty-description {
            color: #9ca3af;
            font-style: italic;
        }

        .expense-show .alert {
            padding: 13px 16px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
        }

        .expense-show .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        @media (max-width: 700px) {
            .expense-show {
                padding: 18px;
            }

            .expense-show .page-header,
            .expense-show .hero {
                flex-direction: column;
                align-items: flex-start;
            }

            .expense-show .page-header h1 {
                font-size: 22px;
            }

            .expense-show .hero h2 {
                font-size: 20px;
            }

            .expense-show .details {
                grid-template-columns: 1fr;
            }

            .expense-show .detail:nth-child(odd) {
                border-right: none;
            }

            .expense-show .hero {
                padding: 22px;
            }
        }

        @media (max-width: 420px) {
            .expense-show .hero-left {
                align-items: flex-start;
                gap: 12px;
            }

            .expense-show .structure-icon {
                width: 48px;
                height: 48px;
                font-size: 22px;
            }

            .expense-show .buttons {
                width: 100%;
            }

            .expense-show .buttons .btn {
                flex: 1;
            }
        }
    </style>

    <main class="expense-show">

        {{-- Success message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Page header --}}
        <div class="page-header">
            <div>
                <h1>Expense Structure Details</h1>
                <p>View complete expense structure information.</p>
            </div>

            <div class="buttons">
                <a href="{{ route('accountant.expense-structures.index') }}" class="btn btn-back">
                    &larr; Back
                </a>

                <a href="{{ route('accountant.expense-structures.edit', $expenseStructure) }}" class="btn btn-edit">
                    Edit Structure
                </a>
            </div>
        </div>

        {{-- Expense structure summary --}}
        <section class="hero">
            <div class="hero-left">
                <div class="structure-icon">₦</div>

                <div>
                    <h2>{{ $expenseStructure->name }}</h2>

                    <p>
                        Structure ID:
                        <strong>{{ $expenseStructure->getKey() }}</strong>
                    </p>
                </div>
            </div>

            @php
                $status = $expenseStructure->status;

                if ($status instanceof \BackedEnum) {
                    $status = $status->value;
                } elseif ($status instanceof \UnitEnum) {
                    $status = $status->name;
                }

                $statusLabel = ucfirst(str_replace('_', ' ', (string) $status));

                $statusClass = match (strtolower((string) $status)) {
                    'active' => 'badge-active',
                    'inactive' => 'badge-inactive',
                    default => 'badge-other',
                };
            @endphp

            <span class="badge {{ $statusClass }}">
                {{ $statusLabel }}
            </span>
        </section>

        {{-- Expense structure information --}}
        <section class="card">
            <div class="card-header">
                <h3>Expense Structure Information</h3>
            </div>

            <div class="details">
                <div class="detail">
                    <div class="label">Structure ID</div>
                    <div class="value">{{ $expenseStructure->getKey() }}</div>
                </div>

                <div class="detail">
                    <div class="label">Expense Name</div>
                    <div class="value">{{ $expenseStructure->name }}</div>
                </div>

                <div class="detail">
                    <div class="label">Category</div>
                    <div class="value">
                        {{ $expenseStructure->expenseCategory?->name ?? 'No category assigned' }}
                    </div>
                </div>

                <div class="detail">
                    <div class="label">Budget Period</div>
                    <div class="value">
                        @php
                            $period = $expenseStructure->period;

                            if ($period instanceof \BackedEnum) {
                                $period = $period->value;
                            } elseif ($period instanceof \UnitEnum) {
                                $period = $period->name;
                            }
                        @endphp

                        {{ ucfirst(str_replace('_', ' ', (string) $period)) }}
                    </div>
                </div>

                <div class="detail">
                    <div class="label">Budget Amount</div>
                    <div class="value amount">
                        ₦{{ number_format((float) $expenseStructure->budget, 2) }}
                    </div>
                </div>

                <div class="detail">
                    <div class="label">Status</div>
                    <div class="value">
                        <span class="badge {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>

                <div class="detail">
                    <div class="label">Created Date</div>
                    <div class="value">
                        {{ $expenseStructure->created_at?->format('d M Y, h:i A') ?? '—' }}
                    </div>
                </div>

                <div class="detail">
                    <div class="label">Last Updated</div>
                    <div class="value">
                        {{ $expenseStructure->updated_at?->format('d M Y, h:i A') ?? '—' }}
                    </div>
                </div>
            </div>
        </section>

        {{-- Description --}}
        <section class="card">
            <div class="card-header">
                <h3>Description</h3>
            </div>

            <div class="description">
                @if (filled($expenseStructure->description))
                    {{ $expenseStructure->description }}
                @else
                    <span class="empty-description">
                        No description provided.
                    </span>
                @endif
            </div>
        </section>

    </main>

@endsection
