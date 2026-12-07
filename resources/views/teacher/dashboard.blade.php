@extends('layouts.teacher')

@section('title', 'Teacher Dashboard')

@section('content')

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @php
        $teacherName = trim(
            ($teacher->first_name ?? (auth()->user()->first_name ?? '')) .
                ' ' .
                ($teacher->last_name ?? (auth()->user()->last_name ?? '')),
        );

        if ($teacherName === '') {
            $teacherName = auth()->user()->name ?? 'Teacher';
        }

        $initials = collect(explode(' ', $teacherName))
            ->filter()
            ->map(fn($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->implode('');

        $schedule = $todaySchedule ?? collect();
        $studentUpdates = $studentUpdates ?? collect();
        $recentUpdates = $recentUpdates ?? collect();
        $assignmentProgress = $assignmentProgress ?? collect();

        $presentCount = $presentCount ?? 0;
        $absentCount = $absentCount ?? 0;
        $lateCount = $lateCount ?? 0;
    @endphp

    <style>
        .teacher-dashboard,
        .teacher-dashboard * {
            box-sizing: border-box;
        }

        .teacher-dashboard {
            width: 100%;
            min-height: 100vh;
            padding: 28px 32px;
            background: #f5f6f8;
            color: #20242d;
            font-family: Inter, sans-serif;
        }

        .teacher-dashboard button,
        .teacher-dashboard input,
        .teacher-dashboard select {
            font-family: inherit;
        }

        .teacher-dashboard a {
            color: inherit;
            text-decoration: none;
        }

        .td-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 25px;
        }

        .td-page-title h1 {
            margin: 0 0 6px;
            font-size: 23px;
            font-weight: 800;
        }

        .td-page-title p {
            margin: 0;
            color: #8a909b;
            font-size: 12px;
        }

        .td-top-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .td-search {
            position: relative;
        }

        .td-search .material-icons-outlined {
            position: absolute;
            left: 12px;
            top: 10px;
            font-size: 18px;
            color: #8d939e;
        }

        .td-search input {
            width: 230px;
            height: 39px;
            padding: 0 12px 0 38px;
            border: 1px solid #e4e6ea;
            border-radius: 8px;
            outline: none;
            background: #fff;
            font-size: 12px;
        }

        .td-search input:focus {
            border-color: #2563eb;
        }

        .td-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .td-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 800;
        }

        .td-profile-info strong {
            display: block;
            font-size: 12px;
        }

        .td-profile-info small {
            display: block;
            margin-top: 4px;
            color: #8c929c;
            font-size: 10px;
        }

        .td-welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
            padding: 27px 30px;
            border-radius: 14px;
            background: #20242d;
            color: #fff;
        }

        .td-welcome h2 {
            margin: 0 0 9px;
            font-size: 23px;
            font-weight: 750;
        }

        .td-welcome p {
            margin: 0;
            color: #b9bec8;
            font-size: 12px;
            line-height: 1.7;
        }

        .td-welcome-date {
            flex-shrink: 0;
            padding-left: 25px;
            border-left: 1px solid #3b404a;
            text-align: right;
        }

        .td-welcome-date small {
            color: #aeb3bd;
            font-size: 11px;
        }

        .td-welcome-date strong {
            display: block;
            margin-top: 6px;
            font-size: 13px;
        }

        .td-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 24px;
        }

        .td-stat-card,
        .td-card {
            min-width: 0;
            border: 1px solid #e7e8ec;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
        }

        .td-stat-card {
            padding: 20px;
        }

        .td-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .td-stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #f1f2f4;
            color: #30343d;
        }

        .td-stat-icon .material-icons-outlined {
            font-size: 21px;
        }

        .td-stat-card h3 {
            margin: 18px 0 5px;
            font-size: 27px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .td-stat-card p {
            margin: 0;
            color: #8a909b;
            font-size: 11px;
            line-height: 1.6;
        }

        .td-stat-tag {
            padding: 5px 7px;
            border-radius: 5px;
            background: #f1f2f4;
            color: #656b76;
            font-size: 10px;
            white-space: nowrap;
        }

        .td-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(280px, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .td-bottom-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(280px, 1fr);
            gap: 20px;
        }

        .td-card {
            padding: 22px;
            margin-bottom: 20px;
        }

        .td-card:last-child {
            margin-bottom: 0;
        }

        .td-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .td-card-header h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 750;
        }

        .td-card-header p {
            margin: 5px 0 0;
            color: #9297a1;
            font-size: 10px;
            line-height: 1.5;
        }

        .td-link {
            color: #2563eb !important;
            font-size: 11px;
            font-weight: 600;
        }

        .td-link:hover {
            text-decoration: underline;
        }

        .td-select,
        .td-button {
            padding: 8px 10px;
            border: 1px solid #e2e4e8;
            border-radius: 7px;
            background: #fff;
            color: #30343d;
            font-size: 10px;
            cursor: pointer;
        }

        .td-button:hover {
            background: #f5f6f8;
        }

        .td-chart-box {
            position: relative;
            width: 100%;
            height: 270px;
        }

        .td-attendance-chart {
            position: relative;
            height: 210px;
        }

        .td-attendance-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-top: 16px;
        }

        .td-attendance-item {
            text-align: center;
        }

        .td-attendance-item strong {
            display: block;
            font-size: 18px;
        }

        .td-attendance-item span {
            display: block;
            margin-top: 5px;
            color: #8e949e;
            font-size: 10px;
        }

        .td-schedule-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .td-schedule-item {
            display: grid;
            grid-template-columns: 78px minmax(0, 1fr) auto;
            align-items: center;
            gap: 12px;
            padding: 13px;
            border-radius: 9px;
            background: #f8f9fa;
        }

        .td-schedule-time {
            font-size: 11px;
            font-weight: 750;
        }

        .td-schedule-info strong {
            display: block;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .td-schedule-info span {
            display: block;
            margin-top: 5px;
            color: #9297a1;
            font-size: 10px;
            line-height: 1.5;
        }

        .td-schedule-room {
            color: #777d88;
            font-size: 10px;
            text-align: right;
        }

        .td-student-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #f0f1f3;
        }

        .td-student-row:last-child {
            border-bottom: none;
        }

        .td-student-info {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .td-student-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #eceef1;
            color: #30343d;
            font-size: 10px;
            font-weight: 750;
        }

        .td-student-info strong {
            display: block;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .td-student-info span {
            display: block;
            margin-top: 4px;
            color: #969ba4;
            font-size: 9px;
            line-height: 1.5;
        }

        .td-status {
            display: inline-block;
            flex-shrink: 0;
            padding: 5px 8px;
            border-radius: 5px;
            background: #edf7f1;
            color: #337a55;
            font-size: 9px;
            font-weight: 650;
        }

        .td-update {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #f0f1f3;
        }

        .td-update:last-child {
            border-bottom: none;
        }

        .td-update-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border-radius: 8px;
            background: #f0f1f3;
        }

        .td-update-icon .material-icons-outlined {
            font-size: 18px;
        }

        .td-update-text {
            min-width: 0;
        }

        .td-update-text strong {
            display: block;
            margin-bottom: 5px;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .td-update-text p {
            margin: 0;
            color: #8c929c;
            font-size: 10px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .td-update-text small {
            display: block;
            margin-top: 6px;
            color: #a2a7af;
            font-size: 9px;
        }

        .td-assignment {
            padding: 14px 0;
            border-bottom: 1px solid #f0f1f3;
        }

        .td-assignment:last-child {
            border-bottom: none;
        }

        .td-assignment-top {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 11px;
        }

        .td-assignment-top strong {
            overflow-wrap: anywhere;
        }

        .td-assignment-top span {
            color: #8d939d;
            white-space: nowrap;
        }

        .td-progress {
            height: 6px;
            margin-top: 10px;
            overflow: hidden;
            border-radius: 10px;
            background: #edf0f2;
        }

        .td-progress-bar {
            height: 100%;
            border-radius: 10px;
            background: #30343d;
        }

        .td-empty {
            padding: 25px 10px;
            color: #8a909b;
            font-size: 12px;
            line-height: 1.7;
            text-align: center;
        }

        @media(max-width: 1100px) {
            .td-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .td-grid,
            .td-bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 800px) {
            .teacher-dashboard {
                padding: 20px;
            }

            .td-search {
                display: none;
            }
        }

        @media(max-width: 550px) {
            .teacher-dashboard {
                padding: 14px;
            }

            .td-stats {
                grid-template-columns: 1fr;
            }

            .td-welcome {
                align-items: flex-start;
                flex-direction: column;
                padding: 22px;
            }

            .td-welcome h2 {
                font-size: 20px;
            }

            .td-welcome-date {
                width: 100%;
                padding: 15px 0 0;
                border-left: none;
                border-top: 1px solid #3b404a;
                text-align: left;
            }

            .td-card {
                padding: 16px;
            }

            .td-schedule-item {
                grid-template-columns: 65px minmax(0, 1fr);
            }

            .td-schedule-room {
                grid-column: 2;
                text-align: left;
            }

            .td-profile-info {
                display: none;
            }
        }
    </style>

    <main class="teacher-dashboard">

        {{-- Page heading and teacher profile --}}
        <header class="td-topbar">
            <div class="td-page-title">
                <h1>Teacher Dashboard</h1>
                <p>Manage your classes, students and academic activities.</p>
            </div>

            <div class="td-top-actions">
                <div class="td-search">
                    <span class="material-icons-outlined">search</span>
                    <input type="search" id="studentSearch" placeholder="Search student updates..."
                        aria-label="Search student updates">
                </div>

                <div class="td-profile">
                    <div class="td-avatar">{{ $initials }}</div>
                    <div class="td-profile-info">
                        <strong>{{ $teacherName }}</strong>
                        <small>Teacher</small>
                    </div>
                </div>
            </div>
        </header>

        {{-- Welcome section --}}
        <section class="td-welcome">
            <div>
                <h2>Welcome back, {{ $teacherName }} 👋</h2>
                <p>Here is an overview of your classes and academic activities.</p>
            </div>

            <div class="td-welcome-date">
                <small>Today's Date</small>
                <strong>{{ now()->format('l, d F Y') }}</strong>
            </div>
        </section>

        {{-- Statistics --}}
        <section class="td-stats">

            <article class="td-stat-card">
                <div class="td-stat-top">
                    <div class="td-stat-icon">
                        <span class="material-icons-outlined">groups</span>
                    </div>
                    <span class="td-stat-tag">Assigned classes</span>
                </div>
                <h3>{{ number_format($totalStudents ?? 0) }}</h3>
                <p>Total students in your assigned classes</p>
            </article>

            <article class="td-stat-card">
                <div class="td-stat-top">
                    <div class="td-stat-icon">
                        <span class="material-icons-outlined">event_available</span>
                    </div>
                    <span class="td-stat-tag">Today</span>
                </div>
                <h3>{{ number_format($studentsPresentToday ?? 0) }}</h3>
                <p>Students marked present today</p>
            </article>

            <article class="td-stat-card">
                <div class="td-stat-top">
                    <div class="td-stat-icon">
                        <span class="material-icons-outlined">assignment</span>
                    </div>
                    <span class="td-stat-tag">Available</span>
                </div>
                <h3>{{ number_format($activeAssignments ?? 0) }}</h3>
                <p>Active assignments in your classes</p>
            </article>

            <article class="td-stat-card">
                <div class="td-stat-top">
                    <div class="td-stat-icon">
                        <span class="material-icons-outlined">grading</span>
                    </div>
                    <span class="td-stat-tag">Recorded</span>
                </div>
                <h3>{{ number_format($resultsCompleted ?? 0) }}</h3>
                <p>Subject-result records available</p>
            </article>

        </section>

        {{-- Charts --}}
        <section class="td-grid">

            <article class="td-card">
                <div class="td-card-header">
                    <div>
                        <h3>Student Performance</h3>
                        <p>Average recorded scores across your assigned classes</p>
                    </div>
                </div>

                <div class="td-chart-box">
                    <canvas id="performanceChart"></canvas>
                </div>
            </article>

            <article class="td-card">
                <div class="td-card-header">
                    <div>
                        <h3>Today's Attendance</h3>
                        <p>Attendance records for your assigned students</p>
                    </div>
                </div>

                <div class="td-attendance-chart">
                    <canvas id="attendanceChart"></canvas>
                </div>

                <div class="td-attendance-summary">
                    <div class="td-attendance-item">
                        <strong>{{ number_format($presentCount) }}</strong>
                        <span>Present</span>
                    </div>

                    <div class="td-attendance-item">
                        <strong>{{ number_format($absentCount) }}</strong>
                        <span>Absent</span>
                    </div>

                    <div class="td-attendance-item">
                        <strong>{{ number_format($lateCount) }}</strong>
                        <span>Late</span>
                    </div>
                </div>
            </article>

        </section>

        {{-- Today's schedule --}}
        <section class="td-card">
            <div class="td-card-header">
                <div>
                    <h3>Today's Teaching Schedule</h3>
                    <p>Your scheduled classes for {{ now()->format('l') }}</p>
                </div>

                <a class="td-link" href="{{ url('/teacher/timetable') }}">
                    View timetable
                </a>
            </div>

            <div class="td-schedule-list">
                @forelse($schedule as $lesson)
                    <div class="td-schedule-item">
                        <div class="td-schedule-time">
                            @if (!empty($lesson->start_time))
                                {{ \Illuminate\Support\Carbon::parse($lesson->start_time)->format('h:i A') }}
                            @else
                                Time TBA
                            @endif
                        </div>

                        <div class="td-schedule-info">
                            <strong>
                                {{ $lesson->subject->name ?? ($lesson->subject->subject_name ?? 'Subject not assigned') }}
                            </strong>

                            <span>
                                {{ $lesson->schoolClass->name ?? ($lesson->schoolClass->class_name ?? 'Class not assigned') }}

                                @if (isset($lesson->section) && $lesson->section !== '')
                                    • Section {{ $lesson->section }}
                                @endif
                            </span>
                        </div>

                        <div class="td-schedule-room">
                            {{ $lesson->room ?? 'Room not set' }}

                            @if (!empty($lesson->end_time))
                                <br>
                                {{ \Illuminate\Support\Carbon::parse($lesson->end_time)->format('h:i A') }}
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="td-empty">
                        No teaching schedule was found for today.
                        Check that your timetable records have the correct day and teacher.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Bottom sections --}}
        <section class="td-bottom-grid">

            {{-- Student updates --}}
            <article class="td-card">
                <div class="td-card-header">
                    <div>
                        <h3>Recent Student Updates</h3>
                        <p>Latest available subject-result records</p>
                    </div>

                    <a class="td-link" href="{{ url('/teacher/subject-results') }}">
                        View results
                    </a>
                </div>

                <div id="studentUpdatesList">
                    @forelse($studentUpdates as $result)
                        @php
                            $studentName = trim(
                                ($result->student->first_name ?? '') . ' ' . ($result->student->last_name ?? ''),
                            );

                            if ($studentName === '') {
                                $studentName = 'Student';
                            }

                            $studentInitials = collect(explode(' ', $studentName))
                                ->filter()
                                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                ->take(2)
                                ->implode('');

                            $score = is_numeric($result->score ?? null) ? (float) $result->score : null;
                        @endphp

                        <div class="td-student-row">
                            <div class="td-student-info">
                                <div class="td-student-avatar">
                                    {{ $studentInitials }}
                                </div>

                                <div>
                                    <strong>{{ $studentName }}</strong>
                                    <span>
                                        {{ $result->subject->name ?? ($result->subject->subject_name ?? 'Subject result') }}
                                        @if ($result->created_at)
                                            • {{ $result->created_at->format('d M Y') }}
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <span class="td-status">
                                {{ $score !== null ? number_format($score, 1) . '%' : 'Recorded' }}
                            </span>
                        </div>
                    @empty
                        <div class="td-empty">
                            No subject-result records are available for your assigned classes.
                        </div>
                    @endforelse
                </div>
            </article>

            <div>

                {{-- Announcements --}}
                <article class="td-card">
                    <div class="td-card-header">
                        <div>
                            <h3>Recent Updates</h3>
                            <p>Latest published school announcements</p>
                        </div>

                        <a class="td-link" href="{{ url('/teacher/announcements') }}">
                            View all
                        </a>
                    </div>

                    @forelse($recentUpdates as $announcement)
                        <div class="td-update">
                            <div class="td-update-icon">
                                <span class="material-icons-outlined">campaign</span>
                            </div>

                            <div class="td-update-text">
                                <strong>{{ $announcement->title ?? 'Announcement' }}</strong>

                                <p>
                                    {{ \Illuminate\Support\Str::limit($announcement->message ?? ($announcement->description ?? ''), 140) }}
                                </p>

                                @if ($announcement->created_at)
                                    <small>
                                        {{ $announcement->created_at->diffForHumans() }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="td-empty">
                            There are no published announcements.
                        </div>
                    @endforelse
                </article>

                {{-- Assignment progress --}}
                <article class="td-card">
                    <div class="td-card-header">
                        <div>
                            <h3>Assignment Progress</h3>
                            <p>Assignment submission progress</p>
                        </div>

                        <a class="td-link" href="{{ url('/teacher/assignments') }}">
                            View assignments
                        </a>
                    </div>

                    @forelse($assignmentProgress as $assignment)
                        @php
                            $progress = max(0, min(100, (float) ($assignment['progress'] ?? 0)));
                        @endphp

                        <div class="td-assignment">
                            <div class="td-assignment-top">
                                <strong>{{ $assignment['title'] ?? 'Assignment' }}</strong>
                                <span>{{ number_format($progress, 0) }}%</span>
                            </div>

                            <div class="td-progress">
                                <div class="td-progress-bar" style="width: {{ $progress }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <div class="td-empty">
                            No assignments are available for your assigned classes.
                        </div>
                    @endforelse
                </article>

            </div>
        </section>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const performanceCanvas = document.getElementById('performanceChart');
            const attendanceCanvas = document.getElementById('attendanceChart');

            const performanceLabels = @json($performanceLabels ?? []);
            const performanceScores = @json($performanceScores ?? []);

            if (performanceCanvas && typeof Chart !== 'undefined') {
                new Chart(performanceCanvas, {
                    type: 'line',
                    data: {
                        labels: performanceLabels,
                        datasets: [{
                            label: 'Average score (%)',
                            data: performanceScores,
                            borderColor: '#30343d',
                            backgroundColor: 'rgba(48, 52, 61, 0.10)',
                            borderWidth: 2,
                            tension: 0.35,
                            fill: true,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    callback: function(value) {
                                        return value + '%';
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            if (attendanceCanvas && typeof Chart !== 'undefined') {
                new Chart(attendanceCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: ['Present', 'Absent', 'Late'],
                        datasets: [{
                            data: [
                                {{ (int) $presentCount }},
                                {{ (int) $absentCount }},
                                {{ (int) $lateCount }}
                            ],
                            backgroundColor: ['#30343d', '#e5a04b', '#7b8ba5'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            // Search the displayed student update rows.
            const searchInput = document.getElementById('studentSearch');
            const studentRows = document.querySelectorAll('.td-student-row');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase().trim();

                    studentRows.forEach(function(row) {
                        row.style.display = row.textContent
                            .toLowerCase()
                            .includes(searchTerm) ? 'flex' : 'none';
                    });
                });
            }
        });
    </script>

@endsection
