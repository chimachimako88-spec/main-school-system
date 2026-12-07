@extends('layouts.teacher')

@section('title', 'Create Assignment')

@section('content')

    <style>
        .assignments-page,
        .assignments-page * {
            box-sizing: border-box;
        }

        .assignments-page {
            width: 100%;
            padding: 30px;
            color: #1f2937;
        }

        .assignments-page .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .assignments-page .page-heading h1 {
            font-size: 25px;
            font-weight: 700;
            margin: 0 0 6px;
            color: #111827;
        }

        .assignments-page .page-heading p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .assignments-page .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .assignments-page .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
        }

        .assignments-page .card-header h3 {
            color: #111827;
            font-size: 17px;
            font-weight: 700;
            margin: 0;
        }

        .assignments-page .card-header p {
            color: #6b7280;
            font-size: 13px;
            margin: 5px 0 0;
        }

        .assignments-page .card-body {
            padding: 24px;
        }

        .assignments-page .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .assignments-page .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 0;
        }

        .assignments-page .form-group label {
            color: #374151;
            font-size: 13px;
            font-weight: 600;
        }

        .assignments-page .required {
            color: #dc2626;
        }

        .assignments-page .form-control {
            width: 100%;
            min-height: 43px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: #374151;
            font-family: inherit;
            font-size: 13px;
            transition: .2s ease;
        }

        .assignments-page .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .assignments-page textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .assignments-page .form-wide {
            grid-column: 1 / -1;
        }

        .assignments-page .form-help {
            color: #9ca3af;
            font-size: 11px;
            line-height: 1.5;
        }

        .assignments-page .form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .assignments-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s ease;
        }

        .assignments-page .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .assignments-page .btn-primary:hover {
            background: #1d4ed8;
            color: #fff;
        }

        .assignments-page .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .assignments-page .btn-secondary:hover {
            background: #d1d5db;
        }

        .assignments-page .alert {
            padding: 14px 16px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 13px;
        }

        .assignments-page .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .assignments-page .alert-error ul {
            margin: 0;
            padding-left: 20px;
        }

        .assignments-page .alert-error li+li {
            margin-top: 5px;
        }

        .assignments-page .empty-card {
            max-width: 850px;
            padding: 28px;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            background: #eff6ff;
        }

        .assignments-page .empty-card h2 {
            color: #1e3a8a;
            font-size: 19px;
            margin: 0 0 10px;
        }

        .assignments-page .empty-card p {
            color: #475569;
            font-size: 14px;
            line-height: 1.7;
            margin: 0 0 18px;
        }

        .assignments-page .empty-card a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .assignments-page .empty-card a:hover {
            text-decoration: underline;
        }

        @media (max-width: 800px) {
            .assignments-page .form-grid {
                grid-template-columns: 1fr;
            }

            .assignments-page .form-wide {
                grid-column: auto;
            }
        }

        @media (max-width: 700px) {
            .assignments-page {
                padding: 18px 14px;
            }

            .assignments-page .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .assignments-page .card-body {
                padding: 18px;
            }

            .assignments-page .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .assignments-page .form-actions .btn {
                width: 100%;
            }

            .assignments-page .empty-card {
                padding: 20px;
            }
        }
    </style>

    <div class="assignments-page">

        {{-- Page Heading --}}
        <div class="page-heading">
            <div>
                <h1>Create Assignment</h1>
                <p>Create an assignment for a class and subject assigned to you.</p>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-error">
                <strong style="display:block; margin-bottom:8px;">
                    Please correct the following errors:
                </strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($classes->isEmpty())

            {{-- Empty State --}}
            <div class="empty-card" role="status">

                <h2>
                    {{ $hasAssignedClasses ? 'Your assigned class has no subjects yet' : 'No class is assigned to your account yet' }}
                </h2>

                <p>
                    @if ($hasAssignedClasses)
                        Your class is assigned, but no subjects are linked to it.
                        Ask an administrator to edit the class, assign its subjects,
                        and save the changes before creating an assignment.
                    @else
                        Ask an administrator to assign you as the class teacher
                        and add the subjects you teach. Once that is saved,
                        the class will appear here.
                    @endif
                </p>

                <a href="{{ route('teacher.classes.index') }}">
                    <i class="fas fa-arrow-right"></i>
                    View my classes
                </a>

            </div>
        @else
            {{-- Assignment Form --}}
            <div class="card">

                <div class="card-header">
                    <h3>Assignment Information</h3>
                    <p>Fill in the details below to create your assignment.</p>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('teacher.assignments.store') }}" enctype="multipart/form-data">

                        @csrf

                        <div class="form-grid">

                            {{-- Class --}}
                            <div class="form-group">
                                <label for="class_id">
                                    Class <span class="required">*</span>
                                </label>

                                <select id="class_id" name="class_id" class="form-control" required>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->id }}" @selected((string) old('class_id', $classes->first()->id) === (string) $class->id)>
                                            {{ $class->class_name }} {{ $class->section }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Subject --}}
                            <div class="form-group">
                                <label for="subject_id">
                                    Subject <span class="required">*</span>
                                </label>

                                <select id="subject_id" name="subject_id" class="form-control" required>
                                    @foreach ($classes as $class)
                                        @foreach ($class->subjects as $subject)
                                            <option value="{{ $subject->id }}" data-class="{{ $class->id }}"
                                                @selected((string) old('subject_id') === (string) $subject->id)>
                                                {{ $subject->name }} ({{ $class->class_name }})
                                            </option>
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>

                            {{-- Title --}}
                            <div class="form-group">
                                <label for="title">
                                    Assignment Title <span class="required">*</span>
                                </label>

                                <input type="text" id="title" name="title" class="form-control"
                                    value="{{ old('title') }}" maxlength="150" placeholder="Enter assignment title"
                                    required>
                            </div>

                            {{-- Total Marks --}}
                            <div class="form-group">
                                <label for="total_marks">
                                    Total Marks <span class="required">*</span>
                                </label>

                                <input type="number" id="total_marks" name="total_marks" class="form-control"
                                    min="1" max="1000" value="{{ old('total_marks', 100) }}" required>
                            </div>

                            {{-- Assigned Date --}}
                            <div class="form-group">
                                <label for="assigned_date">
                                    Assigned Date <span class="required">*</span>
                                </label>

                                <input type="date" id="assigned_date" name="assigned_date" class="form-control"
                                    value="{{ old('assigned_date', today()->toDateString()) }}" required>
                            </div>

                            {{-- Due Date --}}
                            <div class="form-group">
                                <label for="due_date">
                                    Due Date <span class="required">*</span>
                                </label>

                                <input type="date" id="due_date" name="due_date" class="form-control"
                                    value="{{ old('due_date') }}" required>
                            </div>

                            {{-- Instructions --}}
                            <div class="form-group form-wide">
                                <label for="instructions">
                                    Instructions
                                </label>

                                <textarea id="instructions" name="instructions" class="form-control" maxlength="5000" rows="5"
                                    placeholder="Enter assignment instructions...">{{ old('instructions') }}</textarea>

                                <span class="form-help">
                                    Provide clear instructions to help students complete the assignment.
                                </span>
                            </div>

                            {{-- Attachment --}}
                            <div class="form-group form-wide">
                                <label for="attachment">
                                    Attachment (Optional)
                                </label>

                                <input type="file" id="attachment" name="attachment" class="form-control"
                                    accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.zip">

                                <span class="form-help">
                                    Supported formats: PDF, DOC, DOCX, PPT, PPTX,
                                    XLS, XLSX, JPG, JPEG, PNG and ZIP.
                                </span>
                            </div>

                        </div>

                        {{-- Form Actions --}}
                        <div class="form-actions">

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Create Assignment
                            </button>

                            <a href="{{ route('teacher.assignments.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                                Cancel
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        @endif

    </div>

    {{-- Class and Subject Filtering --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const classSelect = document.getElementById('class_id');
            const subjectSelect = document.getElementById('subject_id');

            if (!classSelect || !subjectSelect) {
                return;
            }

            function updateSubjects() {
                let selectedVisible = false;

                for (const option of subjectSelect.options) {
                    option.hidden = option.dataset.class !== classSelect.value;
                    option.disabled = option.hidden;

                    if (!option.hidden && option.selected) {
                        selectedVisible = true;
                    }
                }

                if (!selectedVisible) {
                    const first = Array.from(subjectSelect.options)
                        .find(option => !option.hidden);

                    if (first) {
                        first.selected = true;
                    }
                }
            }

            classSelect.addEventListener('change', updateSubjects);

            updateSubjects();
        });
    </script>

@endsection
