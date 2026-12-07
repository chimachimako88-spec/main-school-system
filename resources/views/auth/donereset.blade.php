<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Password Reset Successful | SchoolHub</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('auth/donereset.css') }}">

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
                <div class="iconH">
                    <i class="fas fa-unlock-keyhole" aria-hidden="true"></i>
                </div>

                <h2>Password Reset Successful</h2>

                <p>
                    Your password has been reset successfully.
                    You can now log in with your new password.
                </p>
            </div>

            <!-- LOGIN BUTTON -->
            <a href="{{ route('login') }}" class="reset-button" id="resetbtn">

                <span class="logIn" id="login">
                    Go to Login
                </span>
            </a>

        </div>
    </div>

    <script src="{{ asset('auth/donereset.js') }}"></script>

</body>

</html>
