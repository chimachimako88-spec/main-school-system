@extends($layout)

@section('title', 'Portal Settings')

@section('content')
<section class="account-settings-page">
    <header>
        <p class="eyebrow">Account</p>
        <h1>Portal settings</h1>
        <p class="intro">Choose how your portal looks. Your preference is saved to your account and follows you across devices.</p>
    </header>

    @if (session('status'))
        <div class="notice notice-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="notice notice-error" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('account.settings.update') }}" class="settings-card">
        @csrf
        @method('PUT')
        <h2>Appearance</h2>
        <p>Select the theme used throughout your portal.</p>

        <div class="theme-options">
            @foreach (['light' => ['Light mode', 'Bright background and dark text'], 'dark' => ['Dark mode', 'Dark background and light text']] as $value => [$label, $description])
                <label class="theme-option">
                    <input type="radio" name="theme_preference" value="{{ $value }}"
                        @checked(old('theme_preference', $user->theme_preference ?? 'light') === $value)>
                    <span class="theme-preview {{ $value }}">
                        <span></span><span></span><span></span>
                    </span>
                    <span class="theme-copy">
                        <strong>{{ $label }}</strong>
                        <small>{{ $description }}</small>
                    </span>
                </label>
            @endforeach
        </div>

        <div class="settings-actions">
            <button type="submit">Save appearance</button>
            <a href="{{ route('profile.show') }}">Profile</a>
            <a href="{{ route('account.password.edit') }}">Change password</a>
        </div>
    </form>
</section>

<style>
    .account-settings-page { max-width:900px; margin:28px auto; padding:24px; color:#1f2937; }
    .account-settings-page header { margin-bottom:22px; }
    .account-settings-page .eyebrow { margin:0 0 5px; color:#4f46e5; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.08em; }
    .account-settings-page h1 { margin:0 0 8px; font-size:28px; }
    .account-settings-page .intro,.settings-card>p { color:#6b7280; }
    .settings-card { padding:24px; background:#fff; border:1px solid #e5e7eb; border-radius:12px; }
    .settings-card h2 { margin:0 0 6px; font-size:19px; }
    .settings-card>p { margin:0 0 20px; }
    .theme-options { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; }
    .theme-option { display:flex; align-items:center; gap:13px; padding:15px; border:1px solid #d1d5db; border-radius:9px; cursor:pointer; }
    .theme-option:has(input:checked) { border-color:#4f46e5; box-shadow:0 0 0 2px #4f46e51a; }
    .theme-option input { accent-color:#4f46e5; }
    .theme-preview { display:grid; width:70px; height:48px; padding:8px; gap:4px; border:1px solid #d1d5db; border-radius:5px; }
    .theme-preview.light { background:#f9fafb; }
    .theme-preview.dark { background:#161b22; border-color:#374151; }
    .theme-preview span { width:80%; height:5px; border-radius:3px; background:#d1d5db; }
    .theme-preview span:first-child { width:45%; background:#4f46e5; }
    .theme-preview.dark span { background:#4b5563; }
    .theme-preview.dark span:first-child { background:#818cf8; }
    .theme-copy { display:grid; gap:4px; }
    .theme-copy small { color:#6b7280; }
    .settings-actions { display:flex; align-items:center; flex-wrap:wrap; gap:16px; margin-top:22px; }
    .settings-actions button { padding:10px 15px; border:0; border-radius:7px; color:#fff; background:#4f46e5; font:inherit; font-weight:600; cursor:pointer; }
    .settings-actions a { color:#1d4ed8; }
    .notice { margin-bottom:16px; padding:12px 15px; border-radius:7px; }
    .notice-success { color:#166534; background:#dcfce7; }
    .notice-error { color:#991b1b; background:#fee2e2; }
    @media (max-width:640px) { .account-settings-page { padding:18px; } .theme-options { grid-template-columns:1fr; } }
</style>
@endsection
