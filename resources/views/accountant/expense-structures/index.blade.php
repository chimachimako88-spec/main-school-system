```blade
@extends('layouts.accountants')

@section('title', 'Expense Structures')

@section('content')

    <style>
        .expense-structures-page {
            width: 100%;
            padding: 30px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .expense-structures-page * {
            box-sizing: border-box;
        }

        .expense-structures-page .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .expense-structures-page .page-header h1 {
            font-size: 25px;
            margin: 0 0 6px;
        }

        .expense-structures-page .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .expense-structures-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 17px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .expense-structures-page .primary {
            background: #2563eb;
            color: white;
        }

        .expense-structures-page .primary:hover {
            background: #1d4ed8;
        }

        .expense-structures-page .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .expense-structures-page .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            min-width: 0;
        }

        .expense-structures-page .stat-card p {
            color: #6b7280;
            font-size: 13px;
            margin: 0 0 8px;
        }

        .expense-structures-page .stat-card h2 {
            font-size: 24px;
            overflow-wrap: anywhere;
            margin: 0;
        }

        .expense-structures-page .filter-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .expense-structures-page .filters {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr auto;
            gap: 12px;
        }

        .expense-structures-page input,
        .expense-structures-page select {
            width: 100%;
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
            background: white;
            color: #1f2937;
            font-size: 13px;
        }

        .expense-structures-page input:focus,
        .expense-structures-page select:focus {
            border-color: #2563eb;
        }

        .expense-structures-page .filter-button {
            background: #2563eb;
            color: white;
        }

        .expense-structures-page .reset-button {
            background: #f3f4f6;
            color: #374151;
        }

        .expense-structures-page .table-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }

        .expense-structures-page .table-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .expense-structures-page .table-header h3 {
            font-size: 16px;
            margin: 0;
        }

        .expense-structures-page .table-header span {
            color: #6b7280;
            font-size: 13px;
        }

        .expense-structures-page .table-wrapper {
            overflow-x: auto;
        }

        .expense-structures-page table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        .expense-structures-page th,
        .expense-structures-page td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #eef0f3;
            font-size: 13px;
            vertical-align: middle;
        }

        .expense-structures-page th {
            background: #f9fafb;
            color: #6b7280;
            text-transform: uppercase;
            font-size: 11px;
            white-space: nowrap;
        }

        .expense-structures-page tbody tr:hover td {
            background: #fafafa;
        }

        .expense-structures-page .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .expense-structures-page .active {
            background: #dcfce7;
            color: #15803d;
        }

        .expense-structures-page .inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .expense-structures-page .default-status {
            background: #f3f4f6;
            color: #374151;
        }

        .expense-structures-page .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .expense-structures-page .action {
            display: inline-block;
            padding: 7px 10px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
            white-space: nowrap;
        }

        .expense-structures-page .view {
            background: #eff6ff;
            color: #2563eb;
        }

        .expense-structures-page .edit {
            background: #fef3c7;
            color: #92400e;
        }

        .expense-structures-page .delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .expense-structures-page .delete:hover {
            background: #fecaca;
        }

        .expense-structures-page .empty {
            text-align: center;
            padding: 45px 20px;
            color: #6b7280;
        }

        .expense-structures-page .amount {
            font-weight: 600;
            white-space: nowrap;
        }

        .expense-structures-page .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .expense-structures-page .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .expense-structures-page .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .expense-structures-page .pagination-wrapper {
            padding: 18px 20px;
        }

        .expense-structures-page .pagination-summary {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 12px;
        }

        @media (max-width: 1100px) {
            .expense-structures-page .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .expense-structures-page .filters {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 700px) {
            .expense-structures-page {
                padding: 18px;
            }

            .expense-structures-page .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .expense-structures-page .stats {
                grid-template-columns: 1fr;
            }

            .expense-structures-page .filters {
                grid-template-columns: 1fr;
            }

            .expense-structures-page .page-header .btn {
                width: 100%;
            }

            .expense-structures-page .table-header {
                padding: 16px;
            }
        }
    </style>

    @php
        $allStructures = $expenseStructures->getCollection();

        /*
         * These figures are based on the current paginated collection.
         * See the note below if you need whole-database totals.
         */
        $totalStructures = $allStructures->count();

        $activeStructures = $allStructures
            ->filter(function ($structure) {
                $status = $structure->status instanceof \BackedEnum ? $structure->status->value : $structure->status;

                return strtolower((string) $status) === 'active';
            })
            ->count();

        $totalBudget = $allStructures->sum('budget');

        $expenseTypes = $allStructures->pluck('expense_category_id')->filter()->unique()->count();

        $formatMoney = function ($amount) {
            return '₦' . number_format((float) ($amount ?? 0), 2);
        };
    @endphp

    <main class="expense-structures-page">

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
                <h1>Expense Structures</h1>

                <p>
                    Manage predefined expense types and their budget structures.
                </p>
            </div>

            <a href="{{ route('accountant.expense-structures.create') }}" class="btn primary">
                + Create Expense Structure
            </a>
        </div>

        {{-- Statistics --}}
        <div class="stats">
            <div class="stat-card">
                <p>Structures on This Page</p>
                <h2>{{ number_format($totalStructures) }}</h2>
            </div>

            <div class="stat-card">
                <p>Active on This Page</p>
                <h2>{{ number_format($activeStructures) }}</h2>
            </div>

            <div class="stat-card">
                <p>Budget on This Page</p>
                <h2>{{ $formatMoney($totalBudget) }}</h2>
            </div>

            <div class="stat-card">
                <p>Expense Categories on This Page</p>
                <h2>{{ number_format($expenseTypes) }}</h2>
            </div>
        </div>

        {{-- Filters --}}
        <div class="filter-card">
            <form action="{{ route('accountant.expense-structures.index') }}" method="GET" class="filters">
                <input type="search" name="search" value="{{ request('search') }}"
                    placeholder="Search expense structure..." aria-label="Search expense structure">

                <select name="expense_category_id" aria-label="Filter by expense category">
                    <option value="">All Categories</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('expense_category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="status" aria-label="Filter by status">
                    <option value="">All Statuses</option>

                    <option value="Active" @selected(request('status') === 'Active')>
                        Active
                    </option>

                    <option value="Inactive" @selected(request('status') === 'Inactive')>
                        Inactive
                    </option>
                </select>

                <button type="submit" class="btn filter-button">
                    Apply Filters
                </button>

                @if (request()->hasAny(['search', 'expense_category_id', 'period', 'status']))
                    <a href="{{ route('accountant.expense-structures.index') }}" class="btn reset-button">
                        Clear Filters
                    </a>
                @endif
            </form>
        </div>

        {{-- Structure table --}}
        <div class="table-card">

            <div class="table-header">
                <h3>Expense Structure List</h3>

                <span>
                    {{ $expenseStructures->total() }}
                    {{ $expenseStructures->total() === 1 ? 'record' : 'records' }}
                </span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Structure ID</th>
                            <th>Expense Name</th>
                            <th>Category</th>
                            <th>Budget Period</th>
                            <th>Budget Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($expenseStructures as $structure)
                            @php
                                $rawStatus = $structure->status ?? '';

                                $status = $rawStatus instanceof \BackedEnum ? $rawStatus->value : (string) $rawStatus;

                                $statusClass = match (strtolower($status)) {
                                    'active' => 'active',
                                    'inactive' => 'inactive',
                                    default => 'default-status',
                                };

                                $period = $structure->period ?? '—';

                                if ($period instanceof \BackedEnum) {
                                    $period = $period->value;
                                }
                            @endphp

                            <tr>
                                <td>
                                    <strong>{{ $structure->id }}</strong>
                                </td>

                                <td>
                                    <strong>{{ $structure->name }}</strong>
                                </td>

                                <td>
                                    {{ $structure->expenseCategory?->name ?? 'Unassigned' }}
                                </td>

                                <td>
                                    {{ $period }}
                                </td>

                                <td class="amount">
                                    {{ $formatMoney($structure->budget) }}
                                </td>

                                <td>
                                    <span class="badge {{ $statusClass }}">
                                        {{ $status !== '' ? $status : 'Unknown' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a href="{{ route('accountant.expense-structures.show', $structure) }}"
                                            class="action view">
                                            View
                                        </a>

                                        <a href="{{ route('accountant.expense-structures.edit', $structure) }}"
                                            class="action edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('accountant.expense-structures.destroy', $structure) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this expense structure?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action delete">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty">
                                    No expense structures found.

                                    @if (request()->hasAny(['search', 'expense_category_id', 'period', 'status']))
                                        <br><br>
                                        Try changing your filters or clearing them.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($expenseStructures->hasPages())
                <div class="pagination-wrapper">
                    <div class="pagination-summary">
                        Showing {{ $expenseStructures->firstItem() }}
                        to {{ $expenseStructures->lastItem() }}
                        of {{ $expenseStructures->total() }} records
                    </div>

                    {{ $expenseStructures->links() }}
                </div>
            @endif

        </div>

    </main>

@endsection
