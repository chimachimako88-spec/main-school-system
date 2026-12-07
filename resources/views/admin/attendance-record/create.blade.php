@extends('layouts.admin')

@section('title', 'Create Attendance')


<style>
    .attendance-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 30px;
        color: #1f2937;
    }

    .attendance-page * {
        box-sizing: border-box;
    }

    .attendance-page .page-title {
        margin-bottom: 25px;
    }

    .attendance-page .page-title h1 {
        font-size: 25px;
        margin-bottom: 6px;
    }

    .attendance-page .page-title p {
        color: #6b7280;
        font-size: 14px;
    }

    .attendance-page .card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .attendance-page .card-header {
        padding: 18px 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .attendance-page .card-header h3 {
        font-size: 17px;
        margin: 0;
    }

    .attendance-page .card-body {
        padding: 22px;
    }

    .attendance-page .form-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .attendance-page .form-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .attendance-page label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .attendance-page label span {
        color: #dc2626;
    }

    .attendance-page input,
    .attendance-page select,
    .attendance-page textarea {
        width: 100%;
        border: 1px solid #d1d5db;
        padding: 11px;
        border-radius: 7px;
        outline: none;
        background: #fff;
        color: #1f2937;
        font-size: 14px;
    }

    .attendance-page input:focus,
    .attendance-page select:focus,
    .attendance-page textarea:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgb(79 70 229 / 10%);
    }

    .attendance-page .field-error {
        margin-top: 5px;
        color: #dc2626;
        font-size: 12px;
    }

    .attendance-page .table-container {
        overflow-x: auto;
    }

    .attendance-page table {
        width: 100%;
        border-collapse: collapse;
    }

    .attendance-page th,
    .attendance-page td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
        vertical-align: middle;
    }

    .attendance-page th {
        background: #f9fafb;
        color: #6b7280;
        font-size: 11px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .attendance-page .student-name {
        font-weight: 600;
    }

    .attendance-page .student-id {
        color: #6b7280;
    }

    .attendance-page .status-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .attendance-page .status-btn {
        border: 1px solid #d1d5db;
        background: #fff;
        padding: 7px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
        transition: .15s ease;
    }

    .attendance-page .status-btn.active-present {
        background: #dcfce7;
        color: #166534;
        border-color: #86efac;
    }

    .attendance-page .status-btn.active-absent {
        background: #fee2e2;
        color: #991b1b;
        border-color: #fca5a5;
    }

    .attendance-page .status-btn.active-late {
        background: #fef3c7;
        color: #92400e;
        border-color: #fcd34d;
    }

    .attendance-page .status-btn.active-excused {
        background: #dbeafe;
        color: #1d4ed8;
        border-color: #93c5fd;
    }

    .attendance-page tr[hidden] {
        display: none;
    }

    .attendance-page .field-hint {
        margin-top: 5px;
        color: #9ca3af;
        font-size: 12px;
    }

    .attendance-page .empty-state {
        padding: 30px 20px;
        color: #6b7280;
        text-align: center;
        font-size: 14px;
    }

    .attendance-page .summary {
        padding: 12px 20px;
        border-bottom: 1px solid #e5e7eb;
        color: #6b7280;
        font-size: 13px;
    }

    .attendance-page .form-footer {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .attendance-page .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        padding: 11px 18px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .attendance-page .btn-primary {
        background: #4f46e5;
        color: #fff;
    }

    .attendance-page .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .attendance-page .btn-success {
        background: #059669;
        color: #fff;
    }

    .attendance-page .btn:hover {
        opacity: .9;
    }

    .attendance-page .alert {
        padding: 13px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .attendance-page .alert-success {
        background: #dcfce7;
        color: #166534;
    }

    .attendance-page .alert-error {
        background: #fee2e2;
        color: #991b1b;
    }

    @media (max-width: 850px) {
        .attendance-page .form-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .attendance-page {
            padding: 16px;
        }

        .attendance-page .form-grid {
            grid-template-columns: 1fr;
        }

        .attendance-page .form-footer {
            flex-direction: column;
        }

        .attendance-page .form-footer .btn {
            width: 100%;
        }
    }
</style>


@section('content')

    @php
        $statusOptions = ['present' => 'Present', 'absent' => 'Absent', 'late' => 'Late', 'excused' => 'Excused'];
    @endphp

    <div class="attendance-page">

        <div class="page-title">
            <h1>Mark Attendance</h1>
            <p>Select the academic year, class, subject and date, then mark each student.</p>
        </div>

        {{-- Success/error flash messages are shown by the layout --}}
        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Route name: Route::resource('attendance', ...) gives admin.attendance.*  (not "attendances") --}}
        <form id="attendanceForm" action="{{ route('admin.attendances.store') }}" method="POST">
            @csrf

            <section class="card">
                <div class="card-header">
                    <h3>Attendance Information</h3>
                </div>

                <div class="card-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="attendance_date">Date <span>*</span></label>
                            <input type="date" id="attendance_date" name="attendance_date"
                                value="{{ old('attendance_date', now()->toDateString()) }}" required>
                            @error('attendance_date')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="academic_year_id">Academic Year <span>*</span></label>
                            <select id="academic_year_id" name="academic_year_id" required>
                                <option value="">Select Academic Year</option>
                                @foreach ($academicYears as $academicYear)
                                    <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id', $academicYear->is_current ?? false ? $academicYear->id : '') === (string) $academicYear->id)>
                                        {{ $academicYear->name ?? 'Academic Year #' . $academicYear->id }}
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_year_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="school_class_id">Class <span>*</span></label>
                            <select id="school_class_id" name="school_class_id" required>
                                <option value="">Select Class</option>
                                @foreach ($schoolClasses as $schoolClass)
                                    <option value="{{ $schoolClass->id }}" @selected((string) old('school_class_id') === (string) $schoolClass->id)>
                                        {{ $schoolClass->class_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('school_class_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="subject_id">Subject</label>
                            <select id="subject_id" name="subject_id">
                                <option value="">General Attendance</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}"
                                        data-class-ids="{{ $subject->assignments->pluck('school_class_id')->unique()->implode(',') }}"
                                        @selected((string) old('subject_id') === (string) $subject->id)>
                                        {{ $subject->name ?? ($subject->subject_name ?? 'Subject #' . $subject->id) }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="field-hint" id="subjectHint"></span>
                            @error('subject_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h3>Student Attendance</h3>
                </div>
                <div class="summary" id="studentSummary">Select a class to load its students.</div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Student ID</th>
                                <th>Attendance Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($students as $student)
                                @php
                                    $studentName =
                                        trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) ?:
                                        $student->name ?? 'Student #' . $student->id;
                                    $studentIdentifier =
                                        $student->admission_no ?? ($student->student_no ?? $student->id);
                                    $currentStatus = old('statuses.' . $student->id, 'present');
                                    $classId = $student->school_class_id ?? '';
                                @endphp

                                {{-- hidden until its class is chosen; hidden rows are disabled so they are not submitted --}}
                                <tr data-class-id="{{ $classId }}"
                                    data-year-id="{{ $student->academic_year_id ?? '' }}" hidden>
                                    <td class="row-number"></td>
                                    <td class="student-name">{{ $studentName }}</td>
                                    <td class="student-id">{{ $studentIdentifier }}</td>
                                    <td>
                                        <input type="hidden" name="student_ids[]" value="{{ $student->id }}" disabled>
                                        <input type="hidden" name="statuses[{{ $student->id }}]"
                                            class="attendance-status" value="{{ $currentStatus }}" disabled>

                                        <div class="status-buttons">
                                            @foreach ($statusOptions as $statusValue => $statusLabel)
                                                <button type="button"
                                                    class="status-btn {{ $currentStatus === $statusValue ? 'active-' . $statusValue : '' }}"
                                                    data-status="{{ $statusValue }}"
                                                    aria-pressed="{{ $currentStatus === $statusValue ? 'true' : 'false' }}">
                                                    {{ $statusLabel }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                            <tr id="emptyRow">
                                <td colspan="4" class="empty-state" id="emptyText">Select a class above to see its
                                    students.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="form-footer">
                <a href="{{ route('admin.attendance-records.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="button" id="markAllPresent" class="btn btn-success">Mark All Present</button>
                <button type="submit" class="btn btn-primary">Save Attendance</button>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('attendanceForm');
            const classSelect = document.getElementById('school_class_id');
            const yearSelect = document.getElementById('academic_year_id');
            const subjectSelect = document.getElementById('subject_id');
            const rows = Array.from(form.querySelectorAll('tbody tr[data-class-id]'));
            const emptyRow = document.getElementById('emptyRow');
            const emptyText = document.getElementById('emptyText');
            const summary = document.getElementById('studentSummary');
            const subjectHint = document.getElementById('subjectHint');

            function setStatus(row, status) {
                const hidden = row.querySelector('.attendance-status');
                hidden.value = status;

                row.querySelectorAll('.status-btn').forEach(function(button) {
                    const active = button.dataset.status === status;
                    button.className = 'status-btn' + (active ? ' active-' + status : '');
                    button.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
            }

            // Show only the chosen class's students; hidden rows are disabled so they are not submitted
            function filterStudents() {
                const classId = classSelect.value;
                const yearId = yearSelect.value;
                let count = 0;

                rows.forEach(function(row) {
                    const show = classId !== '' && yearId !== '' &&
                        row.dataset.classId === classId &&
                        row.dataset.yearId === yearId;
                    row.hidden = !show;
                    row.querySelectorAll('input[type="hidden"]').forEach(function(input) {
                        input.disabled = !show;
                    });

                    if (show) {
                        count++;
                        row.querySelector('.row-number').textContent = count;
                    }
                });

                emptyRow.hidden = count > 0;

                if (classId === '' || yearId === '') {
                    emptyText.textContent = 'Select an academic year and a class above to see its students.';
                    summary.textContent = 'Select an academic year and class to load students.';
                } else if (count === 0) {
                    emptyText.textContent = 'No students are in this class for the selected academic year.';
                    summary.textContent = '0 students in this class.';
                } else {
                    summary.textContent = count + ' student' + (count === 1 ? '' : 's') + ' in this class.';
                }
            }

            // Show only subjects taught in the chosen class (subjects with no class link always show)
            function filterSubjects() {
                const classId = classSelect.value;
                let shown = 0;

                Array.from(subjectSelect.options).forEach(function(option, index) {
                    if (index === 0) return; // General Attendance
                    const ids = option.dataset.classIds ? option.dataset.classIds.split(',') : [];
                    const show = ids.length === 0 || classId === '' || ids.includes(classId);
                    option.hidden = !show;
                    option.disabled = !show;
                    if (show) shown++;
                    if (!show && option.selected) subjectSelect.value = '';
                });

                subjectHint.textContent = subjectSelect.options.length <= 1 ?
                    'No subjects exist yet. Add subjects first, or keep General Attendance.' :
                    (shown === 0 ? 'No subjects for this class. Use General Attendance.' : '');
            }

            classSelect.addEventListener('change', function() {
                filterStudents();
                filterSubjects();
            });
            yearSelect.addEventListener('change', filterStudents);

            form.addEventListener('click', function(event) {
                const button = event.target.closest('.status-btn');
                if (button) setStatus(button.closest('tr'), button.dataset.status);
            });

            document.getElementById('markAllPresent').addEventListener('click', function() {
                rows.filter(function(row) {
                    return !row.hidden;
                }).forEach(function(row) {
                    setStatus(row, 'present');
                });
            });

            form.addEventListener('submit', function(event) {
                if (form.querySelectorAll('input[name="student_ids[]"]:not(:disabled)').length === 0) {
                    event.preventDefault();
                    alert('Select a class that has students before saving attendance.');
                }
            });

            filterStudents();
            filterSubjects();
        });
    </script>
@endpush
