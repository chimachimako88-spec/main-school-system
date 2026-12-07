@extends('layouts.admin')

@section('title', 'Edit Teacher')

@section('content')

    <style>
        .teacher-edit {
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .teacher-edit * {
            box-sizing: border-box;
        }

        .teacher-edit a {
            text-decoration: none;
            color: inherit;
        }

        .teacher-edit .content {
            padding: 28px 30px;
            max-width: 1250px;
            margin: 0 auto;
        }

        .teacher-edit .breadcrumb {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .teacher-edit .breadcrumb a {
            color: #2563eb;
        }

        .teacher-edit .page-heading {
            margin-bottom: 22px;
        }

        .teacher-edit .page-heading h1 {
            font-size: 25px;
            margin: 0;
        }

        .teacher-edit .page-heading p {
            font-size: 13px;
            color: #6b7280;
            margin-top: 6px;
        }

        .teacher-edit .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .teacher-edit .card-header {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .teacher-edit .card-header h2 {
            font-size: 17px;
            margin: 0;
        }

        .teacher-edit .card-header p {
            color: #6b7280;
            font-size: 12px;
            margin: 5px 0 0;
        }

        .teacher-edit .card-body {
            padding: 22px;
        }

        .teacher-edit .form-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .teacher-edit .form-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .teacher-edit .full {
            grid-column: 1 / -1;
        }

        .teacher-edit label {
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }

        .teacher-edit input,
        .teacher-edit select,
        .teacher-edit textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 11px 12px;
            outline: none;
            color: #374151;
            background: #fff;
            font-size: 13px;
        }

        .teacher-edit input,
        .teacher-edit select {
            min-height: 43px;
        }

        .teacher-edit textarea {
            min-height: 100px;
            resize: vertical;
        }

        .teacher-edit input:focus,
        .teacher-edit select:focus,
        .teacher-edit textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
        }

        .teacher-edit input[readonly] {
            background: #f3f4f6;
            color: #6b7280;
        }

        .teacher-edit .help {
            color: #6b7280;
            font-size: 11px;
            margin-top: 6px;
            line-height: 1.5;
        }

        .teacher-edit .error {
            color: #dc2626;
            font-size: 11px;
            margin-top: 6px;
        }

        .teacher-edit .is-invalid {
            border-color: #dc2626;
        }

        .teacher-edit .password-note {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #9a3412;
            border-radius: 8px;
            padding: 13px;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .teacher-edit .form-footer {
            padding: 20px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
        }

        .teacher-edit .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .teacher-edit .btn-primary {
            background: #2563eb;
            color: white;
        }

        .teacher-edit .btn-primary:hover {
            background: #1d4ed8;
        }

        .teacher-edit .btn-light {
            background: #f3f4f6;
            color: #374151;
        }

        .teacher-edit .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .teacher-edit .alert-success {
            background: #d1fae5;
            color: #065f46;
        }

        .teacher-edit .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .teacher-edit .photo-preview {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            margin-bottom: 10px;
        }

        @media(max-width: 900px) {
            .teacher-edit .form-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 700px) {
            .teacher-edit .content {
                padding: 20px 15px;
            }

            .teacher-edit .form-grid {
                grid-template-columns: 1fr;
            }

            .teacher-edit .full {
                grid-column: auto;
            }

            .teacher-edit .card-body {
                padding: 17px;
            }
        }
    </style>

    <div class="teacher-edit">
        <section class="content">

            <div class="breadcrumb">
                <a href="{{ route('admin.teachers.index') }}">Teachers</a>
                &nbsp;/&nbsp; Edit Teacher
            </div>

            <div class="page-heading">
                <h1>Edit Teacher</h1>
                <p>Update the teacher's profile and employment information.</p>
            </div>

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
                    <ul style="margin:8px 0 0 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="editTeacherForm" action="{{ route('admin.teachers.update', $teacher) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- TEACHER IDENTIFICATION --}}

                <div class="card">
                    <div class="card-header">
                        <h2>Teacher Identification</h2>
                        <p>Teacher profile reference.</p>
                    </div>

                    <div class="card-body">
                        <div class="form-grid">

                            <div class="form-group">
                                <label for="employment_number">Teacher Number</label>
                                <input id="employment_number" value="{{ $teacher->employment_number }}" readonly>
                                <span class="help">
                                    Generated automatically and cannot be changed.
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="user_id">Linked User Account</label>

                                <select name="user_id" id="user_id" class="@error('user_id') is-invalid @enderror">
                                    <option value="">No linked user account</option>

                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" @selected((string) old('user_id', $teacher->user_id) === (string) $user->id)>
                                            {{ trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: $user->name }}
                                            — {{ $user->email }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('user_id')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="staff_id">Linked Staff Record</label>

                                <select name="staff_id" id="staff_id" class="@error('staff_id') is-invalid @enderror">
                                    <option value="">No staff record</option>

                                    @foreach ($staffMembers as $staff)
                                        <option value="{{ $staff->id }}" @selected((string) old('staff_id', $teacher->staff_id) === (string) $staff->id)>
                                            {{ trim(($staff->first_name ?? '') . ' ' . ($staff->last_name ?? '')) ?: 'Staff #' . $staff->id }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('staff_id')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- PERSONAL INFORMATION --}}

                <div class="card">
                    <div class="card-header">
                        <h2>Personal Information</h2>
                        <p>Teacher personal and contact details.</p>
                    </div>

                    <div class="card-body">
                        <div class="form-grid">

                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" name="first_name" id="first_name"
                                    value="{{ old('first_name', $teacher->first_name) }}" required
                                    autocomplete="given-name" class="@error('first_name') is-invalid @enderror">
                                @error('first_name')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" name="last_name" id="last_name"
                                    value="{{ old('last_name', $teacher->last_name) }}" required autocomplete="family-name"
                                    class="@error('last_name') is-invalid @enderror">
                                @error('last_name')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select name="gender" id="gender" required
                                    class="@error('gender') is-invalid @enderror">
                                    <option value="">Select gender</option>

                                    @foreach ($genders as $gender)
                                        <option value="{{ $gender->value }}" @selected(old('gender', $teacher->gender instanceof \BackedEnum ? $teacher->gender->value : $teacher->gender) === $gender->value)>
                                            {{ method_exists($gender, 'label') ? $gender->label() : \Illuminate\Support\Str::headline($gender->value) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('gender')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="date_of_birth">Date of Birth</label>
                                <input type="date" name="date_of_birth" id="date_of_birth"
                                    value="{{ old('date_of_birth', $teacher->date_of_birth ? \Illuminate\Support\Carbon::parse($teacher->date_of_birth)->format('Y-m-d') : '') }}"
                                    class="@error('date_of_birth') is-invalid @enderror">
                                @error('date_of_birth')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email"
                                    value="{{ old('email', $teacher->email ?? $teacher->user?->email) }}" required
                                    autocomplete="email" class="@error('email') is-invalid @enderror">
                                @error('email')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                                <span class="help">
                                    Ensure your TeacherRequest and update logic handle the correct email field.
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="phone_number">Phone Number</label>
                                <input type="tel" name="phone_number" id="phone_number"
                                    value="{{ old('phone_number', $teacher->phone_number ?? $teacher->user?->phone_number) }}"
                                    autocomplete="tel" class="@error('phone_number') is-invalid @enderror">
                                @error('phone_number')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group full">
                                <label for="photo">Teacher Photo</label>

                                @if ($teacher->photo)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($teacher->photo) }}"
                                        alt="Current teacher photo" class="photo-preview">
                                @endif

                                <input type="file" name="photo" id="photo" accept="image/*"
                                    class="@error('photo') is-invalid @enderror">

                                <span class="help">
                                    Leave this empty to keep the current photo.
                                </span>

                                @error('photo')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- PASSWORD INFORMATION --}}

                <div class="card">
                    <div class="card-header">
                        <h2>Change Password</h2>
                        <p>Passwords should be managed through the linked user account.</p>
                    </div>

                    <div class="card-body">
                        <div class="password-note">
                            <strong>Security:</strong>
                            This controller does not update the linked user's password.
                            Do not add a password field here unless you also implement
                            validated password updates in the controller and request.
                        </div>

                        <p class="help">
                            To change a teacher's login password, use a dedicated password
                            update flow that securely hashes the new password in the users table.
                        </p>
                    </div>
                </div>

                {{-- PROFESSIONAL INFORMATION --}}

                <div class="card">
                    <div class="card-header">
                        <h2>Professional Information</h2>
                        <p>Teacher department and employment details.</p>
                    </div>

                    <div class="card-body">
                        <div class="form-grid">

                            <div class="form-group">
                                <label for="department">Department</label>
                                <input type="text" name="department" id="department"
                                    value="{{ old('department', $teacher->department) }}"
                                    class="@error('department') is-invalid @enderror">
                                @error('department')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="employment_type">Employment Type</label>
                                <select name="employment_type" id="employment_type" required
                                    class="@error('employment_type') is-invalid @enderror">
                                    <option value="">Select employment type</option>

                                    @foreach ($employmentTypes as $employmentType)
                                        <option value="{{ $employmentType->value }}" @selected(old('employment_type', $teacher->employment_type instanceof \BackedEnum ? $teacher->employment_type->value : $teacher->employment_type) === $employmentType->value)>
                                            {{ method_exists($employmentType, 'label') ? $employmentType->label() : \Illuminate\Support\Str::headline($employmentType->value) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('employment_type')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="@error('status') is-invalid @enderror">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}" @selected(old('status', $teacher->status instanceof \BackedEnum ? $teacher->status->value : $teacher->status) === $status->value)>
                                            {{ method_exists($status, 'label') ? $status->label() : \Illuminate\Support\Str::headline($status->value) }}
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

                <div class="card">
                    <div class="form-footer">
                        <a href="{{ route('admin.teachers.index') }}" class="btn btn-light">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Save Changes
                        </button>
                    </div>
                </div>

            </form>

        </section>
    </div>

@endsection
