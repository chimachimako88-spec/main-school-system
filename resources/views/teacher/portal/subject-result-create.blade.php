@extends('layouts.teacher')

@section('title', 'Create subject result')

@section('content')
    <section class="result-create-page">
        <header class="result-page-heading">
            <div>
                <a class="result-back-link" href="{{ route('teacher.subject-results.index') }}">
                    <span class="material-icons" aria-hidden="true">arrow_back</span>
                    Back to subject results
                </a>
                <p class="result-eyebrow">ASSESSMENT MANAGEMENT</p>
                <h1>Create subject result</h1>
                <p class="result-intro">Record a student's assessment scores for a class and subject assigned to you.</p>
            </div>
            <span class="result-draft-badge">
                <span class="material-icons" aria-hidden="true">description</span>
                Saved as draft
            </span>
        </header>

        @if ($errors->any())
            <section class="result-alert" role="alert" aria-labelledby="result-error-heading">
                <span class="material-icons" aria-hidden="true">error</span>
                <div>
                    <h2 id="result-error-heading">Please review the form</h2>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif

        @if ($classes->isEmpty())
            <section class="result-empty-state">
                <span class="result-empty-icon" aria-hidden="true">
                    <span class="material-icons" aria-hidden="true">assignment</span>
                </span>
                <h2>Complete assessment setup to continue</h2>
                <p>
                    Results can only be recorded for an exam assigned to one of your classes and its subjects.
                    Ask an administrator to complete any missing setup below.
                </p>
                <ul class="result-setup-checklist">
                    <li @class(['is-ready' => $hasAssignedClassesWithSubjects])>
                        <span class="material-icons" aria-hidden="true">
                            {{ $hasAssignedClassesWithSubjects ? 'check_circle' : 'radio_button_unchecked' }}
                        </span>
                        <span>Assign you to a class and add at least one subject.</span>
                    </li>
                    <li @class(['is-ready' => $hasStudentsInAssignedClasses])>
                        <span class="material-icons" aria-hidden="true">
                            {{ $hasStudentsInAssignedClasses ? 'check_circle' : 'radio_button_unchecked' }}
                        </span>
                        <span>Enroll students in your assigned class.</span>
                    </li>
                    <li @class(['is-ready' => $hasMatchingExams])>
                        <span class="material-icons" aria-hidden="true">
                            {{ $hasMatchingExams ? 'check_circle' : 'radio_button_unchecked' }}
                        </span>
                        <span>Create an exam and assign it to your class and subject.</span>
                    </li>
                </ul>
                <a class="result-secondary-button" href="{{ route('teacher.classes.index') }}">
                    Review my classes
                </a>
            </section>
        @else
            <form id="subjectResultCreateForm" class="result-form"
                method="POST" action="{{ route('teacher.subject-results.store') }}">
                @csrf

                <section class="result-form-card" aria-labelledby="assessment-details-heading">
                    <div class="result-card-heading">
                        <span class="result-section-number">01</span>
                        <div>
                            <h2 id="assessment-details-heading">Assessment details</h2>
                            <p>Choose an assigned class, subject, student, and matching exam.</p>
                        </div>
                    </div>

                    <div class="result-field-grid">
                        <label class="result-field" for="class_id">
                            <span>Class <b aria-hidden="true">*</b></span>
                            <select id="class_id" name="class_id" required>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}"
                                        @selected((string) old('class_id', $classes->first()->id) === (string) $class->id)>
                                        {{ $class->class_name }}{{ $class->section ? ' · '.$class->section : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('class_id')
                                <small class="result-field-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="result-field" for="subject_id">
                            <span>Subject <b aria-hidden="true">*</b></span>
                            <select id="subject_id" name="subject_id" required>
                                @foreach ($classes as $class)
                                    @foreach ($class->subjects as $subject)
                                        <option value="{{ $subject->id }}" data-class="{{ $class->id }}"
                                            @selected((string) old('subject_id') === (string) $subject->id)>
                                            {{ $subject->name }}
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                            @error('subject_id')
                                <small class="result-field-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="result-field" for="student_id">
                            <span>Student <b aria-hidden="true">*</b></span>
                            <select id="student_id" name="student_id" required>
                                @foreach ($classes as $class)
                                    @foreach ($studentsByClass->get($class->id, collect()) as $student)
                                        <option value="{{ $student->id }}" data-class="{{ $class->id }}"
                                            @selected((string) old('student_id') === (string) $student->id)>
                                            {{ $student->full_name }} · {{ $student->student_no }}
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                            @error('student_id')
                                <small class="result-field-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="result-field" for="exam_id">
                            <span>Exam <b aria-hidden="true">*</b></span>
                            <select id="exam_id" name="exam_id" required>
                                @foreach ($classes as $class)
                                    @foreach ($exams as $exam)
                                        @if ($exam->classes->contains('id', $class->id))
                                            @foreach ($class->subjects as $subject)
                                                @if ($exam->subjects->contains('id', $subject->id))
                                                    <option value="{{ $exam->id }}" data-class="{{ $class->id }}"
                                                        data-subject="{{ $subject->id }}"
                                                        @selected((string) old('exam_id') === (string) $exam->id)>
                                                        {{ $exam->name }} · {{ $subject->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        @endif
                                    @endforeach
                                @endforeach
                            </select>
                            @error('exam_id')
                                <small class="result-field-error">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>
                    <p class="result-form-hint">
                        <span class="material-icons" aria-hidden="true">verified_user</span>
                        Only your assigned classes, their students, and matching exams are available.
                    </p>
                </section>

                <section class="result-form-card" aria-labelledby="scores-heading">
                    <div class="result-card-heading">
                        <span class="result-section-number">02</span>
                        <div>
                            <h2 id="scores-heading">Assessment scores</h2>
                            <p>Enter whole-number scores from 0 to 100 for each component.</p>
                        </div>
                    </div>

                    <div class="result-score-grid">
                        <label class="result-field" for="ca_score">
                            <span>Continuous assessment <b aria-hidden="true">*</b></span>
                            <span class="result-score-input">
                                <input id="ca_score" type="number" name="ca_score" min="0" max="100"
                                    step="1" inputmode="numeric" value="{{ old('ca_score') }}" required>
                                <span> / 100</span>
                            </span>
                            @error('ca_score')
                                <small class="result-field-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="result-field" for="exam_score">
                            <span>Exam score <b aria-hidden="true">*</b></span>
                            <span class="result-score-input">
                                <input id="exam_score" type="number" name="exam_score" min="0" max="100"
                                    step="1" inputmode="numeric" value="{{ old('exam_score') }}" required>
                                <span> / 100</span>
                            </span>
                            @error('exam_score')
                                <small class="result-field-error">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>

                    <div class="result-score-preview" aria-live="polite">
                        <span class="result-preview-icon" aria-hidden="true">
                            <span class="material-icons" aria-hidden="true">bar_chart</span>
                        </span>
                        <div>
                            <strong>Score preview</strong>
                            <span>Total score and grade are calculated automatically when saved.</span>
                        </div>
                        <output id="resultScorePreview">— / 200</output>
                    </div>
                </section>

                <footer class="result-form-footer">
                    <p><span class="material-icons" aria-hidden="true">info</span> This result remains a draft for review.</p>
                    <div>
                        <a class="result-secondary-button" href="{{ route('teacher.subject-results.index') }}">Cancel</a>
                        <button class="result-primary-button" type="submit">
                            <span class="material-icons" aria-hidden="true">save</span>
                            Save draft result
                        </button>
                    </div>
                </footer>
            </form>
        @endif
    </section>

    <style>
        .result-create-page {
            --result-ink: #172033;
            --result-muted: #64748b;
            --result-line: #e2e8f0;
            --result-primary: #3156a6;
            color: var(--result-ink);
            margin: 0 auto;
            max-width: 1080px;
            padding: 32px clamp(16px, 4vw, 40px) 48px;
        }

        .result-create-page *,
        .result-create-page *::before,
        .result-create-page *::after {
            box-sizing: border-box;
        }

        .result-create-page .material-icons {
            font-size: 18px;
            line-height: 1;
        }

        .result-page-heading {
            align-items: flex-end;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .result-back-link {
            align-items: center;
            color: var(--result-muted);
            display: inline-flex;
            font-size: 13px;
            font-weight: 600;
            gap: 8px;
            margin-bottom: 22px;
            text-decoration: none;
        }

        .result-back-link:hover {
            color: var(--result-primary);
        }

        .result-eyebrow {
            color: var(--result-primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .12em;
            margin: 0 0 7px;
        }

        .result-page-heading h1 {
            font-size: clamp(25px, 4vw, 34px);
            letter-spacing: -.035em;
            line-height: 1.15;
            margin: 0;
        }

        .result-intro {
            color: var(--result-muted);
            font-size: 14px;
            line-height: 1.6;
            margin: 9px 0 0;
            max-width: 620px;
        }

        .result-draft-badge {
            align-items: center;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 999px;
            color: #1d4ed8;
            display: inline-flex;
            font-size: 12px;
            font-weight: 700;
            gap: 8px;
            padding: 9px 13px;
        }

        .result-form {
            display: grid;
            gap: 16px;
        }

        .result-form-card,
        .result-empty-state {
            background: #fff;
            border: 1px solid var(--result-line);
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(15, 23, 42, .035);
        }

        .result-form-card {
            padding: clamp(18px, 3vw, 26px);
        }

        .result-card-heading {
            align-items: flex-start;
            display: flex;
            gap: 13px;
            margin-bottom: 23px;
        }

        .result-section-number {
            align-items: center;
            background: #eff6ff;
            border-radius: 9px;
            color: var(--result-primary);
            display: inline-flex;
            flex: 0 0 38px;
            font-size: 12px;
            font-weight: 800;
            height: 38px;
            justify-content: center;
        }

        .result-card-heading h2 {
            font-size: 16px;
            letter-spacing: -.01em;
            margin: 1px 0 5px;
        }

        .result-card-heading p {
            color: var(--result-muted);
            font-size: 13px;
            line-height: 1.5;
            margin: 0;
        }

        .result-field-grid,
        .result-score-grid {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .result-field {
            display: grid;
            gap: 8px;
        }

        .result-field>span:first-child {
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .result-field b {
            color: #dc2626;
        }

        .result-field select,
        .result-score-input {
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            color: var(--result-ink);
            min-height: 44px;
            width: 100%;
        }

        .result-field select {
            padding: 0 12px;
        }

        .result-field select:focus,
        .result-score-input:focus-within {
            border-color: #6285d4;
            box-shadow: 0 0 0 3px rgba(49, 86, 166, .12);
            outline: 0;
        }

        .result-score-input {
            align-items: center;
            display: flex;
            padding-right: 12px;
        }

        .result-score-input input {
            background: transparent;
            border: 0;
            color: var(--result-ink);
            flex: 1;
            font: inherit;
            min-width: 0;
            outline: 0;
            padding: 11px 12px;
        }

        .result-score-input>span {
            color: #94a3b8;
            font-size: 12px;
            font-weight: 600;
        }

        .result-field-error {
            color: #b91c1c;
            font-size: 12px;
        }

        .result-form-hint {
            align-items: center;
            color: var(--result-muted);
            display: flex;
            font-size: 12px;
            gap: 8px;
            line-height: 1.5;
            margin: 20px 0 0;
        }

        .result-form-hint i {
            color: #16a34a;
        }

        .result-score-preview {
            align-items: center;
            background: #f8fafc;
            border: 1px solid #edf2f7;
            border-radius: 10px;
            display: flex;
            gap: 12px;
            margin-top: 21px;
            padding: 13px 15px;
        }

        .result-preview-icon {
            align-items: center;
            background: #eaf0ff;
            border-radius: 8px;
            color: var(--result-primary);
            display: inline-flex;
            flex: 0 0 36px;
            height: 36px;
            justify-content: center;
        }

        .result-score-preview>div {
            display: grid;
            flex: 1;
            gap: 3px;
        }

        .result-score-preview strong {
            font-size: 13px;
        }

        .result-score-preview>div span {
            color: var(--result-muted);
            font-size: 12px;
            line-height: 1.45;
        }

        .result-score-preview output {
            color: var(--result-primary);
            font-size: 16px;
            font-weight: 800;
            white-space: nowrap;
        }

        .result-form-footer {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            justify-content: space-between;
            padding: 3px 2px 0;
        }

        .result-form-footer p {
            align-items: center;
            color: var(--result-muted);
            display: flex;
            font-size: 12px;
            gap: 8px;
            margin: 0;
        }

        .result-form-footer>div {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .result-primary-button,
        .result-secondary-button {
            align-items: center;
            border-radius: 8px;
            display: inline-flex;
            font-size: 13px;
            font-weight: 700;
            gap: 8px;
            justify-content: center;
            min-height: 42px;
            padding: 0 15px;
            text-decoration: none;
            transition: background .15s ease, box-shadow .15s ease;
        }

        .result-primary-button {
            background: var(--result-primary);
            border: 1px solid var(--result-primary);
            color: #fff;
            cursor: pointer;
        }

        .result-primary-button:hover {
            background: #244586;
            box-shadow: 0 4px 10px rgba(49, 86, 166, .2);
        }

        .result-secondary-button {
            background: #fff;
            border: 1px solid var(--result-line);
            color: #475569;
        }

        .result-secondary-button:hover {
            background: #f8fafc;
        }

        .result-primary-button:focus-visible,
        .result-secondary-button:focus-visible,
        .result-back-link:focus-visible {
            outline: 3px solid rgba(49, 86, 166, .25);
            outline-offset: 2px;
        }

        .result-alert {
            align-items: flex-start;
            background: #fff7f7;
            border: 1px solid #fecaca;
            border-radius: 10px;
            color: #991b1b;
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
            padding: 15px 17px;
        }

        .result-alert>i {
            margin-top: 3px;
        }

        .result-alert h2 {
            font-size: 13px;
            margin: 0 0 5px;
        }

        .result-alert ul {
            font-size: 12px;
            line-height: 1.6;
            margin: 0;
            padding-left: 18px;
        }

        .result-empty-state {
            align-items: center;
            display: flex;
            flex-direction: column;
            padding: clamp(28px, 6vw, 52px) 24px;
            text-align: center;
        }

        .result-empty-icon {
            align-items: center;
            background: #eff6ff;
            border-radius: 14px;
            color: var(--result-primary);
            display: inline-flex;
            font-size: 21px;
            height: 54px;
            justify-content: center;
            margin-bottom: 17px;
            width: 54px;
        }

        .result-empty-state h2 {
            font-size: 18px;
            margin: 0 0 8px;
        }

        .result-empty-state p {
            color: var(--result-muted);
            font-size: 13px;
            line-height: 1.7;
            margin: 0 0 19px;
            max-width: 540px;
        }

        .result-setup-checklist {
            display: grid;
            gap: 10px;
            list-style: none;
            margin: 0 0 22px;
            max-width: 540px;
            padding: 0;
            text-align: left;
            width: 100%;
        }

        .result-setup-checklist li {
            align-items: flex-start;
            color: #92400e;
            display: flex;
            font-size: 13px;
            gap: 9px;
            line-height: 1.5;
        }

        .result-setup-checklist li.is-ready {
            color: #166534;
        }

        .result-setup-checklist .material-icons {
            color: #d97706;
            flex: 0 0 18px;
            margin-top: 1px;
        }

        .result-setup-checklist li.is-ready .material-icons {
            color: #16a34a;
        }

        @media (max-width: 640px) {
            .result-create-page {
                padding-top: 22px;
            }

            .result-page-heading {
                align-items: flex-start;
                flex-direction: column-reverse;
            }

            .result-field-grid,
            .result-score-grid {
                grid-template-columns: 1fr;
            }

            .result-form-footer,
            .result-form-footer>div {
                align-items: stretch;
                flex-direction: column;
                width: 100%;
            }

            .result-form-footer .result-primary-button,
            .result-form-footer .result-secondary-button {
                width: 100%;
            }

            .result-score-preview {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .result-score-preview output {
                margin-left: 48px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const classSelect = document.getElementById('class_id');
            const subjectSelect = document.getElementById('subject_id');
            const studentSelect = document.getElementById('student_id');
            const examSelect = document.getElementById('exam_id');
            const caScore = document.getElementById('ca_score');
            const examScore = document.getElementById('exam_score');
            const scorePreview = document.getElementById('resultScorePreview');

            if (!classSelect || !subjectSelect || !studentSelect || !examSelect) {
                return;
            }

            function filterOptions(select, isAvailable) {
                let selectedAvailable = false;
                Array.from(select.options).forEach(function(option) {
                    option.hidden = !isAvailable(option);
                    option.disabled = option.hidden;
                    if (!option.hidden && option.selected) {
                        selectedAvailable = true;
                    }
                });

                if (!selectedAvailable) {
                    const firstAvailable = Array.from(select.options).find(function(option) {
                        return !option.hidden;
                    });
                    if (firstAvailable) {
                        firstAvailable.selected = true;
                    }
                }

                select.disabled = !Array.from(select.options).some(function(option) {
                    return !option.hidden;
                });
            }

            function updateAvailableOptions() {
                filterOptions(subjectSelect, function(option) {
                    return option.dataset.class === classSelect.value;
                });
                filterOptions(studentSelect, function(option) {
                    return option.dataset.class === classSelect.value;
                });
                updateAvailableExams();
            }

            function updateAvailableExams() {
                filterOptions(examSelect, function(option) {
                    return option.dataset.class === classSelect.value
                        && option.dataset.subject === subjectSelect.value;
                });
            }

            function updateScorePreview() {
                const ca = caScore.value === '' ? null : Number(caScore.value);
                const exam = examScore.value === '' ? null : Number(examScore.value);
                scorePreview.value = ca === null || exam === null ? '— / 200' : (ca + exam) + ' / 200';
                scorePreview.textContent = scorePreview.value;
            }

            classSelect.addEventListener('change', updateAvailableOptions);
            subjectSelect.addEventListener('change', updateAvailableExams);
            caScore.addEventListener('input', updateScorePreview);
            examScore.addEventListener('input', updateScorePreview);

            updateAvailableOptions();
            updateScorePreview();
        });
    </script>
@endsection
