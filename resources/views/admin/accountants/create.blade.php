@extends('layouts.admin')

@section('title', 'Create Accountant')


<style>
    .accountant-form-page {
        padding: 24px;
        color: #1f2937;
    }

    .accountant-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .accountant-form-header h1 {
        margin: 0 0 6px;
        font-size: 26px;
        font-weight: 700;
    }

    .accountant-form-header p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
    }

    .accountant-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #fff;
        color: #374151;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }

    .accountant-back-btn:hover {
        background: #f3f4f6;
    }

    .accountant-form-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .accountant-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e5e7eb;
    }

    .accountant-card-header h2 {
        margin: 0 0 5px;
        font-size: 18px;
        font-weight: 700;
    }

    .accountant-card-header p {
        margin: 0;
        color: #6b7280;
        font-size: 13px;
    }

    .accountant-form-body {
        padding: 24px;
    }

    .accountant-section {
        margin-bottom: 30px;
    }

    .accountant-section:last-child {
        margin-bottom: 0;
    }

    .accountant-section-title {
        margin: 0 0 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
    }

    .accountant-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .accountant-field {
        min-width: 0;
    }

    .accountant-field.full-width {
        grid-column: 1 / -1;
    }

    .accountant-field label {
        display: block;
        margin-bottom: 8px;
        color: #374151;
        font-size: 13px;
        font-weight: 600;
    }

    .accountant-field label span {
        color: #dc2626;
    }

    .accountant-field input,
    .accountant-field select,
    .accountant-field textarea {
        width: 100%;
        min-height: 44px;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #111827;
        font: inherit;
        font-size: 14px;
        box-sizing: border-box;
    }

    .accountant-field textarea {
        min-height: 110px;
        resize: vertical;
    }

    .accountant-field input:focus,
    .accountant-field select:focus,
    .accountant-field textarea:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .accountant-field input[type="file"] {
        padding: 9px;
    }

    .accountant-field .field-help {
        display: block;
        margin-top: 6px;
        color: #6b7280;
        font-size: 12px;
    }

    .accountant-field .field-error {
        display: block;
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .accountant-alert {
        padding: 14px 16px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-size: 14px;
    }

    .accountant-alert.error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .accountant-photo-preview {
        display: none;
        width: 100px;
        height: 100px;
        margin-top: 12px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
    }

    .accountant-form-footer {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        padding: 20px 24px;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
    }

    .accountant-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        min-height: 42px;
        padding: 10px 18px;
        border: 1px solid transparent;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }

    .accountant-btn-primary {
        background: #2563eb;
        color: #fff;
    }

    .accountant-btn-primary:hover {
        background: #1d4ed8;
    }

    .accountant-btn-secondary {
        background: #fff;
        color: #374151;
        border-color: #d1d5db;
    }

    .accountant-btn-secondary:hover {
        background: #f3f4f6;
    }

    @media (max-width: 700px) {
        .accountant-form-page {
            padding: 14px;
        }

        .accountant-form-grid {
            grid-template-columns: 1fr;
        }

        .accountant-field.full-width {
            grid-column: auto;
        }

        .accountant-form-body {
            padding: 18px;
        }

        .accountant-form-footer {
            padding: 16px 18px;
        }
    }
</style>

