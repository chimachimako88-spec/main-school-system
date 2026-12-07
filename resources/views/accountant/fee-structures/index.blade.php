@extends('layouts.accountants')

@section('title', 'Fee Structures')

@section('content')

    @php
        $routePrefix = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        $indexRoute = $routePrefix . '.fee-structures.index';
        $createRoute = $routePrefix . '.fee-structures.create';
        $showRoute = $routePrefix . '.fee-structures.show';
        $editRoute = $routePrefix . '.fee-structures.edit';
        $destroyRoute = $routePrefix . '.fee-structures.destroy';

        $totalStructures = $feeStructures->total();

        // Inside your Blade file, update the filtering logic around line 18:
        $activeStructures = $feeStructures->filter(function ($structure) {
            // Access the raw string value using ->value
            return $structure->status->value === 'active';
        });

        $totalAmount = $feeStructures->getCollection()->sum(fn($item) => (float) $item->amount);

        $classesCovered = $feeStructures->getCollection()->pluck('school_class_id')->filter()->unique()->count();
    @endphp

    <style>
        .fee-structures-page {
            width: 100%;
            min-width: 0;
            padding: 30px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .fee-structures-page *,
        .fee-structures-page *::before,
        .fee-structures-page *::after {
            box-sizing: border-box;
        }

        .fee-structures-page .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .fee-structures-page .page-header h1 {
            margin: 0 0 7px;
            color: #111827;
            font-size: 27px;
        }

        .fee-structures-page .page-header p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }

        .fee-structures-page .btn {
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
            transition: background .2s ease;
        }

        .fee-structures-page .primary {
            background: #2563eb;
            color: #fff;
        }

        .fee-structures-page .primary:hover {
            background: #1d4ed8;
        }

        .fee-structures-page .secondary {
            border-color: #e5e7eb;
            background: #f9fafb;
            color: #374151;
        }

        .fee-structures-page .secondary:hover {
            background: #f3f4f6;
        }

        .fee-structures-page .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .fee-structures-page .stat-card {
            min-width: 0;
            padding: 20px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .fee-structures-page .stat-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: #6b7280;
            font-size: 13px;
        }

        .fee-structures-page .stat-icon {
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

        .fee-structures-page .stat-card h2 {
            margin: 12px 0 0;
            color: #111827;
            font-size: 25px;
            overflow-wrap: anywhere;
        }

        .fee-structures-page .filter-card,
        .fee-structures-page .table-card {
            margin-bottom: 20px;
            overflow: hidden;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .fee-structures-page .filter-card {
            padding: 20px;
        }

        .fee-structures-page .filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .fee-structures-page .form-control {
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

        .fee-structures-page .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .fee-structures-page .filter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .fee-structures-page .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .fee-structures-page .table-title {
            color: #111827;
            font-size: 15px;
            font-weight: 700;
        }

        .fee-structures-page .table-count,
        .fee-structures-page .subtext {
            color: #6b7280;
            font-size: 12px;
        }

        .fee-structures-page .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .fee-structures-page table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
        }

        .fee-structures-page th,
        .fee-structures-page td {
            padding: 15px 18px;
            border-bottom: 1px solid #eef0f3;
            text-align: left;
            vertical-align: middle;
            font-size: 13px;
        }

        .fee-structures-page th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        .fee-structures-page tbody tr:hover {
            background: #fafcff;
        }

        .fee-structures-page tbody tr:last-child td {
            border-bottom: none;
        }

        .fee-structures-page .structure-id {
            color: #2563eb;
            font-weight: 700;
            white-space: nowrap;
        }

        .fee-structures-page .structure-name {
            color: #111827;
            font-weight: 700;
        }

        .fee-structures-page .subtext {
            margin-top: 5px;
            line-height: 1.5;
        }

        .fee-structures-page .amount {
            color: #111827;
            font-weight: 700;
            white-space: nowrap;
        }

        .fee-structures-page .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .fee-structures-page .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .fee-structures-page .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .fee-structures-page .status-other {
            background: #f3f4f6;
            color: #374151;
        }

        .fee-structures-page .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .fee-structures-page .action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 9px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .fee-structures-page .view {
            background: #eff6ff;
            color: #2563eb;
        }

        .fee-structures-page .view:hover {
            background: #dbeafe;
        }

        .fee-structures-page .edit {
            background: #fef3c7;
            color: #92400e;
        }

        .fee-structures-page .edit:hover {
            background: #fde68a;
        }

        .fee-structures-page .delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .fee-structures-page .delete:hover {
            background: #fecaca;
        }

        .fee-structures-page .delete-form {
            display: inline;
            margin: 0;
        }

        .fee-structures-page .empty {
            padding: 45px 20px;
            color: #6b7280;
            text-align: center;
            line-height: 1.8;
        }

        .fee-structures-page .alert {
            padding: 13px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
        }

        .fee-structures-page .alert-success {
            border: 1px solid #a7f3d0;
            background: #ecfdf5;
            color: #065f46;
        }

        .fee-structures-page .alert-error {
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #991b1b;
        }

        .fee-structures-page .pagination-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 18px 20px;
            border-top: 1px solid #e5e7eb;
        }

        .fee-structures-page .pagination-info {
            color: #6b7280;
            font-size: 12px;
        }

        .fee-structures-page .pagination-wrapper nav {
            max-width: 100%;
            overflow-x: auto;
        }

        @media (max-width: 1100px) {
            .fee-structures-page .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .fee-structures-page .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .fee-structures-page {
                padding: 18px;
            }

            .fee-structures-page .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .fee-structures-page .stats,
            .fee-structures-page .filter-grid {
                grid-template-columns: 1fr;
            }

            .fee-structures-page .pagination-wrapper {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <main class="fee-structures-page">

        <header class="page-header">
            <div>
                <h1>Fee Structures</h1>
                <p>Manage school fees assigned to classes, academic years and terms.</p>
            </div>

            <a href="{{ route($createRoute) }}" class="btn primary">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Add Fee Structure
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
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="stats" aria-label="Fee structure statistics">

            <div class="stat-card">
                <div class="stat-heading">
                    <span>Total Structures</span>
                    <span class="stat-icon">
                        <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                    </span>
                </div>
                <h2>{{ number_format($totalStructures) }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-heading">
                    <span>Active Structures</span>
                    <span class="stat-icon">
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    </span>
                </div>
                <!-- Line 485: Append ->count() to your collection variable -->
                <h2>{{ number_format($activeStructures->count()) }}</h2>


            </div>

            <div class="stat-card">
                <div class="stat-heading">
                    <span>Fee Value on This Page</span>
                    <span class="stat-icon">
                        <i class="fa-solid fa-wallet" aria-hidden="true"></i>
                    </span>
                </div>
                <h2>₦{{ number_format($totalAmount, 2) }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-heading">
                    <span>Classes Covered on This Page</span>
                    <span class="stat-icon">
                        <i class="fa-solid fa-school" aria-hidden="true"></i>
                    </span>
                </div>
                <h2>{{ number_format($classesCovered) }}</h2>
            </div>

        </section>

        <section class="filter-card">
            <form action="{{ route($indexRoute) }}" method="GET">
                <div class="filter-grid">

                    <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                        placeholder="Search structure ID, description or category..." aria-label="Search fee structures">

                    <select name="school_class_id" class="form-control" aria-label="Filter by class">
                        <option value="">All Classes</option>

                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected((string) request('school_class_id') === (string) $class->id)>
                                {{ $class->class_name }}
                                @if ($class->section)
                                    - {{ $class->section }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                    <select name="term" class="form-control" aria-label="Filter by term">
                        <option value="">All Terms</option>

                        @foreach (['First Term', 'Second Term', 'Third Term'] as $term)
                            <option value="{{ $term }}" @selected(request('term') === $term)>
                                {{ $term }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="form-control" aria-label="Filter by status">
                        <option value="">All Statuses</option>
                        <option value="Active" @selected(request('status') === 'Active')>Active</option>
                        <option value="Inactive" @selected(request('status') === 'Inactive')>Inactive</option>
                    </select>

                    <select name="academic_year_id" class="form-control" aria-label="Filter by academic year">
                        <option value="">All Academic Years</option>

                        @foreach ($academicYears as $academicYear)
                            <option value="{{ $academicYear->id }}" @selected((string) request('academic_year_id') === (string) $academicYear->id)>
                                {{ $academicYear->name ??
                                    ($academicYear->year ?? ($academicYear->academic_year ?? 'Academic Year #' . $academicYear->id)) }}
                            </option>
                        @endforeach
                    </select>

                    <select name="fee_category_id" class="form-control" aria-label="Filter by fee category">
                        <option value="">All Fee Categories</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) request('fee_category_id') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn primary">
                        <i class="fa-solid fa-filter" aria-hidden="true"></i>
                        Apply Filters
                    </button>

                    <a href="{{ route($indexRoute) }}" class="btn secondary">
                        <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                        Reset
                    </a>
                </div>
            </form>
        </section>

        <section class="table-card">

            <div class="table-header">
                <span class="table-title">Fee Structure List</span>

                <span class="table-count">
                    {{ number_format($feeStructures->total()) }}
                    {{ $feeStructures->total() === 1 ? 'record' : 'records' }} found
                </span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Structure ID</th>
                            <th>Fee Category</th>
                            <th>Academic Year</th>
                            <th>Term</th>
                            <th>Class</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($feeStructures as $feeStructure)
                            @php
                                // Line 615: Replace (string) with ->value
                                $status = strtolower($feeStructure->status->value);

                                $statusClass = match ($status) {
                                    'active' => 'status-active',
                                    'inactive' => 'status-inactive',
                                    default => 'status-other',
                                };

                                $academicYear = $feeStructure->academicYear;
                                $schoolClass = $feeStructure->schoolClass;
                            @endphp

                            <tr>
                                <td>
                                    <span class="structure-id">
                                        {{ $feeStructure->structure_id ?: 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="structure-name">
                                        {{ $feeStructure->feeCategory?->name ?? 'N/A' }}
                                    </div>
                                    <div class="subtext">
                                        {{ $feeStructure->feeCategory?->category_no ?? '' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $academicYear->name ?? ($academicYear->year ?? ($academicYear->academic_year ?? 'N/A')) }}
                                </td>

                                <td>{{ $feeStructure->term ?: 'N/A' }}</td>

                                <td>
                                    {{ $schoolClass?->class_name ?? 'N/A' }}
                                    @if ($schoolClass?->section)
                                        <div class="subtext">Section {{ $schoolClass->section }}</div>
                                    @endif
                                </td>

                                <td>
                                    <span class="amount">
                                        ₦{{ number_format((float) $feeStructure->amount, 2) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge {{ $statusClass }}">
                                        {{ $feeStructure->status ?: 'Unknown' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a href="{{ route($showRoute, $feeStructure) }}" class="action view"
                                            aria-label="View fee structure {{ $feeStructure->structure_id }}">
                                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                            View
                                        </a>

                                        <a href="{{ route($editRoute, $feeStructure) }}" class="action edit"
                                            aria-label="Edit fee structure {{ $feeStructure->structure_id }}">
                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            Edit
                                        </a>

                                        <form action="{{ route($destroyRoute, $feeStructure) }}" method="POST"
                                            class="delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this fee structure?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action delete"
                                                aria-label="Delete fee structure {{ $feeStructure->structure_id }}">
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
                                    <i class="fa-solid fa-folder-open" aria-hidden="true"></i>
                                    <br>
                                    <strong>No fee structures found.</strong>

                                    @if (request()->hasAny(['search', 'school_class_id', 'term', 'status', 'academic_year_id', 'fee_category_id']))
                                        Try changing your filters or
                                        <a href="{{ route($indexRoute) }}">clear all filters</a>.
                                    @else
                                        Create your first fee structure to get started.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Showing {{ $feeStructures->firstItem() ?? 0 }}
                    to {{ $feeStructures->lastItem() ?? 0 }}
                    of {{ number_format($feeStructures->total()) }} fee structures
                </div>

                <div>
                    {{ $feeStructures->withQueryString()->links() }}
                </div>
            </div>

        </section>

    </main>

@endsection
