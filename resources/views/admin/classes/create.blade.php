@extends('layouts.admin')

@section('title', 'Create Class')


<style>
    .class-form-page {
        max-width: 1100px;
        margin: 0 auto;
        padding: 30px;
        color: #1f2937;
    }

    .class-form-page .page-header {
        margin-bottom: 24px;
    }

    .class-form-page .page-header h1 {
        margin: 0 0 6px;
        font-size: 27px;
    }

    .class-form-page .page-header p,
    .class-form-page .help {
        margin: 0;
        color: #6b7280;
        font-size: 13px;
    }

    .class-form-page .form-card {
        padding: 24px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
    }

    .class-form-page .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .class-form-page .form-group {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 7px;
        margin: 0;
        padding: 0;
        border: 0;
    }

    .class-form-page .form-group.full {
        grid-column: 1 / -1;
    }

    .class-form-page label,
    .class-form-page legend {
        padding: 0;
        font-size: 13px;
        font-weight: 600;
    }

    .class-form-page .required {
        color: #b91c1c;
    }

    .class-form-page input[type="text"],
    .class-form-page input[type="number"],
    .class-form-page select,
    .class-form-page textarea {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background: #fff;
        color: #1f2937;
        font: inherit;
    }

    .class-form-page input:focus,
    .class-form-page select:focus,
    .class-form-page textarea:focus {
        border-color: #2563eb;
        outline: 2px solid rgba(37, 99, 235, .25);
        outline-offset: 0;
    }

    .class-form-page .is-invalid {
        border-color: #b91c1c;
    }

    .class-form-page textarea {
        min-height: 110px;
        resize: vertical;
    }

    .class-form-page .subject-options {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 10px;
        padding: 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #f8fafc;
    }

    .class-form-page .subject-option {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 10px;
        border: 1px solid #e5e7eb;
        border-radius: 7px;
        background: #fff;
        cursor: pointer;
    }

    .class-form-page .subject-option input {
        width: auto;
        margin: 2px 0 0;
        accent-color: #2563eb;
    }

    .class-form-page .subject-option span {
        display: grid;
        gap: 3px;
        font-weight: 600;
    }

    .class-form-page .subject-option small {
        color: #6b7280;
        font-weight: 400;
    }

    .class-form-page .field-error {
        color: #b91c1c;
        font-size: 13px;
    }

    .class-form-page .alert-error {
        margin-bottom: 18px;
        padding: 12px 16px;
        border: 1px solid #fecaca;
        border-radius: 6px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 14px;
    }

    .class-form-page .alert-error ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .class-form-page .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
    }

    .class-form-page .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
    }

    .class-form-page .btn-primary {
        background: #2563eb;
        color: #fff;
    }

    .class-form-page .btn-primary:hover {
        background: #1d4ed8;
    }

    .class-form-page .btn-secondary {
        border-color: #d1d5db;
        background: #fff;
        color: #374151;
    }

    .class-form-page .btn-secondary:hover {
        background: #f3f4f6;
    }

    @media (max-width: 700px) {
        .class-form-page {
            padding: 20px 15px;
        }

        .class-form-page .form-grid {
            grid-template-columns: 1fr;
        }

        .class-form-page .form-group.full {
            grid-column: auto;
        }
    }
</style>


