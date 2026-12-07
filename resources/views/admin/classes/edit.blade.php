@extends('layouts.admin')

@section('title', 'Edit Class')

@section('content')
    @php
        $currentStatus =
            $schoolClass->status instanceof \BackedEnum ? $schoolClass->status->value : $schoolClass->status ?? '';
        $currentAcademicYearId = old('academic_year_id', $schoolClass->academic_year_id);
        $currentTeacherId = old('teacher_id', $schoolClass->teacher_id);
        $currentLevel = old('level', $schoolClass->level);
        $currentSection = old('section', $schoolClass->section);

        $selectedSubjectIds = collect(old('subject_ids', $schoolClass->subjects->modelKeys()))
            ->map(fn($id) => (string) $id)
            ->all();

        $levels = ['Primary', 'Junior Secondary', 'Senior Secondary'];
        $sections = ['A', 'B', 'C', 'D'];

        // Keep a saved value visible even when it is not in the standard lists.
        if ($currentLevel && !in_array($currentLevel, $levels, true)) {
            $levels[] = $currentLevel;
        }

        if ($currentSection && !in_array($currentSection, $sections, true)) {
            $sections[] = $currentSection;
        }
    @endphp

    <style>
        .class-edit {
            --ce-primary: #2563eb;
            --ce-primary-dark: #1d4ed8;
            --ce-text: #1f2937;
            --ce-heading: #111827;
            --ce-muted: #6b7280;
            --ce-label: #374151;
            --ce-border: #e5e7eb;
            --ce-border-strong: #d1d5db;
            --ce-danger: #dc2626;

            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 30px;
            color: var(--ce-text);
        }

        .class-edit,
        .class-edit *,
        .class-edit *::before,
        .class-edit *::after {
            box-sizing: border-box;
        }

        /* Header */
        .class-edit .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
        }

        .class-edit .page-header h1 {
            margin: 0 0 6px;
            font-size: 26px;
            font-weight: 700;
            color: var(--ce-heading);
        }

        .class-edit .page-header p {
            margin: 0;
            font-size: 14px;
            color: var(--ce-muted);
        }

        .class-edit .class-meta {
            margin-top: 8px;
            font-size: 12px;
            color: var(--ce-muted);
        }

        /* Alerts */
        .class-edit .alert {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 8px;
            font-size: 14px;
        }

        .class-edit .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .class-edit .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .class-edit .alert ul {
            margin: 8px 0 0 20px;
            padding: 0;
        }

        /* Cards */
        .class-edit .card {
            margin-bottom: 20px;
            padding: 26px;
            border: 1px solid var(--ce-border);
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 1px 2px rgb(16 24 40 / 5%);
        }

        .class-edit .card h2 {
            margin: 0 0 6px;
            font-size: 17px;
            font-weight: 700;
            color: var(--ce-heading);
        }

        .class-edit .card-description {
            margin: 0 0 22px;
            font-size: 13px;
            color: var(--ce-muted);
        }

        /* Grid */
        .class-edit .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .class-edit .form-group {
            display: flex;
            min-width: 0;
            flex-direction: column;
            gap: 7px;
        }

        .class-edit .form-group.full {
            grid-column: 1 / -1;
        }

        .class-edit label,
        .class-edit legend {
            font-size: 13px;
            font-weight: 600;
            color: var(--ce-label);
        }

        .class-edit .required {
            color: var(--ce-danger);
        }

        .class-edit .input,
        .class-edit .select,
        .class-edit .textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid var(--ce-border-strong);
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: var(--ce-text);
            font: inherit;
            font-size: 14px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .class-edit .input:focus,
        .class-edit .select:focus,
        .class-edit .textarea:focus {
            border-color: var(--ce-primary);
            box-shadow: 0 0 0 3px rgb(37 99 235 / 12%);
        }

        .class-edit .is-invalid {
            border-color: var(--ce-danger) !important;
        }

        .class-edit .help {
            font-size: 12px;
            color: var(--ce-muted);
        }

        .class-edit .field-error {
            font-size: 12px;
            color: var(--ce-danger);
        }

        /* Subjects */
        .class-edit fieldset {
            min-width: 0;
            margin: 0;
            padding: 0;
            border: none;
        }

        .class-edit .subjects-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }

        .class-edit .subjects-toggle {
            padding: 0;
            border: none;
            background: none;
            color: var(--ce-primary);
            font: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .class-edit .subjects-toggle:hover {
            text-decoration: underline;
        }

        .class-edit .subject-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 10px;
            padding: 12px;
            border: 1px solid var(--ce-border-strong);
            border-radius: 10px;
            background: #f8fafc;
        }

        .class-edit .subject-option {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 12px;
            border: 1px solid var(--ce-border);
            border-radius: 8px;
            background: #fff;
            font-weight: 500;
            cursor: pointer;
            transition: border-color .15s ease, background-color .15s ease;
        }

        .class-edit .subject-option:hover {
            border-color: #93c5fd;
        }

        .class-edit .subject-option:has(input:checked) {
            border-color: var(--ce-primary);
            background: #eff6ff;
        }

        .class-edit .subject-option input {
            width: 16px;
            height: 16px;
            margin: 2px 0 0;
            accent-color: var(--ce-primary);
        }

        .class-edit .subject-option span {
            display: grid;
            gap: 3px;
            font-size: 13px;
            color: var(--ce-heading);
        }

        .class-edit .subject-option small {
            color: var(--ce-muted);
            font-size: 11px;
            font-weight: 400;
        }

        /* Actions */
        .class-edit .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 20px 26px;
            border: 1px solid var(--ce-border);
            border-radius: 12px;
            background: #fff;
        }

        .class-edit .action-right {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .class-edit .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border: 1px solid transparent;
            border-radius: 8px;
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .15s ease;
        }

        .class-edit .btn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .class-edit .btn-primary {
            background: var(--ce-primary);
            color: #fff;
        }

        .class-edit .btn-primary:hover:not(:disabled) {
            background: var(--ce-primary-dark);
        }

        .class-edit .btn-light {
            background: #f3f4f6;
            color: var(--ce-label);
        }

        .class-edit .btn-light:hover {
            background: var(--ce-border);
        }

        .class-edit .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .class-edit .btn-danger:hover {
            background: #fecaca;
        }

        @media (max-width: 768px) {
            .class-edit {
                padding: 20px 14px;
            }

            .class-edit .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .class-edit .form-grid {
                grid-template-columns: 1fr;
            }

            .class-edit .form-group.full {
                grid-column: auto;
            }

            .class-edit .card {
                padding: 18px;
            }

            .class-edit .form-actions {
                align-items: stretch;
                flex-direction: column-reverse;
                padding: 18px;
            }

            .class-edit .action-right {
                flex-direction: column-reverse;
                width: 100%;
            }

            .class-edit .btn {
                width: 100%;
            }
        }
    </style>

    <div class="class-edit">

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <header class="page-header">
            <div>
                <h1>Edit Class</h1>
                <p>Update class information and classroom details.</p>
                <div class="class-meta">Class record ID: #{{ $schoolClass->id }}</div>
            </div>

            <a href="{{ route('admin.classes.index') }}" class="btn btn-light">← Back to Classes</a>
        </header>

        <form id="classForm" action="{{ route('admin.classes.update', $schoolClass) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Class information --}}
            <section class="card">
                <h2>Class Information</h2>
                <p class="card-description">Update the basic information for this class.</p>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="class_name">Class Name <span class="required">*</span></label>
                        <select name="class_name" id="class_name" class="select @error('class_name') is-invalid @enderror"
                            required>
                            <option value="">Select a class</option>
                            @foreach ($classNames as $className)
                                <option value="{{ $className }}" @selected(old('class_name', $schoolClass->class_name) === $className)>
                                    {{ $className }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="code">Class Code <span class="required">*</span></label>
                        <input type="text" name="code" id="code" maxlength="50"
                            class="input @error('code') is-invalid @enderror" value="{{ old('code', $schoolClass->code) }}"
                            placeholder="e.g. JSS1-A" required>
                        <small class="help">A unique code used to identify this class.</small>
                        @error('code')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="level">Education Level <span class="required">*</span></label>
                        <select name="level" id="level" class="select @error('level') is-invalid @enderror" required>
                            <option value="">Select level</option>
                            @foreach ($levels as $level)
                                <option value="{{ $level }}" @selected($currentLevel === $level)>{{ $level }}
                                </option>
                            @endforeach
                        </select>
                        @error('level')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="section">Section <span class="required">*</span></label>
                        <select name="section" id="section" class="select @error('section') is-invalid @enderror"
                            required>
                            <option value="">Select section</option>
                            @foreach ($sections as $section)
                                <option value="{{ $section }}" @selected($currentSection === $section)>
                                    Section {{ $section }}
                                </option>
                            @endforeach
                        </select>
                        @error('section')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="academic_year_id">Academic Year <span class="required">*</span></label>
                        <select name="academic_year_id" id="academic_year_id"
                            class="select @error('academic_year_id') is-invalid @enderror" required>
                            <option value="">Select academic year</option>
                            @foreach ($academicYears as $academicYear)
                                @php
                                    $yearLabel =
                                        $academicYear->name ??
                                        ($academicYear->academic_year ??
                                            ($academicYear->year ?? 'Academic Year #' . $academicYear->id));
                                @endphp

                                <option value="{{ $academicYear->id }}" @selected((string) $currentAcademicYearId === (string) $academicYear->id)>
                                    {{ $yearLabel }}
                                </option>
                            @endforeach
                        </select>
                        @error('academic_year_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status <span class="required">*</span></label>
                        <select name="status" id="status" class="select @error('status') is-invalid @enderror" required>
                            @foreach ($statuses as $status)
                                @php
                                    $statusLabel = method_exists($status, 'label')
                                        ? $status->label()
                                        : \Illuminate\Support\Str::headline($status->value);
                                @endphp

                                <option value="{{ $status->value }}" @selected((string) old('status', $currentStatus) === (string) $status->value)>
                                    {{ $statusLabel }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Class management --}}
            <section class="card">
                <h2>Class Management</h2>
                <p class="card-description">Update the assigned teacher, classroom and subjects.</p>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="teacher_id">Class Teacher</label>
                        <select name="teacher_id" id="teacher_id" class="select @error('teacher_id') is-invalid @enderror">
                            <option value="">No teacher assigned</option>
                            @foreach ($teachers as $teacher)
                                @php
                                    $teacherName = trim(
                                        ($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? ''),
                                    );

                                    if ($teacherName === '') {
                                        $teacherName =
                                            $teacher->name ?? ($teacher->full_name ?? 'Teacher #' . $teacher->id);
                                    }
                                @endphp

                                <option value="{{ $teacher->id }}" @selected((string) $currentTeacherId === (string) $teacher->id)>
                                    {{ $teacherName }}
                                </option>
                            @endforeach
                        </select>
                        <small class="help">Select a teacher from the registered teacher records.</small>
                        @error('teacher_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="room">Classroom</label>
                        <input type="text" name="room" id="room" maxlength="100"
                            class="input @error('room') is-invalid @enderror" value="{{ old('room', $schoolClass->room) }}"
                            placeholder="e.g. Room 101">
                        @error('room')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="capacity">Capacity <span class="required">*</span></label>
                        <input type="number" name="capacity" id="capacity" min="1" max="1000"
                            class="input @error('capacity') is-invalid @enderror"
                            value="{{ old('capacity', $schoolClass->capacity) }}" placeholder="e.g. 40" required>
                        <small class="help">The maximum number of students this class can hold.</small>
                        @error('capacity')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <fieldset class="form-group full">
                        <div class="subjects-header">
                            <legend>Subjects assigned to this class</legend>

                            @if ($subjects->isNotEmpty())
                                <button type="button" class="subjects-toggle" id="toggleSubjects">Select all</button>
                            @endif
                        </div>

                        <div class="subject-options">
                            @forelse ($subjects as $subject)
                                <label class="subject-option">
                                    <input type="checkbox" class="subject-checkbox" name="subject_ids[]"
                                        value="{{ $subject->id }}" @checked(in_array((string) $subject->id, $selectedSubjectIds, true))>
                                    <span>
                                        {{ $subject->name }}
                                        <small>{{ $subject->code }}</small>
                                    </span>
                                </label>
                            @empty
                                <span class="help">No active subjects are available to assign.</span>
                            @endforelse
                        </div>

                        <small class="help">Teachers assigned to this class can create records for these
                            subjects.</small>

                        @error('subject_ids')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                        @error('subject_ids.*')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </fieldset>

                </div>
            </section>

            {{-- Actions --}}
            <div class="form-actions">
                {{-- The delete button belongs to the separate form below through its form attribute. --}}
                <button type="submit" form="deleteClassForm" class="btn btn-danger">Delete Class</button>

                <div class="action-right">
                    <a href="{{ route('admin.classes.index') }}" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-primary" id="saveClass">Save Changes</button>
                </div>
            </div>
        </form>

        {{-- Kept outside the update form: HTML does not allow nested forms. --}}
        <form id="deleteClassForm" action="{{ route('admin.classes.destroy', $schoolClass) }}" method="POST"
            onsubmit="return confirm('Are you sure you want to delete this class? This action cannot be undone.');">
            @csrf
            @method('DELETE')
        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('classForm');
            const saveButton = document.getElementById('saveClass');
            const toggleButton = document.getElementById('toggleSubjects');
            const checkboxes = Array.from(document.querySelectorAll('.subject-checkbox'));

            function refreshToggleLabel() {
                if (!toggleButton) {
                    return;
                }

                const allChecked = checkboxes.length > 0 && checkboxes.every(function(box) {
                    return box.checked;
                });

                toggleButton.textContent = allChecked ? 'Clear all' : 'Select all';
            }

            if (toggleButton) {
                toggleButton.addEventListener('click', function() {
                    const allChecked = checkboxes.every(function(box) {
                        return box.checked;
                    });

                    checkboxes.forEach(function(box) {
                        box.checked = !allChecked;
                    });

                    refreshToggleLabel();
                });
            }

            checkboxes.forEach(function(box) {
                box.addEventListener('change', refreshToggleLabel);
            });

            refreshToggleLabel();

            // Prevent duplicate submissions.
            form.addEventListener('submit', function() {
                if (form.checkValidity()) {
                    saveButton.disabled = true;
                    saveButton.textContent = 'Saving...';
                }
            });
        });
    </script>
@endsection
