@extends('layouts.admin')
@section('title', 'Create Parent/Guardian')

@section('content')

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Inter, Arial, Helvetica, sans-serif;
        }

        .parent-page {
            background: #f5f7fb;
            color: #1f2937;
            min-height: 100vh;
            padding: 30px;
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

        .parent-page .content {
            max-width: 1200px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-header h2 {
            font-size: 22px;
        }

        .page-header p {
            margin-top: 5px;
            color: #6b7280;
            font-size: 13px;
        }

        .header-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }

        .btn-primary {
            background: #4f46e5;
            color: white !important;
        }

        .btn-secondary {
            background: white;
            color: #374151 !important;
            border: 1px solid #d1d5db;
        }

        .form-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .form-title {
            padding: 18px 22px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        .form-title h3 {
            font-size: 15px;
        }

        .form-title p {
            color: #6b7280;
            font-size: 12px;
            margin-top: 4px;
        }

        .form-body {
            padding: 24px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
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

        .parent-page label {
            font-size: 12px;
            font-weight: 600;
            color: #374151;
        }

        .required {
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
            font-size: 13px;
        }

        .parent-page input:focus,
        .parent-page select:focus,
        .parent-page textarea:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px #eef2ff;
        }

        .parent-page textarea {
            min-height: 100px;
            resize: vertical;
        }

        .help {
            color: #6b7280;
            font-size: 11px;
            line-height: 1.5;
        }

        .field-error {
            color: #dc2626;
            font-size: 11px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding: 20px 24px;
            border-top: 1px solid #e5e7eb;
        }

        .photo-preview {
            display: none;
            width: 90px;
            height: 90px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #e5e7eb;
            margin-top: 8px;
        }

        @media(max-width: 768px) {
            .parent-page {
                padding: 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .form-body {
                padding: 18px;
            }
        }
    </style>

    <div class="parent-page">

        <section class="content">

            <div class="page-header">
                <div>
                    <h2>Create Parent/Guardian</h2>
                    <p>Enter the parent's personal, contact and account information.</p>
                </div>

                <div class="header-buttons">
                    <a href="{{ route('admin.parents.index') }}" class="btn btn-secondary">
                        &larr; Back
                    </a>
                </div>
            </div>

            {{-- Success message --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation errors --}}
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

            <form id="parentForm" action="{{ route('admin.parents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- USER ACCOUNT --}}
                <div class="form-card">

                    <div class="form-title">
                        <h3>Parent Account</h3>
                        <p>Select an existing parent user account to link to this record.</p>
                    </div>

                    <div class="form-body">
                        <div class="form-grid">

                            <div class="form-group full">
                                <label for="user_id">
                                    Parent User Account
                                    <span class="required">*</span>
                                </label>

                                <select id="user_id" name="user_id" data-user-account-select required>
                                    <option value="">Select a parent account</option>

                                    @forelse($users as $user)
                                        <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)
                                            data-first-name="{{ $user->first_name }}"
                                            data-last-name="{{ $user->last_name }}"
                                            data-gender="{{ $user->gender?->value ?? '' }}"
                                            data-date-of-birth="{{ $user->date_of_birth?->format('Y-m-d') }}"
                                            data-email="{{ $user->email }}" data-phone-number="{{ $user->phone_number }}">
                                            {{ trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: $user->name ?? $user->email }}
                                            — {{ $user->email }}
                                        </option>
                                    @empty
                                        <option value="" disabled>
                                            No available parent accounts found
                                        </option>
                                    @endforelse
                                </select>

                                @error('user_id')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror

                                <span class="help">
                                    This links the parent/guardian profile to an existing user whose role is parent.
                                    Create the parent login account first if no eligible account is available.
                                </span>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- PERSONAL INFORMATION --}}
                <div class="form-card">

                    <div class="form-title">
                        <h3>Personal Information</h3>
                        <p>Basic information about the parent or guardian.</p>
                    </div>

                    <div class="form-body">
                        <div class="form-grid">

                            <div class="form-group">
                                <label for="first_name">
                                    First Name <span class="required">*</span>
                                </label>

                                <input type="text" id="first_name" name="first_name" data-user-field="first_name"
                                    value="{{ old('first_name', $users->firstWhere('id', old('user_id'))?->first_name) }}"
                                    placeholder="Enter first name" maxlength="100" required>

                                @error('first_name')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="last_name">
                                    Last Name <span class="required">*</span>
                                </label>

                                <input type="text" id="last_name" name="last_name" data-user-field="last_name"
                                    value="{{ old('last_name', $users->firstWhere('id', old('user_id'))?->last_name) }}"
                                    placeholder="Enter last name" maxlength="100" required>

                                @error('last_name')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="gender">
                                    Gender <span class="required">*</span>
                                </label>

                                <select id="gender" name="gender" data-user-field="gender" required>
                                    <option value="">Select gender</option>

                                    @foreach ($genders as $gender)
                                        @php
                                            $genderValue =
                                                $gender instanceof \BackedEnum ? $gender->value : (string) $gender;

                                            $genderLabel =
                                                $gender instanceof \BackedEnum && method_exists($gender, 'label')
                                                    ? $gender->label()
                                                    : ucfirst(str_replace('_', ' ', $genderValue));
                                        @endphp

                                        <option value="{{ $genderValue }}" @selected(old('gender') === $genderValue)>
                                            {{ $genderLabel }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('gender')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="photo">Photo</label>

                                <input type="file" id="photo" name="photo"
                                    accept="image/jpeg,image/png,image/webp">

                                <img id="photoPreview" class="photo-preview" alt="Selected parent photo preview">

                                @error('photo')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror

                                <span class="help">
                                    Upload a JPG, PNG or WebP image if required.
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="date_of_birth">Date of Birth</label>
                                <input type="date" id="date_of_birth" name="date_of_birth"
                                    data-user-field="date_of_birth"
                                    value="{{ old('date_of_birth', $users->firstWhere('id', old('user_id'))?->date_of_birth?->format('Y-m-d')) }}"
                                    max="{{ now()->subDay()->format('Y-m-d') }}">
                                @error('date_of_birth')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address</label>

                                <input type="email" id="email" data-user-field="email"
                                    value="{{ old('email', $users->firstWhere('id', old('user_id'))?->email) }}"
                                    placeholder="parent@example.com" readonly>

                                <span class="help">
                                    Email is taken from the selected user account.
                                </span>
                            </div>

                            <div class="form-group">
                                <label for="phone_number">
                                    Phone Number <span class="required">*</span>
                                </label>

                                <input type="tel" id="phone_number" name="phone_number" data-user-field="phone_number"
                                    value="{{ old('phone_number') }}" placeholder="08012345678" maxlength="30" required>

                                @error('phone_number')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="occupation">Occupation</label>

                                <select id="occupation" name="occupation">
                                    <option value="">Select occupation</option>

                                    @foreach ($occupations as $occupation)
                                        @php
                                            $occupationValue =
                                                $occupation instanceof \BackedEnum
                                                    ? $occupation->value
                                                    : (string) $occupation;

                                            $occupationLabel =
                                                $occupation instanceof \BackedEnum &&
                                                method_exists($occupation, 'label')
                                                    ? $occupation->label()
                                                    : ucfirst(str_replace('_', ' ', $occupationValue));
                                        @endphp

                                        <option value="{{ $occupationValue }}" @selected(old('occupation') === $occupationValue)>
                                            {{ $occupationLabel }}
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
                                        @php
                                            $statusValue =
                                                $status instanceof \BackedEnum ? $status->value : (string) $status;

                                            $statusLabel =
                                                $status instanceof \BackedEnum && method_exists($status, 'label')
                                                    ? $status->label()
                                                    : ucfirst(str_replace('_', ' ', $statusValue));
                                        @endphp

                                        <option value="{{ $statusValue }}" @selected(old('status', 'active') === $statusValue)>
                                            {{ $statusLabel }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('status')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ADDRESS INFORMATION --}}
                <div class="form-card">

                    <div class="form-title">
                        <h3>Address Information</h3>
                        <p>Parent's residential information.</p>
                    </div>

                    <div class="form-body">
                        <div class="form-grid">

                            <div class="form-group full">
                                <label for="address">Address</label>

                                <textarea id="address" name="address" placeholder="Enter residential address">{{ old('address') }}</textarea>

                                @error('address')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="city">City</label>

                                <input type="text" id="city" name="city" value="{{ old('city') }}"
                                    placeholder="e.g. Abuja">

                                @error('city')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="state">State</label>

                                <input type="text" id="state" name="state" value="{{ old('state') }}"
                                    placeholder="e.g. FCT">

                                @error('state')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ADDITIONAL INFORMATION --}}
                <div class="form-card">

                    <div class="form-title">
                        <h3>Additional Information</h3>
                        <p>Optional notes about this parent or guardian.</p>
                    </div>

                    <div class="form-body">
                        <div class="form-group">
                            <label for="notes">Notes</label>

                            <textarea id="notes" name="notes" placeholder="Add any additional information...">{{ old('notes') }}</textarea>

                            @error('notes')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- FORM ACTIONS --}}
                <div class="form-footer">
                    <a href="{{ route('admin.parents.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary" @disabled($users->isEmpty())>
                        Create Parent/Guardian
                    </button>
                </div>

            </form>

        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const userSelect = document.getElementById('user_id');
            const photoInput = document.getElementById('photo');
            const photoPreview = document.getElementById('photoPreview');

            // Display a preview of the selected photo.
            photoInput.addEventListener('change', function() {
                const file = this.files[0];

                if (!file) {
                    photoPreview.removeAttribute('src');
                    photoPreview.style.display = 'none';
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    alert('Please select an image file.');
                    this.value = '';
                    photoPreview.style.display = 'none';
                    return;
                }

                photoPreview.src = URL.createObjectURL(file);
                photoPreview.style.display = 'block';
            });

            // Ensure a parent user account is selected before submission.
            document.getElementById('parentForm').addEventListener('submit', function(event) {
                if (!userSelect.value) {
                    event.preventDefault();
                    alert('Please select a parent user account.');
                    userSelect.focus();
                }
            });
        });
    </script>
    <script src="{{ asset('admin/user-account-autofill.js') }}" defer></script>

@endsection
