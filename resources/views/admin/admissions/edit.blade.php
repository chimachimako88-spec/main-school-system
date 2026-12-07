@extends('layouts.admin')

@section('title', 'Edit Admission — ' . $admission->admission_number)


<style>
    .admission-edit {
        --ae-bg: #f5f7fb;
        --ae-surface: #ffffff;
        --ae-border: #e5e7eb;
        --ae-border-strong: #d1d5db;
        --ae-text: #111827;
        --ae-text-muted: #6b7280;
        --ae-primary: #2563eb;
        --ae-primary-hover: #1d4ed8;
        --ae-primary-ring: rgba(37, 99, 235, 0.15);
        --ae-danger: #dc2626;
        --ae-danger-bg: #fef2f2;
        --ae-success: #166534;
        --ae-success-bg: #f0fdf4;
        --ae-radius: 10px;

        padding: 32px;
        min-height: 100vh;
        background: var(--ae-bg);
        color: var(--ae-text);
    }

    .admission-edit *,
    .admission-edit *::before,
    .admission-edit *::after {
        box-sizing: border-box;
    }

    .ae-container {
        max-width: 1120px;
        margin: 0 auto;
    }

    /* ---------- Header ---------- */
    .ae-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 14px;
        font-size: 13px;
        font-weight: 500;
        color: var(--ae-text-muted);
        text-decoration: none;
    }

    .ae-back:hover {
        color: var(--ae-primary);
    }

    .ae-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .ae-header h1 {
        margin: 0 0 6px;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .ae-header p {
        margin: 0;
        font-size: 14px;
        color: var(--ae-text-muted);
    }

    .ae-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ae-chip {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border: 1px solid var(--ae-border);
        border-radius: 999px;
        background: var(--ae-surface);
        font-size: 12px;
        font-weight: 600;
        color: var(--ae-text-muted);
    }

    .ae-chip strong {
        margin-left: 4px;
        color: var(--ae-text);
        font-variant-numeric: tabular-nums;
    }

    /* ---------- Alerts ---------- */
    .ae-alert {
        padding: 14px 16px;
        margin-bottom: 20px;
        border-radius: 8px;
        border: 1px solid transparent;
        font-size: 14px;
    }

    .ae-alert-success {
        background: var(--ae-success-bg);
        border-color: #bbf7d0;
        color: var(--ae-success);
    }

    .ae-alert-error {
        background: var(--ae-danger-bg);
        border-color: #fecaca;
        color: #991b1b;
    }

    .ae-alert ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    /* ---------- Cards ---------- */
    .ae-card {
        margin-bottom: 20px;
        background: var(--ae-surface);
        border: 1px solid var(--ae-border);
        border-radius: var(--ae-radius);
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }

    .ae-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--ae-border);
    }

    .ae-card-header h2 {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
    }

    .ae-card-header p {
        margin: 4px 0 0;
        font-size: 13px;
        color: var(--ae-text-muted);
    }

    .ae-card-body {
        padding: 24px;
    }

    /* ---------- Form ---------- */
    .ae-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .ae-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .ae-field--full {
        grid-column: 1 / -1;
    }

    .ae-field label {
        font-size: 13px;
        font-weight: 600;
        color: #374151;
    }

    .ae-required {
        color: var(--ae-danger);
        margin-left: 2px;
    }

    .ae-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--ae-border-strong);
        border-radius: 7px;
        background: var(--ae-surface);
        color: var(--ae-text);
        font: inherit;
        font-size: 14px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .ae-control:focus {
        outline: none;
        border-color: var(--ae-primary);
        box-shadow: 0 0 0 3px var(--ae-primary-ring);
    }

    .ae-control[readonly] {
        background: #f9fafb;
        color: var(--ae-text-muted);
        cursor: not-allowed;
    }

    .ae-control.is-invalid {
        border-color: var(--ae-danger);
    }

    .ae-control.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
    }

    textarea.ae-control {
        min-height: 104px;
        resize: vertical;
    }

    .ae-hint {
        font-size: 12px;
        color: var(--ae-text-muted);
    }

    .ae-error {
        font-size: 12px;
        color: var(--ae-danger);
    }

    /* ---------- Buttons ---------- */
    .ae-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 18px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .ae-btn-primary {
        background: var(--ae-primary);
        color: #fff;
    }

    .ae-btn-primary:hover {
        background: var(--ae-primary-hover);
    }

    .ae-btn-secondary {
        background: var(--ae-surface);
        border-color: var(--ae-border-strong);
        color: #374151;
    }

    .ae-btn-secondary:hover {
        background: #f9fafb;
    }

    .ae-actions {
        position: sticky;
        bottom: 0;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 16px 24px;
        margin-top: 8px;
        background: var(--ae-surface);
        border: 1px solid var(--ae-border);
        border-radius: var(--ae-radius);
        box-shadow: 0 -4px 12px rgba(16, 24, 40, 0.04);
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 1000px) {
        .ae-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .admission-edit {
            padding: 16px;
        }

        .ae-card-header,
        .ae-card-body {
            padding: 16px;
        }

        .ae-grid {
            grid-template-columns: 1fr;
        }

        .ae-actions {
            padding: 12px 16px;
        }

        .ae-actions .ae-btn {
            flex: 1;
        }
    }
