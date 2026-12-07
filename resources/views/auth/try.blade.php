<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | School Management System</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('auth/try.css') }}">
</head>

<body>

    <div class="auth-container">

        {{-- LEFT SIDE --}}
        <div class="auth-brand">

            <div class="brand-content">

                <div class="brand-logo">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

                <h1>School<span>Hub</span></h1>

                <p>
                    A smarter way to manage your school,
                    students, teachers and academic activities.
                </p>

                <div class="brand-features">

                    <div class="feature">
                        <i class="fa-solid fa-users"></i>
                        <span>Manage Students & Teachers</span>
                    </div>

                    <div class="feature">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>Monitor School Performance</span>
                    </div>

                    <div class="feature">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Secure & Reliable</span>
                    </div>

                </div>

            </div>

        </div>

        {{-- RIGHT SIDE --}}
        <div class="auth-form-container">

            <div class="auth-form">

                <div class="mobile-logo">
                    <div class="brand-logo">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>

                    <h1>School<span>Hub</span></h1>
                </div>

                <div class="form-header">
                    <h2>Welcome Back</h2>
                    <p>Sign in to access your school dashboard.</p>
                </div>

                {{-- Session status message --}}
                @if (session('status'))
                    <div class="success-message" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Authentication or validation errors --}}
                @if ($errors->any())
                    <div class="error-summary" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- LOGIN FORM --}}
                <form id="loginForm" action="{{ route('login') }}" method="POST">
                    @csrf

                    {{-- EMAIL --}}
                    <div class="form-group">

                        <label for="email">Email Address</label>

                        <div class="input-wrapper">

                            <i class="fa-regular fa-envelope"></i>

                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                placeholder="Enter your email" autocomplete="username" autofocus required>

                        </div>

                        @error('email')
                            <small class="error-message">
                                {{ $message }}
                            </small>
                        @enderror

                        <small class="error-message" id="emailError"></small>

                    </div>

                    {{-- PASSWORD --}}
                    <div class="form-group">

                        <div class="password-label">

                            <label for="password">Password</label>

                            <a href="{{ route('password.request') }}">
                                Forgot Password?
                            </a>

                        </div>

                        <div class="input-wrapper">

                            <i class="fa-solid fa-lock"></i>

                            <input type="password" id="password" name="password" placeholder="Enter your password"
                                autocomplete="current-password" required>

                            <button type="button" class="password-toggle" id="passwordToggle"
                                aria-label="Show password" aria-pressed="false">
                                <i class="fa-regular fa-eye"></i>
                            </button>

                        </div>

                        @error('password')
                            <small class="error-message">
                                {{ $message }}
                            </small>
                        @enderror

                        <small class="error-message" id="passwordError"></small>

                    </div>

                    {{-- REMEMBER ME --}}
                    <div class="form-options">

                        <label class="remember">

                            <input type="checkbox" id="remember" name="remember" value="1"
                                @checked(old('remember'))>

                            <span>Remember me</span>

                        </label>

                    </div>

                    {{-- LOGIN BUTTON --}}
                    <button type="submit" class="login-btn" id="loginBtn">
                        <span id="loginText">Sign In</span>
                        <span id="loginLoader" class="loader"></span>
                    </button>

                </form>

                <div class="form-footer">
                    <p>
                        © {{ date('Y') }} SchoolHub. All rights reserved.
                    </p>
                </div>

            </div>

        </div>

    </div>

    {{-- Existing JavaScript --}}
    <script src="{{ asset('auth/try.js') }}"></script>

    {{-- Password visibility toggle --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');

            if (!passwordInput || !passwordToggle) {
                return;
            }

            passwordToggle.addEventListener('click', function() {
                const showPassword = passwordInput.type === 'password';

                passwordInput.type = showPassword ? 'text' : 'password';

                passwordToggle.setAttribute(
                    'aria-label',
                    showPassword ? 'Hide password' : 'Show password'
                );

                passwordToggle.setAttribute(
                    'aria-pressed',
                    showPassword ? 'true' : 'false'
                );

                const icon = passwordToggle.querySelector('i');

                if (icon) {
                    icon.classList.toggle('fa-eye', !showPassword);
                    icon.classList.toggle('fa-eye-slash', showPassword);
                }
            });
        });
    </script>

</body>

</html>
