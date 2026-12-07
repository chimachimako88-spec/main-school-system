@extends('layouts.admin')

@section('title', 'Create Attendance')

@section('content')
    @php
        $selectedYear = old('academic_year_id', $academicYears->firstWhere('is_current', true)?->id);
        $selectedClass = old('school_class_id');

        $statusOptions = [
            'present' => 'Present',
            'absent' => 'Absent',
            'late' => 'Late',
            'excused' => 'Excused',
        ];

        // Classes passed to JavaScript so the Class dropdown can follow the selected academic year.
        $classOptions = $classes
            ->map(
                fn($schoolClass) => [
                    'id' => $schoolClass->id,
                    'name' => $schoolClass->class_name . ($schoolClass->section ? ' - ' . $schoolClass->section : ''),
                    'academic_year_id' => $schoolClass->academic_year_id,
                ],
            )
            ->values();
    @endphp

    <style>
        .attendance-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px;
            color: #1f2937;
        }

        .attendance-page * {
            box-sizing: border-box;
        }

        .attendance-page .page-header {
            margin-bottom: 24px;
        }

        .attendance-page h1 {
            margin: 0 0 8px;
            font-size: 26px;
        }

        .attendance-page .muted {
            margin: 0;
            color: #6b7280;
            font-size: 13px;
        }

        .attendance-card {
            margin-bottom: 22px;
            overflow: hidden;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .attendance-card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: 700;
        }

        .attendance-card-body {
            padding: 22px;
        }

        .attendance-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .attendance-field {
            min-width: 0;
        }

        .attendance-field label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .attendance-field .required {
            color: #dc2626;
        }

        .attendance-field input,
        .attendance-field select {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            background: #fff;
            color: #1f2937;
            font-size: 13px;
        }

        .attendance-field input:focus,
        .attendance-field select:focus {
            outline: 2px solid #c7d2fe;
            border-color: #4f46e5;
        }

        .attendance-field select:disabled {
            background: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .attendance-hint {
            display: block;
            margin-top: 6px;
            color: #6b7280;
            font-size: 12px;
        }

        .attendance-error {
            margin: 5px 0 0;
            color: #dc2626;
            font-size: 12px;
        }

        .attendance-alert {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
            color: #991b1b;
            background: #fee2e2;
        }

        .attendance-alert ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        .attendance-summary {
            padding: 14px 20px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            color: #4b5563;
            font-size: 13px;
        }

        .attendance-table-wrap {
            overflow-x: auto;
        }

        .attendance-table {
            width: 100%;
            min-width: 640px;
            border-collapse: collapse;
        }

        .attendance-table th,
        .attendance-table td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
            font-size: 13px;
        }

        .attendance-table th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .attendance-table tr[hidden] {
            display: none !important;
        }

        .student-name {
            font-weight: 600;
        }

        .student-number {
            color: #6b7280;
        }

        .attendance-status-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .attendance-status-btn {
            padding: 7px 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #fff;
            color: #374151;
            cursor: pointer;
            font-size: 12px;
        }

        .attendance-status-btn:hover {
            background: #f9fafb;
        }

        .attendance-status-btn.active-present {
            background: #dcfce7;
            color: #166534;
            border-color: #86efac;
        }

        .attendance-status-btn.active-absent {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fca5a5;
        }

        .attendance-status-btn.active-late {
            background: #fef3c7;
            color: #92400e;
            border-color: #fcd34d;
        }

        .attendance-status-btn.active-excused {
            background: #dbeafe;
            color: #1d4ed8;
            border-color: #93c5fd;
        }

        .attendance-remarks {
            margin-top: 8px;
            min-width: 180px;
        }

        .attendance-remarks input {
            width: 100%;
            padding: 8px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 12px;
        }

        .attendance-empty {
            padding: 30px;
            text-align: center;
            color: #6b7280;
        }

        .attendance-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .attendance-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 11px 17px;
            border: 0;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .attendance-btn:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .attendance-btn-primary {
            background: #4f46e5;
            color: #fff;
        }

        .attendance-btn-primary:hover:not(:disabled) {
            background: #4338ca;
        }

        .attendance-btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .attendance-btn-success {
            background: #059669;
            color: #fff;
        }

        @media (max-width: 600px) {
            .attendance-page {
                padding: 15px;
            }

            .attendance-grid {
                grid-template-columns: 1fr;
            }

            .attendance-actions {
                flex-direction: column;
            }

            .attendance-btn {
                width: 100%;
            }
        }
    </style>

    <main class="attendance-page">
        <header class="page-header">
            <h1>Mark Attendance</h1>
            <p class="muted">Select the academic year and class, then mark each student's attendance.</p>
        </header>

        @if ($errors->any())
            <div class="attendance-alert" role="alert">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="attendanceForm" action="{{ route('admin.attendances.store') }}" method="POST">
            @csrf

            <section class="attendance-card">
                <div class="attendance-card-header">Attendance Information</div>

                <div class="attendance-card-body">
                    <div class="attendance-grid">

                        <div class="attendance-field">
                            <label for="attendance_date">Attendance Date <span class="required">*</span></label>
                            <input type="date" id="attendance_date" name="attendance_date"
                                value="{{ old('attendance_date', now()->toDateString()) }}"
                                max="{{ now()->toDateString() }}" required>
                            @error('attendance_date')
                                <p class="attendance-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Academic year controls which classes are listed --}}
                        <div class="attendance-field">
                            <label for="academic_year_id">Academic Year <span class="required">*</span></label>
                            <select id="academic_year_id" name="academic_year_id" required>
                                <option value="">Select Academic Year</option>
                                @foreach ($academicYears as $academicYear)
                                    <option value="{{ $academicYear->id }}" @selected((string) $selectedYear === (string) $academicYear->id)>
                                        {{ $academicYear->name ?? 'Academic Year #' . $academicYear->id }}
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_year_id')
                                <p class="attendance-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Class (filled by JavaScript based on the selected academic year) --}}
                        <div class="attendance-field">
                            <label for="school_class_id">Class <span class="required">*</span></label>
                            <select id="school_class_id" name="school_class_id" required disabled>
                                <option value="">Select an academic year first</option>
                            </select>
                            <span id="classHint" class="attendance-hint"></span>
                            @error('school_class_id')
                                <p class="attendance-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="attendance-field">
                            <label for="subject_id">Subject</label>
                            <select id="subject_id" name="subject_id">
                                <option value="">General Attendance</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>
                                        {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('subject_id')
                                <p class="attendance-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>
            </section>

            <section class="attendance-card">
                <div class="attendance-card-header">Student Attendance</div>

                <div id="studentSummary" class="attendance-summary" aria-live="polite">
                    Select an academic year and class to display students.
                </div>

                <div class="attendance-table-wrap">
                    <table class="attendance-table" id="studentsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Student Number</th>
                                <th>Attendance Status / Remarks</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($students as $student)
                                @php
                                    $studentName = trim(
                                        ($student->first_name ?? '') . ' ' . ($student->last_name ?? ''),
                                    );

                                    if ($studentName === '') {
                                        $studentName = $student->name ?? 'Student #' . $student->id;
                                    }

                                    $studentNumber =
                                        $student->admission_no ??
                                        ($student->student_no ?? ($student->admission_id ?? $student->id));

                                    $currentStatus = old('records.' . $student->id . '.status', 'present');

                                    if (!array_key_exists($currentStatus, $statusOptions)) {
                                        $currentStatus = 'present';
                                    }

                                    $currentRemarks = old('records.' . $student->id . '.remarks', '');

                                    // The class the student belongs to (school_class_id, falling back to class_id).
                                    $studentClassId = $student->school_class_id ?? ($student->class_id ?? '');
                                @endphp

                                <tr class="student-row" data-class-id="{{ $studentClassId }}" hidden>
                                    <td class="row-number"></td>

                                    <td>
                                        <div class="student-name">{{ $studentName }}</div>
                                    </td>

                                    <td class="student-number">{{ $studentNumber }}</td>

                                    <td>
                                        {{-- Inputs stay disabled until the row is shown, so hidden students are never submitted --}}
                                        <input type="hidden" name="records[{{ $student->id }}][student_id]"
                                            value="{{ $student->id }}" disabled>

                                        <input type="hidden" name="records[{{ $student->id }}][status]"
                                            class="attendance-status" value="{{ $currentStatus }}" disabled>

                                        <div class="attendance-status-buttons">
                                            @foreach ($statusOptions as $statusValue => $statusLabel)
                                                <button type="button"
                                                    class="attendance-status-btn {{ $currentStatus === $statusValue ? 'active-' . $statusValue : '' }}"
                                                    data-status="{{ $statusValue }}"
                                                    aria-pressed="{{ $currentStatus === $statusValue ? 'true' : 'false' }}">
                                                    {{ $statusLabel }}
                                                </button>
                                            @endforeach
                                        </div>

                                        <div class="attendance-remarks">
                                            <input type="text" name="records[{{ $student->id }}][remarks]"
                                                value="{{ $currentRemarks }}" maxlength="255"
                                                placeholder="Optional remarks" aria-label="Remarks for {{ $studentName }}"
                                                disabled>
                                        </div>

                                        @error('records.' . $student->id . '.status')
                                            <p class="attendance-error">{{ $message }}</p>
                                        @enderror
                                    </td>
                                </tr>
                            @endforeach

                            <tr id="emptyStudentRow">
                                <td colspan="4" class="attendance-empty" id="emptyStudentMessage">
                                    Select an academic year and class to display students.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="attendance-actions">
                <a href="{{ route('admin.attendances.index') }}" class="attendance-btn attendance-btn-secondary">
                    Cancel
                </a>

                <button type="button" id="markAllPresent" class="attendance-btn attendance-btn-success" disabled>
                    Mark All Present
                </button>

                <button type="submit" id="saveAttendance" class="attendance-btn attendance-btn-primary" disabled>
                    Save Attendance
                </button>
            </div>
        </form>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const allClasses = @json($classOptions);
            const previousClassId = @json((string) $selectedClass);

            const form = document.getElementById('attendanceForm');
            const yearSelect = document.getElementById('academic_year_id');
            const classSelect = document.getElementById('school_class_id');
            const classHint = document.getElementById('classHint');

            const rows = Array.from(document.querySelectorAll('#studentsTable .student-row'));
            const emptyRow = document.getElementById('emptyStudentRow');
            const emptyMessage = document.getElementById('emptyStudentMessage');
            const summary = document.getElementById('studentSummary');
            const markAllButton = document.getElementById('markAllPresent');
            const saveButton = document.getElementById('saveAttendance');

            /* --------------------------------------------------
             * Class dropdown follows the selected academic year
             * -------------------------------------------------- */
            function setClassPlaceholder(text) {
                classSelect.innerHTML = '';
                const option = document.createElement('option');
                option.value = '';
                option.textContent = text;
                classSelect.appendChild(option);
            }

            function loadClasses(selectedClassId) {
                const yearId = yearSelect.value;

                classHint.textContent = '';

                if (!yearId) {
                    setClassPlaceholder('Select an academic year first');
                    classSelect.disabled = true;
                    return;
                }

                const matching = allClasses.filter(function(item) {
                    return String(item.academic_year_id) === String(yearId);
                });

                if (matching.length === 0) {
                    setClassPlaceholder('No classes found for this academic year');
                    classSelect.disabled = true;
                    classHint.textContent = 'Create a class for this academic year before marking attendance.';
                    return;
                }

                setClassPlaceholder('Select Class');

                matching.forEach(function(item) {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.name;

                    if (selectedClassId && String(item.id) === String(selectedClassId)) {
                        option.selected = true;
                    }

                    classSelect.appendChild(option);
                });

                classSelect.disabled = false;
            }

            /* --------------------------------------------------
             * Student rows follow the selected class
             * -------------------------------------------------- */
            function setRowEnabled(row, enabled) {
                row.querySelectorAll('input').forEach(function(input) {
                    input.disabled = !enabled;
                });
            }

            function showMessage(text) {
                emptyMessage.textContent = text;
                emptyRow.hidden = false;
            }

            function updateStudents() {
                const yearId = yearSelect.value;
                const classId = classSelect.value;
                let visibleCount = 0;

                rows.forEach(function(row) {
                    const matches = classId !== '' && String(row.dataset.classId) === String(classId);

                    row.hidden = !matches;
                    setRowEnabled(row, matches);

                    if (matches) {
                        visibleCount++;
                        row.querySelector('.row-number').textContent = visibleCount;
                    }
                });

                const hasStudents = visibleCount > 0;

                markAllButton.disabled = !hasStudents;
                saveButton.disabled = !hasStudents;

                if (!yearId) {
                    summary.textContent = 'Select an academic year and class to display students.';
                    showMessage('Select an academic year and class to display students.');
                } else if (!classId) {
                    summary.textContent = 'Select a class to display its students.';
                    showMessage('Select a class to display its students.');
                } else if (!hasStudents) {
                    summary.textContent = 'No students found in this class.';
                    showMessage('There are no students in this class yet.');
                } else {
                    summary.textContent = visibleCount + (visibleCount === 1 ? ' student' : ' students') +
                        ' in ' + classSelect.options[classSelect.selectedIndex].textContent.trim() + '.';
                    emptyRow.hidden = true;
                }
            }

            /* --------------------------------------------------
             * Attendance status buttons
             * -------------------------------------------------- */
            function setStatus(row, status) {
                row.querySelector('.attendance-status').value = status;

                row.querySelectorAll('.attendance-status-btn').forEach(function(button) {
                    const isActive = button.dataset.status === status;

                    button.className = 'attendance-status-btn' + (isActive ? ' active-' + button.dataset
                        .status : '');
                    button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });
            }

            rows.forEach(function(row) {
                row.querySelectorAll('.attendance-status-btn').forEach(function(button) {
                    button.addEventListener('click', function() {
                        setStatus(row, button.dataset.status);
                    });
                });
            });

            markAllButton.addEventListener('click', function() {
                rows.forEach(function(row) {
                    if (!row.hidden) {
                        setStatus(row, 'present');
                    }
                });
            });

            /* --------------------------------------------------
             * Events
             * -------------------------------------------------- */
            // Changing the academic year resets the class (and therefore the students).
            yearSelect.addEventListener('change', function() {
                loadClasses(null);
                updateStudents();
            });

            // Changing the class shows only that class's students.
            classSelect.addEventListener('change', updateStudents);

            // Never submit without at least one visible student.
            form.addEventListener('submit', function(event) {
                const hasVisibleStudent = rows.some(function(row) {
                    return !row.hidden;
                });

                if (!hasVisibleStudent) {
                    event.preventDefault();
                    summary.textContent = 'Select a class with students before saving attendance.';
                }
            });

            // Initial state (also restores the previous selection after a validation error).
            loadClasses(previousClassId);
            updateStudents();
        });
    </script>

@endsection
