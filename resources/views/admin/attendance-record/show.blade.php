```blade
@extends('layouts.admin')

@section('title', 'Attendance Record Details')

<style>
    :root {
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
        --background: #f5f7fb;
        --white: #fff;
        --text: #1f2937;
        --muted: #6b7280;
        --border: #e5e7eb;
        --danger: #dc2626;
        --success: #15803d;
    }

    .attendance-page {
        padding: 24px;
        color: var(--text);
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .page-header h1 {
        margin: 0 0 6px;
        font-size: 26px;
        font-weight: 700;
    }

    .page-header p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
    }

    .header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .btn-primary {
        background: var(--primary);
        color: #fff;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
    }

    .btn-light {
        background: #fff;
        color: var(--text);
        border-color: var(--border);
    }

    .btn-light:hover {
        background: #f9fafb;
    }

    .btn-danger {
        background: var(--danger);
        color: #fff;
    }

    .btn-danger:hover {
        background: #b91c1c;
    }

    .details-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(260px, .8fr);
        gap: 22px;
        align-items: start;
    }

    .details-card {
        overflow: hidden;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .04);
    }

    .card-heading {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
    }

    .card-heading h2 {
        margin: 0 0 5px;
        font-size: 17px;
        font-weight: 700;
    }

    .card-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
    }

    .card-body {
        padding: 24px;
    }

    .detail-row {
        display: grid;
        grid-template-columns: minmax(130px, .7fr) minmax(0, 1.3fr);
        gap: 18px;
        padding: 16px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-row:first-child {
        padding-top: 0;
    }

    .detail-row:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .detail-label {
        color: var(--muted);
        font-size: 13px;
    }

    .detail-value {
        overflow-wrap: anywhere;
        color: var(--text);
        font-size: 14px;
        font-weight: 600;
    }

    .student-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        margin-bottom: 14px;
        border-radius: 16px;
        background: #dbeafe;
        color: var(--primary);
        font-size: 22px;
        font-weight: 700;
    }

    .student-name {
        margin: 0 0 5px;
        font-size: 19px;
        font-weight: 700;
    }

    .student-reference {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
    }

    .student-summary {
        padding-bottom: 22px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--border);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-badge::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-present {
        color: #166534;
        background: #dcfce7;
    }

    .status-absent {
        color: #991b1b;
        background: #fee2e2;
    }

    .status-late {
        color: #92400e;
        background: #fef3c7;
    }

    .status-excused {
        color: #1d4ed8;
        background: #dbeafe;
    }

    .status-unknown {
        color: #374151;
        background: #f3f4f6;
    }

    .remarks-box {
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: #f9fafb;
        color: #4b5563;
        font-size: 14px;
        line-height: 1.7;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .empty-value {
        color: #9ca3af;
        font-weight: 400;
        font-style: italic;
    }

    .card-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding: 18px 24px;
        background: #f9fafb;
        border-top: 1px solid var(--border);
    }

    .alert {
        margin-bottom: 20px;
        padding: 14px 16px;
        border-radius: 9px;
        font-size: 14px;
    }

    .alert-success {
        color: #166534;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    .alert-danger {
        color: #991b1b;
        background: #fef2f2;
        border: 1px solid #fecaca;
    }

    @media (max-width: 850px) {
        .details-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .attendance-page {
            padding: 16px;
        }

        .page-header h1 {
            font-size: 22px;
        }

        .header-actions {
            width: 100%;
        }

        .header-actions .btn {
            flex: 1;
        }

        .card-heading,
        .card-body {
            padding: 18px;
        }

        .detail-row {
            grid-template-columns: 1fr;
            gap: 6px;
        }

        .card-actions {
            padding: 16px 18px;
        }
    }
</style>


@section('content')
    @php
        $rawStatus =
            $attendanceRecord->status instanceof \BackedEnum
                ? $attendanceRecord->status->value
                : $attendanceRecord->status;

        $normalizedStatus = strtolower((string) $rawStatus);

        $statusClass = match ($normalizedStatus) {
            'present' => 'status-present',
            'absent' => 'status-absent',
            'late' => 'status-late',
            'excused' => 'status-excused',
            default => 'status-unknown',
        };

        $statusLabel = ucfirst($normalizedStatus ?: 'Unknown');

        $student = $attendanceRecord->student;
        $attendance = $attendanceRecord->attendance;

        $studentName = trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''));
        $studentReference = $student->student_no ?? ($student->admission_id ?? null);
    @endphp

    <main class="attendance-page">
        <div class="page-header">
            <div>
                <h1>Attendance Record Details</h1>
                <p>View the attendance session, student information, and recorded status.</p>
            </div>

            <div class="header-actions">
                <a href="{{ route('admin.attendance-records.index') }}" class="btn btn-light">
                    &larr; Back to Records
                </a>

                <a href="{{ route('admin.attendance-records.edit', $attendanceRecord) }}" class="btn btn-primary">
                    Edit Record
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="details-grid">
            {{-- Attendance record details --}}
            <section class="details-card">
                <div class="card-heading">
                    <h2>Attendance Information</h2>
                    <p>Details saved for this attendance record.</p>
                </div>

                <div class="card-body">
                    <div class="detail-row">
                        <div class="detail-label">Record ID</div>
                        <div class="detail-value">#{{ $attendanceRecord->id }}</div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Attendance Date</div>
                        <div class="detail-value">
                            {{ $attendance?->attendance_date?->format('d M Y') ?? 'Not available' }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Class</div>
                        <div class="detail-value">
                            {{ $attendance?->schoolClass?->class_name ?? 'Not specified' }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Subject</div>
                        <div class="detail-value">
                            {{ $attendance?->subject?->name ?? 'Not specified' }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Academic Year</div>
                        <div class="detail-value">
                            {{ $attendance?->academicYear?->name ?? 'Not specified' }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Attendance Status</div>
                        <div class="detail-value">
                            <span class="status-badge {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Remarks</div>
                        <div class="detail-value">
                            @if ($attendanceRecord->remarks)
                                <div class="remarks-box">{{ $attendanceRecord->remarks }}</div>
                            @else
                                <span class="empty-value">No remarks provided.</span>
                            @endif
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Created At</div>
                        <div class="detail-value">
                            {{ $attendanceRecord->created_at?->format('d M Y, h:i A') ?? 'Not available' }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Last Updated</div>
                        <div class="detail-value">
                            {{ $attendanceRecord->updated_at?->format('d M Y, h:i A') ?? 'Not available' }}
                        </div>
                    </div>
                </div>

                <div class="card-actions">
                    <a href="{{ route('admin.attendance-records.edit', $attendanceRecord) }}" class="btn btn-primary">
                        Edit Attendance
                    </a>

                    <form action="{{ route('admin.attendance-records.destroy', $attendanceRecord) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this attendance record? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Delete Record
                        </button>
                    </form>
                </div>
            </section>

            {{-- Student summary --}}
            <aside class="details-card">
                <div class="card-heading">
                    <h2>Student Information</h2>
                    <p>The student linked to this attendance record.</p>
                </div>

                <div class="card-body">
                    <div class="student-summary">
                        <div class="student-avatar">
                            @if ($studentName !== '')
                                {{ strtoupper(substr($student->first_name ?? 'S', 0, 1) . substr($student->last_name ?? '', 0, 1)) }}
                            @else
                                S
                            @endif
                        </div>

                        <h3 class="student-name">
                            {{ $studentName !== '' ? $studentName : 'Student not available' }}
                        </h3>

                        <p class="student-reference">
                            {{ $studentReference ? 'Student No.: ' . $studentReference : 'No student number available' }}
                        </p>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">First Name</div>
                        <div class="detail-value">
                            {{ $student?->first_name ?? 'Not available' }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Last Name</div>
                        <div class="detail-value">
                            {{ $student?->last_name ?? 'Not available' }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Student Number</div>
                        <div class="detail-value">
                            {{ $student?->student_no ?? 'Not available' }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Admission ID</div>
                        <div class="detail-value">
                            {{ $student?->admission_id ?? 'Not available' }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Student Email</div>
                        <div class="detail-value">
                            {{ $student?->email ?? 'Not available' }}
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </main>
@endsection
