@extends(request()->routeIs('teacher.*') ? 'layouts.teacher' : 'layouts.student')

@section('title', 'Subjects')

@section('content')

    @php
        $enumValue = static fn($value) => $value instanceof \BackedEnum ? $value->value : (string) $value;
        $subjectsRoute = request()->routeIs('teacher.*') ? 'teacher.subjects' : 'student.subjects';

        // Keep search and filter values in the pagination links.
        $subjects->withQueryString();

        $pageSubjects = $subjects->getCollection();

        $totalOnPage = $pageSubjects->count();

        $activeOnPage = $pageSubjects
            ->filter(fn($subject) => strtolower($enumValue($subject->status)) === 'active')
            ->count();

        $inactiveOnPage = $pageSubjects
            ->filter(fn($subject) => strtolower($enumValue($subject->status)) === 'inactive')
            ->count();

        $coreOnPage = $pageSubjects
            ->filter(fn($subject) => strtolower((string) $subject->category) === 'core')
            ->count();

        $hasFilters = request()->hasAny(['search', 'category', 'level', 'status']);

        $stats = [
            [
                'label' => 'Subjects on this page',
                'value' => $totalOnPage,
                'tone' => 'blue',
                'icon' => 'M4 6h16M4 12h16M4 18h10',
            ],
            ['label' => 'Active', 'value' => $activeOnPage, 'tone' => 'green', 'icon' => 'M5 13l4 4L19 7'],
            [
                'label' => 'Inactive',
                'value' => $inactiveOnPage,
                'tone' => 'amber',
                'icon' => 'M12 6v6l4 2M12 21a9 9 0 100-18 9 9 0 000 18z',
            ],
            [
                'label' => 'Core subjects',
                'value' => $coreOnPage,
                'tone' => 'violet',
                'icon' => 'M12 3l2.8 5.7 6.2.9-4.5 4.4 1 6.2L12 17.3 6.5 20.2l1-6.2L3 9.6l6.2-.9L12 3z',
            ],
        ];
    @endphp

    <style>
        .subjects-index {
            --si-primary: #2563eb;
            --si-primary-dark: #1d4ed8;
            --si-primary-soft: #eff6ff;
            --si-text: #1f2937;
            --si-heading: #111827;
            --si-muted: #6b7280;
            --si-label: #374151;
            --si-surface: #ffffff;
            --si-surface-alt: #f9fafb;
            --si-border: #e5e7eb;
            --si-border-strong: #d1d5db;
            --si-radius: 12px;
            --si-shadow: 0 1px 2px rgba(16, 24, 40, .05);

            color: var(--si-text);
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
        }

        body.dark .subjects-index {
            --si-primary-soft: rgba(37, 99, 235, .15);
            --si-text: #e5e7eb;
            --si-heading: #f9fafb;
            --si-muted: #9ca3af;
            --si-label: #d1d5db;
            --si-surface: #1f2937;
            --si-surface-alt: #111827;
            --si-border: #374151;
            --si-border-strong: #4b5563;
        }

        .subjects-index,
        .subjects-index *,
        .subjects-index *::before,
        .subjects-index *::after {
            box-sizing: border-box;
        }

        .subjects-index a {
            text-decoration: none;
        }

        .subjects-index .content {
            padding: 28px;
        }

        /* Page header */
        .subjects-index .page-header {
            margin-bottom: 24px;
        }

        .subjects-index .page-header h1 {
            margin: 0 0 6px;
            font-size: 25px;
            font-weight: 700;
            color: var(--si-heading);
        }

        .subjects-index .page-header p {
            margin: 0;
            font-size: 14px;
            color: var(--si-muted);
        }

        /* Alerts */
        .subjects-index .alert {
            margin-bottom: 20px;
            padding: 12px 16px;
            font-size: 13px;
            border-radius: 8px;
        }

        .subjects-index .alert-success {
            color: #047857;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
        }

        .subjects-index .alert-error {
            color: #b91c1c;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        /* Stat cards */
        .subjects-index .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .subjects-index .stat-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-width: 0;
            padding: 20px;
            background: var(--si-surface);
            border: 1px solid var(--si-border);
            border-radius: var(--si-radius);
            box-shadow: var(--si-shadow);
        }

        .subjects-index .stat-label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: var(--si-muted);
        }

        .subjects-index .stat-value {
            margin: 6px 0 0;
            font-size: 26px;
            font-weight: 700;
            line-height: 1.1;
            color: var(--si-heading);
        }

        .subjects-index .stat-icon {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 10px;
        }

        .subjects-index .stat-icon svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .subjects-index .tone-blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .subjects-index .tone-green {
            background: #ecfdf5;
            color: #059669;
        }

        .subjects-index .tone-amber {
            background: #fffbeb;
            color: #d97706;
        }

        .subjects-index .tone-violet {
            background: #f5f3ff;
            color: #7c3aed;
        }

        /* Card */
        .subjects-index .card {
            overflow: hidden;
            background: var(--si-surface);
            border: 1px solid var(--si-border);
            border-radius: var(--si-radius);
            box-shadow: var(--si-shadow);
        }

        .subjects-index .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 20px;
            border-bottom: 1px solid var(--si-border);
        }

        .subjects-index .card-header h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            color: var(--si-heading);
        }

        .subjects-index .result-count {
            font-size: 12px;
            color: var(--si-muted);
        }

        /* Filters */
        .subjects-index .filters {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 12px;
            padding: 16px 20px;
            background: var(--si-surface-alt);
            border-bottom: 1px solid var(--si-border);
        }

        .subjects-index .form-control {
            width: 100%;
            min-width: 0;
            padding: 10px 12px;
            font-size: 13px;
            font-family: inherit;
            color: var(--si-text);
            background: var(--si-surface);
            border: 1px solid var(--si-border-strong);
            border-radius: 8px;
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .subjects-index .form-control:focus {
            border-color: var(--si-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
        }

        .subjects-index .filter-actions {
            display: flex;
            gap: 8px;
        }

        .subjects-index .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color .15s ease;
        }

        .subjects-index .btn-primary {
            color: #fff;
            background: var(--si-primary);
            border: 1px solid var(--si-primary);
        }

        .subjects-index .btn-primary:hover {
            background: var(--si-primary-dark);
        }

        .subjects-index .btn-outline {
            color: var(--si-label);
            background: var(--si-surface);
            border: 1px solid var(--si-border-strong);
        }

        .subjects-index .btn-outline:hover {
            background: var(--si-surface-alt);
        }

        /* Table */
        .subjects-index .table-container {
            overflow-x: auto;
        }

        .subjects-index table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        .subjects-index th {
            padding: 13px 16px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .04em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
            color: var(--si-muted);
            background: var(--si-surface-alt);
            border-bottom: 1px solid var(--si-border);
        }

        .subjects-index td {
            padding: 14px 16px;
            font-size: 13px;
            vertical-align: middle;
            border-bottom: 1px solid var(--si-border);
        }

        .subjects-index tbody tr:last-child td {
            border-bottom: none;
        }

        .subjects-index tbody tr:hover {
            background: var(--si-surface-alt);
        }

        .subjects-index .subject-name {
            font-weight: 600;
            color: var(--si-heading);
        }

        .subjects-index .subject-code {
            margin-top: 3px;
            font-size: 11px;
            letter-spacing: .02em;
            color: var(--si-muted);
        }

        .subjects-index .muted {
            color: var(--si-muted);
        }

        .subjects-index .text-center {
            text-align: center;
        }

        /* Badges */
        .subjects-index .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            border-radius: 999px;
        }

        .subjects-index .badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .subjects-index .badge-success {
            color: #059669;
            background: #ecfdf5;
        }

        .subjects-index .badge-warning {
            color: #b45309;
            background: #fffbeb;
        }

        .subjects-index .badge-neutral {
            color: #4b5563;
            background: #f3f4f6;
        }

        /* Actions */
        .subjects-index .actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .subjects-index .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 600;
            color: var(--si-primary);
            background: var(--si-primary-soft);
            border: 1px solid transparent;
            border-radius: 7px;
            transition: background-color .15s ease, color .15s ease;
        }

        .subjects-index .action-btn:hover {
            color: #fff;
            background: var(--si-primary);
        }

        .subjects-index .action-btn svg {
            width: 14px;
            height: 14px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* Empty state */
        .subjects-index .empty {
            padding: 56px 20px;
            text-align: center;
            color: var(--si-muted);
        }

        .subjects-index .empty h3 {
            margin: 0 0 8px;
            font-size: 16px;
            font-weight: 600;
            color: var(--si-heading);
        }

        .subjects-index .empty p {
            margin: 0 0 16px;
            font-size: 13px;
        }

        /* Footer and pagination */
        .subjects-index .table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            border-top: 1px solid var(--si-border);
        }

        .subjects-index .table-summary {
            font-size: 12px;
            color: var(--si-muted);
        }

        .subjects-index .table-summary strong {
            color: var(--si-heading);
        }

        .subjects-index .pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 5px;
        }

        .subjects-index .pagination a,
        .subjects-index .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            font-size: 12px;
            font-weight: 500;
            color: var(--si-label);
            background: var(--si-surface);
            border: 1px solid var(--si-border);
            border-radius: 7px;
        }

        .subjects-index .pagination a:hover {
            background: var(--si-surface-alt);
            border-color: var(--si-border-strong);
        }

        .subjects-index .pagination .current {
            color: #fff;
            background: var(--si-primary);
            border-color: var(--si-primary);
        }

        .subjects-index .pagination .disabled {
            color: var(--si-muted);
            background: var(--si-surface-alt);
            opacity: .7;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .subjects-index .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .subjects-index .filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .subjects-index .filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 768px) {
            .subjects-index .content {
                padding: 18px;
            }

            .subjects-index .stats,
            .subjects-index .filters {
                grid-template-columns: 1fr;
            }

            .subjects-index .filters {
                padding: 15px;
            }

            .subjects-index .filter-actions {
                grid-column: auto;
            }

            .subjects-index .filter-actions .btn {
                flex: 1;
            }

            .subjects-index .table-footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="subjects-index">
        <div class="content">

            {{-- Page heading --}}
            <header class="page-header">
                <h1>Subjects</h1>
                <p>Browse the subjects offered in the school.</p>
            </header>

            {{-- Session messages --}}
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif

            {{-- Statistics for the current page --}}
            <section class="stats" aria-label="Subject statistics for this page">
                @foreach ($stats as $stat)
                    <div class="stat-card">
                        <div>
                            <span class="stat-label">{{ $stat['label'] }}</span>
                            <p class="stat-value">{{ $stat['value'] }}</p>
                        </div>
                        <div class="stat-icon tone-{{ $stat['tone'] }}" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="{{ $stat['icon'] }}" />
                            </svg>
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- Subjects table and filters --}}
            <section class="card">

                <div class="card-header">
                    <h2>All Subjects</h2>
                    <span class="result-count">
                        {{ $subjects->total() }} {{ \Illuminate\Support\Str::plural('subject', $subjects->total()) }}
                    </span>
                </div>

                <form action="{{ route($subjectsRoute . '.index') }}" method="GET" class="filters" role="search">

                    <input type="search" name="search" class="form-control"
                        placeholder="Search by subject name or code..." value="{{ request('search') }}"
                        aria-label="Search subjects by name or code">

                    <select name="category" class="form-control" aria-label="Filter by category">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(request('category') == $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>

                    <select name="level" class="form-control" aria-label="Filter by level">
                        <option value="">All levels</option>
                        @foreach ($levels as $level)
                            @php $levelOption = $enumValue($level); @endphp
                            <option value="{{ $levelOption }}" @selected(request('level') == $levelOption)>
                                {{ \Illuminate\Support\Str::headline($levelOption) }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="form-control" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $status)
                            @php $statusOption = $enumValue($status); @endphp
                            <option value="{{ $statusOption }}" @selected(request('status') == $statusOption)>
                                {{ \Illuminate\Support\Str::headline($statusOption) }}
                            </option>
                        @endforeach
                    </select>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">Apply</button>
                        <a href="{{ route($subjectsRoute . '.index') }}" class="btn btn-outline">Reset</a>
                    </div>

                </form>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Subject</th>
                                <th scope="col">Category</th>
                                <th scope="col">Level</th>
                                <th scope="col">Type</th>
                                <th scope="col">Pass Mark</th>
                                <th scope="col" class="text-center">Exams</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($subjects as $subject)
                                @php
                                    $levelValue = $enumValue($subject->level);
                                    $typeValue = $enumValue($subject->type);
                                    $statusValue = $enumValue($subject->status);

                                    $statusClass = match (strtolower($statusValue)) {
                                        'active' => 'badge-success',
                                        'inactive' => 'badge-warning',
                                        default => 'badge-neutral',
                                    };

                                    $passMark =
                                        $subject->pass_mark !== null
                                            ? rtrim(
                                                    rtrim(number_format((float) $subject->pass_mark, 2, '.', ''), '0'),
                                                    '.',
                                                ) . '%'
                                            : null;
                                @endphp

                                <tr>
                                    <td>
                                        <div class="subject-name">{{ $subject->name }}</div>
                                        <div class="subject-code">{{ $subject->code }}</div>
                                    </td>

                                    <td>{{ $subject->category ?: '—' }}</td>

                                    <td>{{ \Illuminate\Support\Str::headline($levelValue) }}</td>

                                    <td>{{ \Illuminate\Support\Str::headline($typeValue) }}</td>

                                    <td>
                                        @if ($passMark)
                                            {{ $passMark }}
                                        @else
                                            <span class="muted">—</span>
                                        @endif
                                    </td>

                                    <td class="text-center">{{ $subject->exams_count }}</td>

                                    <td>
                                        <span class="badge {{ $statusClass }}">
                                            {{ \Illuminate\Support\Str::headline($statusValue) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="actions">
                                            <a href="{{ route($subjectsRoute . '.show', $subject) }}" class="action-btn"
                                                title="View subject" aria-label="View {{ $subject->name }}">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                                View
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty">
                                            <h3>No subjects found</h3>
                                            <p>
                                                {{ $hasFilters ? 'No subjects match your current search or filters.' : 'There are no subjects available yet.' }}
                                            </p>

                                            @if ($hasFilters)
                                                <a href="{{ route($subjectsRoute . '.index') }}"
                                                    class="btn btn-outline">Clear filters</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($subjects->total() > 0)
                    <div class="table-footer">

                        <div class="table-summary">
                            Showing
                            <strong>{{ $subjects->firstItem() }}</strong>
                            to
                            <strong>{{ $subjects->lastItem() }}</strong>
                            of
                            <strong>{{ $subjects->total() }}</strong>
                            subjects
                        </div>

                        @if ($subjects->hasPages())
                            <nav class="pagination" aria-label="Subjects pagination">
                                @if ($subjects->onFirstPage())
                                    <span class="disabled" aria-disabled="true">Previous</span>
                                @else
                                    <a href="{{ $subjects->previousPageUrl() }}" rel="prev">Previous</a>
                                @endif

                                @foreach ($subjects->getUrlRange(max(1, $subjects->currentPage() - 2), min($subjects->lastPage(), $subjects->currentPage() + 2)) as $page => $url)
                                    @if ($page == $subjects->currentPage())
                                        <span class="current" aria-current="page">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if ($subjects->hasMorePages())
                                    <a href="{{ $subjects->nextPageUrl() }}" rel="next">Next</a>
                                @else
                                    <span class="disabled" aria-disabled="true">Next</span>
                                @endif
                            </nav>
                        @endif

                    </div>
                @endif

            </section>

        </div>
    </div>

@endsection
