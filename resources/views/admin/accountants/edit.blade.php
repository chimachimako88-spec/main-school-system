@extends('layouts.admin')

@section('title', 'Edit Accountant')

<style>
    :root {
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
        --background: #f5f7fb;
        --text: #1f2937;
        --muted: #6b7280;
        --border: #e5e7eb;
        --danger: #dc2626;
    }

    .accountant-page {
        padding: 30px;
        color: var(--text);
    }

    .breadcrumb {
        font-size: 13px;
        color: var(--muted);
        margin-bottom: 24px;
    }

    .page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .page-heading h2 {
        font-size: 24px;
        margin-bottom: 6px;
    }

    .page-heading p {
        color: var(--muted);
        font-size: 13px;
    }

    .card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .card-header {
        padding: 20px;
        border-bottom: 1px solid var(--border);
    }

    .card-header h3 {
        font-size: 17px;
        margin-bottom: 5px;
    }

    .card-header p {
        color: var(--muted);
        font-size: 13px;
    }

    .form-body {
        padding: 25px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .required {
        color: var(--danger);
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        outline: none;
        background: #fff;
        color: var(--text);
        font-size: 13px;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .readonly {
        background: #f3f4f6 !important;
    }

    .help {
        color: var(--muted);
        font-size: 11px;
        margin-top: 5px;
    }

    .field-error {
        color: var(--danger);
        font-size: 12px;
        margin-top: 5px;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper input {
        padding-right: 45px;
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
    }

    .form-footer {
        padding: 18px 25px;
        background: #f9fafb;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 11px 17px;
        border: none;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-primary {
        background: var(--primary);
        color: #fff;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
    }

    .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .photo-preview {
        width: 85px;
        height: 85px;
        object-fit: cover;
        border-radius: 50%;
        border: 1px solid var(--border);
        margin-bottom: 10px;
    }

    @media (max-width: 750px) {
        .accountant-page {
            padding: 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }
    }
</style>


@section('content')
    <main class="accountant-page">

        <div class="breadcrumb">
            Finance / Accountants /
            <strong>Edit Accountant</strong>
        </div>

        <div class="page-heading">
            <div>
                <h2>Edit Accountant</h2>
                <p>Update the accountant profile information.</p>
            </div>

            <a href="{{ route('admin.accountants.show', $accountant) }}" class="btn btn-secondary">
                View Accountant
            </a>
        </div>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.accountants.update', $accountant) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Personal Information --}}
            <section class="card">
                <div class="card-header">
                    <h3>Personal Information</h3>
                    <p>Update the accountant's basic details.</p>
                </div>

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="accountant_no">Accountant Number</label>
                            <input type="text" id="accountant_no" class="readonly"
                                value="{{ $accountant->accountant_no }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="first_name">
                                First Name <span class="required">*</span>
                            </label>
                            <input type="text" id="first_name" name="first_name"
                                value="{{ old('first_name', $accountant->first_name) }}" required>
                            @error('first_name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="last_name">
                                Last Name <span class="required">*</span>
                            </label>
                            <input type="text" id="last_name" name="last_name"
                                value="{{ old('last_name', $accountant->last_name) }}" required>
                            @error('last_name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="photo">Profile Photo</label>

                            @if ($accountant->photo)
                                <img class="photo-preview" src="{{ asset('storage/' . $accountant->photo) }}"
                                    alt="Accountant profile photo">
                            @endif

                            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">

                            <span class="help">
                                Leave empty to keep the current photo.
                            </span>

                            @error('photo')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </section>

            {{-- Login Account --}}
            <section class="card">
                <div class="card-header">
                    <h3>Login Account</h3>
                    <p>Accountant login details are managed in the users table.</p>
                </div>

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="email">
                                Email Address <span class="required">*</span>
                            </label>
                            <input type="email" id="email" name="email"
                                value="{{ old('email', $accountant->email) }}" required>
                            @error('email')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="user_id">Linked User ID</label>
                            <input type="text" id="user_id" value="{{ $accountant->user_id }}" class="readonly"
                                readonly>
                            <span class="help">
                                To change the linked login account, update the
                                relationship through a validated controller action.
                            </span>
                        </div>

                    </div>
                </div>
            </section>

            {{-- Employment Information --}}
            <section class="card">
                <div class="card-header">
                    <h3>Employment Information</h3>
                    <p>Update the accountant's professional position and status.</p>
                </div>

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="position">
                                Position <span class="required">*</span>
                            </label>

                            <select name="position" id="position" required>
                                @foreach (['Chief Accountant', 'Accountant', 'Finance Officer', 'Accounts Officer', 'Cashier'] as $position)
                                    <option value="{{ $position }}" @selected(old('position', $accountant->position) === $position)>
                                        {{ $position }}
                                    </option>
                                @endforeach
                            </select>

                            @error('position')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">
                                Status <span class="required">*</span>
                            </label>

                            <select name="status" id="status" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $accountant->status?->value ?? $accountant->status) === $status->value)>
                                        {{ method_exists($status, 'label') ? $status->label() : ucfirst($status->value) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('status')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </section>

            {{-- Password --}}
            <section class="card">
                <div class="card-header">
                    <h3>Account Security</h3>
                    <p>
                        Password changes must be handled through the linked User
                        model. Leave both fields empty to keep the existing password.
                    </p>
                </div>

                <div class="form-body">
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="password">New Password</label>

                            <div class="password-wrapper">
                                <input type="password" id="password" name="password" minlength="8"
                                    autocomplete="new-password" placeholder="Leave empty to keep current password">

                                <button type="button" class="password-toggle" onclick="togglePassword('password', this)"
                                    aria-label="Toggle new password visibility">👁</button>
                            </div>

                            @error('password')
                                <span class="field-error">{{ $message }}</span>
                            @enderror

                            <span class="help">
                                Use at least 8 characters if changing the password.
                            </span>
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">
                                Confirm New Password
                            </label>

                            <div class="password-wrapper">
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    minlength="8" autocomplete="new-password" placeholder="Confirm new password">

                                <button type="button" class="password-toggle"
                                    onclick="togglePassword('password_confirmation', this)"
                                    aria-label="Toggle password confirmation visibility">👁</button>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <section class="card">
                <div class="form-footer">
                    <a href="{{ route('admin.accountants.show', $accountant) }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Save Changes
                    </button>
                </div>
            </section>

        </form>
    </main>

    <script>
        function togglePassword(id, button) {
            const input = document.getElementById(id);

            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = '🙈';
            } else {
                input.type = 'password';
                button.textContent = '👁';
            }
        }
    </script>
@endsection
