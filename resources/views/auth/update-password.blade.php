@extends($layout)

@section('title', 'Change Password')

@section('content')

    <link rel="stylesheet" href="{{ asset('admin/profile/changePass.css') }}">

    <div class="main">

        <div class="header" style="background: none;">
            <h1>Change Password</h1>
            <p>Update your account password to keep your account secure.</p>
        </div>

        {{-- Success message --}}
        @if (session('status'))
            <div class="success-message" role="status">
                {{ session('status') }}
            </div>
        @endif

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="error-message" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">

            <div class="card-header">
                <h2>Password Security</h2>
                <p>Choose a strong password that you don't use elsewhere.</p>
            </div>

            <div class="card-body">

                <form action="{{ route('account.password.update') }}" method="POST" id="changePasswordForm">

                    @csrf
                    @method('PUT')

                    {{-- Current Password --}}
                    <div class="form-group">

                        <label for="current_password">Current Password</label>

                        <div class="password-box">

                            <input type="password" name="current_password" id="current_password"
                                placeholder="Enter current password" autocomplete="current-password" required>

                            <button type="button" class="show">
                                Show
                            </button>

                        </div>

                        @error('current_password')
                            <p class="error-message">{{ $message }}</p>
                        @enderror

                    </div>

                    <div class="joint">

                        {{-- New Password --}}
                        <div class="form-group">

                            <label for="password">New Password</label>

                            <div class="password-box">

                                <input type="password" name="password" id="password" placeholder="Enter new password"
                                    autocomplete="new-password" minlength="8" required>

                                <button type="button" class="show">
                                    Show
                                </button>

                            </div>

                            <p class="help">
                                Use at least 8 characters and include both letters and numbers.
                            </p>

                            @error('password')
                                <p class="error-message">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- Confirm New Password --}}
                        <div class="form-group">

                            <label for="password_confirmation">
                                Confirm New Password
                            </label>

                            <div class="password-box">

                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    placeholder="Confirm new password" autocomplete="new-password" minlength="8" required>

                                <button type="button" class="show">
                                    Show
                                </button>

                            </div>

                            <p class="help">
                                Type the same new password.
                            </p>

                        </div>

                    </div>

                    {{-- Password Requirements --}}
                    <div class="password-rules">

                        <h3>Password requirements</h3>

                        <ul>
                            <li>At least 8 characters</li>
                            <li>At least one letter</li>
                            <li>At least one number</li>
                        </ul>

                    </div>

                    {{-- Actions --}}
                    <div class="actions">

                        <a href="{{ route('profile.show') }}" class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Update Password
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    {{-- Password visibility --}}
    <script>
        document.querySelectorAll('.password-box .show').forEach(function(button) {
            button.addEventListener('click', function() {
                const input = this.parentElement.querySelector('input');

                if (input.type === 'password') {
                    input.type = 'text';
                    this.textContent = 'Hide';
                } else {
                    input.type = 'password';
                    this.textContent = 'Show';
                }
            });
        });
    </script>

@endsection
