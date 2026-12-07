@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .user-page,
        .user-page * {
            box-sizing: border-box;
        }

        .user-page {
            max-width: 1200px;
            padding: 30px;
            color: #1f2937;
            font-family: Arial, Helvetica, sans-serif;
        }

        .user-page .fa-solid {
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
        }

        .user-page .page-header {
            margin-bottom: 25px;
        }

        .user-page .page-header h1 {
            font-size: 26px;
            margin: 0 0 6px;
        }

        .user-page .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        .user-page .form-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .user-page .section {
            padding: 25px;
            border-bottom: 1px solid #e5e7eb;
        }

        .user-page .section-title {
            margin-bottom: 20px;
        }

        .user-page .section-title h2 {
            font-size: 17px;
            margin: 0;
        }

        .user-page .section-title p {
            color: #6b7280;
            font-size: 13px;
            margin: 5px 0 0;
        }

        .user-page .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .user-page .form-group {
            display: flex;
            flex-direction: column;
        }

        .user-page .form-group label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .user-page .required {
            color: #dc2626;
        }

        .user-page .form-group input,
        .user-page .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
            background: white;
            font-size: 14px;
        }

        .user-page .form-group input:focus,
        .user-page .form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .user-page .form-group input[readonly] {
            background: #f3f4f6;
            cursor: not-allowed;
        }

        .user-page .help {
            color: #6b7280;
            font-size: 12px;
            margin-top: 6px;
        }

        .user-page .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .user-page .password-wrapper {
            position: relative;
        }

        .user-page .password-wrapper input {
            padding-right: 46px;
        }

        .user-page .password-toggle {
            position: absolute;
            top: 50%;
            right: 6px;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
            font-size: 15px;
        }

        .user-page .password-toggle:hover {
            background: #f3f4f6;
            color: #374151;
        }

        .user-page .password-toggle:focus-visible {
            outline: 2px solid #2563eb;
        }

        .user-page .alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .user-page .alert ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        .user-page .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .user-page .alert-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .user-page .form-actions {
            padding: 20px 25px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            background: #fafafa;
        }

        .user-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: 0;
            border-radius: 7px;
            padding: 11px 18px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .user-page .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .user-page .btn-primary:hover {
            background: #1d4ed8;
        }

        .user-page .btn-secondary {
            background: white;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .user-page .btn-secondary:hover {
            background: #f9fafb;
        }

        .user-page .photo-preview {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
            border: 1px solid #e5e7eb;
        }

        @media (max-width: 768px) {
            .user-page {
                padding: 20px 15px;
            }

            .user-page .form-grid {
                grid-template-columns: 1fr;
            }

            .user-page .form-actions {
                flex-direction: column-reverse;
            }

            .user-page .form-actions .btn {
                width: 100%;
            }
        }
    </style>

    <main class="user-page">
        <div class="page-header">
            <h1>Edit User</h1>
            <p>Update the user's account information and access.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="editForm" class="form-card" method="POST" action="{{ route('admin.users.update', $user) }}"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="section">
                <div class="section-title">
                    <h2>Personal Information</h2>
                    <p>Update the user's basic information.</p>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="user_id">User ID</label>
                        <input type="text" id="user_id" value="{{ $user->id }}" readonly>
                    </div>

                    <div class="form-group">
                        <label for="photo">Profile Photo</label>

                        @if ($user->photo)
                            <img class="photo-preview" src="{{ asset('storage/' . $user->photo) }}"
                                alt="Current profile photo">
                        @endif

                        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp">
                        <span class="help">Leave empty to keep the current photo.</span>
                        @error('photo')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="first_name">First Name <span class="required">*</span></label>
                        <input type="text" id="first_name" name="first_name"
                            value="{{ old('first_name', $user->first_name) }}" maxlength="100" required>
                        @error('first_name')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="last_name">Last Name <span class="required">*</span></label>
                        <input type="text" id="last_name" name="last_name"
                            value="{{ old('last_name', $user->last_name) }}" maxlength="100" required>
                        @error('last_name')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone_number">Phone Number</label>
                        <input type="tel" id="phone_number" name="phone_number"
                            value="{{ old('phone_number', $user->phone_number) }}" autocomplete="tel">
                        @error('phone_number')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="">Select gender</option>
                            @foreach (\App\Enums\Gender::cases() as $gender)
                                <option value="{{ $gender->value }}" @selected(old('gender', $user->gender?->value) === $gender->value)>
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
                        <input type="date" id="date_of_birth" name="date_of_birth"
                            value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}"
                            max="{{ now()->subDay()->format('Y-m-d') }}">
                        @error('date_of_birth')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                            maxlength="255" autocomplete="email" required>
                        @error('email')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">
                    <h2>Account Information</h2>
                    <p>Update the user's username, role and status.</p>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="username">Username <span class="required">*</span></label>
                        <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}"
                            minlength="3" maxlength="50" autocomplete="username" required>
                        @error('username')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="role">Portal role</label>
                        <input type="text" id="role" value="{{ $user->role->label() }}" readonly>
                        <span class="help">The user's portal and data scope cannot be changed here.</span>
                    </div>

                    <div class="form-group">
                        <label for="custom_role_id">Custom permission profile</label>
                        <select id="custom_role_id" name="custom_role_id">
                            <option value="">Use standard portal permissions</option>
                            @foreach ($customRoles as $customRole)
                                <option value="{{ $customRole->id }}"
                                    @selected((string) old('custom_role_id', $user->custom_role_id) === (string) $customRole->id)>
                                    {{ $customRole->name }}
                                </option>
                            @endforeach
                        </select>
                        <span class="help">Optional. The selected profile replaces standard permissions for the {{ $user->role->label() }} portal.</span>
                        @error('custom_role_id')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Account Status</label>
                        @php
                            $currentStatus =
                                $user->status instanceof \BackedEnum ? $user->status->value : (string) $user->status;
                            $selectedStatus = old('status', $currentStatus);
                        @endphp
                        @if (auth()->user()->is($user))
                            <input type="text" value="{{ \Illuminate\Support\Str::headline($currentStatus) }}" readonly>
                            <span class="help">You cannot change your own account status.</span>
                        @else
                            <select id="status" name="status" data-original-status="{{ $currentStatus }}" required>
                                @foreach (\App\Enums\UserStatus::cases() as $status)
                                    <option value="{{ $status->value }}" @selected($selectedStatus === $status->value)>
                                        {{ \Illuminate\Support\Str::headline($status->value) }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="help">Changing the status requires a reason and is added to the user's status history.</span>
                            <div id="statusChangeReasonGroup"
                                @if ($selectedStatus === $currentStatus) hidden @endif>
                                <label for="status_change_reason">Reason for status change <span class="required">*</span></label>
                                <textarea id="status_change_reason" name="status_change_reason" maxlength="1000"
                                    @if ($selectedStatus !== $currentStatus) required @endif>{{ old('status_change_reason') }}</textarea>
                                <span class="help">This reason is recorded in the user's status history.</span>
                                @error('status_change_reason')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>
                            @error('status')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        @endif
                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">
                    <h2>Change Password</h2>
                    <p>Leave both fields empty if you do not want to change the password.</p>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="password">New Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" minlength="8"
                                autocomplete="new-password" placeholder="Enter a new password">
                            <button type="button" class="password-toggle" data-target="password"
                                aria-label="Show password" aria-pressed="false">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        <span class="help">Minimum 8 characters.</span>
                        @error('password')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm New Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                minlength="8" autocomplete="new-password" placeholder="Confirm the new password">
                            <button type="button" class="password-toggle" data-target="password_confirmation"
                                aria-label="Show password" aria-pressed="false">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        <span id="passwordError" class="error" role="alert"></span>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                    Save Changes
                </button>
            </div>
        </form>
    </main>

    <script>
        (function() {
            const form = document.getElementById('editForm');
            const password = document.getElementById('password');
            const confirmation = document.getElementById('password_confirmation');
            const errorBox = document.getElementById('passwordError');
            const statusSelect = document.getElementById('status');
            const statusReasonGroup = document.getElementById('statusChangeReasonGroup');
            const statusReason = document.getElementById('status_change_reason');

            if (statusSelect && statusReasonGroup && statusReason) {
                const originalStatus = statusSelect.dataset.originalStatus;
                const syncStatusReason = function() {
                    const statusChanged = statusSelect.value !== originalStatus;
                    statusReasonGroup.hidden = !statusChanged;
                    statusReason.required = statusChanged;
                };

                statusSelect.addEventListener('change', syncStatusReason);
                syncStatusReason();
            }

            document.querySelectorAll('.password-toggle').forEach(function(button) {
                button.addEventListener('click', function() {
                    const input = document.getElementById(button.dataset.target);
                    const icon = button.querySelector('i');
                    const show = input.type === 'password';

                    input.type = show ? 'text' : 'password';
                    icon.classList.toggle('fa-eye', !show);
                    icon.classList.toggle('fa-eye-slash', show);
                    button.setAttribute('aria-pressed', show ? 'true' : 'false');
                    button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                });
            });

            function passwordsMismatch() {
                return (password.value || confirmation.value) && password.value !== confirmation.value;
            }

            [password, confirmation].forEach(function(input) {
                input.addEventListener('input', function() {
                    if (!passwordsMismatch()) {
                        errorBox.textContent = '';
                    }
                });
            });

            form.addEventListener('submit', function(event) {
                errorBox.textContent = '';

                if (passwordsMismatch()) {
                    event.preventDefault();
                    errorBox.textContent = 'Passwords do not match.';
                    confirmation.focus();
                }
            });
        })();
    </script>
@endsection
