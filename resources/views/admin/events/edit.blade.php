@extends('layouts.admin')

@section('title', 'Edit Event')


<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

<style>
    .event-page {
        width: 100%;
        min-width: 0;
        min-height: 100%;
        padding: 30px;
        color: #111827;
        background: #f5f7fb;
        font-family: 'Inter', sans-serif;
    }

    .event-page *,
    .event-page *::before,
    .event-page *::after {
        box-sizing: border-box;
    }

    .event-container {
        width: 100%;
        max-width: 1250px;
        margin: 0 auto;
    }

    .event-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 25px;
    }

    .event-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 12px;
        color: #6b7280;
        font-size: 12px;
    }

    .event-breadcrumb a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
    }

    .event-breadcrumb a:hover {
        text-decoration: underline;
    }

    .event-breadcrumb .material-icons-outlined {
        font-size: 17px;
    }

    .event-page-header h1 {
        margin: 0 0 8px;
        font-size: clamp(25px, 3vw, 31px);
        font-weight: 700;
        letter-spacing: -0.8px;
    }

    .event-page-header p {
        margin: 0;
        color: #6b7280;
        font-size: 13px;
        line-height: 1.7;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 15px;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        background: #fff;
        color: #374151;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .back-btn:hover {
        color: #2563eb;
        border-color: #93c5fd;
        background: #eff6ff;
    }

    .back-btn .material-icons-outlined {
        font-size: 18px;
    }

    .event-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 20px;
        padding: 15px 17px;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 12px;
        line-height: 1.7;
    }

    .event-alert>.material-icons-outlined {
        flex-shrink: 0;
        font-size: 21px;
    }

    .alert-success {
        color: #166534;
        border-color: #bbf7d0;
        background: #f0fdf4;
    }

    .alert-danger {
        color: #991b1b;
        border-color: #fecaca;
        background: #fef2f2;
    }

    .event-alert ul {
        margin: 7px 0 0;
        padding-left: 18px;
    }

    .event-summary {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        padding: 20px 23px;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .045);
    }

    .summary-icon {
        display: grid;
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 12px;
        color: #2563eb;
        background: #eff6ff;
    }

    .summary-icon .material-icons-outlined {
        font-size: 27px;
    }

    .summary-details {
        min-width: 0;
        flex: 1;
    }

    .summary-label {
        display: block;
        margin-bottom: 5px;
        color: #6b7280;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .7px;
    }

    .summary-details h2 {
        overflow-wrap: anywhere;
        margin: 0 0 6px;
        font-size: 16px;
        font-weight: 700;
    }

    .summary-details p {
        margin: 0;
        color: #6b7280;
        font-size: 11px;
    }

    .summary-details strong {
        color: #374151;
    }

    .event-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-upcoming {
        color: #1d4ed8;
        background: #dbeafe;
    }

    .status-completed {
        color: #166534;
        background: #dcfce7;
    }

    .event-form-card {
        overflow: hidden;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .045);
    }

    .event-card-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 23px 27px;
        border-bottom: 1px solid #e5e7eb;
    }

    .card-heading-icon {
        display: grid;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 11px;
        color: #2563eb;
        background: #eff6ff;
    }

    .card-heading-icon .material-icons-outlined {
        font-size: 22px;
    }

    .event-card-header h2 {
        margin: 0 0 6px;
        font-size: 15px;
        font-weight: 700;
    }

    .event-card-header p {
        margin: 0;
        color: #6b7280;
        font-size: 11px;
    }

    .required-mark {
        color: #dc2626;
    }

    .form-section {
        padding: 26px 27px 29px;
        border-bottom: 1px solid #e5e7eb;
    }

    .section-heading {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 23px;
    }

    .section-heading>.material-icons-outlined {
        margin-top: 1px;
        color: #2563eb;
        font-size: 21px;
    }

    .section-heading h3 {
        margin: 0 0 5px;
        font-size: 13px;
        font-weight: 700;
    }

    .section-heading p {
        margin: 0;
        color: #6b7280;
        font-size: 11px;
        line-height: 1.6;
    }

    .event-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 21px 23px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        margin-bottom: 9px;
        color: #374151;
        font-size: 11px;
        font-weight: 600;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        min-width: 0;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #111827;
        font-family: inherit;
        font-size: 12px;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-group input,
    .form-group select {
        height: 43px;
        padding: 0 12px;
    }

    .form-group textarea {
        min-height: 125px;
        padding: 12px;
        line-height: 1.7;
        resize: vertical;
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: #9ca3af;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .form-group .is-invalid {
        border-color: #dc2626;
        background: #fffafa;
    }

    .error-message {
        display: block;
        margin-top: 7px;
        color: #dc2626;
        font-size: 10px;
        line-height: 1.6;
    }

    .field-hint {
        margin-top: 7px;
        color: #6b7280;
        font-size: 10px;
        line-height: 1.5;
    }

    .event-form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 11px;
        padding: 20px 27px;
        background: #fcfcfd;
    }

    .event-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 0 18px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s, border-color .2s, transform .2s;
    }

    .event-btn .material-icons-outlined {
        font-size: 18px;
    }

    .btn-cancel {
        border-color: #d1d5db;
        background: #fff;
        color: #374151;
    }

    .btn-cancel:hover {
        border-color: #9ca3af;
        background: #f9fafb;
    }

    .btn-save {
        background: #2563eb;
        color: #fff;
    }

    .btn-save:hover {
        background: #1d4ed8;
    }

    .btn-save:disabled {
        cursor: not-allowed;
        opacity: .7;
    }

    .event-footer-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin: 19px 0 0;
        color: #9ca3af;
        font-size: 10px;
        text-align: center;
    }

    .event-footer-note .material-icons-outlined {
        font-size: 15px;
    }

    @media (max-width: 900px) {
        .event-page {
            padding: 24px 18px;
        }

        .event-card-header,
        .form-section {
            padding-right: 22px;
            padding-left: 22px;
        }

        .event-form-actions {
            padding-right: 22px;
            padding-left: 22px;
        }
    }

    @media (max-width: 600px) {
        .event-page {
            padding: 20px 12px;
        }

        .event-page-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
        }

        .back-btn {
            width: 100%;
        }

        .event-summary {
            align-items: flex-start;
            flex-wrap: wrap;
            padding: 16px;
        }

        .summary-details {
            width: calc(100% - 70px);
            flex: initial;
        }

        .event-status {
            margin-left: 67px;
        }

        .event-card-header {
            padding: 19px 16px;
        }

        .form-section {
            padding: 23px 16px;
        }

        .event-form-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 19px;
        }

        .full-width {
            grid-column: auto;
        }

        .event-form-actions {
            flex-direction: column-reverse;
            padding: 17px 16px;
        }

        .event-form-actions .event-btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .event-page *,
        .event-page *::before,
        .event-page *::after {
            transition: none !important;
        }
    }
