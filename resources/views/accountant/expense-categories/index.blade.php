@extends('layouts.accountants')

@section('title', 'Expense Categories')

@section('content')

    <style>
        .expense-categories-page {
            padding: 30px;
            max-width: 1250px;
            margin: 0 auto;
            color: #1f2937;
        }

        .expense-categories-page * {
            box-sizing: border-box;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .page-header h1 {
            font-size: 25px;
            margin: 0 0 7px;
            color: #111827;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 11px 17px;
            border-radius: 8px;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            white-space: nowrap;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #fff;
            border-color: #d1d5db;
            color: #374151;
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .toolbar {
            padding: 18px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            flex-wrap: wrap;
        }

        .search {
            flex: 1;
            min-width: 200px;
            max-width: 360px;
        }

        .search,
        .status-filter {
            padding: 11px 13px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-size: 13px;
            font-family: inherit;
        }

        .status-filter {
            min-width: 150px;
        }

        .search:focus,
        .status-filter:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .categories-table {
            width: 100%;
            border-collapse: collapse;
        }

        .categories-table th,
        .categories-table td {
            padding: 15px 18px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
            vertical-align: middle;
        }

        .categories-table th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        .categories-table tbody tr:hover {
            background: #f9fafb;
        }

        .categories-table tbody tr:last-child td {
            border-bottom: none;
        }

        .category-id {
            font-weight: 700;
            color: #2563eb;
        }

        .category-name {
            font-weight: 600;
            color: #111827;
        }

        .description {
            color: #6b7280;
            min-width: 160px;
            max-width: 280px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-default {
            background: #e5e7eb;
            color: #374151;
        }

        .count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            padding: 5px 9px;
            background: #f3f4f6;
            border-radius: 6px;
            color: #374151;
            font-weight: 600;
            font-size: 12px;
        }

        .row-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 10px;
            border-radius: 6px;
            border: none;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            white-space: nowrap;
        }

        .view {
            background: #eff6ff;
            color: #2563eb;
        }

        .edit {
            background: #fef3c7;
            color: #92400e;
        }

        .delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .delete:hover {
            background: #fecaca;
        }

        .delete-form {
            display: inline;
            margin: 0;
        }

        .empty {
            text-align: center;
            padding: 50px 20px !important;
            color: #9ca3af;
        }

        .empty h3 {
            color: #6b7280;
            margin: 0 0 8px;
            font-size: 16px;
        }

        .empty p {
            font-size: 13px;
            margin: 0 0 16px;
        }

        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px 18px;
            border-top: 1px solid #e5e7eb;
            flex-wrap: wrap;
        }

        .results-info {
            color: #6b7280;
            font-size: 12px;
        }

        .pagination-wrapper nav p {
            margin: 0;
        }

        .pagination-wrapper nav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .pagination-wrapper svg {
            width: 16px;
            height: 16px;
        }

        @media (max-width: 900px) {
            .expense-categories-page {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .expense-categories-page {
                padding: 14px;
            }

            .page-header {
                align-items: stretch;
                flex-direction: column;
            }

            .page-header .btn {
                width: 100%;
            }

            .toolbar {
                padding: 14px;
            }

            .filter-form {
                align-items: stretch;
                flex-direction: column;
            }

            .search,
            .status-filter {
                width: 100%;
                max-width: none;
            }

            .filter-form .btn {
                width: 100%;
            }

            .table-footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    @php
        $selectedStatus = request('status', '');
    @endphp

    <main class="expense-categories-page">

        <div class="page-header">
            <div>
                <h1>Expense Categories</h1>
                <p>Manage categories used to organize school expenses.</p>
            </div>

            <a href="{{ route('accountant.expense-categories.create') }}" class="btn btn-primary">
                + Add Expense Category
            </a>
        </div>

        {{-- Success message --}}
        @if (session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error message --}}
        @if (session('error'))
            <div class="alert alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">

            {{-- Search and status filters --}}
            <div class="toolbar">

                <form action="{{ route('accountant.expense-categories.index') }}" method="GET" class="filter-form">
                    <input type="search" name="search" class="search" placeholder="Search category name or description..."
                        value="{{ request('search') }}" aria-label="Search expense categories">

                    <select name="status" class="status-filter" aria-label="Filter by status">
                        <option value="">All Statuses</option>

                        <option value="active" {{ $selectedStatus === 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="inactive" {{ $selectedStatus === 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>

                    <button type="submit" class="btn btn-primary">
                        Search
                    </button>

                    @if (request()->filled('search') || request()->filled('status'))
                        <a href="{{ route('accountant.expense-categories.index') }}" class="btn btn-secondary">
                            Clear
                        </a>
                    @endif
                </form>

            </div>

            {{-- Categories table --}}
            <div class="table-wrapper">

                <table class="categories-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th>Expenses</th>
                            <th>Expense Structures</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($categories as $category)
                            @php
                                $rawStatus =
                                    $category->status instanceof \BackedEnum
                                        ? $category->status->value
                                        : (string) ($category->status ?? '');

                                $normalizedStatus = strtolower($rawStatus);

                                $statusClass = match ($normalizedStatus) {
                                    'active' => 'status-active',
                                    'inactive' => 'status-inactive',
                                    default => 'status-default',
                                };
                            @endphp

                            <tr>
                                <td>
                                    <span class="category-id">
                                        {{ $category->id }}
                                    </span>
                                </td>

                                <td>
                                    <span class="category-name">
                                        {{ $category->name }}
                                    </span>
                                </td>

                                <td>
                                    <div class="description">
                                        {{ $category->description ?: '—' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="count">
                                        {{ $category->expenses_count }}
                                    </span>
                                </td>

                                <td>
                                    <span class="count">
                                        {{ $category->expense_structures_count }}
                                    </span>
                                </td>

                                <td>
                                    <span class="status {{ $statusClass }}">
                                        {{ $rawStatus !== '' ? ucwords(str_replace('_', ' ', $rawStatus)) : 'Not specified' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $category->created_at?->format('d M Y') ?? '—' }}
                                </td>

                                <td>
                                    <div class="row-actions">

                                        <a href="{{ route('accountant.expense-categories.show', $category) }}"
                                            class="action-btn view">
                                            View
                                        </a>

                                        <a href="{{ route('accountant.expense-categories.edit', $category) }}"
                                            class="action-btn edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('accountant.expense-categories.destroy', $category) }}"
                                            method="POST" class="delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this expense category? Categories with related expenses or expense structures cannot be deleted.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-btn delete">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty">
                                    <h3>No expense categories found</h3>

                                    <p>
                                        @if (request()->filled('search') || request()->filled('status'))
                                            Try changing your search or status filter.
                                        @else
                                            Create an expense category to get started.
                                        @endif
                                    </p>

                                    @if (!request()->filled('search') && !request()->filled('status'))
                                        <a href="{{ route('accountant.expense-categories.create') }}"
                                            class="btn btn-primary">
                                            + Add Expense Category
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="table-footer">

                <div class="results-info">
                    @if ($categories->total() > 0)
                        Showing {{ $categories->firstItem() }}
                        to {{ $categories->lastItem() }}
                        of {{ $categories->total() }} categories
                    @else
                        No categories to display
                    @endif
                </div>

                <div class="pagination-wrapper">
                    {{ $categories->links() }}
                </div>

            </div>

        </div>

    </main>

@endsection
