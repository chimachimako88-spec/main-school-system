{{-- resources/views/student/assignments/show.blade.php --}}

@extends(request()->routeIs('student.*') ? 'layouts.student' : (request()->routeIs('teacher.*') ? 'layouts.teacher' : (request()->routeIs('parent.*') ? 'layouts.parent' : 'layouts.admin')))

@section('title', 'Assignment Details')

@section('content')
    @php
        /*
         * Variables from StudentPortalController@assignmentShow:
         *   $assignment   (subject, teacher and academicYear are loaded)
         *   $schoolClass  (the student's class)
         *   $downloadUrl  (attachment URL, or null)
         *
         * The role fallbacks below keep the view usable for other roles,
         * whose controllers may not pass $schoolClass or $downloadUrl.
         */
        $area = request()->routeIs('student.*')
            ? 'student'
            : (request()->routeIs('teacher.*')
                ? 'teacher'
                : (request()->routeIs('parent.*')
                    ? 'parent'
                    : 'admin'));

        $canManage = $area === 'admin';

        $indexRoute = $area . '.assignments.index';
        $editRoute = $area . '.assignments.edit';
        $destroyRoute = $area . '.assignments.destroy';

        $dueDate = $assignment->due_date ? \Illuminate\Support\Carbon::parse($assignment->due_date) : null;

        $assignedDate = $assignment->assigned_date
            ? \Illuminate\Support\Carbon::parse($assignment->assigned_date)
            : null;

        $isOverdue = $dueDate && $dueDate->copy()->endOfDay()->isPast();
        $assignmentStatus = $isOverdue ? 'Overdue' : 'Active';
        $statusClass = $isOverdue ? 'status-overdue' : 'status-active';

        $subjectName = $assignment->subject?->name ?? ($assignment->subject?->subject_name ?? 'Not assigned');

        $classModel = $schoolClass ?? $assignment->schoolClass;
        $className = $classModel?->class_name ?? ($classModel?->name ?? 'Not assigned');

        $teacher = $assignment->teacher;
        $teacherName =
            $teacher?->full_name ??
            ($teacher?->name ??
                (trim(($teacher?->first_name ?? '') . ' ' . ($teacher?->last_name ?? '')) ?: 'Not assigned'));

        $academicYearName =
            $assignment->academicYear?->name ??
            ($assignment->academicYear?->year_name ?? ($assignment->academicYear?->academic_year ?? 'Not assigned'));

        $attachmentPath = $assignment->getAttribute('attachment');
        $attachmentName = $attachmentPath ? basename($attachmentPath) : null;
        $attachmentUrl = $attachmentPath
            ? $downloadUrl ?? \Illuminate\Support\Facades\Storage::disk('public')->url($attachmentPath)
            : null;

        $backUrl = \Illuminate\Support\Facades\Route::has($indexRoute) ? route($indexRoute) : url()->previous();

        $canEdit = $canManage && \Illuminate\Support\Facades\Route::has($editRoute);
        $canDelete = $canManage && \Illuminate\Support\Facades\Route::has($destroyRoute);
    @endphp

    <style>
        .assignment-page {
            width: 100%;
            min-width: 0;
            padding: 28px;
            color: #1f2937;
        }

        .assignment-page *,
        .assignment-page *::before,
        .assignment-page *::after {
            box-sizing: border-box;
        }

        .assignment-page .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 24px;
        }

        .assignment-page .page-header h1 {
            margin: 0 0 7px;
            font-size: 25px;
            line-height: 1.3;
            font-weight: 700;
            color: #111827;
        }

        .assignment-page .page-header p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }

        .assignment-page .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .assignment-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: background .18s ease, border-color .18s ease;
        }

        .assignment-page .btn:focus-visible {
            outline: 3px solid #93c5fd;
            outline-offset: 2px;
        }

        .assignment-page .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .assignment-page .btn-primary:hover {
            background: #1d4ed8;
        }

        .assignment-page .btn-secondary {
            background: #fff;
            color: #374151;
            border-color: #d1d5db;
        }

        .assignment-page .btn-secondary:hover {
            background: #f9fafb;
        }

        .assignment-page .btn-danger {
            background: #dc2626;
            color: #fff;
        }

        .assignment-page .btn-danger:hover {
            background: #b91c1c;
        }

        .assignment-page .layout {
            display: grid;
            grid-template-columns: minmax(0, 1.8fr) minmax(250px, .85fr);
            gap: 20px;
            align-items: start;
        }

        .assignment-page .main-column,
        .assignment-page .side-column {
            min-width: 0;
        }

        .assignment-page .card {
            margin-bottom: 20px;
            overflow: hidden;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 1px 2px rgb(15 23 42 / 5%);
        }

        .assignment-page .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #e5e7eb;
            color: #111827;
            font-size: 14px;
            font-weight: 700;
        }

        .assignment-page .card-body {
            padding: 20px;
        }

        .assignment-page .assignment-title {
            margin: 0 0 12px;
            color: #111827;
            font-size: 24px;
            line-height: 1.35;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .assignment-page .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .assignment-page .status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .assignment-page .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .assignment-page .status-overdue {
            background: #fee2e2;
            color: #991b1b;
        }

        .assignment-page .section-label {
            margin: 20px 0 8px;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        .assignment-page .description {
            margin: 0;
            color: #4b5563;
            font-size: 14px;
            line-height: 1.75;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .assignment-page .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .assignment-page .info-item {
            min-width: 0;
            padding: 14px;
            border: 1px solid #eef0f4;
            border-radius: 9px;
            background: #f9fafb;
        }

        .assignment-page .info-label {
            margin: 0 0 6px;
            color: #6b7280;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .045em;
        }

        .assignment-page .info-value {
            color: #111827;
            font-size: 14px;
            line-height: 1.5;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .assignment-page .quick-list {
            display: grid;
            gap: 12px;
        }

        .assignment-page .quick-list .info-item {
            background: #fff;
        }

        .assignment-page .attachment {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px;
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            background: #f9fafb;
        }

        .assignment-page .attachment-name {
            min-width: 0;
            color: #374151;
            font-size: 13px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .assignment-page .download {
            color: #2563eb;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .assignment-page .download:hover {
            text-decoration: underline;
        }

        .assignment-page .flash {
            margin-bottom: 18px;
            padding: 13px 16px;
            border-radius: 9px;
            font-size: 14px;
            line-height: 1.5;
        }

        .assignment-page .flash-success {
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: #166534;
        }

        .assignment-page .flash-error {
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #991b1b;
        }

        .assignment-page .flash ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        .assignment-page .delete-form {
            display: inline-flex;
            margin: 0;
        }

        @media (max-width: 1000px) {
            .assignment-page .layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .assignment-page .side-column {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0 16px;
            }
        }

        @media (max-width: 640px) {
            .assignment-page {
                padding: 16px;
            }

            .assignment-page .page-header {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }

            .assignment-page .page-header h1 {
                font-size: 22px;
            }

            .assignment-page .buttons .btn {
                flex: 1 1 auto;
            }

            .assignment-page .card-body {
                padding: 16px;
            }

            .assignment-page .assignment-title {
                font-size: 21px;
            }

            .assignment-page .info-grid,
            .assignment-page .side-column {
                grid-template-columns: minmax(0, 1fr);
            }

            .assignment-page .attachment {
                align-items: flex-start;
            }
        }
    </style>

    <div class="assignment-page">
        @if (session('success'))
            <div class="flash flash-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="flash flash-error" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="flash flash-error" role="alert">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <header class="page-header">
            <div>
                <h1>Assignment Details</h1>
                <p>Review the assignment instructions, deadline, subject and attached resources.</p>
            </div>

            <div class="buttons">
                <a href="{{ $backUrl }}" class="btn btn-secondary">
                    <span aria-hidden="true">←</span> Back to assignments
                </a>

                @if ($canEdit)
                    <a href="{{ route($editRoute, $assignment) }}" class="btn btn-primary">
                        <span aria-hidden="true">✎</span> Edit
                    </a>
                @endif

                @if ($canDelete)
                    <form action="{{ route($destroyRoute, $assignment) }}" method="POST" class="delete-form"
                        onsubmit="return confirm('Are you sure you want to delete this assignment? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            <span aria-hidden="true">⌫</span> Delete
                        </button>
                    </form>
                @endif
            </div>
        </header>

        <div class="layout">
            <div class="main-column">

                {{-- Overview --}}
                <section class="card" aria-labelledby="assignment-overview-heading">
                    <div class="card-body">
                        <h2 class="assignment-title" id="assignment-overview-heading">
                            {{ $assignment->title ?: 'Untitled assignment' }}
                        </h2>

                        <span class="status {{ $statusClass }}">{{ $assignmentStatus }}</span>

                        <div class="section-label">Instructions</div>

                        <p class="description">
                            {{ $assignment->instructions ?: 'No assignment instructions have been provided.' }}
                        </p>
                    </div>
                </section>

                {{-- Information --}}
                <section class="card" aria-labelledby="assignment-information-heading">
                    <div class="card-header" id="assignment-information-heading">Assignment Information</div>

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
                                <div class="info-value">
                                    {{ $assignment->total_marks !== null ? $assignment->total_marks : 'Not specified' }}
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Assigned Date</div>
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
                                <div class="info-label">Posted</div>
                                <div class="info-value">
                                    {{ $assignment->created_at?->format('d M Y, h:i A') ?? 'Not available' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="side-column">

                {{-- Deadline --}}
                <section class="card" aria-labelledby="deadline-heading">
                    <div class="card-header" id="deadline-heading">Deadline</div>

                    <div class="card-body">
                        @if ($dueDate)
                            <div class="info-item">
                                <div class="info-label">Due date</div>
                                <div class="info-value">{{ $dueDate->format('l, d F Y') }}</div>
                            </div>

                            <p class="description" style="margin-top: 13px;">
                                @if ($isOverdue)
                                    The due date has passed. Contact your teacher if you need clarification about late
                                    submission.
                                @else
                                    {{ $dueDate->copy()->endOfDay()->diffForHumans(['parts' => 1]) }}. Complete the
                                    assignment and follow the submission instructions from your teacher.
                                @endif
                            </p>
                        @else
                            <p class="description">
                                No due date has been specified for this assignment. Check with your teacher if a deadline
                                is required.
                            </p>
                        @endif
                    </div>
                </section>

                {{-- Attachment --}}
                <section class="card" aria-labelledby="attachment-heading">
                    <div class="card-header" id="attachment-heading">Attachment</div>

                    <div class="card-body">
                        @if ($attachmentUrl)
                            <div class="attachment">
                                <span class="attachment-name">
                                    <span aria-hidden="true">📄</span>
                                    {{ $attachmentName }}
                                </span>

                                <a href="{{ $attachmentUrl }}" class="download" target="_blank" rel="noopener noreferrer"
                                    download>
                                    Download
                                </a>
                            </div>
                        @else
                            <p class="description">No attachment has been uploaded for this assignment.</p>
                        @endif
                    </div>
                </section>

                {{-- Quick information --}}
                <section class="card" aria-labelledby="quick-information-heading">
                    <div class="card-header" id="quick-information-heading">Quick Information</div>

                    <div class="card-body">
                        <div class="quick-list">
                            <div class="info-item">
                                <div class="info-label">Assignment ID</div>
                                <div class="info-value">{{ $assignment->getKey() }}</div>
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
