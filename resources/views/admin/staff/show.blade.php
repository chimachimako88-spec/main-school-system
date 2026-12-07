@extends('layouts.admin')

@section('title', 'Staff Details')


<style>
    .staff-show-page {
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
        --text: #1f2937;
        --muted: #6b7280;
        --border: #e5e7eb;
        --success: #16a34a;
        --danger: #dc2626;

        padding: 30px;
        color: var(--text);
    }

    .staff-show-page *,
    .staff-show-page *::before,
    .staff-show-page *::after {
        box-sizing: border-box;
    }

    .staff-show-page .breadcrumb {
        color: var(--muted);
        font-size: 13px;
        margin-bottom: 25px;
    }

    .staff-show-page .profile-header {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 20px;
    }

    .staff-show-page .profile-left {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .staff-show-page .large-avatar {
        width: 78px;
        height: 78px;
        border-radius: 50%;
        background: #dbeafe;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        font-weight: bold;
        overflow: hidden;
        flex-shrink: 0;
    }

    .staff-show-page .large-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .staff-show-page .profile-name {
        font-size: 23px;
        font-weight: bold;
        margin-bottom: 7px;
    }

    .staff-show-page .profile-meta {
        color: var(--muted);
        font-size: 13px;
    }

    .staff-show-page .profile-actions {
        display: flex;
        gap: 9px;
    }

    .staff-show-page .btn {
        padding: 10px 16px;
        border-radius: 7px;
        border: none;
        text-decoration: none;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .staff-show-page .btn-primary {
        background: var(--primary);
        color: #fff;
    }

    .staff-show-page .btn-primary:hover {
        background: var(--primary-dark);
    }

    .staff-show-page .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .staff-show-page .btn-danger {
        background: #fee2e2;
        color: var(--danger);
    }

    .staff-show-page .btn-block {
        width: 100%;
    }

    .staff-show-page .grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }

    .staff-show-page .card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .staff-show-page .card-header {
        padding: 18px 20px;
        border-bottom: 1px solid var(--border);
    }

    .staff-show-page .card-header h3 {
        font-size: 16px;
        margin: 0;
    }

    .staff-show-page .card-body {
        padding: 22px;
    }

    .staff-show-page .details-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
    }

    .staff-show-page .detail {
        padding: 14px 10px;
        border-bottom: 1px solid #f0f0f0;
        min-width: 0;
    }

    .staff-show-page .detail-label {
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 6px;
        text-transform: uppercase;
    }

    .staff-show-page .detail-value {
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .staff-show-page .muted {
        color: var(--muted);
        font-weight: 400;
    }

    .staff-show-page .badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .staff-show-page .badge-success {
        background: #dcfce7;
        color: #15803d;
    }

    .staff-show-page .badge-danger {
        background: #fee2e2;
        color: #b91c1c;
    }

    .staff-show-page .badge-warning {
        background: #fef3c7;
        color: #b45309;
    }

    .staff-show-page .stat-box {
        padding: 16px;
        background: #f9fafb;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .staff-show-page .stat-box small {
        color: var(--muted);
        display: block;
        margin-bottom: 5px;
    }

    .staff-show-page .stat-box strong {
        font-size: 18px;
    }

    .staff-show-page .security {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .staff-show-page .security-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .staff-show-page .security-icon {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: #dcfce7;
        color: var(--success);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .staff-show-page .security small {
        display: block;
        font-size: 11px;
        color: var(--muted);
    }

    .staff-show-page .notes {
        color: #4b5563;
        line-height: 1.7;
        font-size: 13px;
        white-space: pre-line;
    }

    .staff-show-page .delete-form {
        margin: 10px 0 0;
    }

    @media (max-width: 900px) {
        .staff-show-page .grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 750px) {
        .staff-show-page {
            padding: 18px;
        }

        .staff-show-page .details-grid {
            grid-template-columns: 1fr;
        }

        .staff-show-page .profile-header {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

@section('content')

    @php
        $none = 'Not provided';

        // Display text for an enum case: uses label() when the enum has one
        $label = function ($value) use ($none) {
            if ($value === null || $value === '') {
                return $none;
            }

            if ($value instanceof \BackedEnum) {
                return method_exists($value, 'label')
                    ? $value->label()
                    : \Illuminate\Support\Str::headline($value->name);
            }

            return \Illuminate\Support\Str::headline((string) $value);
        };

        $fullName = trim($staff->first_name . ' ' . $staff->last_name);
        $initials = mb_strtoupper(
            mb_substr((string) $staff->first_name, 0, 1) . mb_substr((string) $staff->last_name, 0, 1),
        );
        $staffId = $staff->staff_no;

        $statusValue = $staff->status instanceof \BackedEnum ? $staff->status->value : (string) $staff->status;
        $isActive = $statusValue === \App\Enums\UserStatus::Active->value;

        $dateOfBirth = $staff->date_of_birth
            ? \Illuminate\Support\Carbon::parse($staff->date_of_birth)->format('d F Y')
            : $none;
    @endphp

    <div class="staff-show-page">

        <div class="breadcrumb">
            Administration / Staff / <strong>Staff Details</strong>
        </div>

        {{-- PROFILE --}}
        <div class="profile-header">
            <div class="profile-left">
                <div class="large-avatar">
                    @if ($staff->photo)
                        <img src="{{ asset('storage/' . $staff->photo) }}" alt="{{ $fullName }}">
                    @else
                        {{ $initials ?: 'ST' }}
                    @endif
                </div>

                <div>
                    <div class="profile-name">{{ $fullName !== '' ? $fullName : 'Unnamed Staff' }}</div>
                    <div class="profile-meta">{{ $staff->position ?: $none }} • {{ $staffId }}</div>
                </div>
            </div>

            <div class="profile-actions">
                <a href="{{ route('admin.staff.edit', $staff) }}" class="btn btn-primary">Edit</a>
                <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <div class="grid">

            {{-- LEFT --}}
            <div>

                <div class="card">
                    <div class="card-header">
                        <h3>Personal Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="details-grid">
                            <div class="detail">
                                <div class="detail-label">Staff ID</div>
                                <div class="detail-value">{{ $staffId }}</div>
                            </div>
                            <div class="detail">
                                <div class="detail-label">Gender</div>
                                <div class="detail-value">{{ $label($staff->gender) }}</div>
                            </div>
                            <div class="detail">
                                <div class="detail-label">Date of Birth</div>
                                <div class="detail-value">{{ $dateOfBirth }}</div>
                            </div>
                            <div class="detail">
                                <div class="detail-label">Nationality</div>
                                <div class="detail-value">{{ $staff->country_of_origin ?: $none }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3>Contact Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="details-grid">
                            <div class="detail">
                                <div class="detail-label">Email</div>
                                <div class="detail-value">{{ $staff->email ?: $none }}</div>
                            </div>
                            <div class="detail">
                                <div class="detail-label">Phone</div>
                                <div class="detail-value">{{ $staff->phone_number ?: $none }}</div>
                            </div>
                            <div class="detail">
                                <div class="detail-label">Alternate Phone</div>
                                <div class="detail-value">{{ $staff->alt_number ?: $none }}</div>
                            </div>
                            <div class="detail">
                                <div class="detail-label">Address</div>
                                <div class="detail-value">{{ $staff->address ?: $none }}</div>
                            </div>
                            <div class="detail">
                                <div class="detail-label">City</div>
                                <div class="detail-value">{{ $staff->city ?: $none }}</div>
                            </div>
                            <div class="detail">
                                <div class="detail-label">State</div>
                                <div class="detail-value">{{ $staff->state ?: $none }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3>Employment Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="details-grid">
                            <div class="detail">
                                <div class="detail-label">Department</div>
                                <div class="detail-value">{{ $label($staff->department) }}</div>
                            </div>
                            <div class="detail">
                                <div class="detail-label">Position</div>
                                <div class="detail-value">{{ $staff->position ?: $none }}</div>
                            </div>
                            <div class="detail">
                                <div class="detail-label">Qualification</div>
                                <div class="detail-value">{{ $staff->qualification ?: $none }}</div>
                            </div>
                            <div class="detail">
                                <div class="detail-label">Employment Type</div>
                                <div class="detail-value">{{ $label($staff->employment_type) }}</div>
                            </div>
                            <div class="detail">
                                <div class="detail-label">Status</div>
                                <div class="detail-value">
                                    <span class="badge {{ $isActive ? 'badge-success' : 'badge-danger' }}">
                                        {{ $label($staff->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3>Additional Notes</h3>
                    </div>
                    <div class="card-body">
                        <div class="notes">{{ $staff->note ?: 'No additional notes.' }}</div>
                    </div>
                </div>

            </div>

            {{-- RIGHT --}}
            <div>

                <div class="card">
                    <div class="card-header">
                        <h3>Staff Summary</h3>
                    </div>
                    <div class="card-body">
                        <div class="stat-box"><small>Staff ID</small><strong>{{ $staffId }}</strong></div>
                        <div class="stat-box"><small>Department</small><strong>{{ $label($staff->department) }}</strong>
                        </div>
                        <div class="stat-box"><small>Position</small><strong>{{ $staff->position ?: $none }}</strong></div>
                        <div class="stat-box"><small>Employment
                                Type</small><strong>{{ $label($staff->employment_type) }}</strong></div>
                    </div>
                </div>

                {{-- The login account linked to this profile (passwords are never shown) --}}
                <div class="card">
                    <div class="card-header">
                        <h3>Login Account</h3>
                    </div>
                    <div class="card-body">
                        @if ($staff->user)
                            <div class="security">
                                <div class="security-left">
                                    <div class="security-icon">🔐</div>
                                    <div>
                                        <strong>Username</strong>
                                        <small>Staff login username</small>
                                    </div>
                                </div>
                                <strong>{{ $staff->user->username ?: $staff->user->email }}</strong>
                            </div>

                            <div class="security">
                                <div class="security-left">
                                    <div class="security-icon">✓</div>
                                    <div>
                                        <strong>Account status</strong>
                                        <small>Password is never displayed</small>
                                    </div>
                                </div>
                                <span
                                    class="badge {{ $staff->user->status === \App\Enums\UserStatus::Active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $label($staff->user->status) }}
                                </span>
                            </div>
                        @else
                            <div class="security">
                                <div class="security-left">
                                    <div class="security-icon" style="background:#fef3c7;color:#b45309">!</div>
                                    <div>
                                        <strong>No login account</strong>
                                        <small>Link one from the edit page</small>
                                    </div>
                                </div>
                                <span class="badge badge-warning">Not linked</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3>Quick Actions</h3>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('admin.staff.edit', $staff) }}" class="btn btn-primary btn-block">Edit
                            Staff</a>

                        <form method="POST" action="{{ route('admin.staff.destroy', $staff) }}" class="delete-form"
                            onsubmit="return confirm('Delete {{ e($fullName) }}? The linked login account will remain.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-block">Delete Staff</button>
                        </form>
                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection
