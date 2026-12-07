@extends('layouts.admin')

@section('title', 'Class Details')
<link rel="stylesheet" href="https://cloudflare.com">



<style>
    .class-details {
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
        --text: #1f2937;
        --muted: #6b7280;
        --border: #e5e7eb;
        color: var(--text);
    }

    .class-details * {
        box-sizing: border-box;
    }

    .class-details .content {
        padding: 30px;
        max-width: 1450px;
        margin: 0 auto;
    }

    .class-details .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .class-details .header-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .class-details .back-btn {
        width: 42px;
        height: 42px;
        border: 1px solid var(--border);
        background: #fff;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: #374151;
        font-size: 20px;
        flex-shrink: 0;
    }

    .class-details .page-header h1 {
        font-size: 27px;
        margin: 0 0 6px;
    }

    .class-details .page-header p {
        color: var(--muted);
        font-size: 14px;
        margin: 0;
    }

    .class-details .header-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .class-details .btn {
        border: 0;
        padding: 11px 16px;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .class-details .btn-primary {
        background: var(--primary);
        color: white;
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
        background: linear-gradient(135deg, #1d4ed8, #2563eb);
        border-radius: 14px;
        color: white;
        padding: 28px;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
    }

    .class-details .hero-content {
        position: relative;
        z-index: 1;
    }

    .class-details .hero-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
    }

    .class-details .class-icon {
        width: 55px;
        height: 55px;
        background: rgba(255, 255, 255, .15);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 15px;
    }

    .class-details .class-hero h2 {
        font-size: 29px;
        margin: 0 0 7px;
    }

    .class-details .class-code {
        color: rgba(255, 255, 255, .8);
        font-size: 13px;
    }

    .class-details .status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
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
        color: rgba(255, 255, 255, .75);
        font-size: 11px;
        margin-bottom: 6px;
    }

    .class-details .hero-detail strong {
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .class-details .dashboard-grid {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(270px, 1fr);
        gap: 22px;
        align-items: start;
    }

    .class-details .card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .class-details .card-header {
        padding: 17px 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .class-details .card-header h3 {
        font-size: 16px;
        margin: 0;
    }

    .class-details .card-header span {
        color: var(--muted);
        font-size: 12px;
    }

    .class-details .card-body {
        padding: 22px;
    }

    .class-details .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .class-details .info-box {
        background: #f8fafc;
        border: 1px solid #edf0f4;
        padding: 16px;
        border-radius: 9px;
        min-width: 0;
    }

    .class-details .info-label {
        color: var(--muted);
        font-size: 11px;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .class-details .info-value {
        font-size: 14px;
        font-weight: 700;
        color: #111827;
        overflow-wrap: anywhere;
    }

    .class-details .description {
        color: #4b5563;
        line-height: 1.8;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .class-details .summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .class-details .summary-box {
        background: #f8fafc;
        border: 1px solid #edf0f4;
        padding: 17px;
        border-radius: 9px;
    }

    .class-details .summary-box span {
        display: block;
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 7px;
    }

    .class-details .summary-box strong {
        font-size: 22px;
        color: #111827;
    }

    .class-details .teacher-box {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .class-details .teacher-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #dbeafe;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        flex-shrink: 0;
    }

    .class-details .teacher-name {
        font-weight: 700;
        font-size: 14px;
        color: #111827;
    }

    .class-details .teacher-role {
        color: var(--muted);
        font-size: 11px;
        margin-top: 4px;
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
        border-bottom: 0;
        padding-bottom: 0;
    }

    .class-details .quick-item span {
        color: var(--muted);
        font-size: 12px;
        flex-shrink: 0;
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
        min-width: 650px;
        border-collapse: collapse;
    }

    .class-details th,
    .class-details td {
        padding: 14px 18px;
        text-align: left;
        border-bottom: 1px solid var(--border);
        font-size: 13px;
    }

    .class-details th {
        background: #f9fafb;
        color: var(--muted);
        font-size: 10px;
        text-transform: uppercase;
    }

    .class-details .student-name {
        font-weight: 600;
        color: #111827;
    }

    .class-details .badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .class-details .badge-active {
        background: #dcfce7;
        color: #15803d;
    }

    .class-details .badge-inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .class-details .badge-default {
        background: #f3f4f6;
        color: #374151;
    }

    .class-details .empty {
        padding: 30px 20px;
        text-align: center;
        color: var(--muted);
        font-size: 13px;
    }

    .class-details .alert {
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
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

    .class-details .capacity-progress {
        height: 9px;
        background: #e5e7eb;
        border-radius: 20px;
        overflow: hidden;
        margin-top: 12px;
    }

    .class-details .capacity-progress div {
        height: 100%;
        background: var(--primary);
        border-radius: 20px;
    }

    @media(max-width: 1100px) {
        .class-details .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .class-details .hero-details {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 768px) {
        .class-details .content {
            padding: 20px 15px;
        }

        .class-details .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .class-details .header-actions {
            width: 100%;
            flex-wrap: wrap;
        }

        .class-details .hero-details {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 500px) {
        .class-details .hero-top {
            flex-direction: column;
        }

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

        .class-details .header-actions .btn {
            flex: 1;
        }
    }
</style>

@section('content')
    <div class="class-details">
        <main class="content">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @php
                $rawStatus = $schoolClass->status;

                $statusValue = $rawStatus instanceof \BackedEnum ? $rawStatus->value : (string) $rawStatus;

                $statusLabel = ucfirst(strtolower($statusValue));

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

                $admissionsCount = $schoolClass->admissions->count();
                $assignmentsCount = $schoolClass->assignments->count();
                $attendanceCount = $schoolClass->attendances->count();
                $examsCount = $schoolClass->exams->count();

                $createdDate = $schoolClass->created_at;
                $updatedDate = $schoolClass->updated_at;
            @endphp

            <div class="page-header">
                <div class="header-left">
                    <a href="{{ route('admin.classes.index') }}" class="back-btn" aria-label="Back to classes">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>

                    <div>
                        <h1>Class Details</h1>
                        <p>View class information and related academic records.</p>
                    </div>
                </div>

                <div class="header-actions">
                    <a href="{{ route('admin.classes.edit', $schoolClass) }}" class="btn btn-primary">
                        Edit
                    </a>

                    <form action="{{ route('admin.classes.destroy', $schoolClass) }}" method="POST" class="delete-form"
                        onsubmit="return confirm('Are you sure you want to delete this class? Classes with related records cannot be deleted.');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            {{-- Class hero --}}
            <section class="class-hero">
                <div class="hero-content">
                    <div class="hero-top">
                        <div>


                            <h2>{{ $schoolClass->class_name }}</h2>

                            <div class="class-code">
                                Class Code: {{ $schoolClass->code ?: 'Not assigned' }}
                            </div>
                        </div>

                        <span
                            class="status
                        @if (strtolower($statusValue) === 'inactive') status-inactive
                        @elseif(strtolower($statusValue) !== 'active') status-other @endif">
                            {{ $statusLabel ?: 'Unknown' }}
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
                </div>
            </section>

            <div class="dashboard-grid">

                {{-- Left column --}}
                <div>
                    <section class="card">
                        <div class="card-header">
                            <h3>Class Information</h3>
                        </div>

                        <div class="card-body">
                            <div class="info-grid">
                                <div class="info-box">
                                    <div class="info-label">Class Name</div>
                                    <div class="info-value">{{ $schoolClass->class_name }}</div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Class Code</div>
                                    <div class="info-value">{{ $schoolClass->code ?: '—' }}</div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Level</div>
                                    <div class="info-value">{{ $schoolClass->level ?: '—' }}</div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Section</div>
                                    <div class="info-value">{{ $schoolClass->section ?: '—' }}</div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Class Teacher</div>
                                    <div class="info-value">
                                        {{ $teacherName !== '' ? $teacherName : 'Not assigned' }}
                                    </div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Classroom</div>
                                    <div class="info-value">{{ $schoolClass->room ?: 'Not assigned' }}</div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Academic Year</div>
                                    <div class="info-value">{{ $academicYearName }}</div>
                                </div>

                                <div class="info-box">
                                    <div class="info-label">Status</div>
                                    <div class="info-value">{{ $statusLabel ?: 'Unknown' }}</div>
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
                                @if (filled($schoolClass->description ?? null))
                                    {{ $schoolClass->description }}
                                @else
                                    No class description has been added.
                                @endif
                            </p>
                        </div>
                    </section>

                    {{-- Related records: admission records are not necessarily a
                     complete student roster. Display them as admissions. --}}
                    <section class="card">
                        <div class="card-header">
                            <h3>Class Admissions</h3>
                            <span>{{ $admissionsCount }} records</span>
                        </div>

                        @if ($schoolClass->admissions->isNotEmpty())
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
                                        @foreach ($schoolClass->admissions as $admission)
                                            <tr>
                                                <td>
                                                    {{ $admission->admission_no ?? ($admission->admission_number ?? 'Record #' . $admission->id) }}
                                                </td>
                                                <td>
                                                    @if (isset($admission->student))
                                                        {{ trim(($admission->student->first_name ?? '') . ' ' . ($admission->student->last_name ?? '')) ?: 'Student #' . $admission->student->id }}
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
                            <div class="empty">No admission records are linked to this class.</div>
                        @endif
                    </section>
                </div>

                {{-- Right column --}}
                <div>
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
                                    {{ $teacherName !== ''
                                        ? strtoupper(
                                            substr(
                                                collect(explode(' ', $teacherName))->filter()->map(fn($part) => substr($part, 0, 1))->take(2)->implode(''),
                                                0,
                                                2,
                                            ),
                                        )
                                        : '—' }}
                                </div>

                                <div>
                                    <div class="teacher-name">
                                        {{ $teacherName !== '' ? $teacherName : 'No teacher assigned' }}
                                    </div>
                                    <div class="teacher-role">Class Teacher</div>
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
                                    <span>Created Date</span>
                                    <strong>{{ $createdDate?->format('d M Y') ?? '—' }}</strong>
                                </div>

                                <div class="quick-item">
                                    <span>Last Updated</span>
                                    <strong>{{ $updatedDate?->format('d M Y') ?? '—' }}</strong>
                                </div>

                                <div class="quick-item">
                                    <span>Status</span>
                                    <strong>{{ $statusLabel ?: 'Unknown' }}</strong>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

            </div>
        </main>
    </div>
@endsection
