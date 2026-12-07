@extends('layouts.admin')

@section('title', 'Create custom role')

@section('content')
    <section class="custom-role-page">
        <a class="custom-role-back" href="{{ route('admin.role-permissions.index') }}">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            Roles and permissions
        </a>

        <header class="custom-role-heading">
            <p class="custom-role-eyebrow">CUSTOM ACCESS</p>
            <h1>Create a custom role</h1>
            <p>Choose the portal and data scope this role will inherit, then configure its permissions.</p>
        </header>

        @if ($errors->any())
            <div class="custom-role-errors" role="alert">
                <strong>The role could not be created.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="custom-role-form" method="POST" action="{{ route('admin.roles.store') }}">
            @csrf

            <div class="custom-role-field">
                <label for="name">Role name</label>
                <input id="name" name="name" type="text" maxlength="80" value="{{ old('name') }}" required
                    autocomplete="off" placeholder="For example, Senior Teacher">
                <small>A unique role identifier is generated from this name.</small>
            </div>

            <div class="custom-role-field">
                <label for="base_role">Portal and data scope</label>
                <select id="base_role" name="base_role" required>
                    <option value="">Select a portal</option>
                    @foreach ($baseRoles as $value => $label)
                        <option value="{{ $value }}" @selected(old('base_role') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <small>This controls the dashboard, records, and data boundaries. Administrator scope cannot be inherited.</small>
            </div>

            <div class="custom-role-field">
                <label for="description">Description <span>(optional)</span></label>
                <textarea id="description" name="description" rows="4" maxlength="1000"
                    placeholder="Describe who should receive this role.">{{ old('description') }}</textarea>
            </div>

            <footer class="custom-role-actions">
                <a class="custom-role-cancel" href="{{ route('admin.role-permissions.index') }}">Cancel</a>
                <button class="custom-role-submit" type="submit">
                    Create role and set permissions
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </footer>
        </form>
    </section>

    <style>
        .custom-role-page {
            color: #172033;
            margin: 0 auto;
            max-width: 760px;
            padding: 28px clamp(16px, 4vw, 36px) 48px;
        }

        .custom-role-page *,
        .custom-role-page *::before,
        .custom-role-page *::after {
            box-sizing: border-box;
        }

        .custom-role-back {
            align-items: center;
            color: #64748b;
            display: inline-flex;
            font-size: 13px;
            font-weight: 600;
            gap: 8px;
            margin-bottom: 20px;
            text-decoration: none;
        }

        .custom-role-back:hover {
            color: #3156a6;
        }

        .custom-role-heading {
            margin-bottom: 20px;
        }

        .custom-role-eyebrow {
            color: #3156a6;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .12em;
            margin: 0 0 7px;
        }

        .custom-role-heading h1 {
            font-size: clamp(25px, 4vw, 32px);
            margin: 0;
        }

        .custom-role-heading > p:last-child {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
            margin: 8px 0 0;
        }

        .custom-role-form {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
            padding: clamp(17px, 4vw, 25px);
        }

        .custom-role-field {
            display: grid;
            gap: 7px;
            margin-bottom: 19px;
        }

        .custom-role-field label {
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .custom-role-field label span,
        .custom-role-field small {
            color: #64748b;
            font-weight: 400;
        }

        .custom-role-field input,
        .custom-role-field select,
        .custom-role-field textarea {
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            color: #172033;
            font: inherit;
            font-size: 14px;
            padding: 11px 12px;
            width: 100%;
        }

        .custom-role-field textarea {
            resize: vertical;
        }

        .custom-role-field input:focus,
        .custom-role-field select:focus,
        .custom-role-field textarea:focus {
            border-color: #3156a6;
            box-shadow: 0 0 0 3px rgba(49, 86, 166, .12);
            outline: 0;
        }

        .custom-role-field small {
            font-size: 11px;
            line-height: 1.45;
        }

        .custom-role-errors {
            background: #fff7f7;
            border: 1px solid #fecaca;
            border-radius: 9px;
            color: #991b1b;
            font-size: 13px;
            margin-bottom: 16px;
            padding: 13px 15px;
        }

        .custom-role-errors ul {
            margin: 6px 0 0;
            padding-left: 19px;
        }

        .custom-role-actions {
            border-top: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 22px;
            padding-top: 18px;
        }

        .custom-role-cancel,
        .custom-role-submit {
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

        .custom-role-cancel {
            background: #fff;
            border: 1px solid #e2e8f0;
            color: #475569;
        }

        .custom-role-submit {
            background: #3156a6;
            border: 1px solid #3156a6;
            color: #fff;
            cursor: pointer;
        }

        .custom-role-submit:hover {
            background: #244586;
        }

        @media (max-width: 600px) {
            .custom-role-actions {
                flex-direction: column-reverse;
            }

            .custom-role-cancel,
            .custom-role-submit {
                width: 100%;
            }
        }
    </style>
@endsection
