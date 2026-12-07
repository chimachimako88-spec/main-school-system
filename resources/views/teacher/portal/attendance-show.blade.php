@extends('layouts.teacher')

@section('title', 'Attendance Details')

@section('content')

    <style>
        .attendance-show {
            color: #1f2937;
            padding: 25px;
        }

        .attendance-show * {
            box-sizing: border-box;
        }

        .attendance-show .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .attendance-show .page-header h1 {
            font-size: 25px;
            font-weight: 700;
            margin: 0 0 7px;
        }

        .attendance-show .page-header p,
        .attendance-show .muted {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .attendance-show .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .attendance-show .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            padding: 11px 16px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            transition: .2s ease;
        }

        .attendance-show .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .attendance-show .btn-primary:hover {
            background: #1d4ed8;
            color: #fff;
        }

        .attendance-show .card,
        .attendance-show .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .attendance-show .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .attendance-show .card-header h3 {
            font-size: 17px;
            font-weight: 700;
            margin: 0;
        }

        .attendance-show .card-body {
            padding: 22px;
        }

        .attendance-show .session-details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .attendance-show .detail-item span {
            display: block;
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .attendance-show .detail-item strong {
            display: block;
            color: #1f2937;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .attendance-show .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .attendance-show table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        .attendance-show th,
        .attendance-show td {
            padding: 15px 18px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
        }

        .attendance-show th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .attendance-show tbody tr:hover {
            background: #f9fafb;
        }

        .attendance-show .student-name {
            color: #1f2937;
            font-weight: 600;
        }

        .attendance-show .student-number {
            display: block;
            color: #6b7280;
            font-size: 12px;
            margin-top: 5px;
        }

        .attendance-show .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .attendance-show .badge-present {
            background: #dcfce7;
            color: #166534;
        }

        .attendance-show .badge-absent {
            background: #fee2e2;
            color: #991b1b;
        }

        .attendance-show .badge-late {
            background: #fef3c7;
            color: #92400e;
        }

        .attendance-show .badge-excused {
            background: #e0e7ff;
            color: #3730a3;
        }

        .attendance-show .badge-default {
            background: #f3f4f6;
            color: #374151;
        }

        .attendance-show .empty-state {
            text-align: center;
            padding: 35px 15px;
            color: #6b7280;
            font-size: 13px;
        }

        .attendance-show .table-count {
            color: #6b7280;
            font-size: 12px;
            font-weight: 500;
        }

        @media (max-width: 1000px) {
            .attendance-show .session-details {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .attendance-show {
                padding: 15px;
            }

            .attendance-show .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .attendance-show .session-details {
                grid-template-columns: 1fr;
            }

            .attendance-show .card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .attendance-show .buttons {
                width: 100%;
            }

            .attendance-show .btn {
                width: 100%;
            }
        }
    </style>

    <main class="attendance-show">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h1>Attendance Details</h1>
                <p>View attendance session information and student records.</p>
            </div>

            <div class="buttons">
                <a href="{{ route('teacher.attendances.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Attendance
                </a>
            </div>
        </div>

        {{-- Attendance Session Information --}}
        <div class="card">
            <div class="card-header">
                <h3>Session Information</h3>

                <span class="muted">
                    Session #{{ $attendance->id }}
                </span>
            </div>

            <div class="card-body">
                <div class="session-details">

                    <div class="detail-item">
                        <span>Attendance Date</span>
                        <strong>
                            {{ $attendance->attendance_date->format('M j, Y') }}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span>Class</span>
                        <strong>
                            {{ $attendance->schoolClass?->class_name ?? '—' }}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span>Subject</span>
                        <strong>
                            {{ $attendance->subject?->name ?? '—' }}
                        </strong>
                    </div>

                </div>
            </div>
        </div>

        {{-- Student Attendance Records --}}
        <div class="card">

            <div class="card-header">
                <div>
                    <h3>Student Attendance Records</h3>

                    <p class="muted" style="margin-top: 5px;">
                        Attendance records for students in this session.
                    </p>
                </div>

                <span class="table-count">
                    {{ $attendance->records->count() }}
                    {{ Str::plural('student', $attendance->records->count()) }}
                </span>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($attendance->records as $record)
                            @php
                                $status = $record->status?->value ?? $record->status;

                                $status = strtolower((string) $status);

                                $statusLabels = [
                                    'present' => 'Present',
                                    'absent' => 'Absent',
                                    'late' => 'Late',
                                    'excused' => 'Excused',
                                ];

                                $statusClass = match ($status) {
                                    'present' => 'badge-present',
                                    'absent' => 'badge-absent',
                                    'late' => 'badge-late',
                                    'excused' => 'badge-excused',
                                    default => 'badge-default',
                                };
                            @endphp

                            <tr>
                                <td>
                                    <span class="student-name">
                                        {{ $record->student?->full_name ?? '—' }}
                                    </span>

                                    <small class="student-number">
                                        {{ $record->student?->student_no ?? 'No student number' }}
                                    </small>
                                </td>

                                <td>
                                    <span class="badge {{ $statusClass }}">
                                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $record->remarks ?: '—' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="empty-state">
                                    <i class="fas fa-clipboard-list"
                                        style="font-size: 25px; display: block; margin-bottom: 10px;"></i>

                                    No student attendance records were saved.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </main>

@endsection
