@extends('layouts.admin')
@section('tittle', 'two factors authentication')
<link rel="stylesheet" href="{{asset('admin/profile/twoFact.css') }}">
@section('content')
<div class="main">

    <div class="header">
        <h1>Two-Factor Authentication</h1>
        <p>Add an additional layer of security to your account.</p>
    </div>

    <div class="card">

        <div class="card-header">
            <h2>Authentication Settings</h2>
            <p>Protect your account even if your password is compromised.</p>
        </div>

        <div class="card-body">

            <div class="security-status">

                <div class="status-info">
                    <h3>Two-Factor Authentication</h3>
                    <p>
                        Your account is currently protected by password only.
                    </p>
                </div>

                <span class="status status-disabled">
                    Disabled
                </span>

            </div>

            <div class="info-box">

                <h3>How does two-factor authentication work?</h3>

                <p>
                    After entering your password, you will be asked
                    for an additional verification code before you
                    can access the school management system.
                </p>

            </div>

            <h3 style="font-size:15px; margin-bottom:12px;">
                Choose authentication method
            </h3>

            <div class="methods">

                <label class="method">

                    <input
                        type="radio"
                        name="method"
                        checked
                    >

                    <div class="method-info">

                        <h3>Authenticator App</h3>

                        <p>
                            Use Google Authenticator, Microsoft
                            Authenticator or another compatible app.
                        </p>

                    </div>

                </label>

                <label class="method">

                    <input
                        type="radio"
                        name="method"
                    >

                    <div class="method-info">

                        <h3>Email Verification</h3>

                        <p>
                            Receive your verification code by email.
                        </p>

                    </div>

                </label>

            </div>

            <div class="actions">

                <a
                    href="profile.html"
                    class="btn btn-secondary"
                >
                    Cancel
                </a>

                <button
                    class="btn btn-primary"
                >
                    Enable Two-Factor Authentication
                </button>

            </div>

        </div>

    </div>

</div>

@endsection