 @extends('layouts.admin')

 @section('title', 'Attendance Details')


 <style>
     .attendance-show {
         color: #1f2937;
         padding: 25px;
     }

     .attendance-show * {
         box-sizing: border-box;
     }

     .attendance-show .page-header {
         display: flex;
         justify-content: space-between;
         align-items: center;
         gap: 15px;
         margin-bottom: 25px;
     }

     .attendance-show .page-header h1 {
         font-size: 25px;
         margin: 0 0 7px;
     }

     .attendance-show .page-header p,
     .attendance-show .muted {
         color: #6b7280;
         font-size: 14px;
     }

     .attendance-show .buttons {
         display: flex;
         flex-wrap: wrap;
         gap: 8px;
     }

     .attendance-show .btn {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         border: none;
         padding: 11px 16px;
         border-radius: 7px;
         cursor: pointer;
         font-weight: 600;
         font-size: 13px;
         text-decoration: none;
     }

     .attendance-show .btn-primary {
         background: #4f46e5;
         color: white;
     }

     .attendance-show .btn-secondary {
         background: #e5e7eb;
         color: #374151;
     }

     .attendance-show .btn-danger {
         background: #fee2e2;
         color: #991b1b;
     }

     .attendance-show .student-card,
     .attendance-show .stat-card,
     .attendance-show .card {
         background: white;
         border: 1px solid #e5e7eb;
         border-radius: 10px;
         margin-bottom: 20px;
     }

     .attendance-show .student-card {
         padding: 24px;
         display: flex;
         align-items: center;
         gap: 20px;
     }

     .attendance-show .student-avatar {
         width: 70px;
         height: 70px;
         flex-shrink: 0;
         border-radius: 50%;
         background: #eef2ff;
         color: #4f46e5;
         display: flex;
         align-items: center;
         justify-content: center;
         font-size: 24px;
         font-weight: bold;
     }

     .attendance-show .student-info h2 {
         font-size: 21px;
         margin: 0 0 8px;
     }

     .attendance-show .student-info p {
         color: #6b7280;
         font-size: 13px;
         margin: 5px 0;
     }

     .attendance-show .stats {
         display: grid;
         grid-template-columns: repeat(4, minmax(0, 1fr));
         gap: 16px;
         margin-bottom: 20px;
     }

     .attendance-show .stat-card {
         padding: 20px;
         margin-bottom: 0;
     }

     .attendance-show .stat-label {
         color: #6b7280;
         font-size: 13px;
     }

     .attendance-show .stat-card h2 {
         font-size: 27px;
         margin: 10px 0 0;
     }

     .attendance-show .present-text {
         color: #059669;
     }

     .attendance-show .absent-text {
         color: #dc2626;
     }

     .attendance-show .late-text {
         color: #d97706;
     }

     .attendance-show .card {
         overflow: hidden;
     }

     .attendance-show .card-header {
         padding: 18px 20px;
         border-bottom: 1px solid #e5e7eb;
         display: flex;
         justify-content: space-between;
         align-items: center;
         gap: 12px;
     }

     .attendance-show .card-header h3 {
         font-size: 17px;
         margin: 0;
     }

     .attendance-show .card-body {
         padding: 22px;
     }

     .attendance-show .progress-info {
         display: flex;
         justify-content: space-between;
         gap: 12px;
         margin-bottom: 9px;
         font-size: 13px;
     }

     .attendance-show .progress {
         height: 10px;
         background: #e5e7eb;
         border-radius: 10px;
         overflow: hidden;
     }

     .attendance-show .progress-bar {
         height: 100%;
         background: #059669;
         border-radius: 10px;
         transition: width .3s ease;
     }

     .attendance-show .table-container {
         overflow-x: auto;
     }

     .attendance-show table {
         width: 100%;
         border-collapse: collapse;
     }

     .attendance-show th,
     .attendance-show td {
         padding: 14px 18px;
         text-align: left;
         border-bottom: 1px solid #e5e7eb;
         font-size: 13px;
         white-space: nowrap;
     }

     .attendance-show th {
         background: #f9fafb;
         color: #6b7280;
         font-size: 11px;
         text-transform: uppercase;
     }

     .attendance-show .badge {
         display: inline-block;
         padding: 5px 10px;
         border-radius: 20px;
         font-size: 11px;
         font-weight: bold;
     }

     .attendance-show .badge-present {
         background: #dcfce7;
         color: #166534;
     }

     .attendance-show .badge-absent {
         background: #fee2e2;
         color: #991b1b;
     }

     .attendance-show .badge-late {
         background: #fef3c7;
         color: #92400e;
     }

     .attendance-show .badge-excused {
         background: #e0e7ff;
         color: #3730a3;
     }

     .attendance-show .empty-state {
         text-align: center;
         padding: 35px 15px;
         color: #6b7280;
     }

     .attendance-show .session-details {
         display: grid;
         grid-template-columns: repeat(3, minmax(0, 1fr));
         gap: 18px;
     }

     .attendance-show .detail-item span {
         display: block;
         color: #6b7280;
         font-size: 12px;
         margin-bottom: 6px;
     }

     .attendance-show .detail-item strong {
         font-size: 14px;
         overflow-wrap: anywhere;
     }

     @media (max-width: 1000px) {
         .attendance-show .stats {
             grid-template-columns: repeat(2, minmax(0, 1fr));
         }

         .attendance-show .session-details {
             grid-template-columns: repeat(2, minmax(0, 1fr));
         }
     }

     @media (max-width: 700px) {
         .attendance-show {
             padding: 15px;
         }

         .attendance-show .page-header {
             flex-direction: column;
             align-items: flex-start;
         }

         .attendance-show .student-card {
             align-items: flex-start;
         }

         .attendance-show .stats,
         .attendance-show .session-details {
             grid-template-columns: 1fr;
         }

         .attendance-show .card-header {
             align-items: flex-start;
             flex-direction: column;
         }
     }

     @media (max-width: 420px) {
         .attendance-show .student-card {
             flex-direction: column;
         }

         .attendance-show .buttons {
             width: 100%;
         }

         .attendance-show .btn {
             flex: 1;
         }
     }
 </style>


 @section('content')
     @php
         $records = $attendance->records ?? collect();

         // Safely convert enum or string statuses into lowercase strings.
         $getStatus = static function ($record): string {
             $status = $record->status;

             if ($status instanceof \App\Enums\AttendanceRecordStatus) {
                 return strtolower($status->value);
             }

             return strtolower((string) $status);
         };

         $presentCount = $records->filter(fn($record) => $getStatus($record) === 'present')->count();

         $absentCount = $records->filter(fn($record) => $getStatus($record) === 'absent')->count();

         $lateCount = $records->filter(fn($record) => $getStatus($record) === 'late')->count();

         $excusedCount = $records->filter(fn($record) => $getStatus($record) === 'excused')->count();

         $totalRecords = $records->count();

         $attendanceRate = $totalRecords > 0 ? round((($presentCount + $lateCount) / $totalRecords) * 100, 1) : 0;

         $className = $attendance->schoolClass?->class_name ?? 'Not assigned';

         // Support either a subject relationship or a subject-name string.
         $subjectName =
             $attendance->subject instanceof \App\Models\Subject
                 ? $attendance->subject->name ??
                     ($attendance->subject->subject_name ?? 'Subject #' . $attendance->subject->id)
                 : ($attendance->subject ?:
                 ($attendance->subject_id
                     ? 'Subject #' . $attendance->subject_id
                     : 'General Attendance'));

         $academicYearName = $attendance->academicYear
             ? $attendance->academicYear->name ??
                 ($attendance->academicYear->academic_year ??
                     ($attendance->academicYear->year ?? 'Academic Year #' . $attendance->academicYear->id))
             : 'Not assigned';
     @endphp


     <main class="attendance-show">

         <div class="page-header">
             <div>
                 <h1>Attendance Details</h1>
                 <p>View attendance session information and student records.</p>
             </div>

             <div class="buttons">
                 <a href="{{ route('admin.attendances.edit', $attendance) }}" class="btn btn-primary">
                     ✏ Edit Session
                 </a>

                 <a href="{{ route('admin.attendances.index') }}" class="btn btn-secondary">
                     Back
                 </a>
             </div>
         </div>

         {{-- Attendance session information --}}
         <div class="card">
             <div class="card-header">
                 <h3>Session Information</h3>
                 <span class="muted">Session #{{ $attendance->id }}</span>
             </div>

             <div class="card-body">
                 <div class="session-details">
                     <div class="detail-item">
                         <span>Attendance Date</span>
                         <strong>
                             {{ $attendance->attendance_date
                                 ? \Illuminate\Support\Carbon::parse($attendance->attendance_date)->format('d M Y')
                                 : 'Not set' }}
                         </strong>
                     </div>

                     <div class="detail-item">
                         <span>Academic Year</span>
                         <strong>{{ $academicYearName }}</strong>
                     </div>

                     <div class="detail-item">
                         <span>Class</span>
                         <strong>{{ $className }}</strong>
                     </div>

                     <div class="detail-item">
                         <span>Subject</span>
                         <strong>{{ $subjectName }}</strong>
                     </div>

                     <div class="detail-item">
                         <span>Records Created</span>
                         <strong>
                             {{ $attendance->created_at ? $attendance->created_at->format('d M Y, h:i A') : 'Not available' }}
                         </strong>
                     </div>

                     <div class="detail-item">
                         <span>Last Updated</span>
                         <strong>
                             {{ $attendance->updated_at ? $attendance->updated_at->format('d M Y, h:i A') : 'Not available' }}
                         </strong>
                     </div>
                 </div>
             </div>
         </div>

         {{-- Statistics based on actual attendance records --}}
         <div class="stats">
             <div class="stat-card">
                 <span class="stat-label">Present</span>
                 <h2 class="present-text">{{ $presentCount }}</h2>
             </div>

             <div class="stat-card">
                 <span class="stat-label">Absent</span>
                 <h2 class="absent-text">{{ $absentCount }}</h2>
             </div>

             <div class="stat-card">
                 <span class="stat-label">Late</span>
                 <h2 class="late-text">{{ $lateCount }}</h2>
             </div>

             <div class="stat-card">
                 <span class="stat-label">Attendance Rate</span>
                 <h2>{{ $attendanceRate }}%</h2>
             </div>
         </div>

         {{-- Progress --}}
         <div class="card">
             <div class="card-header">
                 <h3>Attendance Progress</h3>
             </div>

             <div class="card-body">
                 <div class="progress-info">
                     <span>Present and late records</span>
                     <strong>{{ $attendanceRate }}%</strong>
                 </div>

                 <div class="progress" role="progressbar" aria-label="Attendance rate"
                     aria-valuenow="{{ $attendanceRate }}" aria-valuemin="0" aria-valuemax="100">
                     <div class="progress-bar" style="width: {{ min(100, $attendanceRate) }}%">
                     </div>
                 </div>

                 <p class="muted" style="margin-top: 12px;">
                     Total records: {{ $totalRecords }}
                     · Excused: {{ $excusedCount }}
                 </p>
             </div>
         </div>

         {{-- Attendance history --}}
         <div class="card">
             <div class="card-header">
                 <div>
                     <h3>Student Attendance Records</h3>
                     <p class="muted" style="margin-top: 5px;">
                         Students recorded for this attendance session.
                     </p>
                 </div>

                 <select id="statusFilter" aria-label="Filter attendance by status"
                     style="padding: 10px; border: 1px solid #d1d5db; border-radius: 7px;">
                     <option value="all">All statuses</option>
                     <option value="present">Present</option>
                     <option value="absent">Absent</option>
                     <option value="late">Late</option>
                     <option value="excused">Excused</option>
                 </select>
             </div>

             <div class="table-container">
                 <table>
                     <thead>
                         <tr>
                             <th>Student</th>
                             <th>Student ID</th>
                             <th>Class</th>
                             <th>Status</th>
                             <th>Remarks</th>
                         </tr>
                     </thead>

                     <tbody id="attendanceRecordsTable">
                         @forelse ($records as $record)
                             @php
                                 $student = $record->student;

                                 $firstName = $student?->first_name ?? '';
                                 $lastName = $student?->last_name ?? '';

                                 $studentName = trim($firstName . ' ' . $lastName);

                                 if ($studentName === '') {
                                     $studentName = $student?->name ?? 'Student #' . $record->student_id;
                                 }

                                 $studentIdentifier =
                                     $student?->admission_no ??
                                     ($student?->student_id ?? ($student?->id ?? $record->student_id));

                                 // Safely handle the AttendanceRecordStatus enum.
                                 $recordStatus = $record->status;

                                 $status = strtolower(
                                     $recordStatus instanceof \App\Enums\AttendanceRecordStatus
                                         ? $recordStatus->value
                                         : (string) $recordStatus,
                                 );

                                 $statusLabels = [
                                     'present' => 'Present',
                                     'absent' => 'Absent',
                                     'late' => 'Late',
                                     'excused' => 'Excused',
                                 ];

                                 $statusLabel = $statusLabels[$status] ?? ucfirst($status);

                                 $statusClass = match ($status) {
                                     'present' => 'badge-present',
                                     'absent' => 'badge-absent',
                                     'late' => 'badge-late',
                                     'excused' => 'badge-excused',
                                     default => '',
                                 };
                             @endphp
                             <tr data-status="{{ $status }}">
                                 <td>{{ $studentName }}</td>
                                 <td>{{ $studentIdentifier }}</td>
                                 <td>{{ $className }}</td>
                                 <td>
                                     <span class="badge {{ $statusClass }}">
                                         {{ $statusLabel }}
                                     </span>
                                 </td>
                                 <td>{{ $record->remarks ?: '—' }}</td>
                             </tr>
                         @empty
                             <tr>
                                 <td colspan="5" class="empty-state">
                                     No student attendance records have been saved
                                     for this session yet.
                                 </td>
                             </tr>
                         @endforelse
                     </tbody>
                 </table>
             </div>
         </div>

     </main>

     <script>
         document.addEventListener('DOMContentLoaded', function() {
             const statusFilter = document.getElementById('statusFilter');
             const table = document.getElementById('attendanceRecordsTable');

             if (!statusFilter || !table) {
                 return;
             }

             statusFilter.addEventListener('change', function() {
                 const selectedStatus = this.value;

                 table.querySelectorAll('tr[data-status]').forEach(function(row) {
                     row.style.display =
                         selectedStatus === 'all' ||
                         row.dataset.status === selectedStatus ?
                         '' :
                         'none';
                 });
             });
         });
     </script>
 @endsection
