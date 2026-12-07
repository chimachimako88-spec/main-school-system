@extends('layouts.admin')

@section('title', 'Attendance Management')
<link rel="stylesheet" href="https://cloudflare.com">


<style>
    .attendance-index {
        width: 100%;
        padding: 30px;
        color: #1f2937;
    }

    .attendance-index * {
        box-sizing: border-box;
    }

    .attendance-index .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .attendance-index .page-header h1 {
        font-size: 25px;
        margin: 0 0 5px;
    }

    .attendance-index .page-header p {
        color: #6b7280;
        font-size: 14px;
        margin: 0;
    }

    .attendance-index .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: none;
        padding: 11px 17px;
        border-radius: 7px;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
        white-space: nowrap;
    }

    .attendance-index .btn-primary {
        background: #4f46e5;
        color: #fff;
    }

    .attendance-index .btn-primary:hover {
        background: #4338ca;
    }

    .attendance-index .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .attendance-index .btn-danger {
        background: #dc2626;
        color: #fff;
    }

    .attendance-index .stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .attendance-index .stat-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 20px;
        min-width: 0;
    }

    .attendance-index .stat-icon {
        float: right;
        width: 42px;
        height: 42px;
        background: #eef2ff;
        color: #4f46e5;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .attendance-index .stat-label {
        display: block;
        color: #6b7280;
        font-size: 13px;
        padding-right: 35px;
    }

    .attendance-index .stat-card h3 {
        font-size: 27px;
        margin: 12px 0 0;
    }

    .attendance-index .stat-note {
        color: #9ca3af;
        font-size: 11px;
        margin-top: 7px;
    }

    .attendance-index .card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
    }

    .attendance-index .card-header {
        padding: 18px 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
    }

    .attendance-index .card-header h3 {
        font-size: 17px;
        margin: 0;
    }

    .attendance-index .filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .attendance-index .filters input,
    .attendance-index .filters select {
        min-width: 145px;
        max-width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        padding: 10px 12px;
        outline: none;
        background: #fff;
        color: #1f2937;
        font-size: 13px;
    }

    .attendance-index .filters input:focus,
    .attendance-index .filters select:focus {
        border-color: #4f46e5;
    }

    .attendance-index .table-container {
        overflow-x: auto;
    }

    .attendance-index table {
        width: 100%;
        border-collapse: collapse;
    }

    .attendance-index th,
    .attendance-index td {
        padding: 15px 18px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        font-size: 13px;
        vertical-align: middle;
    }

    .attendance-index th {
        background: #f9fafb;
        color: #6b7280;
        font-size: 11px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .attendance-index tbody tr:hover td {
        background: #fafafa;
    }

    .attendance-index .session-title {
        font-weight: 600;
        color: #111827;
    }

    .attendance-index .session-id {
        color: #6b7280;
        font-size: 11px;
        margin-top: 5px;
    }

    .attendance-index .class-name {
        color: #4f46e5;
        font-weight: 600;
    }

    .attendance-index .subject-name {
        color: #374151;
    }

    .attendance-index .badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        background: #eef2ff;
        color: #4338ca;
    }

    .attendance-index .actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .attendance-index .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 33px;
        height: 33px;
        border: none;
        border-radius: 6px;
        background: #f3f4f6;
        color: #374151;
        cursor: pointer;
        font-size: 15px;
        text-decoration: none;
    }

    .attendance-index .action-btn:hover {
        background: #e5e7eb;
    }

    .attendance-index .delete-form {
        display: inline-flex;
        margin: 0;
    }

    .attendance-index .delete-btn:hover {
        background: #fee2e2;
        color: #b91c1c;
    }

    .attendance-index .empty-state {
        padding: 35px 20px;
        text-align: center;
        color: #6b7280;
    }

    .attendance-index .empty-state strong {
        display: block;
        margin-bottom: 7px;
        color: #374151;
    }

    .attendance-index .alert {
        padding: 13px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .attendance-index .alert-success {
        background: #dcfce7;
        color: #166534;
    }

    .attendance-index .alert-error {
        background: #fee2e2;
        color: #991b1b;
    }

    .attendance-index .pagination-wrapper {
        padding: 18px 20px;
        border-top: 1px solid #e5e7eb;
    }

    .attendance-index .pagination-wrapper nav p {
        font-size: 12px;
        color: #6b7280;
    }

    .attendance-index .filter-note {
        color: #6b7280;
        font-size: 12px;
        padding: 12px 20px;
    }

    @media (max-width: 1100px) {
        .attendance-index .stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .attendance-index .card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .attendance-index .filters {
            width: 100%;
        }
    }

    @media (max-width: 700px) {
        .attendance-index {
            padding: 16px;
        }

        .attendance-index .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .attendance-index .stats {
            grid-template-columns: 1fr;
        }

        .attendance-index .filters {
            flex-direction: column;
        }

        .attendance-index .filters input,
        .attendance-index .filters select {
            width: 100%;
        }
    }
</style>


@section('content')

    @php
        $currentPageAttendances = $attendances->getCollection();

        $classesOnPage = $currentPageAttendances
            ->filter(fn($item) => $item->schoolClass)
            ->pluck('schoolClass.class_name')
            ->unique()
            ->sort()
            ->values();

        $subjectsOnPage = $currentPageAttendances
            ->filter(fn($item) => $item->subject)
            ->map(
                fn($item) => $item->subject->name ?? ($item->subject->subject_name ?? 'Subject #' . $item->subject->id),
            )
            ->unique()
            ->sort()
            ->values();
    @endphp

    <main class="attendance-index">

        <div class="page-header">
            <div>
                <h1>Attendance Management</h1>
                <p>View and manage attendance sessions for your school.</p>
            </div>

            <a href="{{ route('admin.attendances.create') }}" class="btn btn-primary">
                <span aria-hidden="true">+</span>
                Mark Attendance
            </a>
        </div>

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

        {{-- Summary of the sessions supplied by the controller --}}
        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-receipt"></i></div>
                <span class="stat-label">Total Attendance Sessions</span>
                <h3>{{ number_format($attendances->total()) }}</h3>
                <div class="stat-note">Across all pages</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true"><i class="fa-solid fa-user-clock"></i></div>
                <span class="stat-label">Sessions on This Page</span>
                <h3>{{ number_format($currentPageAttendances->count()) }}</h3>
                <div class="stat-note">Current page only</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true"><i class="fa-solid fa-chalkboard-user"></i></div>
                <span class="stat-label">Classes on This Page</span>
                <h3>{{ number_format($classesOnPage->count()) }}</h3>
                <div class="stat-note">Distinct classes represented</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" aria-hidden="true">
                    <i class="fa-solid fa-user-clock"></i>
                </div>
                <span class="stat-label">Subjects on This Page</span>
                <h3>{{ number_format($subjectsOnPage->count()) }}</h3>
                <div class="stat-note">Distinct subjects represented</div>
            </div>

        </section>

        <section class="card">

            <div class="card-header">
                <h3>Attendance Sessions</h3>

                <div class="filters">
                    <form action="{{ route('admin.attendances.index') }}" method="GET">
                        <input type="search" id="searchInput" name="search" value="{{ request('search') }}"
                            placeholder="Search all sessions..." aria-label="Search attendance sessions">
                    </form>

                    <select id="classFilter" aria-label="Filter by class">
                        <option value="all">All Classes</option>

                        @foreach ($classesOnPage as $className)
                            <option value="{{ $className }}">
                                {{ $className }}
                            </option>
                        @endforeach
                    </select>

                    <select id="subjectFilter" aria-label="Filter by subject">
                        <option value="all">All Subjects</option>

                        @foreach ($subjectsOnPage as $subjectName)
                            <option value="{{ $subjectName }}">
                                {{ $subjectName }}
                            </option>
                        @endforeach
                    </select>

                    <input type="date" id="dateFilter" aria-label="Filter by attendance date">
                </div>
            </div>

            <div class="filter-note">
                Search matches attendance sessions across all pages. Class, subject, and date filters refine this page.
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>

                            <th>Session</th>
                            <th>Academic Year</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Attendance Date</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="attendanceTable">

                        @forelse ($attendances as $attendance)
                            @php
                                $academicYear = $attendance->academicYear;

                                $academicYearLabel =
                                    $academicYear?->name ??
                                    ($academicYear?->academic_year ?? ($academicYear?->year ?? 'Unavailable'));

                                $className = $attendance->schoolClass?->class_name ?? 'Unavailable';

                                $subjectName = $attendance->subject
                                    ? $attendance->subject->name ??
                                        ($attendance->subject->subject_name ?? 'Subject #' . $attendance->subject->id)
                                    : 'General Attendance';

                                $attendanceDate = $attendance->attendance_date
                                    ? \Illuminate\Support\Carbon::parse($attendance->attendance_date)
                                    : null;
                            @endphp

                            <tr data-class="{{ $className }}" data-subject="{{ $subjectName }}"
                                data-date="{{ $attendanceDate?->format('Y-m-d') ?? '' }}">
                                <td>
                                    <div class="session-title">
                                        Attendance Session
                                    </div>

                                    <div class="session-id">
                                        ID: #{{ $attendance->id }}
                                    </div>
                                </td>

                                <td>{{ $academicYearLabel }}</td>

                                <td>
                                    <span class="class-name">
                                        {{ $className }}
                                    </span>
                                </td>

                                <td>
                                    <span class="subject-name">
                                        {{ $subjectName }}
                                    </span>
                                </td>

                                <td>
                                    {{ $attendanceDate?->format('d M Y') ?? '—' }}
                                </td>

                                <td>
                                    {{ $attendance->created_at?->format('d M Y') ?? '—' }}
                                </td>

                                <td>
                                    <div class="actions">

                                        <a href="{{ route('admin.attendances.show', $attendance) }}" class="action-btn"
                                            title="View attendance session" aria-label="View attendance session">
                                            <i class="fa-solid fa-eye"></i>

                                        </a>

                                        <a href="{{ route('admin.attendances.edit', $attendance) }}" class="action-btn"
                                            title="Edit attendance session" aria-label="Edit attendance session">
                                            <i class="fa-solid fa-pen"></i>

                                        </a>

                                        <form action="{{ route('admin.attendances.destroy', $attendance) }}" method="POST"
                                            class="delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this attendance session? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-btn delete-btn"
                                                title="Delete attendance session" aria-label="Delete attendance session">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="empty-state">
                                    <strong>No attendance sessions found</strong>
                                    Create an attendance session to get started.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noFilterResults" style="display: none;">
                            <td colspan="7" class="empty-state">
                                <strong>No matching sessions</strong>
                                Try changing your search or filter selections.
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <div class="pagination-wrapper">
                {{ $attendances->links() }}
            </div>

        </section>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const classFilter = document.getElementById('classFilter');
            const subjectFilter = document.getElementById('subjectFilter');
            const dateFilter = document.getElementById('dateFilter');
            const tableBody = document.getElementById('attendanceTable');
            const noResults = document.getElementById('noFilterResults');

            function filterAttendance() {
                const selectedClass = classFilter.value;
                const selectedSubject = subjectFilter.value;
                const selectedDate = dateFilter.value;

                const rows = tableBody.querySelectorAll(
                    'tr[data-class]'
                );

                let visibleCount = 0;

                rows.forEach(function(row) {
                    const matchesClass =
                        selectedClass === 'all' ||
                        row.dataset.class === selectedClass;

                    const matchesSubject =
                        selectedSubject === 'all' ||
                        row.dataset.subject === selectedSubject;

                    const matchesDate =
                        selectedDate === '' ||
                        row.dataset.date === selectedDate;

                    const visible =
                        matchesClass &&
                        matchesSubject &&
                        matchesDate;

                    row.style.display = visible ? '' : 'none';

                    if (visible) {
                        visibleCount++;
                    }
                });

                noResults.style.display =
                    rows.length > 0 && visibleCount === 0 ? '' : 'none';
            }

            classFilter.addEventListener('change', filterAttendance);
            subjectFilter.addEventListener('change', filterAttendance);
            dateFilter.addEventListener('change', filterAttendance);
        });
    </script>

@endsection
