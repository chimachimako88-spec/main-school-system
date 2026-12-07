@extends('layouts.admin')

@section('title', 'Create Student Enrollment')

@section('content')
    @php
        // Server-side defaults: old input first (after a failed submit), then the selected admission.
        $selectedYear = old('academic_year_id', $selectedAdmission?->academic_year_id ?? $activeAcademicYear?->id);
        $selectedClass = old('school_class_id', $selectedAdmission?->school_class_id);
        $selectedSection = old('section', $selectedAdmission?->section);
        $previousSchool = old('previous_school', $selectedAdmission?->previous_school);

        $yearLabel = fn($year) => $year?->name ?? ($year?->year_name ?? ($year ? 'Academic Year #' . $year->id : ''));

        $relationships = [
            'father' => 'Father',
            'mother' => 'Mother',
            'guardian' => 'Guardian',
            'other' => 'Other',
        ];
    @endphp

    <style>
        .enrollment-page {
            --enr-primary: #2563eb;
            --enr-primary-hover: #1d4ed8;
            --enr-primary-ring: rgba(37, 99, 235, 0.15);
            --enr-text: #111827;
            --enr-text-muted: #6b7280;
            --enr-border: #e5e7eb;
            --enr-border-strong: #d1d5db;
            --enr-surface: #ffffff;
            --enr-danger: #dc2626;
            --enr-radius: 10px;

            max-width: 1120px;
            margin: 0 auto;
            padding: 32px;
            color: var(--enr-text);
        }

        .enrollment-page *,
        .enrollment-page *::before,
        .enrollment-page *::after {
            box-sizing: border-box;
        }

        /* ---------- Header ---------- */
        .enr-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 14px;
            font-size: 13px;
            font-weight: 500;
            color: var(--enr-text-muted);
            text-decoration: none;
        }

        .enr-back:hover {
            color: var(--enr-primary);
        }

        .enr-header {
            margin-bottom: 28px;
        }

        .enr-header h1 {
            margin: 0 0 6px;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .enr-header p {
            margin: 0;
            font-size: 14px;
            color: var(--enr-text-muted);
        }

        /* ---------- Alerts ---------- */
        .enr-alert {
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 14px;
        }

        .enr-alert-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        .enr-alert-error {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .enr-alert ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        /* ---------- Cards ---------- */
        .enr-card {
            margin-bottom: 20px;
            background: var(--enr-surface);
            border: 1px solid var(--enr-border);
            border-radius: var(--enr-radius);
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        }

        .enr-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--enr-border);
        }

        .enr-card-header h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
        }

        .enr-card-header p {
            margin: 4px 0 0;
            font-size: 13px;
            color: var(--enr-text-muted);
        }

        .enr-card-body {
            padding: 24px;
        }

        /* ---------- Form ---------- */
        .enr-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .enr-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .enr-field--full {
            grid-column: 1 / -1;
        }

        .enr-field>label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        .enr-required {
            margin-left: 2px;
            color: var(--enr-danger);
        }

        .enr-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--enr-border-strong);
            border-radius: 7px;
            background: var(--enr-surface);
            color: var(--enr-text);
            font: inherit;
            font-size: 14px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.3s ease;
        }

        .enr-control:focus {
            outline: none;
            border-color: var(--enr-primary);
            box-shadow: 0 0 0 3px var(--enr-primary-ring);
        }

        .enr-control[readonly] {
            background: #f9fafb;
            color: var(--enr-text-muted);
        }

        .enr-control:disabled {
            background: #f9fafb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .enr-control.is-invalid {
            border-color: var(--enr-danger);
        }

        /* Brief highlight when a value is filled in from the admission */
        .enr-control.is-prefilled {
            background: #eff6ff;
            border-color: #93c5fd;
        }

        textarea.enr-control {
            min-height: 104px;
            resize: vertical;
        }

        .enr-hint {
            font-size: 12px;
            line-height: 1.5;
            color: var(--enr-text-muted);
        }

        .enr-hint--source {
            color: #1d4ed8;
        }

        .enr-error {
            font-size: 12px;
            color: var(--enr-danger);
        }

        .enr-teacher {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid #dbeafe;
            border-radius: 7px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 12px;
        }

        .enr-status {
            display: inline-flex;
            align-self: flex-start;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #fef3c7;
            color: #b45309;
            font-size: 12px;
            font-weight: 600;
        }

        /* ---------- Applicant summary ---------- */
        .enr-applicant {
            grid-column: 1 / -1;
            padding: 20px;
            border: 1px solid #bfdbfe;
            border-radius: 9px;
            background: #f8fbff;
        }

        .enr-applicant[hidden] {
            display: none;
        }

        .enr-applicant h3 {
            margin: 0 0 4px;
            font-size: 14px;
            font-weight: 600;
            color: #1e3a8a;
        }

        .enr-applicant>p {
            margin: 0 0 16px;
        }

        .enr-applicant-group {
            margin: 18px 0 10px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #64748b;
        }

        .enr-applicant-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px 16px;
        }

        .enr-applicant-grid .enr-field--full {
            grid-column: 1 / -1;
        }

        .enr-applicant-grid label {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
        }

        .enr-applicant-grid .enr-control {
            padding: 8px 10px;
            font-size: 13px;
        }

        .enr-applicant-grid textarea.enr-control {
            min-height: 64px;
        }

        /* ---------- Actions ---------- */
        .enr-actions {
            position: sticky;
            bottom: 0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 24px;
            background: var(--enr-surface);
            border: 1px solid var(--enr-border);
            border-radius: var(--enr-radius);
            box-shadow: 0 -4px 12px rgba(16, 24, 40, 0.04);
        }

        .enr-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .enr-btn-primary {
            background: var(--enr-primary);
            color: #fff;
        }

        .enr-btn-primary:hover {
            background: var(--enr-primary-hover);
        }

        .enr-btn-primary:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .enr-btn-secondary {
            background: var(--enr-surface);
            border-color: var(--enr-border-strong);
            color: #374151;
        }

        .enr-btn-secondary:hover {
            background: #f9fafb;
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 860px) {
            .enr-applicant-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .enrollment-page {
                padding: 16px;
            }

            .enr-card-header,
            .enr-card-body {
                padding: 16px;
            }

            .enr-grid,
            .enr-applicant-grid {
                grid-template-columns: 1fr;
            }

            .enr-actions {
                flex-direction: column-reverse;
                padding: 12px 16px;
            }

            .enr-actions .enr-btn {
                width: 100%;
            }
        }
    </style>

    <main class="enrollment-page">

        {{-- Page header --}}
        <a href="{{ route('admin.studentEnrollment.index') }}" class="enr-back">
            <span aria-hidden="true">&larr;</span> Back to enrollments
        </a>

        <header class="enr-header">
            <h1>Create Student Enrollment</h1>
            <p>Enroll a pending applicant into an academic session and assign their class.</p>
        </header>

        {{-- Flash & validation messages --}}
        @if (session('success'))
            <div class="enr-alert enr-alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="enr-alert enr-alert-error" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="enr-alert enr-alert-error" role="alert">
                <strong>Please correct the following {{ Str::plural('error', $errors->count()) }}:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.studentEnrollment.store') }}" id="enrollment-form">
            @csrf

            {{-- 1. Applicant --}}
            <section class="enr-card">
                <div class="enr-card-header">
                    <h2>Applicant</h2>
                    <p>Choose a pending applicant. Their previous school and class are filled in below from the admission.
                    </p>
                </div>

                <div class="enr-card-body">
                    <div class="enr-grid">

                        <div class="enr-field enr-field--full">
                            <label for="admission_id">Pending Applicant<span class="enr-required">*</span></label>
                            <select id="admission_id" name="admission_id" required @class(['enr-control', 'is-invalid' => $errors->has('admission_id')])>

                                <option value="">Select a pending applicant</option>
                                @foreach ($admissions as $admission)
                                    <option value="{{ $admission->id }}"
                                        data-admission-number="{{ $admission->admission_number }}"
                                        data-first-name="{{ $admission->first_name }}"
                                        data-last-name="{{ $admission->last_name }}" data-gender="{{ $admission->gender }}"
                                        data-date-of-birth="{{ $admission->date_of_birth?->format('d M Y') }}"
                                        data-admission-date="{{ $admission->admission_date?->format('d M Y') }}"
                                        data-email="{{ $admission->email }}"
                                        data-phone-number="{{ $admission->phone_number }}"
                                        data-country-of-origin="{{ $admission->country_of_origin }}"
                                        data-place-of-birth="{{ $admission->place_of_birth }}"
                                        data-state-of-origin="{{ $admission->state_of_origin }}"
                                        data-address="{{ $admission->address }}"
                                        data-parent-name="{{ $admission->parent_name }}"
                                        data-parent-phone="{{ $admission->parent_phone }}"
                                        data-parent-email="{{ $admission->parent_email }}"
                                        data-relationship="{{ $admission->relationship }}"
                                        data-previous-school="{{ $admission->previous_school }}"
                                        data-admission-note="{{ $admission->note }}"
                                        data-academic-year-label="{{ $yearLabel($admission->academicYear) }}"
                                        data-applied-class="{{ $admission->schoolClass?->class_name }}"
                                        data-year="{{ $admission->academic_year_id }}"
                                        data-class="{{ $admission->school_class_id }}"
                                        data-section="{{ $admission->section }}" @selected((string) old('admission_id', $selectedAdmissionId) === (string) $admission->id)>
                                        {{ $admission->admission_number }} —
                                        {{ trim("{$admission->first_name} {$admission->last_name}") }}
                                    </option>
                                @endforeach
                            </select>

                            @if ($admissions->isEmpty())
                                <span class="enr-hint">There are no pending applicants available for enrollment.</span>
                            @endif

                            @error('admission_id')
                                <span class="enr-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Applicant summary (filled by script) --}}
                        <div class="enr-applicant" id="applicant-summary" hidden>
                            <h3>Applicant details</h3>
                            <p class="enr-hint">Application details are read-only. Parent / guardian details can be
                                completed here and are saved back to the application.</p>

                            <div class="enr-applicant-group">Student</div>
                            <div class="enr-applicant-grid">
                                @foreach ([
            'admission-number' => 'Admission number',
            'first-name' => 'First name',
            'last-name' => 'Last name',
            'gender' => 'Gender',
            'date-of-birth' => 'Date of birth',
            'admission-date' => 'Application date',
            'email' => 'Email',
            'phone-number' => 'Phone',
            'country-of-origin' => 'Country of origin',
            'place-of-birth' => 'Place of birth',
            'state-of-origin' => 'State of origin',
            'academic-year-label' => 'Academic year applied for',
        ] as $key => $text)
                                    <div class="enr-field">
                                        <label for="applicant_{{ $key }}">{{ $text }}</label>
                                        <input id="applicant_{{ $key }}" type="text" class="enr-control"
                                            data-applicant-field="{{ $key }}" readonly>
                                    </div>
                                @endforeach

                                <div class="enr-field enr-field--full">
                                    <label for="applicant_address">Address</label>
                                    <textarea id="applicant_address" class="enr-control" data-applicant-field="address" readonly></textarea>
                                </div>

                                <div class="enr-field enr-field--full">
                                    <label for="applicant_admission-note">Admission notes</label>
                                    <textarea id="applicant_admission-note" class="enr-control" data-applicant-field="admission-note" readonly></textarea>
                                </div>
                            </div>

                            <div class="enr-applicant-group">Parent / guardian</div>
                            <div class="enr-applicant-grid">
                                <div class="enr-field">
                                    <label for="parent_name">Full name</label>
                                    <input id="parent_name" name="parent_name" type="text" maxlength="150"
                                        value="{{ old('parent_name', $selectedAdmission?->parent_name) }}"
                                        data-applicant-field="parent-name" data-editable @class(['enr-control', 'is-invalid' => $errors->has('parent_name')])>
                                    @error('parent_name')
                                        <span class="enr-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="enr-field">
                                    <label for="parent_phone">Phone</label>
                                    <input id="parent_phone" name="parent_phone" type="tel" maxlength="30"
                                        value="{{ old('parent_phone', $selectedAdmission?->parent_phone) }}"
                                        data-applicant-field="parent-phone" data-editable @class(['enr-control', 'is-invalid' => $errors->has('parent_phone')])>
                                    @error('parent_phone')
                                        <span class="enr-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="enr-field">
                                    <label for="parent_email">Email</label>
                                    <input id="parent_email" name="parent_email" type="email" maxlength="255"
                                        value="{{ old('parent_email', $selectedAdmission?->parent_email) }}"
                                        data-applicant-field="parent-email" data-editable @class(['enr-control', 'is-invalid' => $errors->has('parent_email')])>
                                    @error('parent_email')
                                        <span class="enr-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="enr-field">
                                    <label for="relationship">Relationship</label>
                                    <select id="relationship" name="relationship" data-applicant-field="relationship"
                                        data-editable @class(['enr-control', 'is-invalid' => $errors->has('relationship')])>
                                        <option value="">Select relationship</option>
                                        @foreach ($relationships as $value => $text)
                                            <option value="{{ $value }}" @selected(old('relationship', $selectedAdmission?->relationship) === $value)>
                                                {{ $text }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('relationship')
                                        <span class="enr-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Previous school: filled from the admission, still editable --}}
                        <div class="enr-field enr-field--full">
                            <label for="previous_school">Previous School</label>
                            <input id="previous_school" type="text" name="previous_school" maxlength="255"
                                placeholder="Enter previous school" value="{{ $previousSchool }}"
                                @class([
                                    'enr-control',
                                    'is-invalid' => $errors->has('previous_school'),
                                ])>
                            <span class="enr-hint" data-source-hint="previous_school"></span>
                            @error('previous_school')
                                <span class="enr-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </section>

            {{-- 2. Academic placement --}}
            <section class="enr-card">
                <div class="enr-card-header">
                    <h2>Academic Placement</h2>
                    <p>The session and class come from the admission. Change them if the student is being placed
                        differently.</p>
                </div>

                <div class="enr-card-body">
                    <div class="enr-grid">

                        <div class="enr-field">
                            <label for="enrollment_no">Enrollment Number</label>
                            <input id="enrollment_no" type="text" class="enr-control" value="Generated when saved"
                                readonly>
                        </div>

                        <div class="enr-field">
                            <label for="academic_year_id">Academic Session<span class="enr-required">*</span></label>
                            <select id="academic_year_id" name="academic_year_id" required @class([
                                'enr-control',
                                'is-invalid' => $errors->has('academic_year_id'),
                            ])>
                                <option value="">Select academic session</option>
                                @foreach ($academicYears as $academicYear)
                                    <option value="{{ $academicYear->id }}" @selected((string) $selectedYear === (string) $academicYear->id)>
                                        {{ $yearLabel($academicYear) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_year_id')
                                <span class="enr-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="enr-field">
                            <label for="school_class_id">Class<span class="enr-required">*</span></label>
                            <select id="school_class_id" name="school_class_id" required @class([
                                'enr-control',
                                'is-invalid' => $errors->has('school_class_id'),
                            ])>
                                <option value="">Select class</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}" data-year="{{ $class->academic_year_id }}"
                                        data-section="{{ $class->section }}"
                                        data-teacher="{{ $class->teacher ? trim("{$class->teacher->first_name} {$class->teacher->last_name}") : '' }}"
                                        @selected((string) $selectedClass === (string) $class->id)>
                                        {{ $class->class_name }}{{ $class->section ? ' — ' . $class->section : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="enr-hint" data-source-hint="school_class_id">Only classes in the selected session
                                are listed.</span>
                            @error('school_class_id')
                                <span class="enr-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="enr-field">
                            <label for="section">Section</label>
                            <input id="section" type="text" name="section" maxlength="50" placeholder="e.g. A"
                                value="{{ $selectedSection }}" @class(['enr-control', 'is-invalid' => $errors->has('section')])>
                            @error('section')
                                <span class="enr-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="enr-field">
                            <label>Class Teacher</label>
                            <div class="enr-teacher" id="class-teacher-info" aria-live="polite">
                                Select a class to see its assigned teacher.
                            </div>
                        </div>

                        <div class="enr-field">
                            <label for="enrollment_date">Enrollment Date<span class="enr-required">*</span></label>
                            <input id="enrollment_date" type="date" name="enrollment_date" required
                                value="{{ old('enrollment_date', now()->format('Y-m-d')) }}"
                                @class([
                                    'enr-control',
                                    'is-invalid' => $errors->has('enrollment_date'),
                                ])>
                            @error('enrollment_date')
                                <span class="enr-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="enr-field">
                            <label>Enrollment Status</label>
                            <span class="enr-status">Pending approval</span>
                            <span class="enr-hint">Set automatically; an administrator approves it later.</span>
                        </div>

                    </div>
                </div>
            </section>

            {{-- 3. Guardian profile --}}
            <section class="enr-card">
                <div class="enr-card-header">
                    <h2>Guardian Profile</h2>
                    <p>Optionally link this enrollment to a guardian who already has a profile in the system.</p>
                </div>

                <div class="enr-card-body">
                    <div class="enr-field">
                        <label for="parent_guardian_id">Parent / Guardian Profile</label>
                        <select id="parent_guardian_id" name="parent_guardian_id" @class([
                            'enr-control',
                            'is-invalid' => $errors->has('parent_guardian_id'),
                        ])>
                            <option value="">No linked profile</option>
                            @foreach ($guardians as $guardian)
                                <option value="{{ $guardian->id }}" @selected((string) old('parent_guardian_id') === (string) $guardian->id)>
                                    {{ $guardian->full_name ?? trim("{$guardian->first_name} {$guardian->last_name}") }}{{ filled($guardian->phone_number) ? ' — ' . $guardian->phone_number : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('parent_guardian_id')
                            <span class="enr-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- 4. Notes --}}
            <section class="enr-card">
                <div class="enr-card-header">
                    <h2>Additional Information</h2>
                    <p>Anything the approver should know about this enrollment.</p>
                </div>

                <div class="enr-card-body">
                    <div class="enr-field">
                        <label for="notes">Enrollment Notes</label>
                        <textarea id="notes" name="notes" maxlength="2000" placeholder="Add any additional information…"
                            @class(['enr-control', 'is-invalid' => $errors->has('notes')])>{{ old('notes') }}</textarea>
                        @error('notes')
                            <span class="enr-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </section>

            <div class="enr-actions">
                <a href="{{ route('admin.studentEnrollment.index') }}" class="enr-btn enr-btn-secondary">Cancel</a>
                <button type="submit" class="enr-btn enr-btn-primary" @disabled($admissions->isEmpty())>
                    Submit for Approval
                </button>
            </div>
        </form>
    </main>

    {{-- Inline (not @push) so it runs even if the layout has no @stack('scripts') --}}
    <script>
        (function() {
            const admissionSelect = document.getElementById('admission_id');
            const yearSelect = document.getElementById('academic_year_id');
            const classSelect = document.getElementById('school_class_id');
            const sectionInput = document.getElementById('section');
            const previousSchool = document.getElementById('previous_school');
            const teacherInfo = document.getElementById('class-teacher-info');
            const applicantSummary = document.getElementById('applicant-summary');
            const schoolHint = document.querySelector('[data-source-hint="previous_school"]');
            const classHint = document.querySelector('[data-source-hint="school_class_id"]');

            if (!admissionSelect || !yearSelect || !classSelect) return;

            const CLASS_HINT_DEFAULT = 'Only classes in the selected session are listed.';

            // Snapshot every class so the list can be rebuilt per session.
            const allClasses = Array.from(classSelect.querySelectorAll('option'))
                .filter(option => option.value !== '')
                .map(option => ({
                    value: option.value,
                    text: option.textContent.trim(),
                    year: option.dataset.year || '',
                    section: option.dataset.section || '',
                    teacher: option.dataset.teacher || '',
                }));

            const findClass = id => allClasses.find(item => item.value === String(id));
            const yearExists = id => Array.from(yearSelect.options).some(option => option.value === String(id));

            function flash(field) {
                field.classList.add('is-prefilled');
                setTimeout(() => field.classList.remove('is-prefilled'), 1500);
            }

            function updateTeacher() {
                const current = findClass(classSelect.value);
                teacherInfo.textContent = !current ?
                    'Select a class to see its assigned teacher.' :
                    'Class teacher: ' + (current.teacher || 'Not assigned yet');
            }

            /** Rebuild the class list for the selected session, keeping preferredId if it belongs to it. */
            function renderClasses(preferredId) {
                const yearId = yearSelect.value;

                classSelect.innerHTML = '';

                const placeholder = document.createElement('option');
                placeholder.value = '';
                classSelect.appendChild(placeholder);

                const matches = yearId ? allClasses.filter(item => item.year === yearId) : [];

                matches.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.value;
                    option.textContent = item.text;
                    classSelect.appendChild(option);
                });

                placeholder.textContent = !yearId ?
                    'Select academic session first' :
                    (matches.length ? 'Select class' : 'No classes in this session');

                classSelect.disabled = matches.length === 0;
                classSelect.value = matches.some(item => item.value === String(preferredId ?? '')) ? String(
                    preferredId) : '';

                updateTeacher();
            }

            /** Fill the read-only applicant summary. Editable parent fields are only overwritten when asked. */
            function renderApplicant(option, overwriteEditable) {
                if (!option || !option.value) {
                    applicantSummary.hidden = true;
                    return;
                }

                applicantSummary.querySelectorAll('[data-applicant-field]').forEach(field => {
                    const key = field.dataset.applicantField.replace(/-([a-z])/g, (_, c) => c.toUpperCase());
                    const value = option.dataset[key] || '';

                    if (field.hasAttribute('data-editable')) {
                        if (overwriteEditable) field.value = value;
                    } else {
                        field.value = value || 'Not provided';
                    }
                });

                applicantSummary.hidden = false;
            }

            /**
             * Copy previous school, session, class and section from the admission into their inputs.
             * onlyEmpty = true keeps values already in the form (e.g. after a failed submit).
             */
            function applyAdmission(option, onlyEmpty) {
                const admittedSchool = option.dataset.previousSchool || '';
                const admittedClass = option.dataset.class || '';
                const admittedClassInfo = findClass(admittedClass);

                // Previous school
                if (!onlyEmpty || !previousSchool.value) {
                    previousSchool.value = admittedSchool;
                    if (admittedSchool) flash(previousSchool);
                }
                schoolHint.textContent = admittedSchool ?
                    'Filled in from the admission. You can edit it.' :
                    'No previous school was recorded on the admission.';
                schoolHint.classList.toggle('enr-hint--source', !!admittedSchool);

                // Session: the admission's year, or the year its class belongs to.
                let yearId = option.dataset.year || '';
                if (!yearExists(yearId) && admittedClassInfo && yearExists(admittedClassInfo.year)) {
                    yearId = admittedClassInfo.year;
                }

                if (!onlyEmpty || !yearSelect.value) {
                    yearSelect.value = yearExists(yearId) ? yearId : '';
                }

                // Class
                const keepClass = onlyEmpty && classSelect.value ? classSelect.value : admittedClass;
                renderClasses(keepClass);

                if (classSelect.value && classSelect.value === admittedClass) {
                    flash(classSelect);
                    classHint.textContent = 'Filled in from the admission. You can change it.';
                    classHint.classList.add('enr-hint--source');
                } else if (admittedClass && !classSelect.value) {
                    classHint.textContent = 'The class on the admission (' + (option.dataset.appliedClass ||
                            'unknown') +
                        ') is not available in this session. Please choose a class.';
                    classHint.classList.remove('enr-hint--source');
                } else {
                    classHint.textContent = CLASS_HINT_DEFAULT;
                    classHint.classList.remove('enr-hint--source');
                }

                // Section: admission's section, otherwise the class's own section.
                if (!onlyEmpty || !sectionInput.value) {
                    const classInfo = findClass(classSelect.value);
                    sectionInput.value = option.dataset.section || classInfo?.section || '';
                }
            }

            function clearAdmission() {
                renderApplicant(null);
                previousSchool.value = '';
                sectionInput.value = '';
                schoolHint.textContent = '';
                classHint.textContent = CLASS_HINT_DEFAULT;
                classHint.classList.remove('enr-hint--source');
                renderClasses('');
            }

            // ---- Events ----
            admissionSelect.addEventListener('change', () => {
                const option = admissionSelect.selectedOptions[0];

                if (!option || !option.value) {
                    clearAdmission();
                    return;
                }

                renderApplicant(option, true);
                applyAdmission(option, false);
            });

            yearSelect.addEventListener('change', () => {
                renderClasses(classSelect.value);
                sectionInput.value = '';
                classHint.textContent = CLASS_HINT_DEFAULT;
                classHint.classList.remove('enr-hint--source');
            });

            classSelect.addEventListener('change', () => {
                const classInfo = findClass(classSelect.value);
                if (classInfo?.section && !sectionInput.value) {
                    sectionInput.value = classInfo.section;
                }
                classHint.textContent = CLASS_HINT_DEFAULT;
                classHint.classList.remove('enr-hint--source');
                updateTeacher();
            });

            // ---- Initial state ----
            const initialOption = admissionSelect.selectedOptions[0];

            if (initialOption && initialOption.value) {
                // Keep anything the server already filled (old input or selected admission); fill only the gaps.
                renderApplicant(initialOption, false);
                applyAdmission(initialOption, true);
            } else {
                renderClasses(classSelect.value);
            }
        })();
    </script>
@endsection
