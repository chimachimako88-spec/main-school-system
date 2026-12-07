@extends($layout)

@section('title', 'Examination Details')

@section('content')

    <style>
        .exam-page {
            padding: 28px;
            color: #1f2937;
            background: #f5f7fb;
            min-height: 100vh;
        }

        .exam-page * {
            box-sizing: border-box;
        }

        .exam-page a {
            text-decoration: none;
            color: inherit;
        }

        .exam-page .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .exam-page .page-header h1 {
            font-size: 27px;
            margin: 0 0 7px;
            color: #111827;
        }

        .exam-page .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .exam-page .actions {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .exam-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 15px;
            border-radius: 7px;
            border: 1px solid #d1d5db;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            background: #fff;
        }

        .exam-page .btn-primary {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #fff;
        }

        .exam-page .btn:hover {
            opacity: .9;
        }

        .exam-document {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
        }

        .exam-header {
            padding: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            border-bottom: 1px solid #e5e7eb;
        }

        .school h2 {
            font-size: 22px;
            margin: 0 0 9px;
            color: #111827;
        }

        .school p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        .exam-title {
            text-align: right;
        }

        .exam-title h2 {
            color: #4f46e5;
            font-size: 26px;
            margin: 0 0 8px;
        }

        .exam-code {
            color: #6b7280;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            background: #fafafa;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-item {
            padding: 21px;
            border-right: 1px solid #e5e7eb;
            min-width: 0;
        }

        .info-item:last-child {
            border-right: none;
        }

        .info-item>span:first-child {
            display: block;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 8px;
        }

        .info-item strong {
            display: block;
            font-size: 14px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-scheduled {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-ongoing {
            background: #fef3c7;
            color: #92400e;
        }

        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-default {
            background: #e5e7eb;
            color: #374151;
        }

        .exam-section {
            padding: 26px 30px;
            border-bottom: 1px solid #f1f5f9;
        }

        .exam-section h3 {
            font-size: 16px;
            margin: 0 0 17px;
            color: #111827;
        }

        .class-list {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .class-tag {
            display: inline-block;
            padding: 8px 12px;
            background: #eef2ff;
            color: #4338ca;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
        }

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        .schedule-table th,
        .schedule-table td {
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 13px;
        }

        .schedule-table th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        .schedule-table tbody tr:last-child td {
            border-bottom: none;
        }

        .subject-name {
            font-weight: 600;
            color: #111827;
        }

        .empty-state {
            padding: 25px;
            text-align: center;
            color: #6b7280;
            font-size: 13px;
        }

        .instructions {
            margin: 25px 30px;
            padding: 19px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .instructions h4 {
            margin: 0 0 8px;
            font-size: 14px;
            color: #111827;
        }

        .instructions p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .exam-footer {
            text-align: center;
            padding: 22px;
            color: #9ca3af;
            font-size: 11px;
            border-top: 1px solid #e5e7eb;
        }

        @media (max-width: 900px) {
            .info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .info-item:nth-child(2) {
                border-right: none;
            }

            .info-item:nth-child(-n+2) {
                border-bottom: 1px solid #e5e7eb;
            }
        }

        @media (max-width: 600px) {
            .exam-page {
                padding: 14px;
            }

            .exam-page .page-header h1 {
                font-size: 22px;
            }

            .exam-header {
                padding: 22px;
                flex-direction: column;
            }

            .exam-title {
                text-align: left;
            }

            .exam-section {
                padding: 22px 18px;
            }

            .info-item {
                padding: 15px;
            }

            .instructions {
                margin: 20px 18px;
            }

            .exam-page .actions {
                width: 100%;
            }

            .exam-page .actions .btn {
                flex: 1;
            }
        }

        @media print {
            body {
                background: #fff !important;
            }

            .exam-page {
                padding: 0;
                min-height: auto;
                background: #fff;
            }

            .no-print {
                display: none !important;
            }

            .exam-document {
                max-width: none;
                border: none;
                border-radius: 0;
                box-shadow: none;
            }

            .exam-header,
            .info-grid,
            .exam-section,
            .instructions,
            .exam-footer {
                break-inside: avoid;
            }

            .table-wrapper {
                overflow: visible;
            }

            .schedule-table {
                min-width: 0;
            }
        }
    </style>

    @php
        $termValue = $exam->term instanceof \BackedEnum ? $exam->term->value : (string) ($exam->term ?? '');

        $termLabels = [
            'first' => 'First Term',
            'second' => 'Second Term',
            'third' => 'Third Term',
            'first_term' => 'First Term',
            'second_term' => 'Second Term',
            'third_term' => 'Third Term',
        ];

        $termLabel =
            $termLabels[strtolower($termValue)] ?? ucwords(str_replace('_', ' ', $termValue ?: 'Not specified'));

        $statusValue =
            $exam->status instanceof \BackedEnum ? $exam->status->value : (string) ($exam->status ?? 'scheduled');

        $statusClass = match (strtolower($statusValue)) {
            'scheduled' => 'status-scheduled',
            'ongoing' => 'status-ongoing',
            'completed' => 'status-completed',
            'cancelled' => 'status-cancelled',
            default => 'status-default',
        };

        $academicYearName =
            $exam->academicYear->name ??
            ($exam->academicYear->academic_year ??
                ($exam->academicYear->year ??
                    ($exam->academicYear ? 'Academic Year #' . $exam->academicYear->id : 'Not assigned')));

        $examName = $exam->name ?? 'Examination';
        $examCode = $exam->exam_code ?? 'EXM-' . $exam->id;
    @endphp

    <div class="exam-page">

        <div class="page-header">
            <div>
                <h1>Examination Details</h1>
                <p>View the examination information, classes, and subjects.</p>
            </div>

            <div class="actions no-print">
                <a href="{{ route($routePrefix . '.exams.index') }}" class="btn">
                    &larr; Back
                </a>

                @if ($canManageExams && $exam->can_manage_for_user)
                    <a href="{{ route($routePrefix . '.exams.edit', $exam) }}" class="btn">
                        &#9998; Edit
                    </a>
                @endif

                <button type="button" class="btn btn-primary" onclick="window.print()">
                    &#128438; Print
                </button>
            </div>
        </div>

        <section class="exam-document">

            <header class="exam-header">
                <div class="school">
                    <h2>{{ config('app.name', 'School Management System') }}</h2>
                    <p>
                        Examination Record<br>
                        Academic Year: {{ $academicYearName }}<br>
                        Generated: {{ now()->format('F d, Y') }}
                    </p>
                </div>

                <div class="exam-title">
                    <h2>EXAMINATION</h2>
                    <div class="exam-code">
                        {{ $examCode }}
                    </div>
                </div>
            </header>

            <div class="info-grid">
                <div class="info-item">
                    <span>Examination</span>
                    <strong>{{ $examName }}</strong>
                </div>

                <div class="info-item">
                    <span>Academic Year</span>
                    <strong>{{ $academicYearName }}</strong>
                </div>

                <div class="info-item">
                    <span>Term</span>
                    <strong>{{ $termLabel }}</strong>
                </div>

                <div class="info-item">
                    <span>Status</span>
                    <strong>
                        <span class="status {{ $statusClass }}">
                            {{ ucwords(str_replace('_', ' ', $statusValue)) }}
                        </span>
                    </strong>
                </div>
            </div>

            <section class="exam-section">
                <h3>Examination Period</h3>

                <div class="class-list">
                    <span class="class-tag">
                        Start:
                        {{ $exam->start_date ? \Illuminate\Support\Carbon::parse($exam->start_date)->format('M d, Y') : 'Not specified' }}
                    </span>

                    <span class="class-tag">
                        End:
                        {{ $exam->end_date ? \Illuminate\Support\Carbon::parse($exam->end_date)->format('M d, Y') : 'Not specified' }}
                    </span>
                </div>
            </section>

            <section class="exam-section">
                <h3>Classes</h3>

                <div class="class-list">
                    @forelse ($exam->classes as $class)
                        <span class="class-tag">
                            {{ $class->name ?? ($class->class_name ?? ($class->title ?? 'Class #' . $class->id)) }}
                        </span>
                    @empty
                        <p class="empty-state">
                            No classes have been assigned to this examination.
                        </p>
                    @endforelse
                </div>
            </section>

            <section class="exam-section">
                <h3>Examination Subjects</h3>

                <div class="table-wrapper">
                    <table class="schedule-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Start</th>
                                <th>End</th>
                                <th>Maximum marks</th>
                                <th>Pass marks</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($exam->subjects as $subject)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td class="subject-name">
                                        {{ $subject->name ?? ($subject->subject_name ?? ($subject->title ?? 'Subject #' . $subject->id)) }}
                                    </td>

                                    <td>
                                        {{ $subject->pivot->exam_date ? \Illuminate\Support\Carbon::parse($subject->pivot->exam_date)->format('d M Y') : '—' }}
                                    </td>
                                    <td>{{ $subject->pivot->start_time ? \Illuminate\Support\Carbon::parse($subject->pivot->start_time)->format('g:i A') : '—' }}</td>
                                    <td>{{ $subject->pivot->end_time ? \Illuminate\Support\Carbon::parse($subject->pivot->end_time)->format('g:i A') : '—' }}</td>
                                    <td>{{ $subject->pivot->max_marks ?? '—' }}</td>
                                    <td>{{ $subject->pivot->pass_marks ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-state">
                                        No subjects have been assigned to this examination.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            @if ($exam->instructions)
                <section class="instructions">
                    <h4>Examination Instructions</h4>
                    <p>{{ $exam->instructions }}</p>
                </section>
            @endif

            <footer class="exam-footer">
                {{ config('app.name', 'School Management System') }}
                &mdash; Examination Record
            </footer>

        </section>
    </div>

@endsection
