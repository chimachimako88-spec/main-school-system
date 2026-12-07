 @extends('layouts.admin')

 @section('title', 'Create User')

 @section('content')
     <style>
         .user-page {
             max-width: 1200px;
             padding: 30px;
             color: #1f2937;
             font-family: Arial, Helvetica, sans-serif;
         }

         .page-header {
             margin-bottom: 25px;
         }

         .page-header h1 {
             font-size: 26px;
             margin-bottom: 6px;
         }

         .page-header p {
             color: #6b7280;
             font-size: 14px;
         }

         .form-card {
             background: #fff;
             border: 1px solid #e5e7eb;
             border-radius: 10px;
             overflow: hidden;
         }

         .section {
             padding: 25px;
             border-bottom: 1px solid #e5e7eb;
         }

         .section:last-child {
             border-bottom: 0;
         }

         .section-title {
             margin-bottom: 20px;
         }

         .section-title h2 {
             font-size: 17px;
         }

         .section-title p {
             color: #6b7280;
             font-size: 13px;
             margin-top: 5px;
         }

         .form-grid {
             display: grid;
             grid-template-columns: repeat(2, minmax(0, 1fr));
             gap: 18px;
         }

         .form-group {
             display: flex;
             flex-direction: column;
         }

         .form-group.full {
             grid-column: 1 / -1;
         }

         .form-group label {
             font-size: 13px;
             font-weight: 600;
             margin-bottom: 7px;
         }

         .required {
             color: #dc2626;
         }

         .form-group input,
         .form-group select {
             width: 100%;
             padding: 12px;
             border: 1px solid #d1d5db;
             border-radius: 7px;
             outline: none;
             background: #fff;
             box-sizing: border-box;
         }

         .form-group input:focus,
         .form-group select:focus {
             border-color: #2563eb;
         }

         .help {
             color: #6b7280;
             font-size: 12px;
             margin-top: 6px;
         }

         .error {
             color: #dc2626;
             font-size: 12px;
             margin-top: 5px;
         }

         .password-wrapper {
             position: relative;
         }

         .password-wrapper input {
             padding-right: 45px;
         }

         .password-toggle {
             position: absolute;
             right: 10px;
             top: 8px;
             padding: 5px;
             border: 0;
             background: transparent;
             cursor: pointer;
         }

         .alert {
             padding: 12px 15px;
             margin-bottom: 18px;
             border-radius: 7px;
         }

         .alert-success {
             background: #dcfce7;
             color: #166534;
         }

         .alert-danger {
             background: #fee2e2;
             color: #991b1b;
         }

         .form-actions {
             padding: 20px 25px;
             display: flex;
             justify-content: flex-end;
             gap: 10px;
             background: #fafafa;
         }

         .btn {
             display: inline-block;
             border: 0;
             border-radius: 7px;
             padding: 11px 18px;
             cursor: pointer;
             text-decoration: none;
             font-size: 14px;
         }

         .btn-primary {
             background: #2563eb;
             color: #fff;
         }

         .btn-primary:hover {
             background: #1d4ed8;
         }

         .btn-secondary {
             background: #fff;
             color: #374151;
             border: 1px solid #d1d5db;
         }

         @media (max-width: 768px) {
             .user-page {
                 padding: 20px 15px;
             }

             .form-grid {
                 grid-template-columns: 1fr;
             }

             .form-group.full {
                 grid-column: auto;
             }
         }
     </style>

     <main class="user-page">
         <div class="page-header">
             <h1>Create User</h1>
             <p>Create a login account for a school system user.</p>
         </div>

         @if (session('success'))
             <div class="alert alert-success">{{ session('success') }}</div>
         @endif

         @if ($errors->any())
             <div class="alert alert-danger">
                 <strong>Please correct the following errors:</strong>
                 <ul>
                     @foreach ($errors->all() as $error)
                         <li>{{ $error }}</li>
                     @endforeach
                 </ul>
             </div>
         @endif

         <form id="userForm" class="form-card" method="POST" action="{{ route('admin.users.store') }}"
             enctype="multipart/form-data">
             @csrf

             <div class="section">
                 <div class="section-title">
                     <h2>Personal Information</h2>
                     <p>Enter the user's basic information.</p>
                 </div>

                 <div class="form-grid">
                     <div class="form-group full" id="studentEnrollmentGroup" hidden>
                         <label for="student_enrollment_id">Approved student enrollment</label>
                         <select id="student_enrollment_id" name="student_enrollment_id">
                             <option value="">Select an approved enrollment to fill student details</option>
                             @foreach ($studentEnrollments as $studentEnrollment)
                                 @php
                                     $admission = $studentEnrollment->admission;
                                 @endphp
                                 <option value="{{ $studentEnrollment->id }}"
                                     data-first-name="{{ $admission->first_name }}"
                                     data-last-name="{{ $admission->last_name }}"
                                     data-gender="{{ strtolower((string) $admission->gender) }}"
                                     data-date-of-birth="{{ $admission->date_of_birth?->format('Y-m-d') }}"
                                     data-email="{{ $admission->email }}"
                                     data-phone-number="{{ $admission->phone_number }}"
                                     @selected((string) old('student_enrollment_id', $selectedStudentEnrollmentId) === (string) $studentEnrollment->id)>
                                     {{ $admission->admission_number }} - {{ $admission->full_name }}
                                     ({{ $studentEnrollment->enrollment_no }})
                                 </option>
                             @endforeach
                         </select>
                         <span class="help">Selecting an approved enrollment fills the student's available account details. Set the account password below.</span>
                     </div>

                     <div class="form-group">
                         <label for="photo">Profile Photo</label>
                         <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp">
                         <span class="help">JPG, PNG or WebP, maximum 2 MB.</span>
                         @error('photo')
                             <span class="error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="first_name">First Name <span class="required">*</span></label>
                         <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}"
                             maxlength="100" required>
                         @error('first_name')
                             <span class="error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="last_name">Last Name <span class="required">*</span></label>
                         <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}"
                             maxlength="100" required>
                         @error('last_name')
                             <span class="error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="phone_number">Phone Number</label>
                         <input type="tel" id="phone_number" name="phone_number" value="{{ old('phone_number') }}">
                         @error('phone_number')
                             <span class="error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="gender">Gender</label>
                         <select id="gender" name="gender">
                             <option value="">Select gender</option>
                             @foreach (\App\Enums\Gender::cases() as $gender)
                                 <option value="{{ $gender->value }}" @selected(old('gender') === $gender->value)>
                                     {{ ucfirst($gender->value) }}
                                 </option>
                             @endforeach
                         </select>
                         @error('gender')
                             <span class="error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="date_of_birth">Date of Birth</label>
                         <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}"
                             max="{{ now()->subDay()->format('Y-m-d') }}">
                         @error('date_of_birth')
                             <span class="error">{{ $message }}</span>
                         @enderror
                     </div>
                 </div>
             </div>

             <div class="section">
                 <div class="section-title">
                     <h2>Account Information</h2>
                     <p>Configure the login credentials and system role.</p>
                 </div>

                 <div class="form-grid">
                     <div class="form-group">
                         <label for="email">Email Address <span class="required">*</span></label>
                         <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="255"
                             required>
                         @error('email')
                             <span class="error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="username">Username</label>
                         <input type="text" id="username" value="Generated when saved" readonly>
                         <span class="help">Generated from the first and last name with a unique two-digit suffix.</span>
                     </div>

                     <div class="form-group">
                         <label for="role">Portal role <span class="required">*</span></label>
                         <select id="role" name="role" required>
                             <option value="">Select portal</option>
                             @foreach ($roles as $role)
                                 <option value="{{ $role->value }}" @selected(old('role', $defaultRole) === $role->value)>
                                     {{ $role->label() }}
                                 </option>
                             @endforeach
                         </select>
                         <span class="help">Sets the user's portal and data scope.</span>
                         @error('role')
                             <span class="error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="custom_role_id">Custom permission profile</label>
                         <select id="custom_role_id" name="custom_role_id">
                             <option value="">Use standard portal permissions</option>
                             @foreach ($customRoles as $customRole)
                                 <option value="{{ $customRole->id }}" data-base-role="{{ $customRole->base_role->value }}"
                                     @selected((string) old('custom_role_id') === (string) $customRole->id)>
                                     {{ $customRole->name }} ({{ $customRole->base_role->label() }})
                                 </option>
                             @endforeach
                         </select>
                         <span class="help">Optional. The selected profile replaces standard permissions for its matching portal.</span>
                         @error('custom_role_id')
                             <span class="error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="status">Account Status <span class="required">*</span></label>
                         <select id="status" name="status" required>
                             <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                             <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                             <option value="suspended" @selected(old('status') === 'suspended')>Suspended</option>
                         </select>
                         @error('status')
                             <span class="error">{{ $message }}</span>
                         @enderror
                     </div>
                 </div>
             </div>

             <div class="section">
                 <div class="section-title">
                     <h2>Account Security</h2>
                     <p>Create a password for the new account.</p>
                 </div>

                 <div class="form-grid">
                     <div class="form-group">
                         <label for="password">Password <span class="required">*</span></label>
                         <div class="password-wrapper">
                             <input type="password" id="password" name="password" minlength="8"
                                 autocomplete="new-password" required placeholder="Minimum 8 characters">
                             <button type="button" class="password-toggle" onclick="togglePassword('password', this)"
                                 aria-label="Show or hide password">👁</button>
                         </div>
                         @error('password')
                             <span class="error">{{ $message }}</span>
                         @enderror
                     </div>

                     <div class="form-group">
                         <label for="password_confirmation">
                             Confirm Password <span class="required">*</span>
                         </label>
                         <div class="password-wrapper">
                             <input type="password" id="password_confirmation" name="password_confirmation"
                                 minlength="8" autocomplete="new-password" required placeholder="Re-enter password">
                             <button type="button" class="password-toggle"
                                 onclick="togglePassword('password_confirmation', this)"
                                 aria-label="Show or hide confirmation">👁</button>
                         </div>
                         <span id="passwordError" class="error"></span>
                     </div>
                 </div>
             </div>

             <div class="form-actions">
                 <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
                 <button type="submit" class="btn btn-primary">Create User</button>
             </div>
         </form>
     </main>

     <script>
         function togglePassword(id, button) {
             const input = document.getElementById(id);
             input.type = input.type === 'password' ? 'text' : 'password';
             button.textContent = input.type === 'password' ? '👁' : '🙈';
         }

         document.getElementById('userForm').addEventListener('submit', function(event) {
             const password = document.getElementById('password').value;
             const confirmation = document.getElementById('password_confirmation').value;
             const error = document.getElementById('passwordError');

             error.textContent = '';

             if (password !== confirmation) {
                 event.preventDefault();
                 error.textContent = 'Passwords do not match.';
             }
         });

         const portalRole = document.getElementById('role');
         const customRole = document.getElementById('custom_role_id');
         const studentEnrollmentGroup = document.getElementById('studentEnrollmentGroup');
         const studentEnrollmentSelect = document.getElementById('student_enrollment_id');
         const studentAccountFields = {
             first_name: document.getElementById('first_name'),
             last_name: document.getElementById('last_name'),
             gender: document.getElementById('gender'),
             date_of_birth: document.getElementById('date_of_birth'),
             email: document.getElementById('email'),
             phone_number: document.getElementById('phone_number'),
         };

         const syncCustomRoleOptions = () => {
             Array.from(customRole.options).forEach((option) => {
                 if (!option.dataset.baseRole) {
                     return;
                 }

                 const matchesPortal = option.dataset.baseRole === portalRole.value;
                 option.hidden = !matchesPortal;
                 option.disabled = !matchesPortal;

                 if (!matchesPortal && option.selected) {
                     customRole.value = '';
                 }
             });
         };

         const syncStudentEnrollmentOptions = () => {
             studentEnrollmentGroup.hidden = portalRole.value !== 'student';
         };

         const fillStudentAccountFields = () => {
             const option = studentEnrollmentSelect.options[studentEnrollmentSelect.selectedIndex];

             if (!option || !option.value) {
                 return;
             }

             const dataKeys = {
                 first_name: 'firstName',
                 last_name: 'lastName',
                 gender: 'gender',
                 date_of_birth: 'dateOfBirth',
                 email: 'email',
                 phone_number: 'phoneNumber',
             };

             Object.entries(studentAccountFields).forEach(([field, input]) => {
                 input.value = option.dataset[dataKeys[field]] || '';
             });
         };

         portalRole.addEventListener('change', syncCustomRoleOptions);
         portalRole.addEventListener('change', syncStudentEnrollmentOptions);
         studentEnrollmentSelect.addEventListener('change', fillStudentAccountFields);
         syncCustomRoleOptions();
         syncStudentEnrollmentOptions();
         if (studentEnrollmentSelect.value) {
             fillStudentAccountFields();
         }
     </script>
 @endsection
