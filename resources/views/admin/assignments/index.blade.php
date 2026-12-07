@extends('layouts.admin')

@section('title', 'Assignments')
<link rel="stylesheet" href="https://cloudflare.com">



<style>
    .assignments-page,
    .assignments-page * {
        box-sizing: border-box;
    }

    .assignments-page {
        width: 100%;
        padding: 30px;
        color: #1f2937;
    }

    .assignments-page a {
        text-decoration: none;
    }

    .assignments-page .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .assignments-page .page-heading h1 {
        font-size: 25px;
        margin-bottom: 5px;
        color: #111827;
    }

    .assignments-page .page-heading p {
        color: #6b7280;
        font-size: 14px;
    }

    .assignments-page .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        border: none;
        border-radius: 7px;
        padding: 11px 17px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .assignments-page .btn-primary {
        background: #4f46e5;
        color: white;
    }

    .assignments-page .btn-primary:hover {
        background: #4338ca;
    }

    .assignments-page .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .assignments-page .btn-danger {
        background: #fee2e2;
        color: #dc2626;
    }

    .assignments-page .alert {
        padding: 14px 16px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-size: 14px;
    }

    .assignments-page .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .assignments-page .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    /* Statistics */
    .assignments-page .stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .assignments-page .stat-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        border: 1px solid #e5e7eb;
        min-width: 0;
    }

    .assignments-page .stat-icon {
        float: right;
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: #eef2ff;
        color: #4f46e5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .assignments-page .stat-label {
        display: block;
        color: #6b7280;
        font-size: 13px;
    }

    .assignments-page .stat-card h3 {
        font-size: 27px;
        margin-top: 8px;
        color: #111827;
    }

    .assignments-page .stat-note {
        display: block;
        color: #9ca3af;
        font-size: 11px;
        margin-top: 6px;
    }

    /* Table */
    .assignments-page .card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
    }

    .assignments-page .card-header {
        padding: 18px 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .assignments-page .card-header h3 {
        font-size: 17px;
        color: #111827;
    }

    .assignments-page .filters {
        display: flex;
        gap: 10px;
    }

    .assignments-page .search-box,
    .assignments-page .status-filter {
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 9px 12px;
        outline: none;
        background: white;
        color: #374151;
        font-size: 13px;
    }

    .assignments-page .search-box {
        min-width: 220px;
    }

    .assignments-page .search-box:focus,
    .assignments-page .status-filter:focus {
        border-color: #4f46e5;
    }

    .assignments-page .table-container {
        overflow-x: auto;
    }

    .assignments-page table {
        width: 100%;
        border-collapse: collapse;
    }

    .assignments-page th,
    .assignments-page td {
        padding: 15px 18px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
        white-space: nowrap;
    }

    .assignments-page th {
        background: #f9fafb;
        color: #6b7280;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .assignments-page tbody tr:hover td {
        background: #fafafa;
    }

    .assignments-page .assignment-title {
        font-weight: 600;
        color: #111827;
        white-space: normal;
        min-width: 180px;
    }

    .assignments-page .subject {
        color: #4f46e5;
        font-weight: 600;
    }

    .assignments-page .badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .assignments-page .badge-active {
        background: #dcfce7;
        color: #166534;
    }

    .assignments-page .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .assignments-page .badge-closed {
        background: #fee2e2;
        color: #991b1b;
    }

    .assignments-page .badge-default {
        background: #e5e7eb;
        color: #374151;
    }

    .assignments-page .actions {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .assignments-page .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        cursor: pointer;
        background: #f3f4f6;
        color: #374151;
        font-size: 15px;
    }

    .assignments-page .action-btn:hover {
        background: #e5e7eb;
    }

    .assignments-page .delete-btn:hover {
        background: #fee2e2;
        color: #dc2626;
    }

    .assignments-page .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: #6b7280;
    }

    .assignments-page .empty-state strong {
        display: block;
        margin-bottom: 8px;
        color: #374151;
        font-size: 16px;
    }

    .assignments-page .pagination {
        padding: 18px 20px;
        border-top: 1px solid #e5e7eb;
    }

    .assignments-page .pagination nav p {
        font-size: 13px;
        color: #6b7280;
    }

    .assignments-page .pagination svg {
        width: 18px;
        height: 18px;
    }

    @media (max-width: 1100px) {
        .assignments-page .stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .assignments-page {
            padding: 18px 14px;
        }

        .assignments-page .page-heading,
        .assignments-page .card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .assignments-page .page-heading .btn {
            width: 100%;
        }

        .assignments-page .stats {
            grid-template-columns: 1fr;
        }

        .assignments-page .filters {
            width: 100%;
            flex-direction: column;
        }

        .assignments-page .search-box,
        .assignments-page .status-filter {
            width: 100%;
            min-width: 0;
        }
    }
