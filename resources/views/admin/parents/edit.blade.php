@extends('layouts.admin')
@section('title', 'Edit Parent/Guardian')

@section('content')
    <style>
        .parent-page {
            padding: 30px;
            max-width: 1200px;
            color: #1f2937;
            font-family: Arial, Helvetica, sans-serif;
        }

        .parent-page *,
        .parent-page *::before,
        .parent-page *::after {
            box-sizing: border-box;
        }

        .parent-page a {
            text-decoration: none;
            color: inherit;
        }

        .parent-page button,
        .parent-page input,
        .parent-page select,
        .parent-page textarea {
            font: inherit;
        }

        .parent-page .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .parent-page .page-header h2 {
            font-size: 20px;
        }

        .parent-page .page-header p {
            margin-top: 5px;
            color: #6b7280;
            font-size: 13px;
        }

        .parent-page .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }

        .parent-page .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .parent-page .btn-secondary {
            background: white;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .parent-page .form-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .parent-page .form-title {
            padding: 18px 22px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        .parent-page .form-title h3 {
            font-size: 15px;
        }

        .parent-page .form-title p {
            color: #6b7280;
            font-size: 12px;
            margin-top: 4px;
        }

        .parent-page .form-body {
            padding: 24px;
        }

        .parent-page .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .parent-page .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .parent-page .form-group.full {
            grid-column: 1 / -1;
        }

        .parent-page label {
            font-size: 12px;
            font-weight: 600;
            color: #374151;
        }

        .parent-page .required {
            color: #ef4444;
        }

        .parent-page input,
        .parent-page select,
        .parent-page textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 11px 12px;
            outline: none;
            background: white;
            color: #1f2937;
        }

        .parent-page input:focus,
        .parent-page select:focus,
        .parent-page textarea:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px #eef2ff;
        }

        .parent-page input[readonly] {
            background: #f3f4f6;
        }

        .parent-page textarea {
            min-height: 100px;
            resize: vertical;
        }

        .parent-page .help {
            color: #6b7280;
            font-size: 11px;
            line-height: 1.5;
        }

        .parent-page .field-error {
            color: #dc2626;
            font-size: 12px;
        }

        .parent-page .account-status {
            padding: 15px;
            border-radius: 8px;
            background: #f0fdf4;
            color: #166534;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .parent-page .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .parent-page .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .parent-page .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .parent-page .form-footer {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding: 20px 24px;
            border-top: 1px solid #e5e7eb;
        }

        .parent-page .photo-preview {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
            border: 1px solid #e5e7eb;
            margin-bottom: 8px;
        }

        .parent-page .password-wrapper {
            position: relative;
        }

        .parent-page .password-wrapper input {
            padding-right: 48px;
        }

        .parent-page .show-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .parent-page {
                padding: 18px;
            }

            .parent-page .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .parent-page .form-grid {
                grid-template-columns: 1fr;
            }

            .parent-page .form-group.full {
                grid-column: auto;
            }

            .parent-page .form-body {
                padding: 18px;
            }

            .parent-page .form-footer {
                padding: 18px;
            }
        }
    </style>

    <main class="parent-page">

        <div class="page-header">
            <div>
                <h2>Edit Parent/Guardian</h2>
                <p>Update the parent/guardian's information below.</p>
            </div>

            <a href="{{ route('admin.parents.show', $parentGuardian) }}" class="btn btn-secondary">
                &larr; Back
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
                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="editParentForm" action="{{ route('admin.parents.update', $parentGuardian) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Personal information --}}
            <div class="form-card">
                <div class="form-title">
                    <h3>Personal Information</h3>
                    <p>Update the parent's profile information.</p>
                </div>

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="parent_id">Parent ID</label>
                            <input type="text" id="parent_id"
                                value="{{ $parentGuardian->parent_id ?? $parentGuardian->id }}" readonly>
                            <span class="help">
                                This identifier is displayed for reference only.
                            </span>
                        </div>

                        <div class="form-group">
                            <label for="user_id">
                                Portal Account <span class="required">*</span>
                            </label>

                            <select id="user_id" name="user_id" required>
                                <option value="">Select parent account</option>

                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" data-email="{{ $user->email }}"
                                        data-first-name="{{ $user->first_name }}" data-last-name="{{ $user->last_name }}"
                                        @selected((string) old('user_id', $parentGuardian->user_id) === (string) $user->id)>
                                        {{ trim($user->first_name . ' ' . $user->last_name) }}
                                        — {{ $user->email }}
                                    </option>
                                @endforeach
                            </select>

                            <span class="help">
                                Only parent accounts not linked to another parent profile are listed.
                            </span>

                            @error('user_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="first_name">
                                First Name <span class="required">*</span>
                            </label>
                            <input type="text" id="first_name" name="first_name"
                                value="{{ old('first_name', $parentGuardian->first_name) }}" maxlength="255" required>
                            @error('first_name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="last_name">
                                Last Name <span class="required">*</span>
                            </label>
                            <input type="text" id="last_name" name="last_name"
                                value="{{ old('last_name', $parentGuardian->last_name) }}" maxlength="255" required>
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

                                @foreach ($genders as $gender)
                                    <option value="{{ $gender->value }}" @selected(old('gender', $parentGuardian->gender?->value ?? $parentGuardian->gender) === $gender->value)>
                                        {{ method_exists($gender, 'label') ? $gender->label() : ucfirst($gender->value) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('gender')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="date_of_birth">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth"
                                value="{{ old('date_of_birth', $parentGuardian->date_of_birth?->format('Y-m-d')) }}"
                                max="{{ now()->subDay()->format('Y-m-d') }}">
                            @error('date_of_birth')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" value="{{ old('email', $parentGuardian->user?->email) }}"
                                readonly>
                            <span class="help">
                                The email belongs to the selected user account.
                            </span>
                        </div>

                        <div class="form-group">
                            <label for="phone_number">
                                Phone Number
                            </label>
                            <input type="tel" id="phone_number" name="phone_number"
                                value="{{ old('phone_number', $parentGuardian->phone_number) }}" maxlength="30">
                            @error('phone_number')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="occupation">Occupation</label>
                            <select id="occupation" name="occupation">
                                <option value="">Select occupation</option>

                                @foreach ($occupations as $occupation)
                                    <option value="{{ $occupation->value }}" @selected(old('occupation', $parentGuardian->occupation?->value ?? $parentGuardian->occupation) === $occupation->value)>
                                        {{ method_exists($occupation, 'label') ? $occupation->label() : ucfirst(str_replace('_', ' ', $occupation->value)) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('occupation')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $parentGuardian->status?->value ?? $parentGuardian->status) === $status->value)>
                                        {{ method_exists($status, 'label') ? $status->label() : ucfirst(str_replace('_', ' ', $status->value)) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('status')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label for="photo">Profile Photo</label>

                            @if ($parentGuardian->photo)
                                <img id="photoPreview" class="photo-preview"
                                    src="{{ asset('storage/' . $parentGuardian->photo) }}" alt="Parent profile photo">
                            @else
                                <img id="photoPreview" class="photo-preview" src="" alt="Photo preview"
                                    style="display: none;">
                            @endif

                            <input type="file" id="photo" name="photo" accept="image/*">

                            <span class="help">
                                Select a new image only if you want to replace the current photo.
                            </span>

                            @error('photo')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Address information --}}
            <div class="form-card">
                <div class="form-title">
                    <h3>Address Information</h3>
                </div>

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group full">
                            <label for="address">Address</label>
                            <textarea id="address" name="address" maxlength="1000">{{ old('address', $parentGuardian->address) }}</textarea>

                            @error('address')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city"
                                value="{{ old('city', $parentGuardian->city ?? '') }}" maxlength="100">
                            @error('city')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="state">State</label>
                            <input type="text" id="state" name="state"
                                value="{{ old('state', $parentGuardian->state ?? '') }}" maxlength="100">
                            @error('state')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Account security --}}
            <div class="form-card">
                <div class="form-title">
                    <h3>Account Security</h3>
                    <p>Change the parent's portal password only when necessary.</p>
                </div>

                <div class="form-body">
                    <div class="account-status">
                        ✓ The portal password is managed by the linked user account.
                        Leave both password fields blank to keep the current password.
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="password">New Password</label>

                            <div class="password-wrapper">
                                <input type="password" id="password" name="password" minlength="8"
                                    autocomplete="new-password" placeholder="Leave blank to keep current password">
                                <button type="button" class="show-password" data-target="password"
                                    aria-label="Show or hide new password">👁</button>
                            </div>

                            <span class="help">
                                Password changes must be processed securely by the server.
                            </span>

                            @error('password')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Confirm New Password</label>

                            <div class="password-wrapper">
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    minlength="8" autocomplete="new-password" placeholder="Confirm new password">
                                <button type="button" class="show-password" data-target="password_confirmation"
                                    aria-label="Show or hide password confirmation">👁</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Additional information --}}
            <div class="form-card">
                <div class="form-title">
                    <h3>Additional Information</h3>
                </div>

                <div class="form-body">
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" maxlength="2000">{{ old('notes', $parentGuardian->notes ?? '') }}</textarea>

                        @error('notes')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-footer">
                <a href="{{ route('admin.parents.show', $parentGuardian) }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>
            </div>
        </form>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const userSelect = document.getElementById('user_id');
            const emailInput = document.getElementById('email');
            const firstNameInput = document.getElementById('first_name');
            const lastNameInput = document.getElementById('last_name');
            const photoInput = document.getElementById('photo');
            const photoPreview = document.getElementById('photoPreview');
            const passwordInput = document.getElementById('password');
            const confirmationInput = document.getElementById('password_confirmation');
            const form = document.getElementById('editParentForm');

            // Update the read-only email when the linked account changes.
            if (userSelect) {
                userSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];

                    emailInput.value = selectedOption.dataset.email || '';

                    // Only fill names automatically when the fields are empty.
                    if (!firstNameInput.value.trim()) {
                        firstNameInput.value = selectedOption.dataset.firstName || '';
                    }

                    if (!lastNameInput.value.trim()) {
                        lastNameInput.value = selectedOption.dataset.lastName || '';
                    }
                });
            }

            // Preview the selected profile photo.
            if (photoInput && photoPreview) {
                photoInput.addEventListener('change', function() {
                    const file = this.files && this.files[0];

                    if (!file) {
                        return;
                    }

                    if (!file.type.startsWith('image/')) {
                        alert('Please select a valid image file.');
                        this.value = '';
                        return;
                    }

                    photoPreview.src = URL.createObjectURL(file);
                    photoPreview.style.display = 'block';
                });
            }

            // Show or hide passwords.
            document.querySelectorAll('.parent-page .show-password').forEach(function(button) {
                button.addEventListener('click', function() {
                    const input = document.getElementById(this.dataset.target);

                    if (!input) {
                        return;
                    }

                    input.type = input.type === 'password' ? 'text' : 'password';
                    this.textContent = input.type === 'password' ? '👁' : '🙈';
                });
            });

            // Client-side convenience check; server validation is still required.
            form.addEventListener('submit', function(event) {
                if (passwordInput.value && passwordInput.value !== confirmationInput.value) {
                    event.preventDefault();
                    alert('The new password and confirmation do not match.');
                    confirmationInput.focus();
                }
            });
        });
    </script>
@endsection
