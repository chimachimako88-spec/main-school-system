@extends(request()->routeIs('accountant.*') ? 'layouts.accountant' : (request()->routeIs('teacher.*') ? 'layouts.teacher' : (request()->routeIs('parent.*') ? 'layouts.parent' : (request()->routeIs('student.*') ? 'layouts.student' : 'layouts.admin'))))

@section('title', 'Class Details')

@php
    $area = match (true) {
        request()->routeIs('accountant.*') => 'accountant',
        request()->routeIs('teacher.*') => 'teacher',
        request()->routeIs('student.*') => 'student',
        request()->routeIs('parent.*') => 'parent',
        default => 'admin',
    };

    $canManageClasses = in_array($area, ['admin', 'accountant'], true);

    $indexRoute = $area . '.classes.index';
    $editRoute = $area . '.classes.edit';
    $destroyRoute = $area . '.classes.destroy';

    $rawStatus = $schoolClass->status;
    $statusValue = $rawStatus instanceof \BackedEnum ? (string) $rawStatus->value : (string) $rawStatus;

    $statusLabel = $statusValue !== '' ? ucfirst(strtolower($statusValue)) : 'Unknown';

    $statusClass = match (strtolower($statusValue)) {
        'active' => 'status-active',
        'inactive' => 'status-inactive',
        default => 'status-other',
    };

    $teacher = $schoolClass->teacher;

    $teacherName = $teacher ? trim(($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? '')) : '';

    if ($teacherName === '' && $teacher) {
        $teacherName = $teacher->name ?? ($teacher->full_name ?? 'Teacher #' . $teacher->id);
    }

    $academicYear = $schoolClass->academicYear;

    $academicYearName = $academicYear
        ? $academicYear->name ??
            ($academicYear->academic_year ?? ($academicYear->year ?? 'Academic Year #' . $academicYear->id))
        : 'Not assigned';

    $admissions = $schoolClass->admissions;
    $assignments = $schoolClass->assignments;
    $attendances = $schoolClass->attendances;
    $exams = $schoolClass->exams;

    $admissionsCount = $admissions->count();
    $assignmentsCount = $assignments->count();
    $attendanceCount = $attendances->count();
    $examsCount = $exams->count();

    $teacherInitials = collect(explode(' ', $teacherName))
        ->filter()
        ->take(2)
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');

    $teacherInitials = $teacherInitials ?: '—';
@endphp