</style>


@section('content')

    @php
        /*
         * These status counts cover the currently loaded page only.
         * The controller currently supplies no aggregate status counts.
         */
        $pageAssignments = $assignments->getCollection();

        $activeCount = $pageAssignments
            ->filter(function ($item) {
                $status = $item->status instanceof \BackedEnum ? $item->status->value : (string) ($item->status ?? '');

                if ($status !== '') {
                    return $status === 'active';
                }

                return $item->due_date &&
                    \Illuminate\Support\Carbon::parse($item->due_date)->greaterThanOrEqualTo(today());
            })
            ->count();

        $pendingCount = $pageAssignments
            ->filter(function ($item) {
                $status = $item->status instanceof \BackedEnum ? $item->status->value : (string) ($item->status ?? '');

                return $status === 'pending';
            })
            ->count();

        $closedCount = $pageAssignments
            ->filter(function ($item) {
                $status = $item->status instanceof \BackedEnum ? $item->status->value : (string) ($item->status ?? '');

                if ($status !== '') {
                    return $status === 'closed';
                }

                return $item->due_date && \Illuminate\Support\Carbon::parse($item->due_date)->lessThan(today());
            })
            ->count();
    @endphp

    <div class="assignments-page">

        {{-- Page heading --}}
        <div class="page-heading">
            <div>
                <h1>Assignments</h1>
                <p>Create, manage and monitor student assignments.</p>
            </div>

            <a href="{{ route('admin.assignments.create') }}" class="btn btn-primary">

                Create Assignment
            </a>
        </div>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Statistics --}}
        <div class="stats">

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <span class="stat-label">Total Assignments</span>
                <h3>{{ number_format($assignments->total()) }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true"><i class="fa-solid fa-list-check"></i></div>
                <span class="stat-label">Active</span>
                <h3>{{ number_format($activeCount) }}</h3>
                <span class="stat-note">Current page only</span>
            </div>

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true"></div>
                <span class="stat-label">Pending</span>
                <h3>{{ number_format($pendingCount) }}</h3>
                <span class="stat-note">Current page only</span>
            </div>

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true"></div>
                <span class="stat-label">Closed</span>
                <h3>{{ number_format($closedCount) }}</h3>
                <span class="stat-note">Current page only</span>
            </div>

        </div>

        {{-- Assignments table --}}
        <div class="card">

            <div class="card-header">
                <h3>All Assignments</h3>

                <div class="filters">
                    <form action="{{ route('admin.assignments.index') }}" method="GET">
                        <input type="search" id="assignmentSearch" name="search" class="search-box"
                            value="{{ request('search') }}" placeholder="Search assignments..."
                            aria-label="Search all assignments">
                    </form>

                    <select id="assignmentStatusFilter" class="status-filter" aria-label="Filter assignments by status">
                        <option value="all">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="pending">Pending</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>

                            <th>Assignment</th>
                            <th>Subject</th>
                            <th>Class</th>
                            <th>Due Date</th>
                            <th>Submissions</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="assignmentTable">

                        @forelse ($assignments as $assignment)
                            @php
                                $rawStatus =
                                    $assignment->status instanceof \BackedEnum
                                        ? $assignment->status->value
                                        : (string) ($assignment->status ?? '');

                                if ($rawStatus !== '') {
                                    $statusValue = strtolower($rawStatus);
                                } elseif ($assignment->due_date) {
                                    $statusValue = \Illuminate\Support\Carbon::parse($assignment->due_date)->lt(today())
                                        ? 'closed'
                                        : 'active';
                                } else {
                                    $statusValue = 'pending';
                                }

                                $statusLabel = ucfirst($statusValue);

                                $badgeClass = match ($statusValue) {
                                    'active' => 'badge-active',
                                    'pending' => 'badge-pending',
                                    'closed' => 'badge-closed',
                                    default => 'badge-default',
                                };
                            @endphp

                            <tr data-status="{{ $statusValue }}">

                                <td class="assignment-title">
                                    {{ $assignment->title }}
                                </td>

                                <td class="subject">
                                    {{ $assignment->subject?->name ?? ($assignment->subject?->subject_name ?? '—') }}
                                </td>

                                <td>
                                    {{ $assignment->schoolClass?->name ?? ($assignment->schoolClass?->class_name ?? '—') }}
                                </td>

                                <td>
                                    {{ $assignment->due_date ? \Illuminate\Support\Carbon::parse($assignment->due_date)->format('d M Y') : '—' }}
                                </td>

                                <td>
                                    <span title="Submission statistics are not provided by the current controller">
                                        —
                                    </span>
                                </td>

                                <td>
                                    <span class="badge {{ $badgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">

                                        {{-- View --}}
                                        <a href="{{ route('admin.assignments.show', $assignment) }}" class="action-btn"
                                            title="View assignment" aria-label="View {{ $assignment->title }}">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.assignments.edit', $assignment) }}" class="action-btn"
                                            title="Edit assignment" aria-label="Edit {{ $assignment->title }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('admin.assignments.destroy', $assignment) }}" method="POST"
                                            class="delete-assignment-form">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-btn delete-btn" title="Delete assignment"
                                                aria-label="Delete {{ $assignment->title }}">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr id="emptyAssignmentsRow">
                                <td colspan="7" class="empty-state">
                                    <strong>No assignments found</strong>
                                    Create an assignment to see it listed here.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noSearchResults" style="display: none;">
                            <td colspan="7" class="empty-state">
                                <strong>No matching assignments</strong>
                                Try another search term or status filter.
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            {{-- Laravel pagination --}}
            @if ($assignments->hasPages())
                <div class="pagination">
                    {{ $assignments->links() }}
                </div>
            @endif

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('assignmentSearch');
            const statusFilter = document.getElementById('assignmentStatusFilter');
            const tableBody = document.getElementById('assignmentTable');
            const noSearchResults = document.getElementById('noSearchResults');

            function filterAssignments() {
                const statusValue = statusFilter.value;

                const rows = tableBody.querySelectorAll('tr[data-status]');
                let visibleCount = 0;

                rows.forEach(function(row) {
                    const rowStatus = row.dataset.status;

                    const matchesStatus =
                        statusValue === 'all' || rowStatus === statusValue;

                    const visible = matchesStatus;

                    row.style.display = visible ? '' : 'none';

                    if (visible) {
                        visibleCount++;
                    }
                });

                if (noSearchResults) {
                    noSearchResults.style.display =
                        rows.length > 0 && visibleCount === 0 ? '' : 'none';
                }
            }

            statusFilter.addEventListener('change', filterAssignments);

            document.querySelectorAll('.delete-assignment-form').forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    const confirmed = window.confirm(
                        'Are you sure you want to delete this assignment? This action cannot be undone.'
                    );

                    if (!confirmed) {
                        event.preventDefault();
                    }
                });
            });
        });
    </script>

@endsection
