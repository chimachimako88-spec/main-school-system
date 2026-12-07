@extends('layouts.admin')

@section('title', 'Fee Structures')

@section('content')

    <style>
        .main {
            width: 100%;
            min-width: 0;
        }

        .content {
            padding: 30px;
            color: #1f2937;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            white-space: nowrap;
        }

        .primary {
            background: #2563eb;
            color: white;
        }

        .primary:hover {
            background: #1d4ed8;
        }

        .secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
        }

        .stat-card span {
            color: #6b7280;
            font-size: 13px;
        }

        .stat-card h2 {
            margin-top: 8px;
            font-size: 26px;
            overflow-wrap: anywhere;
        }

        .filter-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .filter-grid input,
        .filter-grid select {
            width: 100%;
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: white;
            color: #1f2937;
        }

        .filter-grid input:focus,
        .filter-grid select:focus {
            border-color: #2563eb;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .table-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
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
            padding: 15px 20px;
            border-bottom: 1px solid #eef0f3;
            text-align: left;
            font-size: 14px;
            vertical-align: middle;
        }

        th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fafbff;
        }

        .structure-name {
            font-weight: bold;
        }

        .subtext {
            color: #6b7280;
            font-size: 12px;
            font-weight: normal;
            margin-top: 4px;
        }

        .amount {
            font-weight: bold;
            color: #111827;
            white-space: nowrap;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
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

        .status-other {
            background: #f3f4f6;
            color: #374151;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .action {
            display: inline-block;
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

        .delete-form {
            margin: 0;
        }

        .empty {
            text-align: center;
            padding: 45px;
            color: #6b7280;
        }

        .alert {
            padding: 13px 16px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .pagination-wrapper {
            padding: 18px 20px;
        }

        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .content {
                padding: 20px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .stats,
            .filter-grid {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                flex-wrap: wrap;
            }
        }
    </style>

    @php
        /*
         * Reads a status that may be a backed enum, an enum with label(),
         * a plain string, or null, and returns [value, label].
         */
        $resolveStatus = function ($status): array {
            if ($status instanceof \BackedEnum) {
                $value = (string) $status->value;
                $label = method_exists($status, 'label') ? $status->label() : ucfirst($value);
            } elseif ($status instanceof \UnitEnum) {
                $value = $status->name;
                $label = ucfirst($value);
            } else {
                $value = (string) ($status ?? '');
                $label = $value !== '' ? ucfirst($value) : 'N/A';
            }

            return [strtolower($value), $label];
        };

        $yearName = fn($year) => $year?->name ?? ($year?->year ?? ($year?->academic_year ?? null));

        /*
         * Statistics across all records (not just this page).
         * For larger datasets, move this into the controller.
         */
        $totals = \App\Models\FeeStructure::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN LOWER(status) = 'active' THEN 1 ELSE 0 END) as active")
            ->selectRaw('COALESCE(SUM(amount), 0) as total_amount')
            ->selectRaw('COUNT(DISTINCT school_class_id) as classes_covered')
            ->first();

        $totalStructures = (int) ($totals->total ?? 0);
        $activeStructures = (int) ($totals->active ?? 0);
        $totalAmount = (float) ($totals->total_amount ?? 0);
        $classesCovered = (int) ($totals->classes_covered ?? 0);
    @endphp

    <main class="main">
        <section class="content">

            <div class="page-header">
                <div>
                    <h1>Fee Structures</h1>
                    <p>Manage school fees assigned to classes, academic years and terms.</p>
                </div>

                <a href="{{ route('admin.fee-structures.create') }}" class="btn primary">
                    + Add Fee Structure
                </a>
            </div>

            {{-- Flash messages --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            {{-- Statistics --}}
            <div class="stats">
                <div class="stat-card">
                    <span>Total Structures</span>
                    <h2>{{ number_format($totalStructures) }}</h2>
                </div>

                <div class="stat-card">
                    <span>Active Structures</span>
                    <h2>{{ number_format($activeStructures) }}</h2>
                </div>

                <div class="stat-card">
                    <span>Total Fee Value</span>
                    <h2>₦{{ number_format($totalAmount, 2) }}</h2>
                </div>

                <div class="stat-card">
                    <span>Classes Covered</span>
                    <h2>{{ number_format($classesCovered) }}</h2>
                </div>
            </div>

            {{-- Filters --}}
            <div class="filter-card">
                <form action="{{ route('admin.fee-structures.index') }}" method="GET">

                    <div class="filter-grid">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search structure ID, description or category...">

                        <select name="school_class_id">
                            <option value="">All Classes</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" @selected((string) request('school_class_id') === (string) $class->id)>
                                    {{ $class->name ?? ($class->class_name ?? 'Class #' . $class->id) }}
                                </option>
                            @endforeach
                        </select>

                        <select name="term">
                            <option value="">All Terms</option>
                            @foreach (['First Term', 'Second Term', 'Third Term'] as $term)
                                <option value="{{ $term }}" @selected(request('term') === $term)>{{ $term }}
                                </option>
                            @endforeach
                        </select>

                        <select name="status">
                            <option value="">All Statuses</option>
                            <option value="Active" @selected(strtolower((string) request('status')) === 'active')>Active</option>
                            <option value="Inactive" @selected(strtolower((string) request('status')) === 'inactive')>Inactive</option>
                        </select>

                        <select name="academic_year_id">
                            <option value="">All Academic Years</option>
                            @foreach ($academicYears as $academicYear)
                                <option value="{{ $academicYear->id }}" @selected((string) request('academic_year_id') === (string) $academicYear->id)>
                                    {{ $yearName($academicYear) ?? 'Academic Year #' . $academicYear->id }}
                                </option>
                            @endforeach
                        </select>

                        <select name="fee_category_id">
                            <option value="">All Fee Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) request('fee_category_id') === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn primary">Apply Filters</button>
                        <a href="{{ route('admin.fee-structures.index') }}" class="btn secondary">Reset</a>
                    </div>
                </form>
            </div>

            {{-- Fee structures table --}}
            <div class="table-card">
                <div class="table-header">
                    <span>Fee Structure List</span>
                    <span class="subtext">{{ $feeStructures->total() }} record(s) found</span>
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
                                    [$statusValue, $statusLabel] = $resolveStatus($feeStructure->status);

                                    $statusClass = match ($statusValue) {
                                        'active' => 'status-active',
                                        'inactive' => 'status-inactive',
                                        default => 'status-other',
                                    };

                                    $termValue =
                                        $feeStructure->term instanceof \BackedEnum
                                            ? $feeStructure->term->label ?? $feeStructure->term->value
                                            : $feeStructure->term;
                                @endphp

                                <tr>
                                    <td><strong>{{ $feeStructure->structure_id }}</strong></td>

                                    <td>
                                        <div class="structure-name">{{ $feeStructure->feeCategory?->name ?? 'N/A' }}</div>
                                        <div class="subtext">Fee Category</div>
                                    </td>

                                    <td>{{ $yearName($feeStructure->academicYear) ?? 'N/A' }}</td>

                                    <td>{{ $termValue }}</td>

                                    <td>
                                        {{ $feeStructure->schoolClass?->name ?? ($feeStructure->schoolClass?->class_name ?? 'N/A') }}
                                    </td>

                                    <td>
                                        <span class="amount">₦{{ number_format((float) $feeStructure->amount, 2) }}</span>
                                    </td>

                                    <td>
                                        <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </td>

                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('admin.fee-structures.show', $feeStructure) }}"
                                                class="action view">View</a>

                                            <a href="{{ route('admin.fee-structures.edit', $feeStructure) }}"
                                                class="action edit">Edit</a>

                                            <form action="{{ route('admin.fee-structures.destroy', $feeStructure) }}"
                                                method="POST" class="delete-form"
                                                onsubmit="return confirm('Are you sure you want to delete this fee structure?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action delete">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty">
                                        No fee structures found. Try changing your filters or create a new fee structure.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($feeStructures->hasPages())
                    <div class="pagination-wrapper">
                        {{ $feeStructures->links() }}
                    </div>
                @endif
            </div>

        </section>
    </main>

@endsection
