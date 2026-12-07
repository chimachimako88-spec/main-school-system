 @extends('layouts.admin')

 @section('title', 'Edit Class')


 <style>
     .class-edit {
         --primary: #2563eb;
         --primary-dark: #1d4ed8;
         --text: #1f2937;
         --muted: #6b7280;
         --border: #e5e7eb;
         --danger: #dc2626;
         color: var(--text);
         padding: 30px;
         max-width: 1250px;
     }

     .class-edit * {
         box-sizing: border-box;
     }

     .class-edit .page-header {
         display: flex;
         justify-content: space-between;
         align-items: center;
         gap: 15px;
         margin-bottom: 25px;
     }

     .class-edit .page-header h1 {
         font-size: 27px;
         margin: 0 0 6px;
     }

     .class-edit .page-header p {
         color: var(--muted);
         font-size: 14px;
         margin: 0;
     }

     .class-edit .card {
         background: white;
         border: 1px solid var(--border);
         border-radius: 12px;
         padding: 25px;
         margin-bottom: 20px;
     }

     .class-edit .card h3 {
         font-size: 17px;
         margin: 0 0 6px;
     }

     .class-edit .card-description {
         color: var(--muted);
         font-size: 13px;
         margin-bottom: 22px;
     }

     .class-edit .form-grid {
         display: grid;
         grid-template-columns: repeat(2, minmax(0, 1fr));
         gap: 20px;
     }

     .class-edit .form-group {
         display: flex;
         flex-direction: column;
         min-width: 0;
     }

     .class-edit .form-group.full {
         grid-column: 1 / -1;
     }

     .class-edit label {
         font-size: 13px;
         font-weight: 600;
         margin-bottom: 8px;
     }

     .class-edit .required {
         color: var(--danger);
     }

     .class-edit .input,
     .class-edit .select,
     .class-edit .textarea {
         width: 100%;
         padding: 12px 13px;
         border: 1px solid var(--border);
         border-radius: 8px;
         outline: none;
         background: white;
         color: var(--text);
         font-size: 14px;
     }

     .class-edit .textarea {
         min-height: 120px;
         resize: vertical;
     }

     .class-edit .input:focus,
     .class-edit .select:focus,
     .class-edit .textarea:focus {
         border-color: var(--primary);
         box-shadow: 0 0 0 3px #dbeafe;
     }

     .class-edit .help {
         color: var(--muted);
         font-size: 11px;
         margin-top: 6px;
     }

     .class-edit .field-error {
         color: var(--danger);
         font-size: 12px;
         margin-top: 6px;
     }

     .class-edit .input.is-invalid,
     .class-edit .select.is-invalid,
     .class-edit .textarea.is-invalid {
         border-color: var(--danger);
     }

     .class-edit .alert {
         padding: 14px 16px;
         border-radius: 8px;
         margin-bottom: 18px;
         font-size: 14px;
     }

     .class-edit .alert-success {
         color: #166534;
         background: #dcfce7;
     }

     .class-edit .alert-error {
         color: #991b1b;
         background: #fee2e2;
     }

     .class-edit .alert ul {
         margin: 8px 0 0 20px;
     }

     .class-edit .form-actions {
         display: flex;
         justify-content: space-between;
         align-items: center;
         gap: 15px;
         margin-top: 25px;
     }

     .class-edit .action-right {
         display: flex;
         flex-wrap: wrap;
         gap: 10px;
     }

     .class-edit .btn {
         display: inline-flex;
         justify-content: center;
         align-items: center;
         padding: 12px 18px;
         border: none;
         border-radius: 8px;
         cursor: pointer;
         text-decoration: none;
         font-size: 13px;
         font-weight: 600;
     }

     .class-edit .btn-primary {
         background: var(--primary);
         color: white;
     }

     .class-edit .btn-primary:hover {
         background: var(--primary-dark);
     }

     .class-edit .btn-light {
         background: #f3f4f6;
         color: #374151;
     }

     .class-edit .btn-danger {
         background: #fee2e2;
         color: #b91c1c;
     }

     .class-edit .btn-danger:hover {
         background: #fecaca;
     }

     .class-edit .class-meta {
         color: var(--muted);
         font-size: 12px;
         margin-top: 10px;
     }

     @media (max-width: 768px) {
         .class-edit {
             padding: 20px 15px;
         }

         .class-edit .page-header {
             align-items: flex-start;
             flex-direction: column;
         }

         .class-edit .form-grid {
             grid-template-columns: 1fr;
         }

         .class-edit .form-group.full {
             grid-column: auto;
         }

         .class-edit .form-actions {
             align-items: stretch;
             flex-direction: column;
         }

         .class-edit .action-right {
             width: 100%;
         }

         .class-edit .action-right .btn {
             flex: 1;
         }

         .class-edit .card {
             padding: 18px;
         }
     }
 </style>


 @section('content')
     @php
         $currentStatus = $schoolClass->status?->value ?? ($schoolClass->status ?? '');

         $currentAcademicYearId = old('academic_year_id', $schoolClass->academic_year_id);

         $currentTeacherId = old('teacher_id', $schoolClass->teacher_id);

         $currentLevel = old('level', $schoolClass->level);
         $currentSection = old('section', $schoolClass->section);
     @endphp

     <main class="class-edit">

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

         @if ($errors->any())
             <div class="alert alert-error">
                 <strong>Please correct the following errors:</strong>
                 <ul>
                     @foreach ($errors->all() as $error)
                         <li>{{ $error }}</li>
                     @endforeach
                 </ul>
             </div>
         @endif

         <div class="page-header">
             <div>
                 <h1>Edit Class</h1>
                 <p>Update class information and classroom details.</p>
                 <div class="class-meta">
                     Class record ID: #{{ $schoolClass->id }}
                 </div>
             </div>

             <a href="{{ route('admin.classes.index') }}" class="btn btn-light">
                 ← Back to Classes
             </a>
         </div>

         <form action="{{ route('admin.classes.update', $schoolClass) }}" method="POST">
             @csrf
             @method('PUT')

             {{-- Class information --}}
             <section class="card">
                 <h3>Class Information</h3>

                 <p class="card-description">
                     Update the basic information for this class.
                 </p>

                 <div class="form-grid">

                     <div class="form-group">
                         <label for="class_name">
                             Class Name <span class="required">*</span>
                         </label>

                         <select name="class_name" id="class_name" class="input @error('class_name') is-invalid @enderror"
                             required>
                             <option value="">Select a class</option>
                             @foreach ($classNames as $className)
                                 <option value="{{ $className }}" @selected(old('class_name', $schoolClass->class_name) === $className)>
                                     {{ $className }}
                                 </option>
                             @endforeach
                         </select>

                         @error('class_name')
                             <span class="field-error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="code">
                             Class Code <span class="required">*</span>
                         </label>

                         <input type="text" name="code" id="code"
                             class="input @error('code') is-invalid @enderror" value="{{ old('code', $schoolClass->code) }}"
                             placeholder="e.g. JSS1-A" required>

                         <small class="help">
                             A unique code used to identify this class.
                         </small>

                         @error('code')
                             <span class="field-error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="level">
                             Education Level <span class="required">*</span>
                         </label>

                         <select name="level" id="level" class="select @error('level') is-invalid @enderror" required>
                             <option value="">Select level</option>

                             @foreach (['Primary', 'Junior Secondary', 'Senior Secondary'] as $level)
                                 <option value="{{ $level }}" @selected($currentLevel === $level)>
                                     {{ $level }}
                                 </option>
                             @endforeach
                         </select>

                         @error('level')
                             <span class="field-error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="section">
                             Section <span class="required">*</span>
                         </label>

                         <select name="section" id="section" class="select @error('section') is-invalid @enderror"
                             required>
                             <option value="">Select section</option>

                             @foreach (['A', 'B', 'C', 'D'] as $section)
                                 <option value="{{ $section }}" @selected($currentSection === $section)>
                                     Section {{ $section }}
                                 </option>
                             @endforeach
                         </select>

                         @error('section')
                             <span class="field-error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="academic_year_id">
                             Academic Year <span class="required">*</span>
                         </label>

                         <select name="academic_year_id" id="academic_year_id"
                             class="select @error('academic_year_id') is-invalid @enderror" required>
                             <option value="">Select academic year</option>

                             @foreach ($academicYears as $academicYear)
                                 @php
                                     $yearLabel =
                                         $academicYear->name ??
                                         ($academicYear->academic_year ??
                                             ($academicYear->year ?? 'Academic Year #' . $academicYear->id));
                                 @endphp

                                 <option value="{{ $academicYear->id }}" @selected((string) $currentAcademicYearId === (string) $academicYear->id)>
                                     {{ $yearLabel }}
                                 </option>
                             @endforeach
                         </select>

                         @error('academic_year_id')
                             <span class="field-error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="status">
                             Status <span class="required">*</span>
                         </label>

                         <select name="status" id="status" class="select @error('status') is-invalid @enderror"
                             required>
                             @foreach ($statuses as $status)
                                 @php
                                     $statusValue = $status->value;
                                     $statusLabel = method_exists($status, 'label')
                                         ? $status->label()
                                         : ucfirst(str_replace('_', ' ', $statusValue));
                                 @endphp

                                 <option value="{{ $statusValue }}" @selected((string) old('status', $currentStatus) === (string) $statusValue)>
                                     {{ $statusLabel }}
                                 </option>
                             @endforeach
                         </select>

                         @error('status')
                             <span class="field-error">{{ $message }}</span>
                         @enderror
                     </div>

                 </div>
             </section>

             {{-- Class management --}}
             <section class="card">
                 <h3>Class Management</h3>

                 <p class="card-description">
                     Update the assigned teacher and classroom details.
                 </p>

                 <div class="form-grid">

                     <div class="form-group">
                         <label for="teacher_id">
                             Class Teacher
                         </label>

                         <select name="teacher_id" id="teacher_id" class="select @error('teacher_id') is-invalid @enderror">
                             <option value="">No teacher assigned</option>

                             @foreach ($teachers as $teacher)
                                 @php
                                     $teacherName = trim(
                                         ($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? ''),
                                     );

                                     if ($teacherName === '') {
                                         $teacherName =
                                             $teacher->name ?? ($teacher->full_name ?? 'Teacher #' . $teacher->id);
                                     }
                                 @endphp

                                 <option value="{{ $teacher->id }}" @selected((string) $currentTeacherId === (string) $teacher->id)>
                                     {{ $teacherName }}
                                 </option>
                             @endforeach
                         </select>

                         @error('teacher_id')
                             <span class="field-error">{{ $message }}</span>
                         @enderror

                         <small class="help">
                             Select a teacher from the registered teacher records.
                         </small>
                     </div>

                     <div class="form-group">
                         <label for="room">Classroom</label>

                         <input type="text" name="room" id="room"
                             class="input @error('room') is-invalid @enderror"
                             value="{{ old('room', $schoolClass->room) }}" placeholder="e.g. Room 101">

                         @error('room')
                             <span class="field-error">{{ $message }}</span>
                         @enderror
                     </div>

                 </div>

                 <div class="form-actions">
                     <form action="{{ route('admin.classes.destroy', $schoolClass) }}" method="POST"
                         onsubmit="return confirm('Are you sure you want to delete this class?');">
                         @csrf
                         @method('DELETE')

                         <button type="submit" class="btn btn-danger">
                             Delete Class
                         </button>
                     </form>

                     <div class="action-right">
                         <a href="{{ route('admin.classes.index') }}" class="btn btn-light">
                             Cancel
                         </a>

                         <button type="submit" class="btn btn-primary">
                             Save Changes
                         </button>
                     </div>
                 </div>
             </section>
         </form>

     </main>
 @endsection
