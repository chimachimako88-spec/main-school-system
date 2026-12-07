@extends('layouts.admin')

@section('title', 'Accountants')
<link rel="stylesheet" href="https://cloudflare.com">



{{-- <link rel="stylesheet" href="{{ asset('admin/index.css') }}"> --}}

{{-- Additional styles specific to the Accountants page --}}
<style>
    .users-page {
        padding: 28px;
        color: #1f2937;
    }

    .users-content {
        width: 100%;
        max-width: 1600px;
        margin: 0 auto;
    }

    .accountants-breadcrumb {
        color: #6b7280;
        font-size: 13px;
        margin-bottom: 22px;
    }

    .accountants-breadcrumb a {
        color: #2563eb;
        text-decoration: none;
    }

    .users-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .users-header h1 {
        margin: 0 0 7px;
        font-size: 25px;
        font-weight: 700;
        color: #111827;
    }

    .users-header p {
        margin: 0;
        color: #6b7280;
        font-size: 13px;
    }

    .page-eyebrow {
        display: block;
        margin-bottom: 7px;
        color: #2563eb;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .users-page .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        text-decoration: none;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: background .2s ease, border-color .2s ease;
        white-space: nowrap;
    }

    .users-page .btn-primary {
        background: #2563eb;
        color: #fff;
    }

    .users-page .btn-primary:hover {
        background: #1d4ed8;
    }

    .users-page .btn-light {
        background: #fff;
        border-color: #d1d5db;
        color: #374151;
    }

    .users-page .btn-light:hover {
        background: #f9fafb;
    }

    .users-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .users-stats .stat-card {
        min-width: 0;
        padding: 20px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 2px 5px rgb(15 23 42 / 3%);
    }

    .users-stats .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .users-stats .stat-label {
        color: #6b7280;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .users-stats .stat-card h2 {
        margin: 0;
        color: #111827;
        font-size: 27px;
        font-weight: 700;
    }

    .users-stats .stat-description {
        margin-top: 8px;
        color: #9ca3af;
        font-size: 12px;
    }

    .users-stats .stat-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 10px;
        font-size: 21px;
    }

    .users-stats .icon-blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .users-stats .icon-green {
        background: #dcfce7;
        color: #15803d;
    }

    .users-stats .icon-purple {
        background: #ede9fe;
        color: #7c3aed;
    }

    .users-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 14px 16px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 13px;
    }

    .users-alert.alert-success {
        color: #166534;
        background: #dcfce7;
        border-color: #bbf7d0;
    }

    .users-alert.alert-danger {
        color: #991b1b;
        background: #fee2e2;
        border-color: #fecaca;
    }

    .users-alert ul {
        margin: 7px 0 0;
        padding-left: 18px;
    }

    .users-panel {
        overflow: hidden;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 2px 5px rgb(15 23 42 / 3%);
    }

    .panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .panel-heading h2 {
        margin: 0 0 5px;
        font-size: 17px;
        color: #111827;
    }

    .panel-heading p {
        margin: 0;
        color: #6b7280;
        font-size: 12px;
    }

    .results-count {
        color: #6b7280;
        font-size: 12px;
    }

    .users-filters {
        display: grid;
        grid-template-columns: minmax(220px, 1fr) 210px auto auto;
        gap: 12px;
        padding: 18px 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .search-field {
        position: relative;
        min-width: 0;
    }

    .search-field .search-icon {
        position: absolute;
        top: 50%;
        left: 13px;
        transform: translateY(-50%);
        color: #9ca3af;
        pointer-events: none;
    }

    .users-filters .form-control {
        width: 100%;
        min-width: 0;
        min-height: 41px;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        outline: none;
        background: #fff;
        color: #374151;
        font-size: 13px;
    }

    .users-filters .search-field .form-control {
        padding-left: 38px;
    }

    .users-filters .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
    }

    .users-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
    }

    .users-table thead {
        background: #f9fafb;
    }

    .users-table th,
    .users-table td {
        padding: 15px 18px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        font-size: 13px;
        white-space: nowrap;
    }

    .users-table th {
        color: #6b7280;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .4px;
        text-transform: uppercase;
    }

    .users-table tbody tr:hover {
        background: #fafafa;
    }

    .user-details {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .user-avatar,
    .avatar-placeholder {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 50%;
        background: #dbeafe;
        color: #2563eb;
        font-size: 13px;
        font-weight: 700;
    }

    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .user-text {
        min-width: 0;
    }

    .user-name {
        color: #111827;
        font-weight: 600;
    }

    .user-email {
        margin-top: 4px;
        color: #6b7280;
        font-size: 12px;
    }

    .user-username {
        margin-top: 3px;
        color: #9ca3af;
        font-size: 11px;
    }

    .role-badge,
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .role-badge {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .status-inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-other {
        background: #f3f4f6;
        color: #4b5563;
    }

    .user-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .action-button {
        width: 33px;
        height: 33px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 6px;
        background: #f3f4f6;
        color: #374151;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .action-button:hover {
        background: #e5e7eb;
    }

    .action-button.delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .delete-form {
        display: inline-flex;
        margin: 0;
    }

    .empty-state {
        padding: 48px 20px;
        text-align: center;
        color: #6b7280;
    }

    .empty-state .empty-icon {
        margin-bottom: 12px;
        font-size: 35px;
    }

    .empty-state h3 {
        margin: 0 0 8px;
        color: #374151;
        font-size: 17px;
    }

    .empty-state p {
        margin: 0;
        font-size: 13px;
    }

    .users-pagination {
        padding: 18px 20px;
    }

    .users-pagination nav {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    @media (max-width: 1000px) {
        .users-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .users-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .users-page {
            padding: 18px;
        }

        .users-stats {
            grid-template-columns: 1fr;
        }

        .users-filters {
            grid-template-columns: 1fr;
        }

        .users-header h1 {
            font-size: 22px;
        }

        .panel-heading {
            align-items: flex-start;
        }
    }

    @media (max-width: 380px) {
        .users-page {
            padding: 12px;
        }

        .users-stats .stat-card {
            padding: 15px;
        }

        .users-header .btn {
            width: 100%;
        }
    }
</style>


@section('content')
    <main class="users-page">
        <div class="users-content">

            <div class="accountants-breadcrumb">
                Finance / <strong>Accountants</strong>
            </div>

            <header class="users-header">
                <div>
                    <span class="page-eyebrow">Finance Management</span>
                    <h1>Accountants</h1>
                    <p>Manage accountant profiles and their employment status.</p>
                </div>

                <a href="{{ route('admin.accountants.create') }}" class="btn btn-primary">

                    Add Accountant
                </a>
            </header>

            @if (session('status'))
                <div class="users-alert alert-success" role="status">

                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="users-alert alert-danger" role="alert">

                    <div>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @php
                $totalAccountants = $accountants->total();

                $activeStatus = collect($statuses)->first(fn($item) => strtolower($item->value) === 'active');

                $activeAccountants = $activeStatus
                    ? \App\Models\Accountant::where('status', $activeStatus->value)->count()
                    : 0;
            @endphp

            <section class="users-stats">
                <article class="stat-card">
                    <div class="stat-top">
                        <div>
                            <div class="stat-label">Total Accountants</div>
                            <h2>{{ number_format($totalAccountants) }}</h2>
                        </div>
                        <i class="fa-solid fa-equals"></i>
                    </div>
                    <p class="stat-description">Accountants matching your current filters.</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <div>
                            <div class="stat-label">Active Accountants</div>
                            <h2>{{ number_format($activeAccountants) }}</h2>
                        </div>
                        <i class="fa-solid fa-square-check"></i>
                    </div>
                    <p class="stat-description">Accountants currently marked active.</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <div>
                            <div class="stat-label">Records on This Page</div>
                            <h2>{{ number_format($accountants->count()) }}</h2>
                        </div>
                        <i class="fa-solid fa-microphone"></i>
                    </div>
                    <p class="stat-description">Accountant profiles displayed on this page.</p>
                </article>
            </section>

            <section class="users-panel">
                <div class="panel-heading">
                    <div>
                        <h2>Accountant List</h2>
                        <p>Search, filter, view, edit, or remove accountant profiles.</p>
                    </div>

                    <span class="results-count">
                        {{ number_format($totalAccountants) }} result(s)
                    </span>
                </div>

                <form method="GET" action="{{ route('admin.accountants.index') }}" class="users-filters">
                    <div class="search-field">
                        <span class="search-icon" aria-hidden="true">⌕</span>
                        <input type="search" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}"
                            placeholder="Search name, email or position..." aria-label="Search accountants">
                    </div>

                    <select name="status" class="form-control" aria-label="Filter by status">
                        <option value="">All Statuses</option>

                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>
                                {{ method_exists($status, 'label') ? $status->label() : ucfirst($status->value) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn btn-primary">
                        Search
                    </button>

                    <a href="{{ route('admin.accountants.index') }}" class="btn btn-light">
                        Reset
                    </a>
                </form>

                <div class="users-table-wrapper">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>Accountant</th>
                                <th>Accountant ID</th>
                                <th>Position</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($accountants as $accountant)
                                @php
                                    $firstName = $accountant->first_name ?? '';
                                    $lastName = $accountant->last_name ?? '';
                                    $fullName = trim($firstName . ' ' . $lastName);

                                    $statusValue =
                                        $accountant->status instanceof \BackedEnum
                                            ? $accountant->status->value
                                            : (string) $accountant->status;

                                    $isActive = strtolower($statusValue) === 'active';

                                    $initials = mb_strtoupper(mb_substr($firstName, 0, 1) . mb_substr($lastName, 0, 1));
                                @endphp

                                <tr>
                                    <td>
                                        <div class="user-details">
                                            @if (!empty($accountant->photo))
                                                <div class="user-avatar">
                                                    <img src="{{ asset('storage/' . $accountant->photo) }}"
                                                        alt="{{ $fullName }}">
                                                </div>
                                            @else
                                                <div class="avatar-placeholder">
                                                    {{ $initials ?: 'AC' }}
                                                </div>
                                            @endif

                                            <div class="user-text">
                                                <div class="user-name">
                                                    {{ $fullName !== '' ? $fullName : 'Unnamed Accountant' }}
                                                </div>
                                                <div class="user-email">
                                                    {{ $accountant->email ?: 'No email provided' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        {{ $accountant->accountant_no }}
                                    </td>

                                    <td>
                                        <span class="role-badge">
                                            {{ $accountant->position ?: 'Not specified' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span
                                            class="status-badge {{ $isActive ? 'status-active' : (strtolower($statusValue) === 'inactive' ? 'status-inactive' : 'status-other') }}">
                                            {{ ucfirst($statusValue ?: 'Unknown') }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="user-actions">
                                            <a href="{{ route('admin.accountants.show', $accountant) }}"
                                                class="action-button" title="View accountant" aria-label="View accountant">
                                                <i class="fa-regular fa-eye"></i>
                                            </a>


                                            <a href="{{ route('admin.accountants.edit', $accountant) }}"
                                                class="action-button" title="Edit accountant" aria-label="Edit accountant">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <form action="{{ route('admin.accountants.destroy', $accountant) }}"
                                                method="POST" class="delete-form"
                                                onsubmit="return confirm('Are you sure you want to delete this accountant profile? The linked login account will remain.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-button delete"
                                                    title="Delete accountant" aria-label="Delete accountant">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <div class="empty-icon" aria-hidden="true">♙</div>
                                            <h3>No accountants found</h3>
                                            <p>Try another search or add a new accountant profile.</p>
                                            <div style="margin-top: 18px;">
                                                <a href="{{ route('admin.accountants.create') }}" class="btn btn-primary">
                                                    + Add Accountant
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($accountants->hasPages())
                    <div class="users-pagination">
                        {{ $accountants->appends(request()->query())->links() }}
                    </div>
                @endif
            </section>
        </div>
    </main>
@endsection
