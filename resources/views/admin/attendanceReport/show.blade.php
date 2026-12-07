{{-- resources/views/admin/attendanceReport/show.blade.php --}}

@extends('layouts.admin')

@section('title', 'Attendance Report')

@section('content')
    @php
        /*
         * Variables from AttendanceReportController@show:
         *   $attendanceReport   (academicYear and schoolClass loaded)
         *   $attendanceSessions (attendance sessions inside the report period)
         *   $studentAttendance  (one summary array per student)
         *   $totalStudents, $totalPresent, $totalAbsent, $totalLate,
         *   $totalExcused, $attendanceRate
         */
        $term = $attendanceReport->term;

        if ($term instanceof \BackedEnum) {
            $termLabel = method_exists($term, 'label')
                ? $term->label()
                : \Illuminate\Support\Str::headline($term->value);
        } else {
            $termLabel = \Illuminate\Support\Str::headline((string) $term);
        }

        $academicYear = $attendanceReport->academicYear;
        $academicYearLabel =
            $academicYear?->name ??
            ($academicYear?->academic_year ?? ($academicYear?->year ?? 'Academic year unavailable'));

        $className = $attendanceReport->schoolClass?->class_name ?? 'Class unavailable';

        $startDate = $attendanceReport->start_date
            ? \Illuminate\Support\Carbon::parse($attendanceReport->start_date)
            : null;
        $endDate = $attendanceReport->end_date ? \Illuminate\Support\Carbon::parse($attendanceReport->end_date) : null;

        $totalSessions = $attendanceSessions->count();
        $totalMarked = $totalPresent + $totalAbsent + $totalLate + $totalExcused;

        $rateTone = fn($rate) => $rate >= 90 ? 'good' : ($rate >= 75 ? 'fair' : 'poor');

        $schoolName = config('app.name', 'School');
    @endphp

    <style>
        .ar-show {
            --as-primary: #2563eb;
            --as-primary-dark: #1d4ed8;
            --as-text: #1f2937;
            --as-heading: #111827;
            --as-muted: #6b7280;
            --as-label: #374151;
            --as-surface: #ffffff;
            --as-surface-alt: #f9fafb;
            --as-border: #e5e7eb;
            --as-border-strong: #d1d5db;

            width: 100%;
            margin: 0 auto;
            padding: 28px;
            color: var(--as-text);
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
        }

        .ar-show,
        .ar-show *,
        .ar-show *::before,
        .ar-show *::after {
            box-sizing: border-box;
        }

        .ar-show a {
            text-decoration: none;
        }

        /* Page header */
        .ar-show .page-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .ar-show .page-head h1 {
            margin: 0 0 6px;
            font-size: 27px;
            font-weight: 700;
            color: var(--as-heading);
        }

        .ar-show .page-head p {
            margin: 0;
            font-size: 14px;
            color: var(--as-muted);
        }

        .ar-show .head-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .ar-show .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 17px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .15s ease;
        }

        .ar-show .btn-back {
            background: #fff;
            border-color: var(--as-border-strong);
            color: var(--as-label);
        }

        .ar-show .btn-back:hover {
            background: var(--as-surface-alt);
        }

        .ar-show .btn-edit {
            background: var(--as-primary);
            color: #fff;
        }

        .ar-show .btn-edit:hover {
            background: var(--as-primary-dark);
        }

        .ar-show .btn-print {
            background: #111827;
            color: #fff;
        }

        .ar-show .btn-print:hover {
            background: #374151;
        }

        .ar-show .flash {
            margin-bottom: 20px;
            padding: 14px 16px;
            border-radius: 8px;
            background: #dcfce7;
            color: #166534;
            font-size: 14px;
        }

        /* Report card */
        .ar-show .report-card {
            overflow: hidden;
            background: var(--as-surface);
            border: 1px solid var(--as-border);
            border-radius: 12px;
            box-shadow: 0 1px 2px rgb(16 24 40 / 5%);
        }

        .ar-show .report-header {
            padding: 30px;
            border-bottom: 1px solid var(--as-border);
        }

        .ar-show .report-header-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
        }

        .ar-show .school-name {
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--as-primary);
        }

        .ar-show .report-header h2 {
            margin: 0 0 10px;
            font-size: 25px;
            font-weight: 700;
            color: var(--as-heading);
            overflow-wrap: anywhere;
        }

        .ar-show .report-meta {
            margin: 0 0 6px;
            font-size: 14px;
            line-height: 1.7;
            color: var(--as-muted);
        }

        .ar-show .report-meta strong {
            color: var(--as-label);
        }

        .ar-show .report-number {
            font-size: 13px;
            line-height: 1.6;
            color: var(--as-muted);
            text-align: right;
            white-space: nowrap;
        }

        .ar-show .report-number strong {
            color: var(--as-heading);
        }

        .ar-show .report-number .number {
            display: inline-block;
            margin: 4px 0 14px;
            font-size: 17px;
            font-weight: 700;
            color: var(--as-primary);
        }

        /* Summary */
        .ar-show .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            padding: 25px 30px;
            border-bottom: 1px solid var(--as-border);
            background: var(--as-surface-alt);
        }

        .ar-show .summary-card {
            padding: 18px;
            border: 1px solid var(--as-border);
            border-radius: 10px;
            background: #fff;
        }

        .ar-show .summary-card span {
            font-size: 12px;
            font-weight: 500;
            color: var(--as-muted);
        }

        .ar-show .summary-card h3 {
            margin: 7px 0 0;
            font-size: 24px;
            font-weight: 700;
            color: var(--as-heading);
        }

        .ar-show .summary-card.present h3 {
            color: #15803d;
        }

        .ar-show .summary-card.absent h3 {
            color: #b91c1c;
        }

        .ar-show .summary-card.late h3 {
            color: #b45309;
        }

        .ar-show .summary-card.excused h3 {
            color: #1d4ed8;
        }

        .ar-show .summary-card small {
            display: block;
            margin-top: 4px;
            font-size: 11px;
            color: #9ca3af;
        }

        /* Table */
        .ar-show .table-wrapper {
            padding: 30px;
            overflow-x: auto;
        }

        .ar-show .table-title {
            margin: 0 0 15px;
            font-size: 18px;
            font-weight: 700;
            color: var(--as-heading);
        }

        .ar-show table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        .ar-show th,
        .ar-show td {
            padding: 14px;
            border-bottom: 1px solid var(--as-border);
            text-align: left;
            font-size: 13px;
            vertical-align: middle;
        }

        .ar-show th {
            background: var(--as-surface-alt);
            color: var(--as-muted);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .ar-show tbody tr:last-child td {
            border-bottom: none;
        }

        .ar-show .num {
            text-align: center !important;
        }

        .ar-show .student-name {
            font-weight: 600;
            color: var(--as-heading);
        }

        .ar-show .rate {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 140px;
        }

        .ar-show .rate-bar {
            flex: 1;
            height: 7px;
            overflow: hidden;
            border-radius: 999px;
            background: #eef0f3;
        }

        .ar-show .rate-fill {
            display: block;
            height: 100%;
            border-radius: 999px;
        }

        .ar-show .rate-value {
            min-width: 46px;
            font-weight: 700;
            text-align: right;
        }

        .ar-show .good .rate-fill {
            background: #16a34a;
        }

        .ar-show .fair .rate-fill {
            background: #d97706;
        }

        .ar-show .poor .rate-fill {
            background: #dc2626;
        }

        .ar-show .good .rate-value {
            color: #15803d;
        }

        .ar-show .fair .rate-value {
            color: #b45309;
        }

        .ar-show .poor .rate-value {
            color: #b91c1c;
        }

        .ar-show .table-note {
            margin: 16px 0 0;
            font-size: 12px;
            line-height: 1.6;
            color: var(--as-muted);
        }

        .ar-show .empty-state {
            padding: 34px 15px;
            text-align: center;
            line-height: 1.7;
            color: var(--as-muted);
        }

        /* Notes and footer */
        .ar-show .notes-section {
            padding: 0 30px 25px;
        }

        .ar-show .notes-section h3 {
            margin: 0 0 10px;
            font-size: 16px;
            font-weight: 700;
            color: var(--as-heading);
        }

        .ar-show .notes-content {
            padding: 15px;
            border: 1px solid var(--as-border);
            border-radius: 8px;
            background: var(--as-surface-alt);
            color: #4b5563;
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .ar-show .report-footer {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 15px;
            padding: 25px 30px;
            border-top: 1px solid var(--as-border);
            font-size: 13px;
            color: var(--as-muted);
        }

        /* Responsive */
        @media (max-width: 900px) {
            .ar-show .summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {

            .ar-show .page-head,
            .ar-show .report-header-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .ar-show .report-number {
                text-align: left;
            }

            .ar-show .report-footer {
                flex-direction: column;
            }
        }

        @media (max-width: 500px) {
            .ar-show {
                padding: 16px 14px;
            }

            .ar-show .summary {
                grid-template-columns: 1fr;
                padding: 18px;
            }

            .ar-show .report-header,
            .ar-show .table-wrapper {
                padding: 20px;
            }

            .ar-show .notes-section {
                padding: 0 20px 20px;
            }

            .ar-show .head-actions {
                width: 100%;
            }

            .ar-show .head-actions .btn {
                flex: 1;
            }

            .ar-show .report-header h2 {
                font-size: 21px;
            }
        }

        /* Print: hide the admin layout and keep only the report */
        @media print {

            .navBar,
            .header,
            .no-print {
                display: none !important;
            }

            body {
                background: #fff;
            }

            .main {
                margin: 0 !important;
                padding: 0 !important;
            }

            .ar-show {
                padding: 0;
            }

            .ar-show .report-card {
                border: none;
                box-shadow: none;
            }

            .ar-show .report-header,
            .ar-show .summary,
            .ar-show .notes-section,
            .ar-show .report-footer {
                break-inside: avoid;
            }

            .ar-show tr {
                break-inside: avoid;
            }
        }
    </style>

    <div class="ar-show">

        {{-- Page header --}}
        <div class="page-head">
            <div>
                <h1>Attendance Report</h1>
                <p>View the details of this attendance report.</p>
            </div>

            <div class="head-actions no-print">
                <a href="{{ route('admin.attendanceReport.index') }}" class="btn btn-back">
                    <span aria-hidden="true">←</span> Back
                </a>

                <a href="{{ route('admin.attendanceReport.edit', $attendanceReport) }}" class="btn btn-edit">
                    Edit Report
                </a>

                <button type="button" class="btn btn-print" onclick="window.print()">Print Report</button>
            </div>
        </div>

        @if (session('success'))
            <div class="flash no-print" role="status">{{ session('success') }}</div>
        @endif

        <div class="report-card">

            {{-- Report details --}}
            <div class="report-header">
                <div class="report-header-top">

                    <div>
                        <div class="school-name">{{ $schoolName }}</div>

                        <h2>{{ $attendanceReport->report_title }}</h2>

                        <p class="report-meta">
                            {{ $className }}
                            &nbsp;&bull;&nbsp;
                            {{ $academicYearLabel }}
                            @if ($termLabel !== '')
                                &nbsp;&bull;&nbsp;
                                {{ $termLabel }}
                            @endif
                        </p>

                        <p class="report-meta">
                            <strong>Period:</strong>
                            @if ($startDate && $endDate)
                                {{ $startDate->format('d M Y') }} &ndash; {{ $endDate->format('d M Y') }}
                            @else
                                Not specified
                            @endif
                        </p>

                        <p class="report-meta">
                            <strong>Section:</strong>
                            {{ $attendanceReport->section ? 'Section ' . $attendanceReport->section : 'All Sections' }}
                        </p>
                    </div>

                    <div class="report-number">
                        <strong>Report ID</strong><br>
                        <span class="number">
                            #AR-{{ str_pad((string) $attendanceReport->id, 4, '0', STR_PAD_LEFT) }}
                        </span><br>

                        <strong>Academic Year</strong><br>
                        {{ $academicYearLabel }}
                    </div>

                </div>
            </div>

            {{-- Attendance summary --}}
            <div class="summary">
                <div class="summary-card">
                    <span>Total Students</span>
                    <h3>{{ number_format($totalStudents) }}</h3>
                    <small>{{ number_format($totalSessions) }}
                        {{ \Illuminate\Support\Str::plural('session', $totalSessions) }} in this period</small>
                </div>

                <div class="summary-card present">
                    <span>Total Present</span>
                    <h3>{{ number_format($totalPresent) }}</h3>
                </div>

                <div class="summary-card absent">
                    <span>Total Absent</span>
                    <h3>{{ number_format($totalAbsent) }}</h3>
                </div>

                <div class="summary-card late">
                    <span>Total Late</span>
                    <h3>{{ number_format($totalLate) }}</h3>
                </div>

                <div class="summary-card excused">
                    <span>Total Excused</span>
                    <h3>{{ number_format($totalExcused) }}</h3>
                </div>

                <div class="summary-card">
                    <span>Attendance Rate</span>
                    <h3>{{ number_format($attendanceRate, 1) }}%</h3>
                    <small>{{ number_format($totalMarked) }} attendance records</small>
                </div>
            </div>

            {{-- Student attendance table --}}
            <div class="table-wrapper">
                <h3 class="table-title">Student Attendance Summary</h3>

                <table>
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Student</th>
                            <th scope="col">Admission No.</th>
                            <th scope="col" class="num">Present</th>
                            <th scope="col" class="num">Absent</th>
                            <th scope="col" class="num">Late</th>
                            <th scope="col" class="num">Excused</th>
                            <th scope="col" class="num">Total</th>
                            <th scope="col">Attendance Rate</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($studentAttendance as $summary)
                            @php
                                $student = $summary['student'];
                                $studentName = trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''));
                                $rate = (float) $summary['rate'];
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="student-name">
                                    {{ $studentName ?: 'Student #' . ($student?->id ?? '—') }}
                                </td>

                                <td>
                                    {{ $student?->admission_no ?? ($student?->admission?->admission_number ?? ($student?->student_no ?? '—')) }}
                                </td>

                                <td class="num">{{ $summary['present'] }}</td>
                                <td class="num">{{ $summary['absent'] }}</td>
                                <td class="num">{{ $summary['late'] }}</td>
                                <td class="num">{{ $summary['excused'] }}</td>
                                <td class="num">{{ $summary['total'] }}</td>

                                <td>
                                    <div class="rate {{ $rateTone($rate) }}">
                                        <span class="rate-bar">
                                            <span class="rate-fill" style="width: {{ min(100, max(0, $rate)) }}%"></span>
                                        </span>
                                        <span class="rate-value">{{ number_format($rate, 1) }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state">
                                        No attendance records were found for this class, academic year and report
                                        period.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <p class="table-note">
                    Attendance rate = (Present + Late) ÷ all marked records. Excused and absent records count against
                    the rate. The figures are calculated from the attendance recorded today, so they update if
                    attendance is edited later.
                </p>
            </div>

            {{-- Notes --}}
            @if ($attendanceReport->notes)
                <div class="notes-section">
                    <h3>Report Notes</h3>
                    <div class="notes-content">{{ $attendanceReport->notes }}</div>
                </div>
            @endif

            {{-- Footer --}}
            <div class="report-footer">
                <span>
                    <strong>Report created:</strong>
                    {{ $attendanceReport->created_at?->format('d F Y, h:i A') ?? 'Not available' }}
                </span>

                <span>
                    <strong>Last updated:</strong>
                    {{ $attendanceReport->updated_at?->format('d F Y, h:i A') ?? 'Not available' }}
                </span>
            </div>

        </div>
    </div>
@endsection
