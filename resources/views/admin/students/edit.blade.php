 @extends('layouts.admin')

 @section('title', 'Edit Student')

 @section('content')
     <style>
         .student-page {
             max-width: 1200px;
             padding: 28px 30px;
             color: #1f2937;
         }

         .breadcrumb {
             margin-bottom: 22px;
             color: #6b7280;
             font-size: 13px;
         }

         .breadcrumb a {
             color: #2563eb;
             text-decoration: none;
         }

         .page-heading {
             display: flex;
             justify-content: space-between;
             align-items: center;
             gap: 15px;
             margin-bottom: 24px;
             flex-wrap: wrap;
         }

         .page-heading h1 {
             font-size: 25px;
             margin: 0 0 6px;
         }

         .page-heading p {
             color: #6b7280;
             font-size: 13px;
             margin: 0;
         }

         .card {
             background: #fff;
             border: 1px solid #e5e7eb;
             border-radius: 12px;
             margin-bottom: 20px;
             overflow: hidden;
         }

         .card-header {
             padding: 20px;
             border-bottom: 1px solid #e5e7eb;
         }

         .card-header h2 {
             font-size: 17px;
             margin: 0;
         }

         .card-header p {
             color: #6b7280;
             font-size: 12px;
             margin: 6px 0 0;
         }

         .card-body {
             padding: 22px;
         }

         .form-grid {
             display: grid;
             grid-template-columns: repeat(3, minmax(0, 1fr));
             gap: 18px;
         }

         .form-group {
             display: flex;
             flex-direction: column;
             min-width: 0;
         }

         .full {
             grid-column: 1 / -1;
         }

         .form-group label {
             font-size: 12px;
             font-weight: 600;
             margin-bottom: 7px;
             color: #374151;
         }

         .form-group input,
         .form-group select,
         .form-group textarea {
             width: 100%;
             min-width: 0;
             border: 1px solid #d1d5db;
             border-radius: 7px;
             padding: 11px 12px;
             outline: none;
             background: #fff;
             color: #1f2937;
             font: inherit;
             font-size: 13px;
         }

         .form-group input,
         .form-group select {
             height: 43px;
         }

         .form-group textarea {
             min-height: 100px;
             resize: vertical;
         }

         .form-group input:focus,
         .form-group select:focus,
         .form-group textarea:focus {
             border-color: #2563eb;
             box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
         }

         .form-group input[readonly] {
             background: #f3f4f6;
         }

         .help {
             font-size: 11px;
             color: #6b7280;
             margin-top: 6px;
         }

         .error {
             font-size: 12px;
             color: #dc2626;
             margin-top: 6px;
         }

         .alert {
             padding: 13px 15px;
             border-radius: 8px;
             margin-bottom: 18px;
             font-size: 13px;
         }

         .alert-success {
             background: #ecfdf5;
             border: 1px solid #a7f3d0;
             color: #065f46;
         }

         .alert-error {
             background: #fef2f2;
             border: 1px solid #fecaca;
             color: #991b1b;
         }

         .info-note {
             background: #eff6ff;
             border: 1px solid #bfdbfe;
             color: #1e40af;
             padding: 13px;
             border-radius: 8px;
             font-size: 12px;
             margin-bottom: 20px;
             line-height: 1.6;
         }

         .form-footer {
             display: flex;
             justify-content: flex-end;
             align-items: center;
             gap: 10px;
             padding: 20px;
             border-top: 1px solid #e5e7eb;
             flex-wrap: wrap;
         }

         .btn {
             display: inline-flex;
             justify-content: center;
             align-items: center;
             padding: 11px 18px;
             border: none;
             border-radius: 7px;
             cursor: pointer;
             font-size: 13px;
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

         .btn-light {
             background: #f3f4f6;
             color: #374151;
         }

         .btn-light:hover {
             background: #e5e7eb;
         }

         .photo-preview {
             display: flex;
             align-items: center;
             gap: 14px;
             margin-bottom: 14px;
         }

         .photo-preview img {
             width: 70px;
             height: 70px;
             border-radius: 50%;
             object-fit: cover;
             border: 1px solid #e5e7eb;
         }

         @media (max-width: 900px) {
             .form-grid {
                 grid-template-columns: repeat(2, minmax(0, 1fr));
             }
         }

         @media (max-width: 700px) {
             .student-page {
                 padding: 20px 15px;
             }

             .form-grid {
                 grid-template-columns: 1fr;
             }

             .full {
                 grid-column: auto;
             }

             .card-body {
                 padding: 17px;
             }

             .card-header {
                 padding: 17px;
             }
         }
     </style>

     <main class="student-page">

         <div class="breadcrumb">
             <a href="{{ route('admin.students.index') }}">Students</a>
             &nbsp;/&nbsp; Edit Student
         </div>

         <div class="page-heading">
             <div>
                 <h1>Edit Student</h1>
                 <p>Update the student's personal and academic information.</p>
             </div>

             <a href="{{ route('admin.students.show', $student) }}" class="btn btn-light">
                 Cancel
             </a>
         </div>

         @if (session('success'))
             <div class="alert alert-success">
                 {{ session('success') }}
             </div>
         @endif

         @if ($errors->any())
             <div class="alert alert-error">
                 <strong>Please correct the following errors:</strong>
                 <ul style="margin: 8px 0 0 18px;">
                     @foreach ($errors->all() as $error)
                         <li>{{ $error }}</li>
                     @endforeach
                 </ul>
             </div>
         @endif

         <form action="{{ route('admin.students.update', $student) }}" method="POST" enctype="multipart/form-data">
             @csrf
             @method('PUT')

             {{-- STUDENT IDENTIFICATION --}}
             <div class="card">
                 <div class="card-header">
                     <h2>Student Identification</h2>
                     <p>These details identify the student's record.</p>
                 </div>

                 <div class="card-body">
                     <div class="form-grid">

                         <div class="form-group">
                             <label for="student_no">Student Number</label>
                             <input id="student_no" type="text" value="{{ $student->student_no }}">
                             <span class="help">Automatically generated and cannot be changed.</span>
                         </div>

                         <div class="form-group">
                             <label for="admission_number">Admission Number</label>
                             <input id="admission_number" type="text"
                                 value="{{ $student->admission?->admission_number ?? 'No linked admission' }}" readonly>
                         </div>

                         <div class="form-group">
                             <label for="user_id">Student Portal Account</label>
                             <select id="user_id" name="user_id">
                                 <option value="">No linked account</option>
                                 @foreach ($users as $user)
                                     <option value="{{ $user->id }}" @selected((string) old('user_id', $student->user_id) === (string) $user->id)>
                                         {{ trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: $user->name ?? $user->email }}
                                         — {{ $user->email }}
                                     </option>
                                 @endforeach
                             </select>
                             @error('user_id')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                             <span class="help">Select an existing student account, if applicable.</span>
                         </div>

                     </div>
                 </div>
             </div>

             {{-- STUDENT INFORMATION --}}
             <div class="card">
                 <div class="card-header">
                     <h2>Student Information</h2>
                     <p>Update the student's personal details.</p>
                 </div>

                 <div class="card-body">
                     <div class="form-grid">

                         <div class="form-group">
                             <label for="first_name">First Name *</label>
                             <input id="first_name" type="text" name="first_name"
                                 value="{{ old('first_name', $student->first_name) }}" required>
                             @error('first_name')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>

                         <div class="form-group">
                             <label for="last_name">Last Name *</label>
                             <input id="last_name" type="text" name="last_name"
                                 value="{{ old('last_name', $student->last_name) }}" required>
                             @error('last_name')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>

                         <div class="form-group">
                             <label for="gender">Gender *</label>
                             <select id="gender" name="gender" required>
                                 <option value="">Select gender</option>
                                 @foreach ($genders as $gender)
                                     @php
                                         $genderValue = $gender instanceof \BackedEnum ? $gender->value : $gender->name;
                                         $genderLabel = method_exists($gender, 'label')
                                             ? $gender->label()
                                             : ucfirst(str_replace('_', ' ', $genderValue));
                                     @endphp
                                     <option value="{{ $genderValue }}" @selected((string) old('gender', $student->gender instanceof \BackedEnum ? $student->gender->value : $student->gender) === (string) $genderValue)>
                                         {{ $genderLabel }}
                                     </option>
                                 @endforeach
                             </select>
                             @error('gender')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>

                         <div class="form-group">
                             <label for="date_of_birth">Date of Birth</label>
                             <input id="date_of_birth" type="date" name="date_of_birth"
                                 value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}">
                             @error('date_of_birth')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>

                         <div class="form-group">
                             <label for="place_of_birth">Place of Birth</label>
                             <input id="place_of_birth" type="text" name="place_of_birth" maxlength="150"
                                 value="{{ old('place_of_birth', $student->place_of_birth) }}">
                             @error('place_of_birth')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>

                         <div class="form-group">
                             <label for="email">Email</label>
                             <input id="email" type="email" name="email"
                                 value="{{ old('email', $student->email) }}">
                             @error('email')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>

                         <div class="form-group">
                             <label for="phone_number">Phone Number</label>
                             <input id="phone_number" type="tel" name="phone_number"
                                 value="{{ old('phone_number', $student->phone_number) }}">
                             @error('phone_number')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>

                         <div class="form-group">
                             <label for="photo">Student Photo</label>

                             @if ($student->photo)
                                 <div class="photo-preview">
                                     <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($student->photo) }}"
                                         alt="Current student photo">
                                     <span class="help">Current photo</span>
                                 </div>
                             @endif

                             <input id="photo" type="file" name="photo" accept="image/*">
                             <span class="help">Choose a new image only if you want to replace the current photo.</span>
                             @error('photo')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>

                     </div>
                 </div>
             </div>

             {{-- ACADEMIC INFORMATION --}}
             <div class="card">
                 <div class="card-header">
                     <h2>Academic Information</h2>
                     <p>Set the student's academic year, class, and current status.</p>
                 </div>

                 <div class="card-body">
                     <div class="form-grid">

                         <div class="form-group">
                             <label for="academic_year_id">Academic Year *</label>
                             <select id="academic_year_id" name="academic_year_id" required>
                                 <option value="">Select academic year</option>
                                 @foreach ($academicYears as $academicYear)
                                     <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id', $student->academic_year_id) === (string) $academicYear->id)>
                                         {{ $academicYear->year_name ?? ($academicYear->name ?? ($academicYear->academic_year ?? 'Academic Year #' . $academicYear->id)) }}
                                     </option>
                                 @endforeach
                             </select>
                             @error('academic_year_id')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>

                         <div class="form-group">
                             <label for="school_class_id">Class *</label>
                             <select id="school_class_id" name="school_class_id" required>
                                 <option value="">Select class</option>
                                 @foreach ($schoolClasses as $schoolClass)
                                     <option value="{{ $schoolClass->id }}" @selected((string) old('school_class_id', $student->school_class_id) === (string) $schoolClass->id)>
                                         {{ $schoolClass->class_name }}
                                     </option>
                                 @endforeach
                             </select>
                             @error('school_class_id')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>

                         <div class="form-group">
                             <label for="status">Student Status *</label>
                             <select id="status" name="status" required>
                                 @foreach ($statuses as $status)
                                     @php
                                         $statusValue = $status instanceof \BackedEnum ? $status->value : $status->name;
                                         $statusLabel = method_exists($status, 'label')
                                             ? $status->label()
                                             : ucfirst(str_replace('_', ' ', $statusValue));
                                         $currentStatus = old(
                                             'status',
                                             $student->status instanceof \BackedEnum
                                                 ? $student->status->value
                                                 : $student->status,
                                         );
                                     @endphp
                                     <option value="{{ $statusValue }}" @selected((string) $currentStatus === (string) $statusValue)>
                                         {{ $statusLabel }}
                                     </option>
                                 @endforeach
                             </select>
                             @error('status')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>

                     </div>
                 </div>
             </div>

             {{-- PARENT / GUARDIAN --}}
             <div class="card">
                 <div class="card-header">
                     <h2>Parent / Guardian</h2>
                     <p>Link this student to an existing parent or guardian record.</p>
                 </div>

                 <div class="card-body">
                     <div class="form-grid">

                         <div class="form-group">
                             <label for="parent_guardian_id">Parent / Guardian</label>
                             <select id="parent_guardian_id" name="parent_guardian_id">
                                 <option value="">No parent/guardian selected</option>
                                 @foreach ($parentGuardians as $parentGuardian)
                                     <option value="{{ $parentGuardian->id }}" @selected((string) old('parent_guardian_id', $student->parent_guardian_id) === (string) $parentGuardian->id)>
                                         {{ trim(($parentGuardian->first_name ?? '') . ' ' . ($parentGuardian->last_name ?? '')) ?: $parentGuardian->name ?? 'Parent #' . $parentGuardian->id }}
                                     </option>
                                 @endforeach
                             </select>
                             @error('parent_guardian_id')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>

                     </div>
                 </div>

                 <div class="form-footer">
                     <a href="{{ route('admin.students.show', $student) }}" class="btn btn-light">
                         Cancel
                     </a>

                     <button type="submit" class="btn btn-primary">
                         Save Changes
                     </button>
                 </div>
             </div>

         </form>
     </main>
 @endsection
