@extends('layouts.parent')

@section('title', 'Attendance Details')

@section('content')

    @php
        use Illuminate\Support\Facades\Route;

        $indexRoute = Route::has('parent.attendance.index') ? 'parent.attendance.index' : null;
        $showRoute = Route::has('parent.attendance.show') ? 'parent.attendance.show' : null;

        $name = trim(($child->first_name ?? '') . ' ' . ($child->last_name ?? ''));
        $name = $name !== '' ? $name : 'Student';

        $initials = collect(explode(' ', $name))
            ->filter()
            ->take(2)
            ->map(fn($p) => strtoupper(substr($p, 0, 1)))
            ->implode('');

        $formatDate = function ($value, string $format) {
            $time = $value ? strtotime((string) $value) : false;

            return $time ? date($format, $time) : '—';
        };

        $statusOf = fn($record) => strtolower((string) $record->getRawOriginal('status'));

        $rate = max(0, min(100, (float) $attendanceRate));
        $rateColor = $rate >= 90 ? '#059669' : ($rate >= 75 ? '#d97706' : '#dc2626');
    @endphp

    <style>
        .att-show {
            padding: 30px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .att-show * {
            box-sizing: border-box;
        }

        .att-show a {
            text-decoration: none;
            color: inherit;
        }

        .att-show .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .att-show .page-header h1 {
            font-size: 25px;
            margin: 0 0 5px;
        }

        .att-show .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .att-show .btn {
            border: none;
            padding: 11px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
        }

        .att-show .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .att-show .btn-secondary:hover {
            background: #d1d5db;
        }

        .att-show .student-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .att-show .student-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #eef2ff;
            color: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: bold;
            flex-shrink: 0;
            overflow: hidden;
        }

        .att-show .student-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .att-show .student-info h2 {
            font-size: 21px;
            margin: 0 0 5px;
        }

        .att-show .student-info p {
            color: #6b7280;
            font-size: 13px;
            margin: 3px 0 0;
        }

        .att-show .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 20px;
        }

        .att-show .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
        }

        .att-show .stat-label {
            color: #6b7280;
            font-size: 13px;
        }

        .att-show .stat-card h2 {
            font-size: 27px;
            margin: 8px 0 0;
        }

        .att-show .present-text {
            color: #059669;
        }

        .att-show .absent-text {
            color: #dc2626;
        }

        .att-show .late-text {
            color: #d97706;
        }

        .att-show .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .att-show .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .att-show .card-header h3 {
            font-size: 17px;
            margin: 0;
        }

        .att-show .card-body {
            padding: 22px;
        }

        .att-show .progress-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .att-show .progress {
            height: 10px;
            background: #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .att-show .progress-bar {
            height: 100%;
            border-radius: 10px;
        }

        .att-show select {
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 10px 12px;
            outline: none;
            background: #fff;
            font-size: 13px;
        }

        .att-show select:focus {
            border-color: #4f46e5;
        }

        .att-show .table-container {
            overflow-x: auto;
        }

        .att-show table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        .att-show th,
        .att-show td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .att-show th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
        }

        .att-show .muted {
            color: #9ca3af;
            font-size: 12px;
            margin-top: 3px;
        }

        .att-show .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .att-show .badge.present {
            background: #dcfce7;
            color: #166534;
        }

        .att-show .badge.absent {
            background: #fee2e2;
            color: #991b1b;
        }

        .att-show .badge.late {
            background: #fef3c7;
            color: #92400e;
        }

        .att-show .badge.other {
            background: #f3f4f6;
            color: #374151;
        }

        .att-show .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: #6b7280;
        }

        .att-show .empty-state strong {
            display: block;
            color: #374151;
            margin-bottom: 7px;
            font-size: 15px;
        }

        .att-show .pagination-bar {
            padding: 16px 20px;
        }

        @media (max-width: 1000px) {
            .att-show .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .att-show {
                padding: 15px;
            }

            .att-show .stats {
                grid-template-columns: 1fr;
            }

            .att-show .student-card {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <main class="att-show">

        <div class="page-header">
            <div>
                <h1>Attendance Details</h1>
                <p>Complete attendance history and statistics for {{ $name }}.</p>
            </div>

            @if ($indexRoute)
                <a href="{{ route($indexRoute) }}" class="btn btn-secondary">← Back</a>
            @endif
        </div>

        {{-- CHILD --}}
        <div class="student-card">
            <div class="student-avatar">
                @if ($child->photo)
                    <img src="{{ asset('storage/' . $child->photo) }}" alt="{{ $name }}">
                @else
                    {{ $initials !== '' ? $initials : 'ST' }}
                @endif
            </div>

            <div class="student-info">
                <h2>{{ $name }}</h2>
                <p>Admission No: {{ $child->admission_no ?? 'N/A' }}</p>
                <p>Class: {{ $child->schoolClass->name ?? 'Not assigned' }}</p>
            </div>
        </div>

        {{-- STATISTICS --}}
        <div class="stats">
            <div class="stat-card">
                <span class="stat-label">Present</span>
                <h2 class="present-text">{{ $presentCount }}</h2>
            </div>

            <div class="stat-card">
                <span class="stat-label">Absent</span>
                <h2 class="absent-text">{{ $absentCount }}</h2>
            </div>

            <div class="stat-card">
                <span class="stat-label">Late</span>
                <h2 class="late-text">{{ $lateCount }}</h2>
            </div>

            <div class="stat-card">
                <span class="stat-label">Attendance Rate</span>
                <h2>{{ number_format($rate, 1) }}%</h2>
            </div>
        </div>

        {{-- PROGRESS --}}
        <div class="card">
            <div class="card-header">
                <h3>Attendance Progress</h3>
            </div>

            <div class="card-body">
                <div class="progress-info">
                    <span>{{ $month !== '' ? 'Attendance for ' . $formatDate($month . '-01', 'F Y') : 'Overall attendance' }}</span>
                    <strong>{{ number_format($rate, 1) }}%</strong>
                </div>

                <div class="progress">
                    <div class="progress-bar" style="width: {{ $rate }}%; background: {{ $rateColor }};"></div>
                </div>
            </div>
        </div>

        {{-- HISTORY --}}
        <div class="card">
            <div class="card-header">
                <h3>Attendance History</h3>

                @if ($showRoute)
                    <form method="GET" action="{{ route($showRoute, $child->id) }}">
                        <select name="month" onchange="this.form.submit()" aria-label="Filter by month">
                            <option value="">All Months</option>

                            @foreach ($months as $m)
                                <option value="{{ $m }}" @selected($month === $m)>
                                    {{ $formatDate($m . '-01', 'F Y') }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Class</th>
                            <th>Check-in</th>
                            <th>Status</th>
                            <th>Note</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($records as $record)
                            @php
                                $status = $statusOf($record);
                                $badge = in_array($status, ['present', 'absent', 'late'], true) ? $status : 'other';
                                $dateValue = $record->{$dateColumn} ?? $record->created_at;
                                $checkIn = $record->check_in ?? ($record->time_in ?? null);
                                $note = $record->remarks ?? ($record->note ?? null);
                            @endphp

                            <tr>
                                <td>
                                    {{ $formatDate($dateValue, 'd M Y') }}
                                    <div class="muted">{{ $formatDate($dateValue, 'l') }}</div>
                                </td>

                                <td>{{ $child->schoolClass->name ?? '—' }}</td>

                                <td>{{ filled($checkIn) ? $formatDate($checkIn, 'h:i A') : '—' }}</td>

                                <td><span class="badge {{ $badge }}">{{ ucfirst($status ?: 'unknown') }}</span>
                                </td>

                                <td>{{ filled($note) ? $note : '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <strong>No attendance records found</strong>
                                        {{ $month !== '' ? 'There are no records for this month.' : 'Attendance has not been recorded yet.' }}
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-bar">{{ $records->onEachSide(1)->links() }}</div>
        </div>

    </main>

@endsection
