@extends($layout)

@section('title', 'Create Examination')

<style>
    .exam-page {
        color: #1f2937;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .page-header h1 {
        font-size: 27px;
        margin-bottom: 6px;
    }

    .page-header p {
        color: #6b7280;
        font-size: 14px;
    }

    .form-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 20px;
    }

    .card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .card-header {
        padding: 18px 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .card-header h3 {
        font-size: 16px;
        margin: 0;
    }

    .card-header p {
        color: #6b7280;
        font-size: 12px;
        margin-top: 5px;
    }

    .card-body {
        padding: 20px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        outline: none;
        background: #fff;
        color: #1f2937;
        font-size: 13px;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .1);
    }

    .help-text {
        color: #6b7280;
        font-size: 12px;
        line-height: 1.5;
    }

    .field-error {
        color: #dc2626;
        font-size: 12px;
    }

    .is-invalid {
        border-color: #dc2626 !important;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #edf0f4;
        font-size: 13px;
    }

    .summary-row:last-child {
        border-bottom: none;
    }

    .summary-row strong {
        text-align: right;
        overflow-wrap: anywhere;
    }

    .summary-number {
        font-size: 25px;
        font-weight: bold;
        color: #4f46e5;
        margin-bottom: 5px;
    }

    .info-box {
        background: #f9fafb;
        padding: 14px;
        border-radius: 7px;
        margin-top: 15px;
    }

    .info-box strong {
        font-size: 13px;
    }

    .info-box p {
        color: #6b7280;
        font-size: 12px;
        margin-top: 5px;
        overflow-wrap: anywhere;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        padding: 11px 17px;
        border-radius: 7px;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
    }

    .btn-primary {
        background: #4f46e5;
        color: white;
    }

    .btn-primary:hover {
        background: #4338ca;
    }

    .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .alert {
        padding: 13px 15px;
        border-radius: 7px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
    }

    @media (max-width: 950px) {
        .form-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .page-header {
            align-items: flex-start;
        }

        .page-header h1 {
            font-size: 22px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .full {
            grid-column: auto;
        }

        .card-body {
            padding: 15px;
        }
    }
</style>

@section('content')
    @php
        $terms = [
            'first_term' => 'First Term',
            'second_term' => 'Second Term',
            'third_term' => 'Third Term',
        ];

        $statuses = [
            'scheduled' => 'Scheduled',
            'ongoing' => 'Ongoing',
            'completed' => 'Completed',
        ];
    @endphp

    <main class="content exam-page">

        <div class="page-header">
            <div>
                <h1>Create Examination</h1>
                <p>Create an examination and set its academic period.</p>
            </div>

            <a href="{{ route($routePrefix . '.exams.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                Please correct the errors below before saving the examination.
            </div>
        @endif

        <form id="examForm" action="{{ route($routePrefix . '.exams.store') }}" method="POST">

            @csrf

            <div class="form-layout">

                <div>
                    {{-- Examination information --}}
                    <section class="card">
                        <div class="card-header">
                            <h3>Examination Information</h3>
                            <p>Enter the basic details of the examination.</p>
                        </div>

                        <div class="card-body">
                            <div class="form-grid">

                                <div class="form-group full">
                                    <label for="name">Examination Name</label>

                                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                                        class="@error('name') is-invalid @enderror"
                                        placeholder="e.g. First Term Examination" maxlength="150" required>

                                    @error('name')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="academic_year_id">Academic Year</label>

                                    <select id="academic_year_id" name="academic_year_id"
                                        class="@error('academic_year_id') is-invalid @enderror" required>
                                        <option value="">Select academic year</option>

                                        @foreach ($academicYears as $academicYear)
                                            <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id') === (string) $academicYear->id)>
                                                {{ $academicYear->name ??
                                                    ($academicYear->academic_year ?? ($academicYear->year ?? 'Academic Year #' . $academicYear->id)) }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('academic_year_id')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="term">Term</label>

                                    <select id="term" name="term" class="@error('term') is-invalid @enderror"
                                        required>
                                        <option value="">Select term</option>

                                        @foreach ($terms as $value => $label)
                                            <option value="{{ $value }}" @selected(old('term') === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('term')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group full">
                                    <label for="status">Examination Status</label>

                                    <select id="status" name="status" class="@error('status') is-invalid @enderror"
                                        required>
                                        @foreach ($statuses as $value => $label)
                                            <option value="{{ $value }}" @selected(old('status', 'scheduled') === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('status')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </section>

                    {{-- Examination dates --}}
                    <section class="card">
                        <div class="card-header">
                            <h3>Examination Schedule</h3>
                            <p>Set the beginning and ending dates.</p>
                        </div>

                        <div class="card-body">
                            <div class="form-grid">

                                <div class="form-group">
                                    <label for="start_date">Start Date</label>

                                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}"
                                        class="@error('start_date') is-invalid @enderror" required>

                                    @error('start_date')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="end_date">End Date</label>

                                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}"
                                        class="@error('end_date') is-invalid @enderror" required>

                                    @error('end_date')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                            <p class="help-text" style="margin-top: 15px;">
                                The end date must be on or after the start date.
                            </p>
                        </div>
                    </section>
                    @include('admin.exams.partials.targets')
                </div>

                {{-- Examination summary --}}
                <aside>
                    <section class="card">
                        <div class="card-header">
                            <h3>Exam Summary</h3>
                            <p>Review the details before saving.</p>
                        </div>

                        <div class="card-body">

                            <div class="summary-number">
                                <span id="summaryDuration">0</span>
                            </div>

                            <p style="color:#6b7280;font-size:12px;">
                                Scheduled calendar days
                            </p>

                            <div class="summary-row">
                                <span>Examination</span>
                                <strong id="summaryName">Not entered</strong>
                            </div>

                            <div class="summary-row">
                                <span>Academic Year</span>
                                <strong id="summaryAcademicYear">Not selected</strong>
                            </div>

                            <div class="summary-row">
                                <span>Term</span>
                                <strong id="summaryTerm">Not selected</strong>
                            </div>

                            <div class="summary-row">
                                <span>Start Date</span>
                                <strong id="summaryStart">Not set</strong>
                            </div>

                            <div class="summary-row">
                                <span>End Date</span>
                                <strong id="summaryEnd">Not set</strong>
                            </div>

                            <div class="summary-row">
                                <span>Status</span>
                                <strong id="summaryStatus">Scheduled</strong>
                            </div>

                            <div class="info-box">
                                <strong>Before saving</strong>
                                <p>
                                    Confirm the examination name, academic year,
                                    term, status, and dates.
                                </p>
                            </div>

                        </div>
                    </section>
                </aside>

            </div>

            <div class="form-actions">
                <a href="{{ route($routePrefix . '.exams.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Save Examination
                </button>
            </div>

        </form>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('examForm');

            const nameInput = document.getElementById('name');
            const academicYear = document.getElementById('academic_year_id');
            const term = document.getElementById('term');
            const status = document.getElementById('status');
            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');

            function selectedText(select) {
                if (!select || !select.value) {
                    return 'Not selected';
                }

                return select.options[select.selectedIndex].text;
            }

            function formatDate(value) {
                if (!value) {
                    return 'Not set';
                }

                const parts = value.split('-');

                if (parts.length !== 3) {
                    return value;
                }

                return `${parts[2]}/${parts[1]}/${parts[0]}`;
            }

            function updateDuration() {
                if (!startDate.value || !endDate.value ||
                    endDate.value < startDate.value) {
                    document.getElementById('summaryDuration').textContent = '0';
                    return;
                }

                const start = new Date(startDate.value + 'T00:00:00Z');
                const end = new Date(endDate.value + 'T00:00:00Z');

                const difference = end.getTime() - start.getTime();

                const days = Math.floor(difference / 86400000) + 1;

                document.getElementById('summaryDuration').textContent = days;
            }

            function updateSummary() {
                document.getElementById('summaryName').textContent =
                    nameInput.value.trim() || 'Not entered';

                document.getElementById('summaryAcademicYear').textContent =
                    academicYear.value ? selectedText(academicYear) : 'Not selected';

                document.getElementById('summaryTerm').textContent =
                    term.value ? selectedText(term) : 'Not selected';

                document.getElementById('summaryStatus').textContent =
                    selectedText(status);

                document.getElementById('summaryStart').textContent =
                    formatDate(startDate.value);

                document.getElementById('summaryEnd').textContent =
                    formatDate(endDate.value);

                updateDuration();
            }

            [
                nameInput,
                academicYear,
                term,
                status,
                startDate,
                endDate
            ].forEach(function(element) {
                element.addEventListener('input', updateSummary);
                element.addEventListener('change', updateSummary);
            });

            function updateDateConstraints() {
                endDate.min = startDate.value || '';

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

                updateSummary();
            }

            startDate.addEventListener('change', updateDateConstraints);
            endDate.addEventListener('change', updateDateConstraints);

            form.addEventListener('submit', function(event) {
                if (
                    startDate.value &&
                    endDate.value &&
                    endDate.value < startDate.value
                ) {
                    event.preventDefault();

                    endDate.setCustomValidity(
                        'The end date cannot be earlier than the start date.'
                    );

                    endDate.reportValidity();
                    endDate.focus();
                }
            });

            updateDateConstraints();
            updateSummary();
        });
    </script>
@endsection
