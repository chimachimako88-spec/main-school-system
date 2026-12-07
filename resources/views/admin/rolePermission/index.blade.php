@extends('layouts.admin')

@section('title', 'Roles and permissions')

@section('content')
    @php
        $manageableRoles = $roles->filter(fn(array $entry): bool => !$entry['protected']);
        $customRoleCount = $roles->where('is_custom', true)->count();
        $enabledPermissionCount = $manageableRoles->sum('permission_count');
    @endphp

    <section class="role-access-page">
        <header class="role-access-heading">
            <div>
                <p class="role-access-eyebrow">ACCESS CONTROL</p>
                <h1>Roles and permissions</h1>
                <p>Manage built-in access and create custom roles for your school.</p>
            </div>
            <div class="role-access-heading-actions">
                <span class="role-access-badge">
                    <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                    Administrator access is protected
                </span>
                <a class="role-access-create" href="{{ route('admin.roles.create') }}">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    Create custom role
                </a>
            </div>
        </header>

        <div class="role-access-notice">
            <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
            <p>
                Custom roles inherit a non-admin portal and data scope. Their permissions replace standard grants and apply
                to every assigned account.
            </p>
        </div>

        @if (session('success'))
            <div class="role-access-flash success" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="role-access-flash error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="role-access-stats" aria-label="Role permission summary">
            <article class="role-access-stat">
                <span>Total roles</span>
                <strong>{{ $roles->count() }}</strong>
            </article>
            <article class="role-access-stat">
                <span>Custom roles</span>
                <strong>{{ $customRoleCount }}</strong>
            </article>
            <article class="role-access-stat">
                <span>Enabled permissions</span>
                <strong>{{ $enabledPermissionCount }}</strong>
            </article>
            <article class="role-access-stat">
                <span>Available permissions</span>
                <strong>{{ $permissionCount }}</strong>
            </article>
        </div>

        <div class="role-access-toolbar">
            <label for="role-search">Find a role</label>
            <div class="role-access-search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input id="role-search" type="search" placeholder="Search role name..." autocomplete="off">
            </div>
            <span id="role-result-count" aria-live="polite">{{ $roles->count() }} roles</span>
        </div>

        <div class="role-access-list" id="role-list">
            @foreach ($roles as $entry)
                <article class="role-access-card" data-role-card data-search="{{ strtolower($entry['label']) }}">
                    <div class="role-access-icon {{ $entry['protected'] ? 'is-admin' : '' }}" aria-hidden="true">
                        <i
                            class="fa-solid {{ $entry['protected'] ? 'fa-user-shield' : ($entry['is_custom'] ? 'fa-user-tag' : 'fa-users') }}"></i>
                    </div>

                    <div class="role-access-details">
                        <div class="role-access-title">
                            <h2>{{ $entry['label'] }}</h2>
                            @if ($entry['protected'])
                                <span class="role-access-system protected">Protected</span>
                            @elseif ($entry['is_custom'])
                                <span class="role-access-system custom">Custom role</span>
                            @else
                                <span class="role-access-system">System role</span>
                            @endif
                        </div>
                        @if ($entry['protected'])
                            <p>Full system access. Administrator permissions cannot be changed here.</p>
                        @elseif ($entry['is_custom'])
                            <p>
                                {{ $entry['base_role']->label() }} portal
                                · {{ $entry['permission_count'] }} of {{ $entry['available_count'] }} permissions enabled
                                · {{ $entry['user_count'] }} assigned
                                {{ \Illuminate\Support\Str::plural('user', $entry['user_count']) }}
                            </p>
                        @else
                            <p>{{ $entry['permission_count'] }} of {{ $entry['available_count'] }} available permissions
                                enabled</p>
                        @endif
                    </div>

                    @if ($entry['protected'])
                        <span class="role-access-protected-action">
                            <i class="fa-solid fa-lock" aria-hidden="true"></i>
                            Protected role
                        </span>
                    @else
                        <div class="role-access-actions">
                            <a class="role-access-manage" href="{{ route('admin.role-permissions.edit', $entry['key']) }}">
                                Permissions
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                            @if ($entry['is_custom'])
                                <a class="role-access-edit" href="{{ route('admin.roles.edit', $entry['key']) }}">Edit
                                    role</a>
                                @if ($entry['user_count'] > 0)
                                    <button class="role-access-delete" type="button" disabled
                                        title="Reassign users before deleting this role">In use</button>
                                @else
                                    <form method="POST" action="{{ route('admin.roles.destroy', $entry['key']) }}"
                                        onsubmit="return confirm('Delete this custom role?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="role-access-delete" type="submit">Delete</button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    @endif
                </article>
            @endforeach

            <p class="role-access-empty" id="role-empty-state" hidden>No roles match your search.</p>
        </div>
    </section>

    <style>
        .role-access-page {
            color: #172033;
            margin: 0 auto;
            max-width: 1100px;
            padding: 28px clamp(16px, 4vw, 36px) 48px;
        }

        .role-access-page *,
        .role-access-page *::before,
        .role-access-page *::after {
            box-sizing: border-box;
        }

        .role-access-page [hidden] {
            display: none !important;
        }

        .role-access-heading {
            align-items: flex-end;
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .role-access-heading-actions {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .role-access-create {
            align-items: center;
            background: #3156a6;
            border-radius: 8px;
            color: #fff;
            display: inline-flex;
            font-size: 12px;
            font-weight: 700;
            gap: 8px;
            padding: 9px 12px;
            text-decoration: none;
        }

        .role-access-create:hover {
            background: #244586;
        }

        .role-access-eyebrow {
            color: #3156a6;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .12em;
            margin: 0 0 7px;
        }

        .role-access-heading h1 {
            font-size: clamp(25px, 4vw, 32px);
            letter-spacing: -.03em;
            margin: 0;
        }

        .role-access-heading>div>p:last-child {
            color: #64748b;
            font-size: 14px;
            margin: 8px 0 0;
        }

        .role-access-badge,
        .role-access-system,
        .role-access-protected-action {
            align-items: center;
            border-radius: 999px;
            display: inline-flex;
            font-size: 11px;
            font-weight: 700;
            gap: 7px;
            white-space: nowrap;
        }

        .role-access-badge {
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #1d4ed8;
            padding: 8px 11px;
        }

        .role-access-notice {
            align-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            color: #475569;
            display: flex;
            gap: 11px;
            margin-bottom: 16px;
            padding: 13px 15px;
        }

        .role-access-notice i {
            color: #3156a6;
        }

        .role-access-notice p {
            font-size: 13px;
            line-height: 1.5;
            margin: 0;
        }

        .role-access-flash {
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 15px;
            padding: 12px 14px;
        }

        .role-access-flash p {
            margin: 0;
        }

        .role-access-flash p+p {
            margin-top: 5px;
        }

        .role-access-flash.success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
        }

        .role-access-flash.error {
            background: #fff7f7;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .role-access-stats {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            margin-bottom: 20px;
        }

        .role-access-stat {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            display: grid;
            gap: 8px;
            padding: 15px 17px;
        }

        .role-access-stat span {
            color: #64748b;
            font-size: 12px;
        }

        .role-access-stat strong {
            color: #172033;
            font-size: 24px;
            line-height: 1;
        }

        .role-access-toolbar {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 11px;
        }

        .role-access-toolbar label {
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .role-access-search {
            align-items: center;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            color: #64748b;
            display: flex;
            gap: 9px;
            max-width: 330px;
            min-width: 200px;
            padding: 0 11px;
        }

        .role-access-search:focus-within {
            border-color: #3156a6;
            box-shadow: 0 0 0 3px rgba(49, 86, 166, .12);
        }

        .role-access-search input {
            background: transparent;
            border: 0;
            color: #172033;
            font: inherit;
            font-size: 13px;
            min-height: 40px;
            outline: 0;
            width: 100%;
        }

        .role-access-toolbar>span {
            color: #64748b;
            font-size: 12px;
            margin-left: auto;
        }

        .role-access-list {
            display: grid;
            gap: 10px;
        }

        .role-access-card {
            align-items: center;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
            display: flex;
            gap: 14px;
            min-width: 0;
            padding: 15px 17px;
        }

        .role-access-icon {
            align-items: center;
            background: #eff6ff;
            border-radius: 10px;
            color: #3156a6;
            display: inline-flex;
            flex: 0 0 42px;
            height: 42px;
            justify-content: center;
        }

        .role-access-icon.is-admin {
            background: #f1f5f9;
            color: #475569;
        }

        .role-access-details {
            flex: 1;
            min-width: 0;
        }

        .role-access-title {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 4px;
        }

        .role-access-title h2 {
            font-size: 14px;
            margin: 0;
        }

        .role-access-details p {
            color: #64748b;
            font-size: 12px;
            line-height: 1.45;
            margin: 0;
        }

        .role-access-system {
            background: #f1f5f9;
            color: #64748b;
            padding: 4px 8px;
        }

        .role-access-system.protected {
            background: #fef3c7;
            color: #92400e;
        }

        .role-access-system.custom {
            background: #ecfdf5;
            color: #047857;
        }

        .role-access-actions {
            align-items: center;
            display: flex;
            flex: 0 0 auto;
            flex-wrap: wrap;
            gap: 7px;
            justify-content: flex-end;
        }

        .role-access-manage,
        .role-access-edit,
        .role-access-delete,
        .role-access-protected-action {
            justify-content: center;
            padding: 9px 12px;
        }

        .role-access-manage {
            background: #3156a6;
            border-radius: 8px;
            color: #fff;
            display: inline-flex;
            font-size: 12px;
            font-weight: 700;
            gap: 8px;
            text-decoration: none;
        }

        .role-access-manage:hover {
            background: #244586;
        }

        .role-access-edit,
        .role-access-delete {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            display: inline-flex;
            font: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .role-access-edit {
            background: #fff;
            color: #334155;
        }

        .role-access-delete {
            background: #fff7f7;
            border-color: #fecaca;
            color: #b91c1c;
            cursor: pointer;
        }

        .role-access-delete:disabled {
            background: #f1f5f9;
            border-color: #e2e8f0;
            color: #64748b;
            cursor: not-allowed;
        }

        .role-access-actions form {
            margin: 0;
        }

        .role-access-protected-action {
            color: #64748b;
            flex: 0 0 auto;
        }

        .role-access-empty {
            background: #fff;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            color: #64748b;
            font-size: 13px;
            margin: 0;
            padding: 28px;
            text-align: center;
        }

        .role-access-manage:focus-visible,
        .role-access-create:focus-visible,
        .role-access-edit:focus-visible,
        .role-access-delete:focus-visible,
        .role-access-search input:focus-visible {
            outline: 3px solid rgba(49, 86, 166, .25);
            outline-offset: 2px;
        }

        @media (max-width: 800px) {
            .role-access-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .role-access-card {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .role-access-actions,
            .role-access-protected-action {
                margin-left: 56px;
            }

            .role-access-toolbar {
                align-items: stretch;
            }

            .role-access-search {
                max-width: none;
                width: 100%;
            }
        }
    </style>

    <script>
        (() => {
            const search = document.getElementById('role-search');
            const cards = Array.from(document.querySelectorAll('[data-role-card]'));
            const resultCount = document.getElementById('role-result-count');
            const emptyState = document.getElementById('role-empty-state');

            search.addEventListener('input', () => {
                const query = search.value.trim().toLocaleLowerCase();
                let visibleCount = 0;

                cards.forEach((card) => {
                    const isVisible = card.dataset.search.includes(query);
                    card.hidden = !isVisible;
                    visibleCount += Number(isVisible);
                });

                resultCount.textContent = `${visibleCount} role${visibleCount === 1 ? '' : 's'}`;
                emptyState.hidden = visibleCount > 0;
            });
        })();
    </script>
@endsection
