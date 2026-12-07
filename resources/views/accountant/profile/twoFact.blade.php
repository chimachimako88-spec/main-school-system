@extends('layouts.admin')

@section('title', 'Two-Factor Authentication')

<link rel="stylesheet" href="{{ asset('admin/profile/twoFact.css') }}">

@section('content')

    <div class="main">

        <div class="header">
            <h1>Two-Factor Authentication</h1>
            <p>Add an additional layer of security to your account.</p>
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
                <h2>Authentication Settings</h2>
                <p>
                    Protect your account even if your password is compromised.
                </p>
            </div>

            <div class="card-body">

                {{-- Current 2FA status --}}
                <div class="security-status">

                    <div class="status-info">
                        <h3>Two-Factor Authentication</h3>

                        @if ($twoFactorEnabled ?? false)
                            <p>
                                Your account requires an additional
                                verification step when signing in.
                            </p>
                        @else
                            <p>
                                Your account is currently protected by
                                password only.
                            </p>
                        @endif
                    </div>

                    @if ($twoFactorEnabled ?? false)
                        <span class="status status-enabled">
                            Enabled
                        </span>
                    @else
                        <span class="status status-disabled">
                            Disabled
                        </span>
                    @endif

                </div>

                {{-- Information --}}
                <div class="info-box">
                    <h3>How does two-factor authentication work?</h3>

                    <p>
                        After entering your password, you will be asked
                        for an additional verification code before you
                        can access the school management system.
                    </p>
                </div>

                @if (!($twoFactorEnabled ?? false))
                    {{-- Choose method and begin setup --}}
                    <form action="{{ route('two-factor.setup') }}" method="POST" id="twoFactorForm">

                        @csrf

                        <h3 style="font-size: 15px; margin-bottom: 12px;">
                            Choose authentication method
                        </h3>

                        <div class="methods">

                            <label class="method">

                                <input type="radio" name="method" value="authenticator"
                                    {{ old('method', 'authenticator') === 'authenticator' ? 'checked' : '' }} required>

                                <div class="method-info">
                                    <h3>Authenticator App</h3>

                                    <p>
                                        Use Google Authenticator,
                                        Microsoft Authenticator or another
                                        compatible app to generate codes.
                                    </p>
                                </div>

                            </label>

                            <label class="method">

                                <input type="radio" name="method" value="email"
                                    {{ old('method') === 'email' ? 'checked' : '' }} required>

                                <div class="method-info">
                                    <h3>Email Verification</h3>

                                    <p>
                                        Receive a verification code at
                                        your registered email address.
                                    </p>
                                </div>

                            </label>

                        </div>

                        <div class="actions">

                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Set Up Two-Factor Authentication
                            </button>

                        </div>

                    </form>
                @else
                    {{-- Disable 2FA only after confirming the user's identity --}}
                    <form action="{{ route('two-factor.disable') }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to disable two-factor authentication?')">

                        @csrf
                        @method('DELETE')

                        <div class="actions">

                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-danger">
                                Disable Two-Factor Authentication
                            </button>

                        </div>

                    </form>
                @endif

            </div>

        </div>

    </div>

@endsection
