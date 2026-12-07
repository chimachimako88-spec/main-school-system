@extends('layouts.admin')

@section('title', 'Edit Staff')


<style>
    .staff-form-page {
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
        --text: #1f2937;
        --muted: #6b7280;
        --border: #e5e7eb;
        --danger: #dc2626;

        padding: 30px;
        color: var(--text);
    }

    .staff-form-page *,
    .staff-form-page *::before,
    .staff-form-page *::after {
        box-sizing: border-box;
    }

    .staff-form-page .breadcrumb {
        font-size: 13px;
        color: var(--muted);
        margin-bottom: 25px;
    }

    .staff-form-page .card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .staff-form-page .card-header {
        padding: 20px;
        border-bottom: 1px solid var(--border);
    }

    .staff-form-page .card-header h3 {
        font-size: 17px;
        margin: 0 0 5px;
    }

    .staff-form-page .card-header p {
        font-size: 13px;
        color: var(--muted);
        margin: 0;
    }

    .staff-form-page .form-body {
        padding: 25px;
    }

    .staff-form-page .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .staff-form-page .form-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .staff-form-page .form-group.full {
        grid-column: 1 / -1;
    }

    .staff-form-page label {
        font-size: 13px;
        font-weight: 600;
        margin: 0 0 7px;
    }

    .staff-form-page .required {
        color: var(--danger);
    }

    .staff-form-page input,
    .staff-form-page select,
    .staff-form-page textarea {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        outline: none;
        font-size: 13px;
        background: #fff;
    }

    .staff-form-page input:focus,
    .staff-form-page select:focus,
    .staff-form-page textarea:focus {
        border-color: var(--primary);
    }

    .staff-form-page .has-error {
        border-color: var(--danger);
    }

    .staff-form-page textarea {
        min-height: 100px;
        resize: vertical;
    }

    .staff-form-page .help {
        color: var(--muted);
        font-size: 11px;
        margin-top: 5px;
    }

    .staff-form-page .field-error {
        color: var(--danger);
        font-size: 12px;
        margin-top: 5px;
    }

    .staff-form-page .photo-preview {
        display: none;
        width: 90px;
        height: 90px;
        margin-top: 10px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid var(--border);
    }

    .staff-form-page .form-footer {
        padding: 18px 25px;
        background: #f9fafb;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .staff-form-page .btn {
        border: none;
        cursor: pointer;
        text-decoration: none;
        padding: 11px 17px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
    }

    .staff-form-page .btn-primary {
        background: var(--primary);
        color: #fff;
    }

    .staff-form-page .btn-primary:hover {
        background: var(--primary-dark);
    }

    .staff-form-page .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .staff-form-page .alert {
        padding: 14px 16px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-size: 13px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .staff-form-page .alert ul {
        margin: 8px 0 0 18px;
        padding: 0;
    }

    @media (max-width: 750px) {
        .staff-form-page {
            padding: 18px;
        }

        .staff-form-page .form-grid {
            grid-template-columns: 1fr;
        }

        .staff-form-page .form-group.full {
            grid-column: auto;
        }

        .staff-form-page .form-footer {
            flex-direction: column-reverse;
        }

        .staff-form-page .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>


@section('content')

    @php
        // Display text for an enum case: uses label() when the enum has one
        $label = fn($case) => method_exists($case, 'label')
            ? $case->label()
            : \Illuminate\Support\Str::headline($case->name);

        // Works whether a value is cast to an enum or stored as a plain string
        $raw = fn($value) => $value instanceof \BackedEnum ? $value->value : (string) $value;

        // <input type="date"> needs Y-m-d
        $dateOfBirth = $staff->date_of_birth
            ? \Illuminate\Support\Carbon::parse($staff->date_of_birth)->format('Y-m-d')
            : null;
    @endphp

    <div class="staff-form-page">

        <div class="breadcrumb">
            Administration / Staff / <strong>Edit Staff</strong>
        </div>

        @if ($errors->any())
            <div class="alert" role="alert">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Posts to StaffController@update --}}
        <form method="POST" action="{{ route('admin.staff.update', $staff) }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            {{-- LOGIN ACCOUNT --}}
            <div class="card">
                <div class="card-header">
                    <h3>Login Account</h3>
                    <p>The staff login account linked to this profile.</p>
                </div>

                <div class="form-body">
                    <div class="form-grid">
                        <div class="form-group full">
                            <label for="user_id">Link User Account</label>

                            <select id="user_id" name="user_id" class="@error('user_id') has-error @enderror">
                                <option value="">No linked account</option>

                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected((string) old('user_id', $staff->user_id) === (string) $user->id)>
                                        {{ $user->full_name }} — {{ $user->email }}
                                    </option>
                                @endforeach
                            </select>

                            <span class="help">
                                Only staff accounts without a profile, plus the one linked to this profile, are listed.
                            </span>
                            @error('user_id')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- PERSONAL --}}
            <div class="card">
                <div class="card-header">
                    <h3>Personal Information</h3>
                    <p>Enter the staff member's personal details.</p>
                </div>

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="staff_id">Staff ID</label>
                            <input type="text" id="staff_id" value="{{ $staff->staff_no }}" readonly
                                style="background:#f3f4f6;cursor:not-allowed">
                            <span class="help">Generated automatically and cannot be changed.</span>
                        </div>

                        <div class="form-group">
                            <label for="first_name">First Name <span class="required">*</span></label>
                            <input type="text" id="first_name" name="first_name"
                                value="{{ old('first_name', $staff->first_name) }}"
                                class="@error('first_name') has-error @enderror" placeholder="Enter first name"
                                maxlength="100" required>
                            @error('first_name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="last_name">Last Name <span class="required">*</span></label>
                            <input type="text" id="last_name" name="last_name"
                                value="{{ old('last_name', $staff->last_name) }}"
                                class="@error('last_name') has-error @enderror" placeholder="Enter last name"
                                maxlength="100" required>
                            @error('last_name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="gender">Gender <span class="required">*</span></label>
                            <select id="gender" name="gender" class="@error('gender') has-error @enderror" required>
                                <option value="">Select gender</option>
                                @foreach ($genders as $gender)
                                    <option value="{{ $gender->value }}" @selected(old('gender', $raw($staff->gender)) === $gender->value)>
                                        {{ $label($gender) }}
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
                                value="{{ old('date_of_birth', $dateOfBirth) }}"
                                class="@error('date_of_birth') has-error @enderror">
                            @error('date_of_birth')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="country_of_origin">Nationality / Country of Origin</label>
                            <input type="text" id="country_of_origin" name="country_of_origin"
                                value="{{ old('country_of_origin', $staff->country_of_origin) }}"
                                class="@error('country_of_origin') has-error @enderror" maxlength="100">
                            @error('country_of_origin')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="photo">Profile Photo</label>
                            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
                                class="@error('photo') has-error @enderror">
                            <span class="help">JPG, PNG or WebP. Leave empty to keep the current photo.</span>
                            @if ($staff->photo)
                                <img src="{{ asset('storage/' . $staff->photo) }}" alt="Current photo"
                                    class="photo-preview" style="display:block">
                            @endif
                            <img id="photoPreview" class="photo-preview" alt="New photo preview">
                            @error('photo')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- CONTACT --}}
            <div class="card">
                <div class="card-header">
                    <h3>Contact &amp; Address</h3>
                    <p>Enter the staff member's contact information.</p>
                </div>

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email"
                                value="{{ old('email', $staff->email) }}" class="@error('email') has-error @enderror"
                                placeholder="staff@example.com" maxlength="255" required>
                            @error('email')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="phone_number">Phone Number <span class="required">*</span></label>
                            <input type="tel" id="phone_number" name="phone_number"
                                value="{{ old('phone_number', $staff->phone_number) }}"
                                class="@error('phone_number') has-error @enderror" placeholder="08012345678" required>
                            @error('phone_number')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="alt_number">Alternate Phone</label>
                            <input type="tel" id="alt_number" name="alt_number"
                                value="{{ old('alt_number', $staff->alt_number) }}"
                                class="@error('alt_number') has-error @enderror">
                            @error('alt_number')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group"></div>

                        <div class="form-group full">
                            <label for="address">Address</label>
                            <textarea id="address" name="address" class="@error('address') has-error @enderror"
                                placeholder="Enter residential address">{{ old('address', $staff->address) }}</textarea>
                            @error('address')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city" value="{{ old('city', $staff->city) }}"
                                class="@error('city') has-error @enderror">
                            @error('city')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="state">State</label>
                            <input type="text" id="state" name="state"
                                value="{{ old('state', $staff->state) }}" class="@error('state') has-error @enderror">
                            @error('state')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- EMPLOYMENT --}}
            <div class="card">
                <div class="card-header">
                    <h3>Employment Information</h3>
                    <p>Enter the staff member's employment details.</p>
                </div>

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="department">Department <span class="required">*</span></label>
                            <select id="department" name="department" class="@error('department') has-error @enderror"
                                required>
                                <option value="">Select department</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->value }}" @selected(old('department', $raw($staff->department)) === $department->value)>
                                        {{ $label($department) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('department')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="position">Position <span class="required">*</span></label>
                            <input type="text" id="position" name="position"
                                value="{{ old('position', $staff->position) }}"
                                class="@error('position') has-error @enderror" placeholder="e.g. Administrative Officer"
                                maxlength="100" required>
                            @error('position')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="qualification">Qualification</label>
                            <input type="text" id="qualification" name="qualification"
                                value="{{ old('qualification', $staff->qualification) }}"
                                class="@error('qualification') has-error @enderror"
                                placeholder="e.g. B.Sc Business Administration" maxlength="150">
                            @error('qualification')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="employment_type">Employment Type <span class="required">*</span></label>
                            <select id="employment_type" name="employment_type"
                                class="@error('employment_type') has-error @enderror" required>
                                <option value="">Select type</option>
                                @foreach ($employmentTypes as $type)
                                    <option value="{{ $type->value }}" @selected(old('employment_type', $raw($staff->employment_type)) === $type->value)>
                                        {{ $label($type) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('employment_type')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">Status <span class="required">*</span></label>
                            <select id="status" name="status" class="@error('status') has-error @enderror" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $raw($staff->status)) === $status->value)>
                                        {{ $label($status) }}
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

            {{-- NOTES --}}
            <div class="card">
                <div class="card-header">
                    <h3>Additional Notes</h3>
                </div>

                <div class="form-body">
                    <textarea id="note" name="note" class="@error('note') has-error @enderror"
                        placeholder="Enter additional notes...">{{ old('note', $staff->note) }}</textarea>
                    @error('note')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="card">
                <div class="form-footer">
                    <a href="{{ route('admin.staff.show', $staff) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>

        </form>
    </div>

@endsection

@push('scripts')
    <script>
        // Show a small preview of the chosen photo
        document.addEventListener('DOMContentLoaded', function() {
            var input = document.getElementById('photo');
            var preview = document.getElementById('photoPreview');

            if (!input || !preview) {
                return;
            }

            input.addEventListener('change', function() {
                var file = this.files && this.files[0];

                if (!file || !/^image\/(jpeg|png|webp)$/.test(file.type)) {
                    this.value = '';
                    preview.removeAttribute('src');
                    preview.style.display = 'none';
                    return;
                }

                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            });
        });
    </script>
@endpush
