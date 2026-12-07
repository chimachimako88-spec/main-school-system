@extends('layouts.admin')

@section('title', 'Subjects')
<link rel="stylesheet" href="https://cloudflare.com">


@section('content')

    @php
        $enumValue = static fn($value) => $value instanceof \BackedEnum ? $value->value : (string) $value;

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
    @endphp

    <style>
        .subjects-index {
            color: #1f2937;
            font-family: "Segoe UI", Arial, sans-serif;
        }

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

        .subjects-index .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 25px;
        }

        .subjects-index .page-header h1 {
            font-size: 25px;
            margin: 0;
        }

        .subjects-index .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin-top: 5px;
        }

        .subjects-index .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            white-space: nowrap;
        }

        .subjects-index .btn-primary {
            background: #2563eb;
            color: white;
        }

        .subjects-index .btn-primary:hover {
            background: #1d4ed8;
        }

        .subjects-index .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .subjects-index .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .subjects-index .stat-card span {
            color: #6b7280;
            font-size: 13px;
        }

        .subjects-index .stat-card h2 {
            margin-top: 7px;
            font-size: 25px;
        }

        .subjects-index .stat-icon {
            flex-shrink: 0;
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .subjects-index .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .subjects-index .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .subjects-index .card-header h3 {
            font-size: 16px;
            margin: 0;
        }

        .subjects-index .filters {
            padding: 18px 20px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .subjects-index .form-control {
            width: 100%;
            min-width: 0;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: white;
            font-size: 13px;
            color: #1f2937;
        }

        .subjects-index .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .subjects-index .filter-actions {
            display: flex;
            gap: 8px;
        }

        .subjects-index .filter-btn,
        .subjects-index .reset-btn {
            border-radius: 7px;
            padding: 10px 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            white-space: nowrap;
        }

        .subjects-index .filter-btn {
            border: none;
            background: #2563eb;
            color: white;
        }

        .subjects-index .reset-btn {
            border: 1px solid #d1d5db;
            background: white;
            color: #374151;
        }

        .subjects-index .table-container {
            overflow-x: auto;
        }

        .subjects-index table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        .subjects-index th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            text-align: left;
            padding: 14px 16px;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }

        .subjects-index td {
            padding: 15px 16px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
            vertical-align: middle;
        }

        .subjects-index tbody tr:hover {
            background: #fafafa;
        }

        .subjects-index .subject-name {
            font-weight: 700;
        }

        .subjects-index .subject-code {
            color: #6b7280;
            font-size: 11px;
            margin-top: 3px;
        }

        .subjects-index .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .subjects-index .badge-success {
            background: #ecfdf5;
            color: #059669;
        }

        .subjects-index .badge-warning {
            background: #fffbeb;
            color: #d97706;
        }

        .subjects-index .badge-neutral {
            background: #f3f4f6;
            color: #4b5563;
        }

        .subjects-index .actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .subjects-index .action-btn {
            width: 33px;
            height: 33px;
            border: 1px solid #e5e7eb;
            background: white;
            color: #374151;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 15px;
        }

        .subjects-index .action-btn:hover {
            background: #f3f4f6;
        }

        .subjects-index .delete-btn {
            color: #dc2626;
        }

        .subjects-index .empty {
            padding: 45px 20px;
            text-align: center;
            color: #6b7280;
        }

        .subjects-index .empty h3 {
            color: #374151;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .subjects-index .empty p {
            font-size: 13px;
            margin-bottom: 16px;
        }

        .subjects-index .alert {
            padding: 12px 15px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .subjects-index .alert-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .subjects-index .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .subjects-index .table-footer {
            padding: 16px 20px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .subjects-index .table-summary {
            color: #6b7280;
            font-size: 12px;
        }

        .subjects-index .pagination {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .subjects-index .pagination a,
        .subjects-index .pagination span {
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 12px;
            color: #374151;
        }

        .subjects-index .pagination .current {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        .subjects-index .pagination .disabled {
            color: #9ca3af;
            background: #f9fafb;
        }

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

            .subjects-index .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .subjects-index .stats {
                grid-template-columns: 1fr;
            }

            .subjects-index .filters {
                grid-template-columns: 1fr;
                padding: 15px;
            }

            .subjects-index .filter-actions {
                grid-column: auto;
            }

            .subjects-index .table-footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="subjects-index">
        <main class="content">

            {{-- Page heading --}}
            <div class="page-header">
                <div>
                    <h1>Subjects</h1>
                    <p>Manage all subjects offered in the school.</p>
                </div>

                <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
                    <span aria-hidden="true"></span>
                    Add Subject
                </a>
            </div>

            {{-- Session messages --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Statistics for the current page --}}
            <div class="stats">

                <div class="stat-card">
                    <div>
                        <span>Subjects on This Page</span>
                        <h2>{{ $totalOnPage }}</h2>
                    </div>
                    <div class="stat-icon" aria-hidden="true"></div>
                </div>

                <div class="stat-card">
                    <div>
                        <span>Active on This Page</span>
                        <h2>{{ $activeOnPage }}</h2>
                    </div>
                    <div class="stat-icon" aria-hidden="true"></div>
                </div>

                <div class="stat-card">
                    <div>
                        <span>Inactive on This Page</span>
                        <h2>{{ $inactiveOnPage }}</h2>
                    </div>
                    <div class="stat-icon" aria-hidden="true"></div>
                </div>

                <div class="stat-card">
                    <div>
                        <span>Core on This Page</span>
                        <h2>{{ $coreOnPage }}</h2>
                    </div>
                    <div class="stat-icon" aria-hidden="true"></div>
                </div>

            </div>

            {{-- Subjects table and filters --}}
            <div class="card">

                <div class="card-header">
                    <h3>All Subjects</h3>
                </div>

                <form action="{{ route('admin.subjects.index') }}" method="GET" class="filters">

                    {{-- Search --}}
                    <input type="search" name="search" class="form-control" placeholder="Search subject name or code..."
                        value="{{ request('search') }}" aria-label="Search subjects by name or code">

                    {{-- Category filter --}}
                    <select name="category" class="form-control" aria-label="Filter by category">
                        <option value="">All Categories</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(request('category') == $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Level filter --}}
                    <select name="level" class="form-control" aria-label="Filter by level">
                        <option value="">All Levels</option>

                        @foreach ($levels as $level)
                            @php
                                $levelValue = $enumValue($level);
                            @endphp

                            <option value="{{ $levelValue }}" @selected(request('level') == $levelValue)>
                                {{ \Illuminate\Support\Str::headline($levelValue) }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Status filter --}}
                    <select name="status" class="form-control" aria-label="Filter by status">
                        <option value="">All Statuses</option>

                        @foreach ($statuses as $status)
                            @php
                                $statusValue = $enumValue($status);
                            @endphp

                            <option value="{{ $statusValue }}" @selected(request('status') == $statusValue)>
                                {{ \Illuminate\Support\Str::headline($statusValue) }}
                            </option>
                        @endforeach
                    </select>

                    <div class="filter-actions">
                        <button type="submit" class="filter-btn">
                            Search / Filter
                        </button>

                        <a href="{{ route('admin.subjects.index') }}" class="reset-btn">
                            Reset
                        </a>
                    </div>

                </form>

                <div class="table-container">
                    <table>

                        <thead>
                            <tr>

                                <th>Subject</th>
                                <th>Category</th>
                                <th>Level</th>
                                <th>Type</th>
                                <th>Pass Mark</th>
                                <th>Exams</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($subjects as $subject)
                                @php
                                    $levelValue = $enumValue($subject->level);
                                    $typeValue = $enumValue($subject->type);
                                    $statusValue = $enumValue($subject->status);

                                    $statusKey = strtolower($statusValue);

                                    $statusClass = match ($statusKey) {
                                        'active' => 'badge-success',
                                        'inactive' => 'badge-warning',
                                        default => 'badge-neutral',
                                    };
                                @endphp

                                <tr>
                                    <td>
                                        <div class="subject-name">
                                            {{ $subject->name }}
                                        </div>

                                        <div class="subject-code">
                                            {{ $subject->code }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $subject->category ?: '—' }}
                                    </td>

                                    <td>
                                        {{ \Illuminate\Support\Str::headline($levelValue) }}
                                    </td>

                                    <td>
                                        {{ \Illuminate\Support\Str::headline($typeValue) }}
                                    </td>

                                    <td>
                                        {{ $subject->pass_mark !== null
                                            ? rtrim(rtrim(number_format((float) $subject->pass_mark, 2, '.', ''), '0'), '.')
                                            : '—' }}%
                                    </td>

                                    <td>
                                        {{ $subject->exams_count }}
                                    </td>

                                    <td>
                                        <span class="badge {{ $statusClass }}">
                                            {{ \Illuminate\Support\Str::headline($statusValue) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="actions">

                                            {{-- View --}}
                                            <a href="{{ route('admin.subjects.show', $subject) }}" class="action-btn"
                                                title="View subject" aria-label="View {{ $subject->name }}">
                                                <span aria-hidden="true">
                                                    <i class="fa-solid fa-eye"></i>
                                                </span>
                                            </a>

                                            {{-- Edit --}}
                                            <a href="{{ route('admin.subjects.edit', $subject) }}" class="action-btn"
                                                title="Edit subject" aria-label="Edit {{ $subject->name }}">
                                                <i class="fa-solid fa-eye"></i>

                                            </a>

                                            {{-- Delete --}}
                                            <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this subject? This action cannot be undone.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-btn delete-btn" title="Delete subject"
                                                    aria-label="Delete {{ $subject->name }}">
                                                    <i class="fa-solid fa-trash"></i>

                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty">
                                            <h3>No subjects found</h3>
                                            <p>
                                                No subjects match your current search or filters.
                                            </p>

                                            <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
                                                ＋ Add Subject
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                @if ($subjects->hasPages() || $subjects->total() > 0)
                    <div class="table-footer">

                        <div class="table-summary">
                            Showing
                            <strong>{{ $subjects->firstItem() ?? 0 }}</strong>
                            to
                            <strong>{{ $subjects->lastItem() ?? 0 }}</strong>
                            of
                            <strong>{{ $subjects->total() }}</strong>
                            subjects
                        </div>

                        <div class="pagination">
                            @if ($subjects->onFirstPage())
                                <span class="disabled" aria-disabled="true">
                                    Previous
                                </span>
                            @else
                                <a href="{{ $subjects->previousPageUrl() }}">
                                    Previous
                                </a>
                            @endif

                            @foreach ($subjects->getUrlRange(max(1, $subjects->currentPage() - 2), min($subjects->lastPage(), $subjects->currentPage() + 2)) as $page => $url)
                                @if ($page == $subjects->currentPage())
                                    <span class="current" aria-current="page">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            @if ($subjects->hasMorePages())
                                <a href="{{ $subjects->nextPageUrl() }}">
                                    Next
                                </a>
                            @else
                                <span class="disabled" aria-disabled="true">
                                    Next
                                </span>
                            @endif
                        </div>

                    </div>
                @endif

            </div>

        </main>
    </div>

@endsection