</style>


@section('content')

    <main class="event-page">
        <div class="event-container">

            {{-- PAGE HEADER --}}
            <header class="event-page-header">
                <div>
                    <nav class="event-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('admin.events.index') }}">Events</a>
                        <span class="material-icons-outlined">chevron_right</span>
                        <span>Edit Event</span>
                    </nav>

                    <h1>Edit Event</h1>
                    <p>Update the schedule, location, and other event information.</p>
                </div>

                <a href="{{ route('admin.events.show', $event) }}" class="back-btn">
                    <span class="material-icons-outlined">arrow_back</span>
                    Back to Details
                </a>
            </header>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="event-alert alert-success" role="alert">
                    <span class="material-icons-outlined">check_circle</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="event-alert alert-danger" role="alert">
                    <span class="material-icons-outlined">error_outline</span>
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

            {{-- EVENT SUMMARY --}}
            <section class="event-summary">
                <div class="summary-icon">
                    <span class="material-icons-outlined">event</span>
                </div>

                <div class="summary-details">
                    <span class="summary-label">Currently editing</span>
                    <h2>{{ $event->title }}</h2>
                    <p>
                        Event ID: <strong>{{ $event->event_id }}</strong>
                    </p>
                </div>

                <span class="event-status status-{{ strtolower($event->status->value) }}">
                    {{ ucfirst($event->status->value) }}
                </span>
            </section>

            {{-- EDIT FORM --}}
            <section class="event-form-card">

                <div class="event-card-header">
                    <div class="card-heading-icon">
                        <span class="material-icons-outlined">edit_calendar</span>
                    </div>

                    <div>
                        <h2>Event Information</h2>
                        <p>Fields marked with <span class="required-mark">*</span> are required.</p>
                    </div>
                </div>

                <form id="editEventForm" action="{{ route('admin.events.update', $event) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- BASIC INFORMATION --}}
                    <div class="form-section">
                        <div class="section-heading">
                            <span class="material-icons-outlined">info</span>
                            <div>
                                <h3>Basic Information</h3>
                                <p>Enter the event name and category.</p>
                            </div>
                        </div>

                        <div class="event-form-grid">

                            <div class="form-group full-width">
                                <label for="title">
                                    Event Title <span class="required-mark">*</span>
                                </label>

                                <input type="text" id="title" name="title"
                                    value="{{ old('title', $event->title) }}" placeholder="e.g. Annual School Open Day"
                                    maxlength="255" required class="@error('title') is-invalid @enderror">

                                @error('title')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="category">
                                    Category <span class="required-mark">*</span>
                                </label>

                                <select id="category" name="category" required
                                    class="@error('category') is-invalid @enderror">
                                    <option value="">Select category</option>

                                    @foreach ([
            'academic' => 'Academic',
            'meeting' => 'Meeting',
            'sports' => 'Sports',
            'cultural' => 'Cultural',
            'holiday' => 'Holiday',
        ] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('category', $event->category) === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('category')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="organizer">Organizer</label>

                                <input type="text" id="organizer" name="organizer"
                                    value="{{ old('organizer', $event->organizer) }}" placeholder="Enter organizer name"
                                    maxlength="255" class="@error('organizer') is-invalid @enderror">

                                @error('organizer')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group full-width">
                                <label for="description">Description</label>

                                <textarea id="description" name="description" rows="5"
                                    placeholder="Describe the purpose and activities of this event..."
                                    class="@error('description') is-invalid @enderror">{{ old('description', $event->description) }}</textarea>

                                @error('description')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- DATE AND TIME --}}
                    <div class="form-section">
                        <div class="section-heading">
                            <span class="material-icons-outlined">schedule</span>
                            <div>
                                <h3>Date and Time</h3>
                                <p>Set when the event will take place.</p>
                            </div>
                        </div>

                        <div class="event-form-grid">

                            <div class="form-group">
                                <label for="event_date">
                                    Event Date <span class="required-mark">*</span>
                                </label>

                                <input type="date" id="event_date" name="event_date"
                                    value="{{ old('event_date', $event->event_date?->format('Y-m-d') ?? $event->event_date) }}"
                                    required class="@error('event_date') is-invalid @enderror">

                                @error('event_date')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="start_time">
                                    Start Time <span class="required-mark">*</span>
                                </label>

                                <input type="time" id="start_time" name="start_time"
                                    value="{{ old('start_time', $event->start_time ? substr((string) $event->start_time, 0, 5) : '') }}"
                                    required class="@error('start_time') is-invalid @enderror">

                                @error('start_time')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="end_time">End Time</label>

                                <input type="time" id="end_time" name="end_time"
                                    value="{{ old('end_time', $event->end_time ? substr((string) $event->end_time, 0, 5) : '') }}"
                                    class="@error('end_time') is-invalid @enderror">

                                @error('end_time')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror

                                <small id="timeHelp" class="field-hint">
                                    The end time must be later than the start time.
                                </small>
                            </div>

                            <div class="form-group">
                                <label for="location">
                                    Location <span class="required-mark">*</span>
                                </label>

                                <input type="text" id="location" name="location"
                                    value="{{ old('location', $event->location) }}" placeholder="e.g. School Hall"
                                    maxlength="255" required class="@error('location') is-invalid @enderror">

                                @error('location')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- AUDIENCE AND STATUS --}}
                    <div class="form-section">
                        <div class="section-heading">
                            <span class="material-icons-outlined">groups</span>
                            <div>
                                <h3>Audience and Status</h3>
                                <p>Choose the intended audience and current event status.</p>
                            </div>
                        </div>

                        <div class="event-form-grid">

                            <div class="form-group">
                                <label for="audience">Target Audience</label>

                                <select id="audience" name="audience" class="@error('audience') is-invalid @enderror">
                                    @foreach ([
            'everyone' => 'Everyone',
            'students' => 'Students',
            'teachers' => 'Teachers',
            'parents' => 'Parents',
            'staff' => 'Staff',
        ] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('audience', $event->audience ?? 'everyone') === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('audience')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">Event Status</label>

                                <select id="status" name="status" class="@error('status') is-invalid @enderror">
                                    @foreach ([
            'upcoming' => 'Upcoming',
            'completed' => 'Completed',
        ] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', $event->status) === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('status')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- FORM ACTIONS --}}
                    <div class="event-form-actions">
                        <a href="{{ route('admin.events.show', $event) }}" class="event-btn btn-cancel">
                            Cancel
                        </a>

                        <button type="submit" class="event-btn btn-save" id="saveEventBtn">
                            <span class="material-icons-outlined">save</span>
                            <span>Save Changes</span>
                        </button>
                    </div>

                </form>
            </section>

            <p class="event-footer-note">
                <span class="material-icons-outlined">lock</span>
                Your changes will be saved to the school event records.
            </p>

        </div>
    </main>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editEventForm');

            if (!form) {
                return;
            }

            const startTime = document.getElementById('start_time');
            const endTime = document.getElementById('end_time');
            const timeHelp = document.getElementById('timeHelp');
            const saveButton = document.getElementById('saveEventBtn');

            function validateEventTime() {
                if (!startTime || !endTime) {
                    return true;
                }

                endTime.setCustomValidity('');

                if (
                    startTime.value &&
                    endTime.value &&
                    endTime.value <= startTime.value
                ) {
                    endTime.setCustomValidity(
                        'End time must be later than start time.'
                    );

                    if (timeHelp) {
                        timeHelp.textContent =
                            'End time must be later than start time.';
                        timeHelp.style.color = '#dc2626';
                    }

                    return false;
                }

                if (timeHelp) {
                    timeHelp.textContent =
                        'The end time must be later than the start time.';
                    timeHelp.style.color = '';
                }

                return true;
            }

            startTime?.addEventListener('change', validateEventTime);
            endTime?.addEventListener('change', validateEventTime);

            form.addEventListener('submit', function(event) {
                if (!validateEventTime()) {
                    event.preventDefault();
                    endTime.reportValidity();
                    return;
                }

                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.reportValidity();
                    return;
                }

                if (saveButton) {
                    saveButton.disabled = true;

                    const label = saveButton.querySelector('span:last-child');

                    if (label) {
                        label.textContent = 'Saving Changes...';
                    }
                }
            });
        });
    </script>
@endpush