@section('content')
    <div class="accountant-form-page">

        <div class="accountant-form-header">
            <div>
                <h1>Create Accountant</h1>
                <p>Add an accountant's personal, employment, department, and contact information.</p>
            </div>

            <a href="{{ route('admin.accountants.index') }}" class="accountant-back-btn">
                <span aria-hidden="true">&larr;</span>
                Back to Accountants
            </a>
        </div>

        @if ($errors->any())
            <div class="accountant-alert error">
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="accountant-alert error">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.accountants.store') }}" method="POST" enctype="multipart/form-data"
            class="accountant-form-card">
            @csrf

            <div class="accountant-card-header">
                <h2>Accountant Information</h2>
                <p>Fields marked with <span style="color:#dc2626;">*</span> are required.</p>
            </div>

            <div class="accountant-form-body">

                {{-- Login Account --}}
                <section class="accountant-section">
                    <h3 class="accountant-section-title">Login Account</h3>

                    <div class="accountant-form-grid">
                        <div class="accountant-field full-width">
                            <label for="user_id">Link User Account</label>

                            <select name="user_id" id="user_id" data-user-account-select>
                                <option value="">No linked account</option>

                                @foreach ($users ?? collect() as $user)
                                    <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)
                                        data-first-name="{{ $user->first_name }}" data-last-name="{{ $user->last_name }}"
                                        data-gender="{{ $user->gender?->value ?? '' }}"
                                        data-date-of-birth="{{ $user->date_of_birth?->format('Y-m-d') }}"
                                        data-email="{{ $user->email }}" data-phone-number="{{ $user->phone_number }}">
                                        {{ $user->full_name }} — {{ $user->email }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="field-help">
                                Select an existing user account if the accountant should sign in through it.
                            </small>

                            @error('user_id')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </section>

                <section class="accountant-section">
                    <h3 class="accountant-section-title">Accountant Number</h3>
                    <p class="field-help">Generated automatically when the accountant is saved.</p>
                </section>

                {{-- Personal Information --}}
                <section class="accountant-section">
                    <h3 class="accountant-section-title">Personal Information</h3>

                    <div class="accountant-form-grid">
                        <div class="accountant-field">
                            <label for="first_name">First Name <span>*</span></label>
                            <input type="text" name="first_name" id="first_name" data-user-field="first_name"
                                value="{{ old('first_name') }}" placeholder="Enter first name" required maxlength="255">
                            @error('first_name')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="last_name">Last Name <span>*</span></label>
                            <input type="text" name="last_name" id="last_name" data-user-field="last_name"
                                value="{{ old('last_name') }}" placeholder="Enter last name" required maxlength="255">
                            @error('last_name')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="gender">Gender</label>
                            <select name="gender" id="gender" data-user-field="gender">
                                <option value="">Select gender</option>

                                @foreach (\App\Enums\Gender::cases() as $gender)
                                    <option value="{{ $gender->value }}" @selected(old('gender') === $gender->value)>
                                        {{ $gender->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('gender')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="date_of_birth">Date of Birth</label>
                            <input type="date" name="date_of_birth" id="date_of_birth" data-user-field="date_of_birth"
                                value="{{ old('date_of_birth') }}">
                            @error('date_of_birth')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="country_of_origin">Country of Origin</label>
                            <input type="text" name="country_of_origin" id="country_of_origin"
                                value="{{ old('country_of_origin') }}" placeholder="e.g. Nigeria" maxlength="255">
                            @error('country_of_origin')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="photo">Profile Photo</label>
                            <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp">
                            <small class="field-help">Accepted formats: JPG, PNG, WebP.</small>
                            <img id="photoPreview" class="accountant-photo-preview" alt="Photo preview">

                            @error('photo')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- Contact Information --}}
                <section class="accountant-section">
                    <h3 class="accountant-section-title">Contact Information</h3>

                    <div class="accountant-form-grid">
                        <div class="accountant-field">
                            <label for="email">Email Address <span>*</span></label>
                            <input type="email" name="email" id="email" data-user-field="email"
                                value="{{ old('email') }}" placeholder="accountant@example.com" required
                                maxlength="255">
                            @error('email')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="phone_number">Phone Number</label>
                            <input type="tel" name="phone_number" id="phone_number" data-user-field="phone_number"
                                value="{{ old('phone_number') }}" placeholder="Enter phone number">
                            @error('phone_number')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="alt_number">Alternative Phone Number</label>
                            <input type="tel" name="alt_number" id="alt_number" value="{{ old('alt_number') }}"
                                placeholder="Enter alternative number">
                            @error('alt_number')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="city">City</label>
                            <input type="text" name="city" id="city" value="{{ old('city') }}"
                                placeholder="Enter city" maxlength="255">
                            @error('city')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="state">State</label>
                            <input type="text" name="state" id="state" value="{{ old('state') }}"
                                placeholder="Enter state" maxlength="255">
                            @error('state')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field full-width">
                            <label for="address">Residential Address</label>
                            <textarea name="address" id="address" placeholder="Enter full residential address">{{ old('address') }}</textarea>
                            @error('address')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- Employment and Department --}}
                <section class="accountant-section">
                    <h3 class="accountant-section-title">Employment &amp; Department</h3>

                    <div class="accountant-form-grid">
                        <div class="accountant-field">
                            <label for="department">Department <span>*</span></label>

                            <select name="department" id="department" required>
                                <option value="">Select department</option>

                                @foreach ($departments as $department)
                                    <option value="{{ $department->value }}" @selected(old('department') === $department->value)>
                                        {{ $department->label() }}
                                    </option>
                                @endforeach
                            </select>

                            @error('department')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="position">Position</label>
                            <input type="text" name="position" id="position" value="{{ old('position') }}"
                                placeholder="e.g. Senior Accountant" maxlength="255">
                            @error('position')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="qualification">Qualification</label>
                            <input type="text" name="qualification" id="qualification"
                                value="{{ old('qualification') }}" placeholder="e.g. B.Sc. Accounting" maxlength="255">
                            @error('qualification')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="specialization">Specialization</label>
                            <input type="text" name="specialization" id="specialization"
                                value="{{ old('specialization') }}" placeholder="e.g. Financial Accounting"
                                maxlength="255">
                            @error('specialization')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field">
                            <label for="status">Status <span>*</span></label>
                            <select name="status" id="status" required>
                                <option value="">Select status</option>

                                @foreach ($statuses ?? [] as $status)
                                    @php
                                        $statusValue = $status instanceof \BackedEnum ? $status->value : $status;
                                        $statusLabel =
                                            $status instanceof \BackedEnum
                                                ? (method_exists($status, 'label')
                                                    ? $status->label()
                                                    : ucfirst((string) $status->value))
                                                : ucfirst(str_replace('_', ' ', (string) $status));
                                    @endphp

                                    <option value="{{ $statusValue }}" @selected((string) old('status', 'active') === (string) $statusValue)>
                                        {{ $statusLabel }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="accountant-field full-width">
                            <label for="note">Additional Notes</label>
                            <textarea name="note" id="note" placeholder="Enter any additional information">{{ old('note') }}</textarea>
                            @error('note')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </section>

            </div>

            <div class="accountant-form-footer">
                <a href="{{ route('admin.accountants.index') }}" class="accountant-btn accountant-btn-secondary">
                    Cancel
                </a>

                <button type="reset" class="accountant-btn accountant-btn-secondary">
                    Reset Form
                </button>

                <button type="submit" class="accountant-btn accountant-btn-primary">
                    Save Accountant
                </button>
            </div>
        </form>
    </div>
    <script src="{{ asset('admin/user-account-autofill.js') }}" defer></script>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const photoInput = document.getElementById('photo');
            const photoPreview = document.getElementById('photoPreview');

            if (!photoInput || !photoPreview) {
                return;
            }

            photoInput.addEventListener('change', function() {
                const file = this.files && this.files[0];

                if (!file) {
                    photoPreview.removeAttribute('src');
                    photoPreview.style.display = 'none';
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {
                    this.value = '';
                    photoPreview.removeAttribute('src');
                    photoPreview.style.display = 'none';
                    alert('Please select a JPG, PNG, or WebP image.');
                    return;
                }

                photoPreview.src = URL.createObjectURL(file);
                photoPreview.style.display = 'block';
            });
        });
    </script>
@endpush
