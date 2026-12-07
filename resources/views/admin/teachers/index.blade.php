 @extends('layouts.admin')

 @section('title', 'Teachers Index')
 <link rel="stylesheet" href="https://cloudflare.com">


 @section('content')
     <style>
         .teacher-index {
             padding: 28px 30px;
             background: #f5f7fb;
             color: #1f2937;
             min-height: 100vh;
             font-family: Arial, Helvetica, sans-serif;
         }

         .teacher-index * {
             box-sizing: border-box;
         }

         .teacher-index a {
             text-decoration: none;
             color: inherit;
         }

         .teacher-index .stats {
             display: grid;
             grid-template-columns: repeat(4, minmax(0, 1fr));
             gap: 18px;
             margin-bottom: 25px;
         }

         .teacher-index .stat-card {
             background: white;
             border: 1px solid #e5e7eb;
             border-radius: 12px;
             padding: 20px;
             display: flex;
             align-items: center;
             justify-content: space-between;
             gap: 12px;
         }

         .teacher-index .stat-card p {
             color: #6b7280;
             font-size: 13px;
             margin: 0 0 8px;
         }

         .teacher-index .stat-card h2 {
             font-size: 25px;
             margin: 0;
             color: #111827;
         }

         .teacher-index .stat-icon {
             width: 45px;
             height: 45px;
             flex-shrink: 0;
             border-radius: 10px;
             background: #eff6ff;
             color: #2563eb;
             display: flex;
             align-items: center;
             justify-content: center;
             font-size: 21px;
         }

         .teacher-index .card {
             background: white;
             border: 1px solid #e5e7eb;
             border-radius: 12px;
             overflow: hidden;
         }

         .teacher-index .toolbar {
             padding: 20px;
             border-bottom: 1px solid #e5e7eb;
             display: flex;
             justify-content: space-between;
             align-items: center;
             gap: 15px;
             flex-wrap: wrap;
         }

         .teacher-index .filters {
             display: flex;
             gap: 10px;
             flex-wrap: wrap;
             flex: 1;
         }

         .teacher-index input,
         .teacher-index select {
             height: 42px;
             border: 1px solid #d1d5db;
             border-radius: 7px;
             padding: 0 12px;
             outline: none;
             background: white;
             color: #374151;
             font-size: 13px;
             max-width: 100%;
         }

         .teacher-index input:focus,
         .teacher-index select:focus {
             border-color: #2563eb;
         }

         .teacher-index .search {
             min-width: 240px;
             flex: 1;
         }

         .teacher-index .btn {
             border: none;
             cursor: pointer;
             border-radius: 7px;
             padding: 11px 16px;
             font-size: 13px;
             font-weight: 600;
             display: inline-flex;
             align-items: center;
             justify-content: center;
             gap: 7px;
             white-space: nowrap;
         }

         .teacher-index .btn-primary {
             background: #2563eb;
             color: white;
         }

         .teacher-index .btn-primary:hover {
             background: #1d4ed8;
         }

         .teacher-index .btn-light {
             background: #f3f4f6;
             color: #374151;
         }

         .teacher-index .btn-light:hover {
             background: #e5e7eb;
         }

         .teacher-index .btn-danger {
             background: #fee2e2;
             color: #b91c1c;
         }

         .teacher-index .table-wrapper {
             overflow-x: auto;
         }

         .teacher-index table {
             width: 100%;
             border-collapse: collapse;
             min-width: 1050px;
         }

         .teacher-index th {
             background: #f9fafb;
             color: #6b7280;
             font-size: 12px;
             text-align: left;
             padding: 14px 18px;
             border-bottom: 1px solid #e5e7eb;
             text-transform: uppercase;
             white-space: nowrap;
         }

         .teacher-index th:nth-child(4),
         .teacher-index td:nth-child(8) {
             text-align: center;
         }

         .teacher-index td {
             padding: 15px 18px;
             border-bottom: 1px solid #f0f1f3;
             font-size: 13px;
             vertical-align: middle;
         }

         .teacher-index tbody tr:hover td {
             background: #fafcff;
         }

         .teacher-index .teacher {
             display: flex;
             align-items: center;
             gap: 10px;
             min-width: 190px;
         }

         .teacher-index .teacher-avatar {
             width: 40px;
             height: 40px;
             flex-shrink: 0;
             border-radius: 50%;
             background: #ede9fe;
             color: #6d28d9;
             display: flex;
             align-items: center;
             justify-content: center;
             font-weight: bold;
             overflow: hidden;
         }

         .teacher-index .teacher-avatar img {
             width: 100%;
             height: 100%;
             object-fit: cover;
         }

         .teacher-index .teacher-name {
             font-weight: 600;
             color: #111827;
         }

         .teacher-index .teacher-email {
             color: #6b7280;
             font-size: 11px;
             margin-top: 3px;
             overflow-wrap: anywhere;
         }

         .teacher-index .badge {
             display: inline-block;
             padding: 5px 9px;
             border-radius: 20px;
             font-size: 11px;
             font-weight: 600;
             white-space: nowrap;
         }

         .teacher-index .status-active {
             background: #dcfce7;
             color: #15803d;
         }

         .teacher-index .status-inactive {
             background: #f3f4f6;
             color: #6b7280;
         }

         .teacher-index .status-suspended {
             background: #fee2e2;
             color: #b91c1c;
         }

         .teacher-index .status-default {
             background: #dbeafe;
             color: #1d4ed8;
         }

         .teacher-index .actions {
             display: flex;
             gap: 6px;
             align-items: center;
         }

         .teacher-index .action-btn {
             width: 34px;
             height: 34px;
             padding: 0;
         }

         .teacher-index .empty {
             padding: 50px;
             text-align: center;
             color: #6b7280;
         }

         .teacher-index .alert {
             padding: 13px 16px;
             margin-bottom: 18px;
             border-radius: 8px;
             font-size: 14px;
         }

         .teacher-index .alert-success {
             background: #dcfce7;
             color: #166534;
         }

         .teacher-index .alert-error {
             background: #fee2e2;
             color: #991b1b;
         }

         .teacher-index .pagination {
             padding: 18px 20px;
         }

         .teacher-index .pagination nav p {
             font-size: 12px;
             color: #6b7280;
         }

         .teacher-index .filter-actions {
             display: flex;
             gap: 8px;
             flex-wrap: wrap;
         }

         @media (max-width: 1000px) {
             .teacher-index .stats {
                 grid-template-columns: repeat(2, minmax(0, 1fr));
             }
         }

         @media (max-width: 750px) {
             .teacher-index {
                 padding: 20px 15px;
             }

             .teacher-index .toolbar {
                 align-items: stretch;
             }

             .teacher-index .filters {
                 flex-direction: column;
                 min-width: 100%;
             }

             .teacher-index .filters input,
             .teacher-index .filters select {
                 width: 100%;
             }

             .teacher-index .search {
                 min-width: 0;
             }

             .teacher-index .filter-actions {
                 display: flex;
             }

             .teacher-index .add-teacher {
                 align-self: flex-start;
             }
         }

         @media (max-width: 500px) {
             .teacher-index .stats {
                 grid-template-columns: 1fr;
             }

             .teacher-index .stat-card {
                 padding: 16px;
             }
         }
     </style>

     <div class="teacher-index">

         {{-- Success and error messages --}}
         @if (session('success'))
             <div class="alert alert-success">
                 {{ session('success') }}
             </div>
         @endif

         @if (session('error'))
             <div class="alert alert-error">
                 {{ session('error') }}
             </div>
         @endif

         {{-- Statistics --}}
         <div class="stats">

             <div class="stat-card">
                 <div>
                     <p>Total Teachers</p>
                     <h2>{{ $teachers->total() }}</h2>
                 </div>
                 <i class="fa-solid fa-users"></i>

             </div>

             <div class="stat-card">
                 <div>
                     <p>Active Teachers</p>
                     <h2>{{ \App\Models\Teacher::query()->where('status', \App\Enums\UserStatus::cases()[0]->value)->count() }}
                     </h2>
                 </div>
                 <i class="fa-solid fa-square-check"></i>

             </div>

             <div class="stat-card">
                 <div>
                     <p>Male Teachers</p>
                     <h2>{{ \App\Models\Teacher::query()->where('gender', 'male')->count() }}</h2>
                 </div>
                 <i class="fa-solid fa-mars"></i>

             </div>

             <div class="stat-card">
                 <div>
                     <p>Female Teachers</p>
                     <h2>{{ \App\Models\Teacher::query()->where('gender', 'female')->count() }}</h2>
                 </div>
                 <i class="fa-solid fa-venus"></i>

             </div>

         </div>

         {{-- Teachers table --}}
         <div class="card">

             <div class="toolbar">

                 <form action="{{ route('admin.teachers.index') }}" method="GET" class="filters">

                     <input type="search" name="search" class="search" placeholder="Search name, ID or email..."
                         value="{{ request('search') }}" aria-label="Search teachers">

                     <select name="department" aria-label="Filter by department">
                         <option value="">All Departments</option>

                         @foreach ($departments as $department)
                             <option value="{{ $department }}" @selected(request('department') === $department)>
                                 {{ $department }}
                             </option>
                         @endforeach
                     </select>

                     <select name="status" aria-label="Filter by status">
                         <option value="">All Statuses</option>

                         @foreach ($statuses as $status)
                             <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                                 {{ $status->label() }}
                             </option>
                         @endforeach
                     </select>

                     <select name="employment_type" aria-label="Filter by employment type">
                         <option value="">All Employment Types</option>

                         @foreach ($employmentTypes as $employmentType)
                             <option value="{{ $employmentType->value }}" @selected(request('employment_type') === $employmentType->value)>
                                 {{ $employmentType->label() }}
                             </option>
                         @endforeach
                     </select>

                     <div class="filter-actions">
                         <button type="submit" class="btn btn-primary">
                             Search / Filter
                         </button>

                         <a href="{{ route('admin.teachers.index') }}" class="btn btn-light">
                             Clear
                         </a>
                     </div>

                 </form>

                 <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary add-teacher">
                     + Add Teacher
                 </a>

             </div>

             <div class="table-wrapper">

                 <table>
                     <thead>
                         <tr>

                             <th>Teacher</th>
                             <th>Teacher Number</th>
                             <th>Email</th>
                             <th>Department</th>
                             <th>Gender</th>
                             <th>Employment</th>
                             <th>Report Cards</th>
                             <th>Status</th>
                             <th>Actions</th>
                         </tr>
                     </thead>

                     <tbody>

                         @forelse($teachers as $teacher)
                             @php
                                 $firstName = $teacher->first_name ?? ($teacher->user?->first_name ?? '');

                                 $lastName = $teacher->last_name ?? ($teacher->user?->last_name ?? '');

                                 $email = $teacher->user?->email ?? ($teacher->email ?? '');

                                 $initials = mb_strtoupper(mb_substr($firstName, 0, 1) . mb_substr($lastName, 0, 1));

                                 $statusValue =
                                     $teacher->status instanceof \BackedEnum
                                         ? $teacher->status->value
                                         : (string) $teacher->status;

                                 $statusClass = match (mb_strtolower($statusValue)) {
                                     'active' => 'status-active',
                                     'inactive' => 'status-inactive',
                                     'suspended' => 'status-suspended',
                                     default => 'status-default',
                                 };

                                 $employmentValue =
                                     $teacher->employment_type instanceof \BackedEnum
                                         ? $teacher->employment_type->value
                                         : (string) $teacher->employment_type;

                                 $genderValue =
                                     $teacher->gender instanceof \BackedEnum
                                         ? $teacher->gender->value
                                         : (string) $teacher->gender;
                             @endphp

                             <tr>
                                 <td>
                                     <div class="teacher">

                                         <div class="teacher-avatar">
                                             @if ($teacher->photo)
                                                 <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($teacher->photo) }}"
                                                     alt="{{ $firstName }} {{ $lastName }}">
                                             @else
                                                 {{ $initials ?: '?' }}
                                             @endif
                                         </div>

                                         <div>
                                             <div class="teacher-name">
                                                 {{ trim($firstName . ' ' . $lastName) ?: 'Name not provided' }}
                                             </div>

                                             <div class="teacher-email">
                                                 Teacher profile
                                             </div>
                                         </div>

                                     </div>
                                 </td>

                                 <td>{{ $teacher->employment_number }}</td>

                                 <td>{{ $email ?: '—' }}</td>

                                 <td>{{ $teacher->department ?: '—' }}</td>

                                 <td>{{ $genderValue ? \Illuminate\Support\Str::headline($genderValue) : '—' }}</td>

                                 <td>
                                     {{ $employmentValue ? \Illuminate\Support\Str::headline($employmentValue) : '—' }}
                                 </td>

                                 <td>{{ $teacher->report_cards_count }}</td>

                                 <td>
                                     <span class="badge {{ $statusClass }}">
                                         {{ \Illuminate\Support\Str::headline($statusValue) }}
                                     </span>
                                 </td>

                                 <td>
                                     <div class="actions">

                                         <a href="{{ route('admin.teachers.show', $teacher) }}"
                                             class="btn btn-light action-btn" title="View teacher"
                                             aria-label="View teacher">
                                             <i class="fa-solid fa-eye"></i>

                                         </a>

                                         <a href="{{ route('admin.teachers.edit', $teacher) }}"
                                             class="btn btn-light action-btn" title="Edit teacher"
                                             aria-label="Edit teacher">
                                             <i class="fa-solid fa-pen"></i>

                                         </a>

                                         <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST"
                                             onsubmit="return confirm('Are you sure you want to delete this teacher profile?');">
                                             @csrf
                                             @method('DELETE')

                                             <button type="submit" class="btn btn-danger action-btn" title="Delete teacher"
                                                 aria-label="Delete teacher">
                                                 <i class="fa-solid fa-trash"></i>

                                             </button>
                                         </form>

                                     </div>
                                 </td>
                             </tr>

                         @empty
                             <tr>
                                 <td colspan="9" class="empty">
                                     No teachers found. Add a teacher or change your search filters.
                                 </td>
                             </tr>
                         @endforelse

                     </tbody>
                 </table>

             </div>

             <div class="pagination">
                 {{ $teachers->links() }}
             </div>

         </div>

     </div>
 @endsection
