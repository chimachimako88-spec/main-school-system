@extends('layouts.admin')

@section('title', 'Academic Years')

@section('content')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://cloudflare.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @php
        /*
        |--------------------------------------------------------------------------
        | Students per academic year (chart data)
        |--------------------------------------------------------------------------
        | $studentsPerYear is supplied by the controller as [year name => students],
        | ordered oldest to newest. Nothing is invented when it is missing.
        */
        $studentsPerYear = (array) ($studentsPerYear ?? []);
        $chartLabels = array_map('strval', array_keys($studentsPerYear));
        $chartCounts = array_map('intval', array_values($studentsPerYear));

        $hasChartData = count($chartCounts) > 0;
        $peakCount = $hasChartData ? max($chartCounts) : 0;
        $peakLabel = $hasChartData ? $chartLabels[array_search($peakCount, $chartCounts, true)] : null;
        $averageCount = $hasChartData ? (int) round(array_sum($chartCounts) / count($chartCounts)) : 0;

        $latestCount = $hasChartData ? end($chartCounts) : 0;
        $previousCount = count($chartCounts) > 1 ? $chartCounts[count($chartCounts) - 2] : null;

        $changeLabel = null;
        $changeTone = 'neutral';

        if ($previousCount !== null) {
            if ($previousCount > 0) {
                $change = (($latestCount - $previousCount) / $previousCount) * 100;
                $changeLabel = ($change > 0 ? '+' : ($change < 0 ? '−' : '')) . number_format(abs($change), 1) . '%';
                $changeTone = $change > 0 ? 'positive' : ($change < 0 ? 'negative' : 'neutral');
            } else {
                $changeLabel = $latestCount > 0 ? 'New' : '0.0%';
                $changeTone = $latestCount > 0 ? 'positive' : 'neutral';
            }
        }

        $currentYearName = $currentYear?->name ?? null;
    @endphp

    <style>
        .academic-page {
            width: 100%;
            min-width: 0;
            padding: 26px;
            color: #1f2937;
            font-family: 'Inter', Arial, sans-serif;
        }

        .academic-page *,
        .academic-page *::before,
        .academic-page *::after {
            box-sizing: border-box;
        }

        .academic-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .academic-heading h1 {
            margin: 0 0 8px;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.6px;
            color: #111827;
        }

        .academic-heading p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }

        .academic-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            min-height: 42px;
            padding: 11px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: background .2s ease, transform .2s ease;
        }

        .academic-btn:hover {
            transform: translateY(-1px);
        }

        .academic-btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .academic-btn-primary:hover {
            background: #1d4ed8;
        }

        .academic-btn-light {
            background: #f3f4f6;
            color: #374151;
            border-color: #e5e7eb;
        }

        .academic-btn-light:hover {
            background: #e5e7eb;
        }

        /* --------------------------------------------------
                                                                                                           STAT CARDS (compact)
                                                                                                        -------------------------------------------------- */

        .academic-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .academic-stat-card {
            position: relative;
            min-width: 0;
            padding: 15px 16px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
            box-shadow: 0 2px 7px rgba(15, 23, 42, .025);
        }

        .academic-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 11px;
        }

        .academic-stat-label {
            margin: 0 0 6px;
            color: #6b7280;
            font-size: 11px;
            font-weight: 600;
        }

        .academic-stat-value {
            margin: 0;
            color: #111827;
            font-size: 22px;
            line-height: 1.2;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .academic-stat-value.year-name {
            font-size: 16px;
            line-height: 1.45;
        }

        .academic-stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 9px;
            font-size: 17px;
            font-weight: 700;
        }

        .icon-blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .icon-green {
            background: #ecfdf5;
            color: #059669;
        }

        .icon-purple {
            background: #f5f3ff;
            color: #7c3aed;
        }

        .icon-orange {
            background: #fff7ed;
            color: #ea580c;
        }

        .academic-stat-footer {
            padding-top: 9px;
            border-top: 1px solid #f3f4f6;
            color: #9ca3af;
            font-size: 10px;
        }

        /* --------------------------------------------------
                                                                                                           STUDENTS PER YEAR CHART
                                                                                                        -------------------------------------------------- */

        .academic-chart-card {
            padding: 16px 20px;
            margin-bottom: 22px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .academic-chart-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .academic-chart-header h3 {
            margin: 0 0 5px;
            color: #111827;
            font-size: 15px;
            font-weight: 700;
        }

        .academic-chart-header p {
            margin: 0;
            color: #9ca3af;
            font-size: 12px;
        }

        .academic-chart-summary {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .chart-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 10px;
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            background: #f9fafb;
            color: #4b5563;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .chart-pill strong {
            color: #111827;
            font-weight: 700;
        }

        .chart-pill.positive {
            background: #dcfce7;
            border-color: #bbf7d0;
            color: #166534;
        }

        .chart-pill.negative {
            background: #fee2e2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .academic-chart-container {
            position: relative;
            width: 100%;
            height: 170px;
        }

        .academic-chart-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 120px;
            border: 1px dashed #e5e7eb;
            border-radius: 10px;
            color: #9ca3af;
            font-size: 12px;
            text-align: center;
        }

        .academic-chart-empty strong {
            margin-bottom: 6px;
            color: #4b5563;
            font-size: 13px;
        }

        /* --------------------------------------------------
                                                                                                           ALERTS
                                                                                                        -------------------------------------------------- */

        .academic-alert {
            padding: 14px 16px;
            margin-bottom: 20px;
            border-radius: 9px;
            font-size: 13px;
            line-height: 1.6;
        }

        .academic-alert-success {
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .academic-alert-error {
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .academic-alert ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        /* --------------------------------------------------
                                                                                                           FILTERS
                                                                                                        -------------------------------------------------- */

        .academic-filter-card {
            padding: 20px;
            margin-bottom: 22px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .academic-filter-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }

        .academic-filter-heading h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #111827;
        }

        .academic-filter-heading p {
            margin: 0;
            color: #9ca3af;
            font-size: 12px;
        }

        .academic-filters {
            display: grid;
            grid-template-columns: minmax(200px, 1.5fr) repeat(2, minmax(140px, .8fr)) auto auto;
            align-items: end;
            gap: 12px;
        }

        .academic-filter-field {
            min-width: 0;
        }

        .academic-filter-field label {
            display: block;
            margin-bottom: 7px;
            color: #4b5563;
            font-size: 12px;
            font-weight: 600;
        }

        .academic-filter-field input,
        .academic-filter-field select {
            width: 100%;
            min-width: 0;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #374151;
            font-family: inherit;
            font-size: 13px;
        }

        .academic-filter-field input:focus,
        .academic-filter-field select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        /* --------------------------------------------------
                                                                                                           TABLE
                                                                                                        -------------------------------------------------- */

        .academic-table-card {
            overflow: hidden;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .academic-table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 20px 22px;
            border-bottom: 1px solid #e5e7eb;
        }

        .academic-table-header h3 {
            margin: 0 0 5px;
            color: #111827;
            font-size: 15px;
            font-weight: 700;
        }

        .academic-table-header p {
            margin: 0;
            color: #9ca3af;
            font-size: 12px;
        }

        .academic-record-count {
            padding: 7px 11px;
            border: 1px solid #e5e7eb;
            border-radius: 7px;
            background: #f9fafb;
            color: #4b5563;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .academic-table-wrapper {
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
        }

        .academic-table-wrapper::-webkit-scrollbar {
            height: 8px;
        }

        .academic-table-wrapper::-webkit-scrollbar-track {
            background: #f3f4f6;
        }

        .academic-table-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 8px;
        }

        .academic-table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        .academic-table th,
        .academic-table td {
            white-space: nowrap;
        }

        .academic-table thead th {
            padding: 14px 18px;
            background: #f9fafb;
            color: #6b7280;
            text-align: left;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .55px;
            white-space: nowrap;
            border-bottom: 1px solid #e5e7eb;
        }

        .academic-table tbody td {
            padding: 16px 18px;
            color: #4b5563;
            font-size: 12px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .academic-table tbody tr:last-child td {
            border-bottom: none;
        }

        .academic-table tbody tr:hover td {
            background: #fafcff;
        }

        .academic-year-cell {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 170px;
        }

        .academic-year-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 9px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 18px;
        }

        .academic-year-name {
            display: block;
            margin-bottom: 4px;
            color: #111827;
            font-size: 13px;
            font-weight: 700;
        }

        .academic-year-subtitle {
            display: block;
            color: #9ca3af;
            font-size: 11px;
        }

        .academic-id {
            color: #9ca3af;
            font-weight: 600;
        }

        .academic-students {
            color: #111827;
            font-weight: 700;
        }

        .academic-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .academic-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .academic-badge-active {
            background: #dcfce7;
            color: #15803d;
        }

        .academic-badge-inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .academic-badge-current {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .academic-badge-previous {
            background: #f3f4f6;
            color: #6b7280;
        }

        .academic-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: nowrap;
        }

        .academic-action {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 30px;
            padding: 7px 9px;
            border: 0;
            border-radius: 6px;
            text-decoration: none;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .academic-action-view {
            background: #eff6ff;
            color: #2563eb;
        }

        .academic-action-edit {
            background: #fef3c7;
            color: #92400e;
        }

        .academic-action-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .academic-action-current {
            background: #dcfce7;
            color: #166534;
        }

        .academic-action:hover {
            filter: brightness(.97);
        }

        .academic-inline-form {
            display: inline-flex;
            margin: 0;
        }

        .academic-empty {
            padding: 55px 20px !important;
            text-align: center;
        }

        .academic-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 55px;
            height: 55px;
            margin: 0 auto 15px;
            border-radius: 14px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 24px;
        }

        .academic-empty strong {
            display: block;
            margin-bottom: 7px;
            color: #111827;
            font-size: 14px;
        }

        .academic-empty p {
            margin: 0;
            color: #9ca3af;
            font-size: 12px;
        }

        .academic-pagination {
            padding: 18px 22px;
            border-top: 1px solid #e5e7eb;
        }

        .academic-pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 1200px) {
            .academic-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .academic-filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .academic-page {
                padding: 16px;
            }

            .academic-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .academic-header>a {
                width: 100%;
            }

            .academic-stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .academic-chart-card {
                padding: 16px;
            }

            .academic-chart-container {
                height: 150px;
            }

            .academic-filter-card {
                padding: 16px;
            }

            .academic-filters {
                grid-template-columns: 1fr;
            }

            .academic-table-header {
                padding: 16px;
            }

            .academic-pagination {
                padding: 16px;
                overflow-x: auto;
            }
        }
    </style>

    <main class="academic-page">

        {{-- Page Header --}}
        <header class="academic-header">
            <div class="academic-heading">
                <h1>Academic Years</h1>
                <p>Manage academic sessions, monitor active years, and select the current session.</p>
            </div>

            <a href="{{ route('admin.academic-years.create') }}" class="academic-btn academic-btn-primary">
                Create academic year
            </a>
        </header>

        {{-- Success Message --}}
        @if (session('status'))
            <div class="academic-alert academic-alert-success">
                {{ session('status') }}
            </div>
        @endif

        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="academic-alert academic-alert-error">
                <strong>Please review the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Statistics --}}
        <section class="academic-stats">

            <article class="academic-stat-card">
                <div class="academic-stat-top">
                    <div>
                        <p class="academic-stat-label">Total Academic Years</p>
                        <h2 class="academic-stat-value">{{ $totalYears }}</h2>
                    </div>
                    <i class="fa-regular fa-calendar"></i>
                </div>

            </article>

            <article class="academic-stat-card">
                <div class="academic-stat-top">
                    <div>
                        <p class="academic-stat-label">Active Years</p>
                        <h2 class="academic-stat-value">{{ $activeYears }}</h2>
                    </div>
                    <i class="fa-solid fa-square-check"></i>
                </div>

            </article>

            <article class="academic-stat-card">
                <div class="academic-stat-top">
                    <div>
                        <p class="academic-stat-label">Current Academic Year</p>
                        <h2 class="academic-stat-value year-name">
                            {{ $currentYear?->name ?? 'Not Set' }}
                        </h2>
                    </div>
                    <i class="fa-solid fa-toggle-on"></i>
                </div>

            </article>

            <article class="academic-stat-card">
                <div class="academic-stat-top">
                    <div>
                        <p class="academic-stat-label">Inactive Years</p>
                        <h2 class="academic-stat-value">{{ $inactiveYears }}</h2>
                    </div>
                    <i class="fa-solid fa-square-xmark"></i>
                </div>

            </article>

        </section>

        {{-- Students per academic year chart --}}
        <section class="academic-chart-card">
            <div class="academic-chart-header">
                <div>
                    <h3>Students per Academic Year</h3>
                    <p>Number of students enrolled in the school each academic session.</p>
                </div>

                @if ($hasChartData)
                    <div class="academic-chart-summary">
                        <span class="chart-pill">Peak: <strong>{{ $peakLabel }}</strong>
                            ({{ number_format($peakCount) }})</span>
                        <span class="chart-pill">Average: <strong>{{ number_format($averageCount) }}</strong></span>

                        @if ($changeLabel)
                            <span class="chart-pill {{ $changeTone }}">
                                {{ $changeLabel }} vs previous year
                            </span>
                        @endif
                    </div>
                @endif
            </div>

            @if ($hasChartData)
                <div class="academic-chart-container">
                    <canvas id="studentsPerYearChart"></canvas>
                </div>
            @else
                <div class="academic-chart-empty">
                    <strong>No student data yet</strong>
                    Student totals will appear here once students are linked to academic years.
                </div>
            @endif
        </section>

        {{-- Filters --}}
        <section class="academic-filter-card">
            <div class="academic-filter-heading">
                <h3>Search &amp; Filter</h3>
                <p>Find a specific academic session</p>
            </div>

            <form action="{{ route('admin.academic-years.index') }}" method="GET" class="academic-filters">

                <div class="academic-filter-field">
                    <label for="search">Search</label>
                    <input type="search" name="search" id="search" value="{{ $search }}"
                        placeholder="Search academic year...">
                </div>

                <div class="academic-filter-field">
                    <label for="status">Status</label>
                    <select name="status" id="status">
                        <option value="">All Statuses</option>
                        <option value="Active" @selected($status === 'Active')>Active</option>
                        <option value="Inactive" @selected($status === 'Inactive')>Inactive</option>
                    </select>
                </div>

                <div class="academic-filter-field">
                    <label for="current">Academic Session</label>
                    <select name="current" id="current">
                        <option value="">All Years</option>
                        <option value="Current" @selected($current === 'Current')>Current</option>
                        <option value="Previous" @selected($current === 'Previous')>Previous</option>
                    </select>
                </div>

                <button type="submit" class="academic-btn academic-btn-primary">
                    Apply Filters
                </button>

                <a href="{{ route('admin.academic-years.index') }}" class="academic-btn academic-btn-light">
                    Clear Filters
                </a>
            </form>
        </section>

        {{-- Academic Years Table --}}
        <section class="academic-table-card">

            <div class="academic-table-header">
                <div>
                    <h3>Academic Year List</h3>
                    <p>View and manage your school's academic sessions.</p>
                </div>

                <span class="academic-record-count">
                    {{ $academicYears->total() }} Records
                </span>
            </div>

            <div class="academic-table-wrapper">
                <table class="academic-table">
                    <thead>
                        <tr>

                            <th>ID</th>
                            <th>Academic Year</th>
                            <th>Students</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Session</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($academicYears as $year)
                            @php
                                $isActive = $year->end_date && $year->end_date->endOfDay()->gte(now());
                                $studentTotal = $studentsPerYear[$year->name] ?? ($year->students_count ?? null);
                            @endphp

                            <tr>
                                <td>
                                    <span class="academic-id">#{{ $year->id }}</span>
                                </td>

                                <td>
                                    <div class="academic-year-cell">
                                        <div>
                                            <span class="academic-year-name">{{ $year->name }}</span>
                                            <span class="academic-year-subtitle">Academic session</span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="academic-students">
                                        {{ $studentTotal !== null ? number_format($studentTotal) : '—' }}
                                    </span>
                                </td>

                                <td>{{ $year->start_date?->format('d M Y') ?? '—' }}</td>

                                <td>{{ $year->end_date?->format('d M Y') ?? '—' }}</td>

                                <td>
                                    <span
                                        class="academic-badge {{ $isActive ? 'academic-badge-active' : 'academic-badge-inactive' }}">
                                        {{ $isActive ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <td>
                                    @if ($year->is_current)
                                        <span class="academic-badge academic-badge-current">Current</span>
                                    @else
                                        <span class="academic-badge academic-badge-previous">Previous</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="academic-actions">
                                        <a href="{{ route('admin.academic-years.show', $year) }}"
                                            class="academic-action academic-action-view">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.academic-years.edit', $year) }}"
                                            class="academic-action academic-action-edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        @unless ($year->is_current)
                                            <form action="{{ route('admin.academic-years.destroy', $year) }}" method="POST"
                                                class="academic-inline-form"
                                                onsubmit="return confirm('Are you sure you want to delete this academic year?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="academic-action academic-action-delete">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.academic-years.set-current', $year) }}"
                                                method="POST" class="academic-inline-form"
                                                onsubmit="return confirm('Set {{ $year->name }} as the current academic year?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="academic-action academic-action-current">
                                                    Set Current
                                                </button>
                                            </form>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="academic-empty">
                                    <div class="academic-empty-icon" aria-hidden="true">▦</div>
                                    <strong>No academic years found</strong>
                                    <p>Try changing your filters or create a new academic year.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="academic-pagination">
                {{ $academicYears->withQueryString()->links() }}
            </div>

        </section>
    </main>

    {{-- Students per academic year chart --}}
    @if ($hasChartData)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const canvas = document.getElementById('studentsPerYearChart');

                if (!canvas || typeof Chart === 'undefined') {
                    return;
                }

                const labels = @json($chartLabels);
                const counts = @json($chartCounts);
                const currentYear = @json($currentYearName);

                // The current academic year is drawn in a stronger colour.
                const barColors = labels.map(function(label) {
                    return label === currentYear ? '#2563eb' : 'rgba(37, 99, 235, .35)';
                });

                new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Students',
                            data: counts,
                            backgroundColor: barColors,
                            hoverBackgroundColor: '#1d4ed8',
                            borderRadius: 6,
                            maxBarThickness: 40
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    title: function(items) {
                                        const label = items[0].label;
                                        return label === currentYear ? label + ' (Current)' : label;
                                    },
                                    label: function(context) {
                                        return context.formattedValue + ' students';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    font: {
                                        family: 'Inter',
                                        size: 10
                                    }
                                },
                                grid: {
                                    color: '#f0f1f3'
                                },
                                border: {
                                    display: false
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        family: 'Inter',
                                        size: 11,
                                        weight: '600'
                                    }
                                },
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
@endsection
