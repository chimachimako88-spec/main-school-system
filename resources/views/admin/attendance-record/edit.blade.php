@extends('layouts.admin')

@section('title', 'Edit Attendance Record')


<style>
    :root {
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
        --background: #f5f7fb;
        --white: #fff;
        --text: #1f2937;
        --muted: #6b7280;
        --border: #e5e7eb;
        --danger: #dc2626;
        --success: #16a34a;
    }

    .attendance-page {
        padding: 24px;
        color: var(--text);
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .page-header h1 {
        margin: 0 0 6px;
        font-size: 26px;
        font-weight: 700;
    }

    .page-header p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .btn-primary {
        background: var(--primary);
        color: #fff;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
    }

    .btn-light {
        background: #fff;
        color: var(--text);
        border-color: var(--border);
    }

    .btn-light:hover {
        background: #f9fafb;
    }

    .form-card {
        max-width: 900px;
        margin: 0 auto;
        overflow: hidden;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .04);
    }

    .card-heading {
        padding: 22px 24px;
        border-bottom: 1px solid var(--border);
    }

    .card-heading h2 {
        margin: 0 0 5px;
        font-size: 18px;
        font-weight: 700;
    }

    .card-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
    }

    .form-body {
        padding: 24px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .form-group {
        min-width: 0;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group label,
    .field-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
    }

    .required {
        color: var(--danger);
    }

    .form-control {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 11px 12px;
        color: var(--text);
        background: #fff;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
        box-sizing: border-box;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .form-control.is-invalid {
        border-color: var(--danger);
    }

    .error-message {
        display: block;
        margin-top: 6px;
        color: var(--danger);
        font-size: 12px;
    }

    .help-text {
        display: block;
        margin-top: 6px;
        color: var(--muted);
        font-size: 12px;
    }

    .status-options {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .status-option {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 14px;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
    }

    .status-option input {
        accent-color: var(--primary);
    }

    .form-footer {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        padding: 18px 24px;
        background: #f9fafb;
        border-top: 1px solid var(--border);
    }

    .alert {
        margin-bottom: 20px;
        padding: 14px 16px;
        border-radius: 9px;
        font-size: 14px;
    }

    .alert-success {
        color: #166534;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    .alert-danger {
        color: #991b1b;
        background: #fef2f2;
        border: 1px solid #fecaca;
    }

    @media (max-width: 640px) {
        .attendance-page {
            padding: 16px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .form-group.full-width {
            grid-column: auto;
        }

        .form-body,
        .card-heading {
            padding: 18px;
        }

        .form-footer {
            padding: 16px 18px;
        }

        .form-footer .btn {
            flex: 1;
        }
    }
</style>


@section('content')
    <main class="attendance-page">
        <div class="page-header">
            <div>
                <h1>Edit Attendance Record</h1>
                <p>Update the student's attendance information.</p>
            </div>

            <a href="{{ route('admin.attendance-records.index') }}" class="btn btn-light">
                &larr; Back to Records
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                Please correct the errors below and try again.
            </div>
        @endif

        @php
            $currentStatus = old('status', $attendanceRecord->status->value ?? $attendanceRecord->status);
        @endphp

        <form action="{{ route('admin.attendance-records.update', $attendanceRecord) }}" method="POST" class="form-card">
            @csrf
            @method('PUT')

            <div class="card-heading">
                <h2>Attendance Information</h2>
                <p>Fields marked with <span class="required">*</span> are required.</p>
            </div>

            <div class="form-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="attendance_id">
                            Attendance Session <span class="required">*</span>
                        </label>

                        <select name="attendance_id" id="attendance_id"
                            class="form-control @error('attendance_id') is-invalid @enderror" required>
                            <option value="">Select an attendance session</option>

                            @foreach ($attendances as $attendance)
                                <option value="{{ $attendance->id }}" @selected((string) old('attendance_id', $attendanceRecord->attendance_id) === (string) $attendance->id)>
                                    {{ $attendance->attendance_date?->format('d M Y') ?? 'Undated session' }}
                                    — {{ $attendance->schoolClass->class_name ?? 'Class not specified' }}
                                    @if ($attendance->subject)
                                        — {{ $attendance->subject->name }}
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @error('attendance_id')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="student_id">
                            Student <span class="required">*</span>
                        </label>

                        <select name="student_id" id="student_id"
                            class="form-control @error('student_id') is-invalid @enderror" required>
                            <option value="">Select a student</option>

                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" @selected((string) old('student_id', $attendanceRecord->student_id) === (string) $student->id)>
                                    {{ $student->first_name }} {{ $student->last_name }}
                                    @if ($student->student_no)
                                        ({{ $student->student_no }})
                                    @elseif ($student->admission_id)
                                        ({{ $student->admission_id }})
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @error('student_id')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <span class="field-label">
                            Attendance Status <span class="required">*</span>
                        </span>

                        <div class="status-options">
                            @foreach ([
            'present' => 'Present',
            'absent' => 'Absent',
            'late' => 'Late',
            'excused' => 'Excused',
        ] as $value => $label)
                                <label class="status-option">
                                    <input type="radio" name="status" value="{{ $value }}"
                                        @checked($currentStatus === $value) required>
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>

                        @error('status')
                            <span class="error-message">{{ $message }}</span>
                        @enderror

                        <span class="help-text">
                            Select the student's current attendance status.
                        </span>
                    </div>

                    <div class="form-group full-width">
                        <label for="remarks">Remarks</label>

                        <textarea name="remarks" id="remarks" class="form-control @error('remarks') is-invalid @enderror" maxlength="1000"
                            placeholder="Enter any additional attendance notes...">{{ old('remarks', $attendanceRecord->remarks) }}</textarea>

                        @error('remarks')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-footer">
                <a href="{{ route('admin.attendance-records.index') }}" class="btn btn-light">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>
            </div>
        </form>
    </main>
@endsection
