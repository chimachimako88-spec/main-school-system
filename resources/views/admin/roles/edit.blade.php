@extends('layouts.admin')

@section('title', 'Edit '.$role->name)

@section('content')
    <section class="custom-role-page">
        <a class="custom-role-back" href="{{ route('admin.role-permissions.index') }}">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            Roles and permissions
        </a>

        <header class="custom-role-heading">
            <p class="custom-role-eyebrow">CUSTOM ACCESS</p>
            <h1>Edit {{ $role->name }}</h1>
            <p>Update the role description or its display name. Its portal scope stays fixed to protect assigned users.</p>
        </header>

        @if ($errors->any())
            <div class="custom-role-errors" role="alert">
                <strong>The role could not be updated.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="custom-role-form" method="POST" action="{{ route('admin.roles.update', $role) }}">
            @csrf
            @method('PUT')

            <div class="custom-role-field">
                <label for="name">Role name</label>
                <input id="name" name="name" type="text" maxlength="100"
                    value="{{ old('name', $role->name) }}" required>
            </div>

            <div class="custom-role-field">
                <label for="base_role">Portal and data scope</label>
                <input id="base_role" type="text" value="{{ $role->base_role->label() }}" readonly>
                <small>The portal scope cannot be changed after this role has been created.</small>
            </div>

            <div class="custom-role-field">
                <label for="description">Description <span>(optional)</span></label>
                <textarea id="description" name="description" rows="4" maxlength="1000">{{ old('description', $role->description) }}</textarea>
            </div>

            <footer class="custom-role-actions">
                <a class="custom-role-cancel" href="{{ route('admin.role-permissions.index') }}">Cancel</a>
                <button class="custom-role-submit" type="submit">
                    Save role details
                    <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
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

        .custom-role-field input[readonly] {
            background: #f8fafc;
            color: #64748b;
        }

        .custom-role-field textarea {
            resize: vertical;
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
