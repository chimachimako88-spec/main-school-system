<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Check Your Email | SchoolHub</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('auth/checkmail.css') }}">

    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <div class="conteiner">
        <div class="mainCard">

            <!-- HEADER -->
            <div class="head">
                <i class="fas fa-envelope-circle-check" aria-hidden="true"></i>

                <h2>Check Your Email</h2>

                <p>
                    We've sent a password reset link to
                    <strong>{{ $email ?? old('email', '') }}</strong>.
                    Please check your inbox and follow the instructions.
                </p>
            </div>

            <!-- RESEND LINK -->
            <div id="checkmail">
                <p>Didn't receive the email?</p>

                <a href="{{ route('password.request') }}">
                    Resend Link
                </a>
            </div>

            <!-- BACK TO LOGIN -->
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
