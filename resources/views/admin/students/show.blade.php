 @extends('layouts.admin')

 @section('title', 'Show Student')

 @section('content')
     @php
         $firstName = $student->first_name ?? '';
         $lastName = $student->last_name ?? '';
         $fullName = trim($firstName . ' ' . $lastName);

         $genderValue = $student->gender instanceof \BackedEnum ? $student->gender->value : $student->gender;

         $statusValue = $student->status instanceof \BackedEnum ? $student->status->value : $student->status;

         $statusKey = strtolower((string) $statusValue);

         $statusClass = match ($statusKey) {
             'active', 'is_active' => 'student-status-active',
             'inactive', 'is_inactive' => 'student-status-inactive',
             'suspended' => 'student-status-suspended',
             default => 'student-status-other',
         };

         $academicYear = $student->academicYear;
         $schoolClass = $student->schoolClass;
         $parentGuardian = $student->parentGuardian;
         $user = $student->user;
         $enrollment = $student->enrollment;

         $academicYearLabel = $academicYear
             ? $academicYear->year_name ??
                 ($academicYear->name ?? ($academicYear->academic_year ?? 'Academic Year #' . $academicYear->id))
             : 'Not assigned';

         $classLabel = $schoolClass?->class_name ?? 'Not assigned';

         $enrollmentNumber = $enrollment?->enrollment_no ?? 'Not assigned';

         $parentName = $parentGuardian
             ? trim(($parentGuardian->first_name ?? '') . ' ' . ($parentGuardian->last_name ?? ''))
             : '';

         if ($parentName === '') {
             $parentName = $parentGuardian->name ?? 'Not linked';
         }

         $photoUrl = $student->photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($student->photo) : null;

         $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));

         $formatDate = static function ($date): string {
             if (!$date) {
                 return 'Not provided';
             }

             try {
                 return \Illuminate\Support\Carbon::parse($date)->format('d M Y');
             } catch (\Throwable $exception) {
                 return (string) $date;
             }
         };

         $fees = $student->fees ?? collect();
         $invoices = $student->invoices ?? collect();
         $payments = $student->payments ?? collect();
         $reportCards = $student->reportCards ?? collect();
     @endphp

     <style>
         .student-show-page {
             padding: 28px 30px;
             color: #1f2937;
         }

         .student-breadcrumb {
             color: #6b7280;
             font-size: 13px;
             margin-bottom: 20px;
         }

         .student-breadcrumb a {
             color: #2563eb;
             text-decoration: none;
         }

         .student-profile-card {
             background: #fff;
             border: 1px solid #e5e7eb;
             border-radius: 12px;
             padding: 25px;
             display: flex;
             align-items: center;
             justify-content: space-between;
             gap: 20px;
             flex-wrap: wrap;
             margin-bottom: 20px;
         }

         .student-profile {
             display: flex;
             align-items: center;
             gap: 18px;
             min-width: 0;
         }

         .student-avatar {
             width: 80px;
             height: 80px;
             flex-shrink: 0;
             border-radius: 50%;
             background: #dbeafe;
             color: #1d4ed8;
             display: flex;
             align-items: center;
             justify-content: center;
             font-size: 25px;
             font-weight: bold;
             overflow: hidden;
         }

         .student-avatar img {
             width: 100%;
             height: 100%;
             object-fit: cover;
         }

         .student-profile h2 {
             font-size: 23px;
             color: #111827;
             overflow-wrap: anywhere;
         }

         .student-profile p {
             color: #6b7280;
             margin-top: 5px;
             font-size: 13px;
         }

         .student-status {
             display: inline-block;
             padding: 6px 10px;
             border-radius: 20px;
             font-size: 11px;
             font-weight: 600;
             margin-top: 8px;
         }

         .student-status-active {
             background: #dcfce7;
             color: #15803d;
         }

         .student-status-inactive {
             background: #f3f4f6;
             color: #6b7280;
         }

         .student-status-suspended {
             background: #fee2e2;
             color: #b91c1c;
         }

         .student-status-other {
             background: #dbeafe;
             color: #1d4ed8;
         }

         .student-header-actions {
             display: flex;
             gap: 10px;
             flex-wrap: wrap;
         }

         .student-btn {
             display: inline-flex;
             align-items: center;
             justify-content: center;
             gap: 7px;
             padding: 11px 17px;
             border-radius: 7px;
             font-size: 13px;
             font-weight: 600;
             border: none;
             cursor: pointer;
             text-decoration: none;
             white-space: nowrap;
         }

         .student-btn-primary {
             background: #2563eb;
             color: #fff;
         }

         .student-btn-primary:hover {
             background: #1d4ed8;
         }

         .student-btn-light {
             background: #f3f4f6;
             color: #374151;
         }

         .student-btn-light:hover {
             background: #e5e7eb;
         }

         .student-summary {
             display: grid;
             grid-template-columns: repeat(4, minmax(0, 1fr));
             gap: 15px;
             margin-bottom: 20px;
         }

         .student-summary-card {
             background: #fff;
             border: 1px solid #e5e7eb;
             border-radius: 10px;
             padding: 18px;
             min-width: 0;
         }

         .student-summary-card p {
             color: #6b7280;
             font-size: 11px;
             text-transform: uppercase;
             margin-bottom: 8px;
         }

         .student-summary-card strong {
             font-size: 16px;
             color: #111827;
             overflow-wrap: anywhere;
         }

         .student-grid {
             display: grid;
             grid-template-columns: repeat(2, minmax(0, 1fr));
             gap: 20px;
         }

         .student-detail-card {
             background: #fff;
             border: 1px solid #e5e7eb;
             border-radius: 12px;
             overflow: hidden;
             margin-bottom: 20px;
             min-width: 0;
         }

         .student-card-header {
             padding: 18px 20px;
             border-bottom: 1px solid #e5e7eb;
         }

         .student-card-header h3 {
             font-size: 16px;
             color: #111827;
         }

         .student-card-header p {
             font-size: 12px;
             color: #6b7280;
             margin-top: 5px;
         }

         .student-card-body {
             padding: 20px;
         }

         .student-info-row {
             display: flex;
             justify-content: space-between;
             align-items: flex-start;
             gap: 20px;
             padding: 12px 0;
             border-bottom: 1px solid #f1f5f9;
         }

         .student-info-row:first-child {
             padding-top: 0;
         }

         .student-info-row:last-child {
             border-bottom: none;
             padding-bottom: 0;
         }

         .student-info-label {
             color: #6b7280;
             font-size: 12px;
             flex-shrink: 0;
         }

         .student-info-value {
             color: #111827;
             font-size: 13px;
             font-weight: 600;
             text-align: right;
             overflow-wrap: anywhere;
         }

         .student-security-box {
             background: #f8fafc;
             border: 1px solid #e2e8f0;
             border-radius: 8px;
             padding: 15px;
         }

         .student-security-box p {
             color: #64748b;
             font-size: 12px;
             line-height: 1.7;
             margin-top: 8px;
             overflow-wrap: anywhere;
         }

         .student-security-title {
             font-size: 13px;
             font-weight: 700;
             color: #111827;
         }

         .student-security-status {
             color: #15803d;
             font-size: 12px;
             font-weight: 700;
             margin-top: 8px;
         }

         .student-record-links {
             display: grid;
             grid-template-columns: repeat(2, minmax(0, 1fr));
             gap: 10px;
         }

         .student-record-link {
             display: flex;
             justify-content: space-between;
             align-items: center;
             gap: 10px;
             padding: 14px;
             border: 1px solid #e5e7eb;
             border-radius: 8px;
             color: #2563eb;
             font-size: 12px;
             font-weight: 600;
             text-decoration: none;
         }

         .student-record-link:hover {
             background: #eff6ff;
         }

         .student-record-count {
             display: inline-flex;
             align-items: center;
             justify-content: center;
             min-width: 26px;
             height: 26px;
             padding: 0 7px;
             border-radius: 20px;
             background: #dbeafe;
             color: #1d4ed8;
         }

         .student-empty-note {
             color: #6b7280;
             font-size: 13px;
             line-height: 1.7;
         }

         .student-alert {
             padding: 13px 16px;
             border-radius: 8px;
             margin-bottom: 18px;
             font-size: 13px;
         }

         .student-alert-success {
             background: #ecfdf5;
             border: 1px solid #a7f3d0;
             color: #065f46;
         }

         @media (max-width: 950px) {
             .student-summary {
                 grid-template-columns: repeat(2, minmax(0, 1fr));
             }

             .student-grid {
                 grid-template-columns: 1fr;
                 gap: 0;
             }
         }

         @media (max-width: 700px) {
             .student-show-page {
                 padding: 20px 15px;
             }

             .student-profile-card {
                 align-items: flex-start;
                 padding: 18px;
             }

             .student-profile {
                 gap: 12px;
             }

             .student-avatar {
                 width: 65px;
                 height: 65px;
                 font-size: 21px;
             }

             .student-profile h2 {
                 font-size: 19px;
             }

             .student-header-actions {
                 width: 100%;
             }

             .student-header-actions .student-btn {
                 flex: 1;
             }

             .student-summary {
                 grid-template-columns: 1fr;
             }

             .student-info-row {
                 gap: 12px;
             }

             .student-card-body {
                 padding: 16px;
             }
         }

         @media (max-width: 420px) {
             .student-record-links {
                 grid-template-columns: 1fr;
             }
         }
     </style>

     <main class="student-show-page">

         <div class="student-breadcrumb">
             <a href="{{ route('admin.students.index') }}">Students</a>
             &nbsp;/&nbsp; Student Profile
         </div>

         @if (session('success'))
             <div class="student-alert student-alert-success">
                 {{ session('success') }}
             </div>
         @endif

         {{-- PROFILE HEADER --}}
         <div class="student-profile-card">

             <div class="student-profile">
                 <div class="student-avatar">
                     @if ($photoUrl)
                         <img src="{{ $photoUrl }}" alt="{{ $fullName }}">
                     @else
                         {{ $initials ?: '?' }}
                     @endif
                 </div>

                 <div>
                     <h2>{{ $fullName ?: 'Unnamed Student' }}</h2>

                     <p>Student Number: {{ $student->student_no }}</p>

                     <span class="student-status {{ $statusClass }}">
                         {{ ucfirst(str_replace('_', ' ', (string) $statusValue)) }}
                     </span>
                 </div>
             </div>

             <div class="student-header-actions">
                 <a href="{{ route('admin.students.index') }}" class="student-btn student-btn-light">
                     &larr; Back
                 </a>

                 <a href="{{ route('admin.students.edit', $student) }}" class="student-btn student-btn-primary">
                     &#9998; Edit Student
                 </a>
             </div>

         </div>

         {{-- SUMMARY --}}
         <div class="student-summary">

             <div class="student-summary-card">
                 <p>Admission Number</p>
                 <strong>{{ $student->admission?->admission_number ?? 'Not assigned' }}</strong>
             </div>

             <div class="student-summary-card">
                 <p>Enrollment Number</p>
                 <strong>{{ $enrollmentNumber }}</strong>
             </div>

             <div class="student-summary-card">
                 <p>Current Class</p>
                 <strong>{{ $classLabel }}</strong>
             </div>

             <div class="student-summary-card">
                 <p>Academic Year</p>
                 <strong>{{ $academicYearLabel }}</strong>
             </div>

         </div>

         <div class="student-grid">

             {{-- PERSONAL INFORMATION --}}
             <div class="student-detail-card">

                 <div class="student-card-header">
                     <h3>Personal Information</h3>
                 </div>

                 <div class="student-card-body">

                     <div class="student-info-row">
                         <span class="student-info-label">Full Name</span>
                         <span class="student-info-value">
                             {{ $fullName ?: 'Not provided' }}
                         </span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Gender</span>
                         <span class="student-info-value">
                             {{ $genderValue ? ucfirst(str_replace('_', ' ', (string) $genderValue)) : 'Not provided' }}
                         </span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Date of Birth</span>
                         <span class="student-info-value">
                             {{ $formatDate($student->date_of_birth) }}
                         </span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Place of Birth</span>
                         <span class="student-info-value">
                             {{ $student->place_of_birth ?: 'Not provided' }}
                         </span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Email</span>
                         <span class="student-info-value">
                             {{ $student->email ?: 'Not provided' }}
                         </span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Phone</span>
                         <span class="student-info-value">
                             {{ $student->phone_number ?: 'Not provided' }}
                         </span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Parent / Guardian</span>
                         <span class="student-info-value">
                             {{ $parentName }}
                         </span>
                     </div>

                 </div>
             </div>

             {{-- ACADEMIC INFORMATION --}}
             <div class="student-detail-card">

                 <div class="student-card-header">
                     <h3>Academic Information</h3>
                 </div>

                 <div class="student-card-body">

                     <div class="student-info-row">
                         <span class="student-info-label">Student Number</span>
                         <span class="student-info-value">{{ $student->student_no }}</span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Admission Number</span>
                         <span class="student-info-value">
                             {{ $student->admission?->admission_number ?? 'Not assigned' }}
                         </span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Enrollment Number</span>
                         <span class="student-info-value">{{ $enrollmentNumber }}</span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Academic Year</span>
                         <span class="student-info-value">{{ $academicYearLabel }}</span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Class</span>
                         <span class="student-info-value">{{ $classLabel }}</span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Record Created</span>
                         <span class="student-info-value">
                             {{ $formatDate($student->created_at) }}
                         </span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Last Updated</span>
                         <span class="student-info-value">
                             {{ $formatDate($student->updated_at) }}
                         </span>
                     </div>

                 </div>
             </div>

         </div>

         {{-- STUDENT ACCOUNT --}}
         <div class="student-detail-card">

             <div class="student-card-header">
                 <h3>Student Account &amp; Security</h3>
             </div>

             <div class="student-card-body">
                 <div class="student-security-box">

                     <div class="student-security-title">
                         Student Portal Account
                     </div>

                     @if ($user)
                         <div class="student-security-status">
                             &#9679; Linked account
                         </div>

                         <p>
                             Login email:
                             <strong>{{ $user->email ?: 'Not provided' }}</strong>
                         </p>

                         <p>
                             Account role:
                             <strong>
                                 {{ $user->role_label ?? 'Not specified' }}
                             </strong>
                         </p>

                         <p>
                             Password:
                             <strong>Hidden for security</strong>
                         </p>

                         <p>
                             The password is never displayed. Password changes must be handled through a secure
                             account-management workflow.
                         </p>
                     @else
                         <p>
                             No portal account is currently linked to this student record.
                         </p>
                     @endif

                 </div>
             </div>
         </div>

         {{-- PARENT / GUARDIAN --}}
         <div class="student-detail-card">

             <div class="student-card-header">
                 <h3>Parent / Guardian</h3>
             </div>

             <div class="student-card-body">

                 @if ($parentGuardian)
                     <div class="student-info-row">
                         <span class="student-info-label">Name</span>
                         <span class="student-info-value">{{ $parentName }}</span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Phone</span>
                         <span class="student-info-value">
                             {{ $parentGuardian->phone_number ?? ($parentGuardian->phone ?? 'Not provided') }}
                         </span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Email</span>
                         <span class="student-info-value">
                             {{ $parentGuardian->email ?? 'Not provided' }}
                         </span>
                     </div>
                 @else
                     <p class="student-empty-note">
                         No parent or guardian has been linked to this student yet.
                     </p>
                 @endif

             </div>
         </div>

         {{-- RELATED RECORDS --}}
         <div class="student-detail-card">

             <div class="student-card-header">
                 <h3>Student Records</h3>
                 <p>Summary of records associated with this student.</p>
             </div>

             <div class="student-card-body">

                 <div class="student-record-links">

                     <a href="#student-enrollment" class="student-record-link">
                         <span>Enrollment</span>
                         <span class="student-record-count">
                             {{ $enrollment ? 1 : 0 }}
                         </span>
                     </a>

                     <a href="#student-fees" class="student-record-link">
                         <span>Fees</span>
                         <span class="student-record-count">
                             {{ $fees->count() }}
                         </span>
                     </a>

                     <a href="#student-invoices" class="student-record-link">
                         <span>Invoices</span>
                         <span class="student-record-count">
                             {{ $invoices->count() }}
                         </span>
                     </a>

                     <a href="#student-payments" class="student-record-link">
                         <span>Payments</span>
                         <span class="student-record-count">
                             {{ $payments->count() }}
                         </span>
                     </a>

                     <a href="#student-report-cards" class="student-record-link">
                         <span>Report Cards</span>
                         <span class="student-record-count">
                             {{ $reportCards->count() }}
                         </span>
                     </a>

                 </div>
             </div>
         </div>

         {{-- ENROLLMENT DETAILS --}}
         <div class="student-detail-card" id="student-enrollment">
             <div class="student-card-header">
                 <h3>Enrollment Details</h3>
             </div>

             <div class="student-card-body">
                 @if ($enrollment)
                     <div class="student-info-row">
                         <span class="student-info-label">Enrollment Number</span>
                         <span class="student-info-value">
                             {{ $enrollment->enrollment_no ?? 'Not assigned' }}
                         </span>
                     </div>

                     <div class="student-info-row">
                         <span class="student-info-label">Enrollment Record ID</span>
                         <span class="student-info-value">{{ $enrollment->id }}</span>
                     </div>
                 @else
                     <p class="student-empty-note">
                         No enrollment record is linked to this student.
                     </p>
                 @endif
             </div>
         </div>

         {{-- FEES --}}
         <div class="student-detail-card" id="student-fees">
             <div class="student-card-header">
                 <h3>Fees</h3>
             </div>

             <div class="student-card-body">
                 @if ($fees->isNotEmpty())
                     <p class="student-empty-note">
                         This student has {{ $fees->count() }} linked fee record(s).
                     </p>
                 @else
                     <p class="student-empty-note">
                         No fee records are linked to this student.
                     </p>
                 @endif
             </div>
         </div>

         {{-- INVOICES --}}
         <div class="student-detail-card" id="student-invoices">
             <div class="student-card-header">
                 <h3>Invoices</h3>
             </div>

             <div class="student-card-body">
                 @if ($invoices->isNotEmpty())
                     <p class="student-empty-note">
                         This student has {{ $invoices->count() }} linked invoice(s).
                     </p>
                 @else
                     <p class="student-empty-note">
                         No invoices are linked to this student.
                     </p>
                 @endif
             </div>
         </div>

         {{-- PAYMENTS --}}
         <div class="student-detail-card" id="student-payments">
             <div class="student-card-header">
                 <h3>Payments</h3>
             </div>

             <div class="student-card-body">
                 @if ($payments->isNotEmpty())
                     <p class="student-empty-note">
                         This student has {{ $payments->count() }} linked payment record(s).
                     </p>
                 @else
                     <p class="student-empty-note">
                         No payment records are linked to this student.
                     </p>
                 @endif
             </div>
         </div>

         {{-- REPORT CARDS --}}
         <div class="student-detail-card" id="student-report-cards">
             <div class="student-card-header">
                 <h3>Report Cards</h3>
             </div>

             <div class="student-card-body">
                 @if ($reportCards->isNotEmpty())
                     <p class="student-empty-note">
                         This student has {{ $reportCards->count() }} linked report card(s).
                     </p>
                 @else
                     <p class="student-empty-note">
                         No report cards are linked to this student.
                     </p>
                 @endif
             </div>
         </div>

     </main>
 @endsection
