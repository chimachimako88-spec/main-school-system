@extends('layouts.accountants')

@section('title', 'Show Expense Category')

@section('content')

    <style>
        .expense-category-show {
            width: 100%;
            padding: 30px;
            max-width: 1200px;
            margin: 0 auto;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .expense-category-show * {
            box-sizing: border-box;
        }

        .expense-category-show .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .expense-category-show .page-header h1 {
            font-size: 25px;
            margin: 0 0 6px;
            overflow-wrap: anywhere;
        }

        .expense-category-show .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .expense-category-show .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .expense-category-show .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .expense-category-show .btn-back {
            background: #f3f4f6;
            color: #374151;
        }

        .expense-category-show .btn-back:hover {
            background: #e5e7eb;
        }

        .expense-category-show .btn-edit {
            background: #2563eb;
            color: #fff;
        }

        .expense-category-show .btn-edit:hover {
            background: #1d4ed8;
        }

        .expense-category-show .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            min-width: 0;
        }

        .expense-category-show .card h2 {
            font-size: 17px;
            margin: 0 0 20px;
        }

        .expense-category-show .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .expense-category-show .info {
            padding: 16px;
            background: #f9fafb;
            border-radius: 8px;
            min-width: 0;
        }

        .expense-category-show .info label {
            display: block;
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .expense-category-show .info strong {
            display: block;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .expense-category-show .description {
            line-height: 1.7;
            color: #4b5563;
            font-size: 14px;
            overflow-wrap: anywhere;
            margin: 0;
        }

        .expense-category-show .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .expense-category-show .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .expense-category-show .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .expense-category-show .status-default {
            background: #f3f4f6;
            color: #374151;
        }

        .expense-category-show .stat-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .expense-category-show .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
        }

        .expense-category-show .stat-card p {
            color: #6b7280;
            font-size: 13px;
            margin: 0 0 10px;
        }

        .expense-category-show .stat-card strong {
            display: block;
            font-size: 26px;
            color: #111827;
        }

        .expense-category-show .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .expense-category-show table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
        }

        .expense-category-show th,
        .expense-category-show td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
            vertical-align: middle;
        }

        .expense-category-show th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .expense-category-show tbody tr:hover {
            background: #fafafa;
        }

        .expense-category-show .empty {
            text-align: center;
            padding: 30px 15px;
            color: #9ca3af;
            font-size: 13px;
        }

        .expense-category-show .amount {
            font-weight: 600;
            white-space: nowrap;
        }

        .expense-category-show .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .expense-category-show .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .expense-category-show .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .expense-category-show .section-subtitle {
            color: #6b7280;
            font-size: 13px;
            margin: -10px 0 18px;
        }

        @media (max-width: 700px) {
            .expense-category-show {
                padding: 18px;
            }

            .expense-category-show .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .expense-category-show .info-grid,
            .expense-category-show .stat-grid {
                grid-template-columns: 1fr;
            }

            .expense-category-show .card {
                padding: 18px;
            }

            .expense-category-show .header-actions {
                width: 100%;
            }

            .expense-category-show .btn {
                flex: 1;
            }
        }
    </style>

    @php
        $rawStatus = $expenseCategory->status ?? 'inactive';

        $status = $rawStatus instanceof \BackedEnum ? (string) $rawStatus->value : (string) $rawStatus;

        $statusClass = match (strtolower($status)) {
            'active' => 'status-active',
            'inactive' => 'status-inactive',
            default => 'status-default',
        };

        $formatDate = function ($date) {
            return $date ? \Illuminate\Support\Carbon::parse($date)->format('d M Y') : '—';
        };

        $formatMoney = function ($amount) {
            return '₦' . number_format((float) ($amount ?? 0), 2);
        };
    @endphp

    <main class="expense-category-show">

        @if (session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="page-header">
            <div>
                <h1>{{ $expenseCategory->name }}</h1>
                <p>View expense category information and related records.</p>
            </div>

            <div class="header-actions">
                <a href="{{ route('accountant.expense-categories.index') }}" class="btn btn-back">
                    Back to Categories
                </a>

                <a href="{{ route('accountant.expense-categories.edit', $expenseCategory) }}" class="btn btn-edit">
                    Edit Category
                </a>
            </div>
        </div>

        {{-- Category summary --}}
        <div class="stat-grid">
            <div class="stat-card">
                <p>Total Expenses</p>
                <strong>{{ number_format($expenseCategory->expenses_count) }}</strong>
            </div>

            <div class="stat-card">
                <p>Total Expense Structures</p>
                <strong>{{ number_format($expenseCategory->expense_structures_count) }}</strong>
            </div>
        </div>

        {{-- Category information --}}
        <section class="card">
            <h2>Category Information</h2>

            <div class="info-grid">
                <div class="info">
                    <label>Category ID</label>
                    <strong>{{ $expenseCategory->id }}</strong>
                </div>

                <div class="info">
                    <label>Category Name</label>
                    <strong>{{ $expenseCategory->name }}</strong>
                </div>

                <div class="info">
                    <label>Status</label>
                    <span class="status {{ $statusClass }}">
                        {{ $status }}
                    </span>
                </div>

                <div class="info">
                    <label>Created Date</label>
                    <strong>{{ $formatDate($expenseCategory->created_at) }}</strong>
                </div>

                <div class="info">
                    <label>Last Updated</label>
                    <strong>{{ $formatDate($expenseCategory->updated_at) }}</strong>
                </div>
            </div>
        </section>

        {{-- Description --}}
        <section class="card">
            <h2>Description</h2>

            <p class="description">
                {{ filled($expenseCategory->description)
                    ? $expenseCategory->description
                    : 'No description was provided for this category.' }}
            </p>
        </section>

        {{-- Related expense structures --}}
        <section class="card">
            <h2>Expense Structures</h2>
            <p class="section-subtitle">
                Structures associated with this expense category.
            </p>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Structure Name</th>
                            <th>Period</th>
                            <th>Budget</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($expenseCategory->expenseStructures as $structure)
                            @php
                                $structureStatus = $structure->status ?? '—';

                                if ($structureStatus instanceof \BackedEnum) {
                                    $structureStatus = $structureStatus->value;
                                }
                            @endphp

                            <tr>
                                <td>{{ $structure->id }}</td>

                                <td>
                                    {{ $structure->name ?? '—' }}
                                </td>

                                <td>
                                    {{ $structure->period instanceof \BackedEnum ? $structure->period->value : $structure->period ?? '—' }}
                                </td>

                                <td class="amount">
                                    {{ $formatMoney($structure->budget ?? ($structure->amount ?? 0)) }}
                                </td>

                                <td>
                                    <span
                                        class="status {{ strtolower((string) $structureStatus) === 'active'
                                            ? 'status-active'
                                            : (strtolower((string) $structureStatus) === 'inactive'
                                                ? 'status-inactive'
                                                : 'status-default') }}">
                                        {{ $structureStatus }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty">
                                    No expense structures are assigned to this category.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Latest expenses: the controller loads at most 10 --}}
        <section class="card">
            <h2>Recent Expenses</h2>
            <p class="section-subtitle">
                The latest expense records associated with this category.
            </p>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Expense</th>
                            <th>Expense Date</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($expenseCategory->expenses as $expense)
                            <tr>
                                <td>{{ $expense->id }}</td>

                                <td>
                                    {{ $expense->title ?? ($expense->name ?? ($expense->description ?? 'Expense #' . $expense->id)) }}
                                </td>

                                <td>
                                    {{ $formatDate($expense->expense_date ?? null) }}
                                </td>

                                <td class="amount">
                                    {{ $formatMoney($expense->amount ?? 0) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty">
                                    No expenses have been recorded under this category.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>

@endsection
