@extends('layouts/student')

@section('title', 'Student Dashboard')

@section('content')
    @php
        $firstName = $student->first_name ?? (auth()->user()->first_name ?? (auth()->user()->name ?? 'Student'));

        $lastName = $student->last_name ?? (auth()->user()->last_name ?? '');

        $fullName = trim($firstName . ' ' . $lastName);

        $average = $overallAverage ?? 0;
        $attendance = $attendancePercentage ?? 0;
        $balance = $outstandingBalance ?? 0;

        $subjectResults = $subjectResults ?? collect();
        $assignments = $assignments ?? collect();
        $upcomingExams = $upcomingExams ?? collect();
        $announcements = $announcements ?? collect();

        $performanceLabels = $performanceLabels ?? [];
        $performanceScores = $performanceScores ?? [];
    @endphp

    <style>
        .student-dashboard {
            padding: 25px;
            background: #f5f7fb;
            min-height: 100vh;
            color: #1f2937;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        .dashboard-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .dashboard-header h1 {
            font-size: 27px;
            margin: 0 0 8px;
            font-weight: 750;
        }

        .dashboard-header p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .student-id {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px 16px;
            color: #4b5563;
            font-size: 13px;
        }

        .student-id strong {
            color: #2563eb;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card,
        .panel {
            background: #fff;
            border: 1px solid #e9edf4;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .035);
        }

        .stat-card {
            padding: 20px;
            min-width: 0;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .stat-label {
            color: #6b7280;
            font-size: 13px;
        }

        .stat-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 22px;
        }

        .stat-card h2 {
            font-size: 27px;
            margin: 0 0 7px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .stat-card small {
            color: #6b7280;
            font-size: 12px;
        }

        .dashboard-columns {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(280px, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .panel {
            padding: 22px;
            margin-bottom: 20px;
            min-width: 0;
        }

        .panel:last-child {
            margin-bottom: 0;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .panel-heading h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
        }

        .panel-heading a {
            color: #2563eb;
            text-decoration: none;
            font-size: 13px;
        }

        .panel-heading a:hover {
            text-decoration: underline;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 480px;
        }

        .dashboard-table th {
            color: #6b7280;
            font-size: 12px;
            text-align: left;
            font-weight: 600;
            padding: 12px;
            background: #f8fafc;
            white-space: nowrap;
        }

        .dashboard-table td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
            vertical-align: middle;
        }

        .dashboard-table tbody tr:last-child td {
            border-bottom: none;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 650;
            background: #eff6ff;
            color: #1d4ed8;
            white-space: nowrap;
        }

        .status-success {
            background: #dcfce7;
            color: #166534;
        }

        .status-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .status-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .subject-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .subject-item {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .subject-info {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
        }

        .subject-info strong {
            font-weight: 650;
        }

        .subject-info span {
            color: #2563eb;
            font-weight: 700;
        }

        .progress-track {
            height: 8px;
            border-radius: 20px;
            background: #edf2f7;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: inherit;
            background: #3b82f6;
        }

        .announcement-item,
        .exam-item,
        .assignment-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 14px 0;
            border-bottom: 1px solid #edf0f5;
        }

        .announcement-item:last-child,
        .exam-item:last-child,
        .assignment-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .announcement-icon,
        .item-icon {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 19px;
        }

        .item-content {
            flex: 1;
            min-width: 0;
        }

        .item-content h3 {
            font-size: 13px;
            margin: 0 0 6px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .item-content p {
            color: #6b7280;
            font-size: 12px;
            line-height: 1.6;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .item-date {
            margin-top: 7px !important;
            color: #2563eb !important;
        }

        .empty-state {
            text-align: center;
            padding: 25px 10px;
            color: #6b7280;
            font-size: 13px;
        }

        .fee-card {
            background: #172554;
            color: #fff;
            border-radius: 14px;
            padding: 22px;
        }

        .fee-card .fee-label {
            color: #cbd5e1;
            font-size: 13px;
        }

        .fee-card h2 {
            font-size: 27px;
            margin: 10px 0;
            overflow-wrap: anywhere;
        }

        .fee-card p {
            color: #cbd5e1;
            font-size: 12px;
            margin: 0 0 18px;
        }

        .fee-link {
            display: inline-block;
            background: #fff;
            color: #172554;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .fee-link:hover {
            background: #dbeafe;
        }

        .chart-container {
            position: relative;
            width: 100%;
            height: 270px;
        }

        .profile-summary {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }

        .profile-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 800;
            font-size: 20px;
        }

        .profile-summary h3 {
            margin: 0 0 5px;
            font-size: 15px;
        }

        .profile-summary p {
            margin: 0;
            color: #6b7280;
            font-size: 12px;
        }

        .profile-details {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .profile-detail {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            font-size: 13px;
        }

        .profile-detail span {
            color: #6b7280;
        }

        .profile-detail strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        @media (max-width: 1100px) {
            .dashboard-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-columns {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .student-dashboard {
                padding: 15px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .dashboard-header h1 {
                font-size: 22px;
            }

            .panel {
                padding: 16px;
            }
        }
    </style>

    <main class="student-dashboard">

        {{-- Dashboard heading --}}
        <header class="dashboard-header">
            <div>
                <h1>Welcome back, {{ $firstName }}!</h1>
                <p>Here is an overview of your academic activities.</p>
            </div>

            <div class="student-id">
                Student ID:
                <strong>{{ $student->admission_no ?? 'Not assigned' }}</strong>
            </div>
        </header>

        {{-- Summary cards --}}
        <section class="dashboard-grid">

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Overall Average</span>
                    <span class="stat-icon material-icons">school</span>
                </div>
                <h2>{{ number_format((float) $average, 1) }}%</h2>
                <small>Based on available subject results</small>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Attendance</span>
                    <span class="stat-icon material-icons">event_available</span>
                </div>
                <h2>{{ number_format((float) $attendance, 1) }}%</h2>
                <small>Based on recorded attendance</small>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Assignments</span>
                    <span class="stat-icon material-icons">assignment</span>
                </div>
                <h2>{{ $activeAssignments ?? $assignments->count() }}</h2>
                <small>Assignments currently available</small>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Outstanding Fees</span>
                    <span class="stat-icon material-icons">account_balance_wallet</span>
                </div>
                <h2>₦{{ number_format((float) $balance, 2) }}</h2>
                <small>Remaining fee balance</small>
            </article>

        </section>

        {{-- Main dashboard columns --}}
        <section class="dashboard-columns">

            <div>

                {{-- Performance chart --}}
                <section class="panel">
                    <div class="panel-heading">
                        <h2>Academic Performance</h2>
                        <a href="{{ url('/student/subject-results') }}">View results</a>
                    </div>

                    <div class="chart-container">
                        <canvas id="performanceChart"></canvas>
                    </div>
                </section>

                {{-- Subject results --}}
                <section class="panel">
                    <div class="panel-heading">
                        <h2>Recent Subject Results</h2>
                        <a href="{{ url('/student/subject-results') }}">View all</a>
                    </div>

                    <div class="table-wrapper">
                        <table class="dashboard-table">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Score</th>
                                    <th>Grade</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subjectResults as $result)
                                    @php
                                        $score = (float) ($result->total_score ?? 0);
                                        $grade = $result->grade ?? '—';
                                    @endphp

                                    <tr>
                                        <td>
                                            {{ $result->subject->name ?? ($result->subject->subject_name ?? 'Subject') }}
                                        </td>
                                        <td>{{ number_format($score, 1) }}%</td>
                                        <td>
                                            <span class="status {{ $score >= 50 ? 'status-success' : 'status-danger' }}">
                                                {{ $grade }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $result->created_at ? $result->created_at->format('d M Y') : '—' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="empty-state">
                                            No subject results are available yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Assignments --}}
                <section class="panel">
                    <div class="panel-heading">
                        <h2>Assignments</h2>
                        <a href="{{ url('/student/assignments') }}">View all</a>
                    </div>

                    @forelse($assignments as $assignment)
                        <div class="assignment-item">
                            <div class="item-icon material-icons">assignment</div>

                            <div class="item-content">
                                <h3>{{ $assignment->title ?? 'Untitled assignment' }}</h3>

                                <p>
                                    {{ $assignment->instructions ?? 'Please check the assignment details.' }}
                                </p>

                                @if (!empty($assignment->due_date))
                                    <p class="item-date">
                                        Due:
                                        {{ \Illuminate\Support\Carbon::parse($assignment->due_date)->format('d M Y') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            There are no assignments to display.
                        </div>
                    @endforelse
                </section>

            </div>

            <div>

                {{-- Student profile --}}
                <section class="panel">
                    <div class="panel-heading">
                        <h2>My Profile</h2>
                        <a href="{{ route('profile.show') }}">View profile</a>
                    </div>

                    <div class="profile-summary">
                        <div class="profile-avatar">
                            {{ strtoupper(substr($firstName, 0, 1)) }}
                        </div>

                        <div>
                            <h3>{{ $fullName }}</h3>
                            <p>{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <div class="profile-details">
                        <div class="profile-detail">
                            <span>Student Number</span>
                            <strong>{{ $student->student_no ?? '—' }}</strong>
                        </div>

                        <div class="profile-detail">
                            <span>Class</span>
                            <strong>
                                {{ $schoolClass?->class_name ?? 'Not assigned' }}
                            </strong>
                        </div>

                        <div class="profile-detail">
                            <span>Status</span>
                            <strong>{{ ucfirst($student->status?->value ?? 'Active') }}</strong>

                        </div>
                    </div>
                </section>

                {{-- Upcoming examinations --}}
                <section class="panel">
                    <div class="panel-heading">
                        <h2>Upcoming Examinations</h2>
                        <a href="{{ url('/student/exams') }}">View all</a>
                    </div>

                    @forelse($upcomingExams as $exam)
                        <div class="exam-item">
                            <div class="item-icon material-icons">event</div>

                            <div class="item-content">
                                <h3>{{ $exam->title ?? ($exam->name ?? 'Examination') }}</h3>

                                <p>{{ $exam->instructions ?: 'Examination scheduled' }}</p>

                                @if (!empty($exam->start_date))
                                    <p class="item-date">
                                        {{ $exam->start_date->format('D, d M Y') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            No upcoming examinations have been scheduled.
                        </div>
                    @endforelse
                </section>

                {{-- Fee balance --}}
                <section class="fee-card">
                    <div class="fee-label">Outstanding Fee Balance</div>

                    <h2>₦{{ number_format((float) $balance, 2) }}</h2>

                    <p>
                        Total fees:
                        ₦{{ number_format((float) ($totalFees ?? 0), 2) }}
                        <br>
                        Paid:
                        ₦{{ number_format((float) ($paidFees ?? 0), 2) }}
                    </p>

                    <a class="fee-link" href="{{ route('student.invoices.index') }}">
                        View my invoices
                    </a>
                </section>

                {{-- Announcements --}}
                <section class="panel">
                    <div class="panel-heading">
                        <h2>Announcements</h2>
                        <a href="{{ url('/student/announcements') }}">View all</a>
                    </div>

                    @forelse($announcements as $announcement)
                        <div class="announcement-item">
                            <div class="announcement-icon material-icons">campaign</div>

                            <div class="item-content">
                                <h3>{{ $announcement->title }}</h3>

                                <p>
                                    {{ \Illuminate\Support\Str::limit($announcement->message ?? ($announcement->description ?? ''), 110) }}
                                </p>

                                @if ($announcement->created_at)
                                    <p class="item-date">
                                        {{ $announcement->created_at->format('d M Y') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            There are no announcements at the moment.
                        </div>
                    @endforelse
                </section>

            </div>
        </section>

    </main>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartElement = document.getElementById('performanceChart');

            if (!chartElement || typeof Chart === 'undefined') {
                return;
            }

            const labels = @json($performanceLabels);
            const scores = @json($performanceScores);

            new Chart(chartElement, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Score (%)',
                        data: scores,
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.12)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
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
        });
    </script>
@endsection
