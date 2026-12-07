@extends('layouts.staff')

@section('title', 'Staff Dashboard')

@section('content')
    {{-- Font Awesome (you can move this line into the <head> of layouts/staff.blade.php) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        .staff-dashboard,
        .staff-dashboard * {
            box-sizing: border-box;
        }

        .staff-dashboard {
            width: 100%;
            min-width: 0;
            min-height: 100vh;
            padding: 30px;
            background: #f5f7fb;
            color: #1f2937;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        .staff-dashboard h1,
        .staff-dashboard h2,
        .staff-dashboard h3,
        .staff-dashboard h4,
        .staff-dashboard p {
            margin-top: 0;
        }

        .staff-dashboard .dashboard-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 28px;
        }

        .staff-dashboard .eyebrow {
            display: block;
            margin-bottom: 8px;
            color: #2563eb;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .staff-dashboard .header-copy h1 {
            margin-bottom: 8px;
            color: #111827;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .staff-dashboard .header-copy p {
            margin-bottom: 0;
            color: #6b7280;
            font-size: 13px;
            line-height: 1.7;
        }

        .staff-dashboard .header-copy p strong {
            color: #374151;
        }

        .staff-dashboard .header-date {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 17px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .035);
        }

        .staff-dashboard .header-date>i {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 17px;
        }

        .staff-dashboard .header-date small,
        .staff-dashboard .header-date strong {
            display: block;
        }

        .staff-dashboard .header-date small {
            margin-bottom: 5px;
            color: #6b7280;
            font-size: 11px;
        }

        .staff-dashboard .header-date strong {
            color: #111827;
            font-size: 12px;
        }

        .staff-dashboard .dashboard-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 13px;
        }

        .staff-dashboard .alert-success {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #047857;
        }

        .staff-dashboard .alert-error {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        .staff-dashboard .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }

        .staff-dashboard .stat-card,
        .staff-dashboard .dashboard-card {
            min-width: 0;
            padding: 22px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .035);
        }

        .staff-dashboard .stat-card {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .staff-dashboard .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, .065);
        }

        .staff-dashboard .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 19px;
        }

        .staff-dashboard .stat-icon {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 12px;
        }

        .staff-dashboard .stat-icon i {
            font-size: 19px;
        }

        .staff-dashboard .blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .staff-dashboard .orange {
            background: #fffbeb;
            color: #d97706;
        }

        .staff-dashboard .green {
            background: #ecfdf5;
            color: #059669;
        }

        .staff-dashboard .purple {
            background: #f5f3ff;
            color: #7c3aed;
        }

        .staff-dashboard .stat-caption {
            padding: 5px 8px;
            border-radius: 6px;
            background: #f9fafb;
            color: #9ca3af;
            font-size: 10px;
            font-weight: 600;
        }

        .staff-dashboard .stat-label {
            margin-bottom: 8px;
            color: #6b7280;
            font-size: 12px;
            line-height: 1.5;
        }

        .staff-dashboard .stat-card h2 {
            margin-bottom: 13px;
            color: #111827;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .staff-dashboard .stat-unit {
            margin-left: 2px;
            font-size: 18px;
        }

        .staff-dashboard .stat-footer {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #9ca3af;
            font-size: 10px;
        }

        .staff-dashboard .stat-footer i {
            color: #10b981;
            font-size: 12px;
        }

        .staff-dashboard .stat-progress {
            height: 5px;
            margin-bottom: 11px;
            overflow: hidden;
            border-radius: 10px;
            background: #e5e7eb;
        }

        .staff-dashboard .stat-progress span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: #10b981;
        }

        .staff-dashboard .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: stretch;
            gap: 20px;
            margin-bottom: 22px;
        }

        .staff-dashboard .dashboard-card {
            overflow: hidden;
        }

        .staff-dashboard .card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 24px;
        }

        .staff-dashboard .card-header h3 {
            margin-bottom: 7px;
            color: #111827;
            font-size: 16px;
            font-weight: 750;
        }

        .staff-dashboard .card-header p {
            margin-bottom: 0;
            color: #6b7280;
            font-size: 11px;
            line-height: 1.6;
        }

        .staff-dashboard .card-eyebrow {
            display: block;
            margin-bottom: 7px;
            color: #2563eb;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .staff-dashboard .card-icon {
            display: grid;
            place-items: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 16px;
        }

        .staff-dashboard .chart-container {
            position: relative;
            width: 100%;
            height: 270px;
            min-height: 220px;
        }

        .staff-dashboard .task-item,
        .staff-dashboard .announcement-item,
        .staff-dashboard .schedule-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 17px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .staff-dashboard .task-item:first-child,
        .staff-dashboard .announcement-item:first-child,
        .staff-dashboard .schedule-item:first-child {
            padding-top: 0;
        }

        .staff-dashboard .task-item:last-child,
        .staff-dashboard .announcement-item:last-child,
        .staff-dashboard .schedule-item:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .staff-dashboard .task-marker,
        .staff-dashboard .announcement-icon {
            display: grid;
            place-items: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 15px;
        }

        .staff-dashboard .task-details,
        .staff-dashboard .announcement-content,
        .staff-dashboard .schedule-details {
            flex: 1;
            min-width: 0;
        }

        .staff-dashboard .task-details h4,
        .staff-dashboard .announcement-content h4,
        .staff-dashboard .schedule-details h4 {
            margin-bottom: 6px;
            color: #1f2937;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .staff-dashboard .task-details p,
        .staff-dashboard .announcement-content p,
        .staff-dashboard .schedule-details p {
            margin-bottom: 0;
            color: #6b7280;
            font-size: 11px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .staff-dashboard .task-details small,
        .staff-dashboard .announcement-content small {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 9px;
            color: #9ca3af;
            font-size: 10px;
        }

        .staff-dashboard .task-details small i,
        .staff-dashboard .announcement-content small i {
            font-size: 11px;
        }

        .staff-dashboard .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .staff-dashboard .badge-green {
            background: #dcfce7;
            color: #166534;
        }

        .staff-dashboard .badge-blue {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .staff-dashboard .badge-orange {
            background: #fef3c7;
            color: #92400e;
        }

        .staff-dashboard .badge-red {
            background: #fee2e2;
            color: #b91c1c;
        }

        .staff-dashboard .leave-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .staff-dashboard .leave-item:first-child {
            padding-top: 0;
        }

        .staff-dashboard .leave-item:last-child {
            border-bottom: none;
        }

        .staff-dashboard .leave-item-info {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .staff-dashboard .leave-dot {
            width: 10px;
            height: 10px;
            flex-shrink: 0;
            border-radius: 50%;
        }

        .staff-dashboard .blue-dot {
            background: #2563eb;
        }

        .staff-dashboard .green-dot {
            background: #10b981;
        }

        .staff-dashboard .orange-dot {
            background: #f59e0b;
        }

        .staff-dashboard .leave-item-info strong,
        .staff-dashboard .leave-item-info small {
            display: block;
        }

        .staff-dashboard .leave-item-info strong {
            margin-bottom: 5px;
            color: #374151;
            font-size: 12px;
        }

        .staff-dashboard .leave-item-info small {
            color: #9ca3af;
            font-size: 10px;
        }

        .staff-dashboard .leave-value {
            flex-shrink: 0;
            color: #111827;
            font-size: 14px;
            font-weight: 750;
            white-space: nowrap;
        }

        .staff-dashboard .leave-value small {
            color: #6b7280;
            font-size: 10px;
            font-weight: 500;
        }

        .staff-dashboard .leave-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 20px;
            padding: 13px;
            border: 1px solid #dbeafe;
            border-radius: 9px;
            background: #eff6ff;
            color: #1d4ed8;
        }

        .staff-dashboard .leave-note i {
            flex-shrink: 0;
            margin-top: 2px;
            font-size: 14px;
        }

        .staff-dashboard .leave-note p {
            margin-bottom: 0;
            font-size: 10px;
            line-height: 1.7;
        }

        .staff-dashboard .schedule-time {
            min-width: 75px;
            padding-top: 2px;
            color: #2563eb;
            font-size: 11px;
            font-weight: 750;
        }

        .staff-dashboard .schedule-timeline {
            position: relative;
            display: flex;
            justify-content: center;
            align-self: stretch;
            width: 12px;
            flex-shrink: 0;
        }

        .staff-dashboard .timeline-dot {
            position: relative;
            z-index: 1;
            width: 9px;
            height: 9px;
            margin-top: 4px;
            border: 2px solid #2563eb;
            border-radius: 50%;
            background: #fff;
        }

        .staff-dashboard .timeline-line {
            position: absolute;
            top: 15px;
            bottom: -20px;
            width: 1px;
            background: #dbeafe;
        }

        .staff-dashboard .schedule-item:last-child .timeline-line {
            display: none;
        }

        .staff-dashboard .schedule-details p {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 5px;
        }

        .staff-dashboard .schedule-details p i {
            font-size: 11px;
        }

        .staff-dashboard .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 210px;
            padding: 28px 15px;
            text-align: center;
        }

        .staff-dashboard .empty-icon {
            display: grid;
            place-items: center;
            width: 55px;
            height: 55px;
            margin-bottom: 13px;
            border-radius: 15px;
            background: #f3f4f6;
            color: #9ca3af;
        }

        .staff-dashboard .empty-icon i {
            font-size: 22px;
        }

        .staff-dashboard .empty-state h4 {
            margin-bottom: 7px;
            color: #374151;
            font-size: 13px;
        }

        .staff-dashboard .empty-state p {
            margin-bottom: 0;
            color: #9ca3af;
            font-size: 11px;
            line-height: 1.7;
        }

        .staff-dashboard .dashboard-footer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 0 0;
            color: #9ca3af;
            font-size: 10px;
        }

        .staff-dashboard .dashboard-footer i {
            color: #2563eb;
            font-size: 12px;
        }

        @media (max-width: 1200px) {
            .staff-dashboard .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .staff-dashboard {
                padding: 22px;
            }

            .staff-dashboard .dashboard-grid {
                gap: 16px;
            }

            .staff-dashboard .stat-card,
            .staff-dashboard .dashboard-card {
                padding: 18px;
            }

            .staff-dashboard .chart-container {
                height: 240px;
            }
        }

        @media (max-width: 700px) {
            .staff-dashboard {
                padding: 16px;
            }

            .staff-dashboard .dashboard-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 16px;
            }

            .staff-dashboard .header-date {
                width: 100%;
            }

            .staff-dashboard .dashboard-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 15px;
                margin-bottom: 15px;
            }

            .staff-dashboard .stats-grid {
                gap: 12px;
                margin-bottom: 15px;
            }

            .staff-dashboard .chart-container {
                height: 250px;
            }
        }

        @media (max-width: 420px) {
            .staff-dashboard {
                padding: 12px;
            }

            .staff-dashboard .stats-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .staff-dashboard .stat-card,
            .staff-dashboard .dashboard-card {
                padding: 16px;
            }

            .staff-dashboard .task-item {
                flex-wrap: wrap;
            }

            .staff-dashboard .task-details {
                flex-basis: calc(100% - 55px);
            }

            .staff-dashboard .task-item .status-badge {
                margin-left: 51px;
            }

            .staff-dashboard .schedule-time {
                min-width: 65px;
                font-size: 10px;
            }
        }
    </style>

    @php
        $weeklyLabels = $activityLabels ?? [];
        $weeklyCompleted = $completedActivity ?? [];
        $weeklyPending = $pendingActivity ?? [];

        $monthlyLabels = $monthlyActivityLabels ?? [];
        $monthlyCompleted = $monthlyCompletedActivity ?? [];
        $monthlyPending = $monthlyPendingActivity ?? [];
    @endphp

    <main class="staff-dashboard">

        {{-- PAGE HEADER --}}
        <header class="dashboard-header">
            <div class="header-copy">
                <span class="eyebrow">STAFF PORTAL</span>
                <h1>Staff Dashboard</h1>
                <p>
                    Welcome back,
                    <strong>{{ $staffName ?? (auth()->user()->first_name ?? (auth()->user()->name ?? 'Staff')) }}</strong>.
                    Here's your activity overview.
                </p>
            </div>

            <div class="header-date">
                <i class="fa-solid fa-calendar-day"></i>
                <div>
                    <small>Today's Date</small>
                    <strong>{{ now()->format('D, d M Y') }}</strong>
                </div>
            </div>
        </header>

        {{-- FLASH MESSAGES --}}
        @if (session('success'))
            <div class="dashboard-alert alert-success" role="alert">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="dashboard-alert alert-error" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- STATISTICS --}}
        <section class="stats-grid">

            <article class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon blue">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                    <span class="stat-caption">Completed</span>
                </div>
                <p class="stat-label">Completed Tasks</p>
                <h2>{{ number_format((int) ($completedTasks ?? 0)) }}</h2>
                <div class="stat-footer">
                    <i class="fa-solid fa-circle-check"></i>
                    Tasks completed
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon orange">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                    <span class="stat-caption">In Progress</span>
                </div>
                <p class="stat-label">Pending Tasks</p>
                <h2>{{ number_format((int) ($pendingTasks ?? 0)) }}</h2>
                <div class="stat-footer">
                    <i class="fa-solid fa-clock"></i>
                    Awaiting completion
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon green">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <span class="stat-caption">Attendance</span>
                </div>
                <p class="stat-label">Attendance Rate</p>
                <h2>{{ number_format((float) ($attendanceRate ?? 0), 1) }}<span class="stat-unit">%</span></h2>
                <div class="stat-progress">
                    <span style="width: {{ min(100, max(0, (float) ($attendanceRate ?? 0))) }}%"></span>
                </div>
                <div class="stat-footer">Attendance summary</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon purple">
                        <i class="fa-solid fa-calendar-xmark"></i>
                    </div>
                    <span class="stat-caption">Leave</span>
                </div>
                <p class="stat-label">Pending Leave Requests</p>
                <h2>{{ number_format((int) ($pendingLeaveRequests ?? 0)) }}</h2>
                <div class="stat-footer">
                    <i class="fa-solid fa-hourglass-start"></i>
                    Awaiting review
                </div>
            </article>

        </section>

        {{-- CHARTS --}}
        <section class="dashboard-grid">

            <article class="dashboard-card">
                <div class="card-header">
                    <div>
                        <span class="card-eyebrow">PERFORMANCE</span>
                        <h3>Weekly Activity</h3>
                        <p>Completed and pending tasks</p>
                    </div>
                    <span class="card-icon"><i class="fa-solid fa-chart-column"></i></span>
                </div>

                <div class="chart-container">
                    <canvas id="weeklyActivityChart"></canvas>
                </div>
            </article>

            <article class="dashboard-card">
                <div class="card-header">
                    <div>
                        <span class="card-eyebrow">OVERVIEW</span>
                        <h3>Monthly Activity</h3>
                        <p>Task progress throughout the month</p>
                    </div>
                    <span class="card-icon"><i class="fa-solid fa-chart-line"></i></span>
                </div>

                <div class="chart-container">
                    <canvas id="monthlyActivityChart"></canvas>
                </div>
            </article>

        </section>

        {{-- TASKS AND LEAVE --}}
        <section class="dashboard-grid">

            <article class="dashboard-card">
                <div class="card-header">
                    <div>
                        <h3>Today's Tasks</h3>
                        <p>Your assigned tasks for today</p>
                    </div>
                    <span class="card-icon"><i class="fa-solid fa-clipboard-list"></i></span>
                </div>

                @if (isset($todayTasks) && $todayTasks->isNotEmpty())
                    <div class="task-list">
                        @foreach ($todayTasks as $task)
                            @php
                                $taskStatus = data_get($task, 'status', 'Pending');

                                if ($taskStatus instanceof \BackedEnum) {
                                    $taskStatus = $taskStatus->value;
                                }

                                $taskStatus = strtolower((string) $taskStatus);

                                $taskBadge = match ($taskStatus) {
                                    'completed', 'complete', 'done' => 'badge-green',
                                    'in_progress', 'in progress' => 'badge-blue',
                                    'overdue' => 'badge-red',
                                    default => 'badge-orange',
                                };
                            @endphp

                            <div class="task-item">
                                <div class="task-marker">
                                    <i class="fa-solid fa-clipboard-check"></i>
                                </div>

                                <div class="task-details">
                                    <h4>{{ data_get($task, 'title', data_get($task, 'name', 'Untitled task')) }}</h4>
                                    <p>{{ data_get($task, 'description', 'No description provided.') }}</p>

                                    @if (data_get($task, 'due_date'))
                                        <small>
                                            <i class="fa-regular fa-calendar"></i>
                                            Due
                                            {{ \Illuminate\Support\Carbon::parse(data_get($task, 'due_date'))->format('d M Y') }}
                                        </small>
                                    @endif
                                </div>

                                <span class="status-badge {{ $taskBadge }}">
                                    {{ \Illuminate\Support\Str::headline($taskStatus) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <h4>You're all caught up</h4>
                        <p>No tasks scheduled for today.</p>
                    </div>
                @endif
            </article>

            <article class="dashboard-card">
                <div class="card-header">
                    <div>
                        <h3>Leave Summary</h3>
                        <p>Your current leave information</p>
                    </div>
                    <span class="card-icon"><i class="fa-solid fa-umbrella-beach"></i></span>
                </div>

                <div class="leave-list">
                    <div class="leave-item">
                        <div class="leave-item-info">
                            <span class="leave-dot blue-dot"></span>
                            <div>
                                <strong>Annual Leave</strong>
                                <small>Remaining balance</small>
                            </div>
                        </div>
                        <strong class="leave-value">{{ $annualLeaveRemaining ?? 0 }} <small>days</small></strong>
                    </div>

                    <div class="leave-item">
                        <div class="leave-item-info">
                            <span class="leave-dot green-dot"></span>
                            <div>
                                <strong>Sick Leave</strong>
                                <small>Remaining balance</small>
                            </div>
                        </div>
                        <strong class="leave-value">{{ $sickLeaveRemaining ?? 0 }} <small>days</small></strong>
                    </div>

                    <div class="leave-item">
                        <div class="leave-item-info">
                            <span class="leave-dot orange-dot"></span>
                            <div>
                                <strong>Pending Requests</strong>
                                <small>Awaiting a decision</small>
                            </div>
                        </div>
                        <strong class="leave-value">{{ $pendingLeaveRequests ?? 0 }}</strong>
                    </div>
                </div>

                <div class="leave-note">
                    <i class="fa-solid fa-circle-info"></i>
                    <p>Leave balances reflect the information supplied by your dashboard controller.</p>
                </div>
            </article>

        </section>

        {{-- SCHEDULE AND ANNOUNCEMENTS --}}
        <section class="dashboard-grid">

            <article class="dashboard-card">
                <div class="card-header">
                    <div>
                        <h3>Today's Schedule</h3>
                        <p>Your planned activities</p>
                    </div>
                    <span class="card-icon"><i class="fa-solid fa-clock"></i></span>
                </div>

                @if (isset($todaySchedule) && $todaySchedule->isNotEmpty())
                    <div class="schedule-list">
                        @foreach ($todaySchedule as $item)
                            <div class="schedule-item">
                                <div class="schedule-time">
                                    {{ data_get($item, 'start_time')
                                        ? \Illuminate\Support\Carbon::parse(data_get($item, 'start_time'))->format('g:i A')
                                        : 'Time TBA' }}
                                </div>

                                <div class="schedule-timeline">
                                    <span class="timeline-dot"></span>
                                    <span class="timeline-line"></span>
                                </div>

                                <div class="schedule-details">
                                    <h4>{{ data_get($item, 'title', data_get($item, 'name', 'Scheduled activity')) }}</h4>
                                    <p>
                                        <i class="fa-solid fa-location-dot"></i>
                                        {{ data_get($item, 'location', 'Location not specified') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <h4>No activities scheduled</h4>
                        <p>Your schedule for today will appear here.</p>
                    </div>
                @endif
            </article>

            <article class="dashboard-card">
                <div class="card-header">
                    <div>
                        <h3>School Announcements</h3>
                        <p>Latest school updates</p>
                    </div>
                    <span class="card-icon"><i class="fa-solid fa-bullhorn"></i></span>
                </div>

                @if (isset($schoolUpdates) && $schoolUpdates->isNotEmpty())
                    <div class="announcement-list">
                        @foreach ($schoolUpdates as $announcement)
                            <div class="announcement-item">
                                <div class="announcement-icon">
                                    <i class="fa-solid fa-bell"></i>
                                </div>

                                <div class="announcement-content">
                                    <h4>{{ data_get($announcement, 'title', 'School announcement') }}</h4>

                                    <p>
                                        {{ \Illuminate\Support\Str::limit(
                                            (string) data_get(
                                                $announcement,
                                                'description',
                                                data_get($announcement, 'message', data_get($announcement, 'body', '')),
                                            ),
                                            130,
                                        ) }}
                                    </p>

                                    <small>
                                        <i class="fa-regular fa-clock"></i>
                                        {{ data_get($announcement, 'created_at')
                                            ? \Illuminate\Support\Carbon::parse(data_get($announcement, 'created_at'))->diffForHumans()
                                            : 'Date unavailable' }}
                                    </small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fa-solid fa-bell-slash"></i>
                        </div>
                        <h4>No announcements yet</h4>
                        <p>School updates will appear here when available.</p>
                    </div>
                @endif
            </article>

        </section>

        <footer class="dashboard-footer">
            <i class="fa-solid fa-shield-halved"></i>
            Staff Portal <span>•</span> Dashboard Overview
        </footer>

    </main>

    {{-- CHART.JS (kept inside the content section so it always renders) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            'use strict';

            if (typeof Chart === 'undefined') {
                console.error('Chart.js could not be loaded.');
                return;
            }

            const weeklyLabels = @json($weeklyLabels);
            const weeklyCompleted = @json($weeklyCompleted);
            const weeklyPending = @json($weeklyPending);

            const monthlyLabels = @json($monthlyLabels);
            const monthlyCompleted = @json($monthlyCompleted);
            const monthlyPending = @json($monthlyPending);

            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 20,
                            boxWidth: 8,
                            boxHeight: 8,
                            color: '#6b7280',
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#111827',
                        padding: 12,
                        cornerRadius: 8
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#9ca3af',
                            font: {
                                size: 10
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: {
                            display: false
                        },
                        grid: {
                            color: '#f1f5f9',
                            drawTicks: false
                        },
                        ticks: {
                            precision: 0,
                            padding: 10,
                            color: '#9ca3af',
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            };

            const weeklyCanvas = document.getElementById('weeklyActivityChart');

            if (weeklyCanvas) {
                new Chart(weeklyCanvas, {
                    type: 'bar',
                    data: {
                        labels: weeklyLabels,
                        datasets: [{
                                label: 'Completed',
                                data: weeklyCompleted,
                                backgroundColor: '#2563eb',
                                borderRadius: 5,
                                maxBarThickness: 28
                            },
                            {
                                label: 'Pending',
                                data: weeklyPending,
                                backgroundColor: '#f59e0b',
                                borderRadius: 5,
                                maxBarThickness: 28
                            }
                        ]
                    },
                    options: commonOptions
                });
            }

            const monthlyCanvas = document.getElementById('monthlyActivityChart');

            if (monthlyCanvas) {
                new Chart(monthlyCanvas, {
                    type: 'line',
                    data: {
                        labels: monthlyLabels,
                        datasets: [{
                                label: 'Completed',
                                data: monthlyCompleted,
                                borderColor: '#2563eb',
                                backgroundColor: 'rgba(37, 99, 235, 0.10)',
                                fill: true,
                                tension: 0.35,
                                borderWidth: 2,
                                pointRadius: 3,
                                pointHoverRadius: 5,
                                pointBackgroundColor: '#2563eb'
                            },
                            {
                                label: 'Pending',
                                data: monthlyPending,
                                borderColor: '#f59e0b',
                                backgroundColor: 'rgba(245, 158, 11, 0.08)',
                                fill: true,
                                tension: 0.35,
                                borderWidth: 2,
                                pointRadius: 3,
                                pointHoverRadius: 5,
                                pointBackgroundColor: '#f59e0b'
                            }
                        ]
                    },
                    options: commonOptions
                });
            }
        });
    </script>
@endsection
