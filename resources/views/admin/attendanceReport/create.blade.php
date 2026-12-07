{{-- resources/views/admin/attendanceReport/create.blade.php --}}

@extends('layouts.admin')

@section('title', 'Create Attendance Report')

@section('content')
    @php
        /*
         * Variables from AttendanceReportController@create:
         *   $academicYears  (newest first)
         *   $schoolClasses  (ordered by class name)
         */
        $selectedYear = old('academic_year_id', $academicYears->firstWhere('is_current', true)?->id);

        $terms = [
            'first_term' => 'First Term',
            'second_term' => 'Second Term',
            'third_term' => 'Third Term',
        ];

        // Section options come from the classes themselves; A-D is the fallback.
        $sections = $schoolClasses
            ->pluck('section')
            ->filter()
            ->map(fn($section) => (string) $section)
            ->unique()
            ->sort()
            ->values();

        if ($sections->isEmpty()) {
            $sections = collect(['A', 'B', 'C', 'D']);
        }
    @endphp

    <style>
        .attendance-report-page {
            --ar-primary: #2563eb;
            --ar-primary-dark: #1d4ed8;
            --ar-text: #1f2937;
            --ar-heading: #111827;
            --ar-muted: #6b7280;
            --ar-label: #374151;
            --ar-border: #e5e7eb;
            --ar-border-strong: #d1d5db;
            --ar-danger: #dc2626;

            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 26px;
            color: var(--ar-text);
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
        }

        .attendance-report-page,
        .attendance-report-page *,
        .attendance-report-page *::before,
        .attendance-report-page *::after {
            box-sizing: border-box;
        }

        /* Header */
        .attendance-report-page .report-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 26px;
        }

        .attendance-report-page .header-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 54px;
            height: 54px;
            border-radius: 15px;
            background: #dbeafe;
            color: var(--ar-primary);
            font-size: 24px;
        }

        .attendance-report-page .report-header h1 {
            margin: 0 0 6px;
            font-size: 26px;
            font-weight: 700;
            line-height: 1.3;
            color: var(--ar-heading);
        }

        .attendance-report-page .report-header p {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
            color: var(--ar-muted);
        }

        /* Alerts */
        .attendance-report-page .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
            padding: 15px 17px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
        }

        .attendance-report-page .alert-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        .attendance-report-page .alert-danger {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .attendance-report-page .alert ul {
            margin: 8px 0 0;
            padding-left: 19px;
        }

        /* Card */
        .attendance-report-page .report-card {
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--ar-border);
            border-radius: 14px;
            box-shadow: 0 1px 2px rgb(16 24 40 / 5%);
        }

        .attendance-report-page .report-card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 22px 26px;
            border-bottom: 1px solid var(--ar-border);
        }

        .attendance-report-page .report-card-heading h2 {
            margin: 0 0 6px;
            font-size: 18px;
            font-weight: 700;
            color: var(--ar-heading);
        }

        .attendance-report-page .report-card-heading p {
            margin: 0;
            font-size: 13px;
            color: var(--ar-muted);
        }

        .attendance-report-page .required-note {
            font-size: 12px;
            color: var(--ar-muted);
        }

        .attendance-report-page .required {
            color: var(--ar-danger);
        }

        .attendance-report-page .report-form-body {
            padding: 28px 26px;
        }

        /* Form */
        .attendance-report-page .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px 22px;
        }

        .attendance-report-page .form-group {
            min-width: 0;
        }

        .attendance-report-page .form-group.full {
            grid-column: 1 / -1;
        }

        .attendance-report-page .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: 600;
            color: var(--ar-label);
        }

        .attendance-report-page .input {
            display: block;
            width: 100%;
            min-height: 46px;
            padding: 12px 14px;
            border: 1px solid var(--ar-border-strong);
            border-radius: 9px;
            outline: none;
            background: #fff;
            color: var(--ar-text);
            font-family: inherit;
            font-size: 13px;
            line-height: 1.5;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .attendance-report-page select.input {
            cursor: pointer;
        }

        .attendance-report-page textarea.input {
            min-height: 125px;
            resize: vertical;
        }

        .attendance-report-page .input::placeholder {
            color: #9ca3af;
        }

        .attendance-report-page .input:hover {
            border-color: #9ca3af;
        }

        .attendance-report-page .input:focus {
            border-color: var(--ar-primary);
            box-shadow: 0 0 0 3px rgb(37 99 235 / 12%);
        }

        .attendance-report-page .input.is-invalid {
            border-color: var(--ar-danger);
            background: #fffafa;
        }

        .attendance-report-page .error {
            display: block;
            margin-top: 7px;
            font-size: 12px;
            line-height: 1.5;
            color: var(--ar-danger);
        }

        .attendance-report-page .field-hint {
            display: block;
            margin-top: 7px;
            font-size: 12px;
            line-height: 1.5;
            color: var(--ar-muted);
        }

        /* Tip */
        .attendance-report-page .report-tip {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 26px;
            padding: 16px 18px;
            border: 1px solid #dbeafe;
            border-radius: 10px;
            background: #eff6ff;
        }

        .attendance-report-page .report-tip-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #dbeafe;
            color: var(--ar-primary);
            font-weight: 700;
        }

        .attendance-report-page .report-tip h3 {
            margin: 1px 0 5px;
            font-size: 13px;
            font-weight: 700;
            color: #1e40af;
        }

        .attendance-report-page .report-tip p {
            margin: 0;
            font-size: 12px;
            line-height: 1.7;
            color: #1d4ed8;
        }

        /* Actions */
        .attendance-report-page .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            padding: 20px 26px;
            border-top: 1px solid var(--ar-border);
            background: #f9fafb;
        }

        .attendance-report-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 11px 18px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .2s ease, border-color .2s ease;
        }

        .attendance-report-page .btn:focus-visible {
            outline: 3px solid rgb(37 99 235 / 20%);
            outline-offset: 2px;
        }

        .attendance-report-page .btn-cancel {
            background: #fff;
            border-color: var(--ar-border-strong);
            color: var(--ar-label);
        }

        .attendance-report-page .btn-cancel:hover {
            background: #f3f4f6;
        }

        .attendance-report-page .btn-generate {
            background: var(--ar-primary);
            color: #fff;
        }

        .attendance-report-page .btn-generate:hover:not(:disabled) {
            background: var(--ar-primary-dark);
        }

        .attendance-report-page .btn-generate:disabled {
            opacity: .65;
            cursor: not-allowed;
        }

        @media (max-width: 900px) {
            .attendance-report-page {
                padding: 20px;
            }

            .attendance-report-page .report-form-body {
                padding: 24px 20px;
            }

            .attendance-report-page .report-card-heading,
            .attendance-report-page .form-actions {
                padding-right: 20px;
                padding-left: 20px;
            }
        }

        @media (max-width: 640px) {
            .attendance-report-page {
                padding: 15px;
            }

            .attendance-report-page .report-header {
                align-items: flex-start;
            }

            .attendance-report-page .report-header h1 {
                font-size: 22px;
            }

            .attendance-report-page .header-icon {
                width: 45px;
                height: 45px;
                border-radius: 12px;
                font-size: 20px;
            }

            .attendance-report-page .form-grid {
                grid-template-columns: 1fr;
                gap: 19px;
            }

            .attendance-report-page .form-group.full {
                grid-column: auto;
            }

            .attendance-report-page .form-actions {
                flex-direction: column-reverse;
            }

            .attendance-report-page .form-actions .btn {
                width: 100%;
            }
        }
    </style>

    <div class="attendance-report-page">

        {{-- Page header --}}
        <header class="report-header">
            <div class="header-icon" aria-hidden="true">▤</div>

            <div>
                <h1>Generate Attendance Report</h1>
                <p>Create a detailed attendance report for a class and period.</p>
            </div>
        </header>

        {{-- Messages --}}
        @if (session('success'))
            <div class="alert alert-success" role="status">
                <span aria-hidden="true">✓</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                <span aria-hidden="true">!</span>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <span aria-hidden="true">!</span>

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

        {{-- Report form (submits to AttendanceReportController@store) --}}
        <section class="report-card">

            <div class="report-card-heading">
                <div>
                    <h2>Report Information</h2>
                    <p>Choose the academic year, class, term and date range.</p>
                </div>

                <span class="required-note"><span class="required">*</span> Required fields</span>
            </div>

            <form action="{{ route('admin.attendanceReport.store') }}" method="POST" id="attendanceReportForm" novalidate>
                @csrf

                <div class="report-form-body">
                    <div class="form-grid">

                        {{-- Academic year --}}
                        <div class="form-group">
                            <label for="academic_year_id">Academic Year <span class="required">*</span></label>

                            <select name="academic_year_id" id="academic_year_id"
                                class="input @error('academic_year_id') is-invalid @enderror" required>
                                <option value="">Select academic year</option>

                                @foreach ($academicYears as $academicYear)
                                    <option value="{{ $academicYear->id }}" @selected((string) $selectedYear === (string) $academicYear->id)>
                                        {{ $academicYear->name ?? ($academicYear->academic_year ?? ($academicYear->year ?? 'Academic Year ' . $academicYear->id)) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('academic_year_id')
                                <small class="error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Term --}}
                        <div class="form-group">
                            <label for="term">Term <span class="required">*</span></label>

                            <select name="term" id="term" class="input @error('term') is-invalid @enderror"
                                required>
                                <option value="">Select term</option>

                                @foreach ($terms as $termValue => $termLabel)
                                    <option value="{{ $termValue }}" @selected(old('term') === $termValue)>
                                        {{ $termLabel }}
                                    </option>
                                @endforeach
                            </select>

                            @error('term')
                                <small class="error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Class --}}
                        <div class="form-group">
                            <label for="school_class_id">Class <span class="required">*</span></label>

                            <select name="school_class_id" id="school_class_id"
                                class="input @error('school_class_id') is-invalid @enderror" required>
                                <option value="">Select class</option>

                                @foreach ($schoolClasses as $schoolClass)
                                    <option value="{{ $schoolClass->id }}" @selected((string) old('school_class_id') === (string) $schoolClass->id)>
                                        {{ $schoolClass->class_name }}
                                        @if ($schoolClass->section)
                                            — Section {{ $schoolClass->section }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @error('school_class_id')
                                <small class="error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Section --}}
                        <div class="form-group">
                            <label for="section">Section</label>

                            <select name="section" id="section" class="input @error('section') is-invalid @enderror">
                                <option value="">All sections</option>

                                @foreach ($sections as $section)
                                    <option value="{{ $section }}" @selected((string) old('section') === (string) $section)>
                                        Section {{ $section }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="field-hint">
                                Leave blank to include every section of the selected class.
                            </small>

                            @error('section')
                                <small class="error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Start date --}}
                        <div class="form-group">
                            <label for="start_date">Start Date <span class="required">*</span></label>

                            <input type="date" name="start_date" id="start_date"
                                class="input @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}"
                                max="{{ old('end_date') }}" required>

                            @error('start_date')
                                <small class="error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- End date --}}
                        <div class="form-group">
                            <label for="end_date">End Date <span class="required">*</span></label>

                            <input type="date" name="end_date" id="end_date"
                                class="input @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}"
                                min="{{ old('start_date') }}" required>

                            @error('end_date')
                                <small class="error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Report title --}}
                        <div class="form-group full">
                            <label for="report_title">Report Title <span class="required">*</span></label>

                            <input type="text" name="report_title" id="report_title"
                                class="input @error('report_title') is-invalid @enderror"
                                placeholder="e.g. First Term Attendance Report" value="{{ old('report_title') }}"
                                maxlength="150" required>

                            @error('report_title')
                                <small class="error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Notes --}}
                        <div class="form-group full">
                            <label for="notes">Additional Notes</label>

                            <textarea name="notes" id="notes" class="input @error('notes') is-invalid @enderror" rows="5"
                                placeholder="Enter any additional information about this report...">{{ old('notes') }}</textarea>

                            @error('notes')
                                <small class="error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    {{-- Helpful information --}}
                    <div class="report-tip">
                        <div class="report-tip-icon" aria-hidden="true">i</div>

                        <div>
                            <h3>Before generating your report</h3>
                            <p>
                                Confirm the academic year, term, class and date range. The end date must not be
                                earlier than the start date. The report is calculated from the attendance recorded for
                                the class within these dates each time you open it, so it always reflects the latest
                                records.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="form-actions">
                    <a href="{{ route('admin.attendanceReport.index') }}" class="btn btn-cancel">
                        <span aria-hidden="true">←</span>
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-generate" id="generateReportButton">
                        <span aria-hidden="true">▤</span>
                        Generate Report
                    </button>
                </div>
            </form>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('attendanceReportForm');
            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');
            const submitButton = document.getElementById('generateReportButton');

            function validateDates() {
                endDate.min = startDate.value || '';
                startDate.max = endDate.value || '';

                endDate.setCustomValidity(
                    startDate.value && endDate.value && endDate.value < startDate.value ?
                    'The end date must be on or after the start date.' :
                    ''
                );
            }

            startDate.addEventListener('change', validateDates);
            endDate.addEventListener('change', validateDates);
            validateDates();

            form.addEventListener('submit', function(event) {
                validateDates();

                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.reportValidity();
                    return;
                }

                // Prevent duplicate submissions.
                submitButton.disabled = true;
                submitButton.textContent = 'Generating Report...';
            });
        });
    </script>
@endsection
