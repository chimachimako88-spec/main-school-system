@extends('layouts.admin')

@section('title', 'Enrollment Details')

@section('content')
    @php
        $statusValue =
            $enrollment->status instanceof \BackedEnum
                ? (string) $enrollment->status->value
                : (string) $enrollment->status;

        $statusLabel =
            is_object($enrollment->status) && method_exists($enrollment->status, 'label')
                ? $enrollment->status->label()
                : \Illuminate\Support\Str::headline($statusValue);

        $normalizedStatus = strtolower($statusValue);

        if (
            str_contains($normalizedStatus, 'inactive') ||
            str_contains($normalizedStatus, 'cancel') ||
            str_contains($normalizedStatus, 'reject')
        ) {
            $statusClass = 'badge-cancelled';
        } elseif (str_contains($normalizedStatus, 'pending')) {
            $statusClass = 'badge-pending';
        } elseif (str_contains($normalizedStatus, 'active')) {
            $statusClass = 'badge-active';
        } else {
            $statusClass = 'badge-neutral';
        }

        $student = $enrollment->student;
        $admission = $enrollment->admission;
        $guardian = $enrollment->parentGuardian;

        $studentName = trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''));

        if ($studentName === '') {
            $studentName = $admission?->full_name ?? 'Student not linked';
        }

        $studentId = $admission?->admission_number ?? ($student?->student_no ?? 'Not provided');

        $parentName = $guardian?->full_name;

        if (blank($parentName)) {
            $parentName = trim(($guardian?->first_name ?? '') . ' ' . ($guardian?->last_name ?? ''));
        }

        $parentName = $parentName ?: 'Not assigned';

        $academicSession = $enrollment->academicYear?->name ?? 'Not assigned';

        $className = $enrollment->schoolClass?->class_name ?? 'Not assigned';

        $classWithSection = $className;

        if (filled($enrollment->section)) {
            $classWithSection .= ' - ' . $enrollment->section;
        }

        $enrollmentDate = $enrollment->enrollment_date
            ? \Illuminate\Support\Carbon::parse($enrollment->enrollment_date)->format('d F Y')
            : 'Not provided';

        $dateOfBirth = $admission?->date_of_birth
            ? \Illuminate\Support\Carbon::parse($admission->date_of_birth)->format('d F Y')
            : ($student?->date_of_birth
                ? \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('d F Y')
                : 'Not provided');

        $gender = $admission?->gender ?? ($student?->gender ?? 'Not provided');

        $studentEmail = $admission?->email ?? ($student?->email ?? 'Not provided');
        $studentPhone = $admission?->phone_number ?? ($student?->phone_number ?? 'Not provided');
        $countryOfOrigin = $admission?->country_of_origin ?? ($student?->country_of_origin ?? 'Not provided');
        $placeOfBirth = $admission?->place_of_birth ?? ($student?->place_of_birth ?? 'Not provided');
        $stateOfOrigin = $admission?->state_of_origin ?? ($student?->state ?? 'Not provided');
        $studentAddress = $admission?->address ?? ($student?->address ?? 'Not provided');
        $admissionDate = $admission?->admission_date
            ? \Illuminate\Support\Carbon::parse($admission->admission_date)->format('d F Y')
            : 'Not provided';
        $admissionNotes = $admission?->note ?: 'No admission notes.';

        $parentPhone = $guardian?->phone_number ?? ($guardian?->phone ?? ($admission?->parent_phone ?? 'Not provided'));

        $parentEmail = $guardian?->email ?? ($admission?->parent_email ?? 'Not provided');

        $parentName = $parentName === 'Not assigned'
            ? ($admission?->parent_name ?: $parentName)
            : $parentName;
        $parentAddress = $guardian?->address ?? ($admission?->address ?? 'Not provided');
        $parentRelationship = $admission?->relationship
            ? \Illuminate\Support\Str::headline($admission->relationship)
            : 'Not provided';

        $initials = collect(explode(' ', trim($studentName)))
            ->filter()
            ->take(2)
            ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        $initials = $initials ?: 'ST';
    @endphp

    <style>
        .enrollment-show {
            --es-primary: #2563eb;
            --es-bg: #f5f7fb;
            --es-white: #fff;
            --es-text: #1f2937;
            --es-muted: #6b7280;
            --es-border: #e5e7eb;

            color: var(--es-text);
            font-family: Arial, Helvetica, sans-serif;
        }

        .enrollment-show * {
            box-sizing: border-box;
        }

        .enrollment-show .es-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px;
        }

        .enrollment-show .es-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 22px;
        }

        .enrollment-show .es-page-header h1 {
            margin: 0 0 6px;
            font-size: 26px;
            color: var(--es-text);
        }

        .enrollment-show .es-page-header p {
            margin: 0;
            color: var(--es-muted);
            font-size: 14px;
        }

        .enrollment-show .es-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .enrollment-show .es-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s ease;
        }

        .enrollment-show .es-btn-primary {
            background: var(--es-primary);
            color: #fff;
        }

        .enrollment-show .es-btn-primary:hover {
            background: #1d4ed8;
            color: #fff;
        }

        .enrollment-show .es-btn-light {
            background: #f3f4f6;
            border-color: var(--es-border);
            color: #374151;
        }

        .enrollment-show .es-btn-light:hover {
            background: #e5e7eb;
        }

        .enrollment-show .es-profile-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 25px;
            margin-bottom: 20px;
            background: var(--es-white);
            border: 1px solid var(--es-border);
            border-radius: 10px;
        }

        .enrollment-show .es-student-profile {
            display: flex;
            align-items: center;
            gap: 17px;
            min-width: 0;
        }

        .enrollment-show .es-big-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #dbeafe;
            color: var(--es-primary);
            font-size: 23px;
            font-weight: 700;
        }

        .enrollment-show .es-student-profile h2 {
            margin: 0 0 6px;
            font-size: 21px;
            overflow-wrap: anywhere;
        }

        .enrollment-show .es-student-profile p {
            margin: 0;
            color: var(--es-muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .enrollment-show .es-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .enrollment-show .badge-active {
            background: #dcfce7;
            color: #15803d;
        }

        .enrollment-show .badge-pending {
            background: #fef3c7;
            color: #b45309;
        }

        .enrollment-show .badge-cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .enrollment-show .badge-neutral {
            background: #e5e7eb;
            color: #374151;
        }

        .enrollment-show .es-details-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
            gap: 20px;
        }

        .enrollment-show .es-card {
            margin-bottom: 20px;
            background: var(--es-white);
            border: 1px solid var(--es-border);
            border-radius: 10px;
            overflow: hidden;
        }

        .enrollment-show .es-card-header {
            padding: 17px 20px;
            border-bottom: 1px solid var(--es-border);
        }

        .enrollment-show .es-card-header h3 {
            margin: 0;
            font-size: 16px;
        }

        .enrollment-show .es-card-body {
            padding: 20px;
        }

        .enrollment-show .es-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .enrollment-show .es-info-item {
            min-width: 0;
            padding: 15px 10px;
            border-bottom: 1px solid #f0f1f3;
        }

        .enrollment-show .es-info-item:last-child,
        .enrollment-show .es-info-grid .es-info-item:nth-last-child(-n+2) {
            border-bottom: none;
        }

        .enrollment-show .es-info-item label {
            display: block;
            margin-bottom: 6px;
            color: var(--es-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .enrollment-show .es-info-item strong {
            display: block;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
            line-height: 1.6;
        }

        .enrollment-show .es-summary {
            display: grid;
            gap: 12px;
        }

        .enrollment-show .es-summary-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            padding: 14px;
            background: #f9fafb;
            border-radius: 7px;
        }

        .enrollment-show .es-summary-item span {
            color: var(--es-muted);
            font-size: 13px;
        }

        .enrollment-show .es-summary-item strong {
            font-size: 13px;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .enrollment-show .es-description {
            margin: 0;
            color: #4b5563;
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .enrollment-show .es-alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 7px;
            font-size: 14px;
        }

        .enrollment-show .es-alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .enrollment-show .es-alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        @media (max-width: 900px) {
            .enrollment-show .es-details-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .enrollment-show .es-content {
                padding: 18px 12px;
            }

            .enrollment-show .es-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .enrollment-show .es-page-header h1 {
                font-size: 22px;
            }

            .enrollment-show .es-actions {
                width: 100%;
            }

            .enrollment-show .es-profile-card {
                align-items: flex-start;
                flex-direction: column;
                padding: 18px;
            }

            .enrollment-show .es-student-profile {
                align-items: flex-start;
                gap: 12px;
            }

            .enrollment-show .es-big-avatar {
                width: 56px;
                height: 56px;
                font-size: 19px;
            }

            .enrollment-show .es-student-profile h2 {
                font-size: 18px;
            }

            .enrollment-show .es-info-grid {
                grid-template-columns: 1fr;
            }

            .enrollment-show .es-info-item,
            .enrollment-show .es-info-grid .es-info-item:nth-last-child(-n+2) {
                border-bottom: 1px solid #f0f1f3;
            }

            .enrollment-show .es-info-item:last-child {
                border-bottom: none;
            }
        }

        @media print {
            .enrollment-show .es-actions {
                display: none !important;
            }

            .enrollment-show .es-content {
                max-width: 100%;
                padding: 0;
            }

            .enrollment-show .es-card,
            .enrollment-show .es-profile-card {
                break-inside: avoid;
                border: 1px solid #ccc;
            }

            .enrollment-show .es-details-grid {
                grid-template-columns: 2fr 1fr;
            }
        }
    </style>

    <div class="enrollment-show">
        <section class="es-content">

            @if (session('success'))
                <div class="es-alert es-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="es-alert es-alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="es-page-header">
                <div>
                    <h1>Enrollment Details</h1>
                    <p>View complete student enrollment information.</p>
                </div>

                <div class="es-actions">
                    <a href="{{ route('admin.studentEnrollment.index') }}" class="es-btn es-btn-light">
                        &larr; Back
                    </a>

                    <button type="button" class="es-btn es-btn-light" onclick="window.print()">
                        Print
                    </button>

                    <a href="{{ route('admin.studentEnrollment.edit', $enrollment) }}" class="es-btn es-btn-primary">
                        Edit Enrollment
                    </a>
                </div>
            </div>

            <div class="es-profile-card">
                <div class="es-student-profile">
                    <div class="es-big-avatar">
                        {{ $initials }}
                    </div>

                    <div>
                        <h2>{{ $studentName }}</h2>
                        <p>
                            Student ID:
                            <strong>{{ $studentId }}</strong>
                            &nbsp; &bull; &nbsp;
                            Enrollment:
                            <strong>{{ $enrollment->enrollment_no }}</strong>
                        </p>
                    </div>
                </div>

                <span class="es-badge {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <div class="es-details-grid">
                <div>
                    <div class="es-card">
                        <div class="es-card-header">
                            <h3>Student Information</h3>
                        </div>

                        <div class="es-card-body">
                            <div class="es-info-grid">
                                <div class="es-info-item">
                                    <label>Full Name</label>
                                    <strong>{{ $studentName }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Gender</label>
                                    <strong>{{ $gender }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Date of Birth</label>
                                    <strong>{{ $dateOfBirth }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Email</label>
                                    <strong>{{ $studentEmail }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Phone</label>
                                    <strong>{{ $studentPhone }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Country of Origin</label>
                                    <strong>{{ $countryOfOrigin }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Place of Birth</label>
                                    <strong>{{ $placeOfBirth }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>State of Origin</label>
                                    <strong>{{ $stateOfOrigin }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Address</label>
                                    <strong>{{ $studentAddress }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Admission Date</label>
                                    <strong>{{ $admissionDate }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Previous School</label>
                                    <strong>{{ $enrollment->previous_school ?: 'Not provided' }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="es-card">
                        <div class="es-card-header">
                            <h3>Academic Enrollment</h3>
                        </div>

                        <div class="es-card-body">
                            <div class="es-info-grid">
                                <div class="es-info-item">
                                    <label>Academic Session</label>
                                    <strong>{{ $academicSession }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Class</label>
                                    <strong>{{ $className }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Section</label>
                                    <strong>{{ $enrollment->section ?: 'Not assigned' }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Enrollment Date</label>
                                    <strong>{{ $enrollmentDate }}</strong>
                                </div>

                                <div class="es-info-item">
                                    <label>Enrollment Status</label>
                                    <strong>
                                        <span class="es-badge {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="es-card">
                        <div class="es-card-header">
                            <h3>Enrollment Notes</h3>
                        </div>

                        <div class="es-card-body">
                            <p class="es-description">{{ $enrollment->notes ?: 'No additional notes.' }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="es-card">
                        <div class="es-card-header">
                            <h3>Enrollment Summary</h3>
                        </div>

                        <div class="es-card-body">
                            <div class="es-summary">
                                <div class="es-summary-item">
                                    <span>Enrollment ID</span>
                                    <strong>{{ $enrollment->enrollment_no }}</strong>
                                </div>

                                <div class="es-summary-item">
                                    <span>Session</span>
                                    <strong>{{ $academicSession }}</strong>
                                </div>

                                <div class="es-summary-item">
                                    <span>Class</span>
                                    <strong>{{ $classWithSection }}</strong>
                                </div>

                                <div class="es-summary-item">
                                    <span>Date</span>
                                    <strong>{{ $enrollmentDate }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="es-card">
                        <div class="es-card-header">
                            <h3>Parent / Guardian</h3>
                        </div>

                        <div class="es-card-body">
                            <div class="es-info-item">
                                <label>Name</label>
                                <strong>{{ $parentName }}</strong>
                            </div>

                            <div class="es-info-item">
                                <label>Phone</label>
                                <strong>{{ $parentPhone }}</strong>
                            </div>

                            <div class="es-info-item">
                                <label>Email</label>
                                <strong>{{ $parentEmail }}</strong>
                            </div>

                            <div class="es-info-item">
                                <label>Relationship</label>
                                <strong>{{ $parentRelationship }}</strong>
                            </div>

                            <div class="es-info-item">
                                <label>Address</label>
                                <strong>{{ $parentAddress }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="es-card">
                    <div class="es-card-header">
                        <h3>Admission Notes</h3>
                    </div>

                    <div class="es-card-body">
                        <p class="es-description">{{ $admissionNotes }}</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
