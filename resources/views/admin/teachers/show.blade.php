 @extends('layouts.admin')

 @section('title', 'Show Teacher')

 @section('content')
     <style>
         .teacher-show {
             padding: 28px 30px;
             background: #f5f7fb;
             color: #1f2937;
             min-height: 100vh;
             font-family: Arial, Helvetica, sans-serif;
         }

         .teacher-show * {
             box-sizing: border-box;
         }

         .teacher-show a {
             text-decoration: none;
             color: inherit;
         }

         .teacher-show .breadcrumb {
             color: #6b7280;
             font-size: 13px;
             margin-bottom: 20px;
         }

         .teacher-show .breadcrumb a {
             color: #2563eb;
         }

         .teacher-show .profile-card {
             background: white;
             border: 1px solid #e5e7eb;
             border-radius: 12px;
             padding: 25px;
             display: flex;
             align-items: center;
             justify-content: space-between;
             gap: 20px;
             margin-bottom: 20px;
         }

         .teacher-show .teacher-profile {
             display: flex;
             align-items: center;
             gap: 18px;
             min-width: 0;
         }

         .teacher-show .teacher-avatar {
             width: 80px;
             height: 80px;
             flex-shrink: 0;
             border-radius: 50%;
             background: #ede9fe;
             color: #6d28d9;
             display: flex;
             align-items: center;
             justify-content: center;
             font-size: 25px;
             font-weight: bold;
             overflow: hidden;
         }

         .teacher-show .teacher-avatar img {
             width: 100%;
             height: 100%;
             object-fit: cover;
         }

         .teacher-show .teacher-profile h2 {
             font-size: 23px;
             color: #111827;
             margin: 0;
             overflow-wrap: anywhere;
         }

         .teacher-show .teacher-profile p {
             color: #6b7280;
             margin-top: 5px;
             font-size: 13px;
         }

         .teacher-show .badge {
             display: inline-block;
             padding: 6px 10px;
             border-radius: 20px;
             font-size: 11px;
             font-weight: 600;
             margin-top: 8px;
         }

         .teacher-show .status-active {
             background: #dcfce7;
             color: #15803d;
         }

         .teacher-show .status-inactive {
             background: #f3f4f6;
             color: #6b7280;
         }

         .teacher-show .status-suspended {
             background: #fee2e2;
             color: #b91c1c;
         }

         .teacher-show .status-default {
             background: #dbeafe;
             color: #1d4ed8;
         }

         .teacher-show .header-actions {
             display: flex;
             gap: 10px;
             flex-wrap: wrap;
         }

         .teacher-show .btn {
             padding: 11px 17px;
             border: none;
             border-radius: 7px;
             font-size: 13px;
             font-weight: 600;
             cursor: pointer;
             display: inline-flex;
             align-items: center;
             justify-content: center;
             gap: 7px;
         }

         .teacher-show .btn-primary {
             background: #2563eb;
             color: white;
         }

         .teacher-show .btn-primary:hover {
             background: #1d4ed8;
         }

         .teacher-show .btn-light {
             background: #f3f4f6;
             color: #374151;
         }

         .teacher-show .btn-light:hover {
             background: #e5e7eb;
         }

         /* Summary */
         .teacher-show .summary {
             display: grid;
             grid-template-columns: repeat(4, minmax(0, 1fr));
             gap: 15px;
             margin-bottom: 20px;
         }

         .teacher-show .summary-card {
             background: white;
             border: 1px solid #e5e7eb;
             border-radius: 10px;
             padding: 18px;
             min-width: 0;
         }

         .teacher-show .summary-card p {
             color: #6b7280;
             font-size: 11px;
             text-transform: uppercase;
             margin-bottom: 8px;
         }

         .teacher-show .summary-card strong {
             font-size: 16px;
             color: #111827;
             overflow-wrap: anywhere;
         }

         /* Content grid */
         .teacher-show .grid {
             display: grid;
             grid-template-columns: repeat(2, minmax(0, 1fr));
             gap: 20px;
         }

         .teacher-show .card {
             background: white;
             border: 1px solid #e5e7eb;
             border-radius: 12px;
             overflow: hidden;
             margin-bottom: 20px;
             min-width: 0;
         }

         .teacher-show .card-header {
             padding: 18px 20px;
             border-bottom: 1px solid #e5e7eb;
         }

         .teacher-show .card-header h3 {
             font-size: 16px;
             margin: 0;
         }

         .teacher-show .card-body {
             padding: 20px;
         }

         .teacher-show .info-row {
             display: flex;
             justify-content: space-between;
             align-items: flex-start;
             gap: 20px;
             padding: 11px 0;
             border-bottom: 1px solid #f1f5f9;
         }

         .teacher-show .info-row:last-child {
             border-bottom: none;
         }

         .teacher-show .info-label {
             color: #6b7280;
             font-size: 12px;
             flex: 0 0 42%;
         }

         .teacher-show .info-value {
             color: #111827;
             font-size: 13px;
             font-weight: 600;
             text-align: right;
             overflow-wrap: anywhere;
         }

         .teacher-show .security-box {
             background: #f8fafc;
             border: 1px solid #e2e8f0;
             border-radius: 8px;
             padding: 16px;
         }

         .teacher-show .security-status {
             display: flex;
             align-items: center;
             justify-content: space-between;
             gap: 12px;
             margin-bottom: 14px;
         }

         .teacher-show .security-status strong {
             font-size: 13px;
         }

         .teacher-show .account-status {
             font-size: 12px;
             font-weight: bold;
         }

         .teacher-show .account-status-active {
             color: #15803d;
         }

         .teacher-show .account-status-inactive {
             color: #b91c1c;
         }

         .teacher-show .security-box p {
             color: #64748b;
             font-size: 12px;
             line-height: 1.6;
             margin-bottom: 6px;
             overflow-wrap: anywhere;
         }

         .teacher-show .quick-links {
             display: grid;
             grid-template-columns: repeat(2, minmax(0, 1fr));
             gap: 10px;
         }

         .teacher-show .quick-link {
             padding: 13px;
             border: 1px solid #e5e7eb;
             border-radius: 8px;
             color: #2563eb;
             font-size: 12px;
             font-weight: 600;
         }

         .teacher-show .quick-link:hover {
             background: #eff6ff;
         }

         .teacher-show .empty-records {
             color: #64748b;
             font-size: 13px;
             line-height: 1.7;
         }

         .teacher-show .report-list {
             display: grid;
             gap: 12px;
         }

         .teacher-show .report-item {
             border: 1px solid #e5e7eb;
             border-radius: 8px;
             padding: 13px;
         }

         .teacher-show .report-item strong {
             font-size: 13px;
             color: #111827;
         }

         .teacher-show .report-item p {
             font-size: 12px;
             color: #6b7280;
             margin-top: 5px;
         }

         .teacher-show .assigned-classes-card {
             grid-column: 1 / -1;
         }

         .teacher-show .assigned-classes-card>.card-header p {
             margin: 6px 0 0;
             color: #6b7280;
             font-size: 12px;
         }

         .teacher-show .assigned-class+.assigned-class {
             margin-top: 18px;
             padding-top: 18px;
             border-top: 1px solid #e5e7eb;
         }

         .teacher-show .assigned-class-header {
             display: flex;
             align-items: flex-start;
             justify-content: space-between;
             gap: 12px;
         }

         .teacher-show .assigned-class-header h4 {
             margin: 0;
             color: #111827;
             font-size: 15px;
         }

         .teacher-show .assigned-class-header p {
             margin: 5px 0 0;
             color: #6b7280;
             font-size: 12px;
         }

         .teacher-show .class-link {
             flex: 0 0 auto;
             color: #2563eb;
             font-size: 12px;
             font-weight: 650;
         }

         .teacher-show .assigned-class-subjects {
             display: flex;
             align-items: center;
             flex-wrap: wrap;
             gap: 7px;
             margin: 14px 0;
             color: #475569;
             font-size: 12px;
         }

         .teacher-show .assigned-class-subjects strong {
             margin-right: 3px;
             color: #334155;
         }

         .teacher-show .subject-badge {
             display: inline-flex;
             padding: 5px 9px;
             border-radius: 999px;
             background: #eff6ff;
             color: #1d4ed8;
             font-size: 11px;
             font-weight: 650;
         }

         .teacher-show .muted-value {
             color: #64748b;
         }

         .teacher-show .class-students-wrap {
             overflow-x: auto;
             border: 1px solid #e5e7eb;
             border-radius: 8px;
         }

         .teacher-show .class-students {
             width: 100%;
             border-collapse: collapse;
             text-align: left;
         }

         .teacher-show .class-students th,
         .teacher-show .class-students td {
             padding: 10px 12px;
             border-bottom: 1px solid #e5e7eb;
             font-size: 12px;
         }

         .teacher-show .class-students th {
             background: #f8fafc;
             color: #64748b;
             font-weight: 650;
             white-space: nowrap;
         }

         .teacher-show .class-students td {
             color: #334155;
         }

         .teacher-show .class-students tbody tr:last-child td {
             border-bottom: 0;
         }

         .teacher-show .class-empty {
             margin: 12px 0 0;
         }

         @media (max-width: 950px) {
             .teacher-show .summary {
                 grid-template-columns: repeat(2, minmax(0, 1fr));
             }

             .teacher-show .grid {
                 grid-template-columns: 1fr;
             }
         }

         @media (max-width: 700px) {
             .teacher-show {
                 padding: 20px 15px;
             }

             .teacher-show .profile-card {
                 flex-direction: column;
                 align-items: flex-start;
             }

             .teacher-show .summary {
                 grid-template-columns: 1fr;
             }

             .teacher-show .header-actions {
                 width: 100%;
             }

             .teacher-show .header-actions .btn {
                 flex: 1;
             }
         }

         @media (max-width: 420px) {
             .teacher-show .teacher-profile {
                 align-items: flex-start;
                 gap: 12px;
             }

             .teacher-show .teacher-avatar {
                 width: 58px;
                 height: 58px;
                 font-size: 20px;
             }

             .teacher-show .teacher-profile h2 {
                 font-size: 19px;
             }

             .teacher-show .info-row {
                 flex-direction: column;
                 gap: 6px;
             }

             .teacher-show .info-value {
                 text-align: left;
             }

             .teacher-show .quick-links {
                 grid-template-columns: 1fr;
             }
         }
     </style>

     @php
         $firstName = $teacher->first_name ?? ($teacher->user?->first_name ?? '');

         $lastName = $teacher->last_name ?? ($teacher->user?->last_name ?? '');

         $fullName = trim($firstName . ' ' . $lastName);

         $email = $teacher->user?->email ?? ($teacher->email ?? null);

         $phone = $teacher->user?->phone_number ?? ($teacher->phone_number ?? null);

         $gender = $teacher->gender instanceof \BackedEnum ? $teacher->gender->value : $teacher->gender;

         $status = $teacher->status instanceof \BackedEnum ? $teacher->status->value : (string) $teacher->status;

         $employmentType =
             $teacher->employment_type instanceof \BackedEnum
                 ? $teacher->employment_type->value
                 : $teacher->employment_type;

         $statusClass = match (strtolower($status)) {
             'active' => 'status-active',
             'inactive' => 'status-inactive',
             'suspended' => 'status-suspended',
             default => 'status-default',
         };

         $userStatus = $teacher->user?->status;
         $userStatus = $userStatus instanceof \BackedEnum ? $userStatus->value : $userStatus;

         $accountIsActive = $userStatus
             ? strtolower((string) $userStatus) === 'active'
             : strtolower($status) === 'active';

         $initials = mb_strtoupper(mb_substr($firstName, 0, 1) . mb_substr($lastName, 0, 1));

         $photo = $teacher->photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($teacher->photo) : null;
     @endphp

     <section class="teacher-show">

         {{-- Breadcrumb --}}
         <div class="breadcrumb">
             <a href="{{ route('admin.teachers.index') }}">Teachers</a>
             &nbsp;/&nbsp;
             Teacher Profile
         </div>

         {{-- Profile header --}}
         <div class="profile-card">

             <div class="teacher-profile">

                 <div class="teacher-avatar">
                     @if ($photo)
                         <img src="{{ $photo }}" alt="{{ $fullName ?: 'Teacher photo' }}">
                     @else
                         {{ $initials ?: '?' }}
                     @endif
                 </div>

                 <div>
                     <h2>{{ $fullName ?: 'Teacher Profile' }}</h2>

                     <p>
                         Teacher Number: {{ $teacher->employment_number }}
                     </p>

                     <span class="badge {{ $statusClass }}">
                         {{ \Illuminate\Support\Str::headline($status) }}
                     </span>
                 </div>

             </div>

             <div class="header-actions">
                 <a href="{{ route('admin.teachers.index') }}" class="btn btn-light">
                     Back
                 </a>

                 <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn btn-primary">
                     Edit Teacher
                 </a>
             </div>

         </div>

         {{-- Summary --}}
         <div class="summary">

             <div class="summary-card">
                 <p>Teacher Number</p>
                 <strong>{{ $teacher->employment_number }}</strong>
             </div>

             <div class="summary-card">
                 <p>Department</p>
                 <strong>{{ $teacher->department ?: '—' }}</strong>
             </div>

             <div class="summary-card">
                 <p>Employment Type</p>
                 <strong>
                     {{ $employmentType ? \Illuminate\Support\Str::headline($employmentType) : '—' }}
                 </strong>
             </div>

             <div class="summary-card">
                 <p>Assigned Classes</p>
                 <strong>{{ $teacher->classes->count() }}</strong>
             </div>

         </div>

         <div class="grid">

             {{-- Personal information --}}
             <div class="card">

                 <div class="card-header">
                     <h3>Personal Information</h3>
                 </div>

                 <div class="card-body">

                     <div class="info-row">
                         <span class="info-label">Full Name</span>
                         <span class="info-value">{{ $fullName ?: '—' }}</span>
                     </div>

                     <div class="info-row">
                         <span class="info-label">Gender</span>
                         <span class="info-value">
                             {{ $gender ? \Illuminate\Support\Str::headline($gender) : '—' }}
                         </span>
                     </div>

                     <div class="info-row">
                         <span class="info-label">Date of Birth</span>
                         <span class="info-value">
                             {{ $teacher->date_of_birth ? \Illuminate\Support\Carbon::parse($teacher->date_of_birth)->format('d M Y') : '—' }}
                         </span>
                     </div>

                     <div class="info-row">
                         <span class="info-label">Email</span>
                         <span class="info-value">{{ $email ?: '—' }}</span>
                     </div>

                     <div class="info-row">
                         <span class="info-label">Phone</span>
                         <span class="info-value">{{ $phone ?: '—' }}</span>
                     </div>

                     <div class="info-row">
                         <span class="info-label">Linked Staff Member</span>
                         <span class="info-value">
                             @if ($teacher->staff)
                                 {{ trim(($teacher->staff->first_name ?? '') . ' ' . ($teacher->staff->last_name ?? '')) ?: 'Staff #' . $teacher->staff->id }}
                             @else
                                 —
                             @endif
                         </span>
                     </div>

                 </div>
             </div>

             {{-- Professional information --}}
             <div class="card">

                 <div class="card-header">
                     <h3>Professional Information</h3>
                 </div>

                 <div class="card-body">

                     <div class="info-row">
                         <span class="info-label">Department</span>
                         <span class="info-value">{{ $teacher->department ?: '—' }}</span>
                     </div>

                     <div class="info-row">
                         <span class="info-label">Employment Type</span>
                         <span class="info-value">
                             {{ $employmentType ? \Illuminate\Support\Str::headline($employmentType) : '—' }}
                         </span>
                     </div>

                     <div class="info-row">
                         <span class="info-label">Teacher Profile ID</span>
                         <span class="info-value">{{ $teacher->id }}</span>
                     </div>

                     <div class="info-row">
                         <span class="info-label">Linked User Account</span>
                         <span class="info-value">
                             {{ $teacher->user ? 'Linked' : 'Not linked' }}
                         </span>
                     </div>

                     <div class="info-row">
                         <span class="info-label">Report Cards</span>
                         <span class="info-value">{{ $teacher->reportCards->count() }}</span>
                     </div>

                 </div>
             </div>

         </div>

         {{-- Assigned classes, subjects, and students --}}
         <div class="card assigned-classes-card">
             <div class="card-header">
                 <h3>Assigned Classes</h3>
                 <p>Classes assigned to this teacher, their subjects, and enrolled students.</p>
             </div>

             <div class="card-body">
                 @forelse ($teacher->classes as $schoolClass)
                     @php
                         $classStudents = $schoolClass->students
                             ->merge($schoolClass->enrollments->pluck('student')->filter())
                             ->unique('id')
                             ->sortBy(fn($student) => $student->last_name . ' ' . $student->first_name)
                             ->values();
                     @endphp

                     <section class="assigned-class">
                         <header class="assigned-class-header">
                             <div>
                                 <h4>{{ $schoolClass->class_name }}{{ $schoolClass->section ? ' · ' . $schoolClass->section : '' }}
                                 </h4>
                                 <p>
                                     {{ $schoolClass->code }}
                                     · {{ $schoolClass->academicYear?->name ?? 'Academic year not set' }}
                                     · {{ $classStudents->count() }}
                                     {{ \Illuminate\Support\Str::plural('student', $classStudents->count()) }}
                                 </p>
                             </div>
                             <a href="{{ route('admin.classes.show', $schoolClass) }}" class="class-link">View class</a>
                         </header>

                         <div class="assigned-class-subjects">
                             <strong>Subjects</strong>
                             @forelse ($schoolClass->subjects as $subject)
                                 <span class="subject-badge">{{ $subject->name }}</span>
                             @empty
                                 <span class="muted-value">No subjects assigned</span>
                             @endforelse
                         </div>

                         @if ($classStudents->isNotEmpty())
                             <div class="class-students-wrap">
                                 <table class="class-students">
                                     <thead>
                                         <tr>
                                             <th>Student No.</th>
                                             <th>Student</th>
                                             <th>Email</th>
                                             <th>Status</th>
                                         </tr>
                                     </thead>
                                     <tbody>
                                         @foreach ($classStudents as $student)
                                             <tr>
                                                 <td>{{ $student->student_no ?: '—' }}</td>
                                                 <td>{{ $student->full_name }}</td>
                                                 <td>{{ $student->email ?: '—' }}</td>
                                                 <td>{{ $student->status?->value ?? '—' }}</td>
                                             </tr>
                                         @endforeach
                                     </tbody>
                                 </table>
                             </div>
                         @else
                             <p class="empty-records class-empty">No students are currently linked to this class.</p>
                         @endif
                     </section>
                 @empty
                     <p class="empty-records">
                         No classes are assigned to this teacher. Assign a class teacher from the class management page.
                     </p>
                 @endforelse
             </div>
         </div>

         {{-- Teacher account and security --}}
         <div class="card">

             <div class="card-header">
                 <h3>Teacher Account &amp; Security</h3>
             </div>

             <div class="card-body">

                 <div class="security-box">

                     <div class="security-status">
                         <strong>Teacher Portal Account</strong>

                         @if ($teacher->user)
                             <span
                                 class="account-status {{ $accountIsActive ? 'account-status-active' : 'account-status-inactive' }}">
                                 ● {{ $accountIsActive ? 'Account Active' : 'Account Inactive' }}
                             </span>
                         @else
                             <span class="account-status account-status-inactive">
                                 ● No linked account
                             </span>
                         @endif
                     </div>

                     <p>
                         Login email:
                         <strong>{{ $email ?: 'Not available' }}</strong>
                     </p>

                     <p>
                         Password:
                         <strong>••••••••••</strong>
                     </p>

                     <p>
                         For security reasons, the actual password is never displayed.
                         This teacher profile controller does not change the linked
                         user's password.
                     </p>

                     @if ($teacher->user)
                         <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn btn-primary">
                             Edit Teacher Profile
                         </a>
                     @endif

                 </div>

             </div>
         </div>

         {{-- Teacher records --}}
         <div class="card">

             <div class="card-header">
                 <h3>Teacher Records</h3>
             </div>

             <div class="card-body">

                 <div class="quick-links">

                     <a href="{{ route('admin.teachers.index') }}" class="quick-link">
                         All Teachers
                     </a>

                     <a href="{{ route('admin.teachers.edit', $teacher) }}" class="quick-link">
                         Edit Teacher
                     </a>

                     <a href="{{ route('admin.teachers.create') }}" class="quick-link">
                         Add Teacher
                     </a>

                     <a href="{{ route('admin.teachers.index', ['department' => $teacher->department]) }}"
                         class="quick-link">
                         Teachers in This Department
                     </a>

                 </div>

             </div>
         </div>

         {{-- Report cards --}}
         <div class="card">

             <div class="card-header">
                 <h3>Report Card Records</h3>
             </div>

             <div class="card-body">

                 @if ($teacher->reportCards->isNotEmpty())

                     <div class="report-list">
                         @foreach ($teacher->reportCards as $reportCard)
                             <div class="report-item">
                                 <strong>
                                     {{ $reportCard->title ?? ($reportCard->report_card_id ?? 'Report Card #' . $reportCard->id) }}
                                 </strong>

                                 <p>
                                     Record ID: {{ $reportCard->id }}
                                 </p>
                             </div>
                         @endforeach
                     </div>
                 @else
                     <p class="empty-records">
                         No report card records are linked to this teacher yet.
                     </p>
                 @endif

             </div>
         </div>

     </section>
 @endsection
