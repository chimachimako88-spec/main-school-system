@extends($layout)

@section('title', 'Edit Examination')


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

    .field-error {
        color: #dc2626;
        font-size: 12px;
    }

    .is-invalid {
        border-color: #dc2626 !important;
    }

    .help-text {
        color: #6b7280;
        font-size: 12px;
        line-height: 1.5;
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

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: bold;
    }

    .status.ongoing {
        background: #fef3c7;
        color: #92400e;
    }

    .status.completed {
        background: #dcfce7;
        color: #166534;
    }

    .status.cancelled {
        background: #fee2e2;
        color: #991b1b;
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
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 10px;
    }

    .left-actions,
    .right-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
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
        color: #fff;
    }

    .btn-primary:hover {
        background: #4338ca;
    }

    .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .btn-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-danger:hover {
        background: #fecaca;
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

        .form-actions,
        .left-actions,
        .right-actions {
            width: 100%;
        }

        .form-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .btn {
            width: 100%;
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
            'cancelled' => 'Cancelled',
        ];

        $currentTerm = old('term', $exam->term instanceof \BackedEnum ? $exam->term->value : $exam->term);

        $currentStatus = old('status', $exam->status instanceof \BackedEnum ? $exam->status->value : $exam->status);
    @endphp

    <main class="content exam-page">

        <div class="page-header">
            <div>
                <h1>Edit Examination</h1>
                <p>Update the examination details and schedule.</p>
            </div>

            <a href="{{ route($routePrefix . '.exams.index') }}" class="btn btn-secondary">
                Back to Examinations
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                Please correct the errors below before updating the examination.
            </div>
        @endif

        <form id="editExamForm" action="{{ route($routePrefix . '.exams.update', $exam) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="form-layout">

                <div>
                    {{-- Examination information --}}
                    <section class="card">
                        <div class="card-header">
                            <h3>Examination Information</h3>
                            <p>Update the examination's basic information.</p>
                        </div>

                        <div class="card-body">
                            <div class="form-grid">

                                <div class="form-group full">
                                    <label for="name">Examination Name</label>

                                    <input type="text" id="name" name="name"
                                        value="{{ old('name', $exam->name) }}" class="@error('name') is-invalid @enderror"
                                        placeholder="e.g. First Term Examination" maxlength="150" required>

                                    @error('name')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Examination ID</label>

                                    <input type="text" value="{{ $exam->id }}" readonly>

                                    <span class="help-text">
                                        System-generated record ID.
                                    </span>
                                </div>

                                <div class="form-group">
                                    <label for="academic_year_id">Academic Year</label>

                                    <select id="academic_year_id" name="academic_year_id"
                                        class="@error('academic_year_id') is-invalid @enderror" required>
                                        <option value="">Select academic year</option>

                                        @foreach ($academicYears as $academicYear)
                                            <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id', $exam->academic_year_id) === (string) $academicYear->id)>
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
                                            <option value="{{ $value }}" @selected($currentTerm === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('term')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="status">Status</label>

                                    <select id="status" name="status" class="@error('status') is-invalid @enderror"
                                        required>
                                        @foreach ($statuses as $value => $label)
                                            <option value="{{ $value }}" @selected($currentStatus === $value)>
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

                    {{-- Examination schedule --}}
                    <section class="card">
                        <div class="card-header">
                            <h3>Examination Schedule</h3>
                            <p>Update the examination start and end dates.</p>
                        </div>

                        <div class="card-body">
                            <div class="form-grid">

                                <div class="form-group">
                                    <label for="start_date">Start Date</label>

                                    <input type="date" id="start_date" name="start_date"
                                        value="{{ old(
                                            'start_date',
                                            $exam->start_date ? \Illuminate\Support\Carbon::parse($exam->start_date)->format('Y-m-d') : '',
                                        ) }}"
                                        class="@error('start_date') is-invalid @enderror" required>

                                    @error('start_date')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="end_date">End Date</label>

                                    <input type="date" id="end_date" name="end_date"
                                        value="{{ old('end_date', $exam->end_date ? \Illuminate\Support\Carbon::parse($exam->end_date)->format('Y-m-d') : '') }}"
                                        class="@error('end_date') is-invalid @enderror" required>

                                    @error('end_date')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                            <p class="help-text" style="margin-top:15px;">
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
                        </div>

                        <div class="card-body">

                            <div class="summary-row">
                                <span>Record ID</span>
                                <strong>#{{ $exam->id }}</strong>
                            </div>

                            <div class="summary-row">
                                <span>Examination</span>
                                <strong id="summaryName">
                                    {{ old('name', $exam->name) }}
                                </strong>
                            </div>

                            <div class="summary-row">
                                <span>Academic Year</span>
                                <strong id="summaryAcademicYear">
                                    {{ optional($exam->academicYear)->name ??
                                        (optional($exam->academicYear)->academic_year ?? (optional($exam->academicYear)->year ?? 'Not assigned')) }}
                                </strong>
                            </div>

                            <div class="summary-row">
                                <span>Term</span>
                                <strong id="summaryTerm">
                                    {{ $terms[$currentTerm] ?? ($currentTerm ?? 'Not selected') }}
                                </strong>
                            </div>

                            <div class="summary-row">
                                <span>Duration</span>
                                <strong id="summaryDuration">0 days</strong>
                            </div>

                            <div class="summary-row">
                                <span>Status</span>

                                <span class="status {{ $currentStatus }}" id="statusDisplay">
                                    {{ $statuses[$currentStatus] ?? $currentStatus }}
                                </span>
                            </div>

                            <div class="info-box">
                                <strong>Before updating</strong>
                                <p>
                                    Confirm the examination name, academic year,
                                    term, status, and schedule.
                                </p>
                            </div>

                        </div>
                    </section>
                </aside>

            </div>

            <div class="form-actions">
                <div class="left-actions">
                    <button type="button" class="btn btn-danger" id="deleteExamButton">
                        Delete Examination
                    </button>
                </div>

                <div class="right-actions">
                    <a href="{{ route($routePrefix . '.exams.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Update Examination
                    </button>
                </div>
            </div>

        </form>

        {{-- Delete is a separate request, not part of the update form. --}}
        <form id="deleteExamForm" action="{{ route($routePrefix . '.exams.destroy', $exam) }}" method="POST"
            style="display:none;">

            @csrf
            @method('DELETE')
        </form>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editExamForm');

            const nameInput = document.getElementById('name');
            const academicYear = document.getElementById('academic_year_id');
            const term = document.getElementById('term');
            const status = document.getElementById('status');
            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');

            function selectedText(select) {
                if (!select.value) {
                    return 'Not selected';
                }

                return select.options[select.selectedIndex].text;
            }

            function formatDate(value) {
                if (!value) {
                    return null;
                }

                const parts = value.split('-');

                return `${parts[2]}/${parts[1]}/${parts[0]}`;
            }

            function updateSummary() {
                document.getElementById('summaryName').textContent =
                    nameInput.value.trim() || 'Not entered';

                document.getElementById('summaryAcademicYear').textContent =
                    selectedText(academicYear);

                document.getElementById('summaryTerm').textContent =
                    selectedText(term);

                const statusDisplay = document.getElementById('statusDisplay');

                statusDisplay.textContent = selectedText(status);
                statusDisplay.className = 'status ' + status.value;

                let duration = 0;

                if (
                    startDate.value &&
                    endDate.value &&
                    endDate.value >= startDate.value
                ) {
                    const start = new Date(startDate.value + 'T00:00:00Z');
                    const end = new Date(endDate.value + 'T00:00:00Z');

                    duration = Math.floor(
                        (end.getTime() - start.getTime()) / 86400000
                    ) + 1;
                }

                document.getElementById('summaryDuration').textContent =
                    duration + (duration === 1 ? ' day' : ' days');
            }

            function validateDates() {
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

            startDate.addEventListener('change', validateDates);
            endDate.addEventListener('change', validateDates);

            form.addEventListener('submit', function(event) {
                validateDates();

                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.reportValidity();
                }
            });

            document.getElementById('deleteExamButton')
                .addEventListener('click', function() {
                    const confirmed = confirm(
                        'Are you sure you want to delete this examination?'
                    );

                    if (confirmed) {
                        document.getElementById('deleteExamForm').submit();
                    }
                });

            validateDates();
            updateSummary();
        });
    </script>
@endsection
