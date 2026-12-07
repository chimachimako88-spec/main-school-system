@extends('layouts.admin')

@section('title', 'Class Timetables')

@section('content')

    <div class="timetable-admin-page">

        {{-- Page Header --}}
        <div class="page-header">
            <div class="header-content">
                <span class="page-subtitle">ACADEMIC MANAGEMENT</span>
                <h1>Class Timetables</h1>
                <p>Manage weekly lessons, subjects, teachers and classroom schedules.</p>
            </div>

            <a href="{{ route('admin.timetables.create') }}" class="add-lesson-btn">
                <i class="fas fa-plus"></i>
                Add New Lesson
            </a>
        </div>

        {{-- Notifications --}}
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Statistics --}}
        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <span>Total Lessons</span>
                    <h3>{{ $timetables->total() }}</h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-book-open"></i>
                </div>
                <div>
                    <span>Scheduled Subjects</span>
                    <h3>{{ $timetables->getCollection()->pluck('subject_id')->filter()->unique()->count() }}</h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div>
                    <span>Assigned Teachers</span>
                    <h3>{{ $timetables->getCollection()->pluck('teacher_id')->filter()->unique()->count() }}</h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-door-open"></i>
                </div>
                <div>
                    <span>Classrooms Used</span>
                    <h3>{{ $timetables->getCollection()->pluck('room')->filter()->unique()->count() }}</h3>
                </div>
            </div>

        </div>

        {{-- Timetable Table --}}
        <div class="content-card">

            <div class="table-heading">
                <div>
                    <h2>Weekly Lesson Schedule</h2>
                    <p>All scheduled lessons are displayed below.</p>
                </div>

                <div class="table-count">
                    {{ $timetables->total() }} lessons
                </div>
            </div>

            {{-- Search --}}
            <div class="table-toolbar">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="timetableSearch" placeholder="Search class, subject, teacher or room..."
                        autocomplete="off">
                </div>

                <div class="toolbar-info">
                    <i class="fas fa-info-circle"></i>
                    Search the current page
                </div>
            </div>

            <div class="table-responsive">
                <table class="timetable-table" id="timetableTable">

                    <thead>
                        <tr>
                            <th>mark</th>
                            <th>#</th>
                            <th>Class</th>
                            <th>Day</th>
                            <th>Lesson Time</th>
                            <th>Subject</th>
                            <th>Teacher</th>
                            <th>Room</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($timetables as $lesson)
                            <tr>
                                {{-- Number --}}
                                <td class="row-number">
                                    {{ $timetables->firstItem() + $loop->index }}
                                </td>

                                {{-- Class --}}
                                <td>
                                    <div class="class-info">
                                        <div class="class-icon">
                                            <i class="fas fa-school"></i>
                                        </div>

                                        <div>
                                            <strong>
                                                {{ $lesson->schoolClass?->class_name ?? 'Class not assigned' }}
                                            </strong>

                                            @if ($lesson->schoolClass?->section)
                                                <small>Section {{ $lesson->schoolClass->section }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- Day --}}
                                <td>
                                    <span class="day-badge">
                                        {{ ucfirst($lesson->day_of_week ?? 'Not specified') }}
                                    </span>
                                </td>

                                {{-- Time --}}
                                <td>
                                    <div class="time-info">
                                        <i class="fas fa-clock"></i>
                                        <span>
                                            {{ $lesson->start_time ? \Carbon\Carbon::parse($lesson->start_time)->format('h:i A') : '--:--' }}
                                            <small>to</small>
                                            {{ $lesson->end_time ? \Carbon\Carbon::parse($lesson->end_time)->format('h:i A') : '--:--' }}
                                        </span>
                                    </div>
                                </td>

                                {{-- Subject --}}
                                <td>
                                    <div class="subject-info">
                                        <strong>
                                            {{ $lesson->subject?->name ?? 'Not assigned' }}
                                        </strong>

                                        @if ($lesson->subject?->code)
                                            <small>{{ $lesson->subject->code }}</small>
                                        @endif
                                    </div>
                                </td>

                                {{-- Teacher --}}
                                <td>
                                    <div class="teacher-info">
                                        <div class="teacher-avatar">
                                            <i class="fas fa-user-tie"></i>
                                        </div>

                                        <span>
                                            {{ $lesson->teacher?->full_name ?? 'Not assigned' }}
                                        </span>
                                    </div>
                                </td>

                                {{-- Room --}}
                                <td>
                                    <span class="room-badge">
                                        <i class="fas fa-door-open"></i>
                                        {{ $lesson->room ?: 'Not assigned' }}
                                    </span>
                                </td>

                                {{-- Actions --}}
                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('admin.timetables.show', $lesson) }}" class="action-btn view-btn"
                                            title="View lesson">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.timetables.edit', $lesson) }}" class="action-btn edit-btn"
                                            title="Edit lesson">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form method="POST" action="{{ route('admin.timetables.destroy', $lesson) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this timetable lesson?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-btn delete-btn" title="Delete lesson">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <i class="fas fa-calendar-times"></i>
                                        </div>

                                        <h3>No timetable lessons found</h3>
                                        <p>You have not scheduled any lessons yet.</p>

                                        <a href="{{ route('admin.timetables.create') }}">
                                            <i class="fas fa-plus"></i>
                                            Create First Lesson
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noSearchResults" style="display:none;">
                            <td colspan="8">
                                <div class="empty-search">
                                    <i class="fas fa-search"></i>
                                    <p>No lessons match your search.</p>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($timetables->hasPages())
                <div class="pagination-wrapper">
                    <div class="pagination-info">
                        Showing
                        <strong>{{ $timetables->firstItem() ?? 0 }}</strong>
                        to
                        <strong>{{ $timetables->lastItem() ?? 0 }}</strong>
                        of
                        <strong>{{ $timetables->total() }}</strong>
                        lessons
                    </div>

                    <div class="pagination-links">
                        {{ $timetables->links() }}
                    </div>
                </div>
            @endif

        </div>

    </div>

    <style>
        .timetable-admin-page {
            padding: 28px;
            color: #1f2937;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-subtitle {
            display: block;
            margin-bottom: 7px;
            color: #2563eb;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .page-header h1 {
            margin: 0 0 7px;
            color: #111827;
            font-size: 26px;
            font-weight: 700;
        }

        .page-header p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .add-lesson-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 17px;
            color: #fff;
            background: #2563eb;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s ease;
        }

        .add-lesson-btn:hover {
            color: #fff;
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        /* Alerts */
        .alert {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 7px;
            font-size: 13px;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        /* Statistics */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
            padding: 19px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
        }

        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 46px;
            height: 46px;
            border-radius: 9px;
            font-size: 18px;
        }

        .stat-icon.blue {
            color: #2563eb;
            background: #eff6ff;
        }

        .stat-icon.green {
            color: #059669;
            background: #ecfdf5;
        }

        .stat-icon.purple {
            color: #7c3aed;
            background: #f5f3ff;
        }

        .stat-icon.orange {
            color: #d97706;
            background: #fffbeb;
        }

        .stat-card span {
            display: block;
            margin-bottom: 5px;
            color: #6b7280;
            font-size: 12px;
        }

        .stat-card h3 {
            margin: 0;
            color: #111827;
            font-size: 23px;
            font-weight: 700;
        }

        /* Main Card */
        .content-card {
            overflow: hidden;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 22px 23px;
            border-bottom: 1px solid #e5e7eb;
        }

        .table-heading h2 {
            margin: 0 0 5px;
            color: #111827;
            font-size: 17px;
            font-weight: 700;
        }

        .table-heading p {
            margin: 0;
            color: #6b7280;
            font-size: 12px;
        }

        .table-count {
            padding: 7px 12px;
            color: #1d4ed8;
            background: #eff6ff;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* Toolbar */
        .table-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 15px 23px;
            border-bottom: 1px solid #e5e7eb;
        }

        .search-box {
            position: relative;
            width: 100%;
            max-width: 420px;
        }

        .search-box i {
            position: absolute;
            top: 50%;
            left: 13px;
            color: #9ca3af;
            transform: translateY(-50%);
        }

        .search-box input {
            width: 100%;
            height: 40px;
            padding: 0 13px 0 38px;
            color: #374151;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
        }

        .search-box input:focus {
            background: #fff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
        }

        .toolbar-info {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #9ca3af;
            font-size: 11px;
            white-space: nowrap;
        }

        /* Table */
        .table-responsive {
            overflow-x: auto;
            width: 100%;
        }

        .timetable-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        .timetable-table th {
            padding: 14px 15px;
            color: #6b7280;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        .timetable-table td {
            padding: 14px 15px;
            border-bottom: 1px solid #f1f5f9;
            color: #374151;
            font-size: 12px;
            vertical-align: middle;
        }

        .timetable-table tbody tr:hover {
            background: #fafcff;
        }

        .timetable-table tbody tr:last-child td {
            border-bottom: none;
        }

        .row-number {
            color: #9ca3af !important;
            font-weight: 600;
        }

        /* Class */
        .class-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .class-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            color: #2563eb;
            background: #eff6ff;
            border-radius: 7px;
        }

        .class-info strong,
        .subject-info strong {
            display: block;
            color: #111827;
            font-size: 12px;
            font-weight: 650;
        }

        .class-info small,
        .subject-info small {
            display: block;
            margin-top: 4px;
            color: #9ca3af;
            font-size: 10px;
        }

        /* Day */
        .day-badge {
            display: inline-block;
            padding: 6px 10px;
            color: #1d4ed8;
            background: #eff6ff;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Time */
        .time-info {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #374151;
            white-space: nowrap;
        }

        .time-info i {
            color: #9ca3af;
        }

        .time-info small {
            color: #9ca3af;
        }

        /* Teacher */
        .teacher-info {
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .teacher-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            color: #7c3aed;
            background: #f5f3ff;
            border-radius: 50%;
        }

        /* Room */
        .room-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #4b5563;
            font-size: 11px;
        }

        .room-badge i {
            color: #9ca3af;
        }

        /* Actions */
        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action-buttons form {
            margin: 0;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 31px;
            height: 31px;
            border: 0;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .view-btn {
            color: #2563eb;
            background: #eff6ff;
        }

        .edit-btn {
            color: #d97706;
            background: #fffbeb;
        }

        .delete-btn {
            color: #dc2626;
            background: #fef2f2;
        }

        .view-btn:hover {
            color: #fff;
            background: #2563eb;
        }

        .edit-btn:hover {
            color: #fff;
            background: #d97706;
        }

        .delete-btn:hover {
            color: #fff;
            background: #dc2626;
        }

        /* Empty State */
        .empty-state {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            margin: 0 auto 15px;
            color: #9ca3af;
            background: #f3f4f6;
            border-radius: 50%;
            font-size: 23px;
        }

        .empty-state h3 {
            margin: 0 0 7px;
            color: #111827;
            font-size: 16px;
        }

        .empty-state p {
            margin: 0 0 18px;
            color: #9ca3af;
            font-size: 12px;
        }

        .empty-state a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 14px;
            color: #fff;
            background: #2563eb;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .empty-search {
            padding: 30px;
            color: #9ca3af;
            text-align: center;
        }

        .empty-search i {
            font-size: 22px;
        }

        .empty-search p {
            margin-bottom: 0;
            font-size: 12px;
        }

        /* Pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 17px 23px;
            border-top: 1px solid #e5e7eb;
        }

        .pagination-info {
            color: #6b7280;
            font-size: 11px;
        }

        .pagination-info strong {
            color: #374151;
        }

        .pagination-links nav {
            display: flex;
            justify-content: flex-end;
        }

        .pagination-links p {
            margin: 0;
        }

        /* Responsive */
        @media (max-width: 1000px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .timetable-admin-page {
                padding: 18px 12px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .add-lesson-btn {
                width: 100%;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                gap: 9px;
                padding: 13px 10px;
            }

            .stat-icon {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }

            .stat-card span {
                font-size: 10px;
            }

            .stat-card h3 {
                font-size: 19px;
            }

            .table-heading,
            .table-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .search-box {
                max-width: none;
            }

            .pagination-wrapper {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const searchInput = document.getElementById('timetableSearch');
            const timetableTable = document.getElementById('timetableTable');
            const noSearchResults = document.getElementById('noSearchResults');

            if (!searchInput || !timetableTable) {
                return;
            }

            const timetableRows = Array.from(
                timetableTable.querySelectorAll('tbody tr')
            ).filter(row => row.id !== 'noSearchResults');

            searchInput.addEventListener('input', function() {

                const searchTerm = this.value.trim().toLowerCase();
                let visibleRows = 0;

                timetableRows.forEach(function(row) {

                    const rowText = row.textContent.toLowerCase();
                    const matches = rowText.includes(searchTerm);

                    row.style.display = matches ? '' : 'none';

                    if (matches) {
                        visibleRows++;
                    }
                });

                if (noSearchResults) {
                    noSearchResults.style.display =
                        visibleRows === 0 && searchTerm !== '' ? '' : 'none';
                }
            });

        });
    </script>

@endsection