@section('content')
    @php
        $selectedSubjectIds = collect(old('subject_ids', []))->map(fn($id) => (string) $id)->all();
    @endphp

    <main class="class-form-page">
        <header class="page-header">
            <h1>Create School Class</h1>
            <p>Enter the class details and assign its academic year.</p>
        </header>

        @if ($errors->any())
            <div class="alert-error" role="alert">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="form-card" action="{{ route('admin.classes.store') }}" method="POST" novalidate>
            @csrf

            <div class="form-grid">
                {{-- Class name --}}
                <div class="form-group">
                    <label for="class_name">Class name <span class="required" aria-hidden="true">*</span></label>
                    <select id="class_name" name="class_name" required @class(['is-invalid' => $errors->has('class_name')])
                        @error('class_name') aria-invalid="true" aria-describedby="class_name_error" @enderror>
                        <option value="">Select a class</option>
                        @foreach ($classNames as $className)
                            <option value="{{ $className }}" @selected(old('class_name') === $className)>
                                {{ $className }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_name')
                        <span class="field-error" id="class_name_error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Class code --}}
                <div class="form-group">
                    <label for="code">Class code <span class="required" aria-hidden="true">*</span></label>
                    <input id="code" name="code" type="text" value="{{ old('code') }}" required maxlength="50"
                        @class(['is-invalid' => $errors->has('code')])
                        @error('code') aria-invalid="true" aria-describedby="code_error" @enderror>
                    @error('code')
                        <span class="field-error" id="code_error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Level --}}
                <div class="form-group">
                    <label for="level">Level <span class="required" aria-hidden="true">*</span></label>
                    <input id="level" name="level" type="text" value="{{ old('level') }}" required maxlength="50"
                        @class(['is-invalid' => $errors->has('level')])
                        @error('level') aria-invalid="true" aria-describedby="level_error" @enderror>
                    @error('level')
                        <span class="field-error" id="level_error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Section --}}
                <div class="form-group">
                    <label for="section">Section</label>
                    <input id="section" name="section" type="text" value="{{ old('section') }}" maxlength="50"
                        @class(['is-invalid' => $errors->has('section')])
                        @error('section') aria-invalid="true" aria-describedby="section_error" @enderror>
                    @error('section')
                        <span class="field-error" id="section_error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Room --}}
                <div class="form-group">
                    <label for="room">Room</label>
                    <input id="room" name="room" type="text" value="{{ old('room') }}" maxlength="100"
                        @class(['is-invalid' => $errors->has('room')])
                        @error('room') aria-invalid="true" aria-describedby="room_error" @enderror>
                    @error('room')
                        <span class="field-error" id="room_error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Capacity --}}
                <div class="form-group">
                    <label for="capacity">Capacity <span class="required" aria-hidden="true">*</span></label>
                    <input id="capacity" name="capacity" type="number" min="1" max="1000" inputmode="numeric"
                        value="{{ old('capacity') }}" required @class(['is-invalid' => $errors->has('capacity')])
                        @error('capacity') aria-invalid="true" aria-describedby="capacity_error" @enderror>
                    @error('capacity')
                        <span class="field-error" id="capacity_error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Academic year --}}
                <div class="form-group">
                    <label for="academic_year_id">Academic year <span class="required" aria-hidden="true">*</span></label>
                    <select id="academic_year_id" name="academic_year_id" required @class(['is-invalid' => $errors->has('academic_year_id')])
                        @error('academic_year_id') aria-invalid="true" aria-describedby="academic_year_id_error" @enderror>
                        <option value="">Select an academic year</option>
                        @foreach ($academicYears as $academicYear)
                            <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id') === (string) $academicYear->id)>
                                {{ $academicYear->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('academic_year_id')
                        <span class="field-error" id="academic_year_id_error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Class teacher --}}
                <div class="form-group">
                    <label for="teacher_id">Class teacher</label>
                    <select id="teacher_id" name="teacher_id" @class(['is-invalid' => $errors->has('teacher_id')])
                        @error('teacher_id') aria-invalid="true" aria-describedby="teacher_id_error" @enderror>
                        <option value="">No teacher assigned</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected((string) old('teacher_id') === (string) $teacher->id)>
                                {{ trim($teacher->first_name . ' ' . $teacher->last_name) }}
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <span class="field-error" id="teacher_id_error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label for="status">Status <span class="required" aria-hidden="true">*</span></label>
                    <select id="status" name="status" required @class(['is-invalid' => $errors->has('status')])
                        @error('status') aria-invalid="true" aria-describedby="status_error" @enderror>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', 'active') === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <span class="field-error" id="status_error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Subjects --}}
                <fieldset class="form-group full" aria-describedby="subject_ids_help">
                    <legend>Subjects assigned to this class</legend>

                    <div class="subject-options">
                        @forelse ($subjects as $subject)
                            <label class="subject-option" for="subject_{{ $subject->id }}">
                                <input id="subject_{{ $subject->id }}" type="checkbox" name="subject_ids[]"
                                    value="{{ $subject->id }}" @checked(in_array((string) $subject->id, $selectedSubjectIds, true))>
                                <span>
                                    {{ $subject->name }}
                                    <small>{{ $subject->code }}</small>
                                </span>
                            </label>
                        @empty
                            <p class="help">No active subjects are available to assign.</p>
                        @endforelse
                    </div>

                    @error('subject_ids')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                    @error('subject_ids.*')
                        <span class="field-error">{{ $message }}</span>
                    @enderror

                    <p class="help" id="subject_ids_help">
                        The assigned class teacher can create assignments and attendance for these subjects.
                    </p>
                </fieldset>

                {{-- Description --}}
                <div class="form-group full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" maxlength="2000" @class(['is-invalid' => $errors->has('description')])
                        @error('description') aria-invalid="true" aria-describedby="description_error" @enderror>{{ old('description') }}</textarea>
                    @error('description')
                        <span class="field-error" id="description_error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('admin.classes.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Create class</button>
            </div>
        </form>
    </main>
@endsection
