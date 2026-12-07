@extends('layouts.admin')

@section('title', 'User Details')

@section('content')
    <link rel="stylesheet" href="{{ asset('admin/user/show.css') }}">
    <link rel="stylesheet" href="https://cloudflare.com">


    <div class="user-details-page">
        <div class="details-content">

            {{-- Page Header --}}
            <header class="details-header">
                <div>
                    <span class="details-eyebrow">ADMINISTRATION / USER MANAGEMENT</span>
                    <h1>User Details</h1>
                    <p>View personal information, account details, and security settings.</p>
                </div>

                <div class="details-header-actions">
                    <a href="{{ route('admin.users.index') }}" class="details-btn btn-light">
                        Back
                    </a>

                    <a href="{{ route('admin.users.edit', $user) }}" class="details-btn btn-primary">
                        Edit
                    </a>
                </div>
            </header>

            @php
                $firstName = $user->first_name ?? '';
                $lastName = $user->last_name ?? '';
                $fullName = trim($firstName . ' ' . $lastName);
                $password = $user->password ?? '';

                $roleValue = $user->role instanceof \BackedEnum ? $user->role->value : $user->role;

                $statusValue = $user->status instanceof \BackedEnum ? $user->status->value : $user->status;

                $roleValue = strtolower((string) $roleValue);
                $statusValue = strtolower((string) $statusValue);

                $statusLabels = [
                    'active' => 'Active',
                    'is_active' => 'Active',
                    'inactive' => 'Inactive',
                    'suspended' => 'Suspended',
                ];

                $roleLabel = $user->role_label;

                $statusLabel = $statusLabels[$statusValue] ?? ucfirst(str_replace('_', ' ', $statusValue));

                $isActive = in_array($statusValue, ['active', 'is_active'], true);
                $hasPassword = filled($user->password);

                $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
            @endphp

            {{-- Profile Summary --}}
            <section class="user-profile-card">
                <div class="profile-main">
                    <div class="profile-avatar-wrap">
                        @if ($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $fullName ?: 'User profile' }}"
                                class="profile-avatar">
                        @else
                            <div class="profile-avatar profile-avatar-placeholder">
                                {{ $initials ?: '?' }}
                            </div>
                        @endif

                        <span class="profile-online-indicator {{ $isActive ? 'online' : 'offline' }}"
                            title="{{ $isActive ? 'Active account' : 'Inactive account' }}">
                        </span>
                    </div>

                    <div class="profile-info">
                        <span class="profile-label">USER PROFILE</span>
                        <h2>{{ $fullName ?: 'Unnamed User' }}</h2>
                        <p class="profile-email">{{ $user->email }}</p>

                        <div class="profile-badges">
                            <span class="details-badge role-badge role-{{ $roleValue }}">
                                {{ $roleLabel }}
                            </span>

                            <span class="details-badge {{ $isActive ? 'status-active' : 'status-inactive' }}">
                                <span class="badge-dot"></span>
                                {{ $statusLabel }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="profile-meta">
                    <div class="profile-meta-item">
                        <span class="meta-label">USER ID</span>
                        <strong>#{{ $user->id }}</strong>
                    </div>

                    <div class="profile-meta-item">
                        <span class="meta-label">MEMBER SINCE</span>
                        <strong>{{ $user->created_at?->format('d M Y') ?? '—' }}</strong>
                    </div>

                    <div class="profile-meta-item">
                        <span class="meta-label">EMAIL VERIFICATION</span>
                        <strong class="{{ $user->email_verified_at ? 'verified-text' : 'unverified-text' }}">
                            {{ $user->email_verified_at ? '✓ Verified' : 'Not verified' }}
                        </strong>
                    </div>
                </div>
            </section>

            {{-- Information Cards --}}
            <div class="details-grid">

                {{-- Personal Information --}}
                <section class="details-card">
                    <div class="details-card-header">
                        <div class="card-heading-icon personal-icon">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div>
                            <h3>Personal Information</h3>
                            <p>Personal and contact details</p>
                        </div>
                    </div>

                    <div class="details-list">
                        <div class="details-row">
                            <span class="details-label">First Name</span>
                            <span class="details-value">{{ $user->first_name ?: '—' }}</span>
                        </div>
                        <div class="details-list">
                            <div class="details-row">
                                <span class="details-label">Password</span>
                                <span class="details-value">{{ $user->password ?: '—' }}</span>
                            </div>

                            <div class="details-row">
                                <span class="details-label">Last Name</span>
                                <span class="details-value">{{ $user->last_name ?: '—' }}</span>
                            </div>

                            <div class="details-row">
                                <span class="details-label">Gender</span>
                                <span class="details-value">
                                    @if ($user->gender instanceof \BackedEnum)
                                        {{ ucfirst($user->gender->value) }}
                                    @else
                                        {{ $user->gender ? ucfirst((string) $user->gender) : '—' }}
                                    @endif
                                </span>
                            </div>

                            <div class="details-row">
                                <span class="details-label">Date of Birth</span>
                                <span class="details-value">
                                    {{ $user->date_of_birth ? \Illuminate\Support\Carbon::parse($user->date_of_birth)->format('d M Y') : '—' }}
                                </span>
                            </div>

                            <div class="details-row">
                                <span class="details-label">Phone Number</span>
                                <span class="details-value">
                                    {{ $user->phone_number ?: '—' }}
                                </span>
                            </div>

                            <div class="details-row">
                                <span class="details-label">Email Address</span>
                                <span class="details-value value-email">
                                    {{ $user->email ?: '—' }}
                                </span>
                            </div>
                        </div>
                </section>

                {{-- Account Information --}}
                <section class="details-card">
                    <div class="details-card-header">
                        <div class="card-heading-icon account-icon">
                            <i class="fa-solid fa-info"></i>
                        </div>

                        <div>
                            <h3>Account Information</h3>
                            <p>Login identity and account history</p>
                        </div>
                    </div>

                    <div class="details-list">
                        <div class="details-row">
                            <span class="details-label">Username</span>
                            <span class="details-value">
                                {{ $user->username ?: '—' }}
                            </span>
                        </div>

                        <div class="details-row">
                            <span class="details-label">Assigned Role</span>
                            <span class="details-value">
                                <span class="details-badge role-badge role-{{ $roleValue }}">
                                    {{ $roleLabel }}
                                </span>
                            </span>
                        </div>

                        <div class="details-row">
                            <span class="details-label">Account Status</span>
                            <span class="details-value">
                                <span class="details-badge {{ $isActive ? 'status-active' : 'status-inactive' }}">
                                    <span class="badge-dot"></span>
                                    {{ $statusLabel }}
                                </span>
                            </span>
                        </div>

                        <div class="details-row">
                            <span class="details-label">Created At</span>
                            <span class="details-value">
                                {{ $user->created_at?->format('d M Y, h:i A') ?? '—' }}
                            </span>
                        </div>

                        <div class="details-row">
                            <span class="details-label">Last Updated</span>
                            <span class="details-value">
                                {{ $user->updated_at?->format('d M Y, h:i A') ?? '—' }}
                            </span>
                        </div>

                        <div class="details-row">
                            <span class="details-label">Email Verification</span>
                            <span
                                class="details-value {{ $user->email_verified_at ? 'verified-text' : 'unverified-text' }}">
                                {{ $user->email_verified_at ? 'Verified' : 'Not verified' }}
                            </span>
                        </div>
                    </div>
                </section>

                {{-- Account Security --}}
                <section class="details-card security-card">
                    <div class="details-card-header">
                        <div class="card-heading-icon security-icon">
                            <i class="fa-solid fa-shield"></i>
                        </div>

                        <div>
                            <h3>Account Security</h3>
                            <p>Password and access information</p>
                        </div>
                    </div>

                    <div class="details-list">
                        <div class="details-row">
                            <span class="details-label">Password Status</span>
                            <span class="details-value">
                                <span class="details-badge {{ $hasPassword ? 'password-set' : 'password-missing' }}">
                                    <span class="badge-dot"></span>
                                    {{ $hasPassword ? 'Password Set' : 'Not Set' }}
                                </span>
                            </span>
                        </div>

                        <div class="details-row">
                            <span class="details-label">Password Value</span>
                            <span class="details-value security-muted">
                                Hidden for security
                            </span>
                        </div>

                        <div class="details-row">
                            <span class="details-label">Login Access</span>
                            <span class="details-value {{ $isActive ? 'verified-text' : 'unverified-text' }}">
                                {{ $isActive ? 'Enabled' : 'Disabled' }}
                            </span>
                        </div>

                        <div class="details-row">
                            <span class="details-label">Last Login</span>
                            <span class="details-value">
                                @if ($user->last_login_at)
                                    {{ $user->last_login_at->format('d M Y, h:i A') }}
                                @else
                                    Never
                                @endif
                            </span>
                        </div>
                    </div>

                    <div class="security-notice">

                        <p>
                            Passwords are stored securely as hashes and cannot be viewed.
                            Use the edit page to update account information.
                        </p>
                    </div>

                    <a href="{{ route('admin.users.edit', $user) }}" class="security-edit-link">
                        Manage account settings

                    </a>
                </section>

                <section class="details-card">
                    <div class="details-card-header">
                        <div>
                            <h3>Status Change History</h3>
                            <p>{{ $statusHistory->total() }} recorded
                                {{ \Illuminate\Support\Str::plural('change', $statusHistory->total()) }}</p>
                        </div>
                    </div>

                    @if ($statusHistory->isEmpty())
                        <p>No status changes have been recorded.</p>
                    @else
                        <div class="details-list">
                            @foreach ($statusHistory as $change)
                                <div class="details-row">
                                    <span class="details-label">
                                        {{ $change->from_status->label() }} → {{ $change->to_status->label() }}
                                        <small>Reason: {{ $change->reason }}</small>
                                    </span>
                                    <span class="details-value">
                                        {{ $change->created_at?->format('d M Y, h:i A') ?? '—' }}
                                        <small>Changed by {{ $change->changedBy?->full_name ?? 'Unavailable account' }}</small>
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <div class="login-history-pagination">
                            {{ $statusHistory->links() }}
                        </div>
                    @endif
                </section>

                <section class="details-card">
                    <div class="details-card-header">
                        <div>
                            <h3>Login History</h3>
                            <p>{{ $logins->total() }} successful
                                {{ \Illuminate\Support\Str::plural('login', $logins->total()) }} recorded</p>
                        </div>
                    </div>

                    @if ($logins->isEmpty())
                        <p>No successful logins have been recorded yet.</p>
                    @else
                        <div class="details-list">
                            @foreach ($logins as $login)
                                <div class="details-row">
                                    <span class="details-label">Login {{ $logins->firstItem() + $loop->index }}</span>
                                    <span
                                        class="details-value">{{ $login->logged_in_at->format('d M Y, h:i:s A') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="login-history-pagination">
                            {{ $logins->links() }}
                        </div>
                    @endif
                </section>

                <section class="details-card">
                    <div class="details-card-header">
                        <div>
                            <h3>Portal Activity</h3>
                            <p>{{ $activities->total() }} portal
                                {{ \Illuminate\Support\Str::plural('activity', $activities->total()) }} recorded</p>
                        </div>
                    </div>

                    @if ($activities->isEmpty())
                        <p>No portal activity has been recorded yet.</p>
                    @else
                        <div class="details-list">
                            @foreach ($activities as $activity)
                                <div class="details-row">
                                    <span class="details-label">
                                        {{ $activity->route_name ?: $activity->path }}
                                        <small>{{ $activity->method }} | HTTP {{ $activity->status_code }}</small>
                                    </span>
                                    <span class="details-value">
                                        {{ $activity->accessed_at->format('d M Y, h:i:s A') }}
                                        <small>{{ $activity->path }}</small>
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <div class="activity-history-pagination">
                            {{ $activities->links() }}
                        </div>
                    @endif
                </section>

            </div>

            {{-- Bottom Actions --}}
            <div class="details-bottom-actions">
                <a href="{{ route('admin.users.index') }}" class="details-btn btn-light">
                    Back
                </a>

                <a href="{{ route('admin.users.edit', $user) }}" class="details-btn btn-primary">
                    Edit details
                </a>
            </div>

        </div>
    </div>
@endsection
