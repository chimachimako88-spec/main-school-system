@extends('layouts.admin')

@section('title', 'Fee Categories')

@section('content')

    <style>
        .fee-categories-page {
            width: 100%;
            padding: 30px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .fee-categories-page * {
            box-sizing: border-box;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            margin: 0 0 6px;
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
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
        }

        .stat-card span {
            display: block;
            color: #6b7280;
            font-size: 13px;
        }

        .stat-card h2 {
            margin: 8px 0 0;
            font-size: 27px;
            color: #111827;
        }

        .filter-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 12px;
        }

        .form-control {
            width: 100%;
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .filter-actions {
            display: flex;
            gap: 8px;
        }

        .btn-filter {
            background: #2563eb;
            color: white;
        }

        .btn-reset {
            background: #f3f4f6;
            color: #374151;
        }

        .table-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: 700;
        }

        .table-count {
            font-size: 12px;
            font-weight: 400;
            color: #6b7280;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px 18px;
            border-bottom: 1px solid #eef0f3;
            text-align: left;
            font-size: 13px;
            vertical-align: middle;
        }

        th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fafcff;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .category-number {
            color: #2563eb;
            font-weight: 700;
            white-space: nowrap;
        }

        .category-name {
            color: #111827;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .description {
            color: #6b7280;
            font-size: 12px;
            line-height: 1.5;
            max-width: 240px;
            overflow-wrap: anywhere;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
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

        .type-mandatory {
            background: #dbeafe;
            color: #1e40af;
        }

        .type-optional {
            background: #f3f4f6;
            color: #374151;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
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
            color: #dc2626;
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
            padding: 45px 20px;
            color: #6b7280;
        }

        .empty strong {
            display: block;
            color: #374151;
            margin-bottom: 6px;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 18px 20px;
            border-top: 1px solid #e5e7eb;
        }

        .pagination-info {
            color: #6b7280;
            font-size: 12px;
        }

        .pagination-wrapper nav p {
            margin: 0;
        }

        .pagination-wrapper nav {
            max-width: 100%;
            overflow-x: auto;
        }

        @media (max-width: 1200px) {
            .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .fee-categories-page {
                padding: 20px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                grid-column: auto;
            }

            .pagination-wrapper {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <main class="fee-categories-page">

        <div class="page-header">
            <div>
                <h1>Fee Categories</h1>
                <p>Create and manage the different types of school fees.</p>
            </div>

            <a href="{{ route('admin.fee-categories.create') }}" class="btn btn-primary">
                + Add Fee Category
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Statistics for the currently retrieved categories --}}
        <div class="stats">

            <div class="stat-card">
                <span>Total Categories</span>
                <h2>{{ $categories->total() }}</h2>
            </div>

            <div class="stat-card">
                <span>Active Categories</span>
                <h2>
                    {{ $categories->getCollection()->where('status', 'Active')->count() }}
                </h2>
            </div>

            <div class="stat-card">
                <span>Mandatory</span>
                <h2>
                    {{ $categories->getCollection()->where('type', 'Mandatory')->count() }}
                </h2>
            </div>

            <div class="stat-card">
                <span>Optional</span>
                <h2>
                    {{ $categories->getCollection()->where('type', 'Optional')->count() }}
                </h2>
            </div>

        </div>

        {{-- Database filters --}}
        <div class="filter-card">

            <form action="{{ route('admin.fee-categories.index') }}" method="GET">
                <div class="filter-grid">

                    <input type="search" name="search" class="form-control"
                        placeholder="Search name, category ID, or description..." value="{{ request('search') }}">

                    <select name="type" class="form-control">
                        <option value="">All Types</option>
                        <option value="Mandatory" @selected(request('type') === 'Mandatory')>
                            Mandatory
                        </option>
                        <option value="Optional" @selected(request('type') === 'Optional')>
                            Optional
                        </option>
                    </select>

                    <select name="frequency" class="form-control">
                        <option value="">All Frequencies</option>
                        <option value="One-time" @selected(request('frequency') === 'One-time')>
                            One-time
                        </option>
                        <option value="Termly" @selected(request('frequency') === 'Termly')>
                            Termly
                        </option>
                        <option value="Annually" @selected(request('frequency') === 'Annually')>
                            Annually
                        </option>
                        <option value="Monthly" @selected(request('frequency') === 'Monthly')>
                            Monthly
                        </option>
                    </select>

                    <select name="status" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="Active" @selected(request('status') === 'Active')>
                            Active
                        </option>
                        <option value="Inactive" @selected(request('status') === 'Inactive')>
                            Inactive
                        </option>
                    </select>

                    <select name="applicable_to" class="form-control">
                        <option value="">All Student Groups</option>
                        <option value="All Students" @selected(request('applicable_to') === 'All Students')>
                            All Students
                        </option>
                        <option value="Primary Students" @selected(request('applicable_to') === 'Primary Students')>
                            Primary Students
                        </option>
                        <option value="Junior Secondary" @selected(request('applicable_to') === 'Junior Secondary')>
                            Junior Secondary
                        </option>
                        <option value="Senior Secondary" @selected(request('applicable_to') === 'Senior Secondary')>
                            Senior Secondary
                        </option>
                        <option value="Transport Users" @selected(request('applicable_to') === 'Transport Users')>
                            Transport Users
                        </option>
                    </select>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-filter">
                            Filter
                        </button>

                        <a href="{{ route('admin.fee-categories.index') }}" class="btn btn-reset">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>

        {{-- Fee category database table --}}
        <div class="table-card">

            <div class="table-header">
                <span>Fee Category List</span>

                <span class="table-count">
                    {{ $categories->total() }} categor{{ $categories->total() === 1 ? 'y' : 'ies' }} found
                </span>
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>Category ID</th>
                            <th>Fee Category</th>
                            <th>Type</th>
                            <th>Frequency</th>
                            <th>Applicable To</th>
                            <th>Fee Structures</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($categories as $category)
                            <tr>

                                <td>
                                    <span class="category-number">
                                        {{ $category->category_no }}
                                    </span>
                                </td>

                                <td>
                                    <div class="category-name">
                                        {{ $category->name }}
                                    </div>

                                    <div class="description">
                                        {{ $category->description ?: 'No description provided.' }}
                                    </div>
                                </td>

                                <td>
                                    <span
                                        class="badge {{ $category->type === 'Mandatory' ? 'type-mandatory' : 'type-optional' }}">
                                        {{ $category->type }}
                                    </span>
                                </td>

                                <td>{{ $category->frequency }}</td>

                                <td>{{ $category->applicable_to }}</td>

                                <td>
                                    {{ $category->fee_structures_count }}
                                </td>

                                <td>
                                    <span
                                        class="badge {{ $category->status === 'Active' ? 'status-active' : 'status-inactive' }}">
                                        {{ $category->status }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">

                                        <a href="{{ route('admin.fee-categories.show', $category) }}" class="action view">
                                            View
                                        </a>

                                        <a href="{{ route('admin.fee-categories.edit', $category) }}" class="action edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.fee-categories.destroy', $category) }}"
                                            method="POST" class="delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this fee category? Categories with associated fee structures cannot be deleted.');">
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
                                <td colspan="8" class="empty">
                                    <strong>No fee categories found.</strong>

                                    @if (request()->hasAny(['search', 'type', 'frequency', 'status', 'applicable_to']))
                                        Try changing your filters or
                                        <a href="{{ route('admin.fee-categories.index') }}">
                                            clear all filters
                                        </a>.
                                    @else
                                        Start by creating your first fee category.
                                    @endif
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

            <div class="pagination-wrapper">

                <div class="pagination-info">
                    Showing
                    {{ $categories->firstItem() ?? 0 }}
                    to
                    {{ $categories->lastItem() ?? 0 }}
                    of
                    {{ $categories->total() }}
                    categories
                </div>

                <div>
                    {{ $categories->links() }}
                </div>

            </div>

        </div>

    </main>

@endsection
