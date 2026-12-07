<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | School Management System</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('auth/forget.css') }}">
</head>

<body>

    <div class="forgot-container">
        <div class="forgot-card">

            <!-- LOGO -->
            <div class="forgot-logo">
                <div class="logo-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

                <h1>School<span>Hub</span></h1>
            </div>

            <!-- ICON -->
            <div class="email-icon">
                <i class="fa-regular fa-envelope"></i>
            </div>

            <!-- HEADER -->
            <div class="forgot-header">
                <h2>Forgot Password?</h2>

                <p>
                    Enter your email address and we'll send you
                    a link to reset your password.
                </p>
            </div>

            <!-- SUCCESS MESSAGE -->
            @if (session('status'))
                <div class="success-message" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('password.email') }}" method="POST" id="forgotForm">

                @csrf

                <div class="form-group">
                    <label for="forgotEmail">
                        Email Address
                    </label>

                    <div class="input-wrapper">
                        <i class="fa-regular fa-envelope"></i>

                        <input type="email" id="forgotEmail" name="email" placeholder="Enter your email"
                            value="{{ old('email') }}" autocomplete="email" required>
                    </div>

                    <small class="error-message" id="forgotEmailError">
                        @error('email')
                            {{ $message }}
                        @enderror
                    </small>
                </div>

                <!-- OTHER VALIDATION ERRORS -->
                @if ($errors->any())
                    <div class="error-message" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <button type="submit" class="reset-btn" id="resetBtn">

                    <span id="resetText">
                        Send Reset Link
                    </span>

                    <span class="loader" id="resetLoader">
                    </span>
                </button>
            </form>

            <!-- BACK TO LOGIN -->
            <a href="{{ route('login') }}" class="back-login">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Login
            </a>

            <!-- FOOTER -->
            <div class="forgot-footer">
                <p>
                    © {{ date('Y') }} SchoolHub. All rights reserved.
                </p>
            </div>

        </div>
    </div>

    <script src="{{ asset('auth/forget.js') }}"></script>

</body>

</html>
