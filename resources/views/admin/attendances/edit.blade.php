@extends('layouts.admin')

@section('title', 'Edit Attendance')


<style>
    .attendance-edit {
        max-width: 1000px;
        padding: 30px;
        color: #1f2937;
    }

    .attendance-edit * {
        box-sizing: border-box;
    }

    .attendance-edit .page-title {
        margin-bottom: 25px;
    }

    .attendance-edit .page-title h1 {
        font-size: 25px;
        margin-bottom: 6px;
    }

    .attendance-edit .page-title p {
        color: #6b7280;
        font-size: 14px;
    }

    .attendance-edit .card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .attendance-edit .card-header {
        padding: 18px 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .attendance-edit .card-header h3 {
        font-size: 17px;
        margin: 0;
    }

    .attendance-edit .card-body {
        padding: 22px;
    }

    .attendance-edit .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .attendance-edit .form-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .attendance-edit .full-width {
        grid-column: 1 / -1;
    }

    .attendance-edit label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .attendance-edit label span {
        color: #dc2626;
    }

    .attendance-edit input,
    .attendance-edit select {
        width: 100%;
        border: 1px solid #d1d5db;
        padding: 11px;
        border-radius: 7px;
        outline: none;
        background: #fff;
        color: #1f2937;
        font-size: 14px;
    }

    .attendance-edit input:focus,
    .attendance-edit select:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgb(79 70 229 / 10%);
    }

    .attendance-edit .field-error {
        margin-top: 5px;
        color: #dc2626;
        font-size: 12px;
    }

    .attendance-edit .record-info {
        background: #f9fafb;
        padding: 18px;
        border-radius: 8px;
    }

    .attendance-edit .record-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .attendance-edit .record-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 20px;
        color: #6b7280;
        font-size: 13px;
    }

    .attendance-edit .alert {
        padding: 13px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .attendance-edit .alert-success {
        background: #dcfce7;
        color: #166534;
    }

    .attendance-edit .alert-error {
        background: #fee2e2;
        color: #991b1b;
    }

    .attendance-edit .actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .attendance-edit .btn {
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

    .attendance-edit .btn-primary {
        background: #4f46e5;
        color: #fff;
    }

    .attendance-edit .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .attendance-edit .btn-danger {
        background: #dc2626;
        color: #fff;
    }

    .attendance-edit .btn:hover {
        opacity: .9;
    }

    @media (max-width: 700px) {
        .attendance-edit {
            padding: 16px;
        }

        .attendance-edit .form-grid {
            grid-template-columns: 1fr;
        }

        .attendance-edit .full-width {
            grid-column: auto;
        }

        .attendance-edit .actions {
            flex-direction: column;
        }

        .attendance-edit .actions .btn {
            width: 100%;
        }
    }
</style>


@section('content')

    @php
        $academicYear = $attendance->academicYear;

        $academicYearLabel =
            $academicYear?->name ??
            ($academicYear?->academic_year ?? ($academicYear?->year ?? 'Academic year unavailable'));

        $schoolClass = $attendance->schoolClass;

        $subject = $attendance->subject;
    @endphp

    <main class="attendance-edit">

        <div class="page-title">
            <h1>Edit Attendance</h1>
            <p>Update the date, academic year, class, or subject for this attendance session.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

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

        {{-- Attendance session information --}}
        <section class="card">
            <div class="card-header">
                <h3>Attendance Session</h3>
            </div>

            <div class="card-body">
                <div class="record-info">
                    <div class="record-title">
                        Attendance #{{ $attendance->id }}
                    </div>

                    <div class="record-meta">
                        <span>
                            <strong>Academic Year:</strong>
                            {{ $academicYearLabel }}
                        </span>

                        <span>
                            <strong>Class:</strong>
                            {{ $schoolClass?->class_name ?? 'Class unavailable' }}
                        </span>

                        <span>
                            <strong>Subject:</strong>
                            {{ $subject->name ?? ($subject->subject_name ?? ($subject ? 'Subject #' . $subject->id : 'General Attendance')) }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Update attendance session --}}
        <form id="editAttendanceForm" action="{{ route('admin.attendances.update', $attendance) }}" method="POST">
            @csrf
            @method('PUT')

            <section class="card">
                <div class="card-header">
                    <h3>Attendance Information</h3>
                </div>

                <div class="card-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="attendance_date">
                                Date <span>*</span>
                            </label>

                            <input type="date" id="attendance_date" name="attendance_date"
                                value="{{ old(
                                    'attendance_date',
                                    $attendance->attendance_date
                                        ? \Illuminate\Support\Carbon::parse($attendance->attendance_date)->format('Y-m-d')
                                        : '',
                                ) }}"
                                required>

                            @error('attendance_date')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="academic_year_id">
                                Academic Year <span>*</span>
                            </label>

                            <select id="academic_year_id" name="academic_year_id" required>
                                <option value="">Select Academic Year</option>

                                @foreach ($academicYears as $year)
                                    @php
                                        $yearLabel =
                                            $year->name ??
                                            ($year->academic_year ?? ($year->year ?? 'Academic Year #' . $year->id));
                                    @endphp

                                    <option value="{{ $year->id }}" @selected((string) old('academic_year_id', $attendance->academic_year_id) === (string) $year->id)>
                                        {{ $yearLabel }}
                                    </option>
                                @endforeach
                            </select>

                            @error('academic_year_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="school_class_id">
                                Class <span>*</span>
                            </label>

                            <select id="school_class_id" name="school_class_id" required>
                                <option value="">Select Class</option>

                                @foreach ($schoolClasses as $class)
                                    <option value="{{ $class->id }}" @selected((string) old('school_class_id', $attendance->school_class_id) === (string) $class->id)>
                                        {{ $class->class_name }}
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

                                @foreach ($subjects as $item)
                                    <option value="{{ $item->id }}" @selected((string) old('subject_id', $attendance->subject_id) === (string) $item->id)>
                                        {{ $item->name ?? ($item->subject_name ?? 'Subject #' . $item->id) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('subject_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </section>

            <div class="actions">
                <a href="{{ route('admin.attendances.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Attendance
                </button>
            </div>
        </form>

        {{-- Delete is a separate form, not nested inside the update form. --}}
        <form action="{{ route('admin.attendances.destroy', $attendance) }}" method="POST" id="deleteAttendanceForm"
            style="margin-top: 12px; text-align: right;">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger"
                onclick="return confirm('Are you sure you want to delete this attendance session? This action cannot be undone.')">
                Delete Attendance Session
            </button>
        </form>

    </main>

@endsection
