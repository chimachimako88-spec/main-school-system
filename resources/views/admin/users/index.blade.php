@extends('layouts.admin')

@section('title', 'Users')

@section('content')
    <link rel="stylesheet" href="{{ asset('admin/user/index.css') }}">
    <link rel="stylesheet" href="https://cloudflare.com">


    <div class="users-page">
        <div class="users-content">

            {{-- Page Header --}}
            <header class="users-header">
                <div class="header-text">
                    <span class="page-eyebrow">ADMINISTRATION / USER MANAGEMENT</span>
                    <h1>Users</h1>
                    <p>Manage system accounts, permissions, and user access.</p>
                </div>

                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    Add New User
                </a>
            </header>

            {{-- Statistics --}}
            <section class="users-stats">
                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Users</span>
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h2>{{ number_format($totalUsers) }}</h2>
                    <p class="stat-description">Registered system accounts</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <a class="stat-label"
                            href="{{ route('admin.users.index', ['status' => \App\Enums\UserStatus::Active->value]) }}">
                            Active Users
                        </a>
                        <i class="fa-solid fa-square-check"></i>
                    </div>
                    <h2>
                        <a href="{{ route('admin.users.index', ['status' => \App\Enums\UserStatus::Active->value]) }}"
                            aria-label="View all active users">{{ number_format($activeUsers) }}</a>
                    </h2>
                    <p class="stat-description">Accounts currently active</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <a class="stat-label"
                            href="{{ route('admin.users.index', ['status' => \App\Enums\UserStatus::Inactive->value]) }}">
                            Inactive Users
                        </a>
                        <i class="fa-regular fa-square"></i>
                    </div>
                    <h2>
                        <a href="{{ route('admin.users.index', ['status' => \App\Enums\UserStatus::Inactive->value]) }}"
                            aria-label="View all inactive users">{{ number_format($inactiveUsers) }}</a>
                    </h2>
                    <p class="stat-description">Accounts currently inactive</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Suspended Users</span>
                        <i class="fa-solid fa-ban"></i>
                    </div>
                    <h2>{{ number_format($suspendedUsers) }}</h2>
                    <p class="stat-description">Accounts currently suspended</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <a class="stat-label" href="{{ route('admin.users.index', ['presence' => 'online']) }}">
                            In Portal
                        </a>
                        <i class="fa-solid fa-circle" style="color: #2ecc71;"></i>
                    </div>
                    <h2>
                        <a href="{{ route('admin.users.index', ['presence' => 'online']) }}"
                            aria-label="View users active in their portal">{{ number_format($onlineUsers) }}</a>
                    </h2>
                    <p class="stat-description">Activity within the last {{ $onlineWindowMinutes }} minutes</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <a class="stat-label" href="{{ route('admin.users.index', ['presence' => 'offline']) }}">
                            Not In Portal
                        </a>
                        <i class="fa-regular fa-circle" style="color: #95a5a6;"></i>
                    </div>
                    <h2>
                        <a href="{{ route('admin.users.index', ['presence' => 'offline']) }}"
                            aria-label="View users not currently active in their portal">{{ number_format($offlineUsers) }}</a>
                    </h2>
                    <p class="stat-description">No portal activity within the last {{ $onlineWindowMinutes }} minutes</p>
                </article>
            </section>

            {{-- Flash Messages --}}
            @if (session('status'))
                <div class="users-alert alert-success" role="status">
                    ✓ {{ session('status') }}
                </div>
            @endif

            @if (session('success'))
                <div class="users-alert alert-success" role="status">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if ($errors->has('user'))
                <div class="users-alert alert-danger" role="alert">
                    {{ $errors->first('user') }}
                </div>
            @endif

            @if ($errors->any() && !$errors->has('user'))
                <div class="users-alert alert-danger" role="alert">
                    <strong>Please check the following errors:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Users Panel --}}
            <section class="users-panel">

                <div class="panel-heading">
                    <div>
                        <h2>All Users</h2>
                        <p>Search and filter accounts across all pages.</p>
                    </div>

                    <span class="results-count" id="totalUsersCount">
                        {{ number_format($users->total()) }} users
                    </span>
                </div>

                {{-- Backend search and filters --}}
                <form action="{{ route('admin.users.index') }}" method="GET" class="users-filters" id="usersFilters">

                    <div class="search-field">
                        <span class="search-icon" aria-hidden="true">⌕</span>

                        <input type="search" id="userSearch" name="search" value="{{ request('search') }}"
                            placeholder="Search name, email, username, phone or ID..." aria-label="Search users"
                            autocomplete="off">

                        <button type="button" id="clearUserSearch" class="clear-search" aria-label="Clear search"
                            @if (blank(request('search'))) hidden @endif>&times;</button>
                    </div>

                    <select id="roleFilter" name="role" aria-label="Filter by role">
                        <option value="">All Roles</option>

                        @foreach ($roleOptions as $role)
                            <option value="{{ $role['key'] }}" @selected(request('role') === $role['key'])>
                                {{ $role['label'] }}
                            </option>
                        @endforeach
                    </select>

                    <select id="statusFilter" name="status" aria-label="Filter by status">
                        <option value="">All Statuses</option>

                        @foreach ($statuses as $status)
                            <option value="{{ strtolower($status->value) }}" @selected(request('status') === $status->value)>
                                {{ method_exists($status, 'label') ? $status->label() : ucfirst(str_replace('_', ' ', $status->value)) }}
                            </option>
                        @endforeach
                    </select>

                    <select id="presenceFilter" name="presence" aria-label="Filter by portal activity">
                        <option value="">All portal activity</option>
                        <option value="online" @selected(request('presence') === 'online')>Currently in portal</option>
                        <option value="offline" @selected(request('presence') === 'offline')>Not currently in portal</option>
                    </select>

                    <button type="button" id="resetUserFilters" class="btn btn-light">
                        Reset Filters
                    </button>
                </form>

                <div class="quick-filter-info">
                    <span id="visibleUsersCount" aria-live="polite">
                        Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                        of {{ number_format($users->total()) }} matching users
                    </span>

                    <span id="filterStatus">
                        Search and filters run across all users
                    </span>
                </div>

                <form id="bulkDeleteUsersForm" action="{{ route('admin.users.bulk-destroy') }}" method="POST"
                    class="bulk-delete-users"
                    onsubmit="return confirm('Delete the selected accounts? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <span><strong id="selectedUsersCount">0</strong> accounts selected</span>
                    <button type="submit" class="btn btn-danger" id="deleteSelectedUsers" disabled>
                        Delete selected
                    </button>
                </form>

                {{-- Users Table --}}
                <div class="users-table-wrapper">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th class="bulk-select-heading">
                                    <input type="checkbox" id="selectAllUsers"
                                        aria-label="Select eligible users on this page">
                                </th>
                                <th>User Details</th>
                                <th>ID</th>
                                <th>Role</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Portal Activity</th>
                                <th>Password</th>
                                <th>Last Login</th>
                                <th class="actions-heading">Actions</th>
                            </tr>
                        </thead>

                        <tbody id="usersTableBody">

                            @forelse ($users as $user)
                                @php
                                    $firstName = $user->first_name ?? '';
                                    $lastName = $user->last_name ?? '';
                                    $fullName = trim($firstName . ' ' . $lastName);

                                    $roleValue = $user->role instanceof \BackedEnum ? $user->role->value : $user->role;

                                    $statusValue =
                                        $user->status instanceof \BackedEnum ? $user->status->value : $user->status;

                                    $roleValue = strtolower((string) $roleValue);
                                    $statusValue = strtolower((string) $statusValue);
                                    $canBulkDelete = in_array(
                                        $roleValue,
                                        ['student', 'accountant', 'staff', 'teacher', 'parent'],
                                        true,
                                    );

                                    $roleLabel = $user->role_label;

                                    $statusLabels = [
                                        'active' => 'Active',
                                        'is_active' => 'Active',
                                        'inactive' => 'Inactive',
                                        'suspended' => 'Suspended',
                                    ];
                                    $statusActionLabels = [
                                        'active' => 'Activate',
                                        'inactive' => 'Deactivate',
                                        'suspended' => 'Suspend',
                                    ];

                                    $statusLabel =
                                        $statusLabels[$statusValue] ?? ucfirst(str_replace('_', ' ', $statusValue));

                                    $isActive = in_array($statusValue, ['active', 'is_active'], true);

                                    $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
                                    $isOnline =
                                        $user->last_seen_at !== null &&
                                        \Illuminate\Support\Carbon::parse($user->last_seen_at)->gte(
                                            now()->subMinutes($onlineWindowMinutes),
                                        );
                                @endphp

                                <tr class="user-row" data-user-id="{{ $user->id }}"
                                    data-name="{{ strtolower($fullName) }}"
                                    data-email="{{ strtolower($user->email ?? '') }}"
                                    data-username="{{ strtolower($user->username ?? '') }}"
                                    data-phone="{{ strtolower($user->phone_number ?? '') }}"
                                    data-role="{{ $roleValue }}" data-status="{{ $statusValue }}">

                                    <td class="bulk-select-cell">
                                        @if ($canBulkDelete)
                                            <input type="checkbox" class="bulk-user-checkbox" name="users[]"
                                                value="{{ $user->id }}" form="bulkDeleteUsersForm"
                                                aria-label="Select {{ $fullName ?: 'user' }}">
                                        @endif
                                    </td>

                                    {{-- User Details --}}
                                    <td>
                                        <div class="user-details">
                                            @if ($user->photo)
                                                <img src="{{ asset('storage/' . $user->photo) }}"
                                                    alt="{{ $fullName ?: 'User' }}" class="user-avatar">
                                            @else
                                                <div class="user-avatar avatar-placeholder">
                                                    {{ $initials ?: '?' }}
                                                </div>
                                            @endif

                                            <div class="user-text">
                                                <a href="{{ route('admin.users.show', $user) }}" class="user-name">
                                                    {{ $fullName ?: 'Unnamed User' }}
                                                </a>

                                                <span class="user-email">
                                                    {{ $user->email }}
                                                </span>

                                                <span class="user-username">
                                                    {{ $user->username ?: 'No username' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- User ID --}}
                                    <td>
                                        <span class="user-id">#{{ $user->id }}</span>
                                    </td>

                                    {{-- Role --}}
                                    <td>
                                        <span class="role-badge role-{{ $roleValue }}">
                                            {{ $roleLabel }}
                                        </span>
                                    </td>

                                    {{-- Phone --}}
                                    <td class="phone-cell">
                                        {{ $user->phone_number ?: '—' }}
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        <span class="status-badge {{ $isActive ? 'status-active' : 'status-inactive' }}">
                                            <span class="status-dot"></span>
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status-badge {{ $isOnline ? 'status-active' : 'status-inactive' }}">
                                            <span class="status-dot"></span>
                                            {{ $isOnline ? 'In portal' : 'Not in portal' }}
                                        </span>
                                        @if ($user->last_seen_at)
                                            <span class="login-time">
                                                Last seen
                                                {{ \Illuminate\Support\Carbon::parse($user->last_seen_at)->diffForHumans() }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Password --}}
                                    <td>
                                        <span class="password-badge">
                                            <span aria-hidden="true">✓</span>
                                            Password Set
                                        </span>
                                    </td>

                                    {{-- Last Login --}}
                                    <td class="login-cell">
                                        @if ($user->last_login_at)
                                            <span class="login-date">
                                                {{ $user->last_login_at->format('d M Y') }}
                                            </span>
                                            <span class="login-time">
                                                {{ $user->last_login_at->format('h:i A') }}
                                            </span>
                                        @else
                                            <span class="never-login">Never</span>
                                        @endif
                                    </td>

                                    {{-- Actions --}}
                                    <td>
                                        <div class="user-actions">

                                            <a href="{{ route('admin.users.show', $user) }}"
                                                class="action-button view-action" title="View user"
                                                aria-label="View user">
                                                <i class="fa-regular fa-eye"></i>
                                            </a>

                                            <a href="{{ route('admin.users.edit', $user) }}"
                                                class="action-button edit-action" title="Edit user"
                                                aria-label="Edit user">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            @if (!auth()->user()->is($user))
                                                <details class="user-status-details">
                                                    <summary class="action-button status-action"
                                                        title="Change user status" aria-label="Change user status">
                                                        <i class="fa-solid fa-user-shield"></i>
                                                    </summary>
                                                    <form action="{{ route('admin.users.status', $user) }}" method="POST"
                                                        class="user-status-form">
                                                        @csrf
                                                        @method('PATCH')
                                                        <label for="status-{{ $user->id }}">New status</label>
                                                        <select id="status-{{ $user->id }}" name="status" required>
                                                            <option value="" selected disabled>Choose status</option>
                                                            @foreach ($statuses as $targetStatus)
                                                                @continue($targetStatus->value === $statusValue)
                                                                <option value="{{ $targetStatus->value }}">
                                                                    {{ $statusActionLabels[$targetStatus->value] }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="reason-{{ $user->id }}">Reason <span aria-hidden="true">*</span></label>
                                                        <textarea id="reason-{{ $user->id }}" name="reason"
                                                            maxlength="1000" required
                                                            placeholder="Why is this status changing?"></textarea>
                                                        <button type="submit" class="btn btn-primary">
                                                            Save status
                                                        </button>
                                                    </form>
                                                </details>
                                            @endif

                                            @if (!auth()->user()->is($user))
                                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="action-button delete-action"
                                                        title="Delete user" aria-label="Delete user">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr class="server-empty-row">
                                    <td colspan="10">
                                        <div class="users-empty">
                                            <div class="empty-icon">♙</div>
                                            <h3>No users found</h3>
                                            <p>No user accounts are available.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                            {{-- JavaScript inserts the filtered empty state here --}}
                        </tbody>
                    </table>
                </div>

                {{-- Table Footer --}}
                <footer class="users-table-footer">
                    <p id="usersFooterText">
                        Showing
                        <strong>{{ $users->firstItem() ?? 0 }}</strong>
                        to
                        <strong>{{ $users->lastItem() ?? 0 }}</strong>
                        of
                        <strong>{{ $users->total() }}</strong>
                        users
                    </p>

                    <div class="users-pagination" id="usersPagination">
                        {{ $users->links() }}
                    </div>
                </footer>

            </section>
        </div>
    </div>

    {{-- Search and filters submit to the backend; results and pagination stay consistent. --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bulkDeleteForm = document.getElementById('bulkDeleteUsersForm');
            const userCheckboxes = Array.from(document.querySelectorAll('.bulk-user-checkbox'));
            const selectAllUsers = document.getElementById('selectAllUsers');
            const selectedUsersCount = document.getElementById('selectedUsersCount');
            const deleteSelectedUsers = document.getElementById('deleteSelectedUsers');

            const updateBulkDeleteState = function() {
                const selectedCount = userCheckboxes.filter(function(checkbox) {
                    return checkbox.checked;
                }).length;

                selectedUsersCount.textContent = String(selectedCount);
                deleteSelectedUsers.disabled = selectedCount === 0;
                selectAllUsers.checked = userCheckboxes.length > 0 && selectedCount === userCheckboxes.length;
                selectAllUsers.indeterminate = selectedCount > 0 && selectedCount < userCheckboxes.length;
            };

            userCheckboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', updateBulkDeleteState);
            });

            selectAllUsers.addEventListener('change', function() {
                userCheckboxes.forEach(function(checkbox) {
                    checkbox.checked = selectAllUsers.checked;
                });
                updateBulkDeleteState();
            });

            bulkDeleteForm.addEventListener('submit', function(event) {
                if (!userCheckboxes.some(function(checkbox) {
                        return checkbox.checked;
                    })) {
                    event.preventDefault();
                }
            });

            const searchInput = document.getElementById('userSearch');
            const roleFilter = document.getElementById('roleFilter');
            const statusFilter = document.getElementById('statusFilter');
            const presenceFilter = document.getElementById('presenceFilter');
            const resetButton = document.getElementById('resetUserFilters');
            const clearSearchButton = document.getElementById('clearUserSearch');
            if (!searchInput || !roleFilter || !statusFilter) {
                return;
            }

            roleFilter.addEventListener('change', function() {
                searchInput.form.requestSubmit();
            });
            statusFilter.addEventListener('change', function() {
                searchInput.form.requestSubmit();
            });
            presenceFilter.addEventListener('change', function() {
                searchInput.form.requestSubmit();
            });

            clearSearchButton.addEventListener('click', function() {
                searchInput.value = '';
                searchInput.form.requestSubmit();
            });

            resetButton.addEventListener('click', function() {
                searchInput.value = '';
                roleFilter.value = '';
                statusFilter.value = '';
                presenceFilter.value = '';

                searchInput.form.requestSubmit();
            });
        });
    </script>
@endsection
