@extends($layout)

@section('title', 'My Profile')

@section('content')

    <link rel="stylesheet" href="{{ asset('admin/profile/edit.css') }}">

    @php
        // Display text for an enum case: uses label() when the enum has one
        $label = fn($case) => method_exists($case, 'label')
            ? $case->label()
            : \Illuminate\Support\Str::headline($case->name);

        $photoUrl = $user->photo ? asset('storage/' . $user->photo) : null;
        $initials = strtoupper(mb_substr($user->first_name, 0, 1) . mb_substr($user->last_name, 0, 1));

        // Profile completion: how many of these details are filled in
        $completionFields = [
            'photo' => 'profile photo',
            'phone_number' => 'phone number',
            'gender' => 'gender',
            'date_of_birth' => 'date of birth',
        ];

        $missing = collect($completionFields)->filter(fn($name, $field) => blank($user->{$field}));
        $completion = (int) round(((count($completionFields) - $missing->count()) / count($completionFields)) * 100);

        $genderValue = old('gender', $user->gender instanceof \BackedEnum ? $user->gender->value : $user->gender);
    @endphp

    <div class="page profile-edit-page">

        {{-- PAGE HEADER --}}
        <div class="page-header">
            <h1>My Profile</h1>
            <p>Manage your personal information and account details.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                Please fix the errors below and try again.
            </div>
        @endif

        {{-- PROFILE HEADER --}}
        <div class="profile-header">

            <div class="profile-main">

                @if ($photoUrl)
                    <img src="{{ $photoUrl }}" alt="{{ $user->full_name }}" class="profile-photo" id="photoPreview">
                @else
                    <div class="profile-photo" id="photoPlaceholder"
                        style="display:flex;align-items:center;justify-content:center;font-weight:600;">
                        {{ $initials }}
                    </div>
                    <img src="" alt="" class="profile-photo" id="photoPreview" hidden>
                @endif

                <div class="profile-info">
                    <h2>{{ $user->full_name }}</h2>
                    <p>{{ $user->email }}</p>
                    <span class="role-badge">{{ $user->role_label }}</span>
                </div>

            </div>

            <div class="profile-actions">
                <a href="{{ route('profile.show') }}" class="btn btn-secondary">View Profile</a>
                <a href="#profileForm" class="btn btn-primary">Edit Profile</a>
                <a href="{{ route('account.password.edit') }}" class="btn btn-secondary">Change Password</a>
                <a href="{{ route('account.settings.edit') }}" class="btn btn-secondary">Portal Settings</a>
            </div>

        </div>

        {{-- MAIN CONTENT --}}
        <div class="profile-grid">

            {{-- LEFT COLUMN --}}
            <div>

                {{-- PERSONAL INFORMATION (editable) --}}
                <form id="profileForm" method="POST" action="{{ route('profile.update') }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card">

                        <div class="card-header">
                            <h3>Personal Information</h3>
                            <p>Your personal and contact information.</p>
                        </div>

                        <div class="card-body">

                            <div class="info-grid">

                                <div class="info-item">
                                    <label class="info-label" for="first_name">First Name</label>
                                    <input type="text" id="first_name" name="first_name"
                                        class="info-value @error('first_name') is-invalid @enderror"
                                        value="{{ old('first_name', $user->first_name) }}" maxlength="100" required>
                                    @error('first_name')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label class="info-label" for="last_name">Last Name</label>
                                    <input type="text" id="last_name" name="last_name"
                                        class="info-value @error('last_name') is-invalid @enderror"
                                        value="{{ old('last_name', $user->last_name) }}" maxlength="100" required>
                                    @error('last_name')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label class="info-label" for="email">Email Address</label>
                                    <input type="email" id="email" name="email"
                                        class="info-value @error('email') is-invalid @enderror"
                                        value="{{ old('email', $user->email) }}" maxlength="255" required>
                                    @error('email')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label class="info-label" for="username">Username</label>
                                    <input type="text" id="username" name="username"
                                        class="info-value @error('username') is-invalid @enderror"
                                        value="{{ old('username', $user->username) }}" minlength="3" maxlength="50"
                                        required>
                                    @error('username')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label class="info-label" for="phone_number">Phone Number</label>
                                    <input type="tel" id="phone_number" name="phone_number"
                                        class="info-value @error('phone_number') is-invalid @enderror"
                                        value="{{ old('phone_number', $user->phone_number) }}"
                                        placeholder="+234 801 234 5678">
                                    @error('phone_number')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label class="info-label" for="gender">Gender</label>
                                    <select id="gender" name="gender"
                                        class="info-value @error('gender') is-invalid @enderror">
                                        <option value="">Select gender</option>

                                        @foreach (\App\Enums\Gender::cases() as $gender)
                                            <option value="{{ $gender->value }}" @selected($genderValue === $gender->value)>
                                                {{ $label($gender) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('gender')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label class="info-label" for="date_of_birth">Date of Birth</label>
                                    <input type="date" id="date_of_birth" name="date_of_birth"
                                        class="info-value @error('date_of_birth') is-invalid @enderror"
                                        value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}"
                                        max="{{ now()->subDay()->format('Y-m-d') }}">
                                    @error('date_of_birth')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label class="info-label" for="photo">Profile Photo</label>
                                    <input type="file" id="photo" name="photo"
                                        class="info-value @error('photo') is-invalid @enderror"
                                        accept="image/jpeg,image/png,image/webp">
                                    <small>JPG, PNG or WebP, up to 2 MB.</small>
                                    @error('photo')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>

                            <div class="profile-actions" style="margin-top:20px;">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                <a href="{{ route('profile.edit') }}" class="btn btn-secondary">Reset</a>
                            </div>

                        </div>

                    </div>

                </form>

                {{-- ACCOUNT INFORMATION (read-only) --}}
                <div class="card">

                    <div class="card-header">
                        <h3>Account Information</h3>
                        <p>Information about your school system account. Only an administrator can change these.</p>
                    </div>

                    <div class="card-body">

                        <div class="account-item">
                            <span class="account-label">User ID</span>
                            <span class="account-value">#{{ $user->id }}</span>
                        </div>

                        <div class="account-item">
                            <span class="account-label">Role</span>
                            <span class="account-value">{{ $user->role_label }}</span>
                        </div>

                        <div class="account-item">
                            <span class="account-label">Account Status</span>
                            <span class="account-value">
                                <span class="status">{{ $user->status_label }}</span>
                            </span>
                        </div>

                        <div class="account-item">
                            <span class="account-label">Date Joined</span>
                            <span class="account-value">{{ $user->created_at?->format('j F Y') }}</span>
                        </div>

                    </div>

                </div>

            </div>

            {{-- RIGHT COLUMN --}}
            <div>

                {{-- PROFILE COMPLETION --}}
                <div class="card">

                    <div class="card-header">
                        <h3>Profile Completion</h3>
                        <p>Complete your profile information.</p>
                    </div>

                    <div class="card-body">

                        <div class="completion">

                            <div class="completion-header">
                                <span>Profile completed</span>
                                <strong>{{ $completion }}%</strong>
                            </div>

                            <div class="progress">
                                <div class="progress-bar" style="width: {{ $completion }}%"></div>
                            </div>

                        </div>

                        <p style="font-size: 12px; color: var(--muted); line-height: 1.6;">
                            @if ($missing->isEmpty())
                                Your profile is complete.
                            @else
                                Add your {{ $missing->values()->join(', ', ' and ') }} to complete your profile.
                            @endif
                        </p>

                    </div>

                </div>

                {{-- SECURITY --}}
                <div class="card">

                    <div class="card-header">
                        <h3>Security</h3>
                        <p>Manage your account security.</p>
                    </div>

                    <div class="card-body">

                        <div class="security-item">

                            <div class="security-info">
                                <h4>Password</h4>
                                <p>Use a strong password you don't use anywhere else.</p>
                            </div>

                            <a href="{{ route('account.password.edit') }}" class="security-link">Change</a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Live preview of the chosen photo, and a 2 MB check before uploading --}}
    <script>
        (function() {
            var input = document.getElementById('photo');
            var preview = document.getElementById('photoPreview');
            var placeholder = document.getElementById('photoPlaceholder');

            if (!input || !preview) {
                return;
            }

            input.addEventListener('change', function() {
                var file = input.files && input.files[0];

                if (!file) {
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('The photo must not be larger than 2 MB.');
                    input.value = '';
                    return;
                }

                preview.src = URL.createObjectURL(file);
                preview.hidden = false;

                if (placeholder) {
                    placeholder.hidden = true;
                }
            });
        })();
    </script>

@endsection
