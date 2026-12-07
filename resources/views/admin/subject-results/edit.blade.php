@extends('layouts.admin')

@section('title', 'Edit Subject Result')

@section('content')

    <style>
        .result-edit-page {
            padding: 28px;
            color: #1f2937;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .result-edit-page *,
        .result-edit-page *::before,
        .result-edit-page *::after {
            box-sizing: border-box;
        }

        .result-edit-page .breadcrumb {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .result-edit-page .breadcrumb a {
            color: #2563eb;
            text-decoration: none;
        }

        .result-edit-page .page-heading {
            margin-bottom: 24px;
        }

        .result-edit-page .page-heading h1 {
            font-size: 25px;
            margin: 0;
        }

        .result-edit-page .page-heading p {
            color: #6b7280;
            margin-top: 7px;
        }

        .result-edit-page .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .result-edit-page .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
        }

        .result-edit-page .card-header h3 {
            font-size: 16px;
            margin: 0;
        }

        .result-edit-page .card-body {
            padding: 22px;
        }

        .result-edit-page .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .result-edit-page .form-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .result-edit-page label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .result-edit-page input,
        .result-edit-page select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            background: #fff;
            color: #1f2937;
        }

        .result-edit-page input:focus,
        .result-edit-page select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
        }

        .result-edit-page input[readonly] {
            background: #f9fafb;
            color: #4b5563;
        }

        .result-edit-page .scores {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
        }

        .result-edit-page .score-box {
            background: #fafafa;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 17px;
            min-width: 0;
        }

        .result-edit-page .score-box label {
            display: block;
            color: #6b7280;
        }

        .result-edit-page .score-box input {
            margin-top: 5px;
        }

        .result-edit-page .calculated {
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .result-edit-page .calculated strong {
            display: block;
            margin-top: 7px;
            color: #2563eb;
            font-size: 25px;
            overflow-wrap: anywhere;
        }

        .result-edit-page .preview {
            margin-top: 20px;
            padding: 20px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .result-edit-page .preview span {
            display: block;
            color: #6b7280;
            font-size: 12px;
        }

        .result-edit-page .preview strong {
            display: block;
            margin-top: 5px;
            font-size: 17px;
            overflow-wrap: anywhere;
        }

        .result-edit-page .actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
        }

        .result-edit-page .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
        }

        .result-edit-page .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .result-edit-page .btn-primary:hover {
            background: #1d4ed8;
        }

        .result-edit-page .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .result-edit-page .field-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .result-edit-page .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .result-edit-page .alert-error {
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .result-edit-page .status-note {
            margin-top: 7px;
            color: #6b7280;
            font-size: 12px;
        }

        @media (max-width: 900px) {
            .result-edit-page .scores {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .result-edit-page {
                padding: 18px;
            }

            .result-edit-page .form-grid,
            .result-edit-page .scores,
            .result-edit-page .preview {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <main class="result-edit-page">

        <div class="breadcrumb">
            <a href="{{ route('admin.subject-results.index') }}">
                Subject Results
            </a>
            &nbsp;/&nbsp; Edit Result
        </div>

        <div class="page-heading">
            <h1>Edit Subject Result</h1>
            <p>Update the student's subject result.</p>
        </div>

        @if (session('success'))
            <div class="alert" style="background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Please correct the following errors:</strong>
                <ul style="margin:8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="editSubjectResultForm" action="{{ route('admin.subject-results.update', $result) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card-header">
                    <h3>Result Information</h3>
                </div>

                <div class="card-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="resultId">Result ID</label>
                            <input type="text" id="resultId" value="{{ $result->id }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="student">Student</label>
                            <input type="text" id="student"
                                value="{{ $result->student
                                    ? trim($result->student->first_name . ' ' . $result->student->last_name)
                                    : 'Student not found' }}"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label for="admissionNo">Admission Number</label>
                            <input type="text" id="admissionNo"
                                value="{{ $result->student->admission_no ?? ($result->student->student_no ?? 'N/A') }}"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label for="className">Class</label>
                            <input type="text" id="className"
                                value="{{ $result->student->schoolClass->name ?? ($result->student->schoolClass->class_name ?? 'N/A') }}"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" value="{{ $result->subject->name ?? 'Subject not found' }}"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label for="examSession">Exam Session</label>
                            <input type="text" id="examSession"
                                value="{{ $result->exam->name ?? ($result->exam->title ?? 'N/A') }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="academicYear">Academic Year</label>
                            <input type="text" id="academicYear"
                                value="{{ $result->exam->academicYear->name ?? ($result->exam->academic_year ?? 'N/A') }}"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label for="term">Term</label>
                            <input type="text" id="term"
                                value="{{ $result->exam->term->label() ?? ($result->exam->term ?? 'N/A') }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>

                            <select id="status" name="status" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $result->status?->value ?? $result->status) === $status->value)>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>

                            @error('status')
                                <span class="field-error">{{ $message }}</span>
                            @enderror

                            <span class="status-note">
                                Published results cannot be edited through this controller.
                            </span>
                        </div>

                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3>Score Information</h3>
                </div>

                <div class="card-body">

                    <div class="scores">

                        <div class="score-box">
                            <label for="caScore">CA Score / 40</label>
                            <input type="number" id="caScore" name="ca_score" min="0" max="40"
                                step="0.01" value="{{ old('ca_score', $result->ca_score) }}" required>

                            @error('ca_score')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="score-box">
                            <label for="examScore">Exam Score / 60</label>
                            <input type="number" id="examScore" name="exam_score" min="0" max="60"
                                step="0.01" value="{{ old('exam_score', $result->exam_score) }}" required>

                            @error('exam_score')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="score-box calculated">
                            <label>Total / 100</label>
                            <strong id="total">0</strong>
                        </div>

                        <div class="score-box calculated">
                            <label>Grade</label>
                            <strong id="grade">-</strong>
                        </div>

                    </div>

                    <div class="preview">
                        <div>
                            <span>Grade Point</span>
                            <strong id="gradePoint">-</strong>
                        </div>

                        <div>
                            <span>Remark</span>
                            <strong id="remark">-</strong>
                        </div>

                        <div>
                            <span>Pass Mark</span>
                            <strong>40</strong>
                        </div>
                    </div>

                    <p class="status-note">
                        Total, grade, grade point, and remark are previews.
                        The controller or model must calculate and save these values
                        if your database stores them.
                    </p>

                </div>
            </div>

            <div class="actions">
                <a href="{{ route('admin.subject-results.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Result
                </button>
            </div>

        </form>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const caInput = document.getElementById('caScore');
            const examInput = document.getElementById('examScore');

            const totalOutput = document.getElementById('total');
            const gradeOutput = document.getElementById('grade');
            const pointOutput = document.getElementById('gradePoint');
            const remarkOutput = document.getElementById('remark');
            const form = document.getElementById('editSubjectResultForm');

            function calculate() {
                const ca = Number(caInput.value) || 0;
                const exam = Number(examInput.value) || 0;
                const total = ca + exam;

                let grade;
                let point;
                let remark;

                if (total >= 80) {
                    grade = 'A';
                    point = 5;
                    remark = 'Excellent';
                } else if (total >= 70) {
                    grade = 'B';
                    point = 4;
                    remark = 'Very Good';
                } else if (total >= 60) {
                    grade = 'C';
                    point = 3;
                    remark = 'Good';
                } else if (total >= 50) {
                    grade = 'D';
                    point = 2;
                    remark = 'Pass';
                } else if (total >= 40) {
                    grade = 'E';
                    point = 1;
                    remark = 'Fair';
                } else {
                    grade = 'F';
                    point = 0;
                    remark = 'Fail';
                }

                totalOutput.textContent = total.toFixed(2).replace(/\.00$/, '');
                gradeOutput.textContent = grade;
                pointOutput.textContent = point;
                remarkOutput.textContent = remark;
            }

            caInput.addEventListener('input', calculate);
            examInput.addEventListener('input', calculate);

            calculate();

            form.addEventListener('submit', function(event) {
                const ca = Number(caInput.value);
                const exam = Number(examInput.value);

                if (
                    caInput.value.trim() === '' ||
                    !Number.isFinite(ca) ||
                    ca < 0 ||
                    ca > 40
                ) {
                    event.preventDefault();
                    caInput.setCustomValidity('CA score must be between 0 and 40.');
                    caInput.reportValidity();
                    caInput.setCustomValidity('');
                    return;
                }

                if (
                    examInput.value.trim() === '' ||
                    !Number.isFinite(exam) ||
                    exam < 0 ||
                    exam > 60
                ) {
                    event.preventDefault();
                    examInput.setCustomValidity('Exam score must be between 0 and 60.');
                    examInput.reportValidity();
                    examInput.setCustomValidity('');
                }
            });
        });
    </script>

@endsection
