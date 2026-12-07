@extends('layouts.admin')

@section('title', $timetable->exists ? 'Edit Timetable Lesson' : 'Add Timetable Lesson')

@section('content')
<section class="timetable-form-page">
    <header>
        <h1>{{ $timetable->exists ? 'Edit timetable lesson' : 'Add timetable lesson' }}</h1>
        <p>Lessons can only use subjects assigned to the selected class.</p>
    </header>

    <form method="POST" action="{{ $timetable->exists ? route('admin.timetables.update', $timetable) : route('admin.timetables.store') }}">
        @csrf
        @if ($timetable->exists)
            @method('PUT')
        @endif

        <label>
            Class
            <select name="school_class_id" id="school_class_id" required>
                <option value="">Select class</option>
                @foreach ($schoolClasses as $class)
                    <option value="{{ $class->id }}" @selected((string) old('school_class_id', $timetable->school_class_id) === (string) $class->id)>
                        {{ $class->class_name }}{{ $class->section ? ' · '.$class->section : '' }}
                    </option>
                @endforeach
            </select>
            @error('school_class_id')<small>{{ $message }}</small>@enderror
        </label>

        <label>
            Subject
            <select name="subject_id" id="subject_id" required>
                <option value="">Select subject</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" data-classes="{{ $subject->schoolClasses->pluck('id')->implode(',') }}"
                        @selected((string) old('subject_id', $timetable->subject_id) === (string) $subject->id)>
                        {{ $subject->name }}{{ $subject->code ? ' ('.$subject->code.')' : '' }}
                    </option>
                @endforeach
            </select>
            @error('subject_id')<small>{{ $message }}</small>@enderror
        </label>

        <label>
            Teacher
            <select name="teacher_id">
                <option value="">Not assigned</option>
                @foreach ($teachers as $teacher)
                    <option value="{{ $teacher->id }}" @selected((string) old('teacher_id', $timetable->teacher_id) === (string) $teacher->id)>
                        {{ $teacher->full_name }}
                    </option>
                @endforeach
            </select>
            @error('teacher_id')<small>{{ $message }}</small>@enderror
        </label>

        <label>
            Day
            <select name="day_of_week" required>
                <option value="">Select day</option>
                @foreach ($days as $day)
                    <option value="{{ $day }}" @selected(old('day_of_week', $timetable->day_of_week) === $day)>{{ $day }}</option>
                @endforeach
            </select>
            @error('day_of_week')<small>{{ $message }}</small>@enderror
        </label>

        <label>
            Start time
            <input type="time" name="start_time" value="{{ old('start_time', $timetable->start_time ? substr($timetable->start_time, 0, 5) : '') }}" required>
            @error('start_time')<small>{{ $message }}</small>@enderror
        </label>

        <label>
            End time
            <input type="time" name="end_time" value="{{ old('end_time', $timetable->end_time ? substr($timetable->end_time, 0, 5) : '') }}" required>
            @error('end_time')<small>{{ $message }}</small>@enderror
        </label>

        <label>
            Room
            <input type="text" name="room" value="{{ old('room', $timetable->room) }}" maxlength="100">
            @error('room')<small>{{ $message }}</small>@enderror
        </label>

        <div class="form-actions">
            <button type="submit">{{ $timetable->exists ? 'Save changes' : 'Create lesson' }}</button>
            <a href="{{ route('admin.timetables.index') }}">Cancel</a>
        </div>
    </form>
</section>

<style>
    .timetable-form-page { max-width:900px; margin:28px auto; padding:28px; color:#1f2937; background:#fff; border:1px solid #e5e7eb; border-radius:10px; }
    .timetable-form-page h1 { margin:0 0 6px; font-size:25px; }
    .timetable-form-page header p { margin:0 0 22px; color:#6b7280; }
    .timetable-form-page form { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
    .timetable-form-page label { display:grid; gap:7px; font-weight:600; }
    .timetable-form-page input,.timetable-form-page select { width:100%; padding:10px; border:1px solid #d1d5db; border-radius:6px; font:inherit; }
    .timetable-form-page small { color:#b91c1c; font-weight:400; }
    .form-actions { grid-column:1/-1; display:flex; align-items:center; gap:14px; margin-top:8px; }
    .form-actions button { padding:10px 15px; border:0; border-radius:6px; color:#fff; background:#4f46e5; cursor:pointer; }
    .form-actions a { color:#1d4ed8; }
    @media (max-width:640px) { .timetable-form-page { margin:16px; padding:20px; } .timetable-form-page form { grid-template-columns:1fr; } }
</style>

<script>
    const classSelect = document.getElementById('school_class_id');
    const subjectSelect = document.getElementById('subject_id');

    function filterSubjects() {
        const selectedClass = classSelect.value;
        [...subjectSelect.options].forEach((option, index) => {
            if (index === 0) return;
            const classIds = option.dataset.classes.split(',');
            option.hidden = selectedClass !== '' && !classIds.includes(selectedClass);
            if (option.hidden && option.selected) subjectSelect.value = '';
        });
    }

    classSelect.addEventListener('change', filterSubjects);
    filterSubjects();
</script>
@endsection
