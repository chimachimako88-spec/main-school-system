@extends('layouts.admin')

@section('title', 'Academic Year Details')
<link rel="stylesheet" href="https://cloudflare.com">

<style>
    * {
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #f5f7fb;
        color: #1f2937;
    }

    .main {
        width: 100%;
        min-width: 0;
    }

    .content {
        padding: 30px;
        max-width: 1150px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 25px;
        margin-bottom: 6px;
    }

    .page-header p {
        color: #6b7280;
        font-size: 14px;
    }

    .buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .btn {
        display: inline-block;
        padding: 11px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        border: none;
        cursor: pointer;
    }

    .back {
        background: #f3f4f6;
        color: #374151;
    }

    .edit {
        background: #2563eb;
        color: white;
    }

    .edit:hover {
        background: #1d4ed8;
    }

    .hero {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
    }

    .hero-left {
        display: flex;
        align-items: center;
        gap: 18px;
        min-width: 0;
    }

    .year-icon {
        width: 65px;
        height: 65px;
        flex-shrink: 0;
        border-radius: 14px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 27px;
    }

    .hero h2 {
        font-size: 25px;
        margin-bottom: 6px;
        overflow-wrap: anywhere;
    }

    .hero p {
        color: #6b7280;
        font-size: 13px;
    }

    .badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .active {
        background: #dcfce7;
        color: #15803d;
    }

    .inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .current {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #e5e7eb;
    }

    .card-header h3 {
        font-size: 16px;
    }

    .details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .detail {
        padding: 20px 22px;
        border-bottom: 1px solid #eef0f3;
        min-width: 0;
    }

    .detail:nth-child(odd) {
        border-right: 1px solid #eef0f3;
    }

    .detail-label {
        color: #6b7280;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .detail-value {
        font-weight: 600;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .description {
        padding: 22px;
        color: #4b5563;
        line-height: 1.7;
        font-size: 14px;
        white-space: pre-line;
    }

    .timeline {
        padding: 22px;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .date-box {
        padding: 18px;
        background: #f9fafb;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
    }

    .date-box small {
        color: #6b7280;
        display: block;
        margin-bottom: 6px;
    }

    .date-box strong {
        font-size: 16px;
    }

    .alert-success {
        padding: 12px 15px;
        border-radius: 8px;
        background: #dcfce7;
        color: #166534;
        margin-bottom: 20px;
    }

    @media (max-width: 700px) {
        .content {
            padding: 18px;
        }

        .page-header,
        .hero {
            align-items: flex-start;
            flex-direction: column;
        }

        .details,
        .timeline {
            grid-template-columns: 1fr;
        }

        .detail:nth-child(odd) {
            border-right: none;
        }

        .hero h2 {
            font-size: 21px;
        }
    }
</style>

@section('content')
    <main class="main">
        <section class="content">

            @if (session('status'))
                <div class="alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <div class="page-header">
                <div>
                    <h1>Academic Year Details</h1>
                    <p>View complete information about this academic year.</p>
                </div>

                <div class="buttons">
                    <a href="{{ route('admin.academic-years.index') }}" class="btn back">
                        &larr; Back
                    </a>

                    <a href="{{ route('admin.academic-years.edit', $academicYear) }}" class="btn edit">
                        Edit Academic Year
                    </a>
                </div>
            </div>

            @php
                $isActive = $academicYear->end_date && $academicYear->end_date->endOfDay()->gte(now());
            @endphp

            {{-- ACADEMIC YEAR SUMMARY --}}
            <div class="hero">
                <div class="hero-left">

                    <div>
                        <h2>{{ $academicYear->name }}</h2>
                        <p>
                            Academic Year ID:
                            <strong>{{ $academicYear->id }}</strong>
                        </p>
                    </div>
                </div>

                <div class="badges">
                    <span class="badge {{ $isActive ? 'active' : 'inactive' }}">
                        {{ $isActive ? 'Active' : 'Inactive' }}
                    </span>

                    @if ($academicYear->is_current)
                        <span class="badge current">
                            Current Academic Year
                        </span>
                    @endif
                </div>
            </div>

            {{-- GENERAL INFORMATION --}}
            <div class="card">
                <div class="card-header">
                    <h3>Academic Year Information</h3>
                </div>

                <div class="details">
                    <div class="detail">
                        <div class="detail-label">Academic Year ID</div>
                        <div class="detail-value">{{ $academicYear->id }}</div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Academic Year</div>
                        <div class="detail-value">{{ $academicYear->name }}</div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Status</div>
                        <div class="detail-value">
                            <span class="badge {{ $isActive ? 'active' : 'inactive' }}">
                                {{ $isActive ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Current Session</div>
                        <div class="detail-value">
                            @if ($academicYear->is_current)
                                <span class="badge current">Yes</span>
                            @else
                                No
                            @endif
                        </div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Created At</div>
                        <div class="detail-value">
                            {{ $academicYear->created_at?->format('d F Y, h:i A') ?? '—' }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Last Updated</div>
                        <div class="detail-value">
                            {{ $academicYear->updated_at?->format('d F Y, h:i A') ?? '—' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- ACADEMIC CALENDAR --}}
            <div class="card">
                <div class="card-header">
                    <h3>Academic Calendar</h3>
                </div>

                <div class="timeline">
                    <div class="date-box">
                        <small>Academic Year Starts</small>
                        <strong>
                            {{ $academicYear->start_date?->format('d F Y') ?? '—' }}
                        </strong>
                    </div>

                    <div class="date-box">
                        <small>Academic Year Ends</small>
                        <strong>
                            {{ $academicYear->end_date?->format('d F Y') ?? '—' }}
                        </strong>
                    </div>
                </div>
            </div>

            {{-- RELATED RECORD COUNTS --}}
            <div class="card">
                <div class="card-header">
                    <h3>Related School Records</h3>
                </div>

                <div class="details">
                    <div class="detail">
                        <div class="detail-label">Students</div>
                        <div class="detail-value">
                            {{ $academicYear->students_count ?? 0 }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Admissions</div>
                        <div class="detail-value">
                            {{ $academicYear->admissions_count ?? 0 }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Classes</div>
                        <div class="detail-value">
                            {{ $academicYear->school_classes_count ?? 0 }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Assignments</div>
                        <div class="detail-value">
                            {{ $academicYear->assignments_count ?? 0 }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Attendance Records</div>
                        <div class="detail-value">
                            {{ $academicYear->attendances_count ?? 0 }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Attendance Reports</div>
                        <div class="detail-value">
                            {{ $academicYear->attendance_reports_count ?? 0 }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Exams</div>
                        <div class="detail-value">
                            {{ $academicYear->exams_count ?? 0 }}
                        </div>
                    </div>

                    <div class="detail">
                        <div class="detail-label">Fee Structures</div>
                        <div class="detail-value">
                            {{ $academicYear->fee_structures_count ?? 0 }}
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </main>
@endsection
