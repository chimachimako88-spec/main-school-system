@extends('layouts.admin')

@section('title', 'Show Subject Result')

@section('content')

    <style>
        .subject-result-show {
            padding: 28px;
            color: #1f2937;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .subject-result-show *,
        .subject-result-show *::before,
        .subject-result-show *::after {
            box-sizing: border-box;
        }

        .subject-result-show a {
            text-decoration: none;
        }

        .subject-result-show .breadcrumb {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .subject-result-show .breadcrumb a {
            color: #2563eb;
        }

        .subject-result-show .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 22px;
        }

        .subject-result-show .page-header h1 {
            font-size: 25px;
            margin: 0;
        }

        .subject-result-show .page-header p {
            color: #6b7280;
            margin-top: 5px;
        }

        .subject-result-show .header-actions {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .subject-result-show .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .subject-result-show .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .subject-result-show .btn-primary:hover {
            background: #1d4ed8;
        }

        .subject-result-show .btn-secondary {
            background: #fff;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .subject-result-show .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .subject-result-show .result-header {
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            background: linear-gradient(135deg, #eff6ff, #fff);
        }

        .subject-result-show .student-info {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
        }

        .subject-result-show .student-avatar {
            width: 62px;
            height: 62px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #2563eb;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            font-weight: 700;
        }

        .subject-result-show .student-info h2 {
            font-size: 21px;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .subject-result-show .student-info p {
            color: #6b7280;
            margin-top: 4px;
            font-size: 13px;
        }

        .subject-result-show .status {
            display: inline-flex;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .subject-result-show .published {
            background: #ecfdf5;
            color: #059669;
        }

        .subject-result-show .draft {
            background: #fffbeb;
            color: #d97706;
        }

        .subject-result-show .other-status {
            background: #f3f4f6;
            color: #4b5563;
        }

        .subject-result-show .section-title {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 16px;
            font-weight: 700;
        }

        .subject-result-show .details {
            padding: 22px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .subject-result-show .detail {
            min-width: 0;
        }

        .subject-result-show .detail span {
            color: #6b7280;
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .subject-result-show .detail strong {
            display: block;
            margin-top: 5px;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .subject-result-show .score-summary {
            padding: 22px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
        }

        .subject-result-show .score-card {
            padding: 22px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            text-align: center;
            min-width: 0;
        }

        .subject-result-show .score-card span {
            color: #6b7280;
            font-size: 12px;
        }

        .subject-result-show .score-card h2 {
            margin-top: 8px;
            font-size: 29px;
            overflow-wrap: anywhere;
        }

        .subject-result-show .score-card small {
            display: block;
            margin-top: 5px;
            color: #6b7280;
            font-size: 12px;
        }

        .subject-result-show .score-card.primary {
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .subject-result-show .score-card.primary h2 {
            color: #2563eb;
        }

        .subject-result-show .grade-card {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .subject-result-show .grade-card h2 {
            color: #059669;
        }

        .subject-result-show .progress-section {
            padding: 0 22px 25px;
        }

        .subject-result-show .progress-header {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
            font-size: 12px;
            color: #6b7280;
        }

        .subject-result-show .progress {
            height: 9px;
            background: #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .subject-result-show .progress-bar {
            height: 100%;
            background: #2563eb;
            border-radius: 10px;
        }

        .subject-result-show .remark-box {
            margin: 0 22px 22px;
            padding: 17px;
            border-radius: 8px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
        }

        .subject-result-show .remark-box span {
            color: #6b7280;
            font-size: 12px;
        }

        .subject-result-show .remark-box strong {
            display: block;
            margin-top: 5px;
            font-size: 15px;
        }

        .subject-result-show .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .subject-result-show .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .subject-result-show .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        @media (max-width: 1000px) {

            .subject-result-show .details,
            .subject-result-show .score-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .subject-result-show {
                padding: 18px;
            }

            .subject-result-show .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .subject-result-show .header-actions {
                width: 100%;
            }

            .subject-result-show .result-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .subject-result-show .details,
            .subject-result-show .score-summary {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @php
        $student = $result->student;
        $subject = $result->subject;
        $exam = $result->exam;

        $studentName = $student
            ? trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''))
            : 'Student not found';

        $studentName = $studentName !== '' ? $studentName : 'Student not found';

        $admissionNumber = $student->admission_no ?? ($student->student_no ?? 'N/A');

        $className = $student->schoolClass->name ?? ($student->schoolClass->class_name ?? 'N/A');

        $subjectName = $subject->name ?? 'N/A';
        $examName = $exam->name ?? ($exam->title ?? 'N/A');

        $academicYear = $exam->academicYear->name ?? ($exam->academic_year ?? 'N/A');

        $termValue = $exam->term ?? null;
        $termLabel =
            is_object($termValue) && method_exists($termValue, 'label')
                ? $termValue->label()
                : $termValue?->value ?? ($termValue ?? 'N/A');

        $statusValue = $result->status?->value ?? ($result->status ?? 'draft');

        $statusLabel = $result->status?->label() ?? ucfirst((string) $statusValue);

        $statusClass = match (strtolower((string) $statusValue)) {
            'published' => 'published',
            'draft' => 'draft',
            default => 'other-status',
        };

        $caScore = (float) ($result->ca_score ?? 0);
        $examScore = (float) ($result->exam_score ?? 0);
        $totalScore = (float) ($result->total ?? $caScore + $examScore);

        $grade =
            $result->grade ??
            ($totalScore >= 80
                ? 'A'
                : ($totalScore >= 70
                    ? 'B'
                    : ($totalScore >= 60
                        ? 'C'
                        : ($totalScore >= 50
                            ? 'D'
                            : ($totalScore >= 40
                                ? 'E'
                                : 'F')))));

        $gradePoint =
            $result->grade_point ??
            ($totalScore >= 80
                ? 5
                : ($totalScore >= 70
                    ? 4
                    : ($totalScore >= 60
                        ? 3
                        : ($totalScore >= 50
                            ? 2
                            : ($totalScore >= 40
                                ? 1
                                : 0)))));

        $remark =
            $result->remark ??
            ($totalScore >= 80
                ? 'Excellent'
                : ($totalScore >= 70
                    ? 'Very Good'
                    : ($totalScore >= 60
                        ? 'Good'
                        : ($totalScore >= 50
                            ? 'Pass'
                            : ($totalScore >= 40
                                ? 'Fair'
                                : 'Fail')))));

        $percentage = max(0, min(100, $totalScore));

        $initials = collect(explode(' ', $studentName))
            ->filter()
            ->map(fn($part) => mb_substr($part, 0, 1))
            ->take(2)
            ->implode('');

        $initials = mb_strtoupper($initials ?: 'S');
    @endphp

    <main class="subject-result-show">

        <div class="breadcrumb">
            <a href="{{ route('admin.subject-results.index') }}">
                Subject Results
            </a>
            &nbsp;/&nbsp; Result Details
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

        <div class="page-header">
            <div>
                <h1>Subject Result Details</h1>
                <p>Complete academic result information.</p>
            </div>

            <div class="header-actions">
                <a href="{{ route('admin.subject-results.index') }}" class="btn btn-secondary">
                    &larr; Back
                </a>

                @unless ($result->isPublished())
                    <a href="{{ route('admin.subject-results.edit', $result) }}" class="btn btn-primary">
                        &#9998; Edit Result
                    </a>
                @endunless
            </div>
        </div>

        {{-- STUDENT HEADER --}}
        <div class="card">
            <div class="result-header">

                <div class="student-info">
                    <div class="student-avatar">
                        {{ $initials }}
                    </div>

                    <div>
                        <h2>{{ $studentName }}</h2>

                        <p>
                            {{ $admissionNumber }}
                            &nbsp;&bull;&nbsp;
                            {{ $className }}
                        </p>
                    </div>
                </div>

                <span class="status {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>

            </div>
        </div>

        {{-- STUDENT INFORMATION --}}
        <div class="card">
            <div class="section-title">
                Student Information
            </div>

            <div class="details">

                <div class="detail">
                    <span>Student Name</span>
                    <strong>{{ $studentName }}</strong>
                </div>

                <div class="detail">
                    <span>Admission Number</span>
                    <strong>{{ $admissionNumber }}</strong>
                </div>

                <div class="detail">
                    <span>Class</span>
                    <strong>{{ $className }}</strong>
                </div>

                <div class="detail">
                    <span>Subject</span>
                    <strong>{{ $subjectName }}</strong>
                </div>

            </div>
        </div>

        {{-- EXAMINATION INFORMATION --}}
        <div class="card">
            <div class="section-title">
                Examination Information
            </div>

            <div class="details">

                <div class="detail">
                    <span>Academic Year</span>
                    <strong>{{ $academicYear }}</strong>
                </div>

                <div class="detail">
                    <span>Term</span>
                    <strong>{{ $termLabel }}</strong>
                </div>

                <div class="detail">
                    <span>Exam Session</span>
                    <strong>{{ $examName }}</strong>
                </div>

                <div class="detail">
                    <span>Result ID</span>
                    <strong>{{ $result->id }}</strong>
                </div>

            </div>
        </div>

        {{-- RESULT SUMMARY --}}
        <div class="card">
            <div class="section-title">
                Result Summary
            </div>

            <div class="score-summary">

                <div class="score-card">
                    <span>Continuous Assessment</span>
                    <h2>{{ number_format($caScore, 2) }}</h2>
                    <small>out of 40</small>
                </div>

                <div class="score-card">
                    <span>Examination</span>
                    <h2>{{ number_format($examScore, 2) }}</h2>
                    <small>out of 60</small>
                </div>

                <div class="score-card primary">
                    <span>Total Score</span>
                    <h2>{{ number_format($totalScore, 2) }}</h2>
                    <small>out of 100</small>
                </div>

                <div class="score-card grade-card">
                    <span>Grade</span>
                    <h2>{{ $grade }}</h2>
                    <small>{{ $gradePoint }} Grade Point</small>
                </div>

            </div>

            <div class="progress-section">
                <div class="progress-header">
                    <span>Overall Performance</span>
                    <strong>{{ number_format($percentage, 1) }}%</strong>
                </div>

                <div class="progress" role="progressbar" aria-label="Overall performance" aria-valuemin="0"
                    aria-valuemax="100" aria-valuenow="{{ $percentage }}">
                    <div class="progress-bar" style="width: {{ $percentage }}%;"></div>
                </div>
            </div>

            <div class="remark-box">
                <span>Teacher's / System Remark</span>
                <strong>{{ $remark }}</strong>
            </div>

        </div>

    </main>

@endsection
