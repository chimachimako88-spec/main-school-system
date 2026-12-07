@extends('layouts.parent')

@section('title', 'Child Details')

@section('content')

    @php
        $fullName = trim(($child->first_name ?? '') . ' ' . ($child->last_name ?? ''));

        $fullName = $fullName ?: 'Student';

        $initials = collect(preg_split('/\s+/', $fullName, -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn($part) => mb_substr($part, 0, 1))
            ->take(2)
            ->implode('');

        $gender = $child->gender instanceof \BackedEnum ? $child->gender->value : $child->gender;

        $status = $child->status instanceof \BackedEnum ? $child->status->value : $child->status ?? 'Active';

        $dateOfBirth = $child->date_of_birth ? \Illuminate\Support\Carbon::parse($child->date_of_birth) : null;

        $className = $child->schoolClass?->class_name ?? 'Not assigned';

        $admissionNumber = $child->student_no ?? ($child->admission_id ?? 'Not available');
    @endphp

    <style>
        .child-show,
        .child-show * {
            box-sizing: border-box;
        }

        .child-show {
            width: 100%;
            padding: 28px;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .child-show a {
            text-decoration: none;
        }

        .child-show .breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 22px;
            color: #64748b;
            font-size: 13px;
        }

        .child-show .breadcrumb a {
            color: #2563eb;
        }

        .child-show .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .child-show .page-heading h1 {
            margin: 0 0 6px;
            font-size: 25px;
            color: #111827;
        }

        .child-show .page-heading p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
        }

        .child-show .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            border: 1px solid #dbe1e8;
            border-radius: 7px;
            background: white;
            color: #374151;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .child-show .btn:hover {
            background: #f8fafc;
        }

        .child-show .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
            color: white;
        }

        .child-show .btn-primary:hover {
            background: #1d4ed8;
        }

        .child-show .profile-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 25px;
            margin-bottom: 22px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .child-show .student-profile {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .child-show .student-avatar {
            width: 90px;
            height: 90px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #dbeafe;
            border: 4px solid #eff6ff;
            color: #1d4ed8;
            font-size: 25px;
            font-weight: 700;
        }

        .child-show .student-info h2 {
            margin: 0 0 8px;
            color: #111827;
            font-size: 22px;
        }

        .child-show .student-info p {
            margin: 5px 0;
            color: #64748b;
            font-size: 13px;
        }

        .child-show .student-info strong {
            color: #374151;
        }

        .child-show .status {
            display: inline-block;
            margin-top: 8px;
            padding: 6px 11px;
            border-radius: 20px;
            background: #dcfce7;
            color: #166534;
            font-size: 11px;
            font-weight: 700;
        }

        .child-show .profile-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .child-show .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
            gap: 20px;
            align-items: start;
        }

        .child-show .card {
            padding: 22px;
            margin-bottom: 20px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
        }

        .child-show .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eef0f3;
        }

        .child-show .card-header h3 {
            margin: 0;
            color: #111827;
            font-size: 16px;
        }

        .child-show .card-header span {
            color: #94a3b8;
            font-size: 12px;
        }

        .child-show .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 23px 18px;
        }

        .child-show .info-item label {
            display: block;
            margin-bottom: 7px;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .child-show .info-item strong {
            color: #374151;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .child-show .side-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 0;
            border-bottom: 1px solid #eef0f3;
        }

        .child-show .side-item:last-child {
            border-bottom: none;
        }

        .child-show .side-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 16px;
        }

        .child-show .side-text small {
            display: block;
            margin-bottom: 5px;
            color: #94a3b8;
            font-size: 11px;
        }

        .child-show .side-text strong {
            color: #374151;
            font-size: 13px;
        }

        .child-show .notice {
            padding: 15px;
            border: 1px solid #bfdbfe;
            border-radius: 9px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 12px;
            line-height: 1.7;
        }

        .child-show .notice i {
            margin-right: 6px;
        }

        @media(max-width: 1000px) {
            .child-show .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
            .child-show {
                padding: 18px;
            }

            .child-show .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .child-show .profile-card {
                align-items: flex-start;
                flex-direction: column;
            }

            .child-show .profile-actions {
                width: 100%;
            }

            .child-show .profile-actions .btn {
                flex: 1;
            }
        }

        @media(max-width: 480px) {
            .child-show .student-profile {
                align-items: flex-start;
            }

            .child-show .student-avatar {
                width: 65px;
                height: 65px;
                font-size: 20px;
            }

            .child-show .student-info h2 {
                font-size: 18px;
            }

            .child-show .info-grid {
                grid-template-columns: 1fr;
            }

            .child-show .card {
                padding: 17px;
            }
        }

        @media print {

            .child-show .profile-actions,
            .child-show .page-heading .btn {
                display: none;
            }

            .child-show {
                padding: 0;
            }

            .child-show .card,
            .child-show .profile-card {
                break-inside: avoid;
            }
        }
    </style>

    <div class="child-show">

        {{-- PAGE HEADING --}}
        <div class="page-heading">
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('parent.children.show', ['student' => $child->id]) }}">
                        My Children
                    </a>

                    <i class="fas fa-chevron-right"></i>

                    <span>Child Details</span>
                </div>

                <h1>Child Profile</h1>
                <p>View your child's personal and school information.</p>
            </div>

            <a href="{{ route('parent.children.children') }}" class="btn">
                <i class="fas fa-arrow-left"></i>
                Back to My Children
            </a>
        </div>

        {{-- STUDENT PROFILE --}}
        <section class="profile-card">

            <div class="student-profile">

                <div class="student-avatar">
                    {{ mb_strtoupper($initials ?: '?') }}
                </div>

                <div class="student-info">
                    <h2>{{ $fullName }}</h2>

                    <p>
                        <strong>Admission Number:</strong>
                        {{ $admissionNumber }}
                    </p>

                    <p>
                        <strong>Class:</strong>
                        {{ $className }}
                        @if ($child->section)
                            — {{ $child->section }}
                        @endif
                    </p>

                    <span class="status">
                        {{ \Illuminate\Support\Str::headline((string) $status) }}
                    </span>
                </div>

            </div>

            <div class="profile-actions">
                <button type="button" class="btn" onclick="window.print()">
                    <i class="fas fa-print"></i>
                    Print Profile
                </button>
            </div>

        </section>

        <div class="content-grid">

            {{-- LEFT COLUMN --}}
            <div>

                {{-- PERSONAL INFORMATION --}}
                <section class="card">

                    <div class="card-header">
                        <h3>
                            <i class="fas fa-user-graduate"></i>
                            Personal Information
                        </h3>

                        <span>Student Profile</span>
                    </div>

                    <div class="info-grid">

                        <div class="info-item">
                            <label>Full Name</label>
                            <strong>{{ $fullName }}</strong>
                        </div>

                        <div class="info-item">
                            <label>Admission Number</label>
                            <strong>{{ $admissionNumber }}</strong>
                        </div>

                        <div class="info-item">
                            <label>Gender</label>
                            <strong>
                                {{ $gender ? \Illuminate\Support\Str::headline((string) $gender) : '—' }}
                            </strong>
                        </div>

                        <div class="info-item">
                            <label>Date of Birth</label>
                            <strong>
                                {{ $dateOfBirth?->format('d M Y') ?? '—' }}
                            </strong>
                        </div>

                        <div class="info-item">
                            <label>Age</label>
                            <strong>
                                {{ $dateOfBirth ? $dateOfBirth->age . ' Years' : '—' }}
                            </strong>
                        </div>

                        <div class="info-item">
                            <label>Place of Birth</label>
                            <strong>{{ $child->place_of_birth ?: '—' }}</strong>
                        </div>

                        <div class="info-item">
                            <label>City</label>
                            <strong>{{ $child->city ?: '—' }}</strong>
                        </div>

                        <div class="info-item">
                            <label>State</label>
                            <strong>{{ $child->state ?: '—' }}</strong>
                        </div>

                    </div>

                </section>

                {{-- ACADEMIC INFORMATION --}}
                <section class="card">

                    <div class="card-header">
                        <h3>
                            <i class="fas fa-school"></i>
                            Academic Information
                        </h3>

                        <span>School Details</span>
                    </div>

                    <div class="info-grid">

                        <div class="info-item">
                            <label>Class</label>
                            <strong>{{ $className }}</strong>
                        </div>

                        <div class="info-item">
                            <label>Section</label>
                            <strong>{{ $child->section ?: '—' }}</strong>
                        </div>

                        <div class="info-item">
                            <label>Academic Year ID</label>
                            <strong>{{ $child->academic_year_id ?: '—' }}</strong>
                        </div>

                        <div class="info-item">
                            <label>Student Number</label>
                            <strong>{{ $child->student_no ?: '—' }}</strong>
                        </div>

                        <div class="info-item">
                            <label>Admission ID</label>
                            <strong>{{ $child->admission_id ?: '—' }}</strong>
                        </div>

                        <div class="info-item">
                            <label>Student Status</label>
                            <strong>
                                {{ \Illuminate\Support\Str::headline((string) $status) }}
                            </strong>
                        </div>

                    </div>

                </section>

            </div>

            {{-- RIGHT COLUMN --}}
            <div>

                {{-- SCHOOL SUMMARY --}}
                <section class="card">

                    <div class="card-header">
                        <h3>School Summary</h3>
                    </div>

                    <div class="side-item">
                        <div class="side-icon">
                            <i class="fas fa-book-open"></i>
                        </div>

                        <div class="side-text">
                            <small>Current Class</small>
                            <strong>{{ $className }}</strong>
                        </div>
                    </div>

                    <div class="side-item">
                        <div class="side-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>

                        <div class="side-text">
                            <small>Academic Year ID</small>
                            <strong>{{ $child->academic_year_id ?: 'Not assigned' }}</strong>
                        </div>
                    </div>

                    <div class="side-item">
                        <div class="side-icon">
                            <i class="fas fa-user-check"></i>
                        </div>

                        <div class="side-text">
                            <small>Student Status</small>
                            <strong>
                                {{ \Illuminate\Support\Str::headline((string) $status) }}
                            </strong>
                        </div>
                    </div>

                </section>

                {{-- INFORMATION NOTICE --}}
                <section class="card">

                    <div class="card-header">
                        <h3>Parent Information</h3>
                    </div>

                    <div class="notice">
                        <i class="fas fa-info-circle"></i>
                        This page displays the personal and academic information
                        currently available for your child. Only children linked
                        to your parent account can be accessed.
                    </div>

                </section>

            </div>

        </div>

    </div>

@endsection
