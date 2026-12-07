@extends('layouts.parent')

@section('title', $title)

@section('content')

    @if ($type === 'report-cards')

        <link rel="stylesheet" href="{{ asset('admin/report-card/show.css') }}">

        @php
            $reportCard = $item;

            $student = $reportCard->student;
            $schoolClass = $reportCard->schoolClass;
            $academicYear = $reportCard->academicYear;
            $teacher = $reportCard->teacher;
            $results = $reportCard->subjectResults ?? collect();

            // Student profile (name, admission no, photo, initials) from the model accessor
            $profile = $reportCard->student_profile;

            $plain = fn($value) => $value instanceof \BackedEnum ? (string) $value->value : (string) $value;

            $fullName = function ($person, string $fallback) {
                $name = $person ? trim(($person->first_name ?? '') . ' ' . ($person->last_name ?? '')) : '';

                return $name !== '' ? $name : $fallback;
            };

            $studentName = $profile['name'] ?? 'Student not found';
            $teacherName = $fullName($teacher, 'Not assigned');

            $termValue = strtolower(trim($plain($reportCard->term)));

            $termLabel = match (true) {
                str_starts_with($termValue, 'first') => 'First Term',
                str_starts_with($termValue, 'second') => 'Second Term',
                str_starts_with($termValue, 'third') => 'Third Term',
                default => ucfirst($termValue) ?: '—',
            };

            $academicYearLabel = $academicYear
                ? $academicYear->name ?? ($academicYear->academic_year ?? 'Academic Year #' . $academicYear->id)
                : 'Not specified';

            $readField = function ($model, array $fields, $default = null) {
                if (!$model) {
                    return $default;
                }

                foreach ($fields as $field) {
                    $value = $model->{$field} ?? null;

                    if ($value !== null && $value !== '') {
                        return $value instanceof \BackedEnum ? $value->value : $value;
                    }
                }

                return $default;
            };

            $formatDate = function ($date) {
                $time = $date ? strtotime((string) $date) : false;

                return $time ? date('d M Y', $time) : '—';
            };

            $trimNumber = fn($number) => rtrim(rtrim(number_format((float) $number, 2, '.', ''), '0'), '.');

            // Grade scale (also used to work out grades when none are stored)
            $gradeScale = [
                ['min' => 70, 'max' => 100, 'grade' => 'A', 'remark' => 'Excellent'],
                ['min' => 60, 'max' => 69, 'grade' => 'B', 'remark' => 'Very Good'],
                ['min' => 50, 'max' => 59, 'grade' => 'C', 'remark' => 'Good'],
                ['min' => 45, 'max' => 49, 'grade' => 'D', 'remark' => 'Fair'],
                ['min' => 40, 'max' => 44, 'grade' => 'E', 'remark' => 'Pass'],
                ['min' => 0, 'max' => 39, 'grade' => 'F', 'remark' => 'Fail'],
            ];

            $gradeFor = function (?float $score) use ($gradeScale) {
                if ($score === null) {
                    return null;
                }

                foreach ($gradeScale as $band) {
                    if ($score >= $band['min']) {
                        return $band;
                    }
                }

                return end($gradeScale);
            };

            $totalScore = 0;
            $scoredSubjects = 0;

            $fileName = \Illuminate\Support\Str::slug(
                $studentName . ' ' . $termLabel . ' ' . $academicYearLabel . ' report card',
            );

            $studentPhoto = $profile['photo_url'] ?? null;
            $studentInitials = $profile['initials'] ?? '';

            $schoolLogo = asset('image/cs.png');
            $schoolStamp = asset('image/trial logo.png');

            // Attendance, from the report card's own fields
            $attendanceText = '—';
            if ($reportCard->days_total) {
                $attendanceText =
                    ($reportCard->days_present ?? 0) .
                    ' / ' .
                    $reportCard->days_total .
                    ' days' .
                    ($reportCard->attendance_percentage !== null
                        ? ' (' . $reportCard->attendance_percentage . '%)'
                        : '');
            }

            $guardianName = $fullName($student?->parentGuardian ?? null, 'Not available');
        @endphp

        <style>
            .rc-toolbar {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }

            .rc-toolbar .btn {
                font-size: 13px;
                font-weight: 600;
            }

            .rc-toolbar .btn:disabled {
                opacity: .6;
                cursor: wait;
            }

            .rc-btn-primary {
                background: #2563eb !important;
                color: #fff !important;
            }

            /* REPORT CARD BASE */

            #report-card {
                width: 100%;
                max-width: 1100px;
                margin: 20px auto;
                padding: 28px;
                background: #fff;
                color: #1f2937;
                font-family: Arial, Helvetica, sans-serif;
                font-size: 12px;
                line-height: 1.45;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                box-shadow: 0 4px 18px rgba(0, 0, 0, .06);
            }

            #report-card * {
                box-sizing: border-box;
            }

            /* SCHOOL HEADER */

            #report-card .cards {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 20px;
                padding: 0 0 18px;
                border-bottom: 3px solid #111827;
            }

            #report-card .cad {
                display: flex;
                align-items: center;
                gap: 14px;
            }

            #report-card .cad:last-child {
                flex-direction: column;
                align-items: flex-end;
                gap: 3px;
                text-align: right;
            }

            #report-card .logo {
                width: 56px;
                height: 56px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            #report-card .logo img {
                width: 100%;
                height: 100%;
                object-fit: contain;
            }

            #report-card .note {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }

            #report-card .h4 {
                font-family: Georgia, 'Times New Roman', serif;
                font-size: 23px;
                font-weight: 700;
                line-height: 1.2;
                color: #111827;
                text-transform: uppercase;
            }

            #report-card .h5 {
                font-size: 13px;
                font-weight: 600;
                color: #374151;
            }

            #report-card .h3 {
                font-family: Georgia, 'Times New Roman', serif;
                font-size: 25px;
                font-weight: 700;
                text-transform: uppercase;
                color: #111827;
            }

            #report-card .p {
                font-size: 11px;
                font-weight: 500;
                color: #4b5563;
            }

            /* STUDENT DETAILS */

            #report-card .detail-header {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 22px;
                padding: 20px 0;
                border-bottom: 1px solid #d1d5db;
            }

            #report-card .mainInfo {
                display: flex;
                align-items: center;
                gap: 15px;
                min-width: 0;
            }

            #report-card .avatar {
                width: 105px;
                height: 115px;
                flex-shrink: 0;
                overflow: hidden;
                margin-left: 20px;
                border: none;
                border-radius: 5px;
                background: #f3f4f6;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 34px;
                font-weight: 700;
                color: #6b7280;
            }

            #report-card .avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            #report-card .assignInfo {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
                min-width: 0;
            }

            #report-card .cadd {
                display: flex;
                flex-direction: column;
                gap: 9px;
                min-width: 0;
            }

            #report-card .head {
                font-size: 11px;
                font-weight: 700;
                color: #374151;
            }

            #report-card .data {
                font-size: 11px;
                font-weight: 500;
                color: #111827;
                overflow-wrap: anywhere;
            }

            /* ACADEMIC PERFORMANCE */

            #report-card .card-body {
                padding-top: 20px;
            }

            #report-card h2 {
                margin: 0 0 12px;
                font-family: Arial, Helvetica, sans-serif;
                font-size: 15px;
                font-weight: 700;
                color: #111827;
            }

            #report-card .data-table,
            #report-card .kv-table {
                width: 100%;
                border-collapse: collapse;
                table-layout: auto;
            }

            #report-card .data-table th {
                padding: 10px 8px;
                background: #111827;
                color: #fff;
                font-size: 11px;
                font-weight: 700;
                text-align: left;
            }

            #report-card .data-table td {
                padding: 9px 8px;
                border-bottom: 1px solid #e5e7eb;
                font-size: 11px;
                color: #374151;
            }

            #report-card .data-table tbody tr:nth-child(even) {
                background: #f9fafb;
            }

            #report-card .data-table .num {
                text-align: center;
            }

            #report-card .data-table .zero {
                min-width: 150px;
            }

            #report-card .badge {
                display: inline-block;
                min-width: 25px;
                padding: 4px 7px;
                border-radius: 4px;
                font-size: 10px;
                font-weight: 700;
                text-align: center;
            }

            #report-card .badge-success {
                background: #dcfce7;
                color: #166534;
            }

            #report-card .badge-neutral {
                background: #e5e7eb;
                color: #374151;
            }

            #report-card .badge-warning {
                background: #fef3c7;
                color: #92400e;
            }

            /* SUMMARY AND GRADE SCALE */

            #report-card .detail-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 22px;
                margin-top: 22px;
            }

            #report-card .sum {
                padding: 13px;
                border: 1px solid #e5e7eb;
                border-radius: 5px;
            }

            #report-card .kv-table th {
                padding: 8px;
                background: #f3f4f6;
                color: #111827;
                font-size: 10px;
                text-align: left;
            }

            #report-card .kv-table td {
                padding: 7px 8px;
                border-bottom: 1px solid #e5e7eb;
                font-size: 11px;
            }

            #report-card .kv-table .k {
                font-weight: 600;
                color: #374151;
            }

            #report-card .kv-table .v {
                font-weight: 700;
                color: #111827;
                text-align: right;
            }

            /* REMARKS */

            #report-card .remarks {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 22px;
                margin-top: 22px;
            }

            #report-card .remarkBox {
                padding: 15px;
                border: 1px solid #d1d5db;
                border-radius: 5px;
                min-height: 85px;
            }

            #report-card .remarkBox p {
                margin: 0;
                font-size: 12px;
                line-height: 1.7;
                color: #374151;
            }

            /* SIGNATURES AND STAMP */

            #report-card .sign {
                display: grid;
                grid-template-columns: 1fr 150px 1fr;
                align-items: end;
                gap: 20px;
                margin-top: 35px;
                padding-top: 15px;
            }

            #report-card .teacher,
            #report-card .principal {
                text-align: center;
            }

            #report-card .teacher p,
            #report-card .principal p {
                margin: 0 0 25px;
                font-size: 11px;
                font-weight: 700;
                color: #111827;
            }

            #report-card .line {
                width: 85%;
                margin: 0 auto 7px;
                border-bottom: 1px solid #111827;
            }

            #report-card .stamp {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            #report-card .stamp img {
                display: block;
                width: 105px;
                height: 105px;
                object-fit: contain;
            }

            /* RESPONSIVE */

            @media (max-width: 768px) {
                #report-card {
                    padding: 15px;
                }

                #report-card .cards {
                    align-items: flex-start;
                }

                #report-card .h4 {
                    font-size: 17px;
                }

                #report-card .h3 {
                    font-size: 17px;
                }

                #report-card .logo {
                    width: 40px;
                    height: 40px;
                }

                #report-card .detail-header,
                #report-card .detail-grid,
                #report-card .remarks {
                    grid-template-columns: 1fr;
                }

                #report-card .data-table {
                    min-width: 600px;
                }

                #report-card .card-body {
                    overflow-x: auto;
                }

                #report-card .sign {
                    grid-template-columns: 1fr 90px 1fr;
                    gap: 8px;
                }

                #report-card .stamp img {
                    width: 80px;
                    height: 80px;
                }
            }

            /* PRINT */

            @page {
                size: A4 portrait;
                margin: 8mm;
            }

            @media print {
                body * {
                    visibility: hidden !important;
                }

                #report-card,
                #report-card * {
                    visibility: visible !important;
                }

                #report-card {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100% !important;
                    max-width: none !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    border: none !important;
                    border-radius: 0 !important;
                    box-shadow: none !important;
                    font-size: 10px;
                }

                #report-card .h4 {
                    font-size: 20px;
                }

                #report-card .h3 {
                    font-size: 21px;
                }

                #report-card .logo {
                    width: 75px;
                    height: 75px;
                }

                #report-card .avatar {
                    width: 85px;
                    height: 95px;
                }

                #report-card .data-table th,
                #report-card .data-table td,
                #report-card .kv-table td {
                    font-size: 9px;
                    padding: 6px;
                }

                #report-card .detail-header,
                #report-card .detail-grid,
                #report-card .remarks,
                #report-card .sign,
                #report-card .remarkBox,
                #report-card tr {
                    break-inside: avoid;
                    page-break-inside: avoid;
                }

                .no-print {
                    display: none !important;
                }
            }
        </style>

        <main class="main">

            <div class="page-header no-print">
                <div>
                    <h1>Report Card</h1>
                    <p>{{ $studentName }} — {{ $academicYearLabel }} · {{ $termLabel }}</p>
                </div>

                <div class="rc-toolbar">
                    <a href="{{ $backUrl }}" class="btn">Back to History</a>

                    <button type="button" class="btn" id="printBtn">Print</button>

                    <button type="button" class="btn rc-btn-primary" id="downloadBtn">
                        Download PDF
                    </button>
                </div>
            </div>

            <div class="card" id="report-card">

                {{-- SCHOOL HEADER --}}
                <div class="cards">

                    <div class="cad">
                        <div class="logo">
                            <img src="{{ $schoolLogo }}" alt="School Logo">
                        </div>

                        <div class="note">
                            <span class="h4">Bishop Juwle High School</span>
                            <span class="h5">Gimbia Street, Abuja, Nigeria</span>
                            <span class="p">Tel: 0880078181</span>
                        </div>
                    </div>

                    <div class="cad">
                        <span class="h3">Report Card</span>
                        <span class="p">{{ $academicYearLabel }} Academic Year</span>
                        <span class="p">{{ $termLabel }}</span>
                    </div>

                </div>

                {{-- STUDENT INFORMATION (taken from the student's profile) --}}
                <div class="detail-header">

                    <div class="mainInfo">

                        <div class="avatar">
                            @if ($studentPhoto)
                                <img src="{{ $studentPhoto }}" alt="{{ $studentName }}">
                            @else
                                {{ $studentInitials }}
                            @endif
                        </div>

                        <div class="assignInfo">
                            <div class="cadd">
                                <span class="head">Student Name:</span>
                                <span class="head">Admission No:</span>
                                <span class="head">Class:</span>
                                <span class="head">Term:</span>
                                <span class="head">Class Sponsor:</span>
                            </div>

                            <div class="cadd">
                                <span class="data">{{ $studentName }}</span>
                                <span class="data">{{ $profile['admission_no'] ?? '—' }}</span>
                                <span class="data">{{ $readField($schoolClass, ['class_name', 'name'], '—') }}</span>
                                <span class="data">{{ $termLabel }}</span>
                                <span class="data">{{ $teacherName }}</span>
                            </div>
                        </div>

                    </div>

                    <div class="assignInfo">

                        <div class="cadd">
                            <span class="head">Date of Birth:</span>
                            <span class="head">Gender:</span>
                            <span class="head">Academic Year:</span>
                            <span class="head">Guardian:</span>
                            <span class="head">Attendance:</span>
                        </div>

                        <div class="cadd">
                            <span class="data">{{ $formatDate($profile['date_of_birth'] ?? null) }}</span>
                            <span
                                class="data">{{ ucfirst(str_replace('_', ' ', $plain($profile['gender'] ?? '—'))) }}</span>
                            <span class="data">{{ $academicYearLabel }}</span>
                            <span class="data">{{ $guardianName }}</span>
                            <span class="data">{{ $attendanceText }}</span>
                        </div>

                    </div>

                </div>

                {{-- ACADEMIC PERFORMANCE --}}
                <div class="card-body">

                    <h2>Subject Performance</h2>

                    <table class="data-table ten">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th class="zero">Subject</th>
                                <th class="num">CA</th>
                                <th class="num">Exam</th>
                                <th class="num">Total</th>
                                <th class="num">Grade</th>
                                <th>Remark</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($results as $result)
                                @php
                                    $subjectName =
                                        $result->subject->name ??
                                        ($result->subject->subject_name ??
                                            ($result->subject_name ?? 'Subject #' . $result->id));

                                    $caScore = $readField($result, [
                                        'ca_score',
                                        'continuous_assessment',
                                        'ca',
                                        'assessment_score',
                                    ]);

                                    $examScore = $readField($result, ['exam_score', 'examination_score']);

                                    $storedTotal = $readField($result, [
                                        'total_score',
                                        'total',
                                        'final_score',
                                        'score',
                                    ]);

                                    if (is_numeric($storedTotal)) {
                                        $subjectTotal = (float) $storedTotal;
                                    } elseif (is_numeric($caScore) && is_numeric($examScore)) {
                                        $subjectTotal = (float) $caScore + (float) $examScore;
                                    } else {
                                        $subjectTotal = null;
                                    }

                                    // Use the stored grade/remark, otherwise work them out from the total
                                    $band = $gradeFor($subjectTotal);
                                    $grade = (string) $readField(
                                        $result,
                                        ['grade', 'letter_grade'],
                                        $band['grade'] ?? '—',
                                    );
                                    $remark = $readField($result, ['remark', 'remarks'], $band['remark'] ?? '—');

                                    if ($subjectTotal !== null) {
                                        $totalScore += $subjectTotal;
                                        $scoredSubjects++;
                                    }

                                    $gradeClass = match (strtoupper($grade)) {
                                        'A' => 'badge-success',
                                        'B' => 'badge-neutral',
                                        'C', 'D', 'E', 'F' => 'badge-warning',
                                        default => 'badge-neutral',
                                    };
                                @endphp

                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $subjectName }}</td>
                                    <td class="num">{{ $caScore ?? '—' }}</td>
                                    <td class="num">{{ $examScore ?? '—' }}</td>
                                    <td class="num">
                                        {{ $subjectTotal !== null ? $trimNumber($subjectTotal) : '—' }}
                                    </td>
                                    <td class="num">
                                        <span class="badge {{ $gradeClass }}">{{ $grade }}</span>
                                    </td>
                                    <td>{{ $remark }}</td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" style="text-align:center; padding:20px;">
                                        No subject results have been attached to this report card.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                    @php
                        $averageScore = $scoredSubjects > 0 ? $totalScore / $scoredSubjects : null;
                        $overallBand = $gradeFor($averageScore);
                    @endphp

                    {{-- SUMMARY AND GRADE SCALE --}}
                    <div class="detail-grid">

                        <div class="sum">
                            <h2>Grade Scale</h2>

                            <table class="kv-table">
                                <thead>
                                    <tr>
                                        <th>Score Range</th>
                                        <th>Grade</th>
                                        <th>Remark</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($gradeScale as $band)
                                        <tr>
                                            <td>{{ $band['min'] }} – {{ $band['max'] }}</td>
                                            <td>{{ $band['grade'] }}</td>
                                            <td>{{ $band['remark'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="sum">
                            <h2>Academic Summary</h2>

                            <table class="kv-table">
                                <tbody>
                                    <tr>
                                        <td class="k">Total Subjects</td>
                                        <td class="v">{{ $results->count() }}</td>
                                    </tr>

                                    <tr>
                                        <td class="k">Total Score</td>
                                        <td class="v">
                                            {{ $scoredSubjects > 0 ? $trimNumber($totalScore) : '—' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="k">Average Score</td>
                                        <td class="v">
                                            {{ $averageScore !== null ? number_format($averageScore, 2) : '—' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="k">Overall Grade</td>
                                        <td class="v">
                                            {{ $readField($reportCard, ['overall_grade', 'grade'], $overallBand['grade'] ?? '—') }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="k">Position in Class</td>
                                        <td class="v">
                                            {{ $readField($reportCard, ['position', 'class_position'], '—') }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="k">Attendance</td>
                                        <td class="v">{{ $attendanceText }}</td>
                                    </tr>

                                    <tr>
                                        <td class="k">Conduct</td>
                                        <td class="v">
                                            {{ ucfirst(str_replace('_', ' ', (string) $readField($reportCard, ['conduct'], '—'))) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>

                    {{-- REMARKS --}}
                    <div class="remarks">

                        <div class="remarkBox">
                            <h2>Class Teacher's Remark</h2>
                            <p>
                                {{ $readField($reportCard, ['teacher_remark', 'teacher_remarks'], 'No teacher remark has been added.') }}
                            </p>
                        </div>

                        <div class="remarkBox">
                            <h2>Principal's Remark</h2>
                            <p>
                                {{ $readField($reportCard, ['head_remark'], 'No principal remark has been added.') }}
                            </p>
                        </div>

                    </div>

                    {{-- SIGNATURES --}}
                    <div class="sign">

                        <div class="teacher">
                            <p>Class Sponsor</p>
                            <div class="line"></div>
                            <span class="p">{{ $teacherName }}</span>
                        </div>

                        <div class="stamp">
                            <img src="{{ $schoolStamp }}" alt="Official School Stamp">
                        </div>

                        <div class="principal">
                            <p>Principal's Signature</p>
                            <div class="line"></div>
                            <span class="p">Principal</span>
                        </div>

                    </div>

                </div>

            </div>

        </main>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const card = document.getElementById('report-card');
                const printBtn = document.getElementById('printBtn');
                const downloadBtn = document.getElementById('downloadBtn');

                const fileName = @json($fileName ?: 'report-card');

                function waitForImages(container) {
                    const images = Array.from(container.querySelectorAll('img'));

                    return Promise.all(images.map(function(img) {
                        if (img.complete && img.naturalWidth > 0) {
                            return Promise.resolve();
                        }

                        return new Promise(function(resolve) {
                            img.onload = resolve;
                            img.onerror = resolve;
                        });
                    }));
                }

                // PRINT REPORT CARD
                printBtn.addEventListener('click', async function() {

                    const frame = document.createElement('iframe');

                    frame.style.cssText =
                        'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';

                    document.body.appendChild(frame);

                    const doc = frame.contentWindow.document;

                    const styles = Array.from(
                        document.querySelectorAll('link[rel="stylesheet"], style')
                    ).map(node => node.outerHTML).join('\n');

                    doc.open();

                    doc.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="utf-8">
                <title>${fileName}</title>
                ${styles}
                <style>
                    @page { size: A4 portrait; margin: 8mm; }
                    body { margin: 0; background: #fff; }
                    #report-card {
                        margin: 0 !important;
                        border: none !important;
                        box-shadow: none !important;
                        width: 100% !important;
                    }
                </style>
            </head>
            <body>
                ${card.outerHTML}
            </body>
            </html>
        `);

                    doc.close();

                    await waitForImages(doc.body);

                    setTimeout(function() {
                        frame.contentWindow.focus();
                        frame.contentWindow.print();

                        setTimeout(() => frame.remove(), 1500);
                    }, 500);
                });

                // DOWNLOAD PDF
                downloadBtn.addEventListener('click', async function() {

                    if (typeof html2pdf === 'undefined') {
                        alert('PDF generator could not load. Please use Print and choose Save as PDF.');
                        return;
                    }

                    const originalText = downloadBtn.textContent;

                    downloadBtn.disabled = true;
                    downloadBtn.textContent = 'Preparing PDF...';

                    try {

                        await waitForImages(card);

                        await html2pdf()
                            .set({
                                margin: [8, 8, 8, 8],
                                filename: fileName + '.pdf',

                                image: {
                                    type: 'jpeg',
                                    quality: 0.98
                                },

                                html2canvas: {
                                    scale: 2,
                                    useCORS: true,
                                    backgroundColor: '#ffffff',
                                    scrollY: 0
                                },

                                jsPDF: {
                                    unit: 'mm',
                                    format: 'a4',
                                    orientation: 'portrait'
                                },

                                pagebreak: {
                                    mode: ['css', 'legacy'],
                                    avoid: ['tr', '.sign', '.remarkBox']
                                }
                            })
                            .from(card)
                            .save();

                    } catch (error) {

                        console.error('PDF generation error:', error);

                        alert('PDF generation failed. Please use Print and choose Save as PDF.');

                    } finally {

                        downloadBtn.disabled = false;
                        downloadBtn.textContent = originalText;

                    }

                });

            });
        </script>
    @else
        {{-- Other record types, e.g. assignments --}}
        <main class="parent-history-detail">
            <div class="detail-container">

                {{-- Page Header --}}
                <header class="detail-header">
                    <div class="detail-heading">
                        <span class="detail-subtitle">PARENT PORTAL</span>
                        <h1>{{ $title }}</h1>
                        <p>
                            Record for
                            <strong>{{ $item->student?->full_name ?? 'your child' }}</strong>.
                            View the complete information below.
                        </p>
                    </div>

                    <div class="detail-actions">
                        @if ($receiptUrl)
                            <a class="detail-btn primary-btn" href="{{ $receiptUrl }}">
                                <i class="fas fa-file-pdf"></i>
                                Download PDF Receipt
                            </a>
                        @endif

                        <a class="detail-btn secondary-btn" href="{{ $backUrl }}">
                            <i class="fas fa-arrow-left"></i>
                            Back to History
                        </a>
                    </div>
                </header>

                {{-- Record Information --}}
                <section class="detail-card">

                    <div class="detail-card-header">
                        <div class="card-heading-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>

                        <div>
                            <h2>Record Information</h2>
                            <p>Complete details of this record.</p>
                        </div>
                    </div>

                    <div class="detail-card-body">
                        <dl class="detail-grid">
                            @foreach ($details as $label => $value)
                                <div class="detail-item">
                                    <dt>{{ $label }}</dt>
                                    <dd>{{ $value !== null && $value !== '' ? $value : '—' }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    {{-- Assignment Attachment --}}
                    @if ($type === 'assignments' && $item->attachment)
                        <div class="attachment-section">
                            <div class="attachment-information">
                                <div class="attachment-icon">
                                    <i class="fas fa-paperclip"></i>
                                </div>

                                <div>
                                    <h3>Assignment Attachment</h3>
                                    <p>A file has been attached to this assignment.</p>
                                </div>
                            </div>

                            <a class="attachment-btn" href="{{ asset('storage/' . ltrim($item->attachment, '/')) }}"
                                target="_blank" rel="noopener noreferrer">
                                <i class="fas fa-external-link-alt"></i>
                                Open Attachment
                            </a>
                        </div>
                    @endif

                </section>

            </div>
        </main>

        <style>
            .parent-history-detail {
                --primary: #2563eb;
                --primary-dark: #1d4ed8;
                --background: #f5f7fb;
                --text: #111827;
                --muted: #6b7280;
                --border: #e5e7eb;

                min-height: 100vh;
                padding: 28px;
                background: var(--background);
                color: var(--text);
            }

            .detail-container {
                width: 100%;
                max-width: 1500px;
                margin: 0 auto;
            }

            /* Page Header */
            .detail-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 20px;
                margin-bottom: 25px;
            }

            .detail-subtitle {
                display: inline-block;
                margin-bottom: 8px;
                color: var(--primary);
                font-size: 11px;
                font-weight: 750;
                letter-spacing: 1.5px;
            }

            .detail-heading h1 {
                margin: 0;
                color: var(--text);
                font-size: 27px;
                font-weight: 750;
            }

            .detail-heading p {
                margin: 8px 0 0;
                color: var(--muted);
                font-size: 14px;
                line-height: 1.6;
            }

            .detail-heading p strong {
                color: #374151;
            }

            /* Header Actions */
            .detail-actions {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 10px;
            }

            .detail-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 9px;
                min-height: 42px;
                padding: 0 15px;
                border-radius: 7px;
                font-size: 12px;
                font-weight: 650;
                text-decoration: none;
                transition: .2s ease;
            }

            .primary-btn {
                color: #fff;
                background: var(--primary);
                border: 1px solid var(--primary);
            }

            .primary-btn:hover {
                color: #fff;
                background: var(--primary-dark);
                border-color: var(--primary-dark);
            }

            .secondary-btn {
                color: #374151;
                background: #fff;
                border: 1px solid #d1d5db;
            }

            .secondary-btn:hover {
                color: var(--primary);
                border-color: var(--primary);
            }

            /* Main Card */
            .detail-card {
                margin-bottom: 22px;
                overflow: hidden;
                background: #fff;
                border: 1px solid var(--border);
                border-radius: 12px;
                box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
            }

            .detail-card-header {
                display: flex;
                align-items: center;
                gap: 13px;
                padding: 21px 24px;
                border-bottom: 1px solid var(--border);
            }

            .card-heading-icon {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 42px;
                height: 42px;
                flex-shrink: 0;
                color: var(--primary);
                background: #eff6ff;
                border-radius: 9px;
                font-size: 17px;
            }

            .detail-card-header h2 {
                margin: 0;
                color: var(--text);
                font-size: 16px;
                font-weight: 700;
            }

            .detail-card-header p {
                margin: 5px 0 0;
                color: var(--muted);
                font-size: 12px;
            }

            /* Details Grid */
            .detail-card-body {
                padding: 25px 24px;
            }

            .detail-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 0 25px;
                margin: 0;
            }

            .detail-item {
                min-width: 0;
                padding: 17px 0;
                border-bottom: 1px solid #f0f1f3;
            }

            .detail-item dt {
                margin-bottom: 8px;
                color: #6b7280;
                font-size: 12px;
                font-weight: 550;
            }

            .detail-item dd {
                margin: 0;
                color: #111827;
                font-size: 14px;
                font-weight: 650;
                line-height: 1.6;
                overflow-wrap: anywhere;
            }

            /* Assignment Attachment */
            .attachment-section {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 15px;
                margin: 0 24px 24px;
                padding: 17px;
                background: #f8fafc;
                border: 1px solid var(--border);
                border-radius: 9px;
            }

            .attachment-information {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .attachment-icon {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 42px;
                height: 42px;
                flex-shrink: 0;
                color: var(--primary);
                background: #eff6ff;
                border-radius: 8px;
                font-size: 17px;
            }

            .attachment-information h3 {
                margin: 0;
                color: #111827;
                font-size: 13px;
                font-weight: 700;
            }

            .attachment-information p {
                margin: 5px 0 0;
                color: var(--muted);
                font-size: 12px;
            }

            .attachment-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 10px 14px;
                color: var(--primary);
                background: #fff;
                border: 1px solid #bfdbfe;
                border-radius: 7px;
                font-size: 12px;
                font-weight: 650;
                text-decoration: none;
                transition: .2s;
            }

            .attachment-btn:hover {
                color: #fff;
                background: var(--primary);
                border-color: var(--primary);
            }

            /* Results Table */
            .results-icon {
                color: #047857;
                background: #ecfdf5;
            }

            .results-table-container {
                width: 100%;
                overflow-x: auto;
            }

            .results-table {
                width: 100%;
                border-collapse: collapse;
                background: #fff;
            }

            .results-table thead {
                background: #f9fafb;
            }

            .results-table th {
                padding: 15px 20px;
                color: #6b7280;
                font-size: 11px;
                font-weight: 750;
                letter-spacing: .5px;
                text-align: left;
                white-space: nowrap;
            }

            .results-table td {
                padding: 16px 20px;
                color: #374151;
                font-size: 13px;
                border-top: 1px solid #f0f1f3;
                white-space: nowrap;
            }

            .results-table tbody tr {
                transition: background .2s;
            }

            .results-table tbody tr:hover {
                background: #f9fbff;
            }

            .subject-name {
                color: #111827 !important;
                font-weight: 650;
            }

            .score-value {
                font-weight: 700;
                color: #111827 !important;
            }

            .grade-badge {
                display: inline-block;
                min-width: 32px;
                padding: 5px 9px;
                color: #1d4ed8;
                background: #eff6ff;
                border-radius: 5px;
                font-size: 12px;
                font-weight: 750;
                text-align: center;
            }

            /* Empty Results */
            .empty-results {
                padding: 40px 15px;
                text-align: center;
                white-space: normal;
            }

            .empty-results-icon {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 52px;
                height: 52px;
                margin: 0 auto 13px;
                color: #9ca3af;
                background: #f3f4f6;
                border-radius: 50%;
                font-size: 20px;
            }

            .empty-results h3 {
                margin: 0 0 7px;
                color: #374151;
                font-size: 15px;
            }

            .empty-results p {
                margin: 0;
                color: var(--muted);
                font-size: 13px;
            }

            /* Responsive */
            @media (max-width: 992px) {
                .detail-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 768px) {
                .parent-history-detail {
                    padding: 18px 12px;
                }

                .detail-header {
                    align-items: flex-start;
                }

                .detail-heading h1 {
                    font-size: 23px;
                }

                .detail-actions {
                    width: 100%;
                }

                .detail-btn {
                    flex: 1;
                }

                .detail-card-header {
                    padding: 17px;
                }

                .detail-card-body {
                    padding: 15px 18px;
                }

                .attachment-section {
                    margin: 0 15px 18px;
                }

                .results-table th,
                .results-table td {
                    padding: 13px 15px;
                }
            }

            @media (max-width: 480px) {
                .detail-grid {
                    grid-template-columns: 1fr;
                }

                .detail-item {
                    padding: 13px 0;
                }

                .detail-actions {
                    flex-direction: column;
                    align-items: stretch;
                }

                .detail-btn {
                    width: 100%;
                    flex: none;
                }

                .attachment-section {
                    align-items: flex-start;
                    flex-direction: column;
                }

                .attachment-btn {
                    width: 100%;
                }
            }
        </style>

    @endif

@endsection
