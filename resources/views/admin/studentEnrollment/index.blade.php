@extends('layouts.admin')

@section('title', 'Student Enrollments')

@section('content')
    @php
        use Illuminate\Support\Carbon;
        use Illuminate\Support\Str;

        /*
        |--------------------------------------------------------------------------
        | Status helpers
        |--------------------------------------------------------------------------
        */
        $statusValue = fn($status): string => strtolower(
            $status instanceof \BackedEnum ? (string) $status->value : (string) $status,
        );

        $statusLabel = fn($status): string => is_object($status) && method_exists($status, 'label')
            ? $status->label()
            : Str::headline($statusValue($status));

        $badgeModifier = function ($status) use ($statusValue): string {
            $value = $statusValue($status);

            return match (true) {
                Str::contains($value, ['cancel', 'reject', 'withdraw']) => 'danger',
                Str::contains($value, ['pending', 'suspend']) => 'warning',
                in_array($value, ['active', 'enrolled', 'approved', 'completed'], true) => 'success',
                default => 'neutral',
            };
        };

        $yearLabel = fn($year) => $year?->name ?? ($year?->year_name ?? ($year ? 'Academic Year #' . $year->id : null));

        /*
        |--------------------------------------------------------------------------
        | Statistics across ALL matching enrollments (not just this page)
        |--------------------------------------------------------------------------
        | Prefer passing $stats from the controller (see note in the reply).
        | Fallback: run one aggregate query with the same filters as the list.
        */
        $stats ??= (function () use ($enrollments) {
            $model = $enrollments->getCollection()->first();

            // Nothing on this page means nothing matches the filters.
            if (!$model) {
                return ['total' => $enrollments->total(), 'active' => 0, 'pending' => 0, 'this_month' => 0];
            }

            $row = $model
                ->newQuery()
                ->when(request('admission_id'), fn($q, $v) => $q->where('admission_id', $v))
                ->when(request('academic_year_id'), fn($q, $v) => $q->where('academic_year_id', $v))
                ->when(request('school_class_id'), fn($q, $v) => $q->where('school_class_id', $v))
                ->when(request('status'), fn($q, $v) => $q->where('status', $v))
                ->when(
                    request('search'),
                    fn($q, $v) => $q->where(
                        fn($q) => $q
                            ->where('enrollment_no', 'like', "%{$v}%")
                            ->orWhere('previous_school', 'like', "%{$v}%"),
                    ),
                )
                ->selectRaw(
                    "
                    COUNT(*) AS total,
                    SUM(CASE WHEN LOWER(status) IN ('active', 'enrolled', 'approved') THEN 1 ELSE 0 END) AS active,
                    SUM(CASE WHEN LOWER(status) LIKE '%pending%' THEN 1 ELSE 0 END) AS pending,
                    SUM(CASE WHEN enrollment_date BETWEEN ? AND ? THEN 1 ELSE 0 END) AS this_month
                ",
                    [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()],
                )
                ->toBase()
                ->first();

            return [
                'total' => (int) ($row->total ?? 0),
                'active' => (int) ($row->active ?? 0),
                'pending' => (int) ($row->pending ?? 0),
                'this_month' => (int) ($row->this_month ?? 0),
            ];
        })();

        $statCards = [
            ['key' => 'total', 'label' => 'Total Matching Enrollments', 'icon' => 'fa-users', 'tone' => 'blue'],
            ['key' => 'active', 'label' => 'Active', 'icon' => 'fa-circle-check', 'tone' => 'green'],
            ['key' => 'pending', 'label' => 'Pending Approval', 'icon' => 'fa-clock', 'tone' => 'amber'],
            ['key' => 'this_month', 'label' => 'Added This Month', 'icon' => 'fa-calendar-plus', 'tone' => 'purple'],
        ];

        $hasFilters = collect(
            request()->only(['search', 'academic_year_id', 'school_class_id', 'status', 'admission_id']),
        )
            ->filter(fn($value) => filled($value))
            ->isNotEmpty();
    @endphp

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        .enrollments {
            --eni-bg: #f5f7fb;
            --eni-surface: #ffffff;
            --eni-border: #e5e7eb;
            --eni-border-soft: #eef0f3;
            --eni-border-strong: #d1d5db;
            --eni-text: #111827;
            --eni-text-muted: #6b7280;
            --eni-text-faint: #9ca3af;
            --eni-primary: #2563eb;
            --eni-primary-hover: #1d4ed8;
            --eni-primary-ring: rgba(37, 99, 235, 0.15);
            --eni-radius: 10px;

            padding: 32px;
            min-height: 100vh;
            background: var(--eni-bg);
            color: var(--eni-text);
        }

        .enrollments *,
        .enrollments *::before,
        .enrollments *::after {
            box-sizing: border-box;
        }

        .eni-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        /* ---------- Header ---------- */
        .eni-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .eni-header h1 {
            margin: 0 0 6px;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .eni-header p {
            margin: 0;
            font-size: 14px;
            color: var(--eni-text-muted);
        }

        /* ---------- Buttons ---------- */
        .eni-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .eni-btn-primary {
            background: var(--eni-primary);
            color: #fff;
        }

        .eni-btn-primary:hover {
            background: var(--eni-primary-hover);
        }

        .eni-btn-secondary {
            background: var(--eni-surface);
            border-color: var(--eni-border-strong);
            color: #374151;
        }

        .eni-btn-secondary:hover {
            background: #f9fafb;
        }

        /* ---------- Alerts ---------- */
        .eni-alert {
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 14px;
        }

        .eni-alert-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        .eni-alert-error {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        /* ---------- Cards ---------- */
        .eni-card {
            background: var(--eni-surface);
            border: 1px solid var(--eni-border);
            border-radius: var(--eni-radius);
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        }

        /* ---------- Stats ---------- */
        .eni-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .eni-stat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 20px;
        }

        .eni-stat-label {
            margin: 0;
            font-size: 13px;
            font-weight: 500;
            color: var(--eni-text-muted);
        }

        .eni-stat-value {
            margin: 6px 0 0;
            font-size: 26px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .eni-stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 46px;
            height: 46px;
            border-radius: 10px;
            font-size: 19px;
        }

        .eni-stat-icon--blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .eni-stat-icon--green {
            background: #f0fdf4;
            color: #16a34a;
        }

        .eni-stat-icon--amber {
            background: #fffbeb;
            color: #d97706;
        }

        .eni-stat-icon--purple {
            background: #f5f3ff;
            color: #7c3aed;
        }

        .eni-stats-note {
            margin: -12px 0 24px;
            font-size: 12px;
            color: var(--eni-text-muted);
        }

        /* ---------- Filters ---------- */
        .eni-filters {
            margin-bottom: 20px;
            padding: 18px 20px;
        }

        .eni-filter-form {
            display: grid;
            grid-template-columns: minmax(0, 2fr) repeat(3, minmax(0, 1fr)) auto;
            gap: 12px;
            align-items: end;
        }

        .eni-filter-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .eni-filter-field label {
            font-size: 12px;
            font-weight: 600;
            color: #374151;
        }

        .eni-control {
            width: 100%;
            min-width: 0;
            padding: 10px 12px;
            border: 1px solid var(--eni-border-strong);
            border-radius: 7px;
            background: var(--eni-surface);
            color: var(--eni-text);
            font: inherit;
            font-size: 14px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .eni-control:focus {
            outline: none;
            border-color: var(--eni-primary);
            box-shadow: 0 0 0 3px var(--eni-primary-ring);
        }

        .eni-control:disabled {
            background: #f9fafb;
            color: var(--eni-text-faint);
            cursor: not-allowed;
        }

        .eni-filter-actions {
            display: flex;
            gap: 8px;
        }

        /* ---------- Table ---------- */
        .eni-table-card {
            overflow: hidden;
        }

        .eni-table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 18px 20px;
            border-bottom: 1px solid var(--eni-border);
        }

        .eni-table-header h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
        }

        .eni-count {
            font-size: 13px;
            color: var(--eni-text-muted);
        }

        .eni-table-wrap {
            overflow-x: auto;
        }

        .eni-table {
            width: 100%;
            min-width: 1040px;
            border-collapse: collapse;
        }

        .eni-table th,
        .eni-table td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--eni-border-soft);
            text-align: left;
            font-size: 13px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .eni-table th {
            background: #f9fafb;
            color: var(--eni-text-muted);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .eni-table tbody tr:last-child td {
            border-bottom: none;
        }

        .eni-table tbody tr:hover td {
            background: #fafbfc;
        }

        .eni-mono {
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .eni-muted {
            color: var(--eni-text-faint);
        }

        .eni-student {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .eni-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 700;
        }

        .eni-student-name {
            font-weight: 600;
        }

        .eni-student-meta {
            margin-top: 2px;
            font-size: 12px;
            color: var(--eni-text-faint);
        }

        /* ---------- Badges ---------- */
        .eni-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }

        .eni-badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .eni-badge--success {
            background: #dcfce7;
            color: #15803d;
        }

        .eni-badge--warning {
            background: #fef3c7;
            color: #b45309;
        }

        .eni-badge--danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .eni-badge--neutral {
            background: #f3f4f6;
            color: #4b5563;
        }

        /* ---------- Row actions ---------- */
        .eni-actions {
            display: flex;
            gap: 6px;
        }

        .eni-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            padding: 0;
            border: 1px solid var(--eni-border);
            border-radius: 6px;
            background: var(--eni-surface);
            color: #374151;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .eni-action:hover {
            background: #f3f4f6;
        }

        .eni-action--primary:hover {
            color: var(--eni-primary);
            border-color: #bfdbfe;
            background: #eff6ff;
        }

        .eni-action--approve {
            color: #15803d;
            border-color: #bbf7d0;
            background: #f0fdf4;
        }

        .eni-action--approve:hover {
            background: #dcfce7;
        }

        .eni-action--danger:hover,
        .eni-action--reject {
            color: #dc2626;
            border-color: #fecaca;
            background: #fef2f2;
        }

        .eni-action--reject:hover {
            background: #fee2e2;
        }

        .eni-inline-form {
            display: inline-flex;
            margin: 0;
        }

        .enrollments .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        /* ---------- Empty state ---------- */
        .eni-empty {
            padding: 56px 20px;
            text-align: center;
            white-space: normal;
        }

        .eni-empty i {
            font-size: 28px;
            color: var(--eni-border-strong);
        }

        .eni-empty h3 {
            margin: 12px 0 4px;
            font-size: 15px;
        }

        .eni-empty p {
            margin: 0;
            font-size: 13px;
            color: var(--eni-text-muted);
        }

        .eni-pagination {
            padding: 16px 20px;
            border-top: 1px solid var(--eni-border);
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 1100px) {
            .eni-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .eni-filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .eni-filter-field--search {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 640px) {
            .enrollments {
                padding: 16px;
            }

            .eni-stats,
            .eni-filter-form {
                grid-template-columns: 1fr;
            }

            .eni-filter-actions .eni-btn,
            .eni-header .eni-btn {
                flex: 1;
                width: 100%;
            }
        }
    </style>

    <main class="enrollments">
        <div class="eni-container">

            {{-- Page header --}}
            <header class="eni-header">
                <div>
                    <h1>Student Enrollments</h1>
                    <p>Review, approve and manage student enrollments and class placement.</p>
                </div>

                <a href="{{ route('admin.studentEnrollment.create') }}" class="eni-btn eni-btn-primary">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    New Enrollment
                </a>
            </header>

            {{-- Flash messages --}}
            @if (session('success'))
                <div class="eni-alert eni-alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="eni-alert eni-alert-error" role="alert">{{ session('error') }}</div>
            @endif

            {{-- Statistics (whole matching result set) --}}
            <section class="eni-stats" aria-label="Enrollment statistics">
                @foreach ($statCards as $card)
                    <div class="eni-card eni-stat">
                        <div>
                            <p class="eni-stat-label">{{ $card['label'] }}</p>
                            <p class="eni-stat-value">{{ number_format($stats[$card['key']] ?? 0) }}</p>
                        </div>

                        <span class="eni-stat-icon eni-stat-icon--{{ $card['tone'] }}" aria-hidden="true">
                            <i class="fa-solid {{ $card['icon'] }}"></i>
                        </span>
                    </div>
                @endforeach
            </section>

            @if ($hasFilters)
                <p class="eni-stats-note">Figures reflect the filters currently applied.</p>
            @endif

            {{-- Filters --}}
            <section class="eni-card eni-filters" aria-label="Filter enrollments">
                <form method="GET" action="{{ route('admin.studentEnrollment.index') }}" class="eni-filter-form">

                    @if (request('admission_id'))
                        <input type="hidden" name="admission_id" value="{{ request('admission_id') }}">
                    @endif

                    <div class="eni-filter-field eni-filter-field--search">
                        <label for="filter_search">Search</label>
                        <input id="filter_search" type="search" name="search" class="eni-control"
                            value="{{ request('search') }}" placeholder="Enrollment no. or previous school">
                    </div>

                    <div class="eni-filter-field">
                        <label for="filter_academic_year">Academic Session</label>
                        <select id="filter_academic_year" name="academic_year_id" class="eni-control">
                            <option value="">All sessions</option>
                            @foreach ($academicYears as $academicYear)
                                <option value="{{ $academicYear->id }}" @selected((string) request('academic_year_id') === (string) $academicYear->id)>
                                    {{ $yearLabel($academicYear) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="eni-filter-field">
                        <label for="filter_class">Class</label>
                        <select id="filter_class" name="school_class_id" class="eni-control">
                            <option value="">All classes</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" data-academic-year="{{ $class->academic_year_id }}"
                                    @selected((string) request('school_class_id') === (string) $class->id)>
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="eni-filter-field">
                        <label for="filter_status">Status</label>
                        <select id="filter_status" name="status" class="eni-control">
                            <option value="">All statuses</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected((string) request('status') === (string) $status->value)>
                                    {{ $statusLabel($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="eni-filter-actions">
                        <button type="submit" class="eni-btn eni-btn-primary">
                            <i class="fa-solid fa-filter" aria-hidden="true"></i>
                            Apply
                        </button>

                        @if ($hasFilters)
                            <a href="{{ route('admin.studentEnrollment.index') }}" class="eni-btn eni-btn-secondary">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </section>

            {{-- Enrollment table --}}
            <section class="eni-card eni-table-card">
                <div class="eni-table-header">
                    <h2>Enrollment Records</h2>
                    <span class="eni-count">
                        @if ($enrollments->total() > 0)
                            Showing
                            {{ number_format($enrollments->firstItem()) }}–{{ number_format($enrollments->lastItem()) }}
                            of {{ number_format($enrollments->total()) }}
                        @else
                            0 records
                        @endif
                    </span>
                </div>

                <div class="eni-table-wrap">
                    <table class="eni-table">
                        <thead>
                            <tr>
                                <th scope="col">Enrollment No.</th>
                                <th scope="col">Student</th>
                                <th scope="col">Class</th>
                                <th scope="col">Academic Session</th>
                                <th scope="col">Enrollment Date</th>
                                <th scope="col">Guardian</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($enrollments as $enrollment)
                                @php
                                    $student = $enrollment->student;
                                    $admission = $enrollment->admission;
                                    $guardian = $enrollment->parentGuardian;

                                    $studentName =
                                        trim("{$student?->first_name} {$student?->last_name}") ?:
                                        $admission?->full_name ??
                                            trim("{$admission?->first_name} {$admission?->last_name}") ?:
                                        'Student not linked';

                                    $studentIdentifier = $admission?->admission_number ?? $student?->student_no;

                                    $initials =
                                        collect(explode(' ', $studentName))
                                            ->filter()
                                            ->take(2)
                                            ->map(fn($part) => Str::upper(Str::substr($part, 0, 1)))
                                            ->implode('') ?:
                                        '?';

                                    $guardianName = $guardian
                                        ? $guardian->full_name ?? trim("{$guardian->first_name} {$guardian->last_name}")
                                        : null;

                                    $isPending = $enrollment->isPending();
                                    $isActive = $statusValue($enrollment->status) === 'active';

                                    $admissionHasUser =
                                        $admission?->students?->contains(fn($related) => $related->user_id !== null) ??
                                        false;

                                    $hasStudentUser =
                                        $enrollment->user !== null || $student?->user !== null || $admissionHasUser;

                                    $enrollmentNo = $enrollment->enrollment_no ?: 'ENR-' . $enrollment->id;
                                @endphp

                                <tr>
                                    <td class="eni-mono">{{ $enrollmentNo }}</td>

                                    <td>
                                        <div class="eni-student">
                                            <span class="eni-avatar" aria-hidden="true">{{ $initials }}</span>
                                            <div>
                                                <div class="eni-student-name">{{ $studentName }}</div>
                                                <div class="eni-student-meta">{{ $studentIdentifier ?? '—' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        @if ($enrollment->schoolClass)
                                            {{ $enrollment->schoolClass->class_name }}{{ filled($enrollment->section) ? ' – ' . $enrollment->section : '' }}
                                        @else
                                            <span class="eni-muted">Not assigned</span>
                                        @endif
                                    </td>

                                    <td>{{ $yearLabel($enrollment->academicYear) ?? '—' }}</td>

                                    <td>
                                        {{ $enrollment->enrollment_date ? Carbon::parse($enrollment->enrollment_date)->format('d M Y') : '—' }}
                                    </td>

                                    <td>
                                        @if ($guardianName)
                                            {{ $guardianName }}
                                        @else
                                            <span class="eni-muted">Not linked</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="eni-badge eni-badge--{{ $badgeModifier($enrollment->status) }}">
                                            {{ $statusLabel($enrollment->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="eni-actions">
                                            @if ($isPending)
                                                <form method="POST" class="eni-inline-form"
                                                    action="{{ route('admin.studentEnrollment.approve', $enrollment) }}"
                                                    onsubmit="return confirm('Approve enrollment {{ $enrollmentNo }} for {{ e(addslashes($studentName)) }}?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="eni-action eni-action--approve"
                                                        title="Approve enrollment"
                                                        aria-label="Approve enrollment for {{ $studentName }}">
                                                        <i class="fa-solid fa-check" aria-hidden="true"></i>
                                                    </button>
                                                </form>

                                                <form method="POST" class="eni-inline-form"
                                                    action="{{ route('admin.studentEnrollment.reject', $enrollment) }}"
                                                    onsubmit="return confirm('Reject enrollment {{ $enrollmentNo }} for {{ e(addslashes($studentName)) }}?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="eni-action eni-action--reject"
                                                        title="Reject enrollment"
                                                        aria-label="Reject enrollment for {{ $studentName }}">
                                                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($isActive && $admission && !$hasStudentUser)
                                                <a href="{{ route('admin.users.create', ['student_enrollment_id' => $enrollment->id]) }}"
                                                    class="eni-action eni-action--primary" title="Create student account"
                                                    aria-label="Create student account for {{ $studentName }}">
                                                    <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                                                </a>
                                            @endif

                                            <a href="{{ route('admin.studentEnrollment.show', $enrollment) }}"
                                                class="eni-action" title="View enrollment"
                                                aria-label="View enrollment for {{ $studentName }}">
                                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                            </a>

                                            <a href="{{ route('admin.studentEnrollment.edit', $enrollment) }}"
                                                class="eni-action" title="Edit enrollment"
                                                aria-label="Edit enrollment for {{ $studentName }}">
                                                <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                            </a>

                                            @if (!$student && $isPending)
                                                <form method="POST" class="eni-inline-form"
                                                    action="{{ route('admin.studentEnrollment.destroy', $enrollment) }}"
                                                    onsubmit="return confirm('Delete enrollment {{ $enrollmentNo }}? This cannot be undone.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="eni-action eni-action--danger"
                                                        title="Delete enrollment"
                                                        aria-label="Delete enrollment for {{ $studentName }}">
                                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="eni-empty">
                                            <i class="fa-solid fa-clipboard-list" aria-hidden="true"></i>
                                            @if ($hasFilters)
                                                <h3>No enrollments match your filters</h3>
                                                <p>Try adjusting or resetting the filters above.</p>
                                            @else
                                                <h3>No enrollments yet</h3>
                                                <p>Create the first enrollment to get started.</p>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($enrollments->hasPages())
                    <div class="eni-pagination">
                        {{ $enrollments->withQueryString()->links() }}
                    </div>
                @endif
            </section>

        </div>
    </main>

    <script>
        // Class filter only lists classes from the selected academic session.
        (function() {
            const yearSelect = document.getElementById('filter_academic_year');
            const classSelect = document.getElementById('filter_class');

            if (!yearSelect || !classSelect) return;

            const placeholder = classSelect.querySelector('option[value=""]');
            const allClassOptions = Array.from(classSelect.querySelectorAll('option[data-academic-year]'))
                .map(option => option.cloneNode(true));

            function filterClasses() {
                const yearId = yearSelect.value;
                const selectedId = classSelect.value;

                const matches = yearId ?
                    allClassOptions.filter(option => option.dataset.academicYear === yearId) :
                    allClassOptions;

                classSelect.innerHTML = '';
                placeholder.textContent = yearId && matches.length === 0 ? 'No classes in this session' : 'All classes';
                classSelect.appendChild(placeholder);
                matches.forEach(option => classSelect.appendChild(option.cloneNode(true)));

                classSelect.disabled = matches.length === 0;
                classSelect.value = matches.some(option => option.value === selectedId) ? selectedId : '';
            }

            yearSelect.addEventListener('change', filterClasses);
            filterClasses();
        })();
    </script>
@endsection
