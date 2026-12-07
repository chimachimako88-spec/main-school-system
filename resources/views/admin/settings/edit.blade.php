@extends('layouts.admin')

@section('title', 'Settings')

@section('content')

    {{-- Styles are scoped to .settings-page so they cannot change the rest of the admin layout --}}
    <style>
        .settings-page {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --card: #ffffff;
            --text: #111827;
            --muted: #6b7280;
            --border: #e5e7eb;
            --input: #ffffff;
            --danger: #dc2626;

            max-width: 1150px;
            margin: 0 auto;
            padding: 35px 20px;
            color: var(--text);
        }

        body.dark .settings-page {
            --card: #1f2937;
            --text: #f9fafb;
            --muted: #9ca3af;
            --border: #374151;
            --input: #111827;
        }

        .settings-page *,
        .settings-page *::before,
        .settings-page *::after {
            box-sizing: border-box;
        }

        .settings-page .page-header {
            margin-bottom: 30px;
        }

        .settings-page .page-header h1 {
            font-size: 30px;
            margin: 0 0 8px;
        }

        .settings-page .page-header p {
            color: var(--muted);
            font-size: 15px;
            margin: 0;
        }

        .settings-page .settings-layout {
            display: grid;
            grid-template-columns: 230px 1fr;
            gap: 25px;
        }

        /* Menu */
        .settings-page .settings-menu {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px;
            height: fit-content;
        }

        .settings-page .menu-title {
            font-size: 12px;
            text-transform: uppercase;
            color: var(--muted);
            padding: 12px;
            font-weight: bold;
        }

        .settings-page .menu-item {
            display: block;
            width: 100%;
            padding: 12px;
            border: none;
            background: transparent;
            color: var(--text);
            text-align: left;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            margin-bottom: 3px;
            text-decoration: none;
        }

        .settings-page .menu-item:hover {
            background: rgba(37, 99, 235, 0.08);
            color: var(--primary);
        }

        .settings-page .menu-item.active {
            background: var(--primary);
            color: #fff;
        }

        /* Sections and cards */
        .settings-page .settings-content {
            min-width: 0;
        }

        .settings-page .settings-section {
            display: none;
        }

        .settings-page .settings-section.active {
            display: block;
        }

        .settings-page .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .settings-page .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }

        .settings-page .card-header h2 {
            font-size: 18px;
            margin: 0 0 5px;
        }

        .settings-page .card-header p {
            font-size: 13px;
            color: var(--muted);
            margin: 0;
        }

        .settings-page .card-body {
            padding: 24px;
        }

        /* Form */
        .settings-page .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .settings-page .form-group {
            margin-bottom: 20px;
        }

        .settings-page .form-group:last-child {
            margin-bottom: 0;
        }

        .settings-page label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .settings-page .input,
        .settings-page select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: var(--input);
            color: var(--text);
            outline: none;
            font-size: 14px;
        }

        .settings-page .input:focus,
        .settings-page select:focus {
            border-color: var(--primary);
        }

        .settings-page .input.has-error,
        .settings-page select.has-error {
            border-color: var(--danger);
        }

        .settings-page .input-help {
            display: block;
            margin-top: 6px;
            color: var(--muted);
            font-size: 12px;
        }

        .settings-page .field-error {
            display: block;
            margin-top: 6px;
            color: var(--danger);
            font-size: 12px;
        }

        /* Password */
        .settings-page .password-wrapper {
            position: relative;
        }

        .settings-page .password-wrapper .input {
            padding-right: 80px;
        }

        .settings-page .show-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--primary);
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        /* Theme choice */
        .settings-page .theme-preview {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .settings-page .theme-option {
            border: 2px solid var(--border);
            border-radius: 8px;
            padding: 15px;
            cursor: pointer;
            width: 150px;
            margin: 0;
            font-weight: normal;
        }

        .settings-page .theme-option {
            position: relative;
        }

        .settings-page .theme-option.selected,
        .settings-page .theme-option:focus-within {
            border-color: var(--primary);
        }

        .settings-page .theme-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .settings-page .theme-preview-box {
            height: 70px;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .settings-page .light-preview {
            background: #f5f7fb;
            border: 1px solid #ddd;
        }

        .settings-page .dark-preview {
            background: #111827;
        }

        .settings-page .other-preview {
            background: linear-gradient(135deg, #f5f7fb 50%, #111827 50%);
            border: 1px solid #ddd;
        }

        .settings-page .theme-option span {
            font-size: 13px;
        }

        /* Buttons */
        .settings-page .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .settings-page .btn {
            padding: 11px 18px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .settings-page .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .settings-page .btn-primary:hover {
            background: var(--primary-hover);
        }

        /* Alerts */
        .settings-page .alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .settings-page .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .settings-page .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 800px) {
            .settings-page .settings-layout {
                grid-template-columns: 1fr;
            }

            .settings-page .settings-menu {
                display: flex;
                overflow-x: auto;
                gap: 5px;
            }

            .settings-page .menu-title {
                display: none;
            }

            .settings-page .menu-item {
                white-space: nowrap;
                width: auto;
            }

            .settings-page .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }

        @media (max-width: 500px) {
            .settings-page {
                padding: 20px 12px;
            }

            .settings-page .page-header h1 {
                font-size: 25px;
            }

            .settings-page .card-body {
                padding: 18px;
            }

            .settings-page .theme-option {
                width: 100%;
            }
        }
    </style>

    @php
        // Display text for an enum case: uses label() when the enum has one
        $label = fn($case) => method_exists($case, 'label')
            ? $case->label()
            : \Illuminate\Support\Str::headline($case->name);

        // The saved value of an enum column, whether or not the model casts it
        $value = fn($attribute) => $attribute instanceof \BackedEnum ? $attribute->value : $attribute;

        // Which fields live on which tab, so a validation error opens the right one
        $sectionFields = [
            'school' => [
                'school_name',
                'school_code',
                'school_email',
                'school_phone',
                'school_address',
                'academic_year_id',
                'currency',
            ],
            'email' => ['mail_driver', 'mail_host', 'mail_port', 'mail_username', 'mail_password', 'mail_encryption'],
            'appearance' => ['theme'],
        ];

        $activeTab =
            collect($sectionFields)->search(
                fn(array $fields) => collect($fields)->contains(fn($field) => $errors->has($field)),
            ) ?:
            'school';

        $selectedTheme = old('theme', $value($setting->theme));

        // The password page: first of these routes that exists in your app (link is hidden if none)
        $passwordRoute = collect([
            'admin.password.edit',
            'password.edit',
            'profile.password',
            'admin.profile.password',
        ])->first(fn($name) => \Illuminate\Support\Facades\Route::has($name));
    @endphp

    <div class="settings-page">

        <div class="page-header">
            <h1>Settings</h1>
            <p>Configure your school management system.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                Some settings could not be saved. Please fix the errors below and try again.
            </div>
        @endif

        <div class="settings-layout">

            {{-- SETTINGS MENU --}}
            <aside class="settings-menu">

                <div class="menu-title">Configuration</div>

                <button type="button" class="menu-item {{ $activeTab === 'school' ? 'active' : '' }}" data-section="school">
                    School Information
                </button>

                <button type="button" class="menu-item {{ $activeTab === 'email' ? 'active' : '' }}" data-section="email">
                    Email Settings
                </button>

                <button type="button" class="menu-item {{ $activeTab === 'appearance' ? 'active' : '' }}"
                    data-section="appearance">
                    Appearance
                </button>

                {{-- Password changes have their own page --}}
                @if ($passwordRoute)
                    <a href="{{ route($passwordRoute) }}" class="menu-item">
                        Password &amp; Security
                    </a>
                @endif

            </aside>

            {{-- SETTINGS CONTENT: one form, saved together --}}
            <main class="settings-content">

                <form method="POST" action="{{ route('admin.settings.update') }}" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- ================= SCHOOL ================= --}}
                    <section class="settings-section {{ $activeTab === 'school' ? 'active' : '' }}" id="school">

                        <div class="card">

                            <div class="card-header">
                                <h2>School Information</h2>
                                <p>Configure your school's basic information.</p>
                            </div>

                            <div class="card-body">

                                <div class="form-row">

                                    <div class="form-group">
                                        <label for="school_name">School Name</label>
                                        <input type="text" id="school_name" name="school_name"
                                            class="input @error('school_name') has-error @enderror"
                                            value="{{ old('school_name', $setting->school_name) }}" required>
                                        @error('school_name')
                                            <small class="field-error">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="school_code">School Code</label>
                                        <input type="text" id="school_code" name="school_code"
                                            class="input @error('school_code') has-error @enderror"
                                            value="{{ old('school_code', $setting->school_code) }}">
                                        @error('school_code')
                                            <small class="field-error">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>

                                <div class="form-row">

                                    <div class="form-group">
                                        <label for="school_email">School Email</label>
                                        <input type="email" id="school_email" name="school_email"
                                            class="input @error('school_email') has-error @enderror"
                                            value="{{ old('school_email', $setting->school_email) }}">
                                        @error('school_email')
                                            <small class="field-error">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="school_phone">Phone Number</label>
                                        <input type="text" id="school_phone" name="school_phone"
                                            class="input @error('school_phone') has-error @enderror"
                                            value="{{ old('school_phone', $setting->school_phone) }}">
                                        @error('school_phone')
                                            <small class="field-error">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>

                                <div class="form-group">
                                    <label for="school_address">School Address</label>
                                    <input type="text" id="school_address" name="school_address"
                                        class="input @error('school_address') has-error @enderror"
                                        value="{{ old('school_address', $setting->school_address) }}">
                                    @error('school_address')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-row">

                                    <div class="form-group">
                                        <label for="academic_year_id">Academic Year</label>
                                        <select id="academic_year_id" name="academic_year_id"
                                            class="@error('academic_year_id') has-error @enderror">
                                            <option value="">Select academic year</option>

                                            @foreach ($academicYears as $academicYear)
                                                <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id', $setting->academic_year_id) === (string) $academicYear->id)>
                                                    {{ $academicYear->name ?? ($academicYear->title ?? ($academicYear->year ?? 'Academic year #' . $academicYear->id)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('academic_year_id')
                                            <small class="field-error">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="currency">Currency</label>
                                        <select id="currency" name="currency"
                                            class="@error('currency') has-error @enderror">
                                            @foreach ($currencies as $currency)
                                                <option value="{{ $currency->value }}" @selected(old('currency', $value($setting->currency)) === $currency->value)>
                                                    {{ $label($currency) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('currency')
                                            <small class="field-error">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>

                            </div>

                        </div>

                    </section>

                    {{-- ================= EMAIL ================= --}}
                    <section class="settings-section {{ $activeTab === 'email' ? 'active' : '' }}" id="email">

                        <div class="card">

                            <div class="card-header">
                                <h2>Email Configuration</h2>
                                <p>Configure the email account used by the school system.</p>
                            </div>

                            <div class="card-body">

                                <div class="form-group">
                                    <label for="mail_driver">Mail Driver</label>
                                    <select id="mail_driver" name="mail_driver"
                                        class="@error('mail_driver') has-error @enderror">
                                        @foreach ($mailDrivers as $driver)
                                            <option value="{{ $driver->value }}" @selected(old('mail_driver', $value($setting->mail_driver)) === $driver->value)>
                                                {{ $label($driver) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('mail_driver')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-row">

                                    <div class="form-group">
                                        <label for="mail_host">SMTP Host</label>
                                        <input type="text" id="mail_host" name="mail_host"
                                            class="input @error('mail_host') has-error @enderror"
                                            placeholder="smtp.example.com"
                                            value="{{ old('mail_host', $setting->mail_host) }}">
                                        @error('mail_host')
                                            <small class="field-error">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="mail_port">SMTP Port</label>
                                        <input type="number" id="mail_port" name="mail_port"
                                            class="input @error('mail_port') has-error @enderror" min="1"
                                            max="65535" value="{{ old('mail_port', $setting->mail_port) }}">
                                        @error('mail_port')
                                            <small class="field-error">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>

                                <div class="form-row">

                                    <div class="form-group">
                                        <label for="mail_username">Email Username</label>
                                        <input type="text" id="mail_username" name="mail_username"
                                            class="input @error('mail_username') has-error @enderror"
                                            placeholder="school@example.com" autocomplete="off"
                                            value="{{ old('mail_username', $setting->mail_username) }}">
                                        @error('mail_username')
                                            <small class="field-error">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="mail_password">Email Password</label>

                                        {{-- The saved password is never sent to the browser. A blank field keeps it. --}}
                                        <div class="password-wrapper">
                                            <input type="password" id="mail_password" name="mail_password"
                                                class="input @error('mail_password') has-error @enderror"
                                                placeholder="{{ filled($setting->mail_password) ? '•••••••• (saved)' : 'Enter email password' }}"
                                                autocomplete="new-password">

                                            <button type="button" class="show-password"
                                                data-toggle-password="mail_password">
                                                Show
                                            </button>
                                        </div>

                                        <span class="input-help">Leave blank to keep the current password.</span>
                                        @error('mail_password')
                                            <small class="field-error">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>

                                <div class="form-group">
                                    <label for="mail_encryption">Encryption</label>
                                    <select id="mail_encryption" name="mail_encryption"
                                        class="@error('mail_encryption') has-error @enderror">
                                        @foreach ($mailEncryptions as $encryption)
                                            <option value="{{ $encryption->value }}" @selected(old('mail_encryption', $value($setting->mail_encryption)) === $encryption->value)>
                                                {{ $label($encryption) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('mail_encryption')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>

                        </div>

                    </section>

                    {{-- ================= APPEARANCE ================= --}}
                    <section class="settings-section {{ $activeTab === 'appearance' ? 'active' : '' }}" id="appearance">

                        <div class="card">

                            <div class="card-header">
                                <h2>Appearance</h2>
                                <p>Customize how the school management system looks.</p>
                            </div>

                            <div class="card-body">

                                <div class="form-group">
                                    <label>Default Theme</label>

                                    <div class="theme-preview">
                                        @foreach ($themes as $theme)
                                            @php
                                                $previewClass = match ($theme->value) {
                                                    'light' => 'light-preview',
                                                    'dark' => 'dark-preview',
                                                    default => 'other-preview',
                                                };
                                            @endphp

                                            <label
                                                class="theme-option {{ $selectedTheme === $theme->value ? 'selected' : '' }}">
                                                <input type="radio" name="theme" value="{{ $theme->value }}"
                                                    @checked($selectedTheme === $theme->value)>

                                                <div class="theme-preview-box {{ $previewClass }}"></div>

                                                <span>{{ $label($theme) }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    @error('theme')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>

                        </div>

                    </section>

                    <div class="actions">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>

                </form>

            </main>

        </div>

    </div>

    <script>
        (function() {
            var root = document.querySelector('.settings-page');

            if (!root) {
                return;
            }

            // Switch between the settings tabs
            var menuItems = root.querySelectorAll('.menu-item[data-section]');
            var sections = root.querySelectorAll('.settings-section');

            menuItems.forEach(function(item) {
                item.addEventListener('click', function() {
                    menuItems.forEach(function(button) {
                        button.classList.remove('active');
                    });
                    sections.forEach(function(section) {
                        section.classList.remove('active');
                    });

                    item.classList.add('active');
                    document.getElementById(item.getAttribute('data-section')).classList.add('active');
                });
            });

            // Highlight the chosen theme card
            var themeInputs = root.querySelectorAll('.theme-option input');

            themeInputs.forEach(function(input) {
                input.addEventListener('change', function() {
                    root.querySelectorAll('.theme-option').forEach(function(option) {
                        option.classList.remove('selected');
                    });

                    input.closest('.theme-option').classList.add('selected');

                    // Preview straight away (light / dark; anything else follows the device)
                    var dark = input.value === 'dark' ||
                        (input.value !== 'light' && window.matchMedia &&
                            window.matchMedia('(prefers-color-scheme: dark)').matches);

                    document.body.classList.toggle('dark', dark);

                    try {
                        localStorage.setItem('darkMode', dark ? 'true' : 'false');
                    } catch (e) {}
                });
            });

            // Show / hide the mail password
            root.querySelectorAll('[data-toggle-password]').forEach(function(button) {
                button.addEventListener('click', function() {
                    var input = document.getElementById(button.getAttribute('data-toggle-password'));
                    var hidden = input.type === 'password';

                    input.type = hidden ? 'text' : 'password';
                    button.textContent = hidden ? 'Hide' : 'Show';
                });
            });
        })();
    </script>

@endsection
