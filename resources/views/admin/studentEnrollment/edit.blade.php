@extends('layouts.admin')

@section('title', 'Edit Student Enrollment')

@section('content')

    <style>
        .enrollment-page {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --white: #fff;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
            --danger: #dc2626;

            max-width: 1200px;
            margin: 0 auto;
            padding: 28px;
            color: var(--text);
        }

        .enrollment-page *,
        .enrollment-page *::before,
        .enrollment-page *::after {
            box-sizing: border-box;
        }

        .enrollment-page .page-header {
            margin-bottom: 22px;
        }

        .enrollment-page .page-header h1 {
            font-size: 26px;
            margin: 0 0 6px;
        }

        .enrollment-page .page-header p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
        }

        .enrollment-page .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .enrollment-page .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
        }

        .enrollment-page .card-header h3 {
            font-size: 16px;
            margin: 0;
        }

        .enrollment-page .form-body {
            padding: 22px;
        }

        .enrollment-page .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .enrollment-page .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .enrollment-page .form-group.full {
            grid-column: 1 / -1;
        }

        .enrollment-page label {
            font-size: 13px;
            font-weight: 600;
            margin: 0;
        }

        .enrollment-page .required {
            color: var(--danger);
        }

        .enrollment-page input,
        .enrollment-page select,
        .enrollment-page textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 11px 12px;
            outline: none;
            font-size: 14px;
            background: #fff;
            color: var(--text);
        }

        .enrollment-page input:focus,
        .enrollment-page select:focus,
        .enrollment-page textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
        }

        .enrollment-page input[readonly] {
            background: #f9fafb;
            color: var(--muted);
        }

        .enrollment-page .has-error {
            border-color: var(--danger);
        }

        .enrollment-page textarea {
            resize: vertical;
            min-height: 100px;
        }

        .enrollment-page .help {
            font-size: 11px;
            color: var(--muted);
            line-height: 1.5;
        }

        .enrollment-page .field-error {
            font-size: 12px;
            color: var(--danger);
        }

        .enrollment-page .alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .enrollment-page .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .enrollment-page .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .enrollment-page .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding-top: 20px;
        }

        .enrollment-page .right-actions {
            display: flex;
            gap: 10px;
        }

        .enrollment-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .enrollment-page .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .enrollment-page .btn-primary:hover {
            background: var(--primary-dark);
        }

        .enrollment-page .btn-light {
            background: #f3f4f6;
            color: #374151;
        }

        .enrollment-page .btn-light:hover {
            background: #e5e7eb;
        }

        .enrollment-page .btn-danger {
            background: #fee2e2;
            color: var(--danger);
        }

        .enrollment-page .btn-danger:hover {
            background: #fecaca;
        }

        @media (max-width: 800px) {
            .enrollment-page {
                padding: 18px;
            }

            .enrollment-page .form-grid {
                grid-template-columns: 1fr;
            }

            .enrollment-page .form-group.full {
                grid-column: auto;
            }

            .enrollment-page .actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .enrollment-page .right-actions {
                flex-direction: column-reverse;
            }

            .enrollment-page .btn {
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 500px) {
            .enrollment-page {
                padding: 12px;
            }

            .enrollment-page .form-body {
                padding: 16px;
            }

            .enrollment-page .card-header {
                padding: 16px;
            }
        }
    </style>

    @php
        $label = static function ($case): string {
            if (is_object($case) && method_exists($case, 'label')) {
                return $case->label();
            }

            if ($case instanceof \BackedEnum) {
                return \Illuminate\Support\Str::headline((string) $case->value);
            }

            return is_object($case)
                ? \Illuminate\Support\Str::headline($case->name)
                : \Illuminate\Support\Str::headline((string) $case);
        };

        $statusValue = $enrollment->status instanceof \BackedEnum ? $enrollment->status->value : $enrollment->status;

        $enrollmentDate = $enrollment->enrollment_date
            ? \Illuminate\Support\Carbon::parse($enrollment->enrollment_date)->format('Y-m-d')
            : '';
    @endphp

    <div class="enrollment-page">

        <div class="page-header">
            <h1>Edit Student Enrollment</h1>
            <p>Update the student's enrollment information.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="edit-enrollment-form" method="POST" action="{{ route('admin.studentEnrollment.update', $enrollment) }}">
            @csrf
            @method('PUT')

            {{-- STUDENT INFORMATION --}}
            <div class="card">
                <div class="card-header">
                    <h3>Student Information</h3>
                </div>

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="enrollment_no">Enrollment Number</label>

                            <input type="text" id="enrollment_no" value="{{ $enrollment->enrollment_no }}" readonly>

                            <span class="help">
                                The enrollment number cannot be changed here.
                            </span>
                        </div>

                        <div class="form-group">
                            <label for="admission_id">
                                Admission <span class="required">*</span>
                            </label>

                            <select id="admission_id" name="admission_id" class="@error('admission_id') has-error @enderror"
                                required>
                                <option value="">Select admission</option>

                                @foreach ($admissions as $admission)
                                    <option value="{{ $admission->id }}"
                                        data-previous-school="{{ $admission->previous_school ?? '' }}"
                                        data-class="{{ $admission->school_class_id ?? '' }}"
                                        data-year="{{ $admission->academic_year_id ?? '' }}"
                                        data-section="{{ $admission->section ?? '' }}" @selected((string) old('admission_id', $enrollment->admission_id) === (string) $admission->id)>
                                        {{ $admission->admission_number ?? 'Admission #' . $admission->id }}
                                        —
                                        {{ $admission->full_name ?? trim(($admission->first_name ?? '') . ' ' . ($admission->last_name ?? '')) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('admission_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label for="previous_school">Previous School</label>

                            <input type="text" id="previous_school" name="previous_school" maxlength="255"
                                class="@error('previous_school') has-error @enderror"
                                value="{{ old('previous_school', $enrollment->previous_school) }}"
                                placeholder="Enter previous school">

                            @error('previous_school')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- ACADEMIC ENROLLMENT --}}
            <div class="card">
                <div class="card-header">
                    <h3>Academic Enrollment</h3>
                </div>

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="academic_year_id">
                                Academic Session <span class="required">*</span>
                            </label>

                            <select id="academic_year_id" name="academic_year_id"
                                class="@error('academic_year_id') has-error @enderror" required>
                                <option value="">Select session</option>

                                @foreach ($academicYears as $academicYear)
                                    <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id', $enrollment->academic_year_id) === (string) $academicYear->id)>
                                        {{ $academicYear->name ?? ($academicYear->year_name ?? 'Academic Year #' . $academicYear->id) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('academic_year_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="school_class_id">
                                Class <span class="required">*</span>
                            </label>

                            <select id="school_class_id" name="school_class_id"
                                class="@error('school_class_id') has-error @enderror" required>
                                <option value="">Select class</option>

                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}" @selected((string) old('school_class_id', $enrollment->school_class_id) === (string) $class->id)>
                                        {{ $class->class_name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('school_class_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="section">Section</label>

                            <input type="text" id="section" name="section" maxlength="50"
                                class="@error('section') has-error @enderror"
                                value="{{ old('section', $enrollment->section) }}" placeholder="e.g. A">

                            @error('section')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="enrollment_date">
                                Enrollment Date <span class="required">*</span>
                            </label>

                            <input type="date" id="enrollment_date" name="enrollment_date"
                                class="@error('enrollment_date') has-error @enderror"
                                value="{{ old('enrollment_date', $enrollmentDate) }}" required>

                            @error('enrollment_date')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Enrollment Status</label>
                            <p class="help">
                                {{ $label($enrollment->status) }}. Status changes are made from the enrollment index.
                            </p>
                        </div>

                    </div>
                </div>
            </div>

            {{-- PARENT / GUARDIAN --}}
            <div class="card">
                <div class="card-header">
                    <h3>Parent / Guardian</h3>
                </div>

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group full">
                            <label for="parent_guardian_id">
                                Parent / Guardian
                            </label>

                            <select id="parent_guardian_id" name="parent_guardian_id"
                                class="@error('parent_guardian_id') has-error @enderror">
                                <option value="">Select parent or guardian (optional)</option>

                                @foreach ($guardians as $guardian)
                                    <option value="{{ $guardian->id }}" @selected((string) old('parent_guardian_id', $enrollment->parent_guardian_id) === (string) $guardian->id)>
                                        {{ $guardian->full_name ?? trim(($guardian->first_name ?? '') . ' ' . ($guardian->last_name ?? '')) }}
                                        @if (filled($guardian->phone_number))
                                            — {{ $guardian->phone_number }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            <span class="help">
                                Guardian profiles are optional; applicant contact details remain linked to the admission.
                            </span>

                            @error('parent_guardian_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- ADDITIONAL INFORMATION --}}
            <div class="card">
                <div class="card-header">
                    <h3>Additional Information</h3>
                </div>

                <div class="form-body">
                    <div class="form-group">
                        <label for="notes">Enrollment Notes</label>

                        <textarea id="notes" name="notes" maxlength="2000" class="@error('notes') has-error @enderror"
                            placeholder="Add additional information about this enrollment...">{{ old('notes', $enrollment->notes) }}</textarea>

                        @error('notes')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="actions">

                        @if ($enrollment->student)
                            <span class="help">
                                This enrollment is linked to a student record and cannot be deleted.
                            </span>
                        @else
                            <button type="submit" form="delete-enrollment-form" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this enrollment? This action cannot be undone.')">
                                Delete Enrollment
                            </button>
                        @endif

                        <div class="right-actions">
                            <a href="{{ route('admin.studentEnrollment.index') }}" class="btn btn-light">
                                Cancel
                            </a>

                            <button type="submit" form="edit-enrollment-form" class="btn btn-primary">
                                Save Changes
                            </button>
                        </div>

                    </div>
                </div>
            </div>

        </form>

        {{-- DELETE FORM: separate from the update form --}}
        @unless ($enrollment->student)
            <form id="delete-enrollment-form" method="POST"
                action="{{ route('admin.studentEnrollment.destroy', $enrollment) }}">
                @csrf
                @method('DELETE')
            </form>
        @endunless

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const admissionSelect = document.getElementById('admission_id');

            if (!admissionSelect) {
                return;
            }

            admissionSelect.addEventListener('change', function() {
                const option = this.options[this.selectedIndex];

                if (!option || !option.value) {
                    return;
                }

                const fields = {
                    previous_school: option.dataset.previousSchool,
                    school_class_id: option.dataset.class,
                    academic_year_id: option.dataset.year,
                    section: option.dataset.section
                };

                Object.entries(fields).forEach(function([id, value]) {
                    const field = document.getElementById(id);

                    if (field && value !== undefined && value !== '') {
                        field.value = value;
                    }
                });
            });
        });
    </script>

@endsection
