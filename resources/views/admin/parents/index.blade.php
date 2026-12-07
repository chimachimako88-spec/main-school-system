@extends('layouts.admin')

@section('title', 'Parent/Guardian Management')

<link rel="stylesheet" href="https://cloudflare.com">


@section('content')
    <style>
        .parent-page {
            padding: 30px;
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
        .parent-page select {
            font: inherit;
        }

        .parent-page .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
        }

        .parent-page .page-header h2 {
            font-size: 20px;
        }

        .parent-page .page-header p {
            color: #6b7280;
            margin-top: 5px;
            font-size: 13px;
        }

        .parent-page .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            white-space: nowrap;
        }

        .parent-page .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .parent-page .btn-primary:hover {
            background: #4338ca;
        }

        .parent-page .btn-secondary {
            background: #eef2ff;
            color: #4338ca;
        }

        .parent-page .btn-danger {
            background: #fee2e2;
            color: #dc2626;
        }

        .parent-page .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .parent-page .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .parent-page .stat-card h3 {
            font-size: 25px;
            margin-bottom: 5px;
        }

        .parent-page .stat-card p {
            color: #6b7280;
            font-size: 12px;
        }

        .parent-page .stat-icon {
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #eef2ff;
            color: #4f46e5;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
        }

        .parent-page .table-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .parent-page .table-toolbar {
            padding: 18px;
            border-bottom: 1px solid #e5e7eb;
        }

        .parent-page .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .parent-page .search {
            position: relative;
            flex: 1;
            min-width: 220px;
        }

        .parent-page .search span {
            position: absolute;
            left: 13px;
            top: 11px;
        }

        .parent-page .search input {
            width: 100%;
            padding: 11px 13px 11px 38px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
        }

        .parent-page .filters select {
            border: 1px solid #d1d5db;
            padding: 10px 13px;
            border-radius: 7px;
            background: white;
            outline: none;
            min-width: 145px;
        }

        .parent-page .search input:focus,
        .parent-page .filters select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px #eef2ff;
        }

        .parent-page .filter-actions {
            display: flex;
            gap: 8px;
        }

        .parent-page .table-wrapper {
            overflow-x: auto;
        }

        .parent-page table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        .parent-page th {
            background: #f9fafb;
            text-align: left;
            padding: 14px 18px;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        .parent-page th:nth-child(5),
        .parent-page td:nth-child(3) {
            text-align: center;
        }

        .parent-page td {
            padding: 15px 18px;
            border-top: 1px solid #f0f0f0;
            font-size: 13px;
            vertical-align: middle;
        }

        .parent-page tbody tr:hover td {
            background: #fafafa;
        }

        .parent-page .parent-info {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 180px;
        }

        .parent-page .parent-avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            background: #e0e7ff;
            color: #4338ca;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            overflow: hidden;
        }

        .parent-page .parent-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .parent-page .parent-info strong {
            display: block;
        }

        .parent-page .parent-info small {
            display: block;
            color: #6b7280;
            margin-top: 4px;
        }

        .parent-page .badge {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
            white-space: nowrap;
        }

        .parent-page .badge-active {
            background: #dcfce7;
            color: #15803d;
        }

        .parent-page .badge-inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .parent-page .badge-neutral {
            background: #f3f4f6;
            color: #4b5563;
        }

        .parent-page .actions {
            display: flex;
            gap: 6px;
        }

        .parent-page .action-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            background: #f3f4f6;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .parent-page .action-btn:hover {
            background: #e5e7eb;
        }

        .parent-page .delete-btn:hover {
            background: #fee2e2;
        }

        .parent-page .empty {
            padding: 45px;
            text-align: center;
            color: #6b7280;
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

        .parent-page .pagination-wrap {
            padding: 18px;
            border-top: 1px solid #e5e7eb;
        }

        .parent-page .pagination-wrap nav p {
            font-size: 12px;
            color: #6b7280;
        }

        .parent-page .delete-form {
            display: inline-flex;
            margin: 0;
        }

        @media(max-width: 1000px) {
            .parent-page .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 768px) {
            .parent-page {
                padding: 18px;
            }

            .parent-page .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .parent-page .filters {
                flex-direction: column;
                align-items: stretch;
            }

            .parent-page .search {
                min-width: 0;
                width: 100%;
            }

            .parent-page .filters select {
                width: 100%;
            }

            .parent-page .filter-actions {
                flex-wrap: wrap;
            }
        }

        @media(max-width: 500px) {
            .parent-page .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <main class="parent-page">

        <div class="page-header">
            <div>
                <h2>Parents/Guardians Management</h2>
                <p>View, create, edit and manage parent/guardian records.</p>
            </div>

            <a href="{{ route('admin.parents.create') }}" class="btn btn-primary">
                Add Parent
            </a>
        </div>

        {{-- Feedback messages --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- Statistics based on the records currently returned by the controller --}}
        <div class="stats">

            <div class="stat-card">
                <div>
                    <h3>{{ $parentGuardians->total() }}</h3>
                    <p>Total Parent/Guardian Records</p>
                </div>
                <i class="fa-solid fa-users"></i>

            </div>

            <div class="stat-card">
                <div>
                    <h3>
                        {{ $parentGuardians->getCollection()->filter(fn($parent) => ($parent->status?->value ?? $parent->status) === 'active')->count() }}
                    </h3>
                    <p>Active on This Page</p>
                </div>
                <i class="fa-solid fa-square-check"></i>

            </div>

            <div class="stat-card">
                <div>
                    <h3>
                        {{ $parentGuardians->getCollection()->filter(fn($parent) => ($parent->gender?->value ?? $parent->gender) === 'male')->count() }}
                    </h3>
                    <p>Male on This Page</p>
                </div>
                <i class="fa-solid fa-mars"></i>

            </div>

            <div class="stat-card">
                <div>
                    <h3>
                        {{ $parentGuardians->getCollection()->filter(fn($parent) => ($parent->gender?->value ?? $parent->gender) === 'female')->count() }}
                    </h3>
                    <p>Female on This Page</p>
                </div>
                <i class="fa-solid fa-venus"></i>

            </div>

        </div>

        <div class="table-card">

            {{-- Search and filters --}}
            <div class="table-toolbar">
                <form action="{{ route('admin.parents.index') }}" method="GET" class="filters">
                    <div class="search">
                        <span> <i class="fa-solid fa-search"></i> </span>

                        <input type="search" id="search" name="search" value="{{ request('search') }}"
                            placeholder="Search by name, email or phone...">
                    </div>

                    <select id="gender" name="gender">
                        <option value="">All Genders</option>

                        @foreach ($genders as $gender)
                            <option value="{{ $gender->value }}" @selected(request('gender') === $gender->value)>
                                {{ method_exists($gender, 'label') ? $gender->label() : ucfirst($gender->value) }}
                            </option>
                        @endforeach
                    </select>

                    <select id="status" name="status">
                        <option value="">All Statuses</option>

                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                                {{ method_exists($status, 'label') ? $status->label() : ucfirst(str_replace('_', ' ', $status->value)) }}
                            </option>
                        @endforeach
                    </select>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            Apply Filters
                        </button>

                        <a href="{{ route('admin.parents.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- Parent/guardian table --}}
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>

                            <th>Parent/Guardian</th>
                            <th>Record ID</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Gender</th>
                            <th>Occupation</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($parentGuardians as $parentGuardian)
                            @php
                                $firstName = $parentGuardian->first_name ?? ($parentGuardian->user?->first_name ?? '');

                                $lastName = $parentGuardian->last_name ?? ($parentGuardian->user?->last_name ?? '');

                                $fullName = trim($firstName . ' ' . $lastName);

                                $genderValue = $parentGuardian->gender?->value ?? ($parentGuardian->gender ?? '');

                                $statusValue = $parentGuardian->status?->value ?? ($parentGuardian->status ?? '');

                                $occupationValue =
                                    $parentGuardian->occupation?->value ?? ($parentGuardian->occupation ?? '');

                                $initials = mb_strtoupper(mb_substr($firstName, 0, 1) . mb_substr($lastName, 0, 1));
                            @endphp

                            <tr>
                                <td>
                                    <div class="parent-info">
                                        <div class="parent-avatar">
                                            @if ($parentGuardian->photo)
                                                <img src="{{ asset('storage/' . $parentGuardian->photo) }}"
                                                    alt="{{ $fullName }}">
                                            @else
                                                {{ $initials ?: 'P' }}
                                            @endif
                                        </div>

                                        <div>
                                            <strong>
                                                {{ $fullName ?: 'Unnamed Parent/Guardian' }}
                                            </strong>
                                            <small>
                                                {{ $parentGuardian->user?->username ?? ($parentGuardian->user?->email ?? 'No linked account') }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $parentGuardian->parent_id ?? $parentGuardian->id }}</td>

                                <td>{{ $parentGuardian->phone_number ?: '—' }}</td>

                                <td>{{ $parentGuardian->user?->email ?? '—' }}</td>

                                <td>
                                    {{ $genderValue !== '' ? ucfirst(str_replace('_', ' ', $genderValue)) : '—' }}
                                </td>

                                <td>
                                    {{ $occupationValue !== '' ? ucfirst(str_replace('_', ' ', $occupationValue)) : '—' }}
                                </td>

                                <td>
                                    <span
                                        class="badge {{ $statusValue === 'active' ? 'badge-active' : ($statusValue === 'inactive' ? 'badge-inactive' : 'badge-neutral') }}">
                                        {{ $statusValue !== '' ? ucfirst(str_replace('_', ' ', $statusValue)) : 'Unknown' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a href="{{ route('admin.parents.show', $parentGuardian) }}" class="action-btn"
                                            title="View parent/guardian" aria-label="View parent/guardian">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.parents.edit', $parentGuardian) }}" class="action-btn"
                                            title="Edit parent/guardian" aria-label="Edit parent/guardian">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form action="{{ route('admin.parents.destroy', $parentGuardian) }}" method="POST"
                                            class="delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this parent/guardian record? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-btn delete-btn"
                                                title="Delete parent/guardian" aria-label="Delete parent/guardian">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty">
                                        <h3>No parent/guardian records found</h3>
                                        <p style="margin-top: 8px;">
                                            Try changing your search or filters, or add a new parent/guardian.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($parentGuardians->hasPages())
                <div class="pagination-wrap">
                    {{ $parentGuardians->links() }}
                </div>
            @endif

        </div>
    </main>
@endsection
