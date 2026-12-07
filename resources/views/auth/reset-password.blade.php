<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password | SchoolHub</title>

    <link rel="stylesheet" href="{{ asset('auth/reset.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>
    <div class="conteiner">
        <div class="mainCard">

            <div class="head">
                <div class="iconH">
                    <i class="fas fa-key" aria-hidden="true"></i>
                </div>

                <h2>Reset Password</h2>
                <p>Create a new password for your account</p>
            </div>

            @if (session('status'))
                <div class="success-message" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error-message" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" id="form">
                @csrf

                <input type="hidden" name="token" value="{{ old('token', $token) }}">

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <i class="fas fa-envelope" aria-hidden="true"></i>

                    <input type="email" name="email" id="email" class="input"
                        value="{{ old('email', $email) }}" placeholder="Enter your account email" autocomplete="email"
                        required>
                </div>

                <div class="form-group">
                    <label for="new-password">New Password</label>

                    <i class="fas fa-lock" aria-hidden="true"></i>

                    <input type="password" name="password" id="new-password" class="input"
                        placeholder="At least 8 characters, with letters and numbers" autocomplete="new-password"
                        minlength="8" required>

                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>

                    <i class="fas fa-lock" aria-hidden="true"></i>

                    <input type="password" name="password_confirmation" id="password_confirmation" class="input"
                        placeholder="Confirm your new password" autocomplete="new-password" minlength="8" required>
                </div>

                <button type="submit" id="resetbtn">
                    <span id="login">Reset Password</span>
                </button>
            </form>

            <div class="back-login">
                <a href="{{ route('login') }}">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    Back to Login
                </a>
            </div>

        </div>
    </div>

    <script src="{{ asset('auth/reset.js') }}"></script>
</body>

</html>
