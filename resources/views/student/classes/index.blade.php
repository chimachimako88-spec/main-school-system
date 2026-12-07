@extends('layouts.student')

@section('title', 'School Classes')

@php
    $area = match (true) {
        request()->routeIs('accountant.*') => 'accountant',
        request()->routeIs('teacher.*') => 'teacher',
        request()->routeIs('student.*') => 'student',
        request()->routeIs('parent.*') => 'parent',
        default => 'admin',
    };

    $classIndexRoute = $area . '.classes.index';
    $classShowRoute = $area . '.classes.show';
    $classEditRoute = $area . '.classes.edit';
    $classDestroyRoute = $area . '.classes.destroy';
@endphp

@section('content')
    <div class="classes-page">
        <style>
            .classes-page {
                --primary: #2563eb;
                --primary-dark: #1d4ed8;
                --bg: #f5f7fb;
                --text: #1f2937;
                --muted: #6b7280;
                --border: #e5e7eb;
                color: var(--text);
            }

            .classes-page * {
                box-sizing: border-box;
            }

            .classes-page .content {
                padding: 30px;
            }

            .classes-page .page-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 16px;
                margin-bottom: 25px;
            }

            .classes-page .page-header h1 {
                font-size: 27px;
                margin: 0 0 7px;
            }

            .classes-page .page-header p {
                color: var(--muted);
                font-size: 14px;
                margin: 0;
            }

            .classes-page .btn {
                border: 0;
                padding: 11px 16px;
                border-radius: 8px;
                cursor: pointer;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
                font-size: 13px;
                white-space: nowrap;
            }

            .classes-page .btn-primary {
                background: var(--primary);
                color: #fff;
            }

            .classes-page .btn-primary:hover {
                background: var(--primary-dark);
            }

            .classes-page .btn-light {
                background: #f3f4f6;
                color: #374151;
            }

            .classes-page .btn-danger {
                background: #fee2e2;
                color: #b91c1c;
            }

            .classes-page .stats {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
                margin-bottom: 25px;
            }

            .classes-page .stat-card {
                background: #fff;
                border: 1px solid var(--border);
                border-radius: 12px;
                padding: 20px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .classes-page .stat-info p {
                color: var(--muted);
                font-size: 13px;
                margin: 0 0 8px;
            }

            .classes-page .stat-info h2 {
                font-size: 27px;
                margin: 0;
            }

            .classes-page .stat-icon {
                width: 48px;
                height: 48px;
                background: #dbeafe;
                color: var(--primary);
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 22px;
            }

            .classes-page .filter-card,
            .classes-page .table-card {
                background: #fff;
                border: 1px solid var(--border);
                border-radius: 12px;
                margin-bottom: 20px;
            }

            .classes-page .filter-card {
                padding: 18px;
            }

            .classes-page .filters {
                display: grid;
                grid-template-columns: 2fr repeat(3, minmax(120px, 1fr)) auto;
                gap: 12px;
            }

            .classes-page .input,
            .classes-page .select {
                width: 100%;
                min-width: 0;
                padding: 11px 13px;
                border: 1px solid var(--border);
                border-radius: 8px;
                outline: none;
                background: #fff;
                color: var(--text);
                font-size: 13px;
            }

            .classes-page .input:focus,
            .classes-page .select:focus {
                border-color: var(--primary);
            }

            .classes-page .table-header {
                padding: 18px 20px;
                border-bottom: 1px solid var(--border);
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
            }

            .classes-page .table-header h3 {
                font-size: 16px;
                margin: 0;
            }

            .classes-page .table-header span {
                color: var(--muted);
                font-size: 13px;
            }

            .classes-page .table-responsive {
                overflow-x: auto;
            }

            .classes-page table {
                width: 100%;
                min-width: 950px;
                border-collapse: collapse;
            }

            .classes-page th,
            .classes-page td {
                padding: 15px 18px;
                border-bottom: 1px solid var(--border);
                text-align: left;
                font-size: 13px;
                vertical-align: middle;
            }

            .classes-page th {
                background: #f9fafb;
                color: var(--muted);
                text-transform: uppercase;
                font-size: 11px;
                letter-spacing: .3px;
            }

            .classes-page tbody tr:last-child td {
                border-bottom: 0;
            }

            .classes-page .class-name {
                font-weight: 700;
                color: #111827;
            }

            .classes-page .class-code {
                color: var(--primary);
                font-size: 12px;
                margin-top: 4px;
            }

            .classes-page .muted {
                color: var(--muted);
            }

            .classes-page .badge {
                display: inline-block;
                padding: 5px 10px;
                border-radius: 20px;
                font-size: 11px;
                font-weight: 700;
            }

            .classes-page .badge-active {
                background: #dcfce7;
                color: #15803d;
            }

            .classes-page .badge-inactive {
                background: #fee2e2;
                color: #b91c1c;
            }

            .classes-page .badge-default {
                background: #f3f4f6;
                color: #374151;
            }

            .classes-page .actions {
                display: flex;
                gap: 6px;
                align-items: center;
            }

            .classes-page .action-btn {
                width: 33px;
                height: 33px;
                border: 1px solid var(--border);
                background: #fff;
                border-radius: 6px;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                color: #374151;
            }

            .classes-page .action-btn:hover {
                background: #f3f4f6;
            }

            .classes-page .delete-form {
                display: inline-flex;
                margin: 0;
            }

            .classes-page .empty {
                text-align: center;
                padding: 45px 20px;
                color: var(--muted);
            }

            .classes-page .alert {
                padding: 13px 16px;
                border-radius: 8px;
                margin-bottom: 18px;
                font-size: 14px;
            }

            .classes-page .alert-success {
                background: #dcfce7;
                color: #166534;
            }

            .classes-page .alert-error {
                background: #fee2e2;
                color: #991b1b;
            }

            .classes-page .pagination-wrap {
                padding: 18px 20px;
                border-top: 1px solid var(--border);
            }

            @media (max-width: 1200px) {
                .classes-page .filters {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 768px) {
                .classes-page .content {
                    padding: 20px 15px;
                }

                .classes-page .page-header {
                    align-items: flex-start;
                    flex-direction: column;
                }

                .classes-page .stats {
                    grid-template-columns: 1fr;
                }

                .classes-page .filters {
                    grid-template-columns: 1fr;
                }

                .classes-page .table-header {
                    align-items: flex-start;
                    flex-direction: column;
                }
            }
        </style>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Please correct the following:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="page-header">
                <div>
                    <h1>School Classes</h1>
                    <p>View and manage school classes, class teachers and academic years.</p>
                </div>

                @if ($area === 'admin' || $area === 'accountant')
                    <a href="{{ route($area . '.classes.create') }}" class="btn btn-primary">
                        + Create Class
                    </a>
                @endif
            </div>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-info">
                        <p>Total Classes</p>
                        <h2>{{ number_format($totalClasses) }}</h2>
                    </div>
                    <div class="stat-icon">▤</div>
                </div>

                <div class="stat-card">
                    <div class="stat-info">
                        <p>Active Classes</p>
                        <h2>{{ number_format($activeClasses) }}</h2>
                    </div>
                    <div class="stat-icon">✓</div>
                </div>
            </div>

            <div class="filter-card">
                <form action="{{ route($classIndexRoute) }}" method="GET" class="filters">
                    <input type="search" name="search" class="input" value="{{ request('search') }}"
                        placeholder="Search class, code, level, section or room..." aria-label="Search classes">

                    <select name="level" class="select" aria-label="Filter by level">
                        <option value="">All Levels</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level }}" @selected(request('level') == $level)>
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>

                    <select name="section" class="select" aria-label="Filter by section">
                        <option value="">All Sections</option>
                        @foreach ($sections as $section)
                            <option value="{{ $section }}" @selected(request('section') == $section)>
                                Section {{ $section }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="select" aria-label="Filter by status">
                        <option value="">All Statuses</option>
                        @foreach (\App\Enums\SchoolClassStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(request('status') == $status->value)>
                                {{ ucfirst($status->value) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn btn-primary">Filter</button>

                    <select name="academic_year_id" class="select" aria-label="Filter by academic year"
                        onchange="this.form.submit()">
                        <option value="">All Academic Years</option>
                        @foreach ($academicYears as $year)
                            <option value="{{ $year->id }}" @selected((string) request('academic_year_id') === (string) $year->id)>
                                {{ $year->name ?? ($year->academic_year ?? ($year->year ?? 'Academic Year #' . $year->id)) }}
                            </option>
                        @endforeach
                    </select>

                    <a href="{{ route($classIndexRoute) }}" class="btn btn-light">Reset</a>
                </form>
            </div>

            <div class="table-card">
                <div class="table-header">
                    <h3>All Classes</h3>
                    <span>
                        {{ $schoolClasses->total() }}
                        {{ $schoolClasses->total() === 1 ? 'class' : 'classes' }} found
                    </span>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>Level</th>
                                <th>Section</th>
                                <th>Class Teacher</th>
                                <th>Room</th>
                                <th>Academic Year</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($schoolClasses as $schoolClass)
                                @php
                                    $rawStatus = $schoolClass->status;

                                    $statusValue =
                                        $rawStatus instanceof \BackedEnum ? $rawStatus->value : (string) $rawStatus;

                                    $statusLabel = ucfirst(strtolower($statusValue));

                                    $teacher = $schoolClass->teacher;

                                    $teacherName = $teacher
                                        ? trim(($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? ''))
                                        : '';

                                    if ($teacherName === '' && $teacher) {
                                        $teacherName =
                                            $teacher->name ?? ($teacher->full_name ?? 'Teacher #' . $teacher->id);
                                    }

                                    $academicYear = $schoolClass->academicYear;
                                @endphp

                                <tr>
                                    <td>
                                        <div class="class-name">{{ $schoolClass->class_name }}</div>
                                        <div class="class-code">
                                            {{ $schoolClass->code ?: 'No class code' }}
                                        </div>
                                    </td>

                                    <td>{{ $schoolClass->level ?: '—' }}</td>

                                    <td>
                                        {{ filled($schoolClass->section) ? 'Section ' . $schoolClass->section : '—' }}
                                    </td>

                                    <td>{{ $teacherName !== '' ? $teacherName : 'Not assigned' }}</td>

                                    <td>{{ $schoolClass->room ?: '—' }}</td>

                                    <td>
                                        @if ($academicYear)
                                            {{ $academicYear->name ??
                                                ($academicYear->academic_year ?? ($academicYear->year ?? 'Academic Year #' . $academicYear->id)) }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td>
                                        <span
                                            class="badge
                                        @if (strtolower($statusValue) === 'active') badge-active
                                        @elseif (strtolower($statusValue) === 'inactive') badge-inactive
                                        @else badge-default @endif">
                                            {{ $statusLabel !== '' ? $statusLabel : 'Unknown' }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="actions">
                                            <a href="{{ route($classShowRoute, $schoolClass) }}" class="action-btn"
                                                title="View class" aria-label="View class">👁</a>

                                            @if ($area === 'admin' || $area === 'accountant')
                                                <a href="{{ route($classEditRoute, $schoolClass) }}" class="action-btn"
                                                    title="Edit class" aria-label="Edit class">✎</a>

                                                <form action="{{ route($classDestroyRoute, $schoolClass) }}" method="POST"
                                                    class="delete-form"
                                                    onsubmit="return confirm('Are you sure you want to delete this class?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="action-btn" title="Delete class"
                                                        aria-label="Delete class">🗑</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty">
                                            <h3>No classes found</h3>
                                            <p>Try changing your filters.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrap">
                    {{ $schoolClasses->links() }}
                </div>
            </div>
        </main>
    </div>
@endsection
