@extends('layouts.accountants')

@section('title', 'Fee Categories')

@section('content')

    @php
        $routePrefix = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        $indexRoute = $routePrefix . '.fee-categories.index';
        $createRoute = $routePrefix . '.fee-categories.create';
        $showRoute = $routePrefix . '.fee-categories.show';
        $editRoute = $routePrefix . '.fee-categories.edit';
        $destroyRoute = $routePrefix . '.fee-categories.destroy';

        $categoryCollection = $categories->getCollection();

        $activeCount = $categoryCollection->filter(fn($category) => $category->status?->value === 'active')->count();

        $mandatoryCount = $categoryCollection
            ->filter(fn($category) => $category->type?->value === 'mandatory')
            ->count();

        $optionalCount = $categoryCollection->filter(fn($category) => $category->type?->value === 'optional')->count();
    @endphp

    <style>
        .fee-categories-page {
            width: 100%;
            min-width: 0;
            padding: 30px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .fee-categories-page *,
        .fee-categories-page *::before,
        .fee-categories-page *::after {
            box-sizing: border-box;
        }

        .fee-categories-page .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .fee-categories-page .page-header h1 {
            margin: 0 0 7px;
            color: #111827;
            font-size: 27px;
        }

        .fee-categories-page .page-header p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }

        .fee-categories-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: background .2s ease, border-color .2s ease;
        }

        .fee-categories-page .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .fee-categories-page .btn-primary:hover {
            background: #1d4ed8;
        }

        .fee-categories-page .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .fee-categories-page .stat-card {
            min-width: 0;
            padding: 20px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .fee-categories-page .stat-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: #6b7280;
            font-size: 13px;
        }

        .fee-categories-page .stat-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 9px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 16px;
        }

        .fee-categories-page .stat-card h2 {
            margin: 12px 0 0;
            color: #111827;
            font-size: 27px;
            font-weight: 700;
        }

        .fee-categories-page .filter-card,
        .fee-categories-page .table-card {
            overflow: hidden;
            margin-bottom: 20px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .fee-categories-page .filter-card {
            padding: 20px;
        }

        .fee-categories-page .filter-grid {
            display: grid;
            grid-template-columns: minmax(200px, 2fr) repeat(4, minmax(130px, 1fr));
            gap: 12px;
        }

        .fee-categories-page .form-control {
            width: 100%;
            min-width: 0;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-size: 13px;
        }

        .fee-categories-page .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .fee-categories-page .filter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            grid-column: 1 / -1;
        }

        .fee-categories-page .btn-filter {
            background: #2563eb;
            color: #fff;
        }

        .fee-categories-page .btn-filter:hover {
            background: #1d4ed8;
        }

        .fee-categories-page .btn-reset {
            border-color: #e5e7eb;
            background: #f9fafb;
            color: #374151;
        }

        .fee-categories-page .btn-reset:hover {
            background: #f3f4f6;
        }

        .fee-categories-page .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .fee-categories-page .table-title {
            color: #111827;
            font-size: 15px;
            font-weight: 700;
        }

        .fee-categories-page .table-count {
            color: #6b7280;
            font-size: 12px;
        }

        .fee-categories-page .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .fee-categories-page table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        .fee-categories-page th,
        .fee-categories-page td {
            padding: 15px 18px;
            border-bottom: 1px solid #eef0f3;
            text-align: left;
            vertical-align: middle;
            font-size: 13px;
        }

        .fee-categories-page th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        .fee-categories-page tbody tr:hover {
            background: #fafcff;
        }

        .fee-categories-page tbody tr:last-child td {
            border-bottom: none;
        }

        .fee-categories-page .category-number {
            color: #2563eb;
            font-weight: 700;
            white-space: nowrap;
        }

        .fee-categories-page .category-name {
            margin-bottom: 5px;
            color: #111827;
            font-weight: 700;
        }

        .fee-categories-page .description {
            max-width: 240px;
            color: #6b7280;
            font-size: 12px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .fee-categories-page .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .fee-categories-page .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .fee-categories-page .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .fee-categories-page .type-mandatory {
            background: #dbeafe;
            color: #1e40af;
        }

        .fee-categories-page .type-optional {
            background: #f3f4f6;
            color: #374151;
        }

        .fee-categories-page .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .fee-categories-page .action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 9px;
            border: 0;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .fee-categories-page .view {
            background: #eff6ff;
            color: #2563eb;
        }

        .fee-categories-page .view:hover {
            background: #dbeafe;
        }

        .fee-categories-page .edit {
            background: #fef3c7;
            color: #92400e;
        }

        .fee-categories-page .edit:hover {
            background: #fde68a;
        }

        .fee-categories-page .delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .fee-categories-page .delete:hover {
            background: #fecaca;
        }

        .fee-categories-page .delete-form {
            display: inline;
            margin: 0;
        }

        .fee-categories-page .empty {
            padding: 45px 20px;
            color: #6b7280;
            text-align: center;
            line-height: 1.8;
        }

        .fee-categories-page .empty strong {
            display: block;
            margin-bottom: 6px;
            color: #374151;
        }

        .fee-categories-page .empty a {
            color: #2563eb;
            font-weight: 600;
        }

        .fee-categories-page .alert {
            padding: 13px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
        }

        .fee-categories-page .alert-success {
            border: 1px solid #a7f3d0;
            background: #ecfdf5;
            color: #065f46;
        }

        .fee-categories-page .alert-error {
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #991b1b;
        }

        .fee-categories-page .pagination-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 18px 20px;
            border-top: 1px solid #e5e7eb;
        }

        .fee-categories-page .pagination-info {
            color: #6b7280;
            font-size: 12px;
        }

        .fee-categories-page .pagination-wrapper nav {
            max-width: 100%;
            overflow-x: auto;
        }

        .fee-categories-page .pagination-wrapper nav p {
            margin: 0;
        }

        @media (max-width: 1250px) {
            .fee-categories-page .filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .fee-categories-page .filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 1000px) {
            .fee-categories-page .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .fee-categories-page {
                padding: 18px;
            }

            .fee-categories-page .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .fee-categories-page .stats {
                grid-template-columns: 1fr;
            }

            .fee-categories-page .filter-grid {
                grid-template-columns: 1fr;
            }

            .fee-categories-page .filter-actions {
                grid-column: auto;
            }

            .fee-categories-page .pagination-wrapper {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <main class="fee-categories-page">

        <header class="page-header">
            <div>
                <h1>Fee Categories</h1>
                <p>Create and manage the different types of school fees.</p>
            </div>

            <a href="{{ route($createRoute) }}" class="btn btn-primary">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Add Fee Category
            </a>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">
                <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Please check the following:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="stats" aria-label="Fee category statistics">

            <div class="stat-card">
                <div class="stat-heading">
                    <span>Total Categories</span>
                    <span class="stat-icon">
                        <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                    </span>
                </div>
                <h2>{{ number_format($categories->total()) }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-heading">
                    <span>Active Categories</span>
                    <span class="stat-icon">
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    </span>
                </div>
                <h2>{{ number_format($activeCount) }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-heading">
                    <span>Mandatory Categories</span>
                    <span class="stat-icon">
                        <i class="fa-solid fa-lock" aria-hidden="true"></i>
                    </span>
                </div>
                <h2>{{ number_format($mandatoryCount) }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-heading">
                    <span>Optional Categories</span>
                    <span class="stat-icon">
                        <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                    </span>
                </div>
                <h2>{{ number_format($optionalCount) }}</h2>
            </div>

        </section>

        <section class="filter-card">
            <form action="{{ route($indexRoute) }}" method="GET">
                <div class="filter-grid">

                    <input type="search" name="search" class="form-control"
                        placeholder="Search name, category ID, or description..." value="{{ request('search') }}"
                        aria-label="Search fee categories">

                    <select name="type" class="form-control" aria-label="Filter by type">
                        <option value="">All Types</option>
                        <option value="Mandatory" @selected(request('type') === 'Mandatory')>Mandatory</option>
                        <option value="Optional" @selected(request('type') === 'Optional')>Optional</option>
                    </select>

                    <select name="frequency" class="form-control" aria-label="Filter by frequency">
                        <option value="">All Frequencies</option>
                        <option value="One-time" @selected(request('frequency') === 'One-time')>One-time</option>
                        <option value="Termly" @selected(request('frequency') === 'Termly')>Termly</option>
                        <option value="Annually" @selected(request('frequency') === 'Annually')>Annually</option>
                        <option value="Monthly" @selected(request('frequency') === 'Monthly')>Monthly</option>
                    </select>

                    <select name="status" class="form-control" aria-label="Filter by status">
                        <option value="">All Statuses</option>
                        <option value="Active" @selected(request('status') === 'Active')>Active</option>
                        <option value="Inactive" @selected(request('status') === 'Inactive')>Inactive</option>
                    </select>

                    <select name="applicable_to" class="form-control" aria-label="Filter by student group">
                        <option value="">All Student Groups</option>
                        <option value="All Students" @selected(request('applicable_to') === 'All Students')>All Students</option>
                        <option value="Primary Students" @selected(request('applicable_to') === 'Primary Students')>Primary Students</option>
                        <option value="Junior Secondary" @selected(request('applicable_to') === 'Junior Secondary')>Junior Secondary</option>
                        <option value="Senior Secondary" @selected(request('applicable_to') === 'Senior Secondary')>Senior Secondary</option>
                        <option value="Transport Users" @selected(request('applicable_to') === 'Transport Users')>Transport Users</option>
                    </select>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-filter">
                            <i class="fa-solid fa-filter" aria-hidden="true"></i>
                            Apply Filters
                        </button>

                        <a href="{{ route($indexRoute) }}" class="btn btn-reset">
                            <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </section>

        <section class="table-card">

            <div class="table-header">
                <span class="table-title">Fee Category List</span>

                <span class="table-count">
                    {{ number_format($categories->total()) }}
                    {{ $categories->total() === 1 ? 'category' : 'categories' }} found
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
                            @php
                                $status = strtolower($category->status?->value ?? '');
                                $type = strtolower($category->type?->value ?? '');
                            @endphp
                            <tr>
                                <td>
                                    <span class="category-number">
                                        {{ $category->category_no ?: 'N/A' }}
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
                                    <span class="badge {{ $type === 'mandatory' ? 'type-mandatory' : 'type-optional' }}">
                                        {{ $category->type ?: 'N/A' }}
                                    </span>
                                </td>

                                <td>{{ $category->frequency ?: 'N/A' }}</td>

                                <td>{{ $category->applicable_to ?: 'All Students' }}</td>

                                <td>
                                    {{ number_format($category->fee_structures_count ?? 0) }}
                                </td>

                                <td>
                                    <span class="badge {{ $status === 'active' ? 'status-active' : 'status-inactive' }}">
                                        {{ $category->status ?: 'Inactive' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a href="{{ route($showRoute, $category) }}" class="action view"
                                            aria-label="View {{ $category->name }}">
                                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                            View
                                        </a>

                                        <a href="{{ route($editRoute, $category) }}" class="action edit"
                                            aria-label="Edit {{ $category->name }}">
                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            Edit
                                        </a>

                                        <form action="{{ route($destroyRoute, $category) }}" method="POST"
                                            class="delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this fee category? Categories with associated fee structures cannot be deleted.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action delete"
                                                aria-label="Delete {{ $category->name }}">
                                                <i class="fa-solid fa-trash" aria-hidden="true"></i>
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
                                        <a href="{{ route($indexRoute) }}">clear all filters</a>.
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
                    Showing {{ $categories->firstItem() ?? 0 }}
                    to {{ $categories->lastItem() ?? 0 }}
                    of {{ number_format($categories->total()) }} categories
                </div>

                <div>
                    {{ $categories->withQueryString()->links() }}
                </div>
            </div>

        </section>

    </main>

@endsection
