@extends('layouts.admin')

@section('title', 'Attendance Reports')
<link rel="stylesheet" href="https://cloudflare.com">


@section('content')
    @php
        /*
         * Variables from AttendanceReportController@index:
         *   $attendanceReports  (paginator with academicYear and schoolClass loaded)
         *   $schoolClasses      (optional, used by the class filter)
         */
        $attendanceReports->withQueryString();

        $reportsOnPage = $attendanceReports->getCollection();

        $classOptions = isset($schoolClasses)
            ? $schoolClasses
            : $reportsOnPage->pluck('schoolClass')->filter()->unique('id')->sortBy('class_name');

        $terms = [
            'first_term' => 'First Term',
            'second_term' => 'Second Term',
            'third_term' => 'Third Term',
        ];

        $hasFilters = request()->hasAny(['search', 'school_class_id', 'term', 'from_date', 'to_date']);

        $latestReport = $reportsOnPage->filter(fn($report) => $report->created_at)->sortByDesc('created_at')->first();
        $classesOnPage = $reportsOnPage->pluck('school_class_id')->filter()->unique()->count();
    @endphp

    <style>
        .ar-page {
            --ar-primary: #2563eb;
            --ar-primary-dark: #1d4ed8;
            --ar-text: #111827;
            --ar-muted: #6b7280;
            --ar-label: #374151;
            --ar-surface: #ffffff;
            --ar-surface-alt: #f9fafb;
            --ar-border: #e5e7eb;
            --ar-border-strong: #d1d5db;
            --ar-radius: 14px;

            width: 100%;
            min-width: 0;
            padding: 28px;
            color: var(--ar-text);
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
        }

        .ar-page,
        .ar-page *,
        .ar-page *::before,
        .ar-page *::after {
            box-sizing: border-box;
        }

        .ar-page a {
            text-decoration: none;
        }

        /* Header */
        .ar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 26px;
        }

        .ar-heading {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .ar-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: #dbeafe;
            color: var(--ar-primary);
            font-size: 24px;
        }

        .ar-heading h1 {
            margin: 0 0 7px;
            font-size: 27px;
            font-weight: 700;
        }

        .ar-heading p {
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
            color: var(--ar-muted);
        }

        .ar-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 11px 17px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .2s ease;
        }

        .ar-btn-primary {
            background: var(--ar-primary);
            color: #fff;
        }

        .ar-btn-primary:hover {
            background: var(--ar-primary-dark);
            color: #fff;
        }

        /* Alerts */
        .ar-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.5;
        }

        .ar-alert-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        .ar-alert-danger {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        /* Stats */
        .ar-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .ar-stat-card {
            min-width: 0;
            padding: 21px;
            background: var(--ar-surface);
            border: 1px solid var(--ar-border);
            border-radius: var(--ar-radius);
            box-shadow: 0 1px 2px rgb(16 24 40 / 5%);
        }

        .ar-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }

        .ar-stat-label {
            font-size: 12px;
            font-weight: 600;
            line-height: 1.5;
            color: var(--ar-muted);
        }

        .ar-stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border-radius: 11px;
            font-size: 18px;
            font-weight: 700;
        }

        .ar-icon-blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .ar-icon-green {
            background: #ecfdf5;
            color: #059669;
        }

        .ar-icon-purple {
            background: #f5f3ff;
            color: #7c3aed;
        }

        .ar-icon-orange {
            background: #fffbeb;
            color: #d97706;
        }

        .ar-stat-value {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .ar-stat-note {
            display: block;
            margin-top: 8px;
            font-size: 11px;
            color: #9ca3af;
        }

        /* Panels */
        .ar-panel,
        .ar-table-panel {
            margin-bottom: 24px;
            overflow: hidden;
            background: var(--ar-surface);
            border: 1px solid var(--ar-border);
            border-radius: var(--ar-radius);
            box-shadow: 0 1px 2px rgb(16 24 40 / 5%);
        }

        .ar-panel-heading,
        .ar-table-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 19px 22px;
            border-bottom: 1px solid var(--ar-border);
        }

        .ar-panel-title,
        .ar-table-heading h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
        }

        .ar-panel-subtitle,
        .ar-table-heading p {
            margin: 5px 0 0;
            font-size: 12px;
            color: var(--ar-muted);
        }

        /* Filters (submitted to the controller) */
        .ar-filter-form {
            display: grid;
            grid-template-columns: minmax(180px, 1.6fr) repeat(4, minmax(0, 1fr)) auto;
            align-items: end;
            gap: 15px;
            padding: 22px;
        }

        .ar-form-group {
            min-width: 0;
        }

        .ar-form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 600;
            color: var(--ar-label);
        }

        .ar-input {
            display: block;
            width: 100%;
            min-width: 0;
            height: 43px;
            padding: 0 12px;
            border: 1px solid var(--ar-border-strong);
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: var(--ar-label);
            font-family: inherit;
            font-size: 12px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .ar-input:focus {
            border-color: var(--ar-primary);
            box-shadow: 0 0 0 3px rgb(37 99 235 / 12%);
        }

        .ar-filter-actions {
            display: flex;
            gap: 9px;
        }

        .ar-filter-btn,
        .ar-reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 43px;
            padding: 0 17px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
        }

        .ar-filter-btn {
            background: #111827;
            border: 1px solid #111827;
            color: #fff;
        }

        .ar-filter-btn:hover {
            background: #374151;
        }

        .ar-reset-btn {
            background: #fff;
            border: 1px solid var(--ar-border-strong);
            color: var(--ar-label);
        }

        .ar-reset-btn:hover {
            background: var(--ar-surface-alt);
        }

        /* Table */
        .ar-table-count {
            display: inline-flex;
            align-items: center;
            padding: 7px 11px;
            border-radius: 7px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 700;
        }

        .ar-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .ar-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
            text-align: left;
        }

        .ar-table th {
            padding: 15px 17px;
            border-bottom: 1px solid var(--ar-border);
            background: var(--ar-surface-alt);
            color: var(--ar-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .ar-table td {
            padding: 16px 17px;
            border-bottom: 1px solid #f0f2f5;
            color: var(--ar-label);
            font-size: 12px;
            vertical-align: middle;
        }

        .ar-table tbody tr:hover {
            background: #f8faff;
        }

        .ar-table tbody tr:last-child td {
            border-bottom: none;
        }

        .ar-report-id {
            display: inline-block;
            padding: 7px 9px;
            border-radius: 6px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .ar-report-title {
            display: block;
            max-width: 260px;
            margin-bottom: 5px;
            color: var(--ar-text);
            font-size: 12px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .ar-muted {
            display: block;
            font-size: 11px;
            line-height: 1.6;
            color: #9ca3af;
        }

        .ar-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .ar-badge-term {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .ar-badge-section {
            background: #f5f3ff;
            color: #6d28d9;
        }

        .ar-date-period {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--ar-label);
            white-space: nowrap;
        }

        .ar-date-period .ar-muted {
            margin-top: 4px;
            font-weight: 400;
        }

        /* Actions */
        .ar-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            white-space: nowrap;
        }

        .ar-action {
            padding: 0;
            border: none;
            background: none;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .ar-action:hover {
            text-decoration: underline;
        }

        .ar-action-view {
            color: #2563eb;
        }

        .ar-action-edit {
            color: #059669;
        }

        .ar-action-delete {
            color: #dc2626;
        }

        .ar-delete-form {
            display: inline-flex;
            margin: 0;
        }

        /* Empty state */
        .ar-empty {
            padding: 52px 20px !important;
            text-align: center;
        }

        .ar-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 16px;
            border-radius: 16px;
            background: #f3f4f6;
            color: var(--ar-muted);
            font-size: 24px;
        }

        .ar-empty strong {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: var(--ar-text);
        }

        .ar-empty p {
            margin: 0 0 18px;
            font-size: 12px;
            line-height: 1.7;
            color: var(--ar-muted);
        }

        /* Pagination */
        .ar-pagination {
            padding: 18px 22px;
            border-top: 1px solid var(--ar-border);
            overflow-x: auto;
        }

        .ar-pagination nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .ar-pagination svg {
            width: 17px;
            height: 17px;
        }

        .ar-pagination p {
            font-size: 12px;
        }

        /* Responsive */
        @media (max-width: 1250px) {
            .ar-filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .ar-form-group.search,
            .ar-filter-actions {
                grid-column: 1 / -1;
            }

            .ar-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .ar-page {
                padding: 18px 14px;
            }

            .ar-header {
                align-items: stretch;
                flex-direction: column;
            }

            .ar-header>.ar-btn {
                width: 100%;
            }

            .ar-panel-heading,
            .ar-table-heading,
            .ar-filter-form {
                padding: 16px;
            }

            .ar-pagination {
                padding: 15px;
            }
        }

        @media (max-width: 480px) {

            .ar-stats,
            .ar-filter-form {
                grid-template-columns: 1fr;
            }

            .ar-filter-actions {
                grid-column: auto;
            }

            .ar-filter-actions>* {
                flex: 1;
            }
        }
    </style>

    <div class="ar-page">

        {{-- Page header --}}
        <header class="ar-header">
            <div class="ar-heading">
                <div class="ar-heading-icon" aria-hidden="true"><i class="fa-solid fa-clipboard-user"></i></div>

                <div>
                    <h1>Attendance Reports</h1>
                    <p>Monitor, filter and manage student attendance reports.</p>
                </div>
            </div>

            <a href="{{ route('admin.attendanceReport.create') }}" class="ar-btn ar-btn-primary">

                Generate Report
            </a>
        </header>

        {{-- Messages --}}
        @if (session('success'))
            <div class="ar-alert ar-alert-success" role="status">
                <span aria-hidden="true"><i class="fa-solid fa-file-lines"></i></span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="ar-alert ar-alert-danger" role="alert">
                <span aria-hidden="true"></span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Summary cards --}}
        <section class="ar-stats">
            <article class="ar-stat-card">
                <div class="ar-stat-top">
                    <span class="ar-stat-label">Total Attendance Reports</span>
                    <div class="ar-stat-icon ar-icon-blue" aria-hidden="true"><i class="fa-solid fa-file-lines"></i></div>
                </div>
                <h2 class="ar-stat-value">{{ number_format($attendanceReports->total()) }}</h2>
                <span class="ar-stat-note">{{ $hasFilters ? 'Matching your filters' : 'Across all pages' }}</span>
            </article>

            <article class="ar-stat-card">
                <div class="ar-stat-top">
                    <span class="ar-stat-label">Reports on This Page</span>
                    <div class="ar-stat-icon ar-icon-green" aria-hidden="true"><i class="fa-solid fa-file"></i></div>
                </div>
                <h2 class="ar-stat-value">{{ number_format($attendanceReports->count()) }}</h2>
                <span class="ar-stat-note">Currently displayed records</span>
            </article>

            <article class="ar-stat-card">
                <div class="ar-stat-top">
                    <span class="ar-stat-label">Classes Represented</span>
                    <div class="ar-stat-icon ar-icon-purple" aria-hidden="true"><i class="fa-solid fa-star"></i></div>
                </div>
                <h2 class="ar-stat-value">{{ $classesOnPage }}</h2>
                <span class="ar-stat-note">Unique classes on this page</span>
            </article>

            <article class="ar-stat-card">
                <div class="ar-stat-top">
                    <span class="ar-stat-label">Latest Report Created</span>
                    <div class="ar-stat-icon ar-icon-orange" aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i>
                    </div>
                </div>
                <h2 class="ar-stat-value" style="font-size: 20px;">
                    {{ $latestReport?->created_at?->format('d M Y') ?? 'N/A' }}
                </h2>
                <span class="ar-stat-note">Latest on this page</span>
            </article>
        </section>

        {{-- Filters --}}
        <section class="ar-panel">
            <div class="ar-panel-heading">
                <div>
                    <h2 class="ar-panel-title">Filter Attendance Reports</h2>
                    <p class="ar-panel-subtitle">Narrow down reports by title, class, term or attendance period.</p>
                </div>
            </div>

            <form class="ar-filter-form" id="reportFilters" action="{{ route('admin.attendanceReport.index') }}"
                method="GET" role="search">

                <div class="ar-form-group search">
                    <label for="filterSearch">Report Title</label>
                    <input type="search" id="filterSearch" name="search" class="ar-input" value="{{ request('search') }}"
                        placeholder="Search by title...">
                </div>

                <div class="ar-form-group">
                    <label for="filterClass">School Class</label>
                    <select id="filterClass" name="school_class_id" class="ar-input">
                        <option value="">All Classes</option>
                        @foreach ($classOptions as $classOption)
                            <option value="{{ $classOption->id }}" @selected((string) request('school_class_id') === (string) $classOption->id)>
                                {{ $classOption->class_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="ar-form-group">
                    <label for="filterTerm">Academic Term</label>
                    <select id="filterTerm" name="term" class="ar-input">
                        <option value="">All Terms</option>
                        @foreach ($terms as $termValue => $termLabel)
                            <option value="{{ $termValue }}" @selected(request('term') === $termValue)>{{ $termLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="ar-form-group">
                    <label for="filterStart">From Date</label>
                    <input type="date" id="filterStart" name="from_date" class="ar-input"
                        value="{{ request('from_date') }}">
                </div>

                <div class="ar-form-group">
                    <label for="filterEnd">To Date</label>
                    <input type="date" id="filterEnd" name="to_date" class="ar-input" value="{{ request('to_date') }}">
                </div>

                <div class="ar-filter-actions">
                    <button type="submit" class="ar-filter-btn">Filter</button>
                    <a href="{{ route('admin.attendanceReport.index') }}" class="ar-reset-btn">Reset</a>
                </div>
            </form>
        </section>

        {{-- Reports table --}}
        <section class="ar-table-panel">

            <div class="ar-table-heading">
                <div>
                    <h2>Attendance Report Records</h2>
                    <p>View report details and manage saved reports.</p>
                </div>

                <span class="ar-table-count">{{ number_format($attendanceReports->total()) }} Total Reports</span>
            </div>

            <div class="ar-table-wrap">
                <table class="ar-table">
                    <thead>
                        <tr>

                            <th scope="col">Report ID</th>
                            <th scope="col">Report Information</th>
                            <th scope="col">Class</th>
                            <th scope="col">Term</th>
                            <th scope="col">Attendance Period</th>
                            <th scope="col">Section</th>
                            <th scope="col">Date Created</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($attendanceReports as $attendanceReport)
                            @php
                                $term = $attendanceReport->term;

                                if ($term instanceof \BackedEnum) {
                                    $termLabel = method_exists($term, 'label')
                                        ? $term->label()
                                        : \Illuminate\Support\Str::headline($term->value);
                                } else {
                                    $termLabel = \Illuminate\Support\Str::headline((string) $term);
                                }

                                $className = $attendanceReport->schoolClass?->class_name ?? 'Class unavailable';

                                $startDate = $attendanceReport->start_date
                                    ? \Illuminate\Support\Carbon::parse($attendanceReport->start_date)
                                    : null;

                                $endDate = $attendanceReport->end_date
                                    ? \Illuminate\Support\Carbon::parse($attendanceReport->end_date)
                                    : null;

                                $academicYear =
                                    $attendanceReport->academicYear?->name ??
                                    ($attendanceReport->academicYear?->academic_year ??
                                        ($attendanceReport->academicYear?->year ?? 'Academic year unavailable'));
                            @endphp

                            <tr>
                                <td>
                                    <span class="ar-report-id">
                                        AR-{{ str_pad((string) $attendanceReport->id, 4, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="ar-report-title">{{ $attendanceReport->report_title }}</span>
                                    <span class="ar-muted">{{ $academicYear }}</span>
                                </td>

                                <td>{{ $className }}</td>

                                <td>
                                    @if ($termLabel !== '')
                                        <span class="ar-badge ar-badge-term">{{ $termLabel }}</span>
                                    @else
                                        <span class="ar-muted">—</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($startDate && $endDate)
                                        <span class="ar-date-period">
                                            {{ $startDate->format('d M Y') }}
                                            <span class="ar-muted">to {{ $endDate->format('d M Y') }}</span>
                                        </span>
                                    @else
                                        <span class="ar-muted">Not specified</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($attendanceReport->section)
                                        <span class="ar-badge ar-badge-section">
                                            Section {{ $attendanceReport->section }}
                                        </span>
                                    @else
                                        <span class="ar-muted">All sections</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($attendanceReport->created_at)
                                        <span class="ar-date-period">
                                            {{ $attendanceReport->created_at->format('d M Y') }}
                                        </span>
                                        <span class="ar-muted">{{ $attendanceReport->created_at->format('h:i A') }}</span>
                                    @else
                                        <span class="ar-muted">N/A</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="ar-actions">
                                        <a href="{{ route('admin.attendanceReport.show', $attendanceReport) }}"
                                            class="ar-action ar-action-view"><i class="fa-regular fa-eye"></i></a>

                                        <a href="{{ route('admin.attendanceReport.edit', $attendanceReport) }}"
                                            class="ar-action ar-action-edit"><i class="fa-solid fa-pen"></i></a>

                                        <form action="{{ route('admin.attendanceReport.destroy', $attendanceReport) }}"
                                            method="POST" class="ar-delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this attendance report?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="ar-action ar-action-delete"><i
                                                    class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="ar-empty">
                                    <div class="ar-empty-icon" aria-hidden="true">▤</div>

                                    @if ($hasFilters)
                                        <strong>No matching reports</strong>
                                        <p>No reports match your selected filters. Try adjusting the title, class, term or
                                            date range.</p>

                                        <a href="{{ route('admin.attendanceReport.index') }}"
                                            class="ar-btn ar-btn-primary">Clear Filters</a>
                                    @else
                                        <strong>No attendance reports found</strong>
                                        <p>You haven't created any attendance reports yet. Create your first report to get
                                            started.</p>

                                        <a href="{{ route('admin.attendanceReport.create') }}"
                                            class="ar-btn ar-btn-primary">
                                            <span aria-hidden="true">+</span> Generate Report
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($attendanceReports->hasPages())
                <div class="ar-pagination">
                    {{ $attendanceReports->links() }}
                </div>
            @endif
        </section>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('reportFilters');

            if (!form) {
                return;
            }

            const startDate = document.getElementById('filterStart');
            const endDate = document.getElementById('filterEnd');

            // Selects and dates submit to the controller as soon as they change.
            ['filterClass', 'filterTerm'].forEach(function(id) {
                document.getElementById(id).addEventListener('change', function() {
                    form.requestSubmit();
                });
            });

            function validateDates() {
                endDate.min = startDate.value || '';
                startDate.max = endDate.value || '';

                endDate.setCustomValidity(
                    startDate.value && endDate.value && endDate.value < startDate.value ?
                    'The To Date cannot be earlier than the From Date.' :
                    ''
                );
            }

            [startDate, endDate].forEach(function(input) {
                input.addEventListener('change', function() {
                    validateDates();

                    if (form.checkValidity()) {
                        form.requestSubmit();
                    } else {
                        form.reportValidity();
                    }
                });
            });

            validateDates();
        });
    </script>
@endsection
