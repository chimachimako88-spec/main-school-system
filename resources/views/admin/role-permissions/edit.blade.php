@extends('layouts.admin')

@section('title', 'Manage ' . $roleLabel . ' permissions')

@section('content')
    <section class="role-permissions-edit-page">
        <a class="permissions-back-link" href="{{ route('admin.role-permissions.index') }}">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            All roles
        </a>

        <header class="permissions-edit-heading">
            <div>
                <p class="permissions-eyebrow">ROLE ACCESS</p>
                <h1>{{ $roleLabel }} permissions</h1>
                <p>Choose the features available to this role. It uses the {{ $baseRoleLabel }} portal and data scope.</p>
            </div>
        </header>

        @if (session('success'))
            <div class="permissions-success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="permissions-error" role="alert">
                <strong>Permissions could not be saved.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.role-permissions.update', $roleKey) }}">
            @csrf
            @method('PUT')

            <div class="permissions-edit-groups">
                @foreach ($groups as $groupName => $permissions)
                    <section class="permissions-edit-group">
                        <h2>{{ $groupName }}</h2>
                        <div class="permissions-checkbox-list">
                            @foreach ($permissions as $key => $permission)
                                <label class="permissions-checkbox-row">
                                    @if ($key === 'dashboard.view')
                                        <input type="checkbox" checked disabled>
                                        <input type="hidden" name="permissions[]" value="{{ $key }}">
                                    @else
                                        <input type="checkbox" name="permissions[]" value="{{ $key }}"
                                            @checked(in_array($key, old('permissions', $assignedPermissions), true))>
                                    @endif
                                    <span class="permissions-checkbox-copy">
                                        <strong>{{ $permission['label'] }}</strong>
                                        <small>{{ $permission['description'] }}</small>
                                        @if ($key === 'dashboard.view')
                                            <small>Required and cannot be removed.</small>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <footer class="permissions-edit-actions">
                <a class="permissions-cancel-button" href="{{ route('admin.role-permissions.index') }}">Cancel</a>
                <button class="permissions-save-button" type="submit">
                    <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                    Save permissions
                </button>
            </footer>
        </form>
    </section>

    <style>
        .role-permissions-edit-page {
            color: #172033;
            margin: 0 auto;
            max-width: 1080px;
            padding: 28px clamp(16px, 4vw, 36px) 48px;
        }

        .role-permissions-edit-page *,
        .role-permissions-edit-page *::before,
        .role-permissions-edit-page *::after {
            box-sizing: border-box;
        }

        .permissions-back-link {
            align-items: center;
            color: #64748b;
            display: inline-flex;
            font-size: 13px;
            font-weight: 600;
            gap: 8px;
            margin-bottom: 20px;
            text-decoration: none;
        }

        .permissions-back-link:hover {
            color: #3156a6;
        }

        .permissions-eyebrow {
            color: #3156a6;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .12em;
            margin: 0 0 7px;
        }

        .permissions-edit-heading {
            margin-bottom: 22px;
        }

        .permissions-edit-heading h1 {
            font-size: clamp(25px, 4vw, 32px);
            letter-spacing: -.03em;
            margin: 0;
        }

        .permissions-edit-heading p:not(.permissions-eyebrow) {
            color: #64748b;
            font-size: 14px;
            margin: 8px 0 0;
        }

        .permissions-error {
            background: #fff7f7;
            border: 1px solid #fecaca;
            border-radius: 9px;
            color: #991b1b;
            font-size: 13px;
            margin-bottom: 16px;
            padding: 13px 15px;
        }

        .permissions-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 9px;
            color: #047857;
            font-size: 13px;
            margin-bottom: 16px;
            padding: 13px 15px;
        }

        .permissions-error ul {
            margin: 6px 0 0;
            padding-left: 19px;
        }

        .permissions-edit-groups {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .permissions-edit-group {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
            overflow: hidden;
        }

        .permissions-edit-group h2 {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            margin: 0;
            padding: 13px 16px;
        }

        .permissions-checkbox-list {
            display: grid;
            padding: 3px 16px;
        }

        .permissions-checkbox-row {
            align-items: flex-start;
            border-bottom: 1px solid #f1f5f9;
            cursor: pointer;
            display: flex;
            gap: 11px;
            padding: 13px 0;
        }

        .permissions-checkbox-row:last-child {
            border-bottom: 0;
        }

        .permissions-checkbox-row input {
            accent-color: #3156a6;
            height: 16px;
            margin: 2px 0 0;
            width: 16px;
        }

        .permissions-checkbox-copy {
            display: grid;
            gap: 4px;
        }

        .permissions-checkbox-copy strong {
            color: #334155;
            font-size: 13px;
        }

        .permissions-checkbox-copy small {
            color: #64748b;
            font-size: 11px;
            line-height: 1.45;
        }

        .permissions-edit-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 18px;
        }

        .permissions-cancel-button,
        .permissions-save-button {
            align-items: center;
            border-radius: 8px;
            display: inline-flex;
            font-size: 13px;
            font-weight: 700;
            gap: 8px;
            justify-content: center;
            min-height: 42px;
            padding: 0 15px;
            text-decoration: none;
        }

        .permissions-cancel-button {
            background: #fff;
            border: 1px solid #e2e8f0;
            color: #475569;
        }

        .permissions-save-button {
            background: #3156a6;
            border: 1px solid #3156a6;
            color: #fff;
            cursor: pointer;
        }

        .permissions-save-button:hover {
            background: #244586;
        }

        .permissions-cancel-button:focus-visible,
        .permissions-save-button:focus-visible,
        .permissions-back-link:focus-visible {
            outline: 3px solid rgba(49, 86, 166, .25);
            outline-offset: 2px;
        }

        @media (max-width: 700px) {
            .permissions-edit-groups {
                grid-template-columns: 1fr;
            }

            .permissions-edit-actions {
                flex-direction: column-reverse;
            }

            .permissions-cancel-button,
            .permissions-save-button {
                width: 100%;
            }
        }
    </style>
@endsection
