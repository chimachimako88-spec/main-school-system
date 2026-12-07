@extends('layouts.admin')

@section('title', 'Parent/Guardian Details')

@section('content')

    <style>
        .parent-show {
            padding: 30px;
            color: #1f2937;
            font-family: Arial, Helvetica, sans-serif;
        }

        .parent-show *,
        .parent-show *::before,
        .parent-show *::after {
            box-sizing: border-box;
        }

        .parent-show a {
            text-decoration: none;
            color: inherit;
        }

        .parent-show .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .parent-show .page-header h2 {
            font-size: 20px;
            margin: 0;
        }

        .parent-show .page-header p {
            color: #6b7280;
            font-size: 13px;
            margin-top: 5px;
        }

        .parent-show .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .parent-show .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }

        .parent-show .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .parent-show .btn-secondary {
            background: white;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .parent-show .profile-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
        }

        .parent-show .profile-left {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .parent-show .large-avatar {
            width: 80px;
            height: 80px;
            flex-shrink: 0;
            background: #e0e7ff;
            color: #4338ca;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 26px;
            font-weight: bold;
            overflow: hidden;
        }

        .parent-show .large-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .parent-show .profile-details h2 {
            font-size: 22px;
            margin: 0 0 6px;
            overflow-wrap: anywhere;
        }

        .parent-show .profile-details p {
            color: #6b7280;
            font-size: 13px;
            margin: 0 0 8px;
        }

        .parent-show .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .parent-show .badge-active {
            background: #dcfce7;
            color: #15803d;
        }

        .parent-show .badge-inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .parent-show .badge-neutral {
            background: #f3f4f6;
            color: #4b5563;
        }

        .parent-show .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 20px;
        }

        .parent-show .summary-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            min-width: 0;
        }

        .parent-show .summary-card span {
            color: #6b7280;
            font-size: 12px;
        }

        .parent-show .summary-card h3 {
            margin: 8px 0 0;
            font-size: 18px;
            overflow-wrap: anywhere;
        }

        .parent-show .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .parent-show .info-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            min-width: 0;
        }

        .parent-show .info-header {
            padding: 17px 20px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .parent-show .info-header h3 {
            font-size: 14px;
            margin: 0;
        }

        .parent-show .info-header span {
            color: #6b7280;
            font-size: 12px;
        }

        .parent-show .info-body {
            padding: 20px;
        }

        .parent-show .info-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f1f1;
        }

        .parent-show .info-row:last-child {
            border-bottom: none;
        }

        .parent-show .info-label {
            color: #6b7280;
            font-size: 12px;
            flex-shrink: 0;
        }

        .parent-show .info-value {
            text-align: right;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .parent-show .section-gap {
            margin-top: 20px;
        }

        .parent-show .security-box {
            padding: 15px;
            border-radius: 8px;
            background: #f0fdf4;
            color: #166534;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 12px;
        }

        .parent-show .address-text,
        .parent-show .notes-content {
            color: #4b5563;
            font-size: 13px;
            line-height: 1.8;
            overflow-wrap: anywhere;
            margin: 0;
            white-space: pre-line;
        }

        /* Children */
        .parent-show .children-card {
            margin-bottom: 20px;
        }

        .parent-show .table-responsive {
            overflow-x: auto;
        }

        .parent-show table {
            width: 100%;
            min-width: 520px;
            border-collapse: collapse;
        }

        .parent-show th,
        .parent-show td {
            padding: 13px 20px;
            text-align: left;
            border-bottom: 1px solid #f1f1f1;
            font-size: 13px;
            vertical-align: middle;
        }

        .parent-show th {
            background: #fff;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .parent-show tbody tr:last-child td {
            border-bottom: none;
        }

        .parent-show tbody tr:hover {
            background: #fafafa;
        }

        .parent-show .child-cell {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .parent-show .child-avatar {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #e0e7ff;
            color: #4338ca;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            overflow: hidden;
        }

        .parent-show .child-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .parent-show .child-name {
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .parent-show .child-link:hover .child-name {
            color: #4f46e5;
        }

        .parent-show .empty {
            color: #6b7280;
            font-size: 13px;
            padding: 30px 20px;
            text-align: center;
        }

        .parent-show .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .parent-show .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .parent-show .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        @media (max-width: 1100px) {
            .parent-show .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .parent-show .info-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .parent-show {
                padding: 18px;
            }

            .parent-show .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .parent-show .profile-card {
                align-items: flex-start;
                flex-direction: column;
            }

            .parent-show .profile-left {
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .parent-show .cards {
                grid-template-columns: 1fr;
            }

            .parent-show .profile-left {
                flex-direction: column;
            }

            .parent-show .info-row {
                flex-direction: column;
                gap: 6px;
            }

            .parent-show .info-value {
                text-align: left;
            }

            .parent-show .header-actions {
                width: 100%;
            }

            .parent-show .header-actions .btn {
                flex: 1;
            }
        }
    </style>

    @php
        // Turns an enum, string or null into a readable label.
        $label = function ($value, string $fallback = ''): string {
            if ($value instanceof \BackedEnum) {
                return method_exists($value, 'label')
                    ? $value->label()
                    : ucfirst(str_replace('_', ' ', (string) $value->value));
            }
            if ($value instanceof \UnitEnum) {
                return ucfirst(str_replace('_', ' ', $value->name));
            }
            $value = (string) ($value ?? '');
            return $value !== '' ? ucfirst(str_replace('_', ' ', $value)) : $fallback;
        };

        $rawValue = fn($value) => strtolower(
            (string) ($value instanceof \BackedEnum
                ? $value->value
                : ($value instanceof \UnitEnum
                    ? $value->name
                    : $value ?? '')),
        );

        $firstName = $parentGuardian->first_name ?? ($parentGuardian->user?->first_name ?? '');
        $lastName = $parentGuardian->last_name ?? ($parentGuardian->user?->last_name ?? '');
        $fullName = trim($firstName . ' ' . $lastName);
        $initials = mb_strtoupper(mb_substr($firstName, 0, 1) . mb_substr($lastName, 0, 1));

        $statusRaw = $rawValue($parentGuardian->status);
        $statusLabel = $label($parentGuardian->status, 'Unknown');
        $statusClass = match ($statusRaw) {
            'active' => 'badge-active',
            'inactive' => 'badge-inactive',
            default => 'badge-neutral',
        };

        $genderLabel = $label($parentGuardian->gender);
        $occupationLabel = $label($parentGuardian->occupation);

        $dob = $parentGuardian->date_of_birth;
        $dobLabel = $dob instanceof \DateTimeInterface ? $dob->format('d M Y') : ($dob ?: '—');

        /*
         * Children = students assigned to this parent/guardian.
         * Supports a "students" or "children" relationship on the ParentGuardian model.
         */
        $children = collect();
        foreach (['students', 'children'] as $relation) {
            if (method_exists($parentGuardian, $relation)) {
                $children = $parentGuardian->{$relation};
                break;
            }
        }
        $childrenCount = $children->count();
    @endphp

    <main class="parent-show">

        <div class="page-header">
            <div>
                <h2>Parent/Guardian Details</h2>
                <p>Complete profile and account information.</p>
            </div>

            <div class="header-actions">
                <a href="{{ route('admin.parents.index') }}" class="btn btn-secondary">&larr; Back</a>

                <a href="{{ route('admin.parents.edit', $parentGuardian) }}" class="btn btn-primary">Edit Parent</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        {{-- Parent profile --}}
        <div class="profile-card">
            <div class="profile-left">

                <div class="large-avatar">
                    @if ($parentGuardian->photo)
                        <img src="{{ asset('storage/' . $parentGuardian->photo) }}" alt="{{ $fullName }}">
                    @else
                        {{ $initials ?: 'P' }}
                    @endif
                </div>

                <div class="profile-details">
                    <h2>{{ $fullName ?: 'Unnamed Parent/Guardian' }}</h2>

                    <p>Record ID: {{ $parentGuardian->parent_id ?? $parentGuardian->id }}</p>

                    <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                </div>

            </div>
        </div>

        {{-- Summary cards --}}
        <div class="cards">

            <div class="summary-card">
                <span>Linked Portal Account</span>
                <h3>{{ $parentGuardian->user?->email ?? 'Not linked' }}</h3>
            </div>

            <div class="summary-card">
                <span>Gender</span>
                <h3>{{ $genderLabel !== '' ? $genderLabel : 'Not specified' }}</h3>
            </div>

            <div class="summary-card">
                <span>Occupation</span>
                <h3>{{ $occupationLabel !== '' ? $occupationLabel : 'Not specified' }}</h3>
            </div>

            <div class="summary-card">
                <span>Children</span>
                <h3>{{ $childrenCount }}</h3>
            </div>

        </div>

        {{-- Children / assigned students --}}
        <div class="info-card children-card">
            <div class="info-header">
                <h3>Children</h3>
                <span>{{ $childrenCount }} {{ \Illuminate\Support\Str::plural('student', $childrenCount) }}
                    assigned</span>
            </div>

            @if ($childrenCount > 0)
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Admission No.</th>
                                <th>Class</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($children as $child)
                                @php
                                    $childName = trim(($child->first_name ?? '') . ' ' . ($child->last_name ?? ''));
                                    $childName =
                                        $childName !== '' ? $childName : $child->name ?? 'Student #' . $child->id;
                                    $childInitials = mb_strtoupper(
                                        mb_substr($child->first_name ?? $childName, 0, 1) .
                                            mb_substr($child->last_name ?? '', 0, 1),
                                    );
                                    $childClass = $child->schoolClass->name ?? ($child->schoolClass->class_name ?? '—');
                                    $showRoute = \Illuminate\Support\Facades\Route::has('admin.students.show')
                                        ? route('admin.students.show', $child)
                                        : null;
                                @endphp

                                <tr>
                                    <td>
                                        @if ($showRoute)
                                            <a href="{{ $showRoute }}" class="child-cell child-link">
                                            @else
                                                <div class="child-cell">
                                        @endif
                                        <span class="child-avatar">
                                            @if (!empty($child->photo))
                                                <img src="{{ asset('storage/' . $child->photo) }}"
                                                    alt="{{ $childName }}">
                                            @else
                                                {{ $childInitials ?: 'S' }}
                                            @endif
                                        </span>
                                        <span class="child-name">{{ $childName }}</span>
                                        @if ($showRoute)
                                            </a>
                                        @else
                </div>
            @endif
            </td>

            <td>{{ $child->admission_no ?? ($child->student_no ?? '—') }}</td>

            <td>{{ $childClass }}</td>
            </tr>
            @endforeach
            </tbody>
            </table>
        </div>
    @else
        <div class="empty">No students have been assigned to this parent/guardian.</div>
        @endif
        </div>

        {{-- Personal and contact information --}}
        <div class="info-grid">

            <div class="info-card">
                <div class="info-header">
                    <h3>Personal Information</h3>
                </div>

                <div class="info-body">
                    <div class="info-row">
                        <span class="info-label">First Name</span>
                        <span class="info-value">{{ $firstName ?: '—' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Last Name</span>
                        <span class="info-value">{{ $lastName ?: '—' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Gender</span>
                        <span class="info-value">{{ $genderLabel !== '' ? $genderLabel : '—' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Date of Birth</span>
                        <span class="info-value">{{ $dobLabel }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Occupation</span>
                        <span class="info-value">{{ $occupationLabel !== '' ? $occupationLabel : '—' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Status</span>
                        <span class="info-value">{{ $statusLabel }}</span>
                    </div>
                </div>
            </div>

            <div class="info-card">
                <div class="info-header">
                    <h3>Contact Information</h3>
                </div>

                <div class="info-body">
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $parentGuardian->user?->email ?? '—' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Phone Number</span>
                        <span class="info-value">{{ $parentGuardian->phone_number ?: '—' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Address</span>
                        <span class="info-value">{{ $parentGuardian->address ?: '—' }}</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Account and address --}}
        <div class="info-grid section-gap">

            <div class="info-card">
                <div class="info-header">
                    <h3>Portal Account Information</h3>
                </div>

                <div class="info-body">
                    <div class="info-row">
                        <span class="info-label">Account Email</span>
                        <span class="info-value">{{ $parentGuardian->user?->email ?? 'No linked account' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">User ID</span>
                        <span class="info-value">{{ $parentGuardian->user?->id ?? '—' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">User Role</span>
                        <span class="info-value">{{ $parentGuardian->user?->role_label ?? '—' }}</span>
                    </div>

                    <div class="security-box">
                        Portal credentials are managed by the linked user account.
                        For security, this page does not display or attempt to infer
                        the user's password.
                    </div>
                </div>
            </div>

            <div class="info-card">
                <div class="info-header">
                    <h3>Address Information</h3>
                </div>

                <div class="info-body">
                    <p class="address-text">{{ $parentGuardian->address ?: 'No address provided.' }}</p>
                </div>
            </div>

        </div>

        {{-- Notes --}}
        <div class="info-card section-gap">
            <div class="info-header">
                <h3>Additional Notes</h3>
            </div>

            <div class="info-body">
                <p class="notes-content">
                    {{ filled($parentGuardian->notes ?? null) ? $parentGuardian->notes : 'No additional notes available.' }}
                </p>
            </div>
        </div>

    </main>
@endsection
