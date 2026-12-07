@extends('layouts.teacher')

@section('title', 'Report card details')

@section('content')
    <section class="teacher-portal">
        <header class="portal-heading">
            <div>
                <h1>Report card</h1>
                <p>{{ $reportCard->student?->full_name }} · {{ $reportCard->schoolClass?->class_name }}</p>
            </div>
            <a class="portal-button" href="{{ route('teacher.report-cards.index') }}">Back to report cards</a>
        </header>

        <dl class="report-card-summary">
            <div><dt>Student number</dt><dd>{{ $reportCard->student?->student_no ?? '—' }}</dd></div>
            <div><dt>Academic year</dt><dd>{{ $reportCard->academicYear?->name ?? '—' }}</dd></div>
            <div><dt>Term</dt><dd>{{ $reportCard->term?->label() ?? '—' }}</dd></div>
            <div><dt>Status</dt><dd>{{ $reportCard->isPublished() ? 'Published' : 'Draft' }}</dd></div>
            <div><dt>Attendance</dt>
                <dd>
                    {{ $reportCard->days_present ?? '—' }} / {{ $reportCard->days_total ?? '—' }}
                    @if ($reportCard->attendance_percentage !== null)
                        ({{ $reportCard->attendance_percentage }}%)
                    @endif
                </dd>
            </div>
            <div><dt>Conduct</dt><dd>{{ $reportCard->conduct?->value ?? '—' }}</dd></div>
            <div><dt>Class teacher</dt><dd>{{ $reportCard->teacher?->full_name ?? '—' }}</dd></div>
            <div><dt>Published on</dt><dd>{{ $reportCard->published_at?->format('j F Y') ?? 'Not published' }}</dd></div>
            <div><dt>Teacher remark</dt><dd>{{ $reportCard->teacher_remark ?: '—' }}</dd></div>
            <div><dt>Head remark</dt><dd>{{ $reportCard->head_remark ?: '—' }}</dd></div>
        </dl>

        <section class="report-card-results">
            <h2>Subject results</h2>
            <div class="portal-table-wrap">
                <table class="portal-table">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Assessment</th>
                            <th>CA score</th>
                            <th>Exam score</th>
                            <th>Total</th>
                            <th>Grade</th>
                            <th>Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reportCard->subjectResults as $result)
                            <tr>
                                <td>{{ $result->subject?->name ?? '—' }}</td>
                                <td>{{ $result->exam?->name ?? '—' }}</td>
                                <td>{{ $result->ca_score }}</td>
                                <td>{{ $result->exam_score }}</td>
                                <td>{{ $result->total_score }}</td>
                                <td>{{ $result->grade }}</td>
                                <td>{{ $result->remark }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">No subject results are available for this class report card.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </section>

    <style>
        .teacher-portal { padding: 28px; color: #1f2937; }
        .portal-heading { display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        .portal-heading h1 { margin: 0 0 6px; }
        .portal-heading p { margin: 0; color: #6b7280; }
        .portal-button { display: inline-block; padding: 10px 14px; border-radius: 6px; background: #2563eb; color: #fff; text-decoration: none; }
        .report-card-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin: 24px 0; padding: 22px; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; }
        .report-card-summary div { min-width: 0; }
        .report-card-summary dt { color: #6b7280; font-size: 13px; }
        .report-card-summary dd { margin: 6px 0 0; overflow-wrap: anywhere; font-weight: 600; }
        .report-card-results h2 { font-size: 20px; }
        .portal-table-wrap { overflow-x: auto; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; }
        .portal-table { width: 100%; border-collapse: collapse; }
        .portal-table th, .portal-table td { padding: 12px 14px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        .portal-table th { background: #f9fafb; color: #4b5563; font-size: 12px; }
        @media (max-width: 700px) { .portal-heading { align-items: flex-start; flex-direction: column; } }
    </style>
@endsection
