@extends('layouts.admin')

@section('title', 'Create Attendance Report')


<style>
    :root {
        --acr-primary: #2563eb;
        --acr-primary-dark: #1d4ed8;
        --acr-bg: #f5f7fb;
        --acr-white: #ffffff;
        --acr-text: #111827;
        --acr-muted: #6b7280;
        --acr-border: #e5e7eb;
        --acr-danger: #dc2626;
        --acr-radius: 14px;
        --acr-shadow: 0 4px 18px rgba(15, 23, 42, .035);
    }

    .acr-page,
    .acr-page * {
        box-sizing: border-box;
    }

    .acr-page {
        width: 100%;
        min-width: 0;
        padding: 28px;
        color: var(--acr-text);
        font-family: Inter, "Segoe UI", Arial, sans-serif;
    }

    /* PAGE HEADER */

    .acr-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 26px;
    }

    .acr-heading {
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    .acr-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 52px;
        height: 52px;
        color: var(--acr-primary);
        background: #dbeafe;
        border-radius: 14px;
        font-size: 25px;
    }

    .acr-heading h1 {
        margin: 0 0 7px;
        color: var(--acr-text);
        font-size: clamp(22px, 2vw, 29px);
        font-weight: 750;
        letter-spacing: -.7px;
        line-height: 1.3;
    }

    .acr-heading p {
        margin: 0;
        color: var(--acr-muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .acr-back-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 10px 15px;
        color: #374151;
        background: #fff;
        border: 1px solid var(--acr-border);
        border-radius: 9px;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
        white-space: nowrap;
        transition: background .2s, border-color .2s;
    }

    .acr-back-link:hover {
        color: var(--acr-primary);
        background: #f8faff;
        border-color: #bfdbfe;
    }

    /* ALERTS */

    .acr-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.6;
    }

    .acr-alert-success {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .acr-alert-danger {
        color: #991b1b;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .acr-alert-icon {
        flex-shrink: 0;
        font-size: 20px;
    }

    .acr-alert strong {
        display: block;
        margin-bottom: 5px;
    }

    .acr-alert ul {
        margin: 7px 0 0;
        padding-left: 19px;
    }

    .acr-alert li+li {
        margin-top: 4px;
    }

    /* FORM CARD */

    .acr-card {
        overflow: hidden;
        background: var(--acr-white);
        border: 1px solid var(--acr-border);
        border-radius: var(--acr-radius);
        box-shadow: var(--acr-shadow);
    }

    .acr-card-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 23px 26px;
        border-bottom: 1px solid #edf0f4;
    }

    .acr-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 42px;
        height: 42px;
        color: var(--acr-primary);
        background: #eff6ff;
        border-radius: 11px;
        font-size: 21px;
    }

    .acr-card-header h2 {
        margin: 0 0 5px;
        font-size: 15px;
        font-weight: 750;
    }

    .acr-card-header p {
        margin: 0;
        color: var(--acr-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .acr-required-note {
        margin-left: auto;
        color: var(--acr-muted);
        font-size: 11px;
        white-space: nowrap;
    }

    .acr-required-note span,
    .acr-label-required {
        color: var(--acr-danger);
    }

    /* FORM LAYOUT */

    .acr-form-body {
        padding: 27px 26px;
    }

    .acr-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 23px 22px;
    }

    .acr-group {
        min-width: 0;
    }

    .acr-group-full {
        grid-column: 1 / -1;
    }

    .acr-label {
        display: block;
        margin-bottom: 9px;
        color: #374151;
        font-size: 12px;
        font-weight: 700;
    }

    .acr-input-wrap {
        position: relative;
    }

    .acr-input-icon {
        position: absolute;
        top: 50%;
        left: 13px;
        z-index: 1;
        color: #9ca3af;
        font-size: 18px;
        pointer-events: none;
        transform: translateY(-50%);
    }

    .acr-input {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 46px;
        padding: 12px 13px;
        color: #1f2937;
        background-color: #fff;
        border: 1px solid #dfe3eb;
        border-radius: 9px;
        outline: none;
        font-family: inherit;
        font-size: 12px;
        line-height: 1.5;
        transition: border-color .2s, box-shadow .2s;
    }

    .acr-input-with-icon {
        padding-left: 41px;
    }

    select.acr-input {
        padding-right: 34px;
        cursor: pointer;
    }

    textarea.acr-input {
        min-height: 125px;
        resize: vertical;
        line-height: 1.7;
    }

    .acr-input::placeholder {
        color: #a1a8b5;
    }

    .acr-input:focus {
        border-color: var(--acr-primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
    }

    .acr-input.is-invalid {
        border-color: #f87171;
        background-color: #fffafa;
    }

    .acr-input.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(220, 38, 38, .08);
    }

    .acr-field-hint {
        display: block;
        margin-top: 7px;
        color: #9ca3af;
        font-size: 11px;
        line-height: 1.6;
    }

    .acr-error {
        display: block;
        margin-top: 7px;
        color: var(--acr-danger);
        font-size: 11px;
        line-height: 1.5;
    }

    /* DATE RANGE */

    .acr-date-info {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        margin-top: 22px;
        color: #1e40af;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 9px;
        font-size: 11px;
        line-height: 1.7;
    }

    .acr-date-info .material-icons {
        flex-shrink: 0;
        margin-top: 1px;
        font-size: 18px;
    }

    /* FORM ACTIONS */

    .acr-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding: 20px 26px;
        background: #fafbfc;
        border-top: 1px solid #edf0f4;
    }

    .acr-footer-note {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--acr-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .acr-footer-note .material-icons {
        color: #9ca3af;
        font-size: 17px;
    }

    .acr-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 11px;
    }

    .acr-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 11px 18px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s, border-color .2s, transform .2s;
    }

    .acr-btn:hover {
        transform: translateY(-1px);
    }

    .acr-btn-cancel {
        color: #374151;
        background: #fff;
        border-color: #dfe3eb;
    }

    .acr-btn-cancel:hover {
        color: #111827;
        background: #f3f4f6;
    }

    .acr-btn-submit {
        color: #fff;
        background: var(--acr-primary);
        box-shadow: 0 4px 10px rgba(37, 99, 235, .16);
    }

    .acr-btn-submit:hover {
        color: #fff;
        background: var(--acr-primary-dark);
    }

    .acr-btn .material-icons {
        font-size: 17px;
    }

    /* BOTTOM HELP */

    .acr-help {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 17px 19px;
        margin-top: 20px;
        background: #fff;
        border: 1px solid var(--acr-border);
        border-radius: 11px;
    }

    .acr-help-icon {
        color: var(--acr-primary);
        font-size: 21px;
    }

    .acr-help strong {
        display: block;
        margin-bottom: 5px;
        color: #374151;
        font-size: 12px;
    }

    .acr-help p {
        margin: 0;
        color: var(--acr-muted);
        font-size: 11px;
        line-height: 1.7;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .acr-page {
            padding: 22px 17px;
        }

        .acr-form-body {
            padding: 23px 20px;
        }

        .acr-card-header {
            padding: 20px;
        }

        .acr-form-footer {
            padding: 18px 20px;
        }
    }

    @media (max-width: 600px) {
        .acr-page {
            padding: 17px 12px;
        }

        .acr-header {
            align-items: stretch;
            flex-direction: column;
            gap: 15px;
        }

        .acr-heading {
            gap: 11px;
        }

        .acr-heading-icon {
            width: 44px;
            height: 44px;
            font-size: 21px;
        }

        .acr-heading h1 {
            font-size: 22px;
        }

        .acr-back-link {
            width: fit-content;
        }

        .acr-card-header {
            align-items: flex-start;
            padding: 17px;
        }

        .acr-section-icon {
            width: 37px;
            height: 37px;
            font-size: 19px;
        }

        .acr-required-note {
            display: none;
        }

        .acr-form-body {
            padding: 20px 16px;
        }

        .acr-grid {
            grid-template-columns: 1fr;
            gap: 19px;
        }

        .acr-group-full {
            grid-column: auto;
        }

        .acr-form-footer {
            align-items: stretch;
            flex-direction: column;
            padding: 18px 16px;
        }

        .acr-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
        }

        .acr-btn {
            padding: 11px 10px;
        }

        .acr-help {
            padding: 15px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .acr-page *,
        .acr-page *::before,
        .acr-page *::after {
            transition: none !important;
        }
    }
