@extends('layouts.admin')

@section('title', 'Create Subject Result')

@section('content')

    <style>
        .subject-result-create {
            --sr-primary: #2563eb;
            --sr-primary-dark: #1d4ed8;
            --sr-bg: #f5f7fb;
            --sr-text: #1f2937;
            --sr-muted: #6b7280;
            --sr-border: #e5e7eb;
            --sr-danger: #dc2626;

            color: var(--sr-text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .subject-result-create * {
            box-sizing: border-box;
        }

        .subject-result-create a {
            text-decoration: none;
        }

        .subject-result-create .sr-content {
            max-width: 1250px;
            margin: 0 auto;
            padding: 28px;
        }

        .subject-result-create .sr-breadcrumb {
            color: var(--sr-muted);
            font-size: 13px;
            margin-bottom: 20px;
        }

        .subject-result-create .sr-breadcrumb a {
            color: var(--sr-primary);
        }

        .subject-result-create .sr-page-title {
            margin-bottom: 25px;
        }

        .subject-result-create .sr-page-title h1 {
            margin: 0;
            font-size: 25px;
            font-weight: 700;
        }

        .subject-result-create .sr-page-title p {
            margin: 6px 0 0;
            color: var(--sr-muted);
            font-size: 14px;
        }

        .subject-result-create .sr-card {
            background: #fff;
            border: 1px solid var(--sr-border);
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .subject-result-create .sr-card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--sr-border);
        }

        .subject-result-create .sr-card-header h3 {
            margin: 0;
            font-size: 16px;
        }

        .subject-result-create .sr-card-header p {
            margin: 5px 0 0;
            color: var(--sr-muted);
            font-size: 12px;
        }

        .subject-result-create .sr-card-body {
            padding: 22px;
        }

        .subject-result-create .sr-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .subject-result-create .sr-form-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .subject-result-create .sr-form-group.full {
            grid-column: 1 / -1;
        }

        .subject-result-create label {
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
        }

        .subject-result-create .sr-required {
            color: var(--sr-danger);
        }

        .subject-result-create input,
        .subject-result-create select,
        .subject-result-create textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: var(--sr-text);
            font-family: inherit;
            font-size: 13px;
        }

        .subject-result-create input:focus,
        .subject-result-create select:focus,
        .subject-result-create textarea:focus {
            border-color: var(--sr-primary);
            box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
        }

        .subject-result-create input[readonly] {
            background: #f9fafb;
            color: #4b5563;
        }

        .subject-result-create .sr-help {
            margin-top: 5px;
            color: var(--sr-muted);
            font-size: 11px;
            line-height: 1.5;
        }

        .subject-result-create .sr-field-error {
            margin-top: 6px;
            color: var(--sr-danger);
            font-size: 12px;
        }

        .subject-result-create .sr-score-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
        }

        .subject-result-create .sr-score-box {
            min-width: 0;
            padding: 17px;
            border: 1px solid var(--sr-border);
            border-radius: 8px;
            background: #fafafa;
        }

        .subject-result-create .sr-score-box label {
            display: block;
            color: #4b5563;
        }

        .subject-result-create .sr-score-box input {
            margin-top: 5px;
        }

        .subject-result-create .sr-calculated {
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .subject-result-create .sr-calculated strong {
            display: block;
            margin-top: 7px;
            color: var(--sr-primary);
            font-size: 25px;
            overflow-wrap: anywhere;
        }

        .subject-result-create .sr-preview {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-top: 20px;
            padding: 20px;
            border: 1px solid var(--sr-border);
            border-radius: 8px;
            background: #f9fafb;
        }

        .subject-result-create .sr-preview-item span {
            display: block;
            color: var(--sr-muted);
            font-size: 12px;
        }

        .subject-result-create .sr-preview-item strong {
            display: block;
            margin-top: 5px;
            font-size: 17px;
            overflow-wrap: anywhere;
        }

        .subject-result-create .sr-alert {
            margin-bottom: 18px;
            padding: 13px 16px;
            border-radius: 7px;
            font-size: 13px;
        }

        .subject-result-create .sr-alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .subject-result-create .sr-alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .subject-result-create .sr-alert ul {
            margin: 8px 0 0 18px;
        }

        .subject-result-create .sr-error {
            display: none;
            margin-top: 15px;
            color: var(--sr-danger);
            font-size: 12px;
        }

        .subject-result-create .sr-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 5px;
        }

        .subject-result-create .sr-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s ease;
        }

        .subject-result-create .sr-btn-primary {
            background: var(--sr-primary);
            color: #fff;
        }

        .subject-result-create .sr-btn-primary:hover {
            background: var(--sr-primary-dark);
            color: #fff;
        }

        .subject-result-create .sr-btn-secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .subject-result-create .sr-btn-secondary:hover {
            background: #e5e7eb;
        }

        .subject-result-create .sr-btn:disabled {
            opacity: .65;
            cursor: not-allowed;
        }

        @media (max-width: 900px) {

            .subject-result-create .sr-score-grid,
            .subject-result-create .sr-preview {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .subject-result-create .sr-content {
                padding: 18px 12px;
            }

            .subject-result-create .sr-form-grid,
            .subject-result-create .sr-score-grid,
            .subject-result-create .sr-preview {
                grid-template-columns: 1fr;
            }

            .subject-result-create .sr-card-body {
                padding: 16px;
            }

            .subject-result-create .sr-actions {
                flex-direction: column-reverse;
            }

            .subject-result-create .sr-btn {
                width: 100%;
            }
        }
    </style>

    <div class="subject-result-create">
        <section class="sr-content">

            <div class="sr-breadcrumb">
                <a href="{{ route('admin.subject-results.index') }}">
                    Subject Results
                </a>
                &nbsp;/&nbsp; Add Result
            </div>

            <div class="sr-page-title">
                <h1>Add Subject Result</h1>
                <p>Enter the student's academic result for a subject.</p>
            </div>

            @if (session('success'))
                <div class="sr-alert sr-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="sr-alert sr-alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="sr-alert sr-alert-error">
                    <strong>Please correct the following errors:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="subjectResultForm" method="POST" action="{{ route('admin.subject-results.store') }}">
                @csrf

                <div class="sr-card">
                    <div class="sr-card-header">
                        <h3>Student &amp; Examination Information</h3>
                        <p>Select the student, subject and examination session.</p>
                    </div>

                    <div class="sr-card-body">
                        <div class="sr-form-grid">

                            <div class="sr-form-group">
                                <label for="student_id">
                                    Student <span class="sr-required">*</span>
                                </label>

                                <select id="student_id" name="student_id" required>
                                    <option value="">Select student</option>

                                    @foreach ($students as $student)
                                        <option value="{{ $student->id }}"
                                            data-student-number="{{ $student->student_no ?? '' }}"
                                            data-admission-number="{{ $student->admission_no ?? '' }}"
                                            @selected((string) old('student_id') === (string) $student->id)>
                                            {{ trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) }}
                                            — {{ $student->student_no ?? ($student->admission_no ?? 'No student number') }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('student_id')
                                    <span class="sr-field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="sr-form-group">
                                <label for="admissionNo">Student Number</label>
                                <input type="text" id="admissionNo" readonly placeholder="Select a student">
                                <span class="sr-help">
                                    Automatically displayed from the selected student.
                                </span>
                            </div>

                            <div class="sr-form-group">
                                <label for="subject_id">
                                    Subject <span class="sr-required">*</span>
                                </label>

                                <select id="subject_id" name="subject_id" required>
                                    <option value="">Select subject</option>

                                    @foreach ($subjects as $subject)
                                        <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>
                                            {{ $subject->name }}
                                            @if ($subject->code)
                                                ({{ $subject->code }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>

                                @error('subject_id')
                                    <span class="sr-field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="sr-form-group">
                                <label for="exam_id">
                                    Exam Session <span class="sr-required">*</span>
                                </label>

                                <select id="exam_id" name="exam_id" required>
                                    <option value="">Select exam session</option>

                                    @foreach ($exams as $exam)
                                        <option value="{{ $exam->id }}"
                                            data-academic-year="{{ $exam->academic_year ?? ($exam->academic_year_name ?? '') }}"
                                            data-term="{{ $exam->term ?? '' }}" @selected((string) old('exam_id') === (string) $exam->id)>
                                            {{ $exam->name ?? ($exam->exam_name ?? 'Exam #' . $exam->id) }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('exam_id')
                                    <span class="sr-field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="sr-form-group">
                                <label for="academicYear">Academic Year</label>
                                <input type="text" id="academicYear" readonly placeholder="Select an exam">
                            </div>

                            <div class="sr-form-group">
                                <label for="term">Term</label>
                                <input type="text" id="term" readonly placeholder="Select an exam">
                            </div>

                            <div class="sr-form-group">
                                <label for="status">Result Status</label>

                                <select id="status" name="status">
                                    @foreach ($statuses as $status)
                                        @php
                                            $statusValue =
                                                $status instanceof \BackedEnum ? $status->value : (string) $status;

                                            $statusLabel =
                                                is_object($status) && method_exists($status, 'label')
                                                    ? $status->label()
                                                    : \Illuminate\Support\Str::headline($statusValue);
                                        @endphp

                                        <option value="{{ $statusValue }}" @selected((string) old('status', $statuses[0]->value ?? ($statuses[0] ?? '')) === (string) $statusValue)>
                                            {{ $statusLabel }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('status')
                                    <span class="sr-field-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <div class="sr-card">
                    <div class="sr-card-header">
                        <h3>Score Entry</h3>
                        <p>
                            CA is out of 40 marks and the examination is out of 60 marks.
                        </p>
                    </div>

                    <div class="sr-card-body">
                        <div class="sr-score-grid">

                            <div class="sr-score-box">
                                <label for="ca_score">CA Score / 40</label>

                                <input type="number" id="ca_score" name="ca_score" min="0" max="40"
                                    step="1" value="{{ old('ca_score') }}" placeholder="0 - 40" required>

                                @error('ca_score')
                                    <span class="sr-field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="sr-score-box">
                                <label for="exam_score">Exam Score / 60</label>

                                <input type="number" id="exam_score" name="exam_score" min="0" max="60"
                                    step="1" value="{{ old('exam_score') }}" placeholder="0 - 60" required>

                                @error('exam_score')
                                    <span class="sr-field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="sr-score-box sr-calculated">
                                <label>Total / 100</label>
                                <strong id="totalScore">0</strong>
                            </div>

                            <div class="sr-score-box sr-calculated">
                                <label>Grade</label>
                                <strong id="grade">-</strong>
                            </div>

                        </div>

                        <div class="sr-preview">
                            <div class="sr-preview-item">
                                <span>Grade Point</span>
                                <strong id="gradePoint">-</strong>
                            </div>

                            <div class="sr-preview-item">
                                <span>Remark</span>
                                <strong id="remark">-</strong>
                            </div>

                            <div class="sr-preview-item">
                                <span>Maximum Score</span>
                                <strong>100</strong>
                            </div>

                            <div class="sr-preview-item">
                                <span>Pass Mark</span>
                                <strong>40</strong>
                            </div>
                        </div>

                        <div id="scoreError" class="sr-error" role="alert"></div>
                    </div>
                </div>

                <div class="sr-actions">
                    <a href="{{ route('admin.subject-results.index') }}" class="sr-btn sr-btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="sr-btn sr-btn-primary" id="saveResultButton">
                        Save Result
                    </button>
                </div>
            </form>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const studentSelect = document.getElementById('student_id');
            const examSelect = document.getElementById('exam_id');

            const caInput = document.getElementById('ca_score');
            const examScoreInput = document.getElementById('exam_score');

            const scoreError = document.getElementById('scoreError');
            const form = document.getElementById('subjectResultForm');

            function updateStudentInformation() {
                const selectedOption = studentSelect.options[studentSelect.selectedIndex];

                document.getElementById('admissionNo').value =
                    selectedOption?.dataset.studentNumber ||
                    selectedOption?.dataset.admissionNumber ||
                    '';
            }

            function updateExamInformation() {
                const selectedOption = examSelect.options[examSelect.selectedIndex];

                document.getElementById('academicYear').value =
                    selectedOption?.dataset.academicYear || '';

                document.getElementById('term').value =
                    selectedOption?.dataset.term || '';
            }

            function calculateResult() {
                const caValue = caInput.value;
                const examValue = examScoreInput.value;

                const ca = caValue === '' ? 0 : Number(caValue);
                const examScore = examValue === '' ? 0 : Number(examValue);
                const total = ca + examScore;

                let grade = '-';
                let gradePoint = '-';
                let remark = '-';

                const hasScores = caValue !== '' || examValue !== '';

                if (hasScores) {
                    if (total >= 80) {
                        grade = 'A';
                        gradePoint = 5;
                        remark = 'Excellent';
                    } else if (total >= 70) {
                        grade = 'B';
                        gradePoint = 4;
                        remark = 'Very Good';
                    } else if (total >= 60) {
                        grade = 'C';
                        gradePoint = 3;
                        remark = 'Good';
                    } else if (total >= 50) {
                        grade = 'D';
                        gradePoint = 2;
                        remark = 'Pass';
                    } else if (total >= 40) {
                        grade = 'E';
                        gradePoint = 1;
                        remark = 'Fair';
                    } else {
                        grade = 'F';
                        gradePoint = 0;
                        remark = 'Fail';
                    }
                }

                document.getElementById('totalScore').textContent =
                    hasScores ? total : '0';

                document.getElementById('grade').textContent = grade;
                document.getElementById('gradePoint').textContent = gradePoint;
                document.getElementById('remark').textContent = remark;
            }

            function validateScores() {
                const ca = caInput.value === '' ? NaN : Number(caInput.value);
                const examScore = examScoreInput.value === '' ?
                    NaN :
                    Number(examScoreInput.value);

                if (Number.isNaN(ca) || ca < 0 || ca > 40) {
                    scoreError.textContent = 'CA score must be between 0 and 40.';
                    scoreError.style.display = 'block';
                    caInput.focus();
                    return false;
                }

                if (Number.isNaN(examScore) || examScore < 0 || examScore > 60) {
                    scoreError.textContent = 'Exam score must be between 0 and 60.';
                    scoreError.style.display = 'block';
                    examScoreInput.focus();
                    return false;
                }

                scoreError.textContent = '';
                scoreError.style.display = 'none';

                return true;
            }

            studentSelect.addEventListener('change', updateStudentInformation);
            examSelect.addEventListener('change', updateExamInformation);

            caInput.addEventListener('input', function() {
                calculateResult();
                scoreError.style.display = 'none';
            });

            examScoreInput.addEventListener('input', function() {
                calculateResult();
                scoreError.style.display = 'none';
            });

            form.addEventListener('submit', function(event) {
                if (!validateScores()) {
                    event.preventDefault();
                }
            });

            updateStudentInformation();
            updateExamInformation();
            calculateResult();
        });
    </script>

@endsection
