@extends('layouts.admin')
@section('tittle', 'logged session')
<link rel="stylesheet" href="{{asset('admin/profile/loggedSess.css') }}">
@section('content')


<div class="main">

    <div class="header">

        <div>
            <h1>Login Sessions</h1>

            <p>
                Manage devices and browsers currently signed in to your account.
            </p>
        </div>

        <a
            href="profile.html"
            class="btn btn-secondary"
        >
            Back to Profile
        </a>

    </div>


    <div class="card">

        <div class="card-header">

            <h2>Active Sessions</h2>

            <p>
                If you don't recognize a session, sign it out immediately.
            </p>

        </div>


        <!-- CURRENT SESSION -->

        <div class="session">

            <div class="device-icon">
                💻
            </div>

            <div class="session-info">

                <h3>
                    Windows PC · Chrome
                </h3>

                <p>
                    Enugu, Nigeria · 102.89.xxx.xxx
                </p>

                <p>
                    Last active: Just now
                </p>

                <span class="current">
                    CURRENT SESSION
                </span>

            </div>

        </div>


        <!-- SESSION 2 -->

        <div class="session">

            <div class="device-icon">
                📱
            </div>

            <div class="session-info">

                <h3>
                    Android · Chrome
                </h3>

                <p>
                    Lagos, Nigeria · 197.210.xxx.xxx
                </p>

                <p>
                    Last active: 2 hours ago
                </p>

            </div>

            <button class="session-action">
                Sign Out
            </button>

        </div>


        <!-- SESSION 3 -->

        <div class="session">

            <div class="device-icon">
                💻
            </div>

            <div class="session-info">

                <h3>
                    Windows PC · Edge
                </h3>

                <p>
                    Abuja, Nigeria · 105.112.xxx.xxx
                </p>

                <p>
                    Last active: Yesterday
                </p>

            </div>

            <button class="session-action">
                Sign Out
            </button>

        </div>


        <!-- SESSION 4 -->

        <div class="session">

            <div class="device-icon">
                📱
            </div>

            <div class="session-info">

                <h3>
                    iPhone · Safari
                </h3>

                <p>
                    Port Harcourt, Nigeria · 41.190.xxx.xxx
                </p>

                <p>
                    Last active: 3 days ago
                </p>

            </div>

            <button class="session-action">
                Sign Out
            </button>

        </div>


        <!-- LOGOUT ALL -->

        <div class="logout-all">

            <div>

                <strong style="font-size:13px;">
                    Sign out of all other devices
                </strong>

                <p>
                    This will sign you out everywhere except this device.
                </p>

            </div>

            <button class="btn btn-danger">
                Sign Out All Other Sessions
            </button>

        </div>

    </div>


    <div class="actions">

        <a
            href="profile.html"
            class="btn btn-secondary"
        >
            ← Back to Profile
        </a>

    </div>

</div>

@endsection