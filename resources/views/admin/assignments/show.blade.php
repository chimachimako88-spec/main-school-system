{{-- resources/views/admin/assignments/show.blade.php --}}

@extends('layouts.admin')

@section('title', 'Assignment Details')

@section('content')
    @php
        $dueDate = $assignment->due_date ? \Illuminate\Support\Carbon::parse($assignment->due_date) : null;

        $assignedDate = $assignment->assigned_date
            ? \Illuminate\Support\Carbon::parse($assignment->assigned_date)
            : null;

        // Status is derived from the due date (no status column is assumed).
        $isOverdue = $dueDate && $dueDate->copy()->endOfDay()->isPast();
        $assignmentStatus = $isOverdue ? 'Overdue' : 'Active';
        $statusClass = $isOverdue ? 'status-overdue' : 'status-active';

        $subjectName = $assignment->subject?->name ?? ($assignment->subject?->subject_name ?? 'Not assigned');

        $className = $assignment->schoolClass?->class_name ?? ($assignment->schoolClass?->name ?? 'Not assigned');

        $teacher = $assignment->teacher;
        $teacherName =
            $teacher?->full_name ??
            ($teacher?->name ??
                (trim(($teacher?->first_name ?? '') . ' ' . ($teacher?->last_name ?? '')) ?: 'Not assigned'));

        $academicYear = $assignment->academicYear;
        $academicYearName =
            $academicYear?->name ?? ($academicYear?->academic_year ?? ($academicYear?->year_name ?? 'Not assigned'));

        $attachmentPath = $assignment->attachment;
        $attachmentName = $attachmentPath ? basename($attachmentPath) : null;
        $attachmentExtension = $attachmentPath ? strtoupper(pathinfo($attachmentPath, PATHINFO_EXTENSION)) : null;

        // Length of the assignment window, in days.
        $windowDays = $assignedDate && $dueDate ? $assignedDate->diffInDays($dueDate) : null;
    @endphp

    <style>
        .assignment-admin {
            --as-primary: #4f46e5;
            --as-primary-dark: #4338ca;
            --as-text: #1f2937;
            --as-heading: #111827;
            --as-muted: #6b7280;
            --as-label: #374151;
            --as-surface: #ffffff;
            --as-surface-alt: #f9fafb;
            --as-border: #e5e7eb;
            --as-border-strong: #d1d5db;

            width: 100%;
            min-width: 0;
            padding: 30px;
            color: var(--as-text);
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
        }

        .assignment-admin,
        .assignment-admin *,
        .assignment-admin *::before,
        .assignment-admin *::after {
            box-sizing: border-box;
        }

        .assignment-admin a {
            text-decoration: none;
        }

        /* Page header */
        .assignment-admin .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .assignment-admin .page-header h1 {
            margin: 0 0 6px;
            font-size: 26px;
            font-weight: 700;
            color: var(--as-heading);
        }

        .assignment-admin .page-header p {
            margin: 0;
            font-size: 14px;
            color: var(--as-muted);
        }

        .assignment-admin .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .assignment-admin .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color .15s ease, border-color .15s ease;
        }

        .assignment-admin .btn:focus-visible {
            outline: 3px solid #c7d2fe;
            outline-offset: 2px;
        }

        .assignment-admin .btn-primary {
            background: var(--as-primary);
            color: #fff;
        }

        .assignment-admin .btn-primary:hover {
            background: var(--as-primary-dark);
        }

        .assignment-admin .btn-secondary {
            background: #fff;
            border-color: var(--as-border-strong);
            color: var(--as-label);
        }

        .assignment-admin .btn-secondary:hover {
            background: var(--as-surface-alt);
        }

        .assignment-admin .btn-danger {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        .assignment-admin .btn-danger:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #fff;
        }

        .assignment-admin .delete-form {
            display: inline-flex;
            margin: 0;
        }

        .assignment-admin .flash-success {
            margin-bottom: 20px;
            padding: 13px 16px;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            background: #f0fdf4;
            color: #166534;
            font-size: 14px;
        }

        /* Layout */
        .assignment-admin .layout {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
            gap: 20px;
            align-items: start;
        }

        .assignment-admin .main-column,
        .assignment-admin .side-column {
            min-width: 0;
        }

        .assignment-admin .card {
            margin-bottom: 20px;
            overflow: hidden;
            background: var(--as-surface);
            border: 1px solid var(--as-border);
            border-radius: 12px;
            box-shadow: 0 1px 2px rgb(16 24 40 / 5%);
        }

        .assignment-admin .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--as-border);
            font-size: 14px;
            font-weight: 700;
            color: var(--as-heading);
        }

        .assignment-admin .card-body {
            padding: 22px;
        }

        /* Overview */
        .assignment-admin .overview-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 4px;
        }

        .assignment-admin .assignment-title {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.35;
            color: var(--as-heading);
            overflow-wrap: anywhere;
        }

        .assignment-admin .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .assignment-admin .status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .assignment-admin .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .assignment-admin .status-overdue {
            background: #fee2e2;
            color: #991b1b;
        }

        .assignment-admin .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 12px 0 0;
        }

        .assignment-admin .chip {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border-radius: 999px;
            background: #eef2ff;
            color: #4338ca;
            font-size: 12px;
            font-weight: 600;
        }

        .assignment-admin .chip.neutral {
            background: #f3f4f6;
            color: var(--as-label);
        }

        .assignment-admin .section-label {
            margin: 22px 0 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            color: var(--as-muted);
        }

        .assignment-admin .description {
            margin: 0;
            font-size: 14px;
            line-height: 1.75;
            color: #4b5563;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* Info grid */
        .assignment-admin .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .assignment-admin .info-item {
            min-width: 0;
            padding: 14px 15px;
            border: 1px solid #eef0f4;
            border-radius: 10px;
            background: var(--as-surface-alt);
        }

        .assignment-admin .info-label {
            margin: 0 0 6px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--as-muted);
        }

        .assignment-admin .info-value {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.5;
            color: var(--as-heading);
            overflow-wrap: anywhere;
        }

        .assignment-admin .quick-list {
            display: grid;
            gap: 12px;
        }

        .assignment-admin .quick-list .info-item {
            background: #fff;
        }

        /* Timeline */
        .assignment-admin .timeline {
            position: relative;
            display: grid;
            gap: 18px;
            padding-left: 22px;
        }

        .assignment-admin .timeline::before {
            content: "";
            position: absolute;
            top: 8px;
            bottom: 8px;
            left: 5px;
            width: 2px;
            background: var(--as-border);
        }

        .assignment-admin .timeline-item {
            position: relative;
        }

        .assignment-admin .timeline-item::before {
            content: "";
            position: absolute;
            top: 4px;
            left: -22px;
            width: 12px;
            height: 12px;
            border: 2px solid var(--as-primary);
            border-radius: 50%;
            background: #fff;
        }

        .assignment-admin .timeline-item.due::before {
            background: var(--as-primary);
        }

        .assignment-admin .timeline-item.overdue::before {
            border-color: #dc2626;
            background: #dc2626;
        }

        .assignment-admin .timeline-title {
            font-size: 12px;
            font-weight: 600;
            color: var(--as-muted);
        }

        .assignment-admin .timeline-date {
            margin-top: 2px;
            font-size: 14px;
            font-weight: 700;
            color: var(--as-heading);
        }

        .assignment-admin .timeline-note {
            margin: 14px 0 0;
            font-size: 12px;
            line-height: 1.6;
            color: var(--as-muted);
        }

        /* Attachment */
        .assignment-admin .attachment {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px;
            border: 1px solid var(--as-border);
            border-radius: 10px;
            background: var(--as-surface-alt);
        }

        .assignment-admin .attachment-info {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .assignment-admin .file-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border-radius: 9px;
            background: #eef2ff;
            color: #4338ca;
            font-size: 10px;
            font-weight: 700;
        }

        .assignment-admin .attachment-name {
            min-width: 0;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.5;
            color: var(--as-heading);
            overflow-wrap: anywhere;
        }

        .assignment-admin .download {
            font-size: 13px;
            font-weight: 700;
            color: var(--as-primary);
            white-space: nowrap;
        }

        .assignment-admin .download:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 1000px) {
            .assignment-admin .layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .assignment-admin .side-column {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0 16px;
            }
        }

        @media (max-width: 640px) {
            .assignment-admin {
                padding: 16px 14px;
            }

            .assignment-admin .page-header {
                align-items: stretch;
                flex-direction: column;
                gap: 15px;
            }

            .assignment-admin .buttons .btn,
            .assignment-admin .delete-form {
                flex: 1 1 auto;
            }

            .assignment-admin .delete-form .btn {
                width: 100%;
            }

            .assignment-admin .card-body {
                padding: 16px;
            }

            .assignment-admin .overview-top {
                flex-direction: column;
            }

            .assignment-admin .assignment-title {
                font-size: 21px;
            }

            .assignment-admin .info-grid,
            .assignment-admin .side-column {
                grid-template-columns: minmax(0, 1fr);
            }

            .assignment-admin .attachment {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="assignment-admin">

        @if (session('success'))
            <div class="flash-success" role="status">{{ session('success') }}</div>
        @endif

        {{-- Page header --}}
        <header class="page-header">
            <div>
                <h1>Assignment Details</h1>
                <p>View assignment information and available resources.</p>
            </div>

            <div class="buttons">
                <a href="{{ route('admin.assignments.index') }}" class="btn btn-secondary">
                    <span aria-hidden="true">←</span> Back
                </a>

                <a href="{{ route('admin.assignments.edit', $assignment) }}" class="btn btn-primary">
                    <span aria-hidden="true">✎</span> Edit
                </a>

                <form action="{{ route('admin.assignments.destroy', $assignment) }}" method="POST" class="delete-form"
                    onsubmit="return confirm('Are you sure you want to delete this assignment? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        <span aria-hidden="true">⌫</span> Delete
                    </button>
                </form>
            </div>
        </header>

        <div class="layout">

            {{-- Main column --}}
            <div class="main-column">

                {{-- Overview --}}
                <section class="card" aria-labelledby="assignment-title">
                    <div class="card-body">
                        <div class="overview-top">
                            <h2 class="assignment-title" id="assignment-title">
                                {{ $assignment->title ?: 'Untitled assignment' }}
                            </h2>

                            <span class="status {{ $statusClass }}">{{ $assignmentStatus }}</span>
                        </div>

                        <div class="chips">
                            <span class="chip">{{ $subjectName }}</span>
                            <span class="chip neutral">{{ $className }}</span>

                            @if ($assignment->total_marks !== null)
                                <span class="chip neutral">{{ $assignment->total_marks }} marks</span>
                            @endif
                        </div>

                        <div class="section-label">Instructions</div>

                        <p class="description">
                            {{ $assignment->instructions ?: 'No assignment instructions have been provided.' }}
                        </p>
                    </div>
                </section>

                {{-- Information --}}
                <section class="card" aria-labelledby="information-heading">
                    <div class="card-header" id="information-heading">Assignment Information</div>

                    <div class="card-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">Subject</div>
                                <div class="info-value">{{ $subjectName }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Class</div>
                                <div class="info-value">{{ $className }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Teacher</div>
                                <div class="info-value">{{ $teacherName }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Total Marks</div>
                                <div class="info-value">{{ $assignment->total_marks ?? 'Not specified' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Assignment Date</div>
                                <div class="info-value">{{ $assignedDate?->format('d M Y') ?? 'Not specified' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Due Date</div>
                                <div class="info-value">{{ $dueDate?->format('d M Y') ?? 'Not specified' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Academic Year</div>
                                <div class="info-value">{{ $academicYearName }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Created</div>
                                <div class="info-value">
                                    {{ $assignment->created_at?->format('d M Y, h:i A') ?? 'Not available' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

            </div>

            {{-- Side column --}}
            <aside class="side-column">

                {{-- Timeline --}}
                <section class="card" aria-labelledby="timeline-heading">
                    <div class="card-header" id="timeline-heading">Timeline</div>

                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-title">Assigned</div>
                                <div class="timeline-date">
                                    {{ $assignedDate?->format('D, d M Y') ?? 'Not specified' }}
                                </div>
                            </div>

                            <div class="timeline-item due {{ $isOverdue ? 'overdue' : '' }}">
                                <div class="timeline-title">Due</div>
                                <div class="timeline-date">
                                    {{ $dueDate?->format('D, d M Y') ?? 'Not specified' }}
                                </div>
                            </div>
                        </div>

                        @if ($dueDate)
                            <p class="timeline-note">
                                @if ($isOverdue)
                                    The due date passed {{ $dueDate->copy()->endOfDay()->diffForHumans() }}.
                                @else
                                    Due {{ $dueDate->copy()->endOfDay()->diffForHumans() }}.
                                @endif

                                @if ($windowDays !== null)
                                    Students have {{ $windowDays }}
                                    {{ \Illuminate\Support\Str::plural('day', $windowDays) }}
                                    to complete it.
                                @endif
                            </p>
                        @endif
                    </div>
                </section>

                {{-- Attachment --}}
                <section class="card" aria-labelledby="attachment-heading">
                    <div class="card-header" id="attachment-heading">Attachment</div>

                    <div class="card-body">
                        @if ($attachmentPath)
                            <div class="attachment">
                                <div class="attachment-info">
                                    <span class="file-badge" aria-hidden="true">{{ $attachmentExtension ?: 'FILE' }}</span>
                                    <span class="attachment-name">{{ $attachmentName }}</span>
                                </div>

                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($attachmentPath) }}"
                                    class="download" target="_blank" rel="noopener noreferrer" download>
                                    Download
                                </a>
                            </div>
                        @else
                            <p class="description">No attachment has been uploaded for this assignment.</p>
                        @endif
                    </div>
                </section>

                {{-- Quick information --}}
                <section class="card" aria-labelledby="quick-heading">
                    <div class="card-header" id="quick-heading">Quick Information</div>

                    <div class="card-body">
                        <div class="quick-list">
                            <div class="info-item">
                                <div class="info-label">Assignment ID</div>
                                <div class="info-value">#{{ $assignment->getKey() }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Last Updated</div>
                                <div class="info-value">
                                    {{ $assignment->updated_at?->format('d M Y') ?? 'Not available' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

            </aside>
        </div>
    </div>
@endsection
