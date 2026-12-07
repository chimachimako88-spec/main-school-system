@extends('layouts.admin')

@section('title', 'Generate Report Card')

@section('content')

    @php
        // Fallback terms, used when an academic year has no terms of its own.
        $defaultTerms = [
            'first_term' => 'First Term',
            'second_term' => 'Second Term',
            'third_term' => 'Third Term',
        ];

        $selectedResults = array_map('strval', (array) old('subject_result_ids', []));

        $studentPhoto = function ($student) {
            $path = $student->photo ?? ($student->profile_photo ?? ($student->avatar ?? null));
            return $path ? asset('storage/' . ltrim($path, '/')) : null;
        };

        $studentName = function ($student) {
            return trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) ?: 'Student #' . $student->id;
        };

        // Academic years -> their classes and terms
        $academicYearData = $academicYears
            ->map(function ($year) use ($schoolClasses, $defaultTerms) {
                $yearTerms = $year->terms ?? null;
                if ($yearTerms instanceof \Illuminate\Support\Collection) {
                    $yearTerms = $yearTerms->toArray();
                }
                if (!is_array($yearTerms) || empty($yearTerms)) {
                    $yearTerms = $defaultTerms;
                }

                // Supports both ['first_term' => 'First Term'] and ['first_term', 'second_term']
                $termList = [];
                foreach ($yearTerms as $key => $label) {
                    $value = is_string($key) ? $key : (string) $label;
                    $termList[] = [
                        'value' => $value,
                        'label' => is_string($key)
                            ? $label
                            : $defaultTerms[$label] ?? ucwords(str_replace('_', ' ', $label)),
                    ];
                }

                return [
                    'id' => (string) $year->id,
                    'name' => $year->name ?? 'Academic Year #' . $year->id,
                    'terms' => $termList,
                    'classes' => $schoolClasses
                        ->where('academic_year_id', $year->id)
                        ->map(fn($c) => ['id' => (string) $c->id, 'name' => $c->class_name ?? $c->name])
                        ->values(),
                ];
            })
            ->values();

        // Students -> their class + profile
        $studentData = $students
            ->map(
                fn($s) => [
                    'id' => (string) $s->id,
                    'name' => $studentName($s),
                    'admission_no' => $s->admission_no ?? 'ID ' . $s->id,
                    'class_id' => (string) ($s->school_class_id ?? ($s->admission->school_class_id ?? '')),
                    'academic_year_id' => (string) ($s->academic_year_id ?? ''),
                    'photo' => $studentPhoto($s),
                    'gender' => $s->gender ?? null,
                    'dob' => !empty($s->date_of_birth)
                        ? \Illuminate\Support\Carbon::parse($s->date_of_birth)->format('d M Y')
                        : null,
                ],
            )
            ->values();
    @endphp

    <style>
        .report-form-page {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
            --danger: #dc2626;

            padding: 30px;
            color: var(--text);
            max-width: 980px;
        }

        .report-form-page *,
        .report-form-page *::before,
        .report-form-page *::after {
            box-sizing: border-box;
        }

        .report-form-page .breadcrumb {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 22px;
        }

        .report-form-page .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
        }

        .report-form-page .breadcrumb a:hover {
            color: var(--primary);
        }

        .report-form-page .breadcrumb .sep {
            margin: 0 6px;
        }

        .report-form-page .breadcrumb .current {
            color: var(--text);
            font-weight: 600;
        }

        .report-form-page .page-header {
            margin-bottom: 22px;
        }

        .report-form-page .page-header h1 {
            font-size: 24px;
            margin: 0 0 6px;
        }

        .report-form-page .subtitle {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
        }

        .report-form-page .alert-error {
            padding: 14px 16px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #fee2e2;
            color: #991b1b;
            font-size: 13px;
        }

        .report-form-page .alert-error ul {
            margin: 8px 0 0 20px;
            padding: 0;
        }

        .report-form-page .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: visible;
        }

        .report-form-page .card-body {
            padding: 24px;
        }

        .report-form-page .card-footer {
            padding: 18px 24px;
            border-top: 1px solid var(--border);
            background: #f9fafb;
            border-radius: 0 0 12px 12px;
        }

        .report-form-page fieldset {
            border: 0;
            padding: 0;
            margin: 0 0 28px;
            min-width: 0;
        }

        .report-form-page fieldset:last-child {
            margin-bottom: 0;
        }

        .report-form-page legend {
            font-size: 15px;
            font-weight: 700;
            padding: 0 0 12px;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--border);
            width: 100%;
        }

        .report-form-page .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .report-form-page .form-group {
            margin-bottom: 18px;
            min-width: 0;
            position: relative;
        }

        .report-form-page .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .report-form-page .required {
            color: var(--danger);
        }

        .report-form-page .form-hint {
            color: var(--muted);
            font-size: 12px;
            margin: 0 0 8px;
        }

        .report-form-page .form-select,
        .report-form-page .form-input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #fff;
            color: var(--text);
            font-size: 14px;
        }

        .report-form-page .form-select:focus,
        .report-form-page .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
        }

        .report-form-page .form-select:disabled,
        .report-form-page .form-input:disabled {
            background: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .report-form-page .field-error {
            display: block;
            color: var(--danger);
            font-size: 12px;
            margin-top: 6px;
        }

        /* Searchable student dropdown */
        .report-form-page .combo-list {
            position: absolute;
            left: 0;
            right: 0;
            top: 100%;
            z-index: 30;
            margin-top: 4px;
            max-height: 280px;
            overflow-y: auto;
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, .12);
            display: none;
        }

        .report-form-page .combo-list.open {
            display: block;
        }

        .report-form-page .combo-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            cursor: pointer;
            font-size: 14px;
        }

        .report-form-page .combo-item:hover,
        .report-form-page .combo-item.active {
            background: #eff6ff;
        }

        .report-form-page .combo-item small {
            display: block;
            color: var(--muted);
            font-size: 12px;
        }

        .report-form-page .combo-empty {
            padding: 12px;
            color: var(--muted);
            font-size: 13px;
        }

        .report-form-page .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            background: #dbeafe;
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .report-form-page .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Report card preview */
        .report-form-page .rc-preview {
            display: none;
            margin-top: 6px;
            border: 2px solid var(--primary);
            border-radius: 12px;
            padding: 18px;
            background: linear-gradient(135deg, #eff6ff, #fff);
        }

        .report-form-page .rc-preview.show {
            display: flex;
            gap: 18px;
            align-items: center;
        }

        .report-form-page .rc-photo {
            width: 96px;
            height: 112px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #dbeafe;
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: 700;
            color: var(--primary-dark);
        }

        .report-form-page .rc-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .report-form-page .rc-info h3 {
            margin: 0 0 4px;
            font-size: 18px;
        }

        .report-form-page .rc-info p {
            margin: 2px 0;
            font-size: 13px;
            color: var(--muted);
        }

        .report-form-page .rc-info strong {
            color: var(--text);
        }

        .report-form-page .subject-results-list {
            display: grid;
            gap: 10px;
            margin-top: 12px;
        }

        .report-form-page .subject-result-option {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            transition: border-color .15s, background .15s;
        }

        .report-form-page .subject-result-option:hover {
            border-color: #93c5fd;
        }

        .report-form-page .subject-result-option:has(input:checked) {
            border-color: var(--primary);
            background: #eff6ff;
        }

        .report-form-page .subject-result-option input {
            width: 16px;
            height: 16px;
            margin-top: 3px;
            accent-color: var(--primary);
        }

        .report-form-page .subject-result-option label {
            cursor: pointer;
            margin: 0;
            flex: 1;
            font-size: 14px;
        }

        .report-form-page .subject-result-option small {
            display: block;
            color: var(--muted);
            margin-top: 4px;
            font-size: 12px;
        }

        .report-form-page .empty-results,
        .report-form-page .no-match {
            padding: 18px;
            background: #f9fafb;
            border: 1px dashed #d1d5db;
            border-radius: 8px;
            color: var(--muted);
            font-size: 13px;
        }

        .report-form-page .no-match {
            margin-top: 10px;
        }

        .report-form-page .form-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 10px;
        }

        .report-form-page .btn {
            padding: 10px 18px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }

        .report-form-page .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .report-form-page .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .report-form-page .btn-primary:hover {
            background: var(--primary-dark);
        }

        @media (max-width: 700px) {
            .report-form-page {
                padding: 18px;
            }

            .report-form-page .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .report-form-page .form-actions {
                flex-direction: column-reverse;
            }

            .report-form-page .btn {
                justify-content: center;
            }

            .report-form-page .rc-preview.show {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>

    <div class="report-form-page">

        <div class="breadcrumb">
            <a href="{{ route('admin.report-cards.index') }}">Academics</a>
            <span class="sep">/</span>
            <a href="{{ route('admin.report-cards.index') }}">Report cards</a>
            <span class="sep">/</span>
            <span class="current">New</span>
        </div>

        <div class="page-header">
            <h1>New Report Card</h1>
            <p class="subtitle">Choose the academic year first, then the class and student. New report cards start as drafts and stay hidden until scheduled.</p>
        </div>

        {{-- Success/error flash messages are shown by the layout --}}
        @if ($errors->any())
            <div class="alert-error">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="card" action="{{ route('admin.report-cards.store') }}" method="POST" autocomplete="off">
            @csrf

            <div class="card-body">

                <fieldset>
                    <legend>Academic Year, Class &amp; Student</legend>

                    {{-- Step 1: Academic year + Term --}}
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="academic_year_id">Academic Year <span
                                    class="required">*</span></label>
                            <select id="academic_year_id" name="academic_year_id" class="form-select" required>
                                <option value="">Select academic year</option>
                                @foreach ($academicYears as $academicYear)
                                    <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id') === (string) $academicYear->id)>
                                        {{ $academicYear->name ?? 'Academic Year #' . $academicYear->id }}
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_year_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="term">Term <span class="required">*</span></label>
                            <select id="term" name="term" class="form-select" required disabled>
                                <option value="">Select academic year first</option>
                            </select>
                            @error('term')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Step 2: Class + Student --}}
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="school_class_id">Class <span class="required">*</span></label>
                            <select id="school_class_id" name="school_class_id" class="form-select" required disabled>
                                <option value="">Select academic year first</option>
                            </select>
                            @error('school_class_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group" id="studentCombo">
                            <label class="form-label" for="student_search">Student <span class="required">*</span></label>
                            <input type="text" id="student_search" class="form-input" placeholder="Select a class first"
                                disabled>
                            <input type="hidden" id="student_id" name="student_id" value="{{ old('student_id') }}">
                            <div class="combo-list" id="studentList" role="listbox"></div>
                            @error('student_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="teacher_id">Class Teacher</label>
                            <select id="teacher_id" name="teacher_id" class="form-select">
                                <option value="">Select a teacher (optional)</option>
                                @foreach ($teachers as $teacher)
                                    <option value="{{ $teacher->id }}" @selected((string) old('teacher_id') === (string) $teacher->id)>
                                        {{ trim(($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? '')) ?: 'Teacher #' . $teacher->id }}
                                    </option>
                                @endforeach
                            </select>
                            @error('teacher_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Student profile used on the report card --}}
                    <div class="rc-preview" id="rcPreview">
                        <div class="rc-photo" id="rcPhoto"></div>
                        <div class="rc-info">
                            <h3 id="rcName"></h3>
                            <p><strong>Admission No:</strong> <span id="rcAdmission"></span></p>
                            <p><strong>Class:</strong> <span id="rcClass"></span></p>
                            <p><strong>Term / Year:</strong> <span id="rcTermYear"></span></p>
                            <p id="rcGenderRow"><strong>Gender:</strong> <span id="rcGender"></span></p>
                            <p id="rcDobRow"><strong>Date of Birth:</strong> <span id="rcDob"></span></p>
                            <p style="margin-top:8px;font-size:12px;">This profile and photo will appear on the report card.
                            </p>
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Subject Results</legend>

                    <div class="form-group">
                        <p class="form-hint">
                            Select the recorded subject results to attach. The list narrows to the chosen student and class.
                        </p>

                        <div class="subject-results-list" id="subjectResultsList">
                            @forelse ($subjectResults as $subjectResult)
                                <div class="subject-result-option" data-student-id="{{ $subjectResult->student_id ?? '' }}"
                                    data-class-id="{{ $subjectResult->school_class_id ?? '' }}">
                                    <input type="checkbox" id="subject_result_{{ $subjectResult->id }}"
                                        name="subject_result_ids[]" value="{{ $subjectResult->id }}"
                                        @checked(in_array((string) $subjectResult->id, $selectedResults, true))>

                                    <label for="subject_result_{{ $subjectResult->id }}">
                                        <strong>
                                            @if ($subjectResult->relationLoaded('subject') && $subjectResult->subject)
                                                {{ $subjectResult->subject->name ?? ($subjectResult->subject->subject_name ?? 'Subject Result #' . $subjectResult->id) }}
                                            @else
                                                Subject Result #{{ $subjectResult->id }}
                                            @endif
                                        </strong>
                                        <small>
                                            Student ID: {{ $subjectResult->student_id ?? 'Not specified' }}
                                            @if (isset($subjectResult->school_class_id))
                                                &nbsp;|&nbsp; Class ID: {{ $subjectResult->school_class_id }}
                                            @endif
                                        </small>
                                    </label>
                                </div>
                            @empty
                                <div class="empty-results">
                                    No subject results are available yet. Record subject results before generating a report
                                    card.
                                </div>
                            @endforelse
                        </div>

                        <div class="no-match" id="noMatch" style="display:none;">
                            No subject results match this student and class.
                        </div>

                        <div class="no-match" id="pickStudentHint">
                            Choose a student to see their subject results.
                        </div>

                        @error('subject_result_ids')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                        @error('subject_result_ids.*')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </fieldset>

            </div>

            <div class="card-footer">
                <div class="form-actions">
                    <a href="{{ route('admin.report-cards.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Generate Report Card</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const academicYears = @json($academicYearData);
            const students = @json($studentData);
            const existingReportCards = @json($existingReportCards);
            const existingReportCardKeys = new Set(existingReportCards.map(reportCard =>
                `${reportCard.student_id}:${reportCard.academic_year_id}:${reportCard.term}`
            ));

            const old = {
                year: @json((string) old('academic_year_id')),
                term: @json((string) old('term')),
                klass: @json((string) old('school_class_id')),
                student: @json((string) old('student_id')),
            };

            const yearSelect = document.getElementById('academic_year_id');
            const termSelect = document.getElementById('term');
            const classSelect = document.getElementById('school_class_id');
            const studentSearch = document.getElementById('student_search');
            const studentIdInput = document.getElementById('student_id');
            const studentList = document.getElementById('studentList');
            const studentCombo = document.getElementById('studentCombo');

            const preview = document.getElementById('rcPreview');
            const options = document.querySelectorAll('#subjectResultsList .subject-result-option');
            const noMatch = document.getElementById('noMatch');
            const pickHint = document.getElementById('pickStudentHint');

            let activeIndex = -1;
            let currentMatches = [];

            const initials = (name) => name.split(/\s+/).filter(Boolean).slice(0, 2)
                .map(w => w[0].toUpperCase()).join('');

            function setOptions(select, placeholder, items, selected) {
                select.innerHTML = '';
                const first = document.createElement('option');
                first.value = '';
                first.textContent = placeholder;
                select.appendChild(first);
                items.forEach(function(item) {
                    const o = document.createElement('option');
                    o.value = item.value;
                    o.textContent = item.label;
                    if (selected && String(selected) === String(item.value)) o.selected = true;
                    select.appendChild(o);
                });
            }

            function avatarHtml(s) {
                return s.photo ?
                    `<span class="avatar"><img src="${s.photo}" alt=""></span>` :
                    `<span class="avatar">${initials(s.name)}</span>`;
            }

            /* ---------- 1. Academic year -> terms + classes ---------- */
            function onYearChange(restore) {
                const year = academicYears.find(y => y.id === yearSelect.value);

                if (!year) {
                    termSelect.disabled = true;
                    classSelect.disabled = true;
                    setOptions(termSelect, 'Select academic year first', []);
                    setOptions(classSelect, 'Select academic year first', []);
                } else {
                    termSelect.disabled = false;
                    classSelect.disabled = false;
                    setOptions(termSelect, 'Select a term', year.terms.map(t => ({
                        value: t.value,
                        label: t.label
                    })), restore ? old.term : null);
                    setOptions(classSelect,
                        year.classes.length ? 'Select a class' : 'No classes for this year',
                        year.classes.map(c => ({
                            value: c.id,
                            label: c.name
                        })), restore ? old.klass : null);
                }

                onClassChange(restore);
            }

            /* ---------- 2. Class -> students ---------- */
            function studentsForClass() {
                const yearId = yearSelect.value;
                const term = termSelect.value;

                if (!yearId || !term || !classSelect.value) return [];

                return students.filter(s =>
                    s.class_id === classSelect.value &&
                    s.academic_year_id === yearId &&
                    !existingReportCardKeys.has(`${s.id}:${yearId}:${term}`)
                );
            }

            function onClassChange(restore) {
                const hasSelectionContext = !!yearSelect.value && !!termSelect.value && !!classSelect.value;
                studentSearch.disabled = !hasSelectionContext;

                if (!restore) clearStudent();

                if (!hasSelectionContext) {
                    studentSearch.placeholder = !yearSelect.value ?
                        'Select an academic year first' :
                        (!termSelect.value ? 'Select a term first' : 'Select a class first');
                    if (!restore) studentSearch.value = '';
                } else {
                    const count = studentsForClass().length;
                    studentSearch.placeholder = count ?
                        'Search eligible students by name or admission number (' + count + ')' :
                        'No eligible students for this term';
                }

                if (restore && studentIdInput.value) {
                    const s = studentsForClass().find(x => x.id === studentIdInput.value);
                    if (s) selectStudent(s, true);
                    else clearStudent();
                }

                closeList();
                refreshPreview();
                filterSubjectResults();
            }

            /* ---------- 3. Searchable student combobox ---------- */
            function renderList(query) {
                const q = (query || '').trim().toLowerCase();
                currentMatches = studentsForClass().filter(s =>
                    !q || s.name.toLowerCase().includes(q) || String(s.admission_no).toLowerCase().includes(q)
                );
                activeIndex = -1;

                if (!currentMatches.length) {
                    studentList.innerHTML =
                        '<div class="combo-empty">No matching students without a report card for this term.</div>';
                } else {
                    studentList.innerHTML = currentMatches.map((s, i) =>
                        `<div class="combo-item" role="option" data-index="${i}">
                            ${avatarHtml(s)}
                            <span>${escapeHtml(s.name)}<small>${escapeHtml(String(s.admission_no))}</small></span>
                        </div>`
                    ).join('');
                }
                studentList.classList.add('open');
            }

            function escapeHtml(str) {
                const d = document.createElement('div');
                d.textContent = str;
                return d.innerHTML;
            }

            function closeList() {
                studentList.classList.remove('open');
            }

            function clearStudent() {
                studentIdInput.value = '';
                studentSearch.value = '';
            }

            function selectStudent(s, silent) {
                studentIdInput.value = s.id;
                studentSearch.value = s.name + ' — ' + s.admission_no;
                closeList();
                if (!silent) {
                    refreshPreview();
                    filterSubjectResults();
                }
            }

            studentSearch.addEventListener('focus', function() {
                if (!studentSearch.disabled) renderList(studentIdInput.value ? '' : studentSearch.value);
            });

            studentSearch.addEventListener('input', function() {
                // Typing invalidates any previous selection
                if (studentIdInput.value) {
                    studentIdInput.value = '';
                    refreshPreview();
                    filterSubjectResults();
                }
                renderList(studentSearch.value);
            });

            studentSearch.addEventListener('keydown', function(e) {
                const items = studentList.querySelectorAll('.combo-item');
                if (!items.length) return;

                if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    activeIndex = e.key === 'ArrowDown' ?
                        Math.min(activeIndex + 1, items.length - 1) :
                        Math.max(activeIndex - 1, 0);
                    items.forEach((el, i) => el.classList.toggle('active', i === activeIndex));
                    items[activeIndex].scrollIntoView({
                        block: 'nearest'
                    });
                } else if (e.key === 'Enter' && activeIndex >= 0) {
                    e.preventDefault();
                    selectStudent(currentMatches[activeIndex]);
                } else if (e.key === 'Escape') {
                    closeList();
                }
            });

            studentList.addEventListener('mousedown', function(e) {
                const item = e.target.closest('.combo-item');
                if (!item) return;
                e.preventDefault();
                selectStudent(currentMatches[Number(item.dataset.index)]);
            });

            document.addEventListener('click', function(e) {
                if (!studentCombo.contains(e.target)) {
                    closeList();
                    // If text doesn't correspond to a chosen student, reset it
                    if (!studentIdInput.value) studentSearch.value = '';
                }
            });

            /* ---------- 4. Student profile preview (report card) ---------- */
            function refreshPreview() {
                const s = students.find(x => x.id === studentIdInput.value);
                if (!s) {
                    preview.classList.remove('show');
                    return;
                }

                const year = academicYears.find(y => y.id === yearSelect.value);
                const klass = year ? year.classes.find(c => c.id === classSelect.value) : null;
                const term = year ? year.terms.find(t => t.value === termSelect.value) : null;

                document.getElementById('rcPhoto').innerHTML = s.photo ?
                    `<img src="${s.photo}" alt="${escapeHtml(s.name)}">` :
                    initials(s.name);
                document.getElementById('rcName').textContent = s.name;
                document.getElementById('rcAdmission').textContent = s.admission_no;
                document.getElementById('rcClass').textContent = klass ? klass.name : '—';
                document.getElementById('rcTermYear').textContent =
                    (term ? term.label : '—') + ' / ' + (year ? year.name : '—');

                document.getElementById('rcGender').textContent = s.gender || '';
                document.getElementById('rcGenderRow').style.display = s.gender ? '' : 'none';
                document.getElementById('rcDob').textContent = s.dob || '';
                document.getElementById('rcDobRow').style.display = s.dob ? '' : 'none';

                preview.classList.add('show');
            }

            /* ---------- 5. Subject results filter ---------- */
            function filterSubjectResults() {
                const studentId = studentIdInput.value;
                const classId = classSelect.value;
                let shown = 0;

                options.forEach(function(item) {
                    const visible = !!studentId &&
                        (!item.dataset.studentId || item.dataset.studentId === studentId) &&
                        (!classId || !item.dataset.classId || item.dataset.classId === classId);

                    item.style.display = visible ? 'flex' : 'none';

                    if (visible) {
                        shown++;
                    } else {
                        const box = item.querySelector('input[type="checkbox"]');
                        if (box) box.checked = false;
                    }
                });

                pickHint.style.display = options.length > 0 && !studentId ? 'block' : 'none';
                noMatch.style.display = options.length > 0 && studentId && shown === 0 ? 'block' : 'none';
            }

            /* ---------- Events ---------- */
            yearSelect.addEventListener('change', function() {
                onYearChange(false);
            });
            classSelect.addEventListener('change', function() {
                onClassChange(false);
            });
            termSelect.addEventListener('change', function() {
                onClassChange(false);
            });

            // Initial state (also restores old() values after a validation error)
            onYearChange(true);
        });
    </script>

@endsection
