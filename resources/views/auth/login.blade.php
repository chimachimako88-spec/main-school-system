<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | BANG HS</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('auth/login.css') }}">

    {{-- Google Material Icons --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <div class="conteiner">

        <div class="mainCard">

            {{-- Logo --}}
            <div class="logo">
                <img src="{{ asset('image/cs.png') }}" alt="School Logo">
            </div>

            {{-- Login status message --}}
            @if (session('status'))
                <div class="success-message" role="status">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Login form --}}
            <form action="{{ route('login.submit') }}" method="POST" id="form">

                @csrf

                {{-- Email or student number --}}
                <div class="form-group">

                    <label for="identifier">Email or Student Number</label>

                    <i id="mailIcon" class="fas fa-id-card"></i>

                    <input type="text" name="identifier" id="identifier"
                        class="input {{ $errors->has('identifier') ? 'is-invalid shake' : '' }}"
                        placeholder="Email for staff/parents; student number for students"
                        value="{{ old('identifier') }}" autocomplete="username" autofocus
                        aria-describedby="identifierError"
                        aria-invalid="{{ $errors->has('identifier') ? 'true' : 'false' }}">

                    @error('identifier')
                        <div id="identifierError" class="error-message" role="alert">
                            {{ $message }}
                        </div>
                    @else
                        <div id="identifierError" class="error-message" role="alert"></div>
                    @enderror

                </div>

                {{-- Password --}}
                <div class="form-group">

                    <label for="password">Password</label>

                    <button type="button" class="password-toggle" id="passwordToggle" aria-label="Show password"
                        aria-pressed="false">
                        <i class="fa-regular fa-eye"></i>
                    </button>

                    <i id="passIcon" class="fas fa-lock"></i>

                    <input type="password"
                        class="input {{ $errors->has('password') || ($errors->has('identifier') && $errors->first('identifier') === 'These credentials do not match our records.') ? 'is-invalid shake' : '' }}"
                        name="password" id="password" placeholder="Enter your password" autocomplete="current-password"
                        aria-describedby="passwordError"
                        aria-invalid="{{ $errors->has('password') || ($errors->has('identifier') && $errors->first('identifier') === 'These credentials do not match our records.') ? 'true' : 'false' }}">

                    @error('password')
                        <div id="passwordError" class="error-message" role="alert">
                            {{ $message }}
                        </div>
                    @else
                        <div id="passwordError" class="error-message" role="alert"></div>
                    @enderror

                </div>

                {{-- Remember me --}}
                <div class="note">
                    <div class="check">
                        <input type="checkbox" name="remember" id="remember" value="1"
                            @checked(old('remember'))>

                        <label for="remember">Remember Me</label>
                    </div>

                    <a href="{{ route('password.request') }}">
                        Forgot Password?
                    </a>
                </div>

                {{-- Submit --}}
                <button type="submit" id="submit">
                    <span class="logIn" id="login">Log In</span>
                </button>

                <div id="formError" class="error-message"></div>

            </form>

        </div>

    </div>

    {{-- JavaScript --}}
    <script src="{{ asset('auth/login.js') }}"></script>




</body>

</html>
