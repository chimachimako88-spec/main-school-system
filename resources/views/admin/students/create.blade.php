@extends('layouts.admin')

@section('title', 'Create Student')

@section('content')
    {{-- Styles live inside the section so they are always rendered (content outside a section is ignored by Blade). --}}
    <style>
        .student-page {
            width: 100%;
            min-width: 0;
            padding: 28px 30px;
            color: #1f2937;
        }

        .student-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            color: #6b7280;
            font-size: 13px;
        }

        .breadcrumb a {
            color: #2563eb;
            text-decoration: none;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0 0 7px;
            font-size: 27px;
            font-weight: 700;
            color: #111827;
        }

        .page-header p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            color: #374151;
            text-decoration: none;
            font-size: 13px;
            white-space: nowrap;
        }

        .back-link:hover {
            background: #f9fafb;
        }

        .form-alert {
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 14px;
        }

        .form-alert ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        .form-card {
            margin-bottom: 22px;
            overflow: hidden;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgb(15 23 42 / 3%);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 19px 22px;
            border-bottom: 1px solid #e5e7eb;
            background: #fff;
        }

        .section-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 39px;
            height: 39px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 19px;
        }

        .card-header h2 {
            margin: 0 0 4px;
            color: #111827;
            font-size: 16px;
            font-weight: 700;
        }

        .card-header p {
            margin: 0;
            color: #6b7280;
            font-size: 12px;
        }

        .card-body {
            padding: 23px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 21px;
        }

        .form-group {
            min-width: 0;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-size: 13px;
            font-weight: 600;
        }

        .required {
            color: #dc2626;
        }

        .form-control {
            display: block;
            width: 100%;
            min-height: 43px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #111827;
            font: inherit;
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
        }

        .form-control:disabled {
            background: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        .form-control[readonly] {
            background: #f9fafb;
            color: #4b5563;
        }

        .form-control.is-invalid {
            border-color: #dc2626;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .field-hint {
            display: block;
            margin-top: 6px;
            color: #6b7280;
            font-size: 11px;
            line-height: 1.5;
        }

        .field-error {
            display: block;
            margin-top: 6px;
            color: #dc2626;
            font-size: 12px;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            padding: 18px 22px;
            border-top: 1px solid #e5e7eb;
            background: #f9fafb;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 17px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-secondary {
            border-color: #d1d5db;
            background: #fff;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #f3f4f6;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .teacher-info {
            margin-top: 8px;
            padding: 9px 11px;
            border-radius: 7px;
            background: #f3f6fb;
            color: #4b5563;
            font-size: 12px;
        }

        @media (max-width: 950px) {
            .form-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .student-page {
                padding: 20px 14px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: auto;
            }

            .card-body {
                padding: 17px;
            }

            .card-header {
                padding: 16px;
            }

            .form-footer {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .form-footer .btn {
                width: 100%;
            }
        }
    </style>

    <main class="student-page">
        <div class="student-container">

            <div class="breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.students.index') }}">Students</a>
                <span>/</span>
                <span>Create Student</span>
            </div>

            <div class="page-header">
                <div>
                    <h1>Create Student</h1>
                    <p>Register a student and assign them to an academic year and class.</p>
                </div>

                <a href="{{ route('admin.students.index') }}" class="back-link">
                    <span aria-hidden="true">&larr;</span>
                    Back to Students
                </a>
            </div>

            @if ($errors->any())
                <div class="form-alert" role="alert">
                    <strong>Please correct the following errors:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Student identification --}}
                <section class="form-card">
                    <div class="card-header">
                        <div class="section-icon" aria-hidden="true">&#128100;</div>
                        <div>
                            <h2>Student Identification</h2>
                            <p>Student registration number and portal account.</p>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="form-grid">

                            <div class="form-group">
                                <label for="student_no">Student Number</label>
                                <input type="text" id="student_no" class="form-control" value="Generated when saved"
                                    readonly>
                                <small class="field-hint">Automatically generated by the system.</small>
                                @error('student_no')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="photo">Student Photo</label>
                                <input type="file" id="photo" name="photo"
                                    class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                                <small class="field-hint">Upload a JPG, PNG, or WebP image.</small>
                                @error('photo')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group full-width">
                                <label for="user_id">Student Portal Account</label>
                                <select id="user_id" name="user_id" data-user-account-select
                                    class="form-control @error('user_id') is-invalid @enderror">
                                    <option value="">Select a student user account (optional)</option>
                                    @foreach ($users as $user)
                                        @php
                                            $studentEnrollment = $user->studentEnrollments->first();
                                            $admission = $studentEnrollment?->admission;
                                        @endphp
                                        <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)
                                            data-first-name="{{ $user->first_name }}"
                                            data-last-name="{{ $user->last_name }}"
                                            data-gender="{{ $user->gender?->value ?? '' }}"
                                            data-date-of-birth="{{ $user->date_of_birth?->format('Y-m-d') }}"
                                            data-email="{{ $user->email }}" data-phone-number="{{ $user->phone_number }}"
                                            data-username="{{ $user->username }}"
                                            data-admission-date="{{ $admission?->admission_date?->format('Y-m-d') ?? $studentEnrollment?->enrollment_date?->format('Y-m-d') ?? '' }}"
                                            data-country-of-origin="{{ $admission?->country_of_origin ?? '' }}"
                                            data-place-of-birth="{{ $admission?->place_of_birth ?? '' }}"
                                            data-academic-year-id="{{ $studentEnrollment?->academic_year_id ?? '' }}"
                                            data-school-class-id="{{ $studentEnrollment?->school_class_id ?? '' }}"
                                            data-section="{{ $studentEnrollment?->section ?? '' }}"
                                            data-previous-school="{{ $studentEnrollment?->previous_school ?: ($admission?->previous_school ?? '') }}"
                                            data-admission-id="{{ $studentEnrollment?->admission_id ?? '' }}"
                                            data-student-enrollment-id="{{ $studentEnrollment?->id ?? '' }}">
                                            {{ $user->name }} — {{ $user->email }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="admission_id" data-user-enrollment-field="admission_id"
                                    value="{{ old('admission_id') }}">
                                <input type="hidden" name="student_enrollment_id"
                                    data-user-enrollment-field="student_enrollment_id"
                                    value="{{ old('student_enrollment_id') }}">
                                <small class="field-hint">
                                    Select an existing user account if the student should have portal access.
                                </small>
                                @error('user_id')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </section>

                {{-- Personal information --}}
                <section class="form-card">
                    <div class="card-header">
                        <div class="section-icon" aria-hidden="true">&#128101;</div>
                        <div>
                            <h2>Student Information</h2>
                            <p>Enter the student's personal and contact details.</p>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="form-grid">

                            <div class="form-group">
                                <label for="first_name">First Name <span class="required">*</span></label>
                                <input type="text" id="first_name" name="first_name" data-user-field="first_name"
                                    class="form-control @error('first_name') is-invalid @enderror"
                                    value="{{ old('first_name') }}" placeholder="Enter first name" required>
                                @error('first_name')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="last_name">Last Name <span class="required">*</span></label>
                                <input type="text" id="last_name" name="last_name" data-user-field="last_name"
                                    class="form-control @error('last_name') is-invalid @enderror"
                                    value="{{ old('last_name') }}" placeholder="Enter last name" required>
                                @error('last_name')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" id="username"
                                    class="form-control @error('username') is-invalid @enderror"
                                    value="Generated when saved" readonly>
                                <small class="field-hint">Generated from the first and last name with a unique two-digit suffix.</small>
                                @error('username')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="gender">Gender <span class="required">*</span></label>
                                <select id="gender" name="gender" data-user-field="gender"
                                    class="form-control @error('gender') is-invalid @enderror" required>
                                    <option value="">Select gender</option>
                                    @foreach ($genders as $gender)
                                        <option value="{{ $gender->value }}" @selected(old('gender') === $gender->value)>
                                            {{ $gender->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('gender')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="date_of_birth">Date of Birth</label>
                                <input type="date" id="date_of_birth" name="date_of_birth"
                                    data-user-field="date_of_birth"
                                    class="form-control @error('date_of_birth') is-invalid @enderror"
                                    value="{{ old('date_of_birth') }}">
                                @error('date_of_birth')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="place_of_birth">Place of Birth</label>
                                <input type="text" id="place_of_birth" name="place_of_birth" maxlength="150"
                                    data-user-enrollment-field="place_of_birth"
                                    class="form-control @error('place_of_birth') is-invalid @enderror"
                                    value="{{ old('place_of_birth') }}" placeholder="e.g. Abuja">
                                @error('place_of_birth')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" data-user-field="email"
                                    class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                    placeholder="student@example.com">
                                @error('email')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="phone_number">Phone Number</label>
                                <input type="tel" id="phone_number" name="phone_number"
                                    data-user-field="phone_number"
                                    class="form-control @error('phone_number') is-invalid @enderror"
                                    value="{{ old('phone_number') }}" placeholder="Enter phone number">
                                @error('phone_number')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="country_of_origin">Country of Origin</label>
                                <input type="text" id="country_of_origin" name="country_of_origin"
                                    data-user-enrollment-field="country_of_origin"
                                    class="form-control @error('country_of_origin') is-invalid @enderror"
                                    value="{{ old('country_of_origin', 'Nigeria') }}" placeholder="Enter country">
                                @error('country_of_origin')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city"
                                    class="form-control @error('city') is-invalid @enderror" value="{{ old('city') }}"
                                    placeholder="Enter city">
                                @error('city')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="state">State</label>
                                <input type="text" id="state" name="state"
                                    class="form-control @error('state') is-invalid @enderror"
                                    value="{{ old('state') }}" placeholder="Enter state">
                                @error('state')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group full-width">
                                <label for="address">Residential Address</label>
                                <textarea id="address" name="address" class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Enter residential address">{{ old('address') }}</textarea>
                                @error('address')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </section>

                {{-- Academic assignment --}}
                <section class="form-card">
                    <div class="card-header">
                        <div class="section-icon" aria-hidden="true">&#127979;</div>
                        <div>
                            <h2>Academic Assignment</h2>
                            <p>Choose the academic year, class, and student status.</p>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="form-grid">

                            <div class="form-group">
                                <label for="academic_year_id">Academic Year <span class="required">*</span></label>
                                <select id="academic_year_id" name="academic_year_id"
                                    data-user-enrollment-field="academic_year_id"
                                    class="form-control @error('academic_year_id') is-invalid @enderror" required>
                                    <option value="">Select academic year</option>
                                    @foreach ($academicYears as $year)
                                        <option value="{{ $year->id }}" @selected((string) old('academic_year_id') === (string) $year->id)>
                                            {{ $year->name ?? ($year->year_name ?? $year->academic_year) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('academic_year_id')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="school_class_id">Class <span class="required">*</span></label>
                                <select id="school_class_id" name="school_class_id"
                                    data-user-enrollment-field="school_class_id"
                                    class="form-control @error('school_class_id') is-invalid @enderror" required>
                                    <option value="">Select academic year first</option>
                                    @foreach ($schoolClasses as $schoolClass)
                                        @php
                                            $teacherName = $schoolClass->teacher
                                                ? trim(
                                                    ($schoolClass->teacher->first_name ?? '') .
                                                        ' ' .
                                                        ($schoolClass->teacher->last_name ?? ''),
                                                )
                                                : '';
                                        @endphp
                                        <option value="{{ $schoolClass->id }}"
                                            data-year="{{ $schoolClass->academic_year_id }}"
                                            data-section="{{ $schoolClass->section }}"
                                            data-teacher="{{ $teacherName !== '' ? $teacherName : 'No class teacher assigned' }}"
                                            @selected((string) old('school_class_id') === (string) $schoolClass->id)>
                                            {{ $schoolClass->class_name }}{{ $schoolClass->section ? ' — ' . $schoolClass->section : '' }}
                                        </option>
                                    @endforeach
                                </select>

                                <div class="teacher-info" id="class-teacher-info">
                                    Select an academic year first.
                                </div>

                                <small class="field-hint">
                                    Only classes belonging to the selected academic year are listed.
                                </small>

                                @error('school_class_id')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="section">Section</label>
                                <input type="text" id="section" name="section"
                                    data-user-enrollment-field="section"
                                    class="form-control @error('section') is-invalid @enderror"
                                    value="{{ old('section') }}" placeholder="e.g. A">
                                <small class="field-hint">
                                    Enter a section only if your class structure uses sections.
                                </small>
                                @error('section')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">Student Status <span class="required">*</span></label>
                                <select id="status" name="status"
                                    class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="">Select status</option>
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}" @selected(old('status', 'active') === $status->value)>
                                            {{ $status->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="admission_date">Admission Date</label>
                                <input type="date" id="admission_date" name="admission_date"
                                    data-user-enrollment-field="admission_date"
                                    class="form-control @error('admission_date') is-invalid @enderror"
                                    value="{{ old('admission_date') }}">
                                @error('admission_date')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="previous_school">Previous School</label>
                                <input type="text" id="previous_school" name="previous_school"
                                    data-user-enrollment-field="previous_school"
                                    class="form-control @error('previous_school') is-invalid @enderror"
                                    value="{{ old('previous_school') }}" placeholder="Enter previous school">
                                @error('previous_school')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </section>

                {{-- Parent / guardian --}}
                <section class="form-card">
                    <div class="card-header">
                        <div class="section-icon" aria-hidden="true">&#128106;</div>
                        <div>
                            <h2>Parent / Guardian</h2>
                            <p>Link the student to an existing parent or guardian record.</p>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="form-grid">

                            <div class="form-group">
                                <label for="parent_guardian_id">Parent / Guardian</label>
                                <select id="parent_guardian_id" name="parent_guardian_id"
                                    class="form-control @error('parent_guardian_id') is-invalid @enderror">
                                    <option value="">Select parent or guardian</option>
                                    @foreach ($parentGuardians as $guardian)
                                        <option value="{{ $guardian->id }}" @selected((string) old('parent_guardian_id') === (string) $guardian->id)>
                                            {{ $guardian->first_name }} {{ $guardian->last_name }}
                                            @if ($guardian->phone_number)
                                                — {{ $guardian->phone_number }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('parent_guardian_id')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="relation_with_guardian">Relationship to Guardian</label>
                                <select id="relation_with_guardian" name="relation_with_guardian"
                                    class="form-control @error('relation_with_guardian') is-invalid @enderror">
                                    <option value="">Select relationship</option>
                                    @foreach (['Father', 'Mother', 'Guardian', 'Uncle', 'Aunt', 'Grandparent', 'Other'] as $relationship)
                                        <option value="{{ $relationship }}" @selected(old('relation_with_guardian') === $relationship)>
                                            {{ $relationship }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('relation_with_guardian')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group full-width">
                                <label for="note">Additional Notes</label>
                                <textarea id="note" name="note" class="form-control @error('note') is-invalid @enderror"
                                    placeholder="Enter any additional information">{{ old('note') }}</textarea>
                                @error('note')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </section>

                <div class="form-footer">
                    <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Cancel</a>

                    <button type="submit" class="btn btn-primary">
                        <span aria-hidden="true">+</span>
                        Create Student
                    </button>
                </div>
            </form>

        </div>

        <script src="{{ asset('admin/user-account-autofill.js') }}" defer></script>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const yearSelect = document.getElementById('academic_year_id');
            const classSelect = document.getElementById('school_class_id');
            const sectionInput = document.getElementById('section');
            const teacherInfo = document.getElementById('class-teacher-info');

            if (!yearSelect || !classSelect) {
                return;
            }

            const NO_TEACHER = 'No class teacher assigned';

            // Snapshot every class option once, so the list can be rebuilt for any academic year.
            const allClasses = Array.from(classSelect.options)
                .filter(option => option.value !== '')
                .map(option => ({
                    value: option.value,
                    label: option.textContent.replace(/\s+/g, ' ').trim(),
                    year: String(option.dataset.year ?? ''),
                    section: option.dataset.section || '',
                    teacher: option.dataset.teacher || NO_TEACHER,
                }));

            // Tracks whether the section field was filled by us (so we never overwrite user input).
            let sectionAutoFilled = false;

            function buildOption(value, text) {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = text;
                return option;
            }

            /**
             * Rebuild the class dropdown so it only contains classes of the given academic year.
             * `preferredValue` is re-selected when it is still available (e.g. after validation errors).
             */
            function renderClasses(yearId, preferredValue = '') {
                classSelect.innerHTML = '';

                if (!yearId) {
                    classSelect.appendChild(buildOption('', 'Select academic year first'));
                    classSelect.disabled = true;
                    return;
                }

                const matches = allClasses.filter(item => item.year === String(yearId));

                classSelect.disabled = false;
                classSelect.appendChild(
                    buildOption('', matches.length ? 'Select class' : 'No classes for this academic year')
                );

                matches.forEach(item => {
                    const option = buildOption(item.value, item.label);
                    option.dataset.year = item.year;
                    option.dataset.section = item.section;
                    option.dataset.teacher = item.teacher;
                    classSelect.appendChild(option);
                });

                if (preferredValue && matches.some(item => item.value === String(preferredValue))) {
                    classSelect.value = preferredValue;
                }
            }

            function updateTeacherInfo() {
                if (!yearSelect.value) {
                    teacherInfo.textContent = 'Select an academic year first.';
                    return;
                }

                const selected = classSelect.options[classSelect.selectedIndex];

                if (!selected || !selected.value) {
                    teacherInfo.textContent = classSelect.options.length > 1 ?
                        'Select a class to see its assigned teacher.' :
                        'No classes are available for this academic year.';
                    return;
                }

                teacherInfo.textContent = 'Class teacher: ' + (selected.dataset.teacher || NO_TEACHER);
            }

            function syncSection() {
                if (!sectionInput) {
                    return;
                }

                const selected = classSelect.options[classSelect.selectedIndex];
                const classSection = selected && selected.value ? (selected.dataset.section || '') : '';

                // Fill only when empty, or when the current value was set automatically earlier.
                if (sectionInput.value === '' || sectionAutoFilled) {
                    sectionInput.value = classSection;
                    sectionAutoFilled = classSection !== '';
                }
            }

            yearSelect.addEventListener('change', function() {
                renderClasses(yearSelect.value);

                if (sectionInput && sectionAutoFilled) {
                    sectionInput.value = '';
                    sectionAutoFilled = false;
                }

                updateTeacherInfo();
            });

            classSelect.addEventListener('change', function() {
                updateTeacherInfo();
                syncSection();
            });

            if (sectionInput) {
                sectionInput.addEventListener('input', function() {
                    sectionAutoFilled = false;
                });
            }

            // Initial render. Keeps the previously selected class after a failed validation.
            renderClasses(yearSelect.value, classSelect.value);
            updateTeacherInfo();
        });
    </script>
@endsection
