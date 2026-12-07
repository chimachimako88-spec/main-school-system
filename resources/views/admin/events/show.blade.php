@extends('layouts.admin')

@section('title', 'Event Details')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('admin/event/index.css') }}">

<style>
    .event-details-page {
        font-family: 'Inter', sans-serif;
        color: #1f2937;
    }

    .event-details-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 24px;
    }

    .event-details-page .breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 10px;
        color: #6b7280;
        font-size: 13px;
    }

    .event-details-page .breadcrumb a {
        color: #2563eb;
        text-decoration: none;
    }

    .event-details-page .page-header h1 {
        margin: 0 0 7px;
        color: #111827;
        font-size: 27px;
        font-weight: 800;
    }

    .event-details-page .page-header p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
    }

    .event-details-page .header-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .event-details-page .header-buttons a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 15px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
        color: #374151;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s ease;
    }

    .event-details-page .header-buttons a:hover {
        border-color: #2563eb;
        color: #2563eb;
    }

    .event-details-page .header-buttons .primary-btn {
        border-color: #2563eb;
        background: #2563eb;
        color: #fff;
    }

    .event-details-page .header-buttons .primary-btn:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .event-details-page .event-alert {
        padding: 14px 18px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-size: 14px;
    }

    .event-details-page .event-alert.success {
        color: #166534;
        background: #dcfce7;
    }

    .event-details-page .event-alert.error {
        color: #991b1b;
        background: #fee2e2;
    }

    .event-details-page .event-show-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 290px;
        align-items: start;
        gap: 22px;
    }

    .event-details-page .event-main-card,
    .event-details-page .side-card {
        overflow: hidden;
        border: 1px solid #e5e7eb;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
    }

    .event-details-page .event-cover {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 170px;
        padding: 25px;
        background: linear-gradient(135deg, #eff6ff, #eef2ff);
    }

    .event-details-page .large-event-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 88px;
        height: 88px;
        border-radius: 22px;
        background: #fff;
        color: #2563eb;
        font-size: 36px;
        box-shadow: 0 10px 28px rgba(37, 99, 235, .10);
    }

    .event-details-page .event-main-content {
        padding: 25px;
    }

    .event-details-page .event-title-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        margin-bottom: 18px;
    }

    .event-details-page .event-title-row h2 {
        margin: 10px 0 0;
        color: #111827;
        font-size: 25px;
        font-weight: 800;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .event-details-page .badge,
    .event-details-page .status {
        display: inline-flex;
        align-items: center;
        width: fit-content;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .event-details-page .badge {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .event-details-page .badge.meeting {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .event-details-page .badge.sports {
        background: #ffedd5;
        color: #c2410c;
    }

    .event-details-page .badge.cultural {
        background: #dcfce7;
        color: #15803d;
    }

    .event-details-page .badge.holiday {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .event-details-page .status {
        flex-shrink: 0;
        background: #f3f4f6;
        color: #4b5563;
    }

    .event-details-page .status.upcoming,
    .event-details-page .status.published,
    .event-details-page .status.active {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .event-details-page .status.completed {
        background: #dcfce7;
        color: #166534;
    }

    .event-details-page .status.cancelled {
        background: #fee2e2;
        color: #b91c1c;
    }

    .event-details-page .status.postponed,
    .event-details-page .status.draft {
        background: #fef3c7;
        color: #92400e;
    }

    .event-details-page .event-reference {
        display: inline-block;
        padding: 5px 10px;
        margin-top: 10px;
        border-radius: 6px;
        background: #f3f4f6;
        color: #4b5563;
        font-size: 11px;
        font-weight: 600;
    }

    .event-details-page .event-description {
        margin: 0;
        color: #4b5563;
        font-size: 14px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .event-details-page .event-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        margin: 25px 0;
    }

    .event-details-page .info-item {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 14px;
        border: 1px solid #eef0f3;
        border-radius: 10px;
    }

    .event-details-page .info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        font-size: 16px;
    }

    .event-details-page .info-icon.blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .event-details-page .info-icon.purple {
        background: #f3e8ff;
        color: #9333ea;
    }

    .event-details-page .info-icon.orange {
        background: #ffedd5;
        color: #ea580c;
    }

    .event-details-page .info-icon.green {
        background: #dcfce7;
        color: #16a34a;
    }

    .event-details-page .info-item small {
        display: block;
        margin-bottom: 5px;
        color: #9ca3af;
        font-size: 11px;
        font-weight: 600;
    }

    .event-details-page .info-item strong {
        display: block;
        color: #1f2937;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .event-details-page .description-section {
        padding-top: 22px;
        border-top: 1px solid #eef0f3;
        overflow-wrap: anywhere;
    }

    .event-details-page .description-section h3,
    .event-details-page .side-card h3 {
        margin: 0 0 15px;
        color: #111827;
        font-size: 15px;
        font-weight: 800;
    }

    .event-details-page .event-side {
        display: grid;
        gap: 18px;
    }

    .event-details-page .side-card {
        padding: 20px;
    }

    .event-details-page .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px solid #f1f2f4;
        font-size: 12px;
    }

    .event-details-page .summary-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .event-details-page .summary-item span {
        color: #6b7280;
    }

    .event-details-page .summary-item strong {
        color: #1f2937;
        font-weight: 700;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .event-details-page .summary-item .green-text {
        color: #15803d;
    }

    .event-details-page .side-action {
        display: flex;
        align-items: center;
        gap: 11px;
        width: 100%;
        padding: 12px 10px;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: #374151;
        font: inherit;
        font-size: 13px;
        font-weight: 600;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s ease, color .2s ease;
    }

    .event-details-page .side-action:hover {
        background: #f3f6fb;
        color: #2563eb;
        text-decoration: none;
    }

    .event-details-page .side-action i {
        width: 17px;
        color: #6b7280;
        text-align: center;
    }

    .event-details-page .side-action.delete-event {
        color: #dc2626;
    }

    .event-details-page .side-action.delete-event:hover {
        background: #fef2f2;
        color: #b91c1c;
    }

    .event-details-page .side-action.delete-event i {
        color: inherit;
    }

    .event-details-page .delete-event-form {
        margin: 0;
    }

    @media (max-width: 900px) {
        .event-details-page .event-show-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .event-details-page .event-side {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {

        .event-details-page .page-header,
        .event-details-page .event-title-row {
            flex-direction: column;
        }

        .event-details-page .header-buttons {
            width: 100%;
        }

        .event-details-page .header-buttons a {
            flex: 1;
        }

        .event-details-page .event-main-content {
            padding: 18px;
        }

        .event-details-page .event-info-grid,
        .event-details-page .event-side {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media print {

        .event-details-page .page-header .header-buttons,
        .event-details-page .event-side,
        .event-details-page .breadcrumb {
            display: none !important;
        }

        .event-details-page .main,
        .event-details-page .content {
            margin: 0 !important;
            padding: 0 !important;
        }

        .event-details-page .event-show-grid {
            display: block !important;
        }

        .event-details-page .event-main-card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }

        body {
            background: #fff !important;
        }
    }
</style>


@section('content')

    @php
        use Illuminate\Support\Carbon;
        use Illuminate\Support\Facades\Route;

        // Safely support backed enums and ordinary string values.
        $enumValue = static function ($value): string {
            return $value instanceof \BackedEnum ? (string) $value->value : (string) ($value ?? '');
        };

        $category = strtolower($enumValue($event->category ?? null));
        $status = strtolower($enumValue($event->status ?? null));

        $categoryIcons = [
            'academic' => 'fa-graduation-cap',
            'meeting' => 'fa-users',
            'sports' => 'fa-futbol',
            'cultural' => 'fa-masks-theater',
            'holiday' => 'fa-calendar-days',
        ];

        $categoryIcon = $categoryIcons[$category] ?? 'fa-calendar';

        $eventDate = filled($event->event_date) ? Carbon::parse($event->event_date) : null;

        $startTime = filled($event->start_time) ? Carbon::parse($event->start_time) : null;

        $endTime = filled($event->end_time) ? Carbon::parse($event->end_time) : null;

        $audience = $enumValue($event->audience ?? null);

        // Determine the current role's event listing route.
        $roleValue = auth()->user()?->role ?? 'admin';

        $currentRole = strtolower($enumValue($roleValue));
        $roleIndexRoute = $currentRole . '.events.index';

        $backRoute = Route::has($roleIndexRoute) ? $roleIndexRoute : 'admin.events.index';

        // Only administrators can manage events.
        $canManageEvents = $currentRole === 'admin';

        $editRouteExists = Route::has('admin.events.edit');
        $deleteRouteExists = Route::has('admin.events.destroy');
    @endphp

    <main class="main event-details-page">
        <section class="content">

            {{-- PAGE HEADER --}}
            <div class="page-header">
                <div>
                    <div class="breadcrumb">
                        <a href="{{ route($backRoute) }}">Events</a>
                        <i class="fa-solid fa-chevron-right"></i>
                        <span>Event Details</span>
                    </div>

                    <h1>Event Details</h1>
                    <p>View complete information about this school event.</p>
                </div>

                <div class="header-buttons">
                    @if ($canManageEvents && $editRouteExists)
                        <a href="{{ route('admin.events.edit', $event) }}" class="primary-btn">
                            <i class="fa-solid fa-pen-to-square"></i>
                            Edit Event
                        </a>
                    @endif

                    <a href="{{ route($backRoute) }}">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back to Events
                    </a>
                </div>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="event-alert success" role="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if (session('error'))
                <div class="event-alert error" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif

            <div class="event-show-grid">

                {{-- MAIN EVENT CARD --}}
                <article class="event-main-card">

                    <div class="event-cover">
                        <div class="large-event-icon">
                            <i class="fa-solid {{ $categoryIcon }}"></i>
                        </div>
                    </div>

                    <div class="event-main-content">

                        {{-- TITLE AND STATUS --}}
                        <div class="event-title-row">
                            <div>
                                <span class="badge {{ $category ?: 'general' }}">
                                    {{ $category !== '' ? ucfirst($category) : 'Event' }}
                                </span>

                                <h2>{{ $event->title }}</h2>

                                <span class="event-reference">
                                    Event ID: {{ $event->event_id ?? $event->id }}
                                </span>
                            </div>

                            <span class="status {{ $status ?: 'unknown' }}">
                                {{ $status !== '' ? ucfirst(str_replace('_', ' ', $status)) : 'Not specified' }}
                            </span>
                        </div>

                        {{-- SHORT DESCRIPTION --}}
                        <p class="event-description">
                            {{ $event->description ?: 'No description has been provided for this event.' }}
                        </p>

                        {{-- EVENT INFORMATION --}}
                        <div class="event-info-grid">

                            <div class="info-item">
                                <div class="info-icon blue">
                                    <i class="fa-regular fa-calendar-days"></i>
                                </div>

                                <div>
                                    <small>Event Date</small>
                                    <strong>{{ $eventDate?->format('F d, Y') ?? 'Not specified' }}</strong>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon purple">
                                    <i class="fa-regular fa-clock"></i>
                                </div>

                                <div>
                                    <small>Time</small>
                                    <strong>
                                        {{ $startTime?->format('g:i A') ?? 'Not specified' }}

                                        @if ($endTime)
                                            - {{ $endTime->format('g:i A') }}
                                        @endif
                                    </strong>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon orange">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>

                                <div>
                                    <small>Location</small>
                                    <strong>{{ $event->location ?: 'Not specified' }}</strong>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon green">
                                    <i class="fa-solid fa-user-tie"></i>
                                </div>

                                <div>
                                    <small>Organizer</small>
                                    <strong>{{ $event->organizer ?: 'Not specified' }}</strong>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon blue">
                                    <i class="fa-solid fa-people-group"></i>
                                </div>

                                <div>
                                    <small>Target Audience</small>
                                    <strong>
                                        {{ $audience !== '' ? ucfirst(str_replace('_', ' ', $audience)) : 'Not specified' }}
                                    </strong>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon purple">
                                    <i class="fa-solid fa-hashtag"></i>
                                </div>

                                <div>
                                    <small>Event ID</small>
                                    <strong>{{ $event->event_id ?? $event->id }}</strong>
                                </div>
                            </div>

                        </div>

                        {{-- FULL DESCRIPTION --}}
                        <div class="description-section">
                            <h3>About This Event</h3>

                            @if (filled($event->description))
                                <p class="event-description">{{ $event->description }}</p>
                            @else
                                <p class="event-description">
                                    No additional information is available for this event.
                                </p>
                            @endif
                        </div>

                    </div>
                </article>

                {{-- RIGHT SIDEBAR --}}
                <aside class="event-side">

                    {{-- EVENT SUMMARY --}}
                    <div class="side-card">
                        <h3>Event Summary</h3>

                        <div class="summary-item">
                            <span>Created By</span>
                            <strong>{{ $event->created_by_name ?? 'Not recorded' }}</strong>
                        </div>

                        <div class="summary-item">
                            <span>Created Date</span>
                            <strong>
                                {{ $event->created_at?->format('d M Y') ?? 'Not available' }}
                            </strong>
                        </div>

                        <div class="summary-item">
                            <span>Last Updated</span>
                            <strong>
                                {{ $event->updated_at?->format('d M Y') ?? 'Not available' }}
                            </strong>
                        </div>

                        <div class="summary-item">
                            <span>Status</span>
                            <strong class="{{ $status === 'completed' ? 'green-text' : '' }}">
                                {{ $status !== '' ? ucfirst(str_replace('_', ' ', $status)) : 'Not specified' }}
                            </strong>
                        </div>

                        <div class="summary-item">
                            <span>Category</span>
                            <strong>{{ $category !== '' ? ucfirst($category) : 'Not specified' }}</strong>
                        </div>
                    </div>

                    {{-- ACTIONS --}}
                    <div class="side-card">
                        <h3>Actions</h3>

                        @if ($canManageEvents && $editRouteExists)
                            <a href="{{ route('admin.events.edit', $event) }}" class="side-action">
                                <i class="fa-solid fa-pen-to-square"></i>
                                Edit Event
                            </a>
                        @endif

                        @if ($canManageEvents && $deleteRouteExists)
                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                                class="delete-event-form"
                                onsubmit="return confirm('Are you sure you want to delete this event? This action cannot be undone.');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="side-action delete-event">
                                    <i class="fa-solid fa-trash-can"></i>
                                    Delete Event
                                </button>
                            </form>
                        @endif

                        <button type="button" class="side-action" onclick="window.print()">
                            <i class="fa-solid fa-print"></i>
                            Print Details
                        </button>
                    </div>

                </aside>
            </div>
        </section>
    </main>
@endsection
