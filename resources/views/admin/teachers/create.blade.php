 @extends('layouts.admin')

 @section('title', 'Create Teacher')

 @section('content')
     <style>
         .teacher-create {
             --primary: #2563eb;
             --primary-dark: #1d4ed8;
             --text: #1f2937;
             --muted: #6b7280;
             --border: #e5e7eb;
             --surface: #ffffff;
             --background: #f5f7fb;
             --danger: #dc2626;
             color: var(--text);
             font-family: Inter, "Segoe UI", Arial, sans-serif;
         }

         .teacher-create *,
         .teacher-create *::before,
         .teacher-create *::after {
             box-sizing: border-box;
         }

         .teacher-create a {
             color: inherit;
             text-decoration: none;
         }

         .teacher-create .content {
             width: 100%;
             max-width: 1350px;
             margin: 0 auto;
             padding: 28px;
         }

         .teacher-create .breadcrumb {
             display: flex;
             flex-wrap: wrap;
             gap: 8px;
             margin-bottom: 20px;
             color: var(--muted);
             font-size: 13px;
         }

         .teacher-create .breadcrumb a {
             color: var(--primary);
             font-weight: 600;
         }

         .teacher-create .page-heading {
             display: flex;
             align-items: flex-start;
             justify-content: space-between;
             gap: 16px;
             margin-bottom: 24px;
         }

         .teacher-create .page-heading h1 {
             margin: 0;
             font-size: 27px;
             font-weight: 750;
             letter-spacing: -0.6px;
         }

         .teacher-create .page-heading p {
             margin: 8px 0 0;
             color: var(--muted);
             font-size: 13px;
             line-height: 1.6;
         }

         .teacher-create .page-icon {
             display: grid;
             place-items: center;
             width: 48px;
             height: 48px;
             flex-shrink: 0;
             border-radius: 12px;
             background: #dbeafe;
             color: var(--primary);
             font-size: 25px;
         }

         .teacher-create .alert {
             margin-bottom: 20px;
             padding: 15px 17px;
             border: 1px solid transparent;
             border-radius: 9px;
             font-size: 13px;
             line-height: 1.6;
         }

         .teacher-create .alert-success {
             color: #065f46;
             background: #ecfdf5;
             border-color: #a7f3d0;
         }

         .teacher-create .alert-error {
             color: #991b1b;
             background: #fef2f2;
             border-color: #fecaca;
         }

         .teacher-create .alert ul {
             margin: 8px 0 0 18px;
         }

         .teacher-create .account-note {
             display: flex;
             gap: 12px;
             align-items: flex-start;
             margin-bottom: 20px;
             padding: 15px 17px;
             border: 1px solid #bfdbfe;
             border-radius: 10px;
             background: #eff6ff;
             color: #1e40af;
             font-size: 12px;
             line-height: 1.7;
         }

         .teacher-create .account-note .material-icons {
             font-size: 21px;
         }

         .teacher-create .card {
             overflow: hidden;
             margin-bottom: 20px;
             border: 1px solid var(--border);
             border-radius: 12px;
             background: var(--surface);
             box-shadow: 0 3px 12px rgb(15 23 42 / 3%);
         }

         .teacher-create .card-header {
             display: flex;
             align-items: center;
             gap: 12px;
             padding: 19px 22px;
             border-bottom: 1px solid var(--border);
             background: #fff;
         }

         .teacher-create .section-icon {
             display: grid;
             place-items: center;
             width: 38px;
             height: 38px;
             flex-shrink: 0;
             border-radius: 9px;
             background: #eff6ff;
             color: var(--primary);
         }

         .teacher-create .card-header h2 {
             margin: 0;
             font-size: 15px;
             font-weight: 700;
         }

         .teacher-create .card-header p {
             margin: 5px 0 0;
             color: var(--muted);
             font-size: 12px;
             line-height: 1.5;
         }

         .teacher-create .card-body {
             padding: 23px;
         }

         .teacher-create .form-grid {
             display: grid;
             grid-template-columns: repeat(3, minmax(0, 1fr));
             gap: 20px;
         }

         .teacher-create .form-group {
             display: flex;
             flex-direction: column;
             min-width: 0;
         }

         .teacher-create .full {
             grid-column: 1 / -1;
         }

         .teacher-create label {
             margin-bottom: 8px;
             color: #374151;
             font-size: 12px;
             font-weight: 650;
         }

         .teacher-create .required {
             color: var(--danger);
         }

         .teacher-create input,
         .teacher-create select,
         .teacher-create textarea {
             width: 100%;
             min-width: 0;
             border: 1px solid #d1d5db;
             border-radius: 7px;
             outline: none;
             background: #fff;
             color: #1f2937;
             font-family: inherit;
             font-size: 13px;
             transition: border-color .2s, box-shadow .2s;
         }

         .teacher-create input,
         .teacher-create select {
             min-height: 43px;
             padding: 10px 12px;
         }

         .teacher-create input[type="file"] {
             padding: 8px;
             background: #f9fafb;
         }

         .teacher-create input[type="file"]::file-selector-button {
             margin-right: 10px;
             padding: 7px 10px;
             border: 0;
             border-radius: 5px;
             background: #dbeafe;
             color: #1d4ed8;
             cursor: pointer;
             font-size: 12px;
         }

         .teacher-create textarea {
             min-height: 105px;
             padding: 12px;
             resize: vertical;
             line-height: 1.6;
         }

         .teacher-create input:focus,
         .teacher-create select:focus,
         .teacher-create textarea:focus {
             border-color: var(--primary);
             box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
         }

         .teacher-create input.is-invalid,
         .teacher-create select.is-invalid,
         .teacher-create textarea.is-invalid {
             border-color: var(--danger);
         }

         .teacher-create .error {
             margin-top: 6px;
             color: var(--danger);
             font-size: 11px;
             line-height: 1.5;
         }

         .teacher-create .help-text {
             margin-top: 6px;
             color: var(--muted);
             font-size: 11px;
             line-height: 1.5;
         }

         .teacher-create .photo-preview {
             display: none;
             width: 90px;
             height: 90px;
             margin-top: 12px;
             border: 1px solid var(--border);
             border-radius: 10px;
             object-fit: cover;
         }

         .teacher-create .form-footer {
             display: flex;
             justify-content: flex-end;
             flex-wrap: wrap;
             gap: 10px;
             padding: 20px 23px;
             border-top: 1px solid var(--border);
             background: #fff;
         }

         .teacher-create .btn {
             display: inline-flex;
             align-items: center;
             justify-content: center;
             gap: 8px;
             min-height: 42px;
             padding: 10px 17px;
             border: 1px solid transparent;
             border-radius: 7px;
             cursor: pointer;
             font-family: inherit;
             font-size: 12px;
             font-weight: 700;
             transition: background .2s, transform .2s;
         }

         .teacher-create .btn:hover {
             transform: translateY(-1px);
         }

         .teacher-create .btn-primary {
             background: var(--primary);
             color: #fff;
         }

         .teacher-create .btn-primary:hover {
             background: var(--primary-dark);
         }

         .teacher-create .btn-light {
             border-color: var(--border);
             background: #fff;
             color: #374151;
         }

         .teacher-create .btn-light:hover {
             background: #f9fafb;
         }

         .teacher-create .btn:disabled {
             opacity: .55;
             cursor: not-allowed;
             transform: none;
         }

         @media (max-width: 1000px) {
             .teacher-create .form-grid {
                 grid-template-columns: repeat(2, minmax(0, 1fr));
             }
         }

         @media (max-width: 650px) {
             .teacher-create .content {
                 padding: 19px 14px;
             }

             .teacher-create .page-heading h1 {
                 font-size: 23px;
             }

             .teacher-create .form-grid {
                 grid-template-columns: minmax(0, 1fr);
                 gap: 17px;
             }

             .teacher-create .full {
                 grid-column: auto;
             }

             .teacher-create .card-header,
             .teacher-create .card-body {
                 padding: 17px;
             }

             .teacher-create .form-footer {
                 padding: 16px;
             }

             .teacher-create .form-footer .btn {
                 flex: 1;
             }
         }
     </style>

     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
     <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

     @php
         $enumLabel = function ($value) {
             if (is_object($value) && method_exists($value, 'label')) {
                 return $value->label();
             }

             $value = is_object($value) && property_exists($value, 'value') ? $value->value : $value;

             return \Illuminate\Support\Str::headline((string) $value);
         };
     @endphp

     <div class="teacher-create">
         <main class="content">

             <nav class="breadcrumb" aria-label="Breadcrumb">
                 <a href="{{ route('admin.teachers.index') }}">Teachers</a>
                 <span>/</span>
                 <span>Create Teacher</span>
             </nav>

             <div class="page-heading">
                 <div>
                     <h1>Create Teacher</h1>
                     <p>Register a teacher and complete their personal, contact, and employment information.</p>
                 </div>
                 <div class="page-icon">
                     <span class="material-icons">person_add</span>
                 </div>
             </div>

             @if (session('success'))
                 <div class="alert alert-success" role="alert">
                     {{ session('success') }}
                 </div>
             @endif

             @if (session('error'))
                 <div class="alert alert-error" role="alert">
                     {{ session('error') }}
                 </div>
             @endif

             @if ($errors->any())
                 <div class="alert alert-error" role="alert">
                     <strong>Please correct the following errors:</strong>
                     <ul>
                         @foreach ($errors->all() as $error)
                             <li>{{ $error }}</li>
                         @endforeach
                     </ul>
                 </div>
             @endif

             <div class="account-note">
                 <span class="material-icons">info</span>
                 <div>
                     <strong>Before you begin</strong><br>
                     Link an existing user account and, if applicable, a staff record.
                     Employment number, names, gender, email, employment type, and status
                     should match your database validation rules. Passwords belong to the
                     linked user account, not the Teacher model.
                 </div>
             </div>

             <form id="teacherForm" action="{{ route('admin.teachers.store') }}" method="POST"
                 enctype="multipart/form-data">
                 @csrf

                 {{-- ACCOUNT AND RECORD IDENTIFIERS --}}
                 <section class="card">
                     <div class="card-header">
                         <div class="section-icon">
                             <span class="material-icons">badge</span>
                         </div>
                         <div>
                             <h2>Account & Identification</h2>
                             <p>Connect the teacher to their account and school records.</p>
                         </div>
                     </div>

                     <div class="card-body">
                         <div class="form-grid">
                             <div class="form-group">
                                 <label for="user_id">User Account <span class="required">*</span></label>
                                 <select name="user_id" id="user_id" data-user-account-select required
                                     class="@error('user_id') is-invalid @enderror">
                                     <option value="">Select user account</option>
                                     @foreach ($users as $user)
                                         <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)
                                             data-first-name="{{ $user->first_name }}"
                                             data-last-name="{{ $user->last_name }}"
                                             data-gender="{{ $user->gender?->value ?? '' }}"
                                             data-date-of-birth="{{ $user->date_of_birth?->format('Y-m-d') }}"
                                             data-email="{{ $user->email }}"
                                             data-phone-number="{{ $user->phone_number }}">
                                             {{ trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: $user->name ?? $user->email }}
                                             — {{ $user->email }}
                                         </option>
                                     @endforeach
                                 </select>
                                 @error('user_id')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                                 @if ($users->isEmpty())
                                     <span class="help-text">No available user accounts were supplied by the
                                         controller.</span>
                                 @endif
                             </div>


                             <div class="form-group">
                                 <label for="employment_number">Teacher Number</label>
                                 <input type="text" id="employment_number" value="Generated when saved" readonly
                                     class="@error('employment_number') is-invalid @enderror">
                             </div>

                             <div class="form-group">
                                 <label for="join_date">Date Joined <span class="required">*</span></label>
                                 <input type="date" name="join_date" id="join_date" value="{{ old('join_date') }}"
                                     required class="@error('join_date') is-invalid @enderror">
                                 @error('join_date')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>
                         </div>
                     </div>
                 </section>

                 {{-- PERSONAL INFORMATION --}}
                 <section class="card">
                     <div class="card-header">
                         <div class="section-icon">
                             <span class="material-icons">person</span>
                         </div>
                         <div>
                             <h2>Personal Information</h2>
                             <p>Enter the teacher's name, gender, date of birth, and photograph.</p>
                         </div>
                     </div>

                     <div class="card-body">
                         <div class="form-grid">
                             <div class="form-group">
                                 <label for="first_name">First Name <span class="required">*</span></label>
                                 <input type="text" name="first_name" id="first_name" data-user-field="first_name"
                                     value="{{ old('first_name') }}" placeholder="Enter first name" required
                                     autocomplete="given-name" class="@error('first_name') is-invalid @enderror">
                                 @error('first_name')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="last_name">Last Name <span class="required">*</span></label>
                                 <input type="text" name="last_name" id="last_name" data-user-field="last_name"
                                     value="{{ old('last_name') }}" placeholder="Enter last name" required
                                     autocomplete="family-name" class="@error('last_name') is-invalid @enderror">
                                 @error('last_name')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="gender">Gender <span class="required">*</span></label>
                                 <select name="gender" id="gender" data-user-field="gender" required
                                     class="@error('gender') is-invalid @enderror">
                                     <option value="">Select gender</option>
                                     @foreach ($genders as $gender)
                                         <option value="{{ $gender->value }}" @selected(old('gender') === $gender->value)>
                                             {{ $enumLabel($gender) }}
                                         </option>
                                     @endforeach
                                 </select>
                                 @error('gender')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="date_of_birth">Date of Birth <span class="required">*</span></label>
                                 <input type="date" name="date_of_birth" id="date_of_birth"
                                     data-user-field="date_of_birth" value="{{ old('date_of_birth') }}"
                                     max="{{ now()->subDay()->toDateString() }}" required
                                     class="@error('date_of_birth') is-invalid @enderror">
                                 @error('date_of_birth')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="photo">Teacher Photograph</label>
                                 <input type="file" name="photo" id="photo"
                                     accept="image/jpeg,image/png,image/webp"
                                     class="@error('photo') is-invalid @enderror">
                                 <span class="help-text">Choose a JPG, PNG, or WebP image if supported by your validation
                                     rules.</span>
                                 <img id="photoPreview" class="photo-preview" alt="Teacher photo preview">
                                 @error('photo')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>
                         </div>
                     </div>
                 </section>

                 {{-- CONTACT INFORMATION --}}
                 <section class="card">
                     <div class="card-header">
                         <div class="section-icon">
                             <span class="material-icons">contact_phone</span>
                         </div>
                         <div>
                             <h2>Contact Information</h2>
                             <p>Provide email, phone numbers, and residential address.</p>
                         </div>
                     </div>

                     <div class="card-body">
                         <div class="form-grid">
                             <div class="form-group">
                                 <label for="email">Email Address <span class="required">*</span></label>
                                 <input type="email" name="email" id="email" data-user-field="email"
                                     value="{{ old('email') }}" placeholder="teacher@example.com" required
                                     autocomplete="email" class="@error('email') is-invalid @enderror">
                                 @error('email')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                                 <span class="help-text">Use the email address required by your teacher records.</span>
                             </div>

                             <div class="form-group">
                                 <label for="phone_number">Phone Number <span class="required">*</span></label>
                                 <input type="tel" name="phone_number" id="phone_number"
                                     data-user-field="phone_number" value="{{ old('phone_number') }}"
                                     placeholder="e.g. 08012345678" autocomplete="tel" required
                                     class="@error('phone_number') is-invalid @enderror">
                                 @error('phone_number')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="alt_number">Alternative Phone Number</label>
                                 <input type="tel" name="alt_number" id="alt_number"
                                     value="{{ old('alt_number') }}" placeholder="Alternative contact number"
                                     class="@error('alt_number') is-invalid @enderror">
                                 @error('alt_number')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="country_of_origin">Country of Origin</label>
                                 <input type="text" name="country_of_origin" id="country_of_origin"
                                     value="{{ old('country_of_origin') }}" placeholder="e.g. Nigeria"
                                     class="@error('country_of_origin') is-invalid @enderror">
                                 @error('country_of_origin')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="state">State <span class="required">*</span></label>
                                 <input type="text" name="state" id="state" value="{{ old('state') }}"
                                     placeholder="e.g. Lagos" required class="@error('state') is-invalid @enderror">
                                 @error('state')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="city">City / Town <span class="required">*</span></label>
                                 <input type="text" name="city" id="city" value="{{ old('city') }}"
                                     placeholder="Enter city or town" required class="@error('city') is-invalid @enderror">
                                 @error('city')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group full">
                                 <label for="address">Residential Address</label>
                                 <textarea name="address" id="address" placeholder="Enter the teacher's residential address"
                                     class="@error('address') is-invalid @enderror">{{ old('address') }}</textarea>
                                 @error('address')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>
                         </div>
                     </div>
                 </section>

                 {{-- PROFESSIONAL INFORMATION --}}
                 <section class="card">
                     <div class="card-header">
                         <div class="section-icon">
                             <span class="material-icons">school</span>
                         </div>
                         <div>
                             <h2>Professional Information</h2>
                             <p>Record qualifications, teaching specialty, department, and position.</p>
                         </div>
                     </div>

                     <div class="card-body">
                         <div class="form-grid">
                             <div class="form-group">
                                 <label for="qualification">Qualification <span class="required">*</span></label>
                                 <input type="text" name="qualification" id="qualification"
                                     value="{{ old('qualification') }}" placeholder="e.g. B.Ed., B.Sc., M.Ed."
                                     required class="@error('qualification') is-invalid @enderror">
                                 @error('qualification')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="specialization">Specialization</label>
                                 <input type="text" name="specialization" id="specialization"
                                     value="{{ old('specialization') }}" placeholder="e.g. Mathematics"
                                     class="@error('specialization') is-invalid @enderror">
                                 @error('specialization')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="department">Department <span class="required">*</span></label>
                                 <input type="text" name="department" id="department"
                                     value="{{ old('department') }}" placeholder="e.g. Science"
                                     required class="@error('department') is-invalid @enderror">
                                 @error('department')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="position">Position / Job Title <span class="required">*</span></label>
                                 <input type="text" name="position" id="position" value="{{ old('position') }}"
                                     placeholder="e.g. Senior Teacher" required
                                     class="@error('position') is-invalid @enderror">
                                 @error('position')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="employment_type">Employment Type <span class="required">*</span></label>
                                 <select name="employment_type" id="employment_type" required
                                     class="@error('employment_type') is-invalid @enderror">
                                     <option value="">Select employment type</option>
                                     @foreach ($employmentTypes as $employmentType)
                                         <option value="{{ $employmentType->value }}" @selected(old('employment_type') === $employmentType->value)>
                                             {{ $enumLabel($employmentType) }}
                                         </option>
                                     @endforeach
                                 </select>
                                 @error('employment_type')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="status">Employment Status <span class="required">*</span></label>
                                 <select name="status" id="status" required
                                     class="@error('status') is-invalid @enderror">
                                     @foreach ($statuses as $status)
                                         <option value="{{ $status->value }}" @selected(old('status', \App\Enums\UserStatus::Active->value) === $status->value)>
                                             {{ $enumLabel($status) }}
                                         </option>
                                     @endforeach
                                 </select>
                                 @error('status')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>

                             <div class="form-group">
                                 <label for="monthly_salary">Monthly Salary</label>
                                 <input type="number" name="monthly_salary" id="monthly_salary"
                                     value="{{ old('monthly_salary') }}" placeholder="e.g. 150000.00" min="0"
                                     step="0.01" inputmode="decimal"
                                     class="@error('monthly_salary') is-invalid @enderror">
                                 <span class="help-text">Enter the monthly amount in your school's configured
                                     currency.</span>
                                 @error('monthly_salary')
                                     <span class="error">{{ $message }}</span>
                                 @enderror
                             </div>
                         </div>
                     </div>
                 </section>

                 {{-- NOTES --}}
                 <section class="card">
                     <div class="card-header">
                         <div class="section-icon">
                             <span class="material-icons">notes</span>
                         </div>
                         <div>
                             <h2>Additional Notes</h2>
                             <p>Add any other relevant information about this teacher.</p>
                         </div>
                     </div>

                     <div class="card-body">
                         <div class="form-group">
                             <label for="note">Notes</label>
                             <textarea name="note" id="note" placeholder="Enter additional notes, remarks, or relevant information..."
                                 class="@error('note') is-invalid @enderror">{{ old('note') }}</textarea>
                             @error('note')
                                 <span class="error">{{ $message }}</span>
                             @enderror
                         </div>
                     </div>
                 </section>

                 <section class="card">
                     <div class="form-footer">
                         <a href="{{ route('admin.teachers.index') }}" class="btn btn-light">
                             <span class="material-icons" style="font-size:17px">arrow_back</span>
                             Cancel
                         </a>

                         <button type="reset" class="btn btn-light" id="resetTeacherForm">
                             <span class="material-icons" style="font-size:17px">restart_alt</span>
                             Reset Form
                         </button>

                         <button type="submit" class="btn btn-primary" @disabled($users->isEmpty())>
                             <span class="material-icons" style="font-size:17px">person_add</span>
                             Create Teacher
                         </button>
                     </div>
                 </section>
             </form>
         </main>
     </div>

     <script>
         document.addEventListener('DOMContentLoaded', function() {
             const form = document.getElementById('teacherForm');
             const photoInput = document.getElementById('photo');
             const photoPreview = document.getElementById('photoPreview');
             const resetButton = document.getElementById('resetTeacherForm');

             if (form) {
                 form.addEventListener('submit', function(event) {
                     if (!form.checkValidity()) {
                         event.preventDefault();
                         form.reportValidity();
                     }
                 });
             }

             if (photoInput && photoPreview) {
                 photoInput.addEventListener('change', function() {
                     const file = this.files && this.files[0];

                     if (!file) {
                         photoPreview.removeAttribute('src');
                         photoPreview.style.display = 'none';
                         return;
                     }

                     if (!file.type.startsWith('image/')) {
                         this.value = '';
                         photoPreview.removeAttribute('src');
                         photoPreview.style.display = 'none';
                         alert('Please select a valid image file.');
                         return;
                     }

                     photoPreview.src = URL.createObjectURL(file);
                     photoPreview.style.display = 'block';
                 });
             }

             if (resetButton && photoInput && photoPreview) {
                 resetButton.addEventListener('click', function() {
                     window.setTimeout(function() {
                         photoPreview.removeAttribute('src');
                         photoPreview.style.display = 'none';
                     }, 0);
                 });
             }
         });
     </script>
     <script src="{{ asset('admin/user-account-autofill.js') }}" defer></script>
 @endsection
