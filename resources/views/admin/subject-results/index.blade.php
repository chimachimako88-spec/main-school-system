@extends('layouts.admin')

@section('title', 'Subject Results')

@section('content')

    <style>
        .subject-results-page {
            padding: 28px;
            color: #1f2937;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .subject-results-page *,
        .subject-results-page *::before,
        .subject-results-page *::after {
            box-sizing: border-box;
        }

        .subject-results-page a {
            text-decoration: none;
            color: inherit;
        }

        .subject-results-page button,
        .subject-results-page input,
        .subject-results-page select {
            font: inherit;
        }

        .subject-results-page .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 25px;
        }

        .subject-results-page .page-header h1 {
            font-size: 25px;
            margin: 0;
        }

        .subject-results-page .page-header p {
            color: #6b7280;
            margin-top: 5px;
            font-size: 14px;
        }

        .subject-results-page .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            white-space: nowrap;
        }

        .subject-results-page .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .subject-results-page .btn-primary:hover {
            background: #1d4ed8;
        }

        .subject-results-page .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .subject-results-page .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .subject-results-page .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .subject-results-page .stat-info span {
            color: #6b7280;
            font-size: 13px;
        }

        .subject-results-page .stat-info h2 {
            margin-top: 7px;
            font-size: 25px;
        }

        .subject-results-page .stat-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .subject-results-page .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .subject-results-page .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .subject-results-page .card-header h3 {
            font-size: 16px;
            margin: 0;
        }

        .subject-results-page .filters {
            padding: 18px 20px;
            display: grid;
            grid-template-columns: minmax(220px, 2fr) repeat(4, minmax(120px, 1fr));
            gap: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .subject-results-page .form-control {
            width: 100%;
            min-width: 0;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: #1f2937;
            font-size: 13px;
        }

        .subject-results-page .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
        }

        .subject-results-page .filter-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .subject-results-page .table-container {
            overflow-x: auto;
        }

        .subject-results-page table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        .subject-results-page th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
            text-align: left;
            padding: 14px 16px;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }

        .subject-results-page td {
            padding: 15px 16px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
            vertical-align: middle;
        }

        .subject-results-page tbody tr:hover {
            background: #fafafa;
        }

        .subject-results-page .student {
            font-weight: 600;
        }

        .subject-results-page .admission {
            color: #6b7280;
            font-size: 11px;
            margin-top: 3px;
        }

        .subject-results-page .grade {
            display: inline-flex;
            min-width: 32px;
            height: 32px;
            padding: 0 6px;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            background: #eff6ff;
            color: #2563eb;
            font-weight: 700;
        }

        .subject-results-page .badge {
            display: inline-flex;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .subject-results-page .badge-success {
            background: #ecfdf5;
            color: #059669;
        }

        .subject-results-page .badge-warning {
            background: #fffbeb;
            color: #d97706;
        }

        .subject-results-page .badge-danger {
            background: #fef2f2;
            color: #dc2626;
        }

        .subject-results-page .actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .subject-results-page .action-btn {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            border: 1px solid #e5e7eb;
            background: #fff;
            color: #374151;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .subject-results-page .action-btn:hover {
            background: #f3f4f6;
        }

        .subject-results-page .action-btn-danger {
            color: #dc2626;
            border-color: #fecaca;
        }

        .subject-results-page .action-btn-danger:hover {
            background: #fef2f2;
        }

        .subject-results-page .action-btn:disabled {
            opacity: .45;
            cursor: not-allowed;
            background: #f9fafb;
        }

        .subject-results-page .delete-form {
            margin: 0;
        }

        .subject-results-page .empty {
            padding: 50px 20px;
            text-align: center;
            color: #6b7280;
        }

        .subject-results-page .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .subject-results-page .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .subject-results-page .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .subject-results-page .pagination {
            padding: 18px 20px;
            border-top: 1px solid #e5e7eb;
        }

        .subject-results-page .pagination nav p {
            font-size: 12px;
            color: #6b7280;
        }

        @media (max-width: 1200px) {
            .subject-results-page .filters {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 1000px) {
            .subject-results-page .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .subject-results-page {
                padding: 18px;
            }

            .subject-results-page .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .subject-results-page .stats,
            .subject-results-page .filters {
                grid-template-columns: 1fr;
            }

            .subject-results-page .card-header {
                align-items: flex-start;
            }
        }
    </style>

    @php
        /*
         * Totals are computed over the full result set, not just the current page.
         * For larger datasets, move this aggregate query into the controller.
         */
        $totals = \App\Models\SubjectResult::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN LOWER(status) = 'published' THEN 1 ELSE 0 END) as published")
            ->selectRaw("SUM(CASE WHEN LOWER(status) = 'draft' THEN 1 ELSE 0 END) as draft")
            ->selectRaw("SUM(CASE WHEN grade = 'F' OR total_score < 40 THEN 1 ELSE 0 END) as failed")
            ->first();

        $totalResults = (int) ($totals->total ?? 0);
        $publishedResults = (int) ($totals->published ?? 0);
        $draftResults = (int) ($totals->draft ?? 0);
        $failedResults = (int) ($totals->failed ?? 0);

        $gradeFor = function (float $score): string {
            return match (true) {
                $score >= 80 => 'A',
                $score >= 70 => 'B',
                $score >= 60 => 'C',
                $score >= 50 => 'D',
                $score >= 40 => 'E',
                default => 'F',
            };
        };
    @endphp

    <main class="subject-results-page">

        <div class="page-header">
            <div>
                <h1>Subject Results</h1>
                <p>Manage student subject results and examination scores.</p>
            </div>

            <a href="{{ route('admin.subject-results.create') }}" class="btn btn-primary">
                <span aria-hidden="true">＋</span>
                Add Result
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- STATISTICS --}}
        <div class="stats">
            <div class="stat-card">
                <div class="stat-info">
                    <span>Total Results</span>
                    <h2>{{ number_format($totalResults) }}</h2>
                </div>
                <div class="stat-icon" aria-hidden="true">▥</div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span>Published</span>
                    <h2>{{ number_format($publishedResults) }}</h2>
                </div>
                <div class="stat-icon" aria-hidden="true">✓</div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span>Draft</span>
                    <h2>{{ number_format($draftResults) }}</h2>
                </div>
                <div class="stat-icon" aria-hidden="true">◷</div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span>Failed</span>
                    <h2>{{ number_format($failedResults) }}</h2>
                </div>
                <div class="stat-icon" aria-hidden="true">!</div>
            </div>
        </div>

        {{-- RESULTS TABLE --}}
        <div class="card">

            <div class="card-header">
                <h3>All Subject Results</h3>
            </div>

            {{-- FILTERS --}}
            <form action="{{ route('admin.subject-results.index') }}" method="GET" class="filters">
                <input type="search" name="search" class="form-control" placeholder="Search student or subject..."
                    value="{{ request('search') }}">

                <select name="exam_id" class="form-control">
                    <option value="">All Exam Sessions</option>
                    @foreach ($exams as $exam)
                        <option value="{{ $exam->id }}" @selected((string) request('exam_id') === (string) $exam->id)>
                            {{ $exam->name ?? ($exam->title ?? 'Exam #' . $exam->id) }}
                        </option>
                    @endforeach
                </select>

                <select name="student_id" class="form-control">
                    <option value="">All Students</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" @selected((string) request('student_id') === (string) $student->id)>
                            {{ $student->first_name }} {{ $student->last_name }}
                        </option>
                    @endforeach
                </select>

                <select name="subject_id" class="form-control">
                    <option value="">All Subjects</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected((string) request('subject_id') === (string) $subject->id)>
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>

                <select name="status" class="form-control">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                    <a href="{{ route('admin.subject-results.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Exam Session</th>
                            <th>CA</th>
                            <th>Exam</th>
                            <th>Total</th>
                            <th>Grade</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($results as $result)
                            @php
                                $student = $result->student;
                                $subject = $result->subject;
                                $exam = $result->exam;

                                $statusValue = $result->status?->value ?? ($result->status ?? 'draft');
                                $statusLabel = $result->status?->label() ?? ucfirst((string) $statusValue);
                                $isPublished = $result->isPublished();

                                $statusClass = match (strtolower((string) $statusValue)) {
                                    'published' => 'badge-success',
                                    'draft' => 'badge-warning',
                                    default => 'badge-danger',
                                };

                                $caScore = (float) ($result->ca_score ?? 0);
                                $examScore = (float) ($result->exam_score ?? 0);
                                $totalScore = (float) ($result->total ?? $caScore + $examScore);
                                $gradeValue = $result->grade ?? $gradeFor($totalScore);

                                // Prefer withCount('reportCards') in the controller to avoid an N+1 query.
                                $hasReportCards = isset($result->report_cards_count)
                                    ? $result->report_cards_count > 0
                                    : $result->reportCards()->exists();

                                $deleteMessage = $isPublished
                                    ? 'This result is PUBLISHED. Deleting it will remove it permanently and students may no longer see it. Continue?'
                                    : 'Are you sure you want to delete this draft result?';
                            @endphp

                            <tr>
                                <td>
                                    <div class="student">
                                        {{ $student ? trim($student->first_name . ' ' . $student->last_name) : 'Student not found' }}
                                    </div>
                                    <div class="admission">
                                        {{ $student->admission_no ?? ($student->student_no ?? 'N/A') }}
                                    </div>
                                </td>

                                <td>{{ $student->schoolClass->name ?? ($student->schoolClass->class_name ?? 'N/A') }}</td>

                                <td><strong>{{ $subject->name ?? 'Subject not found' }}</strong></td>

                                <td>{{ $exam->name ?? ($exam->title ?? 'N/A') }}</td>

                                <td>{{ number_format($caScore, 2) }}</td>
                                <td>{{ number_format($examScore, 2) }}</td>

                                <td><strong>{{ number_format($totalScore, 2) }}</strong>/100</td>

                                <td><span class="grade">{{ $gradeValue }}</span></td>

                                <td><span class="badge {{ $statusClass }}">{{ $statusLabel }}</span></td>

                                <td>
                                    <div class="actions">

                                        <a href="{{ route('admin.subject-results.show', $result) }}" class="action-btn"
                                            title="View result" aria-label="View result">&#128065;</a>

                                        @unless ($isPublished)
                                            <a href="{{ route('admin.subject-results.edit', $result) }}" class="action-btn"
                                                title="Edit result" aria-label="Edit result">&#9998;</a>
                                        @endunless

                                        {{-- Delete: available for both draft and published results --}}

                                        <form action="{{ route('admin.subject-results.destroy', $result) }}" method="POST"
                                            class="delete-form" onsubmit="return confirm(@js($deleteMessage));">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-btn action-btn-danger"
                                                title="Delete {{ $isPublished ? 'published' : 'draft' }} result"
                                                aria-label="Delete result">&#128465;</button>
                                        </form>


                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">
                                    <div class="empty">
                                        <h3>No subject results found.</h3>
                                        <p style="margin-top:8px;">Try changing your filters or add a new result.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($results->hasPages())
                <div class="pagination">
                    {{ $results->links() }}
                </div>
            @endif

        </div>

    </main>

@endsection
