@extends('layouts.student')

@section('title', 'My Report Card')

@section('content')

    @php
        $reportCard = $record ?? ($reportCard ?? null);

        abort_unless($reportCard, 404);

        $student = $reportCard->student;
        $schoolClass = $reportCard->schoolClass;
        $academicYear = $reportCard->academicYear;
        $teacher = $reportCard->teacher;

        $studentName = trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''));

        $photo = $student?->photo ?? ($student?->profile_photo ?? $student?->avatar);

        $photoUrl = $photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($photo) : null;

        $term =
            $reportCard->term instanceof \BackedEnum
                ? $reportCard->term->label() ?? $reportCard->term->value
                : $reportCard->term ?? '—';

        $conduct =
            $reportCard->conduct instanceof \BackedEnum
                ? $reportCard->conduct->label() ?? $reportCard->conduct->value
                : $reportCard->conduct ?? '—';

        $results = $reportCard->subjectResults ?? collect();

        $totalScore = 0;
        $resultCount = 0;

        foreach ($results as $result) {
            $score = $result->total_score ?? ($result->total ?? ($result->score ?? null));

            if (is_numeric($score)) {
                $totalScore += (float) $score;
                $resultCount++;
            }
        }

        $averageScore = $resultCount > 0 ? $totalScore / $resultCount : null;

        $attendancePercentage = $reportCard->attendance_percentage;

        $backUrl = $backUrl ?? route('student.report-cards.index');
    @endphp

    <section class="student-report-card">

        {{-- PAGE HEADER --}}
        <div class="report-page-header">
            <div>
                <a href="{{ $backUrl }}" class="back-link">
                    <i class="fas fa-arrow-left"></i>
                    Back to Report Cards
                </a>

                <h1>Academic Report Card</h1>

                <p>
                    View your academic performance and subject results.
                </p>
            </div>

            <button type="button" class="print-button" onclick="window.print()">
                <i class="fas fa-print"></i>
                Print Report Card
            </button>
        </div>

        {{-- REPORT CARD DOCUMENT --}}
        <div class="report-document">

            {{-- SCHOOL HEADER --}}
            <div class="school-heading">
                <div class="school-logo">
                    <i class="fas fa-graduation-cap"></i>
                </div>

                <div>
                    <h2>BANG HS</h2>
                    <p>STUDENT ACADEMIC REPORT</p>
                    <span>Official School Report Card</span>
                </div>
            </div>

            <div class="report-divider"></div>

            {{-- REPORT TITLE --}}
            <div class="report-title">
                <h3>STUDENT REPORT CARD</h3>
                <p>
                    {{ $academicYear?->name ?? 'Academic Year' }}
                    &nbsp; | &nbsp;
                    {{ ucfirst(str_replace('_', ' ', (string) $term)) }}
                </p>
            </div>

            {{-- STUDENT INFORMATION --}}
            <div class="section-heading">
                <i class="fas fa-user-graduate"></i>
                Student Information
            </div>

            <div class="student-information">

                <div class="student-photo">
                    @if ($photoUrl)
                        <img src="{{ $photoUrl }}" alt="Student photograph">
                    @else
                        <div class="photo-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif
                </div>

                <div class="student-info-grid">

                    <div class="info-item">
                        <span>Student Name</span>
                        <strong>{{ $studentName ?: '—' }}</strong>
                    </div>

                    <div class="info-item">
                        <span>Student Number</span>
                        <strong>
                            {{ $student?->student_no ?? ($student?->admission_id ?? '—') }}
                        </strong>
                    </div>

                    <div class="info-item">
                        <span>Class</span>
                        <strong>{{ $schoolClass?->class_name ?? '—' }}</strong>
                    </div>

                    <div class="info-item">
                        <span>Section</span>
                        <strong>{{ $schoolClass?->section ?? '—' }}</strong>
                    </div>

                    <div class="info-item">
                        <span>Academic Year</span>
                        <strong>{{ $academicYear?->name ?? '—' }}</strong>
                    </div>

                    <div class="info-item">
                        <span>Term</span>
                        <strong>{{ ucfirst(str_replace('_', ' ', (string) $term)) }}</strong>
                    </div>

                    <div class="info-item">
                        <span>Class Teacher</span>
                        <strong>
                            {{ $teacher ? trim(($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? '')) : '—' }}
                        </strong>
                    </div>

                </div>
            </div>

            {{-- PERFORMANCE SUMMARY --}}
            <div class="section-heading">
                <i class="fas fa-chart-bar"></i>
                Academic Performance
            </div>

            <div class="performance-summary">

                <div class="summary-card">
                    <span>Total Subjects</span>
                    <strong>{{ $results->count() }}</strong>
                </div>

                <div class="summary-card">
                    <span>Total Score</span>
                    <strong>
                        {{ $resultCount > 0 ? number_format($totalScore, 2) : '—' }}
                    </strong>
                </div>

                <div class="summary-card">
                    <span>Average Score</span>
                    <strong>
                        {{ $averageScore !== null ? number_format($averageScore, 2) . '%' : '—' }}
                    </strong>
                </div>

                <div class="summary-card">
                    <span>Attendance</span>
                    <strong>
                        @if ($reportCard->days_total !== null && $reportCard->days_total > 0)
                            {{ number_format(($reportCard->days_present / $reportCard->days_total) * 100, 1) }}%
                        @else
                            —
                        @endif
                    </strong>
                </div>

            </div>

            {{-- SUBJECT RESULTS --}}
            <div class="section-heading">
                <i class="fas fa-book"></i>
                Subject Results
            </div>

            <div class="results-table-wrapper">
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject</th>
                            <th>Assessment</th>
                            <th>Score</th>
                            <th>Grade</th>
                            <th>Remark</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($results as $index => $result)
                            @php
                                $subjectName =
                                    $result->subject?->name ?? ($result->subject?->subject_name ?? 'Subject');

                                $examName = $result->exam?->name ?? ($result->exam?->title ?? '—');

                                $score = $result->total_score ?? ($result->total ?? ($result->score ?? null));

                                $grade =
                                    $result->grade?->label() ??
                                    (is_string($result->grade) ? $result->grade : $result->grade?->value ?? '—');

                                $remark = $result->remark ?? ($result->remarks ?? '—');
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>{{ $subjectName }}</strong>
                                </td>

                                <td>{{ $examName }}</td>

                                <td>
                                    {{ is_numeric($score) ? number_format((float) $score, 2) : '—' }}
                                </td>

                                <td>
                                    <span class="grade-badge">
                                        {{ $grade }}
                                    </span>
                                </td>

                                <td>{{ $remark }}</td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty-results">
                                    <i class="fas fa-info-circle"></i>
                                    No published subject results are available
                                    for this report card.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ATTENDANCE --}}
            <div class="section-heading">
                <i class="fas fa-calendar-check"></i>
                Attendance Record
            </div>

            <div class="attendance-grid">

                <div>
                    <span>Days Present</span>
                    <strong>{{ $reportCard->days_present ?? '—' }}</strong>
                </div>

                <div>
                    <span>Total School Days</span>
                    <strong>{{ $reportCard->days_total ?? '—' }}</strong>
                </div>

                <div>
                    <span>Attendance Percentage</span>
                    <strong>
                        @if ($reportCard->days_total !== null && $reportCard->days_total > 0)
                            {{ number_format(($reportCard->days_present / $reportCard->days_total) * 100, 1) }}%
                        @else
                            —
                        @endif
                    </strong>
                </div>

                <div>
                    <span>Conduct</span>
                    <strong>{{ $conduct }}</strong>
                </div>

            </div>

            {{-- TEACHER REMARK --}}
            <div class="section-heading">
                <i class="fas fa-comment-alt"></i>
                Teacher's Remark
            </div>

            <div class="remark-box">
                {{ $reportCard->teacher_remark ?: 'No teacher remark provided.' }}
            </div>

            {{-- HEAD TEACHER REMARK --}}
            <div class="section-heading">
                <i class="fas fa-user-tie"></i>
                Head Teacher's Remark
            </div>

            <div class="remark-box">
                {{ $reportCard->head_remark ?: 'No head teacher remark provided.' }}
            </div>

            {{-- FOOTER --}}
            <div class="report-footer">
                <p>
                    This report card was generated by BANG HS School Management System.
                </p>

                <span>
                    Published:
                    {{ $reportCard->published_at?->format('d M Y') ?? '—' }}
                </span>
            </div>

        </div>
    </section>

    <style>
        .student-report-card {
            padding: 28px;
            background: #f5f7fb;
            color: #1f2937;
        }

        .report-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .report-page-header h1 {
            margin: 15px 0 5px;
            font-size: 26px;
            font-weight: 700;
        }

        .report-page-header p {
            color: #6b7280;
            margin: 0;
        }

        .back-link {
            color: #2563eb;
            text-decoration: none;
            font-size: 14px;
        }

        .print-button {
            border: 0;
            background: #2563eb;
            color: #fff;
            padding: 11px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        .report-document {
            max-width: 1100px;
            margin: auto;
            padding: 35px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
        }

        .school-heading {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 18px;
            text-align: center;
        }

        .school-logo {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 50%;
            font-size: 30px;
        }

        .school-heading h2 {
            margin: 0;
            color: #111827;
            font-size: 28px;
            font-weight: 800;
        }

        .school-heading p {
            margin: 4px 0;
            font-weight: 700;
            letter-spacing: 2px;
            color: #2563eb;
        }

        .school-heading span {
            color: #6b7280;
            font-size: 12px;
        }

        .report-divider {
            height: 3px;
            background: #2563eb;
            margin: 25px 0;
        }

        .report-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .report-title h3 {
            margin: 0 0 8px;
            font-size: 21px;
            letter-spacing: 1px;
        }

        .report-title p {
            margin: 0;
            color: #6b7280;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 28px 0 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 16px;
            font-weight: 700;
            color: #111827;
        }

        .section-heading i {
            color: #2563eb;
        }

        .student-information {
            display: flex;
            gap: 25px;
            align-items: flex-start;
        }

        .student-photo {
            width: 115px;
            height: 135px;
            flex-shrink: 0;
            overflow: hidden;
            border: 1px solid #d1d5db;
            border-radius: 7px;
        }

        .student-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            display: grid;
            place-items: center;
            background: #f3f4f6;
            color: #9ca3af;
            font-size: 45px;
        }

        .student-info-grid {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .info-item span,
        .attendance-grid span,
        .summary-card span {
            display: block;
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .info-item strong {
            font-size: 14px;
            font-weight: 600;
        }

        .performance-summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .summary-card {
            padding: 17px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .summary-card strong {
            font-size: 22px;
            color: #111827;
        }

        .results-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .results-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .results-table th,
        .results-table td {
            padding: 13px 12px;
            border: 1px solid #e5e7eb;
            text-align: left;
            font-size: 13px;
        }

        .results-table th {
            background: #f3f6fb;
            color: #374151;
            font-weight: 700;
        }

        .results-table tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .grade-badge {
            display: inline-block;
            padding: 4px 9px;
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 5px;
            font-weight: 700;
        }

        .empty-results {
            text-align: center !important;
            padding: 25px !important;
            color: #6b7280;
        }

        .attendance-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .attendance-grid>div {
            padding: 15px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .attendance-grid strong {
            font-size: 16px;
        }

        .remark-box {
            min-height: 65px;
            padding: 16px;
            border: 1px solid #e5e7eb;
            background: #fafafa;
            border-radius: 7px;
            line-height: 1.7;
            white-space: pre-line;
        }

        .report-footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 35px;
            padding-top: 17px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 12px;
        }

        .report-footer p {
            margin: 0;
        }

        @media (max-width: 700px) {
            .student-report-card {
                padding: 12px;
            }

            .report-document {
                padding: 18px;
            }

            .report-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .student-information {
                flex-direction: column;
            }

            .student-info-grid {
                grid-template-columns: 1fr;
            }

            .performance-summary,
            .attendance-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media print {
            body {
                background: #fff !important;
            }

            .student-report-card {
                padding: 0;
                background: #fff;
            }

            .report-page-header,
            .back-link {
                display: none !important;
            }

            .report-document {
                max-width: 100%;
                padding: 10px;
                border: 0;
                box-shadow: none;
            }

            .section-heading,
            .results-table th,
            .summary-card,
            .attendance-grid>div {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>

@endsection

@extends('layouts.student')

@section('title', 'My Report Card')

@section('content')

    @php
        $reportCard = $record ?? ($reportCard ?? null);

        abort_unless($reportCard, 404);

        $student = $reportCard->student;
        $schoolClass = $reportCard->schoolClass;
        $academicYear = $reportCard->academicYear;
        $teacher = $reportCard->teacher;

        $studentName = trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''));

        $photo = $student?->photo ?? ($student?->profile_photo ?? $student?->avatar);

        $photoUrl = $photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($photo) : null;

        $term =
            $reportCard->term instanceof \BackedEnum
                ? $reportCard->term->label() ?? $reportCard->term->value
                : $reportCard->term ?? '—';

        $conduct =
            $reportCard->conduct instanceof \BackedEnum
                ? $reportCard->conduct->label() ?? $reportCard->conduct->value
                : $reportCard->conduct ?? '—';

        $results = $reportCard->subjectResults ?? collect();

        $totalScore = 0;
        $resultCount = 0;

        foreach ($results as $result) {
            $score = $result->total_score ?? ($result->total ?? ($result->score ?? null));

            if (is_numeric($score)) {
                $totalScore += (float) $score;
                $resultCount++;
            }
        }

        $averageScore = $resultCount > 0 ? $totalScore / $resultCount : null;

        $attendancePercentage = $reportCard->attendance_percentage;

        $backUrl = $backUrl ?? route('student.report-cards.index');
    @endphp

    <section class="student-report-card">

        {{-- PAGE HEADER --}}
        <div class="report-page-header">
            <div>
                <a href="{{ $backUrl }}" class="back-link">
                    <i class="fas fa-arrow-left"></i>
                    Back to Report Cards
                </a>

                <h1>Academic Report Card</h1>

                <p>
                    View your academic performance and subject results.
                </p>
            </div>

            <button type="button" class="print-button" onclick="window.print()">
                <i class="fas fa-print"></i>
                Print Report Card
            </button>
        </div>

        {{-- REPORT CARD DOCUMENT --}}
        <div class="report-document">

            {{-- SCHOOL HEADER --}}
            <div class="school-heading">
                <div class="school-logo">
                    <i class="fas fa-graduation-cap"></i>
                </div>

                <div>
                    <h2>BANG HS</h2>
                    <p>STUDENT ACADEMIC REPORT</p>
                    <span>Official School Report Card</span>
                </div>
            </div>

            <div class="report-divider"></div>

            {{-- REPORT TITLE --}}
            <div class="report-title">
                <h3>STUDENT REPORT CARD</h3>
                <p>
                    {{ $academicYear?->name ?? 'Academic Year' }}
                    &nbsp; | &nbsp;
                    {{ ucfirst(str_replace('_', ' ', (string) $term)) }}
                </p>
            </div>

            {{-- STUDENT INFORMATION --}}
            <div class="section-heading">
                <i class="fas fa-user-graduate"></i>
                Student Information
            </div>

            <div class="student-information">

                <div class="student-photo">
                    @if ($photoUrl)
                        <img src="{{ $photoUrl }}" alt="Student photograph">
                    @else
                        <div class="photo-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif
                </div>

                <div class="student-info-grid">

                    <div class="info-item">
                        <span>Student Name</span>
                        <strong>{{ $studentName ?: '—' }}</strong>
                    </div>

                    <div class="info-item">
                        <span>Student Number</span>
                        <strong>
                            {{ $student?->student_no ?? ($student?->admission_id ?? '—') }}
                        </strong>
                    </div>

                    <div class="info-item">
                        <span>Class</span>
                        <strong>{{ $schoolClass?->class_name ?? '—' }}</strong>
                    </div>

                    <div class="info-item">
                        <span>Section</span>
                        <strong>{{ $schoolClass?->section ?? '—' }}</strong>
                    </div>

                    <div class="info-item">
                        <span>Academic Year</span>
                        <strong>{{ $academicYear?->name ?? '—' }}</strong>
                    </div>

                    <div class="info-item">
                        <span>Term</span>
                        <strong>{{ ucfirst(str_replace('_', ' ', (string) $term)) }}</strong>
                    </div>

                    <div class="info-item">
                        <span>Class Teacher</span>
                        <strong>
                            {{ $teacher ? trim(($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? '')) : '—' }}
                        </strong>
                    </div>

                </div>
            </div>

            {{-- PERFORMANCE SUMMARY --}}
            <div class="section-heading">
                <i class="fas fa-chart-bar"></i>
                Academic Performance
            </div>

            <div class="performance-summary">

                <div class="summary-card">
                    <span>Total Subjects</span>
                    <strong>{{ $results->count() }}</strong>
                </div>

                <div class="summary-card">
                    <span>Total Score</span>
                    <strong>
                        {{ $resultCount > 0 ? number_format($totalScore, 2) : '—' }}
                    </strong>
                </div>

                <div class="summary-card">
                    <span>Average Score</span>
                    <strong>
                        {{ $averageScore !== null ? number_format($averageScore, 2) . '%' : '—' }}
                    </strong>
                </div>

                <div class="summary-card">
                    <span>Attendance</span>
                    <strong>
                        @if ($reportCard->days_total !== null && $reportCard->days_total > 0)
                            {{ number_format(($reportCard->days_present / $reportCard->days_total) * 100, 1) }}%
                        @else
                            —
                        @endif
                    </strong>
                </div>

            </div>

            {{-- SUBJECT RESULTS --}}
            <div class="section-heading">
                <i class="fas fa-book"></i>
                Subject Results
            </div>

            <div class="results-table-wrapper">
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject</th>
                            <th>Assessment</th>
                            <th>Score</th>
                            <th>Grade</th>
                            <th>Remark</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($results as $index => $result)
                            @php
                                $subjectName =
                                    $result->subject?->name ?? ($result->subject?->subject_name ?? 'Subject');

                                $examName = $result->exam?->name ?? ($result->exam?->title ?? '—');

                                $score = $result->total_score ?? ($result->total ?? ($result->score ?? null));

                                $grade =
                                    $result->grade?->label() ??
                                    (is_string($result->grade) ? $result->grade : $result->grade?->value ?? '—');

                                $remark = $result->remark ?? ($result->remarks ?? '—');
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>{{ $subjectName }}</strong>
                                </td>

                                <td>{{ $examName }}</td>

                                <td>
                                    {{ is_numeric($score) ? number_format((float) $score, 2) : '—' }}
                                </td>

                                <td>
                                    <span class="grade-badge">
                                        {{ $grade }}
                                    </span>
                                </td>

                                <td>{{ $remark }}</td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty-results">
                                    <i class="fas fa-info-circle"></i>
                                    No published subject results are available
                                    for this report card.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ATTENDANCE --}}
            <div class="section-heading">
                <i class="fas fa-calendar-check"></i>
                Attendance Record
            </div>

            <div class="attendance-grid">

                <div>
                    <span>Days Present</span>
                    <strong>{{ $reportCard->days_present ?? '—' }}</strong>
                </div>

                <div>
                    <span>Total School Days</span>
                    <strong>{{ $reportCard->days_total ?? '—' }}</strong>
                </div>

                <div>
                    <span>Attendance Percentage</span>
                    <strong>
                        @if ($reportCard->days_total !== null && $reportCard->days_total > 0)
                            {{ number_format(($reportCard->days_present / $reportCard->days_total) * 100, 1) }}%
                        @else
                            —
                        @endif
                    </strong>
                </div>

                <div>
                    <span>Conduct</span>
                    <strong>{{ $conduct }}</strong>
                </div>

            </div>

            {{-- TEACHER REMARK --}}
            <div class="section-heading">
                <i class="fas fa-comment-alt"></i>
                Teacher's Remark
            </div>

            <div class="remark-box">
                {{ $reportCard->teacher_remark ?: 'No teacher remark provided.' }}
            </div>

            {{-- HEAD TEACHER REMARK --}}
            <div class="section-heading">
                <i class="fas fa-user-tie"></i>
                Head Teacher's Remark
            </div>

            <div class="remark-box">
                {{ $reportCard->head_remark ?: 'No head teacher remark provided.' }}
            </div>

            {{-- FOOTER --}}
            <div class="report-footer">
                <p>
                    This report card was generated by BANG HS School Management System.
                </p>

                <span>
                    Published:
                    {{ $reportCard->published_at?->format('d M Y') ?? '—' }}
                </span>
            </div>

        </div>
    </section>

    <style>
        .student-report-card {
            padding: 28px;
            background: #f5f7fb;
            color: #1f2937;
        }

        .report-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .report-page-header h1 {
            margin: 15px 0 5px;
            font-size: 26px;
            font-weight: 700;
        }

        .report-page-header p {
            color: #6b7280;
            margin: 0;
        }

        .back-link {
            color: #2563eb;
            text-decoration: none;
            font-size: 14px;
        }

        .print-button {
            border: 0;
            background: #2563eb;
            color: #fff;
            padding: 11px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        .report-document {
            max-width: 1100px;
            margin: auto;
            padding: 35px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
        }

        .school-heading {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 18px;
            text-align: center;
        }

        .school-logo {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 50%;
            font-size: 30px;
        }

        .school-heading h2 {
            margin: 0;
            color: #111827;
            font-size: 28px;
            font-weight: 800;
        }

        .school-heading p {
            margin: 4px 0;
            font-weight: 700;
            letter-spacing: 2px;
            color: #2563eb;
        }

        .school-heading span {
            color: #6b7280;
            font-size: 12px;
        }

        .report-divider {
            height: 3px;
            background: #2563eb;
            margin: 25px 0;
        }

        .report-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .report-title h3 {
            margin: 0 0 8px;
            font-size: 21px;
            letter-spacing: 1px;
        }

        .report-title p {
            margin: 0;
            color: #6b7280;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 28px 0 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 16px;
            font-weight: 700;
            color: #111827;
        }

        .section-heading i {
            color: #2563eb;
        }

        .student-information {
            display: flex;
            gap: 25px;
            align-items: flex-start;
        }

        .student-photo {
            width: 115px;
            height: 135px;
            flex-shrink: 0;
            overflow: hidden;
            border: 1px solid #d1d5db;
            border-radius: 7px;
        }

        .student-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            display: grid;
            place-items: center;
            background: #f3f4f6;
            color: #9ca3af;
            font-size: 45px;
        }

        .student-info-grid {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .info-item span,
        .attendance-grid span,
        .summary-card span {
            display: block;
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .info-item strong {
            font-size: 14px;
            font-weight: 600;
        }

        .performance-summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .summary-card {
            padding: 17px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .summary-card strong {
            font-size: 22px;
            color: #111827;
        }

        .results-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .results-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .results-table th,
        .results-table td {
            padding: 13px 12px;
            border: 1px solid #e5e7eb;
            text-align: left;
            font-size: 13px;
        }

        .results-table th {
            background: #f3f6fb;
            color: #374151;
            font-weight: 700;
        }

        .results-table tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .grade-badge {
            display: inline-block;
            padding: 4px 9px;
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 5px;
            font-weight: 700;
        }

        .empty-results {
            text-align: center !important;
            padding: 25px !important;
            color: #6b7280;
        }

        .attendance-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .attendance-grid>div {
            padding: 15px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .attendance-grid strong {
            font-size: 16px;
        }

        .remark-box {
            min-height: 65px;
            padding: 16px;
            border: 1px solid #e5e7eb;
            background: #fafafa;
            border-radius: 7px;
            line-height: 1.7;
            white-space: pre-line;
        }

        .report-footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 35px;
            padding-top: 17px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 12px;
        }

        .report-footer p {
            margin: 0;
        }

        @media (max-width: 700px) {
            .student-report-card {
                padding: 12px;
            }

            .report-document {
                padding: 18px;
            }

            .report-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .student-information {
                flex-direction: column;
            }

            .student-info-grid {
                grid-template-columns: 1fr;
            }

            .performance-summary,
            .attendance-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media print {
            body {
                background: #fff !important;
            }

            .student-report-card {
                padding: 0;
                background: #fff;
            }

            .report-page-header,
            .back-link {
                display: none !important;
            }

            .report-document {
                max-width: 100%;
                padding: 10px;
                border: 0;
                box-shadow: none;
            }

            .section-heading,
            .results-table th,
            .summary-card,
            .attendance-grid>div {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>

@endsection
