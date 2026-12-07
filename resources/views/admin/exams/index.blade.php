@extends($layout)

@section('title', 'Examinations')


<style>
    .exam-page {
        color: #1f2937;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 27px;
        margin-bottom: 6px;
    }

    .page-header p {
        color: #6b7280;
        font-size: 14px;
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        padding: 10px 15px;
        border: none;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-primary {
        background: #4f46e5;
        color: white;
    }

    .btn-primary:hover {
        background: #4338ca;
    }

    .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 20px;
        min-width: 0;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .stat-card p {
        color: #6b7280;
        font-size: 13px;
    }

    .stat-card h3 {
        margin-top: 10px;
        font-size: 25px;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        background: #eef2ff;
        color: #4f46e5;
        border-radius: 8px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
    }

    .table-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
    }

    .table-header {
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        border-bottom: 1px solid #e5e7eb;
    }

    .table-header h3 {
        font-size: 16px;
    }

    .filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .filters input,
    .filters select {
        height: 40px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        padding: 0 12px;
        background: white;
        color: #374151;
        outline: none;
        font-size: 12px;
        min-width: 135px;
    }

    .filters input {
        min-width: 200px;
    }

    .filters input:focus,
    .filters select:focus {
        border-color: #4f46e5;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .exam-table {
        width: 100%;
        min-width: 1000px;
        border-collapse: collapse;
    }

    .exam-table th,
    .exam-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #edf0f4;
        text-align: left;
        font-size: 13px;
        vertical-align: middle;
    }

    .exam-table th {
        background: #f9fafb;
        color: #6b7280;
        font-size: 11px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .exam-table tbody tr:hover {
        background: #fafafa;
    }

    .exam-name {
        font-weight: 600;
        min-width: 160px;
    }

    .exam-id {
        color: #6b7280;
        font-size: 11px;
        margin-top: 4px;
    }

    .badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .scheduled {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .ongoing {
        background: #fef3c7;
        color: #92400e;
    }

    .completed {
        background: #dcfce7;
        color: #166534;
    }

    .cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    .unknown {
        background: #f3f4f6;
        color: #374151;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 33px;
        height: 33px;
        border: 1px solid #e5e7eb;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        color: #374151;
        font-size: 15px;
    }

    .action-btn:hover {
        background: #f3f4f6;
    }

    .action-btn.delete:hover {
        background: #fee2e2;
        color: #991b1b;
    }

    .inline-form {
        display: inline-flex;
        margin: 0;
    }

    .empty {
        padding: 35px 20px;
        text-align: center;
        color: #6b7280;
        font-size: 14px;
    }

    .pagination-wrapper {
        padding: 18px 20px;
        border-top: 1px solid #edf0f4;
    }

    .pagination-wrapper nav p {
        font-size: 12px;
        color: #6b7280;
    }

    .alert {
        padding: 13px 15px;
        border-radius: 7px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
    }

    .filter-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    @media (max-width: 1100px) {
        .stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .table-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .filters {
            width: 100%;
        }

        .filters input {
            flex: 1;
        }
    }

    @media (max-width: 600px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-header h1 {
            font-size: 23px;
        }

        .stats {
            grid-template-columns: 1fr;
        }

        .filters {
            flex-direction: column;
        }

        .filters input,
        .filters select {
            width: 100%;
        }

        .filter-actions .btn {
            flex: 1;
        }

        .table-header {
            padding: 15px;
        }
    }
</style>


@section('content')
    @php
        /*
    |--------------------------------------------------------------------------
    | Current-page statistics
    |--------------------------------------------------------------------------
    | The controller paginates 15 records. These counts refer to the
    | current page, not every examination in the database.
    */

        $pageExams = $exams->getCollection();

        $totalExams = $pageExams->count();

        $scheduledExams = $pageExams
            ->filter(function ($exam) {
                $status = $exam->status instanceof \BackedEnum ? $exam->status->value : $exam->status;

                return strtolower((string) $status) === 'scheduled';
            })
            ->count();

        $ongoingExams = $pageExams
            ->filter(function ($exam) {
                $status = $exam->status instanceof \BackedEnum ? $exam->status->value : $exam->status;

                return strtolower((string) $status) === 'ongoing';
            })
            ->count();

        $completedExams = $pageExams
            ->filter(function ($exam) {
                $status = $exam->status instanceof \BackedEnum ? $exam->status->value : $exam->status;

                return strtolower((string) $status) === 'completed';
            })
            ->count();

        $termLabels = [
            'first_term' => 'First Term',
            'second_term' => 'Second Term',
            'third_term' => 'Third Term',
            'first' => 'First Term',
            'second' => 'Second Term',
            'third' => 'Third Term',
        ];

        $statusLabels = [
            'scheduled' => 'Scheduled',
            'ongoing' => 'Ongoing',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ];
    @endphp

    <main class="content exam-page">

        <div class="page-header">
            <div>
                <h1>Examinations</h1>
                <p>{{ $canManageExams ? 'Manage examination schedules for your permitted classes.' : 'View examination schedules available to your classes.' }}</p>
            </div>

            @if ($canManageExams)
                <a href="{{ route($routePrefix . '.exams.create') }}" class="btn btn-primary">
                    + Create Examination
                </a>
            @endif
        </div>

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

        {{-- Statistics for the current pagination page --}}
        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Exams on This Page</p>
                        <h3>{{ $totalExams }}</h3>
                    </div>

                    <div class="stat-icon">📝</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Scheduled</p>
                        <h3>{{ $scheduledExams }}</h3>
                    </div>

                    <div class="stat-icon">📅</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Ongoing</p>
                        <h3>{{ $ongoingExams }}</h3>
                    </div>

                    <div class="stat-icon">⏳</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div>
                        <p>Completed</p>
                        <h3>{{ $completedExams }}</h3>
                    </div>

                    <div class="stat-icon">✓</div>
                </div>
            </div>

        </section>

        {{-- Examination table --}}
        <section class="table-card">

            <div class="table-header">
                <div>
                    <h3>Exam Sessions</h3>
                    <p style="color:#6b7280;font-size:12px;margin-top:5px;">
                        {{ $exams->total() }} examination(s) found.
                    </p>
                </div>

                {{-- These filters are handled by ExamController@index --}}
                <form action="{{ route($routePrefix . '.exams.index') }}" method="GET" class="filters">

                    <input type="search" id="searchInput" name="search" value="{{ request('search') }}"
                        placeholder="Search all examinations..." aria-label="Search examinations">

                    <select name="academic_year_id" aria-label="Filter by academic year">

                        <option value="">All Academic Years</option>

                        @foreach ($academicYears as $academicYear)
                            <option value="{{ $academicYear->id }}" @selected((string) request('academic_year_id') === (string) $academicYear->id)>
                                {{ $academicYear->name ??
                                    ($academicYear->academic_year ?? ($academicYear->year ?? 'Academic Year #' . $academicYear->id)) }}
                            </option>
                        @endforeach

                    </select>

                    <select name="term" aria-label="Filter by term">
                        <option value="">All Terms</option>

                        @foreach ($termLabels as $value => $label)
                            <option value="{{ $value }}" @selected(request('term') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" aria-label="Filter by status">
                        <option value="">All Statuses</option>

                        @foreach ($statusLabels as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            Filter
                        </button>

                        <a href="{{ route($routePrefix . '.exams.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </form>
            </div>

            <div class="table-wrapper">

                <table class="exam-table">

                    <thead>
                        <tr>
                            <th>Examination</th>
                            <th>Academic Year</th>
                            <th>Term</th>
                            <th>Classes</th>
                            <th>Subjects</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="examTable">

                        @forelse ($exams as $exam)
                            @php
                                $termValue = $exam->term instanceof \BackedEnum ? $exam->term->value : $exam->term;

                                $statusValue =
                                    $exam->status instanceof \BackedEnum ? $exam->status->value : $exam->status;

                                $termValue = strtolower((string) $termValue);
                                $statusValue = strtolower((string) $statusValue);

                                $termLabel = $termLabels[$termValue] ?? ucfirst(str_replace('_', ' ', $termValue));

                                $statusLabel =
                                    $statusLabels[$statusValue] ?? ucfirst(str_replace('_', ' ', $statusValue));

                                $academicYear = $exam->academicYear;

                                $academicYearLabel = $academicYear
                                    ? $academicYear->name ??
                                        ($academicYear->academic_year ??
                                            ($academicYear->year ?? 'Academic Year #' . $academicYear->id))
                                    : 'Not assigned';
                            @endphp

                            <tr>
                                <td>
                                    <div class="exam-name">
                                        {{ $exam->name }}
                                    </div>

                                    <div class="exam-id">
                                        Examination #{{ $exam->id }}
                                    </div>
                                </td>

                                <td>{{ $academicYearLabel }}</td>

                                <td>{{ $termLabel }}</td>
                                <td>{{ $exam->classes->pluck('class_name')->implode(', ') ?: '—' }}</td>
                                <td>{{ $exam->subjects->pluck('name')->implode(', ') ?: '—' }}</td>

                                <td>
                                    {{ $exam->start_date ? \Illuminate\Support\Carbon::parse($exam->start_date)->format('d M Y') : '—' }}
                                </td>

                                <td>
                                    {{ $exam->end_date ? \Illuminate\Support\Carbon::parse($exam->end_date)->format('d M Y') : '—' }}
                                </td>

                                <td>
                                    <span
                                        class="badge {{ in_array($statusValue, ['scheduled', 'ongoing', 'completed', 'cancelled'], true) ? $statusValue : 'unknown' }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">

                                        <a href="{{ route($routePrefix . '.exams.show', $exam) }}" class="action-btn"
                                            title="View examination" aria-label="View examination">
                                            👁
                                        </a>

                                        @if ($canManageExams && $exam->can_manage_for_user)
                                            <a href="{{ route($routePrefix . '.exams.edit', $exam) }}" class="action-btn"
                                                title="Edit examination" aria-label="Edit examination">
                                                ✎
                                            </a>

                                            <form action="{{ route($routePrefix . '.exams.destroy', $exam) }}" method="POST"
                                                class="inline-form"
                                                onsubmit="return confirm('Are you sure you want to delete this examination?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-btn delete" title="Delete examination"
                                                    aria-label="Delete examination">
                                                    🗑
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr id="noExamsRow">
                                <td colspan="9" class="empty">
                                    No examinations found.
                                    @if ($canManageExams)
                                        <a href="{{ route($routePrefix . '.exams.create') }}" style="color:#4f46e5;font-weight:600;">
                                            Create an examination
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse

                        <tr id="searchEmptyRow" style="display:none;">
                            <td colspan="9" class="empty">
                                No examinations match your search.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            {{-- Pagination retains the applied filters --}}
            @if ($exams->hasPages())
                <div class="pagination-wrapper">
                    {{ $exams->links() }}
                </div>
            @endif

        </section>

    </main>

@endsection
