@extends('layouts.student')

@section('title', 'My Assignments')

@section('content')

    @php
        $hasFilters = $search !== '' || request()->filled('subject_id');

        $getStatus = function ($assignment) {
            $status = $assignment->status ?? null;

            if ($status instanceof \BackedEnum) {
                $status = $status->value;
            }

            $status = strtolower(trim((string) $status));

            if ($status !== '') {
                return $status;
            }

            if (!$assignment->due_date) {
                return 'pending';
            }

            return \Illuminate\Support\Carbon::parse($assignment->due_date)->isPast() ? 'closed' : 'active';
        };

        $pageAssignments = $assignments->getCollection();
        $activeCount = $pageAssignments->filter(fn($assignment) => $getStatus($assignment) === 'active')->count();
        $pendingCount = $pageAssignments->filter(fn($assignment) => $getStatus($assignment) === 'pending')->count();
        $closedCount = $pageAssignments->filter(fn($assignment) => $getStatus($assignment) === 'closed')->count();
    @endphp

    <style>
        .assignments-page,
        .assignments-page * {
            box-sizing: border-box;
        }

        .assignments-page {
            width: 100%;
            min-width: 0;
            padding: 30px;
            color: #1f2937;
        }

        .assignments-page a {
            text-decoration: none;
        }

        .assignments-page .page-heading {
            margin-bottom: 25px;
        }

        .assignments-page .page-heading h1 {
            margin: 0 0 6px;
            color: #111827;
            font-size: 25px;
            font-weight: 700;
        }

        .assignments-page .page-heading p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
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

        /* Stats */
        .assignments-page .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .assignments-page .stat-card {
            min-width: 0;
            padding: 20px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .assignments-page .stat-icon {
            float: right;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 8px;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 19px;
        }

        .assignments-page .stat-label {
            display: block;
            color: #6b7280;
            font-size: 13px;
        }

        .assignments-page .stat-card h3 {
            margin: 10px 0 0;
            color: #111827;
            font-size: 27px;
            font-weight: 700;
        }

        .assignments-page .stat-note {
            display: block;
            margin-top: 6px;
            color: #9ca3af;
            font-size: 11px;
        }

        /* Card */
        .assignments-page .card {
            overflow: hidden;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .assignments-page .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .assignments-page .card-header h3 {
            margin: 0;
            color: #111827;
            font-size: 17px;
            font-weight: 700;
        }

        /* Filters (submitted to the controller) */
        .assignments-page .filters {
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 12px;
            padding: 16px 20px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        .assignments-page .form-control {
            width: 100%;
            min-width: 0;
            min-height: 39px;
            padding: 9px 12px;
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            outline: none;
            color: #374151;
            font-family: inherit;
            font-size: 13px;
        }

        .assignments-page .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgb(79 70 229 / 10%);
        }

        .assignments-page .filter-actions {
            display: flex;
            gap: 8px;
        }

        .assignments-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 39px;
            padding: 0 16px;
            border-radius: 6px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
        }

        .assignments-page .btn-primary {
            background: #4f46e5;
            border: 1px solid #4f46e5;
            color: #fff;
        }

        .assignments-page .btn-primary:hover {
            background: #4338ca;
        }

        .assignments-page .btn-outline {
            background: #fff;
            border: 1px solid #d1d5db;
            color: #374151;
        }

        .assignments-page .btn-outline:hover {
            background: #f3f4f6;
        }

        /* Table */
        .assignments-page .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .assignments-page table {
            width: 100%;
            border-collapse: collapse;
        }

        .assignments-page th,
        .assignments-page td {
            padding: 15px 18px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 14px;
            white-space: nowrap;
        }

        .assignments-page th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        .assignments-page tbody tr:hover td {
            background: #fafafa;
        }

        .assignments-page tbody tr:last-child td {
            border-bottom: none;
        }

        .assignments-page .assignment-title {
            min-width: 180px;
            color: #111827;
            font-weight: 600;
            white-space: normal;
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

        .assignments-page .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background: #f9fafb;
            color: #374151;
            font-size: 16px;
            transition: background .2s, color .2s;
        }

        .assignments-page .action-btn:hover {
            background: #eef2ff;
            color: #4f46e5;
        }

        .assignments-page .empty-state {
            padding: 44px 20px;
            color: #6b7280;
            text-align: center;
            white-space: normal;
        }

        .assignments-page .empty-state strong {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-size: 16px;
        }

        .assignments-page .empty-state .btn {
            margin-top: 14px;
        }

        /* Pagination */
        .assignments-page .pagination {
            padding: 18px 20px;
            border-top: 1px solid #e5e7eb;
        }

        .assignments-page .pagination nav p {
            color: #6b7280;
            font-size: 13px;
        }

        .assignments-page .pagination svg {
            width: 18px;
            height: 18px;
        }

        .assignments-page .pagination nav>div:first-child {
            margin-bottom: 10px;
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

            .assignments-page .stats,
            .assignments-page .filters {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .assignments-page .filter-actions .btn {
                flex: 1;
            }
        }
    </style>

    <div class="assignments-page">

        <div class="page-heading">
            <h1>My Assignments</h1>
            <p>
                View your assignments, subjects, deadlines and current status.
                @if ($schoolClass)
                    Class: <strong>{{ $schoolClass->class_name ?? ($schoolClass->name ?? '—') }}</strong>
                @endif
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true">📋</div>
                <span class="stat-label">Total Assignments</span>
                <h3>{{ number_format($assignments->total()) }}</h3>
                @if ($hasFilters)
                    <span class="stat-note">Matching your filters</span>
                @endif
            </div>

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true">📚</div>
                <span class="stat-label">Active</span>
                <h3>{{ number_format($activeCount) }}</h3>
                <span class="stat-note">Assignments on this page</span>
            </div>

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true">⏳</div>
                <span class="stat-label">Pending</span>
                <h3>{{ number_format($pendingCount) }}</h3>
                <span class="stat-note">Assignments on this page</span>
            </div>

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true">✅</div>
                <span class="stat-label">Closed</span>
                <h3>{{ number_format($closedCount) }}</h3>
                <span class="stat-note">Assignments on this page</span>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>My Assignment List</h3>
            </div>

            {{-- Search and filters are handled by StudentPortalController@assignments --}}
            <form action="{{ route('student.assignments.index') }}" method="GET" class="filters" role="search">

                <input type="search" name="search" class="form-control"
                    placeholder="Search title, instructions, subject or teacher..." value="{{ $search }}"
                    aria-label="Search assignments">

                <select name="subject_id" class="form-control" aria-label="Filter by subject">
                    <option value="">All subjects</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected((string) request('subject_id') === (string) $subject->id)>
                            {{ $subject->name ?? ($subject->subject_name ?? 'Subject #' . $subject->id) }}
                        </option>
                    @endforeach
                </select>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Apply</button>
                    <a href="{{ route('student.assignments.index') }}" class="btn btn-outline">Reset</a>
                </div>

            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Assignment</th>
                            <th scope="col">Subject</th>
                            <th scope="col">Teacher</th>
                            <th scope="col">Assigned</th>
                            <th scope="col">Due Date</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($assignments as $assignment)
                            @php
                                $statusValue = $getStatus($assignment);

                                $badgeClass = match ($statusValue) {
                                    'active' => 'badge-active',
                                    'pending' => 'badge-pending',
                                    'closed' => 'badge-closed',
                                    default => 'badge-default',
                                };
                            @endphp

                            <tr>
                                <td class="assignment-title">
                                    {{ $assignment->title ?? 'Untitled Assignment' }}
                                </td>

                                <td class="subject">
                                    {{ $assignment->subject?->name ?? ($assignment->subject?->subject_name ?? '—') }}
                                </td>

                                <td>{{ $assignment->teacher?->full_name ?? '—' }}</td>

                                <td>
                                    {{ $assignment->assigned_date ? \Illuminate\Support\Carbon::parse($assignment->assigned_date)->format('d M Y') : '—' }}
                                </td>

                                <td>
                                    {{ $assignment->due_date ? \Illuminate\Support\Carbon::parse($assignment->due_date)->format('d M Y') : '—' }}
                                </td>

                                <td>
                                    <span class="badge {{ $badgeClass }}">
                                        {{ \Illuminate\Support\Str::headline($statusValue) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('student.assignments.show', $assignment) }}" class="action-btn"
                                        title="View assignment"
                                        aria-label="View {{ $assignment->title ?? 'assignment' }}">👁</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-state">
                                    @if ($hasFilters)
                                        <strong>No matching assignments</strong>
                                        No assignments match your current search or filters.
                                        <br>
                                        <a href="{{ route('student.assignments.index') }}" class="btn btn-outline">Clear
                                            filters</a>
                                    @else
                                        <strong>No assignments available</strong>
                                        Your assignments will appear here when they are assigned to your class.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($assignments->hasPages())
                <div class="pagination">
                    {{ $assignments->links() }}
                </div>
            @endif
        </div>
    </div>

@endsection
