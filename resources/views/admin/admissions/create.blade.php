 @extends('layouts.admin')

 @section('title', 'Admit New Student')


 <style>
     :root {
         --primary: #2563eb;
         --primary-dark: #1d4ed8;
         --background: #f5f7fb;
         --white: #fff;
         --text: #1f2937;
         --muted: #6b7280;
         --border: #e5e7eb;
         --danger: #dc2626;
     }

     .main {
         width: 100%;
         min-width: 0;
         color: var(--text);
     }

     .content {
         padding: 30px;
         background: var(--background);
         min-height: calc(100vh - 70px);
     }

     .page-header {
         margin-bottom: 25px;
     }

     .page-header h1 {
         font-size: 25px;
         margin-bottom: 6px;
     }

     .page-header p {
         color: var(--muted);
         font-size: 14px;
         line-height: 1.6;
     }

     .header-actions {
         margin-top: 15px;
         display: flex;
         gap: 10px;
     }

     .btn {
         display: inline-flex;
         justify-content: center;
         align-items: center;
         border: none;
         padding: 11px 18px;
         border-radius: 7px;
         cursor: pointer;
         font-size: 14px;
         font-weight: 600;
         text-decoration: none;
     }

     .btn-primary {
         background: var(--primary);
         color: white;
     }

     .btn-primary:hover {
         background: var(--primary-dark);
     }

     .btn-secondary {
         background: white;
         border: 1px solid #d1d5db;
         color: #374151;
     }

     .form-card {
         background: white;
         border: 1px solid var(--border);
         border-radius: 10px;
         margin-bottom: 20px;
         overflow: hidden;
     }

     .card-header {
         padding: 18px 22px;
         border-bottom: 1px solid var(--border);
     }

     .card-header h3 {
         font-size: 16px;
         margin: 0;
     }

     .card-header p {
         color: var(--muted);
         font-size: 12px;
         margin-top: 5px;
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
         gap: 7px;
         min-width: 0;
     }

     .form-group.full {
         grid-column: 1 / -1;
     }

     .form-group label {
         font-size: 13px;
         font-weight: 600;
         color: #374151;
     }

     .required {
         color: #ef4444;
     }

     .form-group input,
     .form-group select,
     .form-group textarea {
         width: 100%;
         padding: 11px 12px;
         border: 1px solid #d1d5db;
         border-radius: 7px;
         outline: none;
         font-size: 14px;
         background: white;
         color: var(--text);
     }

     .form-group textarea {
         resize: vertical;
         min-height: 100px;
     }

     .form-group input:focus,
     .form-group select:focus,
     .form-group textarea:focus {
         border-color: var(--primary);
         box-shadow: 0 0 0 2px rgb(37 99 235 / 10%);
     }

     .generated-number {
         background: #eff6ff !important;
         border-color: #93c5fd !important;
         color: #1d4ed8 !important;
         font-weight: bold;
     }

     .help {
         font-size: 11px;
         color: var(--muted);
     }

     .field-error {
         color: var(--danger);
         font-size: 12px;
     }

     .alert {
         padding: 13px 16px;
         border-radius: 7px;
         margin-bottom: 20px;
         font-size: 14px;
     }

     .alert-error {
         background: #fee2e2;
         border: 1px solid #fecaca;
         color: #991b1b;
     }

     .form-footer {
         display: flex;
         justify-content: flex-end;
         flex-wrap: wrap;
         gap: 10px;
         padding: 20px 22px;
         border-top: 1px solid var(--border);
     }

     @media (max-width: 1000px) {
         .form-grid {
             grid-template-columns: repeat(2, minmax(0, 1fr));
         }
     }

     @media (max-width: 768px) {
         .content {
             padding: 18px;
         }
     }

     @media (max-width: 600px) {
         .form-grid {
             grid-template-columns: 1fr;
         }

         .form-group.full {
             grid-column: auto;
         }

         .card-body {
             padding: 16px;
         }

         .form-footer {
             padding: 16px;
         }
     }
 </style>


 @section('content')
     <main class="main">
         <section class="content">

             <div class="page-header">
                 <h1>Admit New Student</h1>

                 <p>
                     Create an admission record for a new student.
                     The admission number will be generated automatically when the record is saved.
                 </p>

                 <div class="header-actions">
                     <a href="{{ route('admin.admissions.index') }}" class="btn btn-secondary">
                         &larr; Back to Admissions
                     </a>
                 </div>
             </div>

             @if ($errors->any())
                 <div class="alert alert-error">
                     <strong>Please correct the following errors:</strong>
                     <ul style="margin: 8px 0 0 20px;">
                         @foreach ($errors->all() as $error)
                             <li>{{ $error }}</li>
                         @endforeach
                     </ul>
                 </div>
             @endif

             <form action="{{ route('admin.admissions.store') }}" method="POST">
                 @csrf

                 {{-- Admission Information --}}
                 <div class="form-card">
                     <div class="card-header">
                         <h3>Admission Information</h3>
                         <p>The admission number is generated by the controller.</p>
                     </div>

                     <div class="card-body">
                         <div class="form-grid">

                             <div class="form-group">
                                 <label for="admission_number">Admission Number</label>

                                 <input type="text" id="admission_number" class="generated-number"
                                     value="Generated when saved" readonly>

                                 <small class="help">
                                     The server generates the permanent admission number.
                                 </small>
                             </div>

                             <div class="form-group">
                                 <label for="academic_year_id">
                                     Academic Year <span class="required">*</span>
                                 </label>

                                 <select id="academic_year_id" name="academic_year_id" required>
                                     <option value="">Select academic year</option>

                                     @foreach ($academicYears as $academicYear)
                                         <option value="{{ $academicYear->id }}" @selected(old('academic_year_id', $activeAcademicYear?->id) == $academicYear->id)>
                                             {{ $academicYear->name ?? ($academicYear->academic_year ?? $academicYear->start_date?->format('Y') . '/' . $academicYear->end_date?->format('Y')) }}
                                         </option>
                                     @endforeach
                                 </select>

                                 @error('academic_year_id')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="admission_date">
                                     Admission Date <span class="required">*</span>
                                 </label>

                                 <input type="date" id="admission_date" name="admission_date"
                                     value="{{ old('admission_date', now()->toDateString()) }}" required>

                                 @error('admission_date')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                         </div>
                     </div>
                 </div>

                 {{-- Student Information --}}
                 <div class="form-card">
                     <div class="card-header">
                         <h3>Student Information</h3>
                         <p>Enter the applicant's personal information.</p>
                     </div>

                     <div class="card-body">
                         <div class="form-grid">

                             <div class="form-group">
                                 <label for="first_name">
                                     First Name <span class="required">*</span>
                                 </label>

                                 <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}"
                                     placeholder="Enter first name" maxlength="100" autocomplete="given-name" required>

                                 @error('first_name')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="last_name">
                                     Last Name <span class="required">*</span>
                                 </label>

                                 <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}"
                                     placeholder="Enter last name" maxlength="100" autocomplete="family-name" required>

                                 @error('last_name')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="gender">
                                     Gender <span class="required">*</span>
                                 </label>

                                 <select id="gender" name="gender" required>
                                     <option value="">Select gender</option>
                                     <option value="Male" @selected(old('gender') === 'Male')>Male</option>
                                     <option value="Female" @selected(old('gender') === 'Female')>Female</option>
                                 </select>

                                 @error('gender')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="date_of_birth">
                                     Date of Birth <span class="required">*</span>
                                 </label>

                                 <input type="date" id="date_of_birth" name="date_of_birth"
                                     value="{{ old('date_of_birth') }}" max="{{ now()->toDateString() }}" required>

                                 @error('date_of_birth')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="email">Email Address</label>

                                 <input type="email" id="email" name="email" value="{{ old('email') }}"
                                     placeholder="student@example.com" autocomplete="email">

                                 @error('email')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="phone_number">
                                     Phone Number <span class="required">*</span>
                                 </label>

                                 <input type="tel" id="phone_number" name="phone_number"
                                     value="{{ old('phone_number') }}" placeholder="08012345678" autocomplete="tel" required>

                                 @error('phone_number')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="country_of_origin">Country of Origin</label>

                                 <input type="text" id="country_of_origin" name="country_of_origin"
                                     value="{{ old('country_of_origin', 'nigeria') }}">

                                 @error('country_of_origin')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="place_of_birth">Place of Birth</label>

                                 <input type="text" id="place_of_birth" name="place_of_birth"
                                     value="{{ old('place_of_birth') }}" placeholder="Enter city or town">

                                 @error('place_of_birth')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="state_of_origin">State of Origin</label>

                                 <input type="text" id="state_of_origin" name="state_of_origin"
                                     value="{{ old('state_of_origin') }}" placeholder="Enter state">

                                 @error('state_of_origin')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group full">
                                 <label for="address">
                                     Residential Address <span class="required">*</span>
                                 </label>

                                 <textarea id="address" name="address" placeholder="Enter the applicant's residential address"
                                     required>{{ old('address') }}</textarea>

                                 @error('address')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                         </div>
                     </div>
                 </div>

                 {{-- Academic Placement --}}
                 <div class="form-card">
                     <div class="card-header">
                         <h3>Academic Placement</h3>
                         <p>Choose the class the applicant is applying to join.</p>
                     </div>

                     <div class="card-body">
                         <div class="form-grid">

                             <div class="form-group">
                                 <label for="school_class_id">
                                     Class <span class="required">*</span>
                                 </label>

                                 <select id="school_class_id" name="school_class_id" required>
                                     <option value="">Select class</option>

                                     @foreach ($schoolClasses as $schoolClass)
                                         <option value="{{ $schoolClass->id }}" @selected(old('school_class_id') == $schoolClass->id)>
                                             {{ $schoolClass->name ?? ($schoolClass->class_name ?? ($schoolClass->title ?? 'Class ' . $schoolClass->id)) }}
                                         </option>
                                     @endforeach
                                 </select>

                                 @error('school_class_id')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label>Admission Status</label>
                                 <input type="text" value="Pending - awaiting enrollment review" readonly>
                             </div>

                         </div>
                     </div>
                 </div>

                 {{-- Additional Applicant Information --}}
                 <div class="form-card">
                     <div class="card-header">
                         <h3>Additional Information</h3>
                         <p>Record previous school details and any notes for enrollment review.</p>
                     </div>

                     <div class="card-body">
                         <div class="form-grid">

                             <div class="form-group full">
                                 <label for="previous_school">Previous School</label>

                                 <input type="text" id="previous_school" name="previous_school"
                                     value="{{ old('previous_school') }}" placeholder="Enter previous school">

                                 @error('previous_school')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group full">
                                 <label for="notes">Notes</label>

                                 <textarea id="note" name="note" placeholder="Additional admission notes">{{ old('note') }}</textarea>

                                 @error('note')
                                     <span class="field-error">{{ $message }}</span>
                                 @enderror
                             </div>

                         </div>
                     </div>

                     <div class="form-footer">
                         <a href="{{ route('admin.admissions.index') }}" class="btn btn-secondary">
                             Cancel
                         </a>

                         <button type="submit" class="btn btn-primary">
                             Save Admission
                         </button>
                     </div>
                 </div>
             </form>
         </section>
     </main>
 @endsection
