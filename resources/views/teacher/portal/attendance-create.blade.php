@extends('layouts.teacher')

@section('title', 'Record Attendance')

@section('content')

    @php
        $classes = $classes ?? collect();
        $studentsByClass = $studentsByClass ?? collect();

        $statusOptions = [
            'present' => 'Present',
            'absent' => 'Absent',
            'late' => 'Late',
            'excused' => 'Excused',
        ];

        $selectedClass = old('class_id', $classes->first()?->id);
        $selectedSubject = old('subject_id');
        $attendanceDate = old('attendance_date', today()->toDateString());

        $totalStudents = $classes->sum(fn($class) => $studentsByClass->get($class->id, collect())->count());
    @endphp

    <style>
        .attendance-page {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 28px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .attendance-page *,
        .attendance-page *::before,
        .attendance-page *::after {
            box-sizing: border-box;
        }

        .attendance-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 20px;
            color: #9ca3af;
            font-size: 12px;
        }

        .attendance-breadcrumb a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }

        .attendance-breadcrumb a:hover {
            color: #1d4ed8;
        }

        .attendance-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 25px;
        }

        .attendance-header h1 {
            margin: 0 0 7px;
            color: #111827;
            font-size: 25px;
            font-weight: 700;
        }

        .attendance-header p {
            margin: 0;
            color: #6b7280;
            font-size: 13px;
            line-height: 1.6;
        }

        .attendance-date-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 7px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 700;
        }

        .attendance-card {
            margin-bottom: 22px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .025);
        }

        .attendance-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 19px 22px;
            border-bottom: 1px solid #e5e7eb;
        }

        .attendance-card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .attendance-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 9px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 15px;
        }

        .attendance-card-header h3 {
            margin: 0;
            color: #111827;
            font-size: 14px;
            font-weight: 700;
        }

        .attendance-card-header p {
            margin: 5px 0 0;
            color: #9ca3af;
            font-size: 11px;
        }

        .attendance-card-body {
            padding: 22px;
        }

        .attendance-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 19px;
        }

        .attendance-field {
            min-width: 0;
        }

        .attendance-field label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-size: 12px;
            font-weight: 700;
        }

        .attendance-required {
            color: #dc2626;
        }

        .attendance-field input,
        .attendance-field select,
        .attendance-page td input,
        .attendance-page td select {
            width: 100%;
            min-height: 40px;
            padding: 9px 11px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-family: inherit;
            font-size: 12px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .attendance-field input:focus,
        .attendance-field select:focus,
        .attendance-page td input:focus,
        .attendance-page td select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
        }

        .attendance-error {
            margin: 6px 0 0;
            color: #dc2626;
            font-size: 11px;
        }

        .attendance-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 20px;
            padding: 15px 17px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fef2f2;
            color: #991b1b;
            font-size: 12px;
        }

        .attendance-alert>i {
            margin-top: 2px;
            font-size: 16px;
        }

        .attendance-alert strong {
            display: block;
            margin-bottom: 5px;
        }

        .attendance-alert ul {
            margin: 5px 0 0 17px;
            padding: 0;
            line-height: 1.8;
        }

        .attendance-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 15px 21px;
            border-bottom: 1px solid #e5e7eb;
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
        }

        .attendance-summary-item {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .attendance-summary-item strong {
            color: #111827;
        }

        .attendance-summary-item i {
            color: #9ca3af;
        }

        .attendance-selection-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 21px;
            border-bottom: 1px solid #e5e7eb;
        }

        .attendance-selected-count {
            color: #6b7280;
            font-size: 12px;
        }

        .attendance-selected-count strong {
            color: #2563eb;
            font-size: 14px;
        }

        .attendance-select-all {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: #374151;
            font-size: 11px;
            font-weight: 600;
        }

        .attendance-checkbox {
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: #2563eb;
            cursor: pointer;
        }

        .attendance-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .attendance-table {
            width: 100%;
            min-width: 800px;
            border-collapse: collapse;
        }

        .attendance-table th,
        .attendance-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #f0f1f3;
            text-align: left;
            vertical-align: middle;
            font-size: 12px;
        }

        .attendance-table th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .45px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .attendance-table tbody tr {
            transition: background .15s ease;
        }

        .attendance-table tbody tr:hover {
            background: #fafcff;
        }

        .attendance-table tbody tr:last-child td {
            border-bottom: none;
        }

        .attendance-student {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .attendance-student-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 700;
        }

        .attendance-student-name {
            color: #111827;
            font-size: 12px;
            font-weight: 700;
        }

        .attendance-student-number {
            display: block;
            margin-top: 4px;
            color: #9ca3af;
            font-size: 10px;
        }

        .attendance-page td input,
        .attendance-page td select {
            min-height: 36px;
            padding: 7px 10px;
            font-size: 11px;
        }

        .attendance-page td select {
            min-width: 130px;
        }

        .attendance-page td input[type="text"] {
            min-width: 170px;
        }

        /* ATTENDANCE STATUS BUTTONS */
        .attendance-status-options {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            min-width: 310px;
        }

        .attendance-status-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            min-height: 31px;
            padding: 6px 10px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background: #fff;
            color: #6b7280;
            cursor: pointer;
            font-family: inherit;
            font-size: 10px;
            font-weight: 700;
            transition: all .2s ease;
        }

        .attendance-status-btn:hover {
            border-color: #9ca3af;
            background: #f9fafb;
        }

        .attendance-status-btn.active {
            font-weight: 700;
        }

        .attendance-status-btn.status-present.active {
            border-color: #86efac;
            background: #dcfce7;
            color: #15803d;
        }

        .attendance-status-btn.status-absent.active {
            border-color: #fca5a5;
            background: #fee2e2;
            color: #b91c1c;
        }

        .attendance-status-btn.status-late.active {
            border-color: #fcd34d;
            background: #fef3c7;
            color: #b45309;
        }

        .attendance-status-btn.status-excused.active {
            border-color: #93c5fd;
            background: #dbeafe;
            color: #1d4ed8;
        }

        .attendance-status-btn:focus-visible {
            outline: 3px solid rgba(37, 99, 235, .2);
            outline-offset: 2px;
        }

        .attendance-empty {
            padding: 48px 20px !important;
            text-align: center !important;
            color: #6b7280;
        }

        .attendance-empty i {
            display: block;
            margin-bottom: 12px;
            color: #9ca3af;
            font-size: 28px;
        }

        .attendance-empty strong {
            display: block;
            color: #374151;
            font-size: 13px;
        }

        .attendance-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .attendance-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            min-height: 40px;
            padding: 10px 17px;
            border: 1px solid transparent;
            border-radius: 7px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: all .2s ease;
        }

        .attendance-btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .attendance-btn-primary:hover {
            background: #1d4ed8;
            color: #fff;
        }

        .attendance-btn-secondary {
            border-color: #e5e7eb;
            background: #fff;
            color: #4b5563;
        }

        .attendance-btn-secondary:hover {
            background: #f9fafb;
            color: #111827;
        }

        .attendance-btn:disabled {
            cursor: not-allowed;
            opacity: .55;
        }

        .attendance-empty-state {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 25px;
            border: 1px solid #bfdbfe;
            border-radius: 11px;
            background: #eff6ff;
        }

        .attendance-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #dbeafe;
            color: #2563eb;
            font-size: 18px;
        }

        .attendance-empty-state h2 {
            margin: 0 0 8px;
            color: #1e3a8a;
            font-size: 16px;
            font-weight: 700;
        }

        .attendance-empty-state p {
            margin: 0 0 14px;
            color: #475569;
            font-size: 12px;
            line-height: 1.7;
        }

        .attendance-empty-state a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .attendance-empty-state a:hover {
            text-decoration: underline;
        }

        @media (max-width: 950px) {
            .attendance-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .attendance-page {
                padding: 15px;
            }

            .attendance-header h1 {
                font-size: 21px;
            }

            .attendance-grid {
                grid-template-columns: 1fr;
            }

            .attendance-card-header,
            .attendance-card-body {
                padding: 16px;
            }

            .attendance-summary {
                align-items: flex-start;
                flex-direction: column;
                gap: 11px;
                padding: 15px;
            }

            .attendance-selection-bar {
                align-items: flex-start;
                flex-direction: column;
            }

            .attendance-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .attendance-btn {
                width: 100%;
            }

            .attendance-empty-state {
                padding: 17px;
            }
        }
    </style>

    <main class="attendance-page">

        {{-- BREADCRUMB --}}
        <nav class="attendance-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('teacher.classes.index') }}">
                <i class="fas fa-chalkboard-teacher"></i>
                My Classes
            </a>

            <i class="fas fa-chevron-right"></i>

            <span>Record Attendance</span>
        </nav>

        {{-- PAGE HEADER --}}
        <header class="attendance-header">
            <div>
                <h1>Record Subject Attendance</h1>
                <p>
                    Record attendance for students in your assigned classes and subjects.
                </p>
            </div>

            <span class="attendance-date-label">
                <i class="far fa-calendar-alt"></i>
                {{ \Carbon\Carbon::parse($attendanceDate)->format('d M, Y') }}
            </span>
        </header>

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="attendance-alert" role="alert">
                <i class="fas fa-exclamation-circle"></i>

                <div>
                    <strong>Please correct the following errors:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @if ($classes->isEmpty())

            {{-- EMPTY STATE --}}
            <div class="attendance-empty-state" role="status">

                <div class="attendance-empty-icon">
                    <i class="fas fa-school"></i>
                </div>

                <div>
                    <h2>
                        {{ $hasAssignedClasses ? 'Your assigned class has no subjects yet' : 'No class is assigned to your account yet' }}
                    </h2>

                    <p>
                        @if ($hasAssignedClasses)
                            Your class is assigned, but no subjects are linked to it.
                            Ask an administrator to edit the class, assign its subjects,
                            and save the changes before recording attendance.
                        @else
                            Ask an administrator to assign you as the class teacher and
                            add the subjects you teach. Once that is saved, the class
                            will appear here.
                        @endif
                    </p>

                    <a href="{{ route('teacher.classes.index') }}">
                        <i class="fas fa-arrow-left"></i>
                        View My Classes
                    </a>
                </div>

            </div>
        @else
            {{-- ATTENDANCE FORM --}}
            <form method="POST" action="{{ route('teacher.attendances.store') }}" id="attendanceForm">
                @csrf

                {{-- ATTENDANCE INFORMATION --}}
                <section class="attendance-card">

                    <div class="attendance-card-header">
                        <div class="attendance-card-heading">
                            <div class="attendance-heading-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>

                            <div>
                                <h3>Attendance Information</h3>
                                <p>Select your assigned class, subject and attendance date.</p>
                            </div>
                        </div>
                    </div>

                    <div class="attendance-card-body">

                        <div class="attendance-grid">

                            {{-- CLASS --}}
                            <div class="attendance-field">
                                <label for="class_id">
                                    Class <span class="attendance-required">*</span>
                                </label>

                                <select id="class_id" name="class_id" required>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->id }}" @selected((string) $selectedClass === (string) $class->id)>
                                            {{ $class->class_name }}
                                            {{ $class->section ? ' - ' . $class->section : '' }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('class_id')
                                    <p class="attendance-error">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- SUBJECT --}}
                            <div class="attendance-field">
                                <label for="subject_id">
                                    Subject <span class="attendance-required">*</span>
                                </label>

                                <select id="subject_id" name="subject_id" required>
                                    @foreach ($classes as $class)
                                        @foreach ($class->subjects as $subject)
                                            <option value="{{ $subject->id }}" data-class="{{ $class->id }}"
                                                @selected((string) $selectedSubject === (string) $subject->id)>
                                                {{ $subject->name }} ({{ $class->class_name }})
                                            </option>
                                        @endforeach
                                    @endforeach
                                </select>

                                @error('subject_id')
                                    <p class="attendance-error">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- DATE --}}
                            <div class="attendance-field">
                                <label for="attendance_date">
                                    Attendance Date <span class="attendance-required">*</span>
                                </label>

                                <input type="date" id="attendance_date" name="attendance_date"
                                    value="{{ $attendanceDate }}" max="{{ today()->toDateString() }}" required>

                                @error('attendance_date')
                                    <p class="attendance-error">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                    </div>

                </section>

                {{-- STUDENT ATTENDANCE --}}
                <section class="attendance-card">

                    <div class="attendance-card-header">
                        <div class="attendance-card-heading">
                            <div class="attendance-heading-icon">
                                <i class="fas fa-users"></i>
                            </div>

                            <div>
                                <h3>Student Attendance</h3>
                                <p>Select the attendance status and enter remarks where necessary.</p>
                            </div>
                        </div>
                    </div>

                    {{-- SUMMARY --}}
                    <div class="attendance-summary">

                        <div class="attendance-summary-item">
                            <i class="fas fa-school"></i>
                            Assigned Classes:
                            <strong>{{ $classes->count() }}</strong>
                        </div>

                        <div class="attendance-summary-item">
                            <i class="fas fa-users"></i>
                            Total Students:
                            <strong>{{ $totalStudents }}</strong>
                        </div>

                        <div class="attendance-summary-item">
                            <i class="fas fa-calendar-check"></i>
                            Attendance Date:
                            <strong>{{ \Carbon\Carbon::parse($attendanceDate)->format('d M, Y') }}</strong>
                        </div>

                    </div>

                    {{-- SELECTION BAR --}}
                    <div class="attendance-selection-bar">

                        <div class="attendance-selected-count">
                            <strong id="selectedCount">0</strong>
                            student(s) selected
                        </div>

                        <label class="attendance-select-all">
                            <input type="checkbox" id="selectAllStudents" class="attendance-checkbox">
                            Select All Students
                        </label>

                    </div>

                    {{-- STUDENT TABLE --}}
                    <div class="attendance-table-wrap">

                        <table class="attendance-table">

                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Attendance Status</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($classes as $class)
                                    @foreach ($studentsByClass->get($class->id, collect()) as $student)
                                        @php
                                            $studentName =
                                                $student->full_name ??
                                                trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''));

                                            $studentName =
                                                $studentName !== '' ? $studentName : 'Student #' . $student->id;

                                            $studentInitials = strtoupper(
                                                mb_substr($student->first_name ?? $studentName, 0, 1) .
                                                    mb_substr($student->last_name ?? '', 0, 1),
                                            );

                                            $currentStatus = old('records.' . $student->id . '.status', 'present');
                                        @endphp

                                        <tr data-class="{{ $class->id }}">

                                            <td>
                                                <div class="attendance-student">

                                                    <div class="attendance-student-avatar">
                                                        {{ $studentInitials ?: '?' }}
                                                    </div>

                                                    <div>
                                                        <div class="attendance-student-name">
                                                            {{ $studentName }}
                                                        </div>

                                                        <small class="attendance-student-number">
                                                            {{ $student->student_no }}
                                                        </small>
                                                    </div>

                                                </div>
                                            </td>

                                            {{-- ATTENDANCE STATUS BUTTONS --}}
                                            <td>
                                                <input type="hidden" name="records[{{ $student->id }}][student_id]"
                                                    value="{{ $student->id }}">

                                                <input type="hidden" name="records[{{ $student->id }}][status]"
                                                    class="attendance-status-value" value="{{ $currentStatus }}">

                                                <div class="attendance-status-options">

                                                    @foreach ($statusOptions as $status => $label)
                                                        <button type="button"
                                                            class="attendance-status-btn status-{{ $status }} {{ $currentStatus === $status ? 'active' : '' }}"
                                                            data-status="{{ $status }}"
                                                            aria-pressed="{{ $currentStatus === $status ? 'true' : 'false' }}">
                                                            @if ($status === 'present')
                                                                <i class="fas fa-check-circle"></i>
                                                            @elseif ($status === 'absent')
                                                                <i class="fas fa-times-circle"></i>
                                                            @elseif ($status === 'late')
                                                                <i class="fas fa-clock"></i>
                                                            @elseif ($status === 'excused')
                                                                <i class="fas fa-info-circle"></i>
                                                            @endif

                                                            {{ $label }}
                                                        </button>
                                                    @endforeach

                                                </div>

                                                @error('records.' . $student->id . '.status')
                                                    <p class="attendance-error">{{ $message }}</p>
                                                @enderror
                                            </td>

                                            {{-- REMARKS --}}
                                            <td>
                                                <input type="text" name="records[{{ $student->id }}][remarks]"
                                                    value="{{ old('records.' . $student->id . '.remarks') }}"
                                                    maxlength="1000" placeholder="Enter remarks (optional)">

                                                @error('records.' . $student->id . '.remarks')
                                                    <p class="attendance-error">{{ $message }}</p>
                                                @enderror
                                            </td>

                                        </tr>
                                    @endforeach
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </section>

                {{-- FORM ACTIONS --}}
                <div class="attendance-actions">

                    <a href="{{ route('teacher.classes.index') }}" class="attendance-btn attendance-btn-secondary">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>

                    <button type="button" id="markAllPresent" class="attendance-btn attendance-btn-secondary">
                        <i class="fas fa-check-circle"></i>
                        Mark All Present
                    </button>

                    <button type="submit" id="saveAttendance" class="attendance-btn attendance-btn-primary">
                        <i class="fas fa-save"></i>
                        Save Attendance
                    </button>

                </div>

            </form>

        @endif

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const classSelect = document.getElementById('class_id');
            const subjectSelect = document.getElementById('subject_id');
            const studentRows = document.querySelectorAll('tr[data-class]');

            const selectAllStudents = document.getElementById('selectAllStudents');
            const selectedCount = document.getElementById('selectedCount');
            const markAllPresent = document.getElementById('markAllPresent');

            const attendanceForm = document.getElementById('attendanceForm');
            const saveAttendance = document.getElementById('saveAttendance');

            /**
             * Get only the student rows belonging to the selected class.
             */
            function getVisibleRows() {
                return Array.from(studentRows).filter(function(row) {
                    return row.dataset.class === classSelect.value;
                });
            }

            /**
             * Update the subject options based on the selected class.
             */
            function updateSubjectOptions() {

                const selectedClass = classSelect.value;
                let selectedSubjectVisible = false;

                Array.from(subjectSelect.options).forEach(function(option) {

                    const visible = option.dataset.class === selectedClass;

                    option.hidden = !visible;
                    option.disabled = !visible;

                    if (visible && option.selected) {
                        selectedSubjectVisible = true;
                    }
                });

                if (!selectedSubjectVisible) {

                    const firstAvailable = Array.from(subjectSelect.options)
                        .find(option => !option.disabled);

                    if (firstAvailable) {
                        firstAvailable.selected = true;
                    }
                }
            }

            /**
             * Show students for the selected class only.
             */
            function updateStudentRows() {

                studentRows.forEach(function(row) {

                    const visible = row.dataset.class === classSelect.value;

                    row.hidden = !visible;

                    row.querySelectorAll('input, select').forEach(function(input) {
                        input.disabled = !visible;
                    });

                    row.querySelectorAll('.attendance-status-btn').forEach(function(button) {
                        button.disabled = !visible;
                    });
                });

                updateSelectedCount();
            }

            /**
             * Update selected student count.
             */
            function updateSelectedCount() {

                const visibleRows = getVisibleRows();

                const checkedCount = visibleRows.filter(function(row) {
                    const checkbox = row.querySelector('.student-checkbox');
                    return checkbox && checkbox.checked;
                }).length;

                if (selectedCount) {
                    selectedCount.textContent = checkedCount;
                }

                if (selectAllStudents) {
                    selectAllStudents.checked =
                        visibleRows.length > 0 &&
                        checkedCount === visibleRows.length;
                }
            }

            /**
             * Select all students in the selected class.
             */
            function toggleAllStudents(checked) {

                getVisibleRows().forEach(function(row) {

                    const checkbox = row.querySelector('.student-checkbox');

                    if (checkbox) {
                        checkbox.checked = checked;
                    }
                });

                updateSelectedCount();
            }

            /**
             * Change a student's attendance status.
             */
            function setAttendanceStatus(row, status) {

                const statusInput = row.querySelector('.attendance-status-value');

                if (!statusInput) {
                    return;
                }

                statusInput.value = status;

                row.querySelectorAll('.attendance-status-btn').forEach(function(button) {

                    const isActive = button.dataset.status === status;

                    button.classList.toggle('active', isActive);
                    button.setAttribute('aria-pressed', isActive ? 'true' : 'false');

                });
            }

            /**
             * Handle attendance status button clicks.
             */
            studentRows.forEach(function(row) {

                row.querySelectorAll('.attendance-status-btn').forEach(function(button) {

                    button.addEventListener('click', function() {
                        setAttendanceStatus(row, this.dataset.status);
                    });

                });

            });

            /**
             * Class selection.
             */
            classSelect?.addEventListener('change', function() {
                updateSubjectOptions();
                updateStudentRows();
            });

            /**
             * Select all students.
             */
            selectAllStudents?.addEventListener('change', function() {
                toggleAllStudents(this.checked);
            });

            /**
             * Mark all students in the selected class as present.
             */
            markAllPresent?.addEventListener('click', function() {

                getVisibleRows().forEach(function(row) {
                    setAttendanceStatus(row, 'present');
                });

            });

            /**
             * Confirm attendance submission.
             */
            attendanceForm?.addEventListener('submit', function(event) {

                const visibleRows = getVisibleRows();

                if (visibleRows.length === 0) {
                    event.preventDefault();

                    alert('There are no students available in the selected class.');

                    return;
                }

                const confirmed = confirm(
                    'Are you sure you want to save attendance for ' +
                    visibleRows.length +
                    ' student(s) in the selected class?'
                );

                if (!confirmed) {
                    event.preventDefault();
                    return;
                }

                if (saveAttendance) {
                    saveAttendance.disabled = true;

                    saveAttendance.innerHTML =
                        '<i class="fas fa-spinner fa-spin"></i> Saving Attendance...';
                }

            });

            /**
             * Initialize the page.
             */
            if (classSelect && subjectSelect) {
                updateSubjectOptions();
                updateStudentRows();
            }

        });
    </script>

@endsection
