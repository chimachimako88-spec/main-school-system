@extends('layouts.admin')

@section('title', 'Create Event')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

<style>
    :root {
        --event-primary: #2563eb;
        --event-primary-dark: #1d4ed8;
        --event-bg: #f5f7fb;
        --event-white: #ffffff;
        --event-text: #1f2937;
        --event-muted: #6b7280;
        --event-border: #e5e7eb;
    }

    .create-event-page,
    .create-event-page * {
        box-sizing: border-box;
    }

    .create-event-page {
        width: 100%;
        min-width: 0;
        padding: 26px;
        background: var(--event-bg);
        color: var(--event-text);
        font-family: 'Inter', sans-serif;
    }

    .create-event-page a {
        text-decoration: none;
    }

    .create-event-page input,
    .create-event-page select,
    .create-event-page textarea,
    .create-event-page button {
        font: inherit;
    }

    /* Page header */

    .create-event-page .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 25px;
    }

    .create-event-page .breadcrumb {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
        color: var(--event-muted);
        font-size: 12px;
        font-weight: 500;
    }

    .create-event-page .breadcrumb .material-icons-outlined {
        font-size: 16px;
    }

    .create-event-page .breadcrumb .current {
        color: var(--event-primary);
        font-weight: 600;
    }

    .create-event-page .page-header h1 {
        margin: 0 0 8px;
        color: var(--event-text);
        font-size: clamp(24px, 3vw, 30px);
        font-weight: 800;
        letter-spacing: -.8px;
    }

    .create-event-page .page-header p {
        margin: 0;
        color: var(--event-muted);
        font-size: 13px;
        line-height: 1.7;
    }

    /* Alerts */

    .create-event-page .alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.7;
    }

    .create-event-page .alert>.material-icons-outlined {
        margin-top: 1px;
        font-size: 20px;
    }

    .create-event-page .alert-success {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .create-event-page .alert-danger {
        color: #991b1b;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .create-event-page .alert ul {
        padding-left: 20px;
        margin: 7px 0 0;
    }

    .create-event-page .alert li {
        margin-bottom: 3px;
    }

    /* Form card */

    .create-event-page .form-card {
        overflow: hidden;
        background: var(--event-white);
        border: 1px solid var(--event-border);
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .045);
    }

    .create-event-page .card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 23px 26px;
        border-bottom: 1px solid var(--event-border);
    }

    .create-event-page .card-header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        color: var(--event-primary);
        background: #eff6ff;
        border-radius: 12px;
    }

    .create-event-page .card-header-icon .material-icons-outlined {
        font-size: 24px;
    }

    .create-event-page .card-header h2 {
        margin: 0 0 6px;
        color: var(--event-text);
        font-size: 16px;
        font-weight: 700;
    }

    .create-event-page .card-header p {
        margin: 0;
        color: var(--event-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .create-event-page .required-note {
        margin-left: auto;
        color: var(--event-muted);
        font-size: 11px;
        white-space: nowrap;
    }

    .create-event-page .required-note span,
    .create-event-page .form-group label>span {
        color: #dc2626;
    }

    /* Form layout */

    .create-event-page #createEventForm {
        padding: 27px 26px 0;
    }

    .create-event-page .form-section {
        margin-bottom: 27px;
    }

    .create-event-page .form-section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 13px;
        margin-bottom: 21px;
        border-bottom: 1px solid #f1f5f9;
    }

    .create-event-page .form-section-heading .material-icons-outlined {
        color: var(--event-primary);
        font-size: 20px;
    }

    .create-event-page .form-section-heading h3 {
        margin: 0;
        color: #374151;
        font-size: 13px;
        font-weight: 700;
    }

    .create-event-page .form-section-heading p {
        margin: 4px 0 0;
        color: #9ca3af;
        font-size: 11px;
        line-height: 1.6;
    }

    .create-event-page .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 21px 23px;
    }

    .create-event-page .form-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .create-event-page .form-group.full {
        grid-column: 1 / -1;
    }

    .create-event-page .form-group label {
        display: block;
        margin-bottom: 9px;
        color: #374151;
        font-size: 12px;
        font-weight: 600;
    }

    .create-event-page .form-group input,
    .create-event-page .form-group select,
    .create-event-page .form-group textarea {
        display: block;
        width: 100%;
        min-width: 0;
        padding: 12px 13px;
        color: #1f2937;
        background: #fff;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        outline: none;
        font-size: 12px;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .create-event-page .form-group input,
    .create-event-page .form-group select {
        min-height: 44px;
    }

    .create-event-page .form-group select {
        cursor: pointer;
    }

    .create-event-page .form-group textarea {
        min-height: 135px;
        resize: vertical;
        line-height: 1.7;
    }

    .create-event-page .form-group input::placeholder,
    .create-event-page .form-group textarea::placeholder {
        color: #9ca3af;
    }

    .create-event-page .form-group input:focus,
    .create-event-page .form-group select:focus,
    .create-event-page .form-group textarea:focus {
        border-color: var(--event-primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .create-event-page .form-group input:hover,
    .create-event-page .form-group select:hover,
    .create-event-page .form-group textarea:hover {
        border-color: #9ca3af;
    }

    .create-event-page .form-group .is-invalid {
        border-color: #dc2626;
        background: #fffafa;
    }

    .create-event-page .form-group .is-invalid:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, .09);
    }

    .create-event-page .error-message {
        display: block;
        margin-top: 7px;
        color: #dc2626;
        font-size: 11px;
        line-height: 1.6;
    }

    .create-event-page .field-hint {
        display: block;
        margin-top: 7px;
        color: #9ca3af;
        font-size: 11px;
        line-height: 1.6;
    }

    /* Form footer */

    .create-event-page .form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 11px;
        padding: 20px 26px;
        margin: 0 -26px;
        border-top: 1px solid var(--event-border);
        background: #fafbfc;
    }

    .create-event-page .cancel-btn,
    .create-event-page .primary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 0 17px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s, border-color .2s, transform .2s;
    }

    .create-event-page .cancel-btn {
        color: #4b5563;
        background: #fff;
        border: 1px solid #d1d5db;
    }

    .create-event-page .cancel-btn:hover {
        background: #f3f4f6;
        border-color: #9ca3af;
    }

    .create-event-page .primary-btn {
        color: #fff;
        background: var(--event-primary);
        border: 1px solid var(--event-primary);
        box-shadow: 0 4px 10px rgba(37, 99, 235, .13);
    }

    .create-event-page .primary-btn:hover {
        background: var(--event-primary-dark);
        border-color: var(--event-primary-dark);
        transform: translateY(-1px);
    }

    .create-event-page .primary-btn .material-icons-outlined {
        font-size: 18px;
    }

    /* Responsive */

    @media (max-width: 900px) {
        .create-event-page {
            padding: 21px;
        }

        .create-event-page .card-header {
            padding: 21px;
        }

        .create-event-page #createEventForm {
            padding: 23px 21px 0;
        }

        .create-event-page .form-actions {
            padding: 18px 21px;
            margin: 0 -21px;
        }
    }

    @media (max-width: 600px) {
        .create-event-page {
            padding: 16px 12px;
        }

        .create-event-page .page-header {
            margin-bottom: 19px;
        }

        .create-event-page .page-header h1 {
            font-size: 25px;
        }

        .create-event-page .card-header {
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            padding: 18px 16px;
        }

        .create-event-page .card-header-icon {
            flex-basis: 40px;
            width: 40px;
            height: 40px;
        }

        .create-event-page .required-note {
            width: 100%;
            margin-left: 0;
        }

        .create-event-page #createEventForm {
            padding: 21px 16px 0;
        }

        .create-event-page .form-grid {
            grid-template-columns: 1fr;
            gap: 19px;
        }

        .create-event-page .form-group.full {
            grid-column: auto;
        }

        .create-event-page .form-section {
            margin-bottom: 23px;
        }

        .create-event-page .form-actions {
            align-items: stretch;
            flex-direction: column-reverse;
            padding: 17px 16px;
            margin: 0 -16px;
        }

        .create-event-page .cancel-btn,
        .create-event-page .primary-btn {
            width: 100%;
            min-height: 45px;
        }
    }