</style>


@section('content')
    @php
        $showUrl = route('admin.admissions.show', $admission);

        $sections = ['A', 'B', 'C'];

        $relationships = [
            'father' => 'Father',
            'mother' => 'Mother',
            'guardian' => 'Guardian',
            'other' => 'Other',
        ];

        $genders = ['Male', 'Female'];
    @endphp

    <main class="admission-edit">
        <div class="ae-container">

            {{-- Page header --}}
            <a href="{{ $showUrl }}" class="ae-back">
                <span aria-hidden="true">&larr;</span> Back to admission
            </a>

            <header class="ae-header">
                <div>
                    <h1>Edit Admission</h1>
                    <p>Update the student's admission, placement and guardian details.</p>
                </div>

                <div class="ae-meta">
                    <span class="ae-chip">Admission No.<strong>{{ $admission->admission_number }}</strong></span>
                    <span class="ae-chip">Status<strong>{{ $admission->status->label() }}</strong></span>
                </div>
            </header>

            {{-- Flash & validation messages --}}
            @if (session('status'))
                <div class="ae-alert ae-alert-success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="ae-alert ae-alert-error" role="alert">
                    <strong>Please correct the following {{ Str::plural('error', $errors->count()) }}:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.admissions.update', $admission) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                {{-- Admission information --}}
                <section class="ae-card">
                    <div class="ae-card-header">
                        <h2>Admission Information</h2>
                        <p>Academic session and date of admission.</p>
                    </div>

                    <div class="ae-card-body">
                        <div class="ae-grid">
                            <div class="ae-field">
                                <label for="admission_number">Admission Number</label>
                                <input id="admission_number" type="text" class="ae-control"
                                    value="{{ $admission->admission_number }}" readonly>
                                <span class="ae-hint">Generated automatically and cannot be changed.</span>
                            </div>

                            <div class="ae-field">
                                <label for="academic_year_id">Academic Year<span class="ae-required">*</span></label>
                                <select id="academic_year_id" name="academic_year_id" required @class([
                                    'ae-control',
                                    'is-invalid' => $errors->has('academic_year_id'),
                                ])>
                                    <option value="">Select academic year</option>
                                    @foreach ($academicYears as $year)
                                        <option value="{{ $year->id }}" @selected((string) old('academic_year_id', $admission->academic_year_id) === (string) $year->id)>
                                            {{ $year->name ?? $year->start_date?->format('Y') . '/' . $year->end_date?->format('Y') }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('academic_year_id')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="admission_date">Admission Date<span class="ae-required">*</span></label>
                                <input id="admission_date" type="date" name="admission_date" required
                                    value="{{ old('admission_date', $admission->admission_date?->format('Y-m-d')) }}"
                                    @class(['ae-control', 'is-invalid' => $errors->has('admission_date')])>
                                @error('admission_date')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Student information --}}
                <section class="ae-card">
                    <div class="ae-card-header">
                        <h2>Student Information</h2>
                        <p>Personal and contact details of the student.</p>
                    </div>

                    <div class="ae-card-body">
                        <div class="ae-grid">
                            <div class="ae-field">
                                <label for="first_name">First Name<span class="ae-required">*</span></label>
                                <input id="first_name" type="text" name="first_name" required autocomplete="given-name"
                                    value="{{ old('first_name', $admission->first_name) }}" @class(['ae-control', 'is-invalid' => $errors->has('first_name')])>
                                @error('first_name')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="last_name">Last Name<span class="ae-required">*</span></label>
                                <input id="last_name" type="text" name="last_name" required autocomplete="family-name"
                                    value="{{ old('last_name', $admission->last_name) }}" @class(['ae-control', 'is-invalid' => $errors->has('last_name')])>
                                @error('last_name')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="gender">Gender<span class="ae-required">*</span></label>
                                <select id="gender" name="gender" required @class(['ae-control', 'is-invalid' => $errors->has('gender')])>
                                    <option value="">Select gender</option>
                                    @foreach ($genders as $gender)
                                        <option value="{{ $gender }}" @selected(old('gender', $admission->gender) === $gender)>
                                            {{ $gender }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('gender')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="date_of_birth">Date of Birth<span class="ae-required">*</span></label>
                                <input id="date_of_birth" type="date" name="date_of_birth" required
                                    max="{{ now()->toDateString() }}"
                                    value="{{ old('date_of_birth', $admission->date_of_birth?->format('Y-m-d')) }}"
                                    @class(['ae-control', 'is-invalid' => $errors->has('date_of_birth')])>
                                @error('date_of_birth')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="email">Email Address</label>
                                <input id="email" type="email" name="email" autocomplete="email"
                                    value="{{ old('email', $admission->email) }}" @class(['ae-control', 'is-invalid' => $errors->has('email')])>
                                @error('email')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="phone_number">Phone Number<span class="ae-required">*</span></label>
                                <input id="phone_number" type="tel" name="phone_number" required autocomplete="tel"
                                    value="{{ old('phone_number', $admission->phone_number) }}"
                                    @class(['ae-control', 'is-invalid' => $errors->has('phone_number')])>
                                @error('phone_number')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="country_of_origin">Country of Origin</label>
                                <input id="country_of_origin" type="text" name="country_of_origin"
                                    value="{{ old('country_of_origin', $admission->country_of_origin) }}"
                                    @class([
                                        'ae-control',
                                        'is-invalid' => $errors->has('country_of_origin'),
                                    ])>
                                @error('country_of_origin')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="state_of_origin">State of Origin</label>
                                <input id="state_of_origin" type="text" name="state_of_origin"
                                    value="{{ old('state_of_origin', $admission->state_of_origin) }}"
                                    @class([
                                        'ae-control',
                                        'is-invalid' => $errors->has('state_of_origin'),
                                    ])>
                                @error('state_of_origin')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="place_of_birth">Place of Birth</label>
                                <input id="place_of_birth" type="text" name="place_of_birth"
                                    value="{{ old('place_of_birth', $admission->place_of_birth) }}"
                                    @class(['ae-control', 'is-invalid' => $errors->has('place_of_birth')])>
                                @error('place_of_birth')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field ae-field--full">
                                <label for="address">Residential Address<span class="ae-required">*</span></label>
                                <textarea id="address" name="address" required autocomplete="street-address" @class(['ae-control', 'is-invalid' => $errors->has('address')])>{{ old('address', $admission->address) }}</textarea>
                                @error('address')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Academic placement --}}
                <section class="ae-card">
                    <div class="ae-card-header">
                        <h2>Academic Placement</h2>
                        <p>Class and section the student is assigned to.</p>
                    </div>

                    <div class="ae-card-body">
                        <div class="ae-grid">
                            <div class="ae-field">
                                <label for="school_class_id">Class<span class="ae-required">*</span></label>
                                <select id="school_class_id" name="school_class_id" required
                                    @class([
                                        'ae-control',
                                        'is-invalid' => $errors->has('school_class_id'),
                                    ])>
                                    <option value="">Select class</option>
                                    @foreach ($schoolClasses as $schoolClass)
                                        <option value="{{ $schoolClass->id }}"
                                            data-academic-year="{{ $schoolClass->academic_year_id }}"
                                            @selected((string) old('school_class_id', $admission->school_class_id) === (string) $schoolClass->id)>
                                            {{ $schoolClass->class_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="ae-hint" id="school_class_hint">Only classes in the selected academic year
                                    are listed.</span>
                                @error('school_class_id')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="section">Section</label>
                                <select id="section" name="section" @class(['ae-control', 'is-invalid' => $errors->has('section')])>
                                    <option value="">Select section</option>
                                    @foreach ($sections as $section)
                                        <option value="{{ $section }}" @selected(old('section', $admission->section) === $section)>
                                            {{ $section }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('section')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="status_display">Admission Status</label>
                                <input id="status_display" type="text" class="ae-control"
                                    value="{{ $admission->status->label() }}" readonly>
                                <span class="ae-hint">Status is changed from the admission details page.</span>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Parent / guardian --}}
                <section class="ae-card">
                    <div class="ae-card-header">
                        <h2>Parent / Guardian</h2>
                        <p>Primary contact and background information.</p>
                    </div>

                    <div class="ae-card-body">
                        <div class="ae-grid">
                            <div class="ae-field">
                                <label for="parent_name">Full Name</label>
                                <input id="parent_name" type="text" name="parent_name"
                                    value="{{ old('parent_name', $admission->parent_name) }}"
                                    @class(['ae-control', 'is-invalid' => $errors->has('parent_name')])>
                                @error('parent_name')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="relationship">Relationship to Student</label>
                                <select id="relationship" name="relationship" @class(['ae-control', 'is-invalid' => $errors->has('relationship')])>
                                    <option value="">Select relationship</option>
                                    @foreach ($relationships as $value => $label)
                                        <option value="{{ $value }}" @selected(old('relationship', $admission->relationship) === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('relationship')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="parent_phone">Phone Number</label>
                                <input id="parent_phone" type="tel" name="parent_phone"
                                    value="{{ old('parent_phone', $admission->parent_phone) }}"
                                    @class(['ae-control', 'is-invalid' => $errors->has('parent_phone')])>
                                @error('parent_phone')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field">
                                <label for="parent_email">Email Address</label>
                                <input id="parent_email" type="email" name="parent_email"
                                    value="{{ old('parent_email', $admission->parent_email) }}"
                                    @class(['ae-control', 'is-invalid' => $errors->has('parent_email')])>
                                @error('parent_email')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field ae-field--full">
                                <label for="previous_school">Previous School</label>
                                <input id="previous_school" type="text" name="previous_school"
                                    value="{{ old('previous_school', $admission->previous_school) }}"
                                    @class([
                                        'ae-control',
                                        'is-invalid' => $errors->has('previous_school'),
                                    ])>
                                @error('previous_school')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ae-field ae-field--full">
                                <label for="note">Notes</label>
                                <textarea id="note" name="note" placeholder="Any additional information about this admission"
                                    @class(['ae-control', 'is-invalid' => $errors->has('note')])>{{ old('note', $admission->note) }}</textarea>
                                @error('note')
                                    <span class="ae-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Actions --}}
                <div class="ae-actions">
                    <a href="{{ $showUrl }}" class="ae-btn ae-btn-secondary">Cancel</a>
                    <button type="submit" class="ae-btn ae-btn-primary">Save Changes</button>
                </div>
            </form>

        </div>
    </main>

    <script>
        (function() {
            const yearSelect = document.getElementById('academic_year_id');
            const classSelect = document.getElementById('school_class_id');
            const hint = document.getElementById('school_class_hint');

            if (!yearSelect || !classSelect) return;

            const placeholder = classSelect.querySelector('option[value=""]');

            // Keep a copy of every class option so the list can be rebuilt on each change.
            // (Hiding <option> elements is unreliable in Safari, so we rebuild instead.)
            const allClassOptions = Array.from(classSelect.querySelectorAll('option[data-academic-year]'))
                .map(option => option.cloneNode(true));

            function filterClasses() {
                const yearId = yearSelect.value;
                const selectedId = classSelect.value;

                classSelect.innerHTML = '';
                classSelect.appendChild(placeholder);

                if (!yearId) {
                    classSelect.disabled = true;
                    classSelect.value = '';
                    hint.textContent = 'Select an academic year first.';
                    return;
                }

                const matches = allClassOptions.filter(option => option.dataset.academicYear === yearId);

                matches.forEach(option => classSelect.appendChild(option.cloneNode(true)));

                classSelect.disabled = matches.length === 0;

                // Keep the current class only if it belongs to the chosen year.
                const stillValid = matches.some(option => option.value === selectedId);
                classSelect.value = stillValid ? selectedId : '';

                hint.textContent = matches.length ?
                    'Only classes in the selected academic year are listed.' :
                    'No classes have been set up for this academic year.';
            }

            yearSelect.addEventListener('change', filterClasses);
            filterClasses();
        })();
    </script>
@endsection