</style>


@section('content')

    <main class="acr-page">

        {{-- PAGE HEADER --}}
        <header class="acr-header">
            <div class="acr-heading">
                <div class="acr-heading-icon">
                    <span class="material-icons">fact_check</span>
                </div>

                <div>
                    <h1>Generate Attendance Report</h1>
                    <p>Create a detailed attendance report for a class and academic period.</p>
                </div>
            </div>

            <a href="{{ route('admin.attendanceReport.index') }}" class="acr-back-link">
                <span class="material-icons" style="font-size:17px;">arrow_back</span>
                Back to Reports
            </a>
        </header>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="acr-alert acr-alert-success" role="status">
                <span class="material-icons acr-alert-icon">check_circle</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="acr-alert acr-alert-danger" role="alert">
                <span class="material-icons acr-alert-icon">error</span>

                <div>
                    <strong>Please correct the following errors:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- FORM CARD --}}
        <section class="acr-card">

            <div class="acr-card-header">
                <div class="acr-section-icon">
                    <span class="material-icons">edit_document</span>
                </div>

                <div>
                    <h2>Report Information</h2>
                    <p>Provide the academic details and reporting period below.</p>
                </div>

                <span class="acr-required-note">
                    <span>*</span> Required fields
                </span>
            </div>

            <form action="{{ route('admin.attendanceReport.update', $attendanceReport) }}" method="POST"
                id="attendanceReportForm">

                @csrf
                @method('PUT')

                <div class="acr-form-body">

                    <div class="acr-grid">

                        {{-- ACADEMIC YEAR --}}
                        <div class="acr-group">
                            <label for="academic_year_id" class="acr-label">
                                Academic Year <span class="acr-label-required">*</span>
                            </label>

                            <div class="acr-input-wrap">
                                <span class="material-icons acr-input-icon">calendar_month</span>

                                <select name="academic_year_id" id="academic_year_id"
                                    class="acr-input acr-input-with-icon @error('academic_year_id') is-invalid @enderror"
                                    required>
                                    <option value="">Select Academic Year</option>

                                    @foreach ($academicYears as $academicYear)
                                        <option value="{{ $academicYear->id }}" @selected(old('academic_year_id') == $academicYear->id)>
                                            {{ $academicYear->name ??
                                                ($academicYear->academic_year ?? ($academicYear->year ?? 'Academic Year ' . $academicYear->id)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @error('academic_year_id')
                                <small class="acr-error">{{ $message }}</small>
                            @enderror

                            <small class="acr-field-hint">
                                Choose the academic year covered by this report.
                            </small>
                        </div>

                        {{-- TERM --}}
                        <div class="acr-group">
                            <label for="term" class="acr-label">
                                Academic Term <span class="acr-label-required">*</span>
                            </label>

                            <div class="acr-input-wrap">
                                <span class="material-icons acr-input-icon">event_note</span>

                                <select name="term" id="term"
                                    class="acr-input acr-input-with-icon @error('term') is-invalid @enderror" required>
                                    <option value="">Select Term</option>

                                    <option value="first_term" @selected(old('term', $attendanceReport->term?->value) === 'first_term')>
                                        First Term
                                    </option>

                                    <option value="second_term" @selected(old('term', $attendanceReport->term?->value) === 'second_term')>
                                        Second Term
                                    </option>

                                    <option value="third_term" @selected(old('term', $attendanceReport->term?->value) === 'third_term')>
                                        Third Term
                                    </option>
                                </select>
                            </div>

                            @error('term')
                                <small class="acr-error">{{ $message }}</small>
                            @enderror

                            <small class="acr-field-hint">
                                Select the term for the attendance report.
                            </small>
                        </div>

                        {{-- CLASS --}}
                        <div class="acr-group">
                            <label for="school_class_id" class="acr-label">
                                School Class <span class="acr-label-required">*</span>
                            </label>

                            <div class="acr-input-wrap">
                                <span class="material-icons acr-input-icon">school</span>

                                <select name="school_class_id" id="school_class_id"
                                    class="acr-input acr-input-with-icon @error('school_class_id') is-invalid @enderror"
                                    required>
                                    <option value="">Select Class</option>

                                    @foreach ($schoolClasses as $schoolClass)
                                        <option value="{{ $schoolClass->id }}" @selected(old('school_class_id') == $schoolClass->id)>
                                            {{ $schoolClass->class_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @error('school_class_id')
                                <small class="acr-error">{{ $message }}</small>
                            @enderror

                            <small class="acr-field-hint">
                                Choose the class whose attendance you want to report.
                            </small>
                        </div>

                        {{-- SECTION --}}
                        <div class="acr-group">
                            <label for="section" class="acr-label">
                                Class Section
                            </label>

                            <div class="acr-input-wrap">
                                <span class="material-icons acr-input-icon">groups</span>

                                <select name="section" id="section"
                                    class="acr-input acr-input-with-icon @error('section') is-invalid @enderror">
                                    <option value="">All Sections</option>

                                    @foreach (['A', 'B', 'C', 'D'] as $section)
                                        <option value="{{ $section }}" @selected(old('section') === $section)>
                                            Section {{ $section }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @error('section')
                                <small class="acr-error">{{ $message }}</small>
                            @enderror

                            <small class="acr-field-hint">
                                Leave blank to include all sections.
                            </small>
                        </div>

                        {{-- START DATE --}}
                        <div class="acr-group">
                            <label for="start_date" class="acr-label">
                                Start Date <span class="acr-label-required">*</span>
                            </label>

                            <div class="acr-input-wrap">
                                <span class="material-icons acr-input-icon">event_available</span>

                                <input type="date" name="start_date" id="start_date"
                                    class="acr-input acr-input-with-icon @error('start_date') is-invalid @enderror"
                                    value="{{ old('start_date') }}" max="{{ old('end_date') }}" required>
                            </div>

                            @error('start_date')
                                <small class="acr-error">{{ $message }}</small>
                            @enderror

                            <small class="acr-field-hint">
                                The first day included in the report.
                            </small>
                        </div>

                        {{-- END DATE --}}
                        <div class="acr-group">
                            <label for="end_date" class="acr-label">
                                End Date <span class="acr-label-required">*</span>
                            </label>

                            <div class="acr-input-wrap">
                                <span class="material-icons acr-input-icon">event_busy</span>

                                <input type="date" name="end_date" id="end_date"
                                    class="acr-input acr-input-with-icon @error('end_date') is-invalid @enderror"
                                    value="{{ old('end_date') }}" min="{{ old('start_date') }}" required>
                            </div>

                            @error('end_date')
                                <small class="acr-error">{{ $message }}</small>
                            @enderror

                            <small class="acr-field-hint">
                                The last day included in the report.
                            </small>
                        </div>

                        {{-- REPORT TITLE --}}
                        <div class="acr-group acr-group-full">
                            <label for="report_title" class="acr-label">
                                Report Title <span class="acr-label-required">*</span>
                            </label>

                            <div class="acr-input-wrap">
                                <span class="material-icons acr-input-icon">title</span>

                                <input type="text" name="report_title" id="report_title"
                                    class="acr-input acr-input-with-icon @error('report_title') is-invalid @enderror"
                                    placeholder="e.g. First Term Attendance Report" value="{{ old('report_title') }}"
                                    maxlength="150" required>
                            </div>

                            @error('report_title')
                                <small class="acr-error">{{ $message }}</small>
                            @enderror

                            <small class="acr-field-hint">
                                Enter a descriptive title that identifies this report.
                            </small>
                        </div>

                        {{-- NOTES --}}
                        <div class="acr-group acr-group-full">
                            <label for="notes" class="acr-label">
                                Additional Notes
                            </label>

                            <textarea name="notes" id="notes" class="acr-input @error('notes') is-invalid @enderror" rows="5"
                                placeholder="Enter additional information, observations, or comments about this attendance report...">{{ old('notes') }}</textarea>

                            @error('notes')
                                <small class="acr-error">{{ $message }}</small>
                            @enderror

                            <small class="acr-field-hint">
                                Optional information to accompany the attendance report.
                            </small>
                        </div>

                    </div>

                    {{-- DATE VALIDATION MESSAGE --}}
                    <div class="acr-date-info">
                        <span class="material-icons">info</span>
                        <div>
                            <strong>Reporting period</strong><br>
                            The end date must be the same as or later than the start date.
                            Select dates that match the academic period you want to review.
                        </div>
                    </div>

                </div>

                {{-- FORM FOOTER --}}
                <footer class="acr-form-footer">

                    <div class="acr-footer-note">
                        <span class="material-icons">verified_user</span>
                        Review the report details before generating.
                    </div>

                    <div class="acr-actions">

                        <a href="{{ route('admin.attendanceReport.index') }}" class="acr-btn acr-btn-cancel">
                            Cancel
                        </a>

                        <button type="submit" class="acr-btn acr-btn-submit">
                            <span class="material-icons">assessment</span>
                            Generate Report
                        </button>

                    </div>

                </footer>

            </form>
        </section>

        {{-- HELP INFORMATION --}}
        <aside class="acr-help">
            <span class="material-icons acr-help-icon">lightbulb</span>

            <div>
                <strong>Before you generate your report</strong>
                <p>
                    Verify the academic year, term, class, and reporting dates.
                    The selected period should match the attendance records you intend
                    to analyze. The form saves the report using your configured Laravel
                    backend and validation rules.
                </p>
            </div>
        </aside>

    </main>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');
            const form = document.getElementById('attendanceReportForm');

            if (!startDate || !endDate || !form) return;

            function updateDateLimits() {
                // The end date cannot be earlier than the start date.
                endDate.min = startDate.value || '';

                // The start date cannot be later than the end date.
                startDate.max = endDate.value || '';

                if (
                    startDate.value &&
                    endDate.value &&
                    endDate.value < startDate.value
                ) {
                    endDate.setCustomValidity(
                        'The end date cannot be earlier than the start date.'
                    );
                } else {
                    endDate.setCustomValidity('');
                }
            }

            startDate.addEventListener('change', updateDateLimits);
            endDate.addEventListener('change', updateDateLimits);

            form.addEventListener('submit', function(event) {
                updateDateLimits();

                if (
                    startDate.value &&
                    endDate.value &&
                    endDate.value < startDate.value
                ) {
                    event.preventDefault();

                    endDate.reportValidity();
                    endDate.focus();
                }
            });

            // Apply date constraints when Laravel repopulates old input.
            updateDateLimits();
        });
    </script>
@endpush
