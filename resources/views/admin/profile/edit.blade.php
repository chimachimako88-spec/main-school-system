@extends('layouts.admin')

@section('title', 'My Profile')

@section('content')

    @php
        $label = fn($case) => method_exists($case, 'label')
            ? $case->label()
            : \Illuminate\Support\Str::headline($case->name);

        $photoUrl = $user->photo ? asset('storage/' . $user->photo) : null;

        $initials = strtoupper(mb_substr($user->first_name ?? '', 0, 1) . mb_substr($user->last_name ?? '', 0, 1));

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

    <style>
        .profile-page {
            --profile-primary: #2563eb;
            --profile-primary-dark: #1d4ed8;
            --profile-text: #111827;
            --profile-muted: #6b7280;
            --profile-border: #e5e7eb;
            --profile-background: #f5f7fb;
            --profile-card: #ffffff;
            width: 100%;
            min-width: 0;
            padding: 28px;
            color: var(--profile-text);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            box-sizing: border-box;
        }

        .profile-page *,
        .profile-page *::before,
        .profile-page *::after {
            box-sizing: border-box;
        }

        .profile-page a {
            text-decoration: none;
        }

        .profile-page .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 24px;
        }

        .profile-page .page-heading h1 {
            margin: 0 0 8px;
            font-size: 27px;
            line-height: 1.3;
            font-weight: 750;
            letter-spacing: -0.7px;
        }

        .profile-page .page-heading p {
            margin: 0;
            color: var(--profile-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .profile-page .breadcrumb {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            margin-bottom: 12px;
            color: var(--profile-muted);
            font-size: 12px;
        }

        .profile-page .breadcrumb a {
            color: var(--profile-primary);
        }

        .profile-page .breadcrumb .separator {
            color: #9ca3af;
        }

        .profile-page .alert {
            padding: 14px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        .profile-page .alert-success {
            background: #ecfdf5;
            color: #047857;
            border-color: #a7f3d0;
        }

        .profile-page .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .profile-page .alert ul {
            padding-left: 20px;
            margin: 8px 0 0;
        }

        .profile-page .profile-hero {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            padding: 25px;
            margin-bottom: 24px;
            background: var(--profile-card);
            border: 1px solid var(--profile-border);
            border-radius: 16px;
            box-shadow: 0 4px 15px rgb(15 23 42 / 3%);
        }

        .profile-page .profile-main {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .profile-page .profile-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 88px;
            height: 88px;
            object-fit: cover;
            border: 4px solid #eff6ff;
            border-radius: 50%;
            background: #dbeafe;
            color: var(--profile-primary-dark);
            font-size: 27px;
            font-weight: 750;
            letter-spacing: 1px;
        }

        .profile-page .profile-info {
            min-width: 0;
        }

        .profile-page .profile-info h2 {
            margin: 0 0 7px;
            font-size: 21px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .profile-page .profile-info>p {
            margin: 0 0 11px;
            color: var(--profile-muted);
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .profile-page .role-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 11px;
            border-radius: 7px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: 0.35px;
        }

        .profile-page .profile-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .profile-page .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s ease, border-color .2s ease,
                transform .2s ease;
        }

        .profile-page .btn:hover {
            transform: translateY(-1px);
        }

        .profile-page .btn-primary {
            color: #fff;
            background: var(--profile-primary);
            border-color: var(--profile-primary);
        }

        .profile-page .btn-primary:hover {
            background: var(--profile-primary-dark);
            border-color: var(--profile-primary-dark);
        }

        .profile-page .btn-secondary {
            color: #374151;
            background: #fff;
            border-color: #d1d5db;
        }

        .profile-page .btn-secondary:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }

        .profile-page .btn:focus-visible,
        .profile-page input:focus-visible,
        .profile-page select:focus-visible,
        .profile-page a:focus-visible {
            outline: 3px solid rgb(37 99 235 / 22%);
            outline-offset: 2px;
        }

        .profile-page .profile-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.8fr) minmax(270px, 1fr);
            align-items: start;
            gap: 22px;
        }

        .profile-page .profile-column {
            display: grid;
            gap: 22px;
            min-width: 0;
        }

        .profile-page .card {
            overflow: hidden;
            background: var(--profile-card);
            border: 1px solid var(--profile-border);
            border-radius: 14px;
            box-shadow: 0 4px 15px rgb(15 23 42 / 3%);
        }

        .profile-page .card-header {
            padding: 21px 23px;
            border-bottom: 1px solid #eef0f4;
        }

        .profile-page .card-header h3 {
            margin: 0 0 6px;
            font-size: 15px;
            font-weight: 750;
        }

        .profile-page .card-header p {
            margin: 0;
            color: var(--profile-muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .profile-page .card-body {
            padding: 23px;
        }

        .profile-page .section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-page .section-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border-radius: 9px;
            background: #eff6ff;
            color: var(--profile-primary);
            font-size: 17px;
        }

        .profile-page .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 21px 18px;
        }

        .profile-page .info-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 0;
        }

        .profile-page .info-item label {
            color: #374151;
            font-size: 12px;
            font-weight: 700;
        }

        .profile-page .info-value {
            width: 100%;
            min-width: 0;
            min-height: 44px;
            padding: 11px 12px;
            color: #111827;
            background: #fff;
            border: 1px solid #dfe3eb;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .profile-page .info-value:hover {
            border-color: #c4cbd6;
        }

        .profile-page .info-value:focus {
            outline: none;
            border-color: var(--profile-primary);
            box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
        }

        .profile-page input[type="file"].info-value {
            padding: 7px;
            font-size: 11px;
        }

        .profile-page input[type="file"]::file-selector-button {
            padding: 7px 10px;
            margin-right: 9px;
            border: none;
            border-radius: 6px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .profile-page .field-help {
            margin: -2px 0 0;
            color: var(--profile-muted);
            font-size: 11px;
            line-height: 1.5;
        }

        .profile-page .field-error {
            color: #dc2626;
            font-size: 11px;
            line-height: 1.5;
        }

        .profile-page .input-invalid {
            border-color: #ef4444 !important;
            background: #fffafa;
        }

        .profile-page .form-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            padding-top: 22px;
            margin-top: 24px;
            border-top: 1px solid #eef0f4;
        }

        .profile-page .account-list {
            display: grid;
        }

        .profile-page .account-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            padding: 15px 0;
            border-bottom: 1px solid #eef0f4;
        }

        .profile-page .account-item:first-child {
            padding-top: 0;
        }

        .profile-page .account-item:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .profile-page .account-label {
            color: var(--profile-muted);
            font-size: 12px;
        }

        .profile-page .account-value {
            text-align: right;
            color: #1f2937;
            font-size: 12px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .profile-page .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 20px;
            background: #ecfdf5;
            color: #047857;
            font-size: 10px;
            font-weight: 750;
        }

        .profile-page .status::before {
            width: 6px;
            height: 6px;
            content: "";
            border-radius: 50%;
            background: currentColor;
        }

        .profile-page .completion-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 13px;
        }

        .profile-page .completion-top span {
            color: #4b5563;
            font-size: 12px;
        }

        .profile-page .completion-top strong {
            color: var(--profile-primary);
            font-size: 23px;
            font-weight: 800;
        }

        .profile-page .progress-track {
            height: 9px;
            overflow: hidden;
            border-radius: 20px;
            background: #e5e7eb;
        }

        .profile-page .progress-bar {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #2563eb, #60a5fa);
            transition: width .3s ease;
        }

        .profile-page .completion-note {
            margin: 15px 0 0;
            color: var(--profile-muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .profile-page .completion-tasks {
            display: grid;
            gap: 12px;
            margin-top: 18px;
        }

        .profile-page .completion-task {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #4b5563;
            font-size: 12px;
        }

        .profile-page .task-indicator {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #f3f4f6;
            color: #9ca3af;
            font-size: 11px;
            font-weight: 800;
        }

        .profile-page .completion-task.is-complete .task-indicator {
            background: #dcfce7;
            color: #15803d;
        }

        .profile-page .security-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
        }

        .profile-page .security-info {
            min-width: 0;
        }

        .profile-page .security-info h4 {
            margin: 0 0 7px;
            font-size: 13px;
            font-weight: 750;
        }

        .profile-page .security-info p {
            margin: 0;
            color: var(--profile-muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .profile-page .security-link {
            flex-shrink: 0;
            padding: 8px 11px;
            border: 1px solid #bfdbfe;
            border-radius: 7px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 750;
            transition: background .2s ease;
        }

        .profile-page .security-link:hover {
            background: #dbeafe;
        }

        .profile-page .account-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 18px;
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            line-height: 1.7;
        }

        .profile-page .account-note span {
            color: #6b7280;
            flex-shrink: 0;
        }

        .profile-page .btn:disabled {
            opacity: .65;
            cursor: not-allowed;
            transform: none;
        }

        @media (max-width: 1100px) {
            .profile-page {
                padding: 22px;
            }

            .profile-page .profile-grid {
                grid-template-columns: minmax(0, 1.5fr) minmax(245px, 1fr);
                gap: 18px;
            }

            .profile-page .profile-hero {
                align-items: flex-start;
            }
        }

        @media (max-width: 850px) {
            .profile-page .profile-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .profile-page .profile-column {
                gap: 18px;
            }

            .profile-page .profile-hero {
                flex-wrap: wrap;
            }

            .profile-page .profile-actions {
                width: 100%;
            }
        }

        @media (max-width: 560px) {
            .profile-page {
                padding: 15px;
            }

            .profile-page .page-heading h1 {
                font-size: 23px;
            }

            .profile-page .profile-hero {
                padding: 18px;
            }

            .profile-page .profile-main {
                align-items: flex-start;
                gap: 13px;
            }

            .profile-page .profile-avatar {
                width: 66px;
                height: 66px;
                font-size: 21px;
            }

            .profile-page .profile-info h2 {
                font-size: 17px;
            }

            .profile-page .profile-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .profile-page .profile-actions .btn {
                padding: 10px 8px;
                font-size: 11px;
            }

            .profile-page .card-header,
            .profile-page .card-body {
                padding: 17px;
            }

            .profile-page .info-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 17px;
            }

            .profile-page .account-item {
                gap: 10px;
            }

            .profile-page .security-item {
                flex-wrap: wrap;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .profile-page *,
            .profile-page *::before,
            .profile-page *::after {
                transition: none !important;
            }
        }
    </style>

    <div class="profile-page">

        {{-- PAGE HEADER --}}
        <div class="page-heading">
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('profile.show') }}">Account</a>
                    <span class="separator">/</span>
                    <span>My Profile</span>
                </div>

                <h1>My Profile</h1>
                <p>Manage your personal information and account details.</p>
            </div>
        </div>

        {{-- FLASH MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success" role="status">
                <strong>Success:</strong> {{ session('success') }}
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

        {{-- PROFILE HEADER --}}
        <section class="profile-hero">
            <div class="profile-main">
                @if ($photoUrl)
                    <img src="{{ $photoUrl }}" alt="Profile photo of {{ $user->full_name }}" class="profile-avatar"
                        id="photoPreview">

                    <div class="profile-avatar" id="photoPlaceholder" hidden>{{ $initials ?: 'U' }}</div>
                @else
                    <div class="profile-avatar" id="photoPlaceholder">
                        {{ $initials ?: 'U' }}
                    </div>

                    <img src="" alt="Profile photo preview" class="profile-avatar" id="photoPreview" hidden>
                @endif

                <div class="profile-info">
                    <h2>{{ $user->full_name ?: trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) }}</h2>
                    <p>{{ $user->email }}</p>
                    <span class="role-badge">{{ $user->role_label }}</span>
                </div>
            </div>

            <div class="profile-actions">
                <a href="#profileForm" class="btn btn-primary">
                    Edit Profile
                </a>

                <a href="{{ route('password.change') }}" class="btn btn-secondary">
                    Change Password
                </a>
            </div>
        </section>

        {{-- MAIN PROFILE GRID --}}
        <div class="profile-grid">

            {{-- LEFT COLUMN --}}
            <div class="profile-column">

                {{-- PERSONAL INFORMATION --}}
                <form id="profileForm" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <section class="card">
                        <div class="card-header">
                            <div class="section-heading">
                                <div class="section-icon" aria-hidden="true">&#9998;</div>
                                <div>
                                    <h3>Personal Information</h3>
                                    <p>Update your personal details and contact information.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="info-grid">

                                <div class="info-item">
                                    <label for="first_name">First Name <span aria-hidden="true">*</span></label>
                                    <input type="text" id="first_name" name="first_name"
                                        class="info-value @error('first_name') input-invalid @enderror"
                                        value="{{ old('first_name', $user->first_name) }}" maxlength="100"
                                        autocomplete="given-name" required>
                                    @error('first_name')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label for="last_name">Last Name <span aria-hidden="true">*</span></label>
                                    <input type="text" id="last_name" name="last_name"
                                        class="info-value @error('last_name') input-invalid @enderror"
                                        value="{{ old('last_name', $user->last_name) }}" maxlength="100"
                                        autocomplete="family-name" required>
                                    @error('last_name')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label for="email">Email Address <span aria-hidden="true">*</span></label>
                                    <input type="email" id="email" name="email"
                                        class="info-value @error('email') input-invalid @enderror"
                                        value="{{ old('email', $user->email) }}" maxlength="255" autocomplete="email"
                                        required>
                                    @error('email')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label for="username">Username <span aria-hidden="true">*</span></label>
                                    <input type="text" id="username" name="username"
                                        class="info-value @error('username') input-invalid @enderror"
                                        value="{{ old('username', $user->username) }}" minlength="3" maxlength="50"
                                        autocomplete="username" required>
                                    @error('username')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label for="phone_number">Phone Number</label>
                                    <input type="tel" id="phone_number" name="phone_number"
                                        class="info-value @error('phone_number') input-invalid @enderror"
                                        value="{{ old('phone_number', $user->phone_number) }}"
                                        placeholder="+234 801 234 5678" autocomplete="tel">
                                    @error('phone_number')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label for="gender">Gender</label>
                                    <select id="gender" name="gender"
                                        class="info-value @error('gender') input-invalid @enderror">
                                        <option value="">Select gender</option>

                                        @foreach (\App\Enums\Gender::cases() as $gender)
                                            <option value="{{ $gender->value }}" @selected((string) $genderValue === (string) $gender->value)>
                                                {{ $label($gender) }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('gender')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label for="date_of_birth">Date of Birth</label>
                                    <input type="date" id="date_of_birth" name="date_of_birth"
                                        class="info-value @error('date_of_birth') input-invalid @enderror"
                                        value="{{ old('date_of_birth', $user->date_of_birth ? \Illuminate\Support\Carbon::parse($user->date_of_birth)->format('Y-m-d') : '') }}"
                                        max="{{ now()->subDay()->format('Y-m-d') }}">
                                    @error('date_of_birth')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="info-item">
                                    <label for="photo">Profile Photo</label>
                                    <input type="file" id="photo" name="photo"
                                        class="info-value @error('photo') input-invalid @enderror"
                                        accept="image/jpeg,image/png,image/webp">
                                    <small class="field-help">JPG, PNG or WebP. Maximum file size: 2 MB.</small>

                                    @error('photo')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary" id="saveProfileBtn">
                                    Save Changes
                                </button>

                                <a href="{{ route('profile.edit') }}" class="btn btn-secondary">
                                    Reset
                                </a>
                            </div>
                        </div>
                    </section>
                </form>

                {{-- ACCOUNT INFORMATION --}}
                <section class="card">
                    <div class="card-header">
                        <div class="section-heading">
                            <div class="section-icon" aria-hidden="true">&#9881;</div>
                            <div>
                                <h3>Account Information</h3>
                                <p>Details associated with your school system account.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="account-list">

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
                                <span class="account-value">
                                    {{ $user->created_at?->format('j F Y') ?? 'Not available' }}
                                </span>
                            </div>

                        </div>

                        <div class="account-note">
                            <span aria-hidden="true">&#9432;</span>
                            <span>Your account ID, role and account status are managed by the school system. Contact an
                                administrator if any of these details need to be changed.</span>
                        </div>
                    </div>
                </section>

            </div>

            {{-- RIGHT COLUMN --}}
            <div class="profile-column">

                {{-- PROFILE COMPLETION --}}
                <section class="card">
                    <div class="card-header">
                        <div class="section-heading">
                            <div class="section-icon" aria-hidden="true">&#10003;</div>
                            <div>
                                <h3>Profile Completion</h3>
                                <p>Keep your personal information up to date.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="completion-top">
                            <span>Profile completed</span>
                            <strong>{{ $completion }}%</strong>
                        </div>

                        <div class="progress-track" role="progressbar" aria-label="Profile completion" aria-valuemin="0"
                            aria-valuemax="100" aria-valuenow="{{ $completion }}">
                            <div class="progress-bar" style="width: {{ $completion }}%"></div>
                        </div>

                        <p class="completion-note">
                            @if ($missing->isEmpty())
                                Your profile is complete. All required profile details have been provided.
                            @else
                                Add your {{ $missing->values()->join(', ', ' and ') }} to complete your profile.
                            @endif
                        </p>

                        <div class="completion-tasks">
                            @foreach ($completionFields as $field => $description)
                                @php
                                    $isComplete = !blank($user->{$field});
                                @endphp

                                <div class="completion-task {{ $isComplete ? 'is-complete' : '' }}">
                                    <span class="task-indicator" aria-hidden="true">
                                        {{ $isComplete ? '✓' : '!' }}
                                    </span>
                                    <span>{{ \Illuminate\Support\Str::headline($description) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                {{-- SECURITY --}}
                <section class="card">
                    <div class="card-header">
                        <div class="section-heading">
                            <div class="section-icon" aria-hidden="true">&#128274;</div>
                            <div>
                                <h3>Security</h3>
                                <p>Protect your account and personal information.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="security-item">
                            <div class="security-info">
                                <h4>Password</h4>
                                <p>Use a strong, unique password to help keep your account secure.</p>
                            </div>

                            <a href="{{ route('password.change') }}" class="security-link">
                                Change
                            </a>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>

    <script>
        (() => {
            const input = document.getElementById('photo');
            const preview = document.getElementById('photoPreview');
            const placeholder = document.getElementById('photoPlaceholder');
            const form = document.getElementById('profileForm');
            const saveButton = document.getElementById('saveProfileBtn');

            if (input && preview) {
                let currentObjectUrl = null;

                input.addEventListener('change', () => {
                    const file = input.files && input.files[0];

                    if (!file) {
                        return;
                    }

                    const allowedTypes = [
                        'image/jpeg',
                        'image/png',
                        'image/webp'
                    ];

                    if (!allowedTypes.includes(file.type)) {
                        alert('Please select a JPG, PNG or WebP image.');
                        input.value = '';
                        return;
                    }

                    if (file.size > 2 * 1024 * 1024) {
                        alert('The profile photo must not be larger than 2 MB.');
                        input.value = '';
                        return;
                    }

                    if (currentObjectUrl) {
                        URL.revokeObjectURL(currentObjectUrl);
                    }

                    currentObjectUrl = URL.createObjectURL(file);
                    preview.src = currentObjectUrl;
                    preview.hidden = false;

                    if (placeholder) {
                        placeholder.hidden = true;
                    }
                });

                window.addEventListener('beforeunload', () => {
                    if (currentObjectUrl) {
                        URL.revokeObjectURL(currentObjectUrl);
                    }
                });
            }

            if (form && saveButton) {
                form.addEventListener('submit', (event) => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        form.reportValidity();
                        return;
                    }

                    saveButton.disabled = true;
                    saveButton.textContent = 'Saving...';
                });
            }
        })();
    </script>

@endsection