@section('content')
    <div class="class-details">
        <style>
            .class-details {
                --primary: #2563eb;
                --primary-dark: #1d4ed8;
                --text: #1f2937;
                --muted: #6b7280;
                --border: #e5e7eb;
                color: var(--text);
            }

            .class-details *,
            .class-details *::before,
            .class-details *::after {
                box-sizing: border-box;
            }

            .class-details .content {
                max-width: 1450px;
                margin: 0 auto;
                padding: 30px;
            }

            .class-details .page-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 18px;
                margin-bottom: 25px;
            }

            .class-details .header-left {
                display: flex;
                align-items: center;
                gap: 14px;
            }

            .class-details .back-btn,
            .class-details .action-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                color: #374151;
                background: #fff;
                border: 1px solid var(--border);
                border-radius: 8px;
                flex-shrink: 0;
            }

            .class-details .back-btn {
                width: 42px;
                height: 42px;
                font-size: 21px;
            }

            .class-details .page-header h1 {
                margin: 0 0 6px;
                font-size: 27px;
            }

            .class-details .page-header p {
                margin: 0;
                color: var(--muted);
                font-size: 14px;
            }

            .class-details .header-actions,
            .class-details .actions {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 8px;
            }

            .class-details .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
                padding: 11px 16px;
                border: 0;
                border-radius: 8px;
                text-decoration: none;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                white-space: nowrap;
            }

            .class-details .btn-primary {
                background: var(--primary);
                color: #fff;
            }

            .class-details .btn-primary:hover {
                background: var(--primary-dark);
            }

            .class-details .btn-light {
                background: #f3f4f6;
                color: #374151;
            }

            .class-details .btn-danger {
                background: #fee2e2;
                color: #b91c1c;
            }

            .class-details .class-hero {
                position: relative;
                overflow: hidden;
                margin-bottom: 22px;
                padding: 28px;
                border-radius: 14px;
                background: linear-gradient(135deg, #1d4ed8, #2563eb);
                color: #fff;
            }

            .class-details .hero-top {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 20px;
            }

            .class-details .class-icon {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 55px;
                height: 55px;
                margin-bottom: 15px;
                border-radius: 12px;
                background: rgba(255, 255, 255, .15);
                font-size: 26px;
            }

            .class-details .class-hero h2 {
                margin: 0 0 7px;
                font-size: 29px;
                overflow-wrap: anywhere;
            }

            .class-details .class-code {
                color: rgba(255, 255, 255, .82);
                font-size: 13px;
            }

            .class-details .status {
                display: inline-block;
                padding: 7px 13px;
                border-radius: 20px;
                font-size: 11px;
                font-weight: 700;
                white-space: nowrap;
            }

            .class-details .status-active {
                background: #dcfce7;
                color: #15803d;
            }

            .class-details .status-inactive {
                background: #fee2e2;
                color: #b91c1c;
            }

            .class-details .status-other {
                background: #f3f4f6;
                color: #374151;
            }

            .class-details .hero-details {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 20px;
                margin-top: 25px;
                padding-top: 20px;
                border-top: 1px solid rgba(255, 255, 255, .2);
            }

            .class-details .hero-detail span {
                display: block;
                margin-bottom: 6px;
                color: rgba(255, 255, 255, .75);
                font-size: 11px;
            }

            .class-details .hero-detail strong {
                font-size: 14px;
                overflow-wrap: anywhere;
            }

            .class-details .dashboard-grid {
                display: grid;
                grid-template-columns: minmax(0, 2fr) minmax(270px, 1fr);
                align-items: start;
                gap: 22px;
            }

            .class-details .card {
                margin-bottom: 22px;
                overflow: hidden;
                border: 1px solid var(--border);
                border-radius: 12px;
                background: #fff;
            }

            .class-details .card-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 12px;
                padding: 17px 20px;
                border-bottom: 1px solid var(--border);
            }

            .class-details .card-header h3 {
                margin: 0;
                font-size: 16px;
            }

            .class-details .card-header span {
                color: var(--muted);
                font-size: 12px;
            }

            .class-details .card-body {
                padding: 22px;
            }

            .class-details .info-grid,
            .class-details .summary-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
            }

            .class-details .info-box,
            .class-details .summary-box {
                min-width: 0;
                padding: 16px;
                border: 1px solid #edf0f4;
                border-radius: 9px;
                background: #f8fafc;
            }

            .class-details .info-label {
                margin-bottom: 7px;
                color: var(--muted);
                font-size: 11px;
                text-transform: uppercase;
            }

            .class-details .info-value {
                color: #111827;
                font-size: 14px;
                font-weight: 700;
                overflow-wrap: anywhere;
            }

            .class-details .description {
                margin: 0;
                color: #4b5563;
                font-size: 14px;
                line-height: 1.8;
                overflow-wrap: anywhere;
            }

            .class-details .summary-box span {
                display: block;
                margin-bottom: 7px;
                color: var(--muted);
                font-size: 11px;
            }

            .class-details .summary-box strong {
                color: #111827;
                font-size: 24px;
            }

            .class-details .teacher-box {
                display: flex;
                align-items: center;
                gap: 13px;
            }

            .class-details .teacher-avatar {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 46px;
                height: 46px;
                flex-shrink: 0;
                border-radius: 50%;
                background: #dbeafe;
                color: var(--primary);
                font-weight: 700;
            }

            .class-details .teacher-name {
                color: #111827;
                font-size: 14px;
                font-weight: 700;
                overflow-wrap: anywhere;
            }

            .class-details .teacher-role {
                margin-top: 4px;
                color: var(--muted);
                font-size: 11px;
            }

            .class-details .quick-list {
                display: flex;
                flex-direction: column;
                gap: 16px;
            }

            .class-details .quick-item {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 15px;
                padding-bottom: 14px;
                border-bottom: 1px solid #edf0f4;
            }

            .class-details .quick-item:last-child {
                padding-bottom: 0;
                border-bottom: 0;
            }

            .class-details .quick-item span {
                flex-shrink: 0;
                color: var(--muted);
                font-size: 12px;
            }

            .class-details .quick-item strong {
                color: #111827;
                font-size: 12px;
                text-align: right;
                overflow-wrap: anywhere;
            }

            .class-details .table-responsive {
                overflow-x: auto;
            }

            .class-details table {
                width: 100%;
                min-width: 600px;
                border-collapse: collapse;
            }

            .class-details th,
            .class-details td {
                padding: 14px 18px;
                border-bottom: 1px solid var(--border);
                text-align: left;
                vertical-align: middle;
                font-size: 13px;
            }

            .class-details th {
                background: #f9fafb;
                color: var(--muted);
                font-size: 10px;
                text-transform: uppercase;
            }

            .class-details tbody tr:last-child td {
                border-bottom: 0;
            }

            .class-details .empty {
                padding: 30px 20px;
                color: var(--muted);
                font-size: 13px;
                text-align: center;
            }

            .class-details .alert {
                margin-bottom: 18px;
                padding: 13px 16px;
                border-radius: 8px;
                font-size: 14px;
            }

            .class-details .alert-success {
                background: #dcfce7;
                color: #166534;
            }

            .class-details .alert-error {
                background: #fee2e2;
                color: #991b1b;
            }

            .class-details .delete-form {
                margin: 0;
            }

            .class-details .action-btn {
                width: 34px;
                height: 34px;
                cursor: pointer;
            }

            .class-details .action-btn:hover,
            .class-details .back-btn:hover {
                background: #f3f4f6;
            }

            @media (max-width: 1100px) {
                .class-details .dashboard-grid {
                    grid-template-columns: 1fr;
                }

                .class-details .hero-details {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 768px) {
                .class-details .content {
                    padding: 20px 15px;
                }

                .class-details .page-header {
                    align-items: flex-start;
                }

                .class-details .header-actions {
                    width: 100%;
                }

                .class-details .hero-top {
                    flex-wrap: wrap;
                }
            }

            @media (max-width: 500px) {

                .class-details .hero-details,
                .class-details .info-grid,
                .class-details .summary-grid {
                    grid-template-columns: 1fr;
                }

                .class-details .class-hero {
                    padding: 21px;
                }

                .class-details .class-hero h2 {
                    font-size: 23px;
                }

                .class-details .page-header h1 {
                    font-size: 23px;
                }

                .class-details .header-actions .btn {
                    flex: 1;
                }
            }
        </style>

        <main class="content">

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

            <div class="page-header">
                <div class="header-left">
                    <a href="{{ route($indexRoute) }}" class="back-btn" aria-label="Back to classes"
                        title="Back to classes">&larr;</a>

                    <div>
                        <h1>Class Details</h1>
                        <p>View class information and related academic records.</p>
                    </div>
                </div>

                @if ($canManageClasses)
                    <div class="header-actions">
                        <a href="{{ route($editRoute, $schoolClass) }}" class="btn btn-primary">
                            Edit Class
                        </a>

                        <a href="{{ route($indexRoute) }}" class="btn btn-light">
                            All Classes
                        </a>
                    </div>
                @endif
            </div>

            {{-- Class overview --}}
            <section class="class-hero">
                <div class="hero-top">
                    <div>
                        <div class="class-icon" aria-hidden="true">▤</div>

                        <h2>{{ $schoolClass->class_name }}</h2>

                        <div class="class-code">
                            Class Code: {{ $schoolClass->code ?: 'Not assigned' }}
                        </div>
                    </div>

                    <span class="status {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                <div class="hero-details">
                    <div class="hero-detail">
                        <span>Level</span>
                        <strong>{{ $schoolClass->level ?: 'Not specified' }}</strong>
                    </div>

                    <div class="hero-detail">
                        <span>Section</span>
                        <strong>
                            {{ filled($schoolClass->section) ? 'Section ' . $schoolClass->section : 'Not specified' }}
                        </strong>
                    </div>

                    <div class="hero-detail">
                        <span>Academic Year</span>
                        <strong>{{ $academicYearName }}</strong>
                    </div>

                    <div class="hero-detail">
                        <span>Classroom</span>
                        <strong>{{ $schoolClass->room ?: 'Not assigned' }}</strong>
                    </div>
                </div>
            </section>

            <div class="dashboard-grid">

                {{-- Main column --}}
                <div>
                    <section class="card">
                        <div class="card-header">
                            <h3>Class Information</h3>
                        </div>

                        <div class="card-body">
                            <div class="info-grid">
                                <div class="info-box">
                                    <div class="info-label">Class Name</div>
                                    <div class="info-value">
                                        {{ $schoolClass->class_name }}
                                    </div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Class Code</div>
                                    <div class="info-value">
                                        {{ $schoolClass->code ?: '—' }}
                                    </div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Level</div>
                                    <div class="info-value">
                                        {{ $schoolClass->level ?: '—' }}
                                    </div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Section</div>
                                    <div class="info-value">
                                        {{ $schoolClass->section ?: '—' }}
                                    </div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Class Teacher</div>
                                    <div class="info-value">
                                        {{ $teacherName ?: 'Not assigned' }}
                                    </div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Classroom</div>
                                    <div class="info-value">
                                        {{ $schoolClass->room ?: 'Not assigned' }}
                                    </div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Academic Year</div>
                                    <div class="info-value">
                                        {{ $academicYearName }}
                                    </div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Status</div>
                                    <div class="info-value">
                                        {{ $statusLabel }}
                                    </div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Class Capacity</div>
                                    <div class="info-value">
                                        {{ $schoolClass->capacity ?? 'Not specified' }}
                                    </div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Class ID</div>
                                    <div class="info-value">
                                        {{ $schoolClass->id }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="card">
                        <div class="card-header">
                            <h3>Class Description</h3>
                        </div>

                        <div class="card-body">
                            <p class="description">
                                {{ filled($schoolClass->description ?? null)
                                    ? $schoolClass->description
                                    : 'No class description has been added.' }}
                            </p>
                        </div>
                    </section>

                    {{-- Related admission records --}}
                    <section class="card">
                        <div class="card-header">
                            <h3>Class Admissions</h3>
                            <span>{{ $admissionsCount }} records</span>
                        </div>

                        @if ($admissions->isNotEmpty())
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Admission Record</th>
                                            <th>Student</th>
                                            <th>Admission Date</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($admissions as $admission)
                                            <tr>
                                                <td>
                                                    {{ $admission->admission_no ?? ($admission->admission_number ?? 'Record #' . $admission->id) }}
                                                </td>

                                                <td>
                                                    @if ($admission->student)
                                                        {{ trim(($admission->student->first_name ?? '') . ' ' . ($admission->student->last_name ?? '')) ?:
                                                            'Student #' . $admission->student->id }}
                                                    @else
                                                        —
                                                    @endif
                                                </td>

                                                <td>
                                                    {{ $admission->admission_date ?? ($admission->created_at?->format('d M Y') ?? '—') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty">
                                No admission records are linked to this class.
                            </div>
                        @endif
                    </section>

                    {{-- Related assignments --}}
                    <section class="card">
                        <div class="card-header">
                            <h3>Class Assignments</h3>
                            <span>{{ $assignmentsCount }} records</span>
                        </div>

                        @if ($assignments->isNotEmpty())
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Assignment</th>
                                            <th>Due Date</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($assignments as $assignment)
                                            <tr>
                                                <td>{{ $assignment->id }}</td>
                                                <td>
                                                    {{ $assignment->title ?? ($assignment->name ?? 'Assignment #' . $assignment->id) }}
                                                </td>
                                                <td>
                                                    {{ $assignment->due_date?->format('d M Y') ?? ($assignment->due_date ?? '—') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty">
                                No assignments are linked to this class.
                            </div>
                        @endif
                    </section>

                    {{-- Related exams --}}
                    <section class="card">
                        <div class="card-header">
                            <h3>Class Exams</h3>
                            <span>{{ $examsCount }} records</span>
                        </div>

                        @if ($exams->isNotEmpty())
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Exam</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($exams as $exam)
                                            <tr>
                                                <td>{{ $exam->id }}</td>
                                                <td>
                                                    {{ $exam->name ?? ($exam->title ?? 'Exam #' . $exam->id) }}
                                                </td>
                                                <td>
                                                    {{ $exam->exam_date?->format('d M Y') ?? ($exam->exam_date ?? '—') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty">
                                No exams are linked to this class.
                            </div>
                        @endif
                    </section>
                </div>

                {{-- Summary column --}}
                <aside>
                    <section class="card">
                        <div class="card-header">
                            <h3>Class Summary</h3>
                        </div>

                        <div class="card-body">
                            <div class="summary-grid">
                                <div class="summary-box">
                                    <span>Admissions</span>
                                    <strong>{{ $admissionsCount }}</strong>
                                </div>

                                <div class="summary-box">
                                    <span>Assignments</span>
                                    <strong>{{ $assignmentsCount }}</strong>
                                </div>

                                <div class="summary-box">
                                    <span>Attendance Sessions</span>
                                    <strong>{{ $attendanceCount }}</strong>
                                </div>

                                <div class="summary-box">
                                    <span>Exams</span>
                                    <strong>{{ $examsCount }}</strong>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="card">
                        <div class="card-header">
                            <h3>Class Teacher</h3>
                        </div>

                        <div class="card-body">
                            <div class="teacher-box">
                                <div class="teacher-avatar">
                                    {{ $teacherInitials }}
                                </div>

                                <div>
                                    <div class="teacher-name">
                                        {{ $teacherName ?: 'No teacher assigned' }}
                                    </div>

                                    <div class="teacher-role">
                                        Class Teacher
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="card">
                        <div class="card-header">
                            <h3>Quick Information</h3>
                        </div>

                        <div class="card-body">
                            <div class="quick-list">
                                <div class="quick-item">
                                    <span>Database ID</span>
                                    <strong>{{ $schoolClass->id }}</strong>
                                </div>

                                <div class="quick-item">
                                    <span>Class Code</span>
                                    <strong>{{ $schoolClass->code ?: 'Not assigned' }}</strong>
                                </div>

                                <div class="quick-item">
                                    <span>Capacity</span>
                                    <strong>{{ $schoolClass->capacity ?? 'Not specified' }}</strong>
                                </div>

                                <div class="quick-item">
                                    <span>Created Date</span>
                                    <strong>
                                        {{ $schoolClass->created_at?->format('d M Y') ?? '—' }}
                                    </strong>
                                </div>

                                <div class="quick-item">
                                    <span>Last Updated</span>
                                    <strong>
                                        {{ $schoolClass->updated_at?->format('d M Y') ?? '—' }}
                                    </strong>
                                </div>

                                <div class="quick-item">
                                    <span>Status</span>
                                    <strong>{{ $statusLabel }}</strong>
                                </div>
                            </div>
                        </div>
                    </section>

                    @if ($canManageClasses)
                        <section class="card">
                            <div class="card-header">
                                <h3>Class Actions</h3>
                            </div>

                            <div class="card-body">
                                <div class="actions">
                                    <a href="{{ route($editRoute, $schoolClass) }}" class="btn btn-primary">
                                        Edit Class
                                    </a>

                                    <form action="{{ route($destroyRoute, $schoolClass) }}" method="POST"
                                        class="delete-form"
                                        onsubmit="return confirm('Are you sure you want to delete this class?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger">
                                            Delete Class
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </section>
                    @endif
                </aside>
            </div>
        </main>
    </div>
@endsection
