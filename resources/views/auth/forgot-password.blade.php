<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | SchoolHub</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('auth/forgett.css') }}">

    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>
    <div class="conteiner">
        <div class="mainCard">

            <div class="head">
                <i class="fas fa-envelope" aria-hidden="true"></i>

                <h2>Forgot Password?</h2>

                <p>
                    Enter your email address or student number and we'll send a reset link
                    to the email address connected to your account.
                </p>
            </div>

            {{-- Success message: AuthController::sendResetLink() always sends this, whether or not the email exists --}}
            @if (session('status'))
                <div class="success-message" role="status">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Posts to AuthController::sendResetLink() --}}
            <form action="{{ route('password.email') }}" method="POST" id="forgetForm" novalidate>

                @csrf

                <div class="form-group">
                    <label for="forgetEmail">Email or Student Number</label>

                    <i id="mailIcon" class="fas fa-envelope" aria-hidden="true"></i>

                    <input type="text" name="identifier" id="forgetEmail" class="input"
                        placeholder="Email or student number" value="{{ old('identifier') }}" autocomplete="username" autofocus
                        required @error('identifier') aria-invalid="true" aria-describedby="forgetEmailError" @enderror>

                    {{-- Identifier errors are shown here only, so they are not repeated below --}}
                    <div id="forgetEmailError" class="error-message" role="alert">
                        @error('identifier')
                            {{ $message }}
                        @enderror
                    </div>
                </div>

                {{-- Any other error (for example the throttle message) --}}
                @php
                    $otherErrors = collect($errors->getMessages())->except('identifier')->flatten();
                @endphp

                @if ($otherErrors->isNotEmpty())
                    <div class="error-message" role="alert">
                        @foreach ($otherErrors as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <button type="submit" id="resetbtn">
                    <span class="logIn" id="resetText">
                        Send Reset Link
                    </span>
                </button>
            </form>

            <div class="last">
                <p>-------------------or------------------</p>

                <a href="{{ route('login') }}">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    Back to Login
                </a>
            </div>

        </div>
    </div>

    <script src="{{ asset('auth/forgett.js') }}"></script>
</body>

</html>
