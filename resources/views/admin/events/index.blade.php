@extends('layouts.admin')



@section('title', 'School Events')



@section('content')



    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">



    @php

        $userRole = auth()->user()?->role;

        $currentRole =
            $currentRole ??
            ($userRole instanceof \BackedEnum ? strtolower($userRole->value) : strtolower((string) $userRole));

        $canManageEvents = $canManageEvents ?? $currentRole === 'admin';

        $indexRoute = $currentRole . '.events.index';

        $showRoute = $currentRole . '.events.show';

        if (!\Illuminate\Support\Facades\Route::has($indexRoute)) {
            $indexRoute = 'admin.events.index';
        }

        if (!\Illuminate\Support\Facades\Route::has($showRoute)) {
            $showRoute = 'admin.events.show';
        }

        $categoryIcons = [
            'academic' => 'fa-graduation-cap',

            'meeting' => 'fa-users',

            'sports' => 'fa-futbol',

            'cultural' => 'fa-champagne-glasses',

            'holiday' => 'fa-calendar-days',
        ];

        $categoryColors = [
            'academic' => 'blue',

            'meeting' => 'purple',

            'sports' => 'orange',

            'cultural' => 'green',

            'holiday' => 'blue',
        ];

        $roleLabels = [
            'admin' => 'Administrator',

            'accountant' => 'Accountant',

            'staff' => 'Staff',

            'teacher' => 'Teacher',

            'parent' => 'Parent',
        ];
    @endphp



    <style>
        .events-page,

        .events-page * {

            box-sizing: border-box;

        }



        .events-page {

            --primary: #2563eb;

            --primary-dark: #1d4ed8;

            --background: #f5f7fb;

            --white: #ffffff;

            --text: #1f2937;

            --muted: #6b7280;

            --border: #e5e7eb;

            --radius: 14px;



            width: 100%;

            min-width: 0;

            padding: 26px;

            color: var(--text);

            background: var(--background);

            font-family: 'Inter', sans-serif;

        }



        .events-page a {

            text-decoration: none;

        }



        .events-page button,

        .events-page select {

            font: inherit;

        }



        /* Header */



        .events-page .page-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            margin-bottom: 26px;

        }



        .events-page .breadcrumb {

            display: flex;

            align-items: center;

            gap: 9px;

            margin-bottom: 10px;

            color: var(--muted);

            font-size: 12px;

        }



        .events-page .breadcrumb i {

            font-size: 11px;

        }



        .events-page h1 {

            margin: 0 0 8px;

            font-size: clamp(24px, 3vw, 30px);

            font-weight: 800;

            letter-spacing: -.8px;

        }



        .events-page .page-header p,

        .events-page .section-heading p {

            margin: 0;

            color: var(--muted);

            font-size: 13px;

            line-height: 1.7;

        }



        /* Buttons */



        .events-page .primary-btn {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            min-height: 44px;

            padding: 0 17px;

            border: 1px solid var(--primary);

            border-radius: 9px;

            color: #fff;

            background: var(--primary);

            font-size: 13px;

            font-weight: 600;

            white-space: nowrap;

            cursor: pointer;

            transition: .2s;

        }



        .events-page .primary-btn:hover {

            color: #fff;

            background: var(--primary-dark);

            transform: translateY(-1px);

        }



        /* Alerts */



        .events-page .alert {

            display: flex;

            align-items: flex-start;

            gap: 10px;

            padding: 14px 16px;

            margin-bottom: 20px;

            border: 1px solid transparent;

            border-radius: 10px;

            font-size: 13px;

            line-height: 1.6;

        }



        .events-page .alert-success {

            color: #166534;

            background: #f0fdf4;

            border-color: #bbf7d0;

        }



        .events-page .alert-danger {

            color: #991b1b;

            background: #fef2f2;

            border-color: #fecaca;

        }



        /* Statistics */



        .events-page .stats-grid {

            display: grid;

            grid-template-columns: repeat(4, minmax(0, 1fr));

            gap: 18px;

            margin-bottom: 26px;

        }



        .events-page .stat-card {

            display: flex;

            align-items: center;

            gap: 15px;

            min-width: 0;

            padding: 21px 19px;

            background: var(--white);

            border: 1px solid var(--border);

            border-radius: var(--radius);

            box-shadow: 0 4px 18px rgba(15, 23, 42, .045);

            transition: .2s;

        }



        .events-page .stat-card:hover {

            transform: translateY(-2px);

            box-shadow: 0 8px 24px rgba(15, 23, 42, .07);

        }



        .events-page .stat-icon {

            display: flex;

            align-items: center;

            justify-content: center;

            flex: 0 0 48px;

            width: 48px;

            height: 48px;

            border-radius: 12px;

            font-size: 22px;

        }



        .events-page .stat-icon.blue {

            color: #2563eb;

            background: #eff6ff;

        }



        .events-page .stat-icon.green {

            color: #059669;

            background: #ecfdf5;

        }



        .events-page .stat-icon.orange {

            color: #d97706;

            background: #fffbeb;

        }



        .events-page .stat-icon.purple {

            color: #7c3aed;

            background: #f5f3ff;

        }



        .events-page .stat-card>div:last-child {

            min-width: 0;

        }



        .events-page .stat-card span.stat-label {

            display: block;

            margin-bottom: 7px;

            color: var(--muted);

            font-size: 12px;

            font-weight: 500;

        }



        .events-page .stat-card h2 {

            margin: 0 0 6px;

            font-size: 27px;

            font-weight: 800;

            line-height: 1.1;

        }



        .events-page .stat-card small {

            color: #9ca3af;

            font-size: 11px;

        }



        /* Event panel */



        .events-page .event-list-section {

            overflow: hidden;

            background: var(--white);

            border: 1px solid var(--border);

            border-radius: var(--radius);

            box-shadow: 0 4px 18px rgba(15, 23, 42, .045);

        }



        .events-page .section-heading {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            padding: 23px 24px;

            border-bottom: 1px solid var(--border);

        }



        .events-page .section-heading h2 {

            margin: 0 0 7px;

            font-size: 17px;

            font-weight: 700;

        }



        /* Filters */



        .events-page .filter-form {

            display: flex;

            align-items: center;

            gap: 9px;

            flex-wrap: wrap;

        }



        .events-page .filter-form select {

            min-width: 145px;

            height: 40px;

            padding: 0 12px;

            color: #374151;

            background: #fff;

            border: 1px solid #d1d5db;

            border-radius: 8px;

            outline: none;

            font-size: 12px;

            cursor: pointer;

        }



        .events-page .filter-form select:focus {

            border-color: var(--primary);

            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);

        }



        .events-page .filter-btn,

        .events-page .reset-btn {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            min-height: 40px;

            padding: 0 14px;

            border-radius: 8px;

            font-size: 12px;

            font-weight: 600;

            cursor: pointer;

            transition: .2s;

        }



        .events-page .filter-btn {

            color: #fff;

            background: var(--primary);

            border: 1px solid var(--primary);

        }



        .events-page .filter-btn:hover {

            background: var(--primary-dark);

        }



        .events-page .reset-btn {

            color: #4b5563;

            background: #fff;

            border: 1px solid #d1d5db;

        }



        .events-page .reset-btn:hover {

            background: #f9fafb;

        }



        /* Table */



        .events-page .table-container {

            width: 100%;

            overflow-x: auto;

            scrollbar-width: thin;

        }



        .events-page #eventsTable {

            width: 100%;

            min-width: 950px;

            border-collapse: collapse;

            text-align: left;

        }



        .events-page #eventsTable thead {

            background: #f9fafb;

        }



        .events-page #eventsTable th {

            padding: 15px 17px;

            color: #6b7280;

            border-bottom: 1px solid var(--border);

            font-size: 10px;

            font-weight: 700;

            letter-spacing: .65px;

            white-space: nowrap;

        }



        .events-page #eventsTable td {

            padding: 17px;

            color: #4b5563;

            border-bottom: 1px solid #f1f5f9;

            font-size: 12px;

            vertical-align: middle;

        }



        .events-page #eventsTable tbody tr {

            transition: background .15s;

        }



        .events-page #eventsTable tbody tr:hover {

            background: #f9fbff;

        }



        .events-page #eventsTable tbody tr:last-child td {

            border-bottom: none;

        }



        .events-page .table-event {

            display: flex;

            align-items: center;

            gap: 12px;

            min-width: 205px;

        }



        .events-page .small-event-icon {

            display: flex;

            align-items: center;

            justify-content: center;

            flex: 0 0 42px;

            width: 42px;

            height: 42px;

            border-radius: 10px;

            font-size: 19px;

        }



        .events-page .small-event-icon.blue {

            color: #2563eb;

            background: #eff6ff;

        }



        .events-page .small-event-icon.purple {

            color: #7c3aed;

            background: #f5f3ff;

        }



        .events-page .small-event-icon.orange {

            color: #d97706;

            background: #fffbeb;

        }



        .events-page .small-event-icon.green {

            color: #059669;

            background: #ecfdf5;

        }



        .events-page .table-event strong {

            display: block;

            max-width: 230px;

            margin-bottom: 5px;

            overflow-wrap: anywhere;

            color: #1f2937;

            font-size: 12px;

            font-weight: 700;

        }



        .events-page .table-event small {

            display: block;

            color: #9ca3af;

            font-size: 11px;

        }



        .events-page .event-reference {

            display: block;

            margin-top: 5px;

            color: #6b7280;

            font-size: 10px;

        }



        /* Badges */



        .events-page .badge,

        .events-page .status {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 5px;

            padding: 6px 10px;

            border-radius: 6px;

            font-size: 10px;

            font-weight: 700;

            white-space: nowrap;

        }



        .events-page .badge.academic,

        .events-page .badge.holiday {

            color: #1d4ed8;

            background: #eff6ff;

        }



        .events-page .badge.meeting {

            color: #7c3aed;

            background: #f5f3ff;

        }



        .events-page .badge.sports {

            color: #c2410c;

            background: #fff7ed;

        }



        .events-page .badge.cultural {

            color: #047857;

            background: #ecfdf5;

        }



        .events-page .status::before {

            content: "";

            width: 6px;

            height: 6px;

            border-radius: 50%;

            background: currentColor;

        }



        .events-page .status.upcoming {

            color: #1d4ed8;

            background: #eff6ff;

        }



        .events-page .status.completed {

            color: #047857;

            background: #ecfdf5;

        }



        .events-page .status.cancelled {

            color: #b91c1c;

            background: #fef2f2;

        }



        .events-page .status.pending {

            color: #b45309;

            background: #fffbeb;

        }



        /* Actions */



        .events-page .actions {

            display: flex;

            align-items: center;

            gap: 7px;

        }



        .events-page .actions form {

            display: inline-flex;

            margin: 0;

        }



        .events-page .action-btn {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            width: 34px;

            height: 34px;

            padding: 0;

            border: 1px solid transparent;

            border-radius: 8px;

            cursor: pointer;

            transition: .2s;

        }



        .events-page .action-btn.view {

            color: #2563eb;

            background: #eff6ff;

        }



        .events-page .action-btn.view:hover {

            background: #dbeafe;

        }



        .events-page .action-btn.edit {

            color: #b45309;

            background: #fffbeb;

        }



        .events-page .action-btn.edit:hover {

            background: #fef3c7;

        }



        .events-page .action-btn.delete {

            color: #dc2626;

            background: #fef2f2;

        }



        .events-page .action-btn.delete:hover {

            background: #fee2e2;

        }



        /* Empty state */



        .events-page .empty-state {

            display: flex;

            flex-direction: column;

            align-items: center;

            padding: 55px 20px;

            text-align: center;

        }



        .events-page .empty-state>i {

            display: flex;

            align-items: center;

            justify-content: center;

            width: 66px;

            height: 66px;

            margin-bottom: 16px;

            border-radius: 50%;

            color: var(--primary);

            background: #eff6ff;

            font-size: 28px;

        }



        .events-page .empty-state strong {

            margin-bottom: 8px;

            color: #1f2937;

            font-size: 15px;

        }



        .events-page .empty-state p {

            margin: 0 0 20px;

            color: var(--muted);

            font-size: 12px;

            line-height: 1.7;

        }



        /* Pagination */



        .events-page .pagination-container {

            padding: 18px 24px;

            border-top: 1px solid var(--border);

        }



        .events-page .pagination-container nav {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 12px;

            flex-wrap: wrap;

        }



        .events-page .pagination-container nav p {

            margin: 0;

            color: var(--muted);

            font-size: 12px;

        }



        .events-page .pagination-container nav>div {

            display: flex;

            align-items: center;

            gap: 5px;

        }



        .events-page .pagination-container nav a,

        .events-page .pagination-container nav span[aria-current="page"] span,

        .events-page .pagination-container nav span[aria-disabled="true"] span {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            min-width: 34px;

            min-height: 34px;

            padding: 7px 10px;

            border: 1px solid var(--border);

            border-radius: 7px;

            font-size: 12px;

        }



        .events-page .pagination-container nav a {

            color: #4b5563;

            background: #fff;

        }



        .events-page .pagination-container nav a:hover {

            color: var(--primary);

            border-color: #93c5fd;

        }



        .events-page .pagination-container nav span[aria-current="page"] span {

            color: #fff;

            background: var(--primary);

            border-color: var(--primary);

        }



        .events-page .pagination-container nav span[aria-disabled="true"] span {

            color: #9ca3af;

            background: #f9fafb;

        }



        /* Responsive */



        @media (max-width: 1200px) {

            .events-page .stats-grid {

                grid-template-columns: repeat(2, minmax(0, 1fr));

            }



            .events-page .section-heading {

                align-items: flex-start;

                flex-direction: column;

            }

        }



        @media (max-width: 768px) {

            .events-page {

                padding: 18px 14px;

            }



            .events-page .page-header {

                align-items: flex-start;

                flex-direction: column;

                gap: 16px;

            }



            .events-page .page-header .primary-btn {

                width: 100%;

            }



            .events-page .stats-grid {

                gap: 12px;

            }



            .events-page .stat-card {

                align-items: flex-start;

                flex-direction: column;

                gap: 12px;

                padding: 16px;

            }



            .events-page .stat-icon {

                flex-basis: 42px;

                width: 42px;

                height: 42px;

            }



            .events-page .stat-card h2 {

                font-size: 24px;

            }



            .events-page .section-heading {

                padding: 19px 16px;

            }



            .events-page .filter-form {

                display: grid;

                grid-template-columns: 1fr;

                width: 100%;

            }



            .events-page .filter-form select,

            .events-page .filter-btn,

            .events-page .reset-btn {

                width: 100%;

            }



            .events-page .pagination-container {

                padding: 16px;

            }

        }



        @media (max-width: 420px) {

            .events-page .stats-grid {

                grid-template-columns: 1fr;

            }



            .events-page .stat-card {

                align-items: center;

                flex-direction: row;

            }



            .events-page .pagination-container nav {

                align-items: flex-start;

                flex-direction: column;

            }

        }
    </style>



    <main class="main events-page">

        <section class="content">



            {{-- PAGE HEADER --}}

            <div class="page-header">

                <div>

                    <div class="breadcrumb">

                        <span>Dashboard</span>

                        <i class="fa-solid fa-chevron-right"></i>

                        <span>Events</span>

                    </div>



                    <h1>School Events</h1>



                    <p>

                        View school activities, academic programs, meetings and special events.

                    </p>

                </div>



                @if ($canManageEvents)
                    <a href="{{ route('admin.events.create') }}" class="primary-btn">

                        <i class="fa-solid fa-plus"></i>

                        Create Event

                    </a>
                @endif

            </div>



            {{-- SUCCESS MESSAGE --}}

            @if (session('success'))
                <div class="alert alert-success" role="alert">

                    <i class="fa-solid fa-circle-check"></i>

                    <span>{{ session('success') }}</span>

                </div>
            @endif



            {{-- ERROR MESSAGE --}}

            @if (session('error'))
                <div class="alert alert-danger" role="alert">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <span>{{ session('error') }}</span>

                </div>
            @endif



            {{-- VALIDATION ERRORS --}}

            @if ($errors->any())

                <div class="alert alert-danger" role="alert">

                    <i class="fa-solid fa-triangle-exclamation"></i>

                    <div>

                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach

                    </div>

                </div>

            @endif



            {{-- STATISTICS --}}

            <div class="stats-grid">



                <div class="stat-card">

                    <div class="stat-icon blue">

                        <i class="fa-solid fa-calendar-days"></i>

                    </div>

                    <div>

                        <span class="stat-label">Total Events</span>

                        <h2>{{ number_format($totalEvents ?? 0) }}</h2>

                        <small>All recorded events</small>

                    </div>

                </div>



                <div class="stat-card">

                    <div class="stat-icon green">

                        <i class="fa-solid fa-calendar-check"></i>

                    </div>

                    <div>

                        <span class="stat-label">Upcoming</span>

                        <h2>{{ number_format($upcomingEvents ?? 0) }}</h2>

                        <small>Scheduled future events</small>

                    </div>

                </div>



                <div class="stat-card">

                    <div class="stat-icon orange">

                        <i class="fa-solid fa-calendar-day"></i>

                    </div>

                    <div>

                        <span class="stat-label">Today</span>

                        <h2>{{ number_format($todayEvents ?? 0) }}</h2>

                        <small>Events scheduled today</small>

                    </div>

                </div>



                <div class="stat-card">

                    <div class="stat-icon purple">

                        <i class="fa-solid fa-circle-check"></i>

                    </div>

                    <div>

                        <span class="stat-label">Completed</span>

                        <h2>{{ number_format($completedEvents ?? 0) }}</h2>

                        <small>Marked as completed</small>

                    </div>

                </div>



            </div>



            {{-- EVENT LIST --}}

            <div class="event-list-section">



                <div class="section-heading">

                    <div>

                        <h2>All Events</h2>

                        <p>

                            @if ($canManageEvents)
                                View and manage your school events.
                            @else
                                Browse school events and their details.
                            @endif

                        </p>

                    </div>



                    {{-- FILTERS --}}

                    <form action="{{ route($indexRoute) }}" method="GET" class="filter-form">



                        <select name="category" aria-label="Filter by category">

                            <option value="">All Categories</option>



                            @foreach ([
            'academic' => 'Academic',

            'meeting' => 'Meeting',

            'sports' => 'Sports',

            'cultural' => 'Cultural',

            'holiday' => 'Holiday',
        ] as $value => $label)
                                <option value="{{ $value }}" @selected(request('category') === $value)>

                                    {{ $label }}

                                </option>
                            @endforeach

                        </select>



                        <select name="status" aria-label="Filter by status">

                            <option value="">All Statuses</option>



                            @foreach ([
            'upcoming' => 'Upcoming',

            'completed' => 'Completed',

            'cancelled' => 'Cancelled',

            'pending' => 'Pending',
        ] as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>

                                    {{ $label }}

                                </option>
                            @endforeach

                        </select>



                        <button type="submit" class="filter-btn">

                            <i class="fa-solid fa-filter"></i>

                            Filter

                        </button>



                        @if (request()->filled('category') || request()->filled('status'))
                            <a href="{{ route($indexRoute) }}" class="reset-btn">

                                <i class="fa-solid fa-rotate-left"></i>

                                Reset

                            </a>
                        @endif



                    </form>

                </div>



                {{-- EVENTS TABLE --}}

                <div class="table-container">



                    <table id="eventsTable">



                        <thead>

                            <tr>


                                <th>EVENT</th>

                                <th>CATEGORY</th>

                                <th>DATE</th>

                                <th>TIME</th>

                                <th>LOCATION</th>

                                <th>STATUS</th>

                                <th>ACTION</th>

                            </tr>

                        </thead>



                        <tbody>



                            @forelse($events as $event)



                                @php

                                    $categoryValue =
                                        $event->category instanceof \BackedEnum
                                            ? $event->category->value
                                            : (string) $event->category;

                                    $statusValue =
                                        $event->status instanceof \BackedEnum
                                            ? $event->status->value
                                            : (string) $event->status;

                                    $category = strtolower($categoryValue);
                                    $status = strtolower($statusValue);

                                    $categoryIcon = $categoryIcons[$category] ?? 'fa-calendar';
                                    $categoryColor = $categoryColors[$category] ?? 'blue';

                                    $eventDate = $event->event_date
                                        ? \Illuminate\Support\Carbon::parse($event->event_date)
                                        : null;

                                    $startTime = $event->start_time
                                        ? \Illuminate\Support\Carbon::parse($event->start_time)
                                        : null;

                                    $endTime = $event->end_time
                                        ? \Illuminate\Support\Carbon::parse($event->end_time)
                                        : null;

                                @endphp



                                <tr data-category="{{ $category }}" data-status="{{ $status }}">



                                    {{-- EVENT --}}

                                    <td>

                                        <div class="table-event">



                                            <div class="small-event-icon {{ $categoryColor }}">

                                                <i class="fa-solid {{ $categoryIcon }}"></i>

                                            </div>



                                            <div>

                                                <strong>{{ $event->title }}</strong>



                                                <small>

                                                    {{ ucfirst($category) }} activity

                                                </small>



                                                <span class="event-reference">

                                                    {{ $event->event_id ?? 'No reference' }}

                                                </span>

                                            </div>



                                        </div>

                                    </td>



                                    {{-- CATEGORY --}}

                                    <td>

                                        <span class="badge {{ $category }}">

                                            {{ ucfirst($category) }}

                                        </span>

                                    </td>



                                    {{-- DATE --}}

                                    <td>

                                        {{ $eventDate?->format('d M Y') ?? '—' }}

                                    </td>



                                    {{-- TIME --}}

                                    <td>

                                        @if ($startTime)
                                            {{ $startTime->format('g:i A') }}



                                            @if ($endTime)
                                                <br>

                                                <small>

                                                    to {{ $endTime->format('g:i A') }}

                                                </small>
                                            @endif
                                        @else
                                            —
                                        @endif

                                    </td>



                                    {{-- LOCATION --}}

                                    <td>

                                        {{ $event->location ?: '—' }}

                                    </td>



                                    {{-- STATUS --}}

                                    <td>

                                        <span class="status {{ $status }}">

                                            {{ ucfirst($status) }}

                                        </span>

                                    </td>



                                    {{-- ACTIONS --}}

                                    <td>

                                        <div class="actions">



                                            {{-- All authorized roles can view --}}

                                            <a href="{{ route($showRoute, $event) }}" class="action-btn view"
                                                title="View event" aria-label="View event">



                                                <i class="fa-solid fa-eye"></i>

                                            </a>



                                            {{-- Admin only --}}

                                            @if ($canManageEvents)
                                                <a href="{{ route('admin.events.edit', $event) }}" class="action-btn edit"
                                                    title="Edit event" aria-label="Edit event">



                                                    <i class="fa-solid fa-pen-to-square"></i>

                                                </a>



                                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this event? This action cannot be undone.');">



                                                    @csrf

                                                    @method('DELETE')



                                                    <button type="submit" class="action-btn delete" title="Delete event"
                                                        aria-label="Delete event">



                                                        <i class="fa-solid fa-trash"></i>

                                                    </button>



                                                </form>
                                            @endif



                                        </div>

                                    </td>



                                </tr>



                            @empty



                                <tr>

                                    <td colspan="7">



                                        <div class="empty-state">



                                            <i class="fa-solid fa-calendar-xmark"></i>



                                            <strong>No Events Found</strong>



                                            <p>

                                                There are no events matching your selected filters.

                                            </p>



                                            @if ($canManageEvents)
                                                <a href="{{ route('admin.events.create') }}" class="primary-btn">



                                                    <i class="fa-solid fa-plus"></i>

                                                    Create Event

                                                </a>
                                            @endif



                                        </div>



                                    </td>

                                </tr>



                            @endforelse



                        </tbody>



                    </table>



                </div>



                {{-- PAGINATION --}}

                @if ($events->hasPages())
                    <div class="pagination-container">

                        {{ $events->withQueryString()->links() }}

                    </div>
                @endif



            </div>



        </section>

    </main>



@endsection
