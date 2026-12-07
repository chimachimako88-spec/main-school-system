@extends('layouts.admin')

@section('title', 'Staff')

<link rel="stylesheet" href="https://cloudflare.com">


<style>
    .staff-page {
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
        --text: #1f2937;
        --muted: #6b7280;
        --border: #e5e7eb;
        --danger: #dc2626;

        padding: 30px;
        color: var(--text);
    }

    .staff-page *,
    .staff-page *::before,
    .staff-page *::after {
        box-sizing: border-box;
    }

    .staff-page .breadcrumb {
        color: var(--muted);
        font-size: 13px;
        margin-bottom: 25px;
    }

    .staff-page .breadcrumb strong {
        color: var(--text);
    }

    .staff-page .stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }

    .staff-page .stat-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .staff-page .stat-info p {
        color: var(--muted);
        font-size: 13px;
        margin: 0 0 8px;
    }

    .staff-page .stat-info h2 {
        font-size: 26px;
        margin: 0;
    }

    .staff-page .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background: #eff6ff;
        color: var(--primary);
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 21px;
    }

    .staff-page .card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }

    .staff-page .card-header {
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        border-bottom: 1px solid var(--border);
    }

    .staff-page .card-header h3 {
        font-size: 17px;
        margin: 0 0 4px;
    }

    .staff-page .card-header small {
        color: var(--muted);
    }

    .staff-page .btn {
        border: none;
        text-decoration: none;
        cursor: pointer;
        padding: 10px 16px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .staff-page .btn-primary {
        background: var(--primary);
        color: #fff;
    }

    .staff-page .btn-primary:hover {
        background: var(--primary-dark);
    }

    .staff-page .btn-light {
        background: #fff;
        border: 1px solid #d1d5db;
        color: #374151;
    }

    .staff-page .filters {
        padding: 18px 20px;
        display: grid;
        grid-template-columns: 1fr 170px 150px 150px 150px auto auto;
        gap: 12px;
        border-bottom: 1px solid var(--border);
    }

    .staff-page .form-control {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        outline: none;
        font-size: 13px;
        background: #fff;
    }

    .staff-page .form-control:focus {
        border-color: var(--primary);
    }

    .staff-page .table-wrapper {
        overflow-x: auto;
    }

    .staff-page table {
        width: 100%;
        border-collapse: collapse;
    }

    .staff-page thead {
        background: #f9fafb;
    }

    .staff-page th,
    .staff-page td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--border);
        text-align: left;
        font-size: 13px;
        white-space: nowrap;
    }

    .staff-page th {
        color: #4b5563;
        font-size: 12px;
        text-transform: uppercase;
    }

    .staff-page tbody tr:hover {
        background: #fafafa;
    }

    .staff-page .person {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .staff-page .person-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #dbeafe;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        overflow: hidden;
        flex-shrink: 0;
    }

    .staff-page .person-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .staff-page .person-name {
        font-weight: 600;
    }

    .staff-page .person-email {
        color: var(--muted);
        font-size: 11px;
        margin-top: 3px;
    }

    .staff-page .badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .staff-page .badge-success {
        background: #dcfce7;
        color: #15803d;
    }

    .staff-page .badge-danger {
        background: #fee2e2;
        color: #b91c1c;
    }

    .staff-page .badge-info {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .staff-page .badge-warning {
        background: #fef3c7;
        color: #b45309;
    }

    .staff-page .actions {
        display: flex;
        gap: 6px;
    }

    .staff-page .action {
        width: 32px;
        height: 32px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f3f4f6;
        color: #374151;
    }

    .staff-page .action:hover {
        background: #e5e7eb;
    }

    .staff-page .action.delete {
        color: var(--danger);
        background: #fee2e2;
    }

    .staff-page .delete-form {
        display: inline-flex;
        margin: 0;
    }

    .staff-page .empty {
        text-align: center;
        padding: 50px 20px;
        color: var(--muted);
    }

    .staff-page .pagination-wrap {
        padding: 18px 20px;
    }

    @media (max-width: 1100px) {
        .staff-page .stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .staff-page .filters {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 700px) {
        .staff-page {
            padding: 18px;
        }

        .staff-page .stats {
            grid-template-columns: 1fr;
        }

        .staff-page .filters {
            grid-template-columns: 1fr;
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
    @endphp

    <div class="staff-page">

        <div class="breadcrumb">
            Administration / <strong>Staff</strong>
        </div>

        {{-- Totals for all staff, not just the current page --}}
        <div class="stats">
            <div class="stat-card">
                <div class="stat-info">
                    <p>Total Staff</p>
                    <h2>{{ number_format($stats['total']) }}</h2>
                </div>
                <i class="fa-solid fa-users"></i>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Active Staff</p>
                    <h2>{{ number_format($stats['active']) }}</h2>
                </div>
                <i class="fa-solid fa-square-check"></i>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Male Staff</p>
                    <h2>{{ number_format($stats['male']) }}</h2>
                </div>
                <i class="fa-solid fa-mars"></i>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Female Staff</p>
                    <h2>{{ number_format($stats['female']) }}</h2>
                </div>
                <i class="fa-solid fa-venus"></i>
            </div>
        </div>

        <div class="card">

            <div class="card-header">
                <div>
                    <h3>Staff List</h3>
                    <small>Manage school administrative and support staff</small>
                </div>

                <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">+ Add Staff</a>
            </div>

            {{-- Filters are sent to StaffController@index as query parameters --}}
            <form method="GET" action="{{ route('admin.staff.index') }}" class="filters">

                <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                    placeholder="Search name, ID or email..." aria-label="Search staff">

                <select name="department" class="form-control" aria-label="Filter by department">
                    <option value="">All Departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->value }}" @selected(request('department') === $department->value)>
                            {{ $label($department) }}
                        </option>
                    @endforeach
                </select>

                <select name="gender" class="form-control" aria-label="Filter by gender">
                    <option value="">All Genders</option>
                    @foreach ($genders as $gender)
                        <option value="{{ $gender->value }}" @selected(request('gender') === $gender->value)>
                            {{ $label($gender) }}
                        </option>
                    @endforeach
                </select>

                <select name="employment_type" class="form-control" aria-label="Filter by employment type">
                    <option value="">All Types</option>
                    @foreach ($employmentTypes as $type)
                        <option value="{{ $type->value }}" @selected(request('employment_type') === $type->value)>
                            {{ $label($type) }}
                        </option>
                    @endforeach
                </select>

                <select name="status" class="form-control" aria-label="Filter by status">
                    <option value="">All Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                            {{ $label($status) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary">Search</button>
                <a href="{{ route('admin.staff.index') }}" class="btn btn-light">Reset</a>
            </form>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>

                            <th>Staff & email</th>
                            <th>Staff ID</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Phone</th>
                            <th>Account</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($staffMembers as $staff)
                            @php
                                $fullName = trim($staff->first_name . ' ' . $staff->last_name);
                                $initials = mb_strtoupper(
                                    mb_substr((string) $staff->first_name, 0, 1) .
                                        mb_substr((string) $staff->last_name, 0, 1),
                                );
                                $isActive = $raw($staff->status) === \App\Enums\UserStatus::Active->value;
                            @endphp

                            <tr>
                                <td>
                                    <div class="person">
                                        <div class="person-avatar">
                                            @if (!empty($staff->photo))
                                                <img src="{{ asset('storage/' . $staff->photo) }}"
                                                    alt="{{ $fullName }}">
                                            @else
                                                {{ $initials ?: 'ST' }}
                                            @endif
                                        </div>

                                        <div>
                                            <div class="person-name">{{ $fullName !== '' ? $fullName : 'Unnamed Staff' }}
                                            </div>
                                            <div class="person-email">{{ $staff->email }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $staff->staff_no }}
                                </td>

                                <td>
                                    @if ($staff->department)
                                        <span class="badge badge-info">
                                            {{ $staff->department instanceof \BackedEnum ? $label($staff->department) : $staff->department }}
                                        </span>
                                    @else
                                        <span class="badge badge-warning">Not set</span>
                                    @endif
                                </td>

                                <td>{{ $staff->position ?: '—' }}</td>

                                <td>{{ $staff->phone_number ?: '—' }}</td>

                                {{-- Whether this profile is linked to a login account --}}
                                <td>
                                    @if ($staff->user)
                                        <span class="badge badge-success">Linked</span>
                                    @else
                                        <span class="badge badge-warning">Not linked</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge {{ $isActive ? 'badge-success' : 'badge-danger' }}">
                                        {{ $staff->status instanceof \BackedEnum ? $label($staff->status) : ucfirst((string) $staff->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a href="{{ route('admin.staff.show', $staff) }}" class="action" title="View"
                                            aria-label="View staff">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.staff.edit', $staff) }}" class="action" title="Edit"
                                            aria-label="Edit staff">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form method="POST" action="{{ route('admin.staff.destroy', $staff) }}"
                                            class="delete-form"
                                            onsubmit="return confirm('Delete {{ e($fullName) }}? The linked login account will remain.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action delete" title="Delete"
                                                aria-label="Delete staff">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty">No staff members found.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($staffMembers->hasPages())
                <div class="pagination-wrap">
                    {{ $staffMembers->links() }}
                </div>
            @endif

        </div>

    </div>

@endsection
