@extends('layouts.admin')

@section('title', 'Admission Details')


<style>
    .admission-page {
        padding: 30px;
        background: #f5f7fb;
        color: #1f2937;
        min-height: 100vh;
    }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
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

    .header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 17px;
        border-radius: 7px;
        border: 1px solid transparent;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-primary:hover {
        background: #1d4ed8;
    }

    .btn-secondary {
        background: white;
        border-color: #d1d5db;
        color: #374151;
    }

    .profile-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .profile-left {
        display: flex;
        align-items: center;
        gap: 18px;
        min-width: 0;
    }

    .large-avatar {
        width: 75px;
        height: 75px;
        flex-shrink: 0;
        background: #dbeafe;
        color: #1d4ed8;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: bold;
    }

    .profile-info h2 {
        margin-bottom: 7px;
        font-size: 21px;
    }

    .profile-info p {
        color: #6b7280;
        font-size: 13px;
        margin-bottom: 4px;
        overflow-wrap: anywhere;
    }

    .badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge-approved {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-pending {
        background: #fef3c7;
        color: #b45309;
    }

    .badge-rejected {
        background: #fee2e2;
        color: #b91c1c;
    }

    .badge-other {
        background: #e5e7eb;
        color: #374151;
    }

    .number-card {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }

    .number-box {
        flex: 1;
        min-width: 0;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 20px;
    }

    .number-box small {
        color: #6b7280;
        display: block;
        margin-bottom: 8px;
    }

    .number-box strong {
        font-size: 19px;
        color: #2563eb;
        overflow-wrap: anywhere;
    }

    .number-box.enrollment strong {
        color: #9ca3af;
    }

    .info-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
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

    .card-body {
        padding: 22px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .info-item {
        min-width: 0;
    }

    .info-item small {
        display: block;
        color: #9ca3af;
        font-size: 11px;
        margin-bottom: 6px;
        text-transform: uppercase;
    }

    .info-item strong {
        font-size: 14px;
        color: #374151;
        overflow-wrap: anywhere;
    }

    .info-item.full {
        grid-column: 1 / -1;
    }

    .notes {
        background: #f9fafb;
        padding: 15px;
        border-radius: 7px;
        line-height: 1.6;
        font-size: 13px;
        color: #4b5563;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .not-enrolled {
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #9a3412;
        padding: 15px;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1.5;
    }

    @media (max-width: 900px) {
        .info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .admission-page {
            padding: 18px;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .profile-card {
            flex-direction: column;
            align-items: flex-start;
        }

        .number-card {
            flex-direction: column;
        }
    }

    @media (max-width: 550px) {
        .info-grid {
            grid-template-columns: 1fr;
        }

        .info-item.full {
            grid-column: auto;
        }

        .profile-left {
            align-items: flex-start;
        }

        .large-avatar {
            width: 58px;
            height: 58px;
            font-size: 19px;
        }
    }
</style>


@section('content')

    @php
        $fullName = trim(($admission->first_name ?? '') . ' ' . ($admission->last_name ?? ''));

        $initials = strtoupper(
            mb_substr($admission->first_name ?? '', 0, 1) . mb_substr($admission->last_name ?? '', 0, 1),
        );

        $statusValue =
            $admission->status instanceof \BackedEnum ? $admission->status->value : (string) $admission->status;
        $enrollmentStatus = $admission->latestEnrollment?->status;
        $enrollmentStatusValue = $enrollmentStatus instanceof \BackedEnum
            ? $enrollmentStatus->value
            : (string) $enrollmentStatus;

        $statusClass = match (strtolower($statusValue)) {
            'approved' => 'badge-approved',
            'pending' => 'badge-pending',
            'rejected' => 'badge-rejected',
            default => 'badge-other',
        };

        $academicYear = $admission->academicYear;

        $academicYearLabel = $academicYear
            ? $academicYear->name ??
                ($academicYear->academic_year ??
                    ($academicYear->start_date?->format('Y') ?? '') .
                        '/' .
                        ($academicYear->end_date?->format('Y') ?? ''))
            : 'Not assigned';

        $schoolClass = $admission->schoolClass;

        $classLabel = $schoolClass
            ? $schoolClass->name ?? ($schoolClass->class_name ?? ($schoolClass->title ?? 'Class ' . $schoolClass->id))
            : 'Not assigned';
    @endphp

    <main class="admission-page">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h1>Admission Details</h1>
                <p>View complete information about this admission.</p>
            </div>

            <div class="header-actions">
                <a href="{{ route('admin.admissions.index') }}" class="btn btn-secondary">
                    ← Back
                </a>

                @if ($admission->latestEnrollment)
                    <a href="{{ route('admin.studentEnrollment.show', $admission->latestEnrollment) }}"
                        class="btn btn-secondary">
                        View Enrollment
                    </a>
                @elseif ($statusValue === 'pending')
                    <a href="{{ route('admin.studentEnrollment.create', ['admission_id' => $admission->id]) }}"
                        class="btn btn-secondary">
                        Start Enrollment
                    </a>
                @endif

                <a href="{{ route('admin.admissions.edit', $admission) }}" class="btn btn-primary">
                    Edit Admission
                </a>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (session('status'))
            <div style="background:#dcfce7;color:#166534;padding:13px;border-radius:7px;margin-bottom:20px;">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background:#fee2e2;color:#991b1b;padding:13px;border-radius:7px;margin-bottom:20px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Student Profile --}}
        <div class="profile-card">

            <div class="profile-left">
                <div class="large-avatar">
                    {{ $initials ?: '?' }}
                </div>

                <div class="profile-info">
                    <h2>{{ $fullName ?: 'Unnamed Student' }}</h2>

                    <p>
                        {{ $admission->email ?: 'No email provided' }}
                    </p>

                    <p>
                        {{ $classLabel }}
                        @if ($admission->section)
                            - {{ $admission->section }}
                        @endif
                    </p>
                </div>
            </div>

            <div>
                <span class="badge {{ $statusClass }}">
                    {{ ucfirst($statusValue) }}
                </span>
            </div>

        </div>

        {{-- Admission Numbers --}}
        <div class="number-card">

            <div class="number-box">
                <small>Admission Number</small>

                <strong>
                    {{ $admission->admission_number ?: 'Not assigned' }}
                </strong>
            </div>

            <div class="number-box enrollment">
                <small>Enrollment Number</small>

                <strong>{{ $admission->latestEnrollment?->enrollment_no ?: 'Not assigned yet' }}</strong>
            </div>

        </div>

        {{-- Admission Information --}}
        <div class="info-card">

            <div class="card-header">
                <h3>Admission Information</h3>
            </div>

            <div class="card-body">
                <div class="info-grid">

                    <div class="info-item">
                        <small>Admission Number</small>
                        <strong>{{ $admission->admission_number ?: '—' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Academic Year</small>
                        <strong>{{ $academicYearLabel }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Admission Date</small>
                        <strong>
                            {{ $admission->admission_date?->format('d M Y') ?? '—' }}
                        </strong>
                    </div>

                    <div class="info-item">
                        <small>Status</small>
                        <strong>{{ ucfirst($statusValue) }}</strong>
                    </div>

                    @if ($admission->latestEnrollment)
                        <div class="info-item">
                            <small>Enrollment Status</small>
                            <strong>{{ \Illuminate\Support\Str::headline($enrollmentStatusValue) }}</strong>
                        </div>
                    @endif

                    <div class="info-item">
                        <small>Class</small>
                        <strong>{{ $classLabel }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Section</small>
                        <strong>{{ $admission->section ?: 'Not assigned' }}</strong>
                    </div>

                </div>
            </div>

        </div>

        {{-- Student Information --}}
        <div class="info-card">

            <div class="card-header">
                <h3>Student Information</h3>
            </div>

            <div class="card-body">
                <div class="info-grid">

                    <div class="info-item">
                        <small>Full Name</small>
                        <strong>{{ $fullName ?: '—' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Gender</small>
                        <strong>{{ $admission->gender ?: '—' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Date of Birth</small>
                        <strong>
                            {{ $admission->date_of_birth?->format('d M Y') ?? '—' }}
                        </strong>
                    </div>

                    <div class="info-item">
                        <small>Email</small>
                        <strong>{{ $admission->email ?: 'Not provided' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Phone</small>
                        <strong>{{ $admission->phone_number ?: 'Not provided' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Country of Origin</small>
                        <strong>{{ $admission->country_of_origin ?: 'Not provided' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Place of Birth</small>
                        <strong>{{ $admission->place_of_birth ?: 'Not provided' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>State of Origin</small>
                        <strong>{{ $admission->state_of_origin ?: 'Not provided' }}</strong>
                    </div>

                    <div class="info-item full">
                        <small>Address</small>
                        <strong>{{ $admission->address ?: 'Not provided' }}</strong>
                    </div>

                </div>
            </div>

        </div>

        {{-- Parent / Guardian Information --}}
        <div class="info-card">

            <div class="card-header">
                <h3>Parent / Guardian Information</h3>
            </div>

            <div class="card-body">
                <div class="info-grid">

                    <div class="info-item">
                        <small>Name</small>
                        <strong>{{ $admission->parent_name ?: 'Not provided' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Phone</small>
                        <strong>{{ $admission->parent_phone ?: 'Not provided' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Email</small>
                        <strong>{{ $admission->parent_email ?: 'Not provided' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Relationship</small>
                        <strong>{{ $admission->relationship ?: 'Not provided' }}</strong>
                    </div>

                </div>
            </div>

        </div>

        {{-- Previous School and Notes --}}
        <div class="info-card">

            <div class="card-header">
                <h3>Previous School & Notes</h3>
            </div>

            <div class="card-body">
                <div class="info-grid">

                    <div class="info-item full">
                        <small>Previous School</small>
                        <strong>{{ $admission->previous_school ?: 'Not provided' }}</strong>
                    </div>

                    <div class="info-item full">
                        <small>Admission Notes</small>

                        <div class="notes">
                            {{ $admission->note ?: 'No notes available.' }}
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- Enrollment Notice --}}
        @if ($admission->latestEnrollment)
            <div class="not-enrolled">
                <strong>Enrollment:</strong>
                {{ $admission->latestEnrollment->enrollment_no }} is
                {{ \Illuminate\Support\Str::headline($enrollmentStatusValue) }}.
                <a href="{{ route('admin.studentEnrollment.show', $admission->latestEnrollment) }}">View enrollment details</a>.
            </div>
        @elseif ($statusValue === 'pending')
            <div class="not-enrolled">
                <strong>Enrollment:</strong>
                This application is pending enrollment review. Start an enrollment to assign the applicant's class and enrollment details.
            </div>
        @endif

    </main>

@endsection
