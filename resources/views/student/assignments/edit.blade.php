@extends('layouts.admin')

@section('title', 'Edit Assignment')


<style>
    .assignment-page {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        padding: 30px;
        color: #1f2937;
    }

    .assignment-page,
    .assignment-page * {
        box-sizing: border-box;
    }

    .assignment-page .page-title {
        margin-bottom: 25px;
    }

    .assignment-page .page-title h1 {
        font-size: 25px;
        margin-bottom: 5px;
        color: #111827;
    }

    .assignment-page .page-title p {
        color: #6b7280;
        font-size: 14px;
    }

    .assignment-page .form-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 28px;
    }

    .assignment-page .section-title {
        font-size: 17px;
        padding-bottom: 15px;
        margin-bottom: 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .assignment-page .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .assignment-page .form-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .assignment-page .full {
        grid-column: 1 / -1;
    }

    .assignment-page label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #374151;
    }

    .assignment-page label .required {
        color: #dc2626;
    }

    .assignment-page input,
    .assignment-page select,
    .assignment-page textarea {
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        padding: 11px 12px;
        font-size: 14px;
        outline: none;
        background: white;
        color: #1f2937;
    }

    .assignment-page textarea {
        min-height: 130px;
        resize: vertical;
    }

    .assignment-page input:focus,
    .assignment-page select:focus,
    .assignment-page textarea:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .1);
    }

    .assignment-page .form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .assignment-page .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .assignment-page .btn-primary {
        background: #4f46e5;
        color: white;
    }

    .assignment-page .btn-primary:hover {
        background: #4338ca;
    }

    .assignment-page .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .assignment-page .btn-secondary:hover {
        background: #d1d5db;
    }

    .assignment-page .field-error {
        border-color: #dc2626;
    }

    .assignment-page .error-text {
        color: #dc2626;
        font-size: 12px;
        margin-top: 5px;
    }

    .assignment-page .alert {
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .assignment-page .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .assignment-page .current-attachment {
        margin-top: 10px;
        font-size: 13px;
        color: #4b5563;
        overflow-wrap: anywhere;
    }

    .assignment-page .current-attachment a {
        color: #2563eb;
        text-decoration: none;
    }

    .assignment-page .help {
        font-size: 12px;
        color: #6b7280;
        margin-top: 6px;
    }

    @media (max-width: 700px) {
        .assignment-page {
            padding: 18px 14px;
        }

        .assignment-page .form-grid {
            grid-template-columns: 1fr;
        }

        .assignment-page .full {
            grid-column: auto;
        }

        .assignment-page .form-card {
            padding: 20px;
        }

        .assignment-page .form-actions {
            flex-direction: column-reverse;
        }

        .assignment-page .form-actions .btn {
            width: 100%;
        }
    }
</style>


@section('content')

    <div class="assignment-page">

        <div class="page-title">
            <h1>Edit Assignment</h1>
            <p>Update assignment information and submission requirements.</p>
        </div>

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

        <form id="editForm" action="{{ route('admin.assignments.update', $assignment) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-card">

                <h3 class="section-title">Assignment Information</h3>

                <div class="form-grid">

                    {{-- Assignment Title --}}
                    <div class="form-group full">
                        <label for="title">
                            Assignment Title <span class="required">*</span>
                        </label>

                        <input type="text" id="title" name="title" value="{{ old('title', $assignment->title) }}"
                            placeholder="Enter assignment title" class="@error('title') field-error @enderror" required>

                        @error('title')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Academic Year --}}
                    <div class="form-group">
                        <label for="academic_year_id">
                            Academic Year <span class="required">*</span>
                        </label>

                        <select id="academic_year_id" name="academic_year_id"
                            class="@error('academic_year_id') field-error @enderror" required>
                            <option value="">Select Academic Year</option>

                            @foreach ($academicYears as $academicYear)
                                <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id', $assignment->academic_year_id) === (string) $academicYear->id)>
                                    {{ $academicYear->name ?? ($academicYear->academic_year ?? 'Academic Year #' . $academicYear->id) }}
                                </option>
                            @endforeach
                        </select>

                        @error('academic_year_id')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Subject --}}
                    <div class="form-group">
                        <label for="subject_id">
                            Subject <span class="required">*</span>
                        </label>

                        <select id="subject_id" name="subject_id" class="@error('subject_id') field-error @enderror"
                            required>
                            <option value="">Select Subject</option>

                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" @selected((string) old('subject_id', $assignment->subject_id) === (string) $subject->id)>
                                    {{ $subject->name ?? ($subject->subject_name ?? 'Subject #' . $subject->id) }}
                                </option>
                            @endforeach
                        </select>

                        @error('subject_id')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Class --}}
                    <div class="form-group">
                        <label for="school_class_id">
                            Class <span class="required">*</span>
                        </label>

                        <select id="school_class_id" name="school_class_id"
                            class="@error('school_class_id') field-error @enderror" required>
                            <option value="">Select Class</option>

                            @foreach ($schoolClasses as $schoolClass)
                                <option value="{{ $schoolClass->id }}" @selected((string) old('school_class_id', $assignment->school_class_id) === (string) $schoolClass->id)>
                                    {{ $schoolClass->name ?? ($schoolClass->class_name ?? 'Class #' . $schoolClass->id) }}
                                </option>
                            @endforeach
                        </select>

                        @error('school_class_id')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Teacher --}}
                    <div class="form-group">
                        <label for="teacher_id">Teacher</label>

                        <select id="teacher_id" name="teacher_id" class="@error('teacher_id') field-error @enderror">
                            <option value="">Select Teacher</option>

                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}" @selected((string) old('teacher_id', $assignment->teacher_id) === (string) $teacher->id)>
                                    {{ $teacher->name ?? trim(($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? '')) ?: 'Teacher #' . $teacher->id }}
                                </option>
                            @endforeach
                        </select>

                        @error('teacher_id')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Total Marks --}}
                    <div class="form-group">
                        <label for="total_marks">
                            Total Marks <span class="required">*</span>
                        </label>

                        <input type="number" id="total_marks" name="total_marks"
                            value="{{ old('total_marks', $assignment->total_marks) }}" min="1"
                            placeholder="e.g. 100" class="@error('total_marks') field-error @enderror" required>

                        @error('total_marks')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Assignment Date --}}
                    <div class="form-group">
                        <label for="assignment_date">
                            Assignment Date <span class="required">*</span>
                        </label>

                        <input type="date" id="assignment_date" name="assignment_date"
                            value="{{ old('assignment_date', $assignment->assignment_date ? \Illuminate\Support\Carbon::parse($assignment->assignment_date)->format('Y-m-d') : '') }}"
                            class="@error('assignment_date') field-error @enderror" required>

                        @error('assignment_date')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Due Date --}}
                    <div class="form-group">
                        <label for="due_date">
                            Due Date <span class="required">*</span>
                        </label>

                        <input type="date" id="due_date" name="due_date"
                            value="{{ old('due_date', $assignment->due_date ? \Illuminate\Support\Carbon::parse($assignment->due_date)->format('Y-m-d') : '') }}"
                            class="@error('due_date') field-error @enderror" required>

                        @error('due_date')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Instructions --}}
                    <div class="form-group full">
                        <label for="instructions">
                            Instructions <span class="required">*</span>
                        </label>

                        <textarea id="instructions" name="instructions" placeholder="Enter assignment instructions..."
                            class="@error('instructions') field-error @enderror" required>{{ old('instructions', $assignment->instructions) }}</textarea>

                        @error('instructions')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Attachment --}}
                    <div class="form-group full">
                        <label for="attachment">Attachment</label>

                        <input type="file" id="attachment" name="attachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                            class="@error('attachment') field-error @enderror">

                        <div class="help">
                            Upload a new file only if you want to replace the current attachment.
                        </div>

                        @if ($assignment->attachment)
                            <div class="current-attachment">
                                Current attachment:
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($assignment->attachment) }}"
                                    target="_blank" rel="noopener noreferrer">
                                    View current file
                                </a>
                            </div>
                        @endif

                        @error('attachment')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="form-actions">

                    <a href="{{ route('admin.assignments.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Update Assignment
                    </button>

                </div>

            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editForm');
            const assignmentDate = document.getElementById('assignment_date');
            const dueDate = document.getElementById('due_date');

            function validateDueDate() {
                dueDate.setCustomValidity('');

                if (
                    assignmentDate.value &&
                    dueDate.value &&
                    dueDate.value < assignmentDate.value
                ) {
                    dueDate.setCustomValidity(
                        'Due date cannot be earlier than assignment date.'
                    );
                }
            }

            assignmentDate.addEventListener('change', validateDueDate);
            dueDate.addEventListener('change', validateDueDate);

            form.addEventListener('submit', function(event) {
                validateDueDate();

                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.reportValidity();
                }
            });
        });
    </script>

@endsection
