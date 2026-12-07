@extends('layouts.admin')

@section('title', 'Login Sessions')

<link rel="stylesheet" href="{{ asset('admin/profile/loggedSess.css') }}">

@section('content')

    <div class="main">

        <div class="header">
            <div>
                <h1>Login Sessions</h1>
                <p>
                    Manage devices and browsers currently signed in to your account.
                </p>
            </div>

            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                Back to Profile
            </a>
        </div>

        {{-- Success message --}}
        @if (session('status'))
            <div class="success-message" role="status">
                {{ session('status') }}
            </div>
        @endif

        {{-- Error messages --}}
        @if ($errors->any())
            <div class="error-message" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="card">

            <div class="card-header">
                <h2>Active Sessions</h2>
                <p>
                    If you don't recognize a session, sign it out immediately.
                </p>
            </div>

            @forelse ($sessions as $session)
                <div class="session">

                    <div class="device-icon">
                        @if ($session->device === 'Mobile')
                            📱
                        @elseif ($session->device === 'Tablet')
                            📲
                        @else
                            💻
                        @endif
                    </div>

                    <div class="session-info">

                        <h3>
                            {{ $session->device }}
                            ·
                            {{ $session->browser }}
                        </h3>

                        <p>
                            IP address:
                            {{ $session->ip_address ?: 'Unknown' }}
                        </p>

                        <p>
                            Last active:
                            {{ \Illuminate\Support\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}
                        </p>

                        @if ($session->is_current)
                            <span class="current">
                                CURRENT SESSION
                            </span>
                        @endif

                    </div>

                    @unless ($session->is_current)
                        <form action="{{ route('sessions.destroy', $session->id) }}" method="POST"
                            onsubmit="return confirm('Sign out this device?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="session-action">
                                Sign Out
                            </button>
                        </form>
                    @endunless

                </div>

            @empty

                <div class="session">
                    <div class="session-info">
                        <h3>No session records found</h3>
                        <p>
                            Your session storage may not be configured
                            to track sessions in the database.
                        </p>
                    </div>
                </div>
            @endforelse

            {{-- Sign out of other devices --}}
            <div class="logout-all">

                <div>
                    <strong style="font-size: 13px;">
                        Sign out of all other devices
                    </strong>

                    <p>
                        This will sign you out everywhere except this device.
                    </p>
                </div>

                <form action="{{ route('sessions.destroy-others') }}" method="POST"
                    onsubmit="return confirm('Sign out of all other devices?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Sign Out All Other Sessions
                    </button>
                </form>

            </div>

        </div>

        <div class="actions">
            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                ← Back to Profile
            </a>
        </div>

    </div>

@endsection
