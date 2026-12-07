@extends('layouts.teacher')

@section('title', 'Subject result details')

@section('content')
<section class="teacher-portal">
    <header class="portal-heading">
        <div>
            <h1>Subject result</h1>
            <p>{{ $result->student?->full_name }} — {{ $result->subject?->name }}</p>
        </div>
        <a class="portal-button" href="{{ route('teacher.subject-results.index') }}">Back to results</a>
    </header>
    <dl class="portal-details">
        <div><dt>Exam</dt><dd>{{ $result->exam?->name ?? '—' }}</dd></div>
        <div><dt>Continuous assessment</dt><dd>{{ $result->ca_score }}</dd></div>
        <div><dt>Exam score</dt><dd>{{ $result->exam_score }}</dd></div>
        <div><dt>Total</dt><dd>{{ $result->total_score }}</dd></div>
        <div><dt>Grade</dt><dd>{{ $result->grade }}</dd></div>
        <div><dt>Remark</dt><dd>{{ $result->remark }}</dd></div>
        <div><dt>Status</dt><dd>{{ $result->status?->value ?? $result->status }}</dd></div>
    </dl>
</section>

<style>
    .teacher-portal { padding:28px; color:#1f2937; }
    .portal-heading { display:flex; justify-content:space-between; align-items:center; gap:16px; }
    .portal-button { display:inline-block; padding:10px 14px; border-radius:6px; background:#2563eb; color:#fff; text-decoration:none; }
    .portal-details { display:grid; grid-template-columns:repeat(auto-fit,minmax(210px,1fr)); gap:16px; margin:20px 0; padding:22px; background:#fff; border:1px solid #e5e7eb; }
    .portal-details dt { color:#6b7280; font-size:13px; }
    .portal-details dd { margin:6px 0 0; font-weight:600; }
</style>
@endsection
