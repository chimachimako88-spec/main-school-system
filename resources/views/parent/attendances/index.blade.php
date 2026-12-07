@extends('layouts.parent')

@section('title', 'Attendance')

@section('content')

    @php
        use Illuminate\Support\Facades\Route;

        $indexRoute = Route::has('parent.attendance.index') ? 'parent.attendance.index' : null;
        $hasFilters = request()->hasAny(['student_id', 'status', 'from_date', 'to_date']);

        $formatDate = function ($value, string $format) {
            $time = $value ? strtotime((string) $value) : false;

            return $time ? date($format, $time) : '—';
        };

        $statusOf = fn($record) => strtolower((string) $record->getRawOriginal('status'));
    @endphp

    <style>
        .att-page {
            padding: 30px;
            color: #1f2937;
            font-family: Arial, Helvetica, sans-serif;
        }

        .att-page * {
            box-sizing: border-box;
        }

        .att-page a {
            text-decoration: none;
            color: inherit;
        }

        .att-page .page-header {
            margin-bottom: 25px;
        }

        .att-page .page-header h1 {
            font-size: 25px;
            margin: 0 0 5px;
        }

        .att-page .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .att-page .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .att-page .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
        }

        .att-page .stat-label {
            color: #6b7280;
            font-size: 13px;
        }

        .att-page .stat-card h3 {
            font-size: 27px;
            margin: 8px 0 0;
        }

        .att-page .stat-card.present h3 {
            color: #166534;
        }

        .att-page .stat-card.absent h3 {
            color: #991b1b;
        }

        .att-page .stat-card.late h3 {
            color: #92400e;
        }

        .att-page .stat-card.rate h3 {
            color: #4f46e5;
        }

        .att-page .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .att-page .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .att-page .card-header h3 {
            font-size: 17px;
            margin: 0;
        }

        .att-page .card-header span {
            color: #6b7280;
            font-size: 12px;
        }

        .att-page .filters {
            padding: 18px 20px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .att-page .filters label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .att-page input,
        .att-page select {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 10px 12px;
            outline: none;
            background: #fff;
            font-size: 13px;
        }

        .att-page input:focus,
        .att-page select:focus {
            border-color: #4f46e5;
        }

        .att-page .filter-actions {
            padding: 0 20px 18px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .att-page .btn {
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
        }

        .att-page .btn-primary {
            background: #4f46e5;
            color: #fff;
        }

        .att-page .btn-primary:hover {
            background: #4338ca;
        }

        .att-page .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .att-page .table-container {
            overflow-x: auto;
        }

        .att-page table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        .att-page th,
        .att-page td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .att-page th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .att-page tbody tr:hover td {
            background: #fafafa;
        }

        .att-page .student {
            font-weight: 600;
        }

        .att-page .class-name {
            color: #4f46e5;
            font-weight: 600;
        }

        .att-page .muted {
            color: #9ca3af;
            font-size: 12px;
            margin-top: 3px;
        }

        .att-page .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .att-page .badge.present {
            background: #dcfce7;
            color: #166534;
        }

        .att-page .badge.absent {
            background: #fee2e2;
            color: #991b1b;
        }

        .att-page .badge.late {
            background: #fef3c7;
            color: #92400e;
        }

        .att-page .badge.other {
            background: #f3f4f6;
            color: #374151;
        }

        .att-page .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: #6b7280;
        }

        .att-page .empty-state strong {
            display: block;
            color: #374151;
            margin-bottom: 7px;
            font-size: 15px;
        }

        .att-page .pagination-bar {
            padding: 16px 20px;
        }

        @media (max-width: 1050px) {

            .att-page .stats,
            .att-page .filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .att-page {
                padding: 15px;
            }

            .att-page .stats,
            .att-page .filters {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <main class="att-page">

        <div class="page-header">
            <h1>My Children's Attendance</h1>
            <p>A day-by-day record of your children's school attendance.</p>
        </div>

        @if ($children->isEmpty())
            <div class="card">
                <div class="empty-state">
                    <strong>No children linked to your account</strong>
                    Please contact the school office to link your children to your parent profile.
                </div>
            </div>
        @else
            {{-- STATISTICS --}}
            <div class="stats">
                <div class="stat-card present">
                    <span class="stat-label">Days Present</span>
                    <h3>{{ $presentCount }}</h3>
                </div>

                <div class="stat-card absent">
                    <span class="stat-label">Days Absent</span>
                    <h3>{{ $absentCount }}</h3>
                </div>

                <div class="stat-card late">
                    <span class="stat-label">Days Late</span>
                    <h3>{{ $lateCount }}</h3>
                </div>

                <div class="stat-card rate">
                    <span class="stat-label">Attendance Rate</span>
                    <h3>{{ number_format((float) $attendanceRate, 1) }}%</h3>
                </div>
            </div>

            {{-- FILTERS --}}
            <div class="card">
                <form method="GET" action="{{ $indexRoute ? route($indexRoute) : '#' }}">
                    <div class="filters">
                        <div>
                            <label for="student_id">Child</label>
                            <select name="student_id" id="student_id">
                                <option value="">All my children</option>

                                @foreach ($children as $child)
                                    <option value="{{ $child->id }}" @selected((string) request('student_id') === (string) $child->id)>
                                        {{ trim($child->first_name . ' ' . $child->last_name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="status">Status</label>
                            <select name="status" id="status">
                                <option value="">All statuses</option>
                                <option value="present" @selected(request('status') === 'present')>Present</option>
                                <option value="absent" @selected(request('status') === 'absent')>Absent</option>
                                <option value="late" @selected(request('status') === 'late')>Late</option>
                                <option value="excused" @selected(request('status') === 'excused')>Excused</option>
                            </select>
                        </div>

                        <div>
                            <label for="from_date">From</label>
                            <input type="date" id="from_date" name="from_date" value="{{ request('from_date') }}">
                        </div>

                        <div>
                            <label for="to_date">To</label>
                            <input type="date" id="to_date" name="to_date" value="{{ request('to_date') }}">
                        </div>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>

                        @if ($hasFilters && $indexRoute)
                            <a href="{{ route($indexRoute) }}" class="btn btn-secondary">Clear</a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- DAILY RECORDS --}}
            <div class="card">
                <div class="card-header">
                    <h3>Daily Attendance</h3>
                    <span>{{ $records->total() }}
                        {{ \Illuminate\Support\Str::plural('record', $records->total()) }}</span>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Child</th>
                                <th>Class</th>
                                <th>Status</th>
                                <th>Note</th>
                                <th>Details</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($records as $record)
                                @php
                                    $student = $record->student;
                                    $status = $statusOf($record);
                                    $badge = in_array($status, ['present', 'absent', 'late'], true) ? $status : 'other';
                                    $dateValue = $record->attendance?->attendance_date ?? $record->created_at;
                                    $note = $record->remarks ?? ($record->note ?? null);
                                @endphp

                                <tr>
                                    <td>
                                        {{ $formatDate($dateValue, 'd M Y') }}
                                        <div class="muted">{{ $formatDate($dateValue, 'l') }}</div>
                                    </td>

                                    <td class="student">
                                        {{ trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) ?: 'Student' }}
                                        <div class="muted">{{ $student->admission_no ?? '' }}</div>
                                    </td>

                                    <td class="class-name">{{ $student->schoolClass->class_name ?? '—' }}</td>

                                    <td><span class="badge {{ $badge }}">{{ ucfirst($status ?: 'unknown') }}</span>
                                    </td>

                                    <td>{{ filled($note) ? $note : '—' }}</td>
                                    <td><a href="{{ route('parent.attendances.show', $record->id) }}">View details</a></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <strong>No attendance records found</strong>
                                            {{ $hasFilters ? 'No records match your filters.' : 'Attendance has not been recorded yet.' }}
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination-bar">{{ $records->onEachSide(1)->links() }}</div>
            </div>

        @endif

    </main>

@endsection
