@extends('layouts.admin')

@section('title', 'Attendance Records')


<style>
    .attendance-page {
        padding: 30px;
        color: #1f2937;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h2 {
        font-size: 22px;
    }

    .page-header p {
        color: #6b7280;
        font-size: 14px;
        margin-top: 5px;
    }

    .btn {
        border: none;
        cursor: pointer;
        padding: 11px 16px;
        border-radius: 7px;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-primary:hover {
        background: #1d4ed8;
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #d1d5db;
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
        border-radius: 10px;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .stat-info span {
        color: #6b7280;
        font-size: 13px;
    }

    .stat-info h3 {
        margin-top: 7px;
        font-size: 25px;
        color: #111827;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .green {
        background: #dcfce7;
        color: #16a34a;
    }

    .red {
        background: #fee2e2;
        color: #dc2626;
    }

    .orange {
        background: #ffedd5;
        color: #ea580c;
    }

    .filter-card,
    .table-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .filter-card {
        padding: 20px;
    }

    .filter-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .filters {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr auto;
        gap: 12px;
        align-items: end;
    }

    .form-group label {
        display: block;
        font-size: 12px;
        color: #4b5563;
        margin-bottom: 6px;
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        height: 42px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        padding: 0 12px;
        outline: none;
        background: white;
        font-size: 13px;
        color: #1f2937;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, .08);
    }

    .reset-btn {
        height: 42px;
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        padding: 0 15px;
        cursor: pointer;
    }

    .reset-btn:hover {
        background: #e5e7eb;
    }

    .table-card {
        overflow: hidden;
    }

    .table-header {
        padding: 18px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #e5e7eb;
    }

    .table-header h3 {
        font-size: 16px;
    }

    .record-count {
        font-size: 13px;
        color: #6b7280;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .attendance-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }

    .attendance-table th {
        background: #f9fafb;
        color: #6b7280;
        text-align: left;
        padding: 14px 18px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .3px;
        white-space: nowrap;
    }

    .attendance-table td {
        padding: 15px 18px;
        border-top: 1px solid #f0f1f3;
        font-size: 13px;
        vertical-align: middle;
    }

    .attendance-table tbody tr:hover {
        background: #f9fafb;
    }

    .student {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 170px;
    }

    .student-avatar {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #dbeafe;
        color: #2563eb;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 700;
        font-size: 12px;
    }

    .student-name {
        font-weight: 600;
        color: #111827;
    }

    .student-id {
        color: #9ca3af;
        font-size: 11px;
        margin-top: 3px;
    }

    .status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .status-present {
        background: #dcfce7;
        color: #15803d;
    }

    .status-present::before {
        background: #16a34a;
    }

    .status-absent {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-absent::before {
        background: #dc2626;
    }

    .status-late {
        background: #ffedd5;
        color: #c2410c;
    }

    .status-late::before {
        background: #ea580c;
    }

    .status-excused {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-excused::before {
        background: #2563eb;
    }

    .status-default {
        background: #f3f4f6;
        color: #374151;
    }

    .status-default::before {
        background: #6b7280;
    }

    .actions {
        display: flex;
        gap: 6px;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: 1px solid #e5e7eb;
        background: white;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        text-decoration: none;
    }

    .view-btn {
        color: #2563eb;
    }

    .edit-btn {
        color: #ca8a04;
    }

    .delete-btn {
        color: #dc2626;
    }

    .action-btn:hover {
        background: #f3f4f6;
    }

    .delete-form {
        display: inline;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #6b7280;
        font-size: 13px;
    }

    .empty-state h3 {
        color: #374151;
        margin-bottom: 6px;
    }

    .flash-success {
        background: #dcfce7;
        color: #166534;
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .flash-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .pagination {
        padding: 16px 20px;
        border-top: 1px solid #e5e7eb;
        overflow-x: auto;
    }

    .pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .pagination nav p {
        font-size: 13px;
        color: #6b7280;
    }

    .pagination nav div {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .pagination nav a,
    .pagination nav span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        padding: 7px 10px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        text-decoration: none;
        font-size: 12px;
    }

    @media (max-width: 1100px) {
        .stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .attendance-page {
            padding: 20px 15px;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .stats {
            grid-template-columns: 1fr;
        }

        .filters {
            grid-template-columns: 1fr;
        }

        .table-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>


@section('content')

    @php
        /*
         * These statistics are calculated from the current page's
         * collection because the controller currently paginates records.
         * They are not global totals.
         */
        $pageRecords = $attendanceRecords->getCollection();

        $presentCount = $pageRecords
            ->filter(
                fn($record) => strtolower(
                    $record->status instanceof \BackedEnum ? $record->status->value : (string) $record->status,
                ) === 'present',
            )
            ->count();

        $absentCount = $pageRecords
            ->filter(
                fn($record) => strtolower(
                    $record->status instanceof \BackedEnum ? $record->status->value : (string) $record->status,
                ) === 'absent',
            )
            ->count();

        $lateCount = $pageRecords
            ->filter(
                fn($record) => strtolower(
                    $record->status instanceof \BackedEnum ? $record->status->value : (string) $record->status,
                ) === 'late',
            )
            ->count();
    @endphp

    <main class="attendance-page">

        @if (session('success'))
            <div class="flash-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="flash-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="page-header">
            <div>
                <h2>Attendance Records</h2>
                <p>View and manage individual student attendance records.</p>
            </div>

            <a href="{{ route('admin.attendance-records.create') }}" class="btn btn-primary">
                + Create Attendance Record
            </a>
        </div>

        {{-- Statistics --}}
        <div class="stats">

            <div class="stat-card">
                <div class="stat-info">
                    <span>Total Records (This Page)</span>
                    <h3>{{ $pageRecords->count() }}</h3>
                </div>
                <div class="stat-icon blue">📋</div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span>Present (This Page)</span>
                    <h3>{{ $presentCount }}</h3>
                </div>
                <div class="stat-icon green">✓</div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span>Absent (This Page)</span>
                    <h3>{{ $absentCount }}</h3>
                </div>
                <div class="stat-icon red">✕</div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span>Late (This Page)</span>
                    <h3>{{ $lateCount }}</h3>
                </div>
                <div class="stat-icon orange">⏱</div>
            </div>

        </div>

        {{-- Filters --}}
        <div class="filter-card">
            <div class="filter-title">Filter Attendance Records</div>

            <div class="filters">

                <div class="form-group">
                    <label for="searchInput">Search Student</label>
                    <form action="{{ route('admin.attendance-records.index') }}" method="GET">
                        <input type="search" id="searchInput" name="search" value="{{ request('search') }}"
                            class="form-control" placeholder="Search student name or admission number...">
                    </form>
                </div>

                <div class="form-group">
                    <label for="classFilter">Class</label>
                    <select id="classFilter" class="form-control">
                        <option value="">All Classes</option>

                        @foreach ($pageRecords->map(fn($record) => $record->attendance?->schoolClass)->filter()->unique('id')->sortBy(fn($class) => $class->name ?? ($class->class_name ?? '')) as $schoolClass)
                            <option value="{{ $schoolClass->name ?? $schoolClass->class_name }}">
                                {{ $schoolClass->name ?? $schoolClass->class_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="dateFilter">Attendance Date</label>
                    <input type="date" id="dateFilter" class="form-control">
                </div>

                <div class="form-group">
                    <label for="statusFilter">Status</label>
                    <select id="statusFilter" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                        <option value="late">Late</option>
                        <option value="excused">Excused</option>
                    </select>
                </div>

                <button type="button" class="reset-btn" id="resetBtn">
                    Reset
                </button>

            </div>
        </div>

        {{-- Attendance table --}}
        <div class="table-card">

            <div class="table-header">
                <h3>Student Attendance</h3>

                <span class="record-count" id="recordCount">
                    {{ $attendanceRecords->total() }} total records
                </span>
            </div>

            <div class="table-wrapper">
                <table class="attendance-table">

                    <thead>
                        <tr>

                            <th>Class</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="attendanceTable">

                        @forelse ($attendanceRecords as $attendanceRecord)

                            @php
                                $student = $attendanceRecord->student;
                                $attendance = $attendanceRecord->attendance;

                                $studentName = trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''));

                                if ($studentName === '') {
                                    $studentName = 'Student not available';
                                }

                                $studentId = $student?->admission_no ?? 'Student #' . ($student?->id ?? 'N/A');

                                $schoolClass = $attendance?->schoolClass;

                                $className = $schoolClass?->name ?? ($schoolClass?->class_name ?? 'Not assigned');

                                $subjectName =
                                    $attendance?->subject?->name ??
                                    ($attendance?->subject?->subject_name ?? 'General Attendance');

                                $recordDate = $attendance?->attendance_date
                                    ? \Illuminate\Support\Carbon::parse($attendance->attendance_date)->format('Y-m-d')
                                    : '';

                                $statusValue = $attendanceRecord->status;

                                $status = strtolower(
                                    $statusValue instanceof \BackedEnum ? $statusValue->value : (string) $statusValue,
                                );

                                $statusClass = match ($status) {
                                    'present' => 'status-present',
                                    'absent' => 'status-absent',
                                    'late' => 'status-late',
                                    'excused' => 'status-excused',
                                    default => 'status-default',
                                };

                                $initials = strtoupper(
                                    substr($student?->first_name ?? 'S', 0, 1) .
                                        substr($student?->last_name ?? '', 0, 1),
                                );
                            @endphp

                            <tr data-name="{{ $studentName }}" data-id="{{ $studentId }}"
                                data-class="{{ $className }}" data-date="{{ $recordDate }}"
                                data-status="{{ $status }}">
                                <td>
                                    <div class="student">
                                        <div class="student-avatar">
                                            {{ $initials ?: 'S' }}
                                        </div>

                                        <div>
                                            <div class="student-name">
                                                {{ $studentName }}
                                            </div>

                                            <div class="student-id">
                                                {{ $studentId }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $className }}</td>

                                <td>{{ $subjectName }}</td>

                                <td>
                                    {{ $recordDate ? \Illuminate\Support\Carbon::parse($recordDate)->format('d M Y') : '—' }}
                                </td>

                                <td>
                                    <span class="status {{ $statusClass }}">
                                        {{ ucfirst($status ?: 'Unknown') }}
                                    </span>
                                </td>

                                <td>
                                    {{ $attendanceRecord->remarks ?: '—' }}
                                </td>

                                <td>
                                    <div class="actions">

                                        <a href="{{ route('admin.attendance-records.show', $attendanceRecord) }}"
                                            class="action-btn view-btn" title="View record"
                                            aria-label="View attendance record">
                                            👁
                                        </a>

                                        <a href="{{ route('admin.attendance-records.edit', $attendanceRecord) }}"
                                            class="action-btn edit-btn" title="Edit record"
                                            aria-label="Edit attendance record">
                                            ✎
                                        </a>

                                        <form action="{{ route('admin.attendance-records.destroy', $attendanceRecord) }}"
                                            method="POST" class="delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this attendance record?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-btn delete-btn" title="Delete record"
                                                aria-label="Delete attendance record">
                                                🗑
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <h3>No attendance records found</h3>
                                        <p>Create an attendance record to see it listed here.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

                <div class="empty-state" id="emptyState" style="display:none;">
                    <h3>No matching attendance records</h3>
                    <p>Try changing your search or filter options.</p>
                </div>
            </div>

            <div class="pagination">
                {{ $attendanceRecords->links() }}
            </div>

        </div>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const classFilter = document.getElementById('classFilter');
            const dateFilter = document.getElementById('dateFilter');
            const statusFilter = document.getElementById('statusFilter');
            const resetBtn = document.getElementById('resetBtn');

            const tableBody = document.getElementById('attendanceTable');
            const recordCount = document.getElementById('recordCount');
            const emptyState = document.getElementById('emptyState');

            function filterRecords() {
                const classValue = classFilter.value;
                const dateValue = dateFilter.value;
                const statusValue = statusFilter.value.toLowerCase();

                const rows = tableBody.querySelectorAll('tr[data-name]');
                let visible = 0;

                rows.forEach(function(row) {
                    const studentClass = row.dataset.class || '';
                    const date = row.dataset.date || '';
                    const status = (row.dataset.status || '').toLowerCase();

                    const matchesClass = !classValue || studentClass === classValue;

                    const matchesDate = !dateValue || date === dateValue;

                    const matchesStatus = !statusValue || status === statusValue;

                    const matches =
                        matchesClass &&
                        matchesDate &&
                        matchesStatus;

                    row.style.display = matches ? '' : 'none';

                    if (matches) {
                        visible++;
                    }
                });

                recordCount.textContent =
                    `Showing ${visible} of ${rows.length} records on this page`;

                emptyState.style.display =
                    rows.length > 0 && visible === 0 ? 'block' : 'none';
            }

            classFilter.addEventListener('change', filterRecords);
            dateFilter.addEventListener('change', filterRecords);
            statusFilter.addEventListener('change', filterRecords);

            resetBtn.addEventListener('click', function() {
                searchInput.value = '';
                classFilter.value = '';
                dateFilter.value = '';
                statusFilter.value = '';

                searchInput.form.requestSubmit();
            });

            filterRecords();
        });
    </script>

@endsection