</style>

@section('content')

    <main class="main create-event-page">
        <section class="content">

            {{-- PAGE HEADER --}}
            <div class="page-header">
                <div>
                    <div class="breadcrumb">
                        <a href="{{ route('admin.events.index') }}" style="color: inherit;">
                            Events
                        </a>

                        <span class="material-icons-outlined">chevron_right</span>

                        <span class="current">Create Event</span>
                    </div>

                    <h1>Create Event</h1>
                    <p>Create and schedule a new school event or activity.</p>
                </div>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <span class="material-icons-outlined">check_circle</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            {{-- GENERAL VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <span class="material-icons-outlined">error</span>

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
            <div class="form-card">

                <div class="card-header">
                    <div class="card-header-icon">
                        <span class="material-icons-outlined">event</span>
                    </div>

                    <div>
                        <h2>Event Information</h2>
                        <p>Provide the event schedule, location and other relevant details.</p>
                    </div>

                    <div class="required-note">
                        <span>*</span> Required fields
                    </div>
                </div>

                <form id="createEventForm" action="{{ route('admin.events.store') }}" method="POST">
                    @csrf

                    {{-- BASIC INFORMATION --}}
                    <div class="form-section">
                        <div class="form-section-heading">
                            <span class="material-icons-outlined">edit_note</span>
                            <div>
                                <h3>Basic Information</h3>
                                <p>Enter the event name and category.</p>
                            </div>
                        </div>

                        <div class="form-grid">

                            {{-- EVENT TITLE --}}
                            <div class="form-group full">
                                <label for="title">
                                    Event Title <span>*</span>
                                </label>

                                <input type="text" id="title" name="title" value="{{ old('title') }}"
                                    placeholder="e.g. Annual Inter-House Sports Competition" maxlength="255" required
                                    autocomplete="off" class="@error('title') is-invalid @enderror">

                                @error('title')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- CATEGORY --}}
                            <div class="form-group">
                                <label for="category">
                                    Category <span>*</span>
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
                                        <option value="{{ $value }}" @selected(old('category') === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('category')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- ORGANIZER --}}
                            <div class="form-group">
                                <label for="organizer">Organizer</label>

                                <input type="text" id="organizer" name="organizer" value="{{ old('organizer') }}"
                                    placeholder="Enter event organizer" maxlength="255"
                                    class="@error('organizer') is-invalid @enderror">

                                @error('organizer')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- DESCRIPTION --}}
                            <div class="form-group full">
                                <label for="description">Description</label>

                                <textarea id="description" name="description" rows="5"
                                    placeholder="Describe the purpose, activities or important information about this event..."
                                    class="@error('description') is-invalid @enderror">{{ old('description') }}</textarea>

                                <small class="field-hint">
                                    Add details to help attendees understand the event.
                                </small>

                                @error('description')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- DATE AND LOCATION --}}
                    <div class="form-section">
                        <div class="form-section-heading">
                            <span class="material-icons-outlined">calendar_month</span>
                            <div>
                                <h3>Schedule and Location</h3>
                                <p>Specify when and where the event will take place.</p>
                            </div>
                        </div>

                        <div class="form-grid">

                            {{-- EVENT DATE --}}
                            <div class="form-group">
                                <label for="event_date">
                                    Event Date <span>*</span>
                                </label>

                                <input type="date" id="event_date" name="event_date" value="{{ old('event_date') }}"
                                    required class="@error('event_date') is-invalid @enderror">

                                @error('event_date')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- LOCATION --}}
                            <div class="form-group">
                                <label for="location">
                                    Location <span>*</span>
                                </label>

                                <input type="text" id="location" name="location" value="{{ old('location') }}"
                                    placeholder="e.g. School Hall" maxlength="255" required
                                    class="@error('location') is-invalid @enderror">

                                @error('location')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- START TIME --}}
                            <div class="form-group">
                                <label for="start_time">
                                    Start Time <span>*</span>
                                </label>

                                <input type="time" id="start_time" name="start_time" value="{{ old('start_time') }}"
                                    required class="@error('start_time') is-invalid @enderror">

                                @error('start_time')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- END TIME --}}
                            <div class="form-group">
                                <label for="end_time">End Time</label>

                                <input type="time" id="end_time" name="end_time" value="{{ old('end_time') }}"
                                    class="@error('end_time') is-invalid @enderror">

                                <small class="field-hint">
                                    Optional. Must be later than the start time if provided.
                                </small>

                                @error('end_time')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- AUDIENCE AND STATUS --}}
                    <div class="form-section">
                        <div class="form-section-heading">
                            <span class="material-icons-outlined">groups</span>
                            <div>
                                <h3>Audience and Status</h3>
                                <p>Choose who the event is intended for and its current status.</p>
                            </div>
                        </div>

                        <div class="form-grid">

                            {{-- TARGET AUDIENCE --}}
                            <div class="form-group">
                                <label for="audience">Target Audience</label>

                                <select id="audience" name="audience" class="@error('audience') is-invalid @enderror">
                                    <option value="all" @selected(old('audience', 'all') === 'all')>
                                        Everyone
                                    </option>

                                    <option value="student" @selected(old('audience') === 'student')>
                                        Students
                                    </option>

                                    <option value="teacher" @selected(old('audience') === 'teacher')>
                                        Teachers
                                    </option>

                                    <option value="parent" @selected(old('audience') === 'parent')>
                                        Parents
                                    </option>

                                    <option value="staff" @selected(old('audience') === 'staff')>
                                        Staff
                                    </option>
                                </select>

                                @error('audience')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- STATUS --}}
                            <div class="form-group">
                                <label for="status">Event Status</label>

                                <select id="status" name="status" class="@error('status') is-invalid @enderror">
                                    <option value="upcoming" @selected(old('status', 'upcoming') === 'upcoming')>
                                        Upcoming
                                    </option>

                                    <option value="completed" @selected(old('status') === 'completed')>
                                        Completed
                                    </option>
                                </select>

                                @error('status')
                                    <small class="error-message">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- FORM ACTIONS --}}
                    <div class="form-actions">
                        <a href="{{ route('admin.events.index') }}" class="cancel-btn">
                            Cancel
                        </a>

                        <button type="submit" class="primary-btn">
                            <span class="material-icons-outlined">save</span>
                            Create Event
                        </button>
                    </div>
                </form>
            </div>

        </section>
    </main>

@endsection
