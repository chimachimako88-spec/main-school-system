@extends('layouts.admin')

@section('title', 'Create a Notification')

@section('content')

    {{-- Page assets (move these into your layout's @stack('styles') if it has one) --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/notification/create.css') }}">

    @php
        // Display text for an enum case: uses label() when the enum has one
        $label = fn($case) => method_exists($case, 'label')
            ? $case->label()
            : \Illuminate\Support\Str::headline($case->name);

        // First visit: "In-app" is ticked. After a failed submit: keep exactly what the user chose.
        $hasOldInput = session()->hasOldInput();
        $inApp = $hasOldInput ? old('in_app') : true;
    @endphp

    <main class="main">

        <section class="content">

            @if (session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    Please fix the errors below and try again.
                </div>
            @endif

            <form id="notificationForm" method="POST" action="{{ route('admin.notifications.store') }}" novalidate>
                @csrf

                <div class="form-grid">

                    <div class="form-card">

                        <div class="form-card-header">
                            <h2>Notification Information</h2>
                            <p>Enter the basic notification details.</p>
                        </div>

                        <div class="form-body">

                            <div class="form-row">

                                <div class="form-group">
                                    <label for="notificationType">Notification Type</label>

                                    <select id="notificationType" name="type" required>
                                        <option value="">Select notification type</option>

                                        @foreach ($types as $type)
                                            <option value="{{ $type->value }}" @selected(old('type') === $type->value)>
                                                {{ $label($type) }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('type')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="priority">Priority</label>

                                    <select id="priority" name="priority" required>
                                        @foreach ($priorities as $priority)
                                            <option value="{{ $priority->value }}" {{-- "normal" is the default on first load --}}
                                                @selected(old('priority', 'normal') === $priority->value)>
                                                {{ $label($priority) }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('priority')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>

                            <div class="form-group">
                                <label for="notificationTitle">Notification Title</label>

                                <input type="text" id="notificationTitle" name="title" value="{{ old('title') }}"
                                    placeholder="Enter notification title" maxlength="100" required>

                                <div class="input-help">
                                    <span>Maximum 100 characters</span>
                                    <span id="titleCounter">{{ strlen(old('title', '')) }}/100</span>
                                </div>

                                @error('title')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="notificationMessage">Message</label>

                                <textarea id="notificationMessage" name="message" rows="8" maxlength="1000"
                                    placeholder="Write your notification message..." required>{{ old('message') }}</textarea>

                                <div class="input-help">
                                    <span>Write a clear and informative message.</span>
                                    <span id="messageCounter">{{ strlen(old('message', '')) }}/1000</span>
                                </div>

                                @error('message')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                    </div>

                    <div class="side-column">

                        <div class="form-card">

                            <div class="form-card-header">
                                <h2>Recipients</h2>
                                <p>Choose who should receive this notification.</p>
                            </div>

                            <div class="form-body">

                                <div class="recipient-options">

                                    @foreach ($recipients as $recipient)
                                        <label class="recipient-option">

                                            <input type="radio" name="recipient" value="{{ $recipient->value }}"
                                                @checked(old('recipient') === $recipient->value) required>

                                            <div>
                                                <strong>
                                                    {{ $recipient === \App\Enums\NotificationRecipient::All ? 'Everyone' : $label($recipient) }}
                                                </strong>
                                                <span>
                                                    {{ $recipient === \App\Enums\NotificationRecipient::All
                                                        ? 'Send to all users'
                                                        : 'Send to ' . strtolower($label($recipient)) }}
                                                </span>
                                            </div>

                                        </label>
                                    @endforeach

                                </div>

                                @error('recipient')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror

                            </div>

                        </div>

                        <div class="form-card">

                            <div class="form-card-header">
                                <h2>Delivery</h2>
                                <p>Select how the notification is delivered.</p>
                            </div>

                            <div class="form-body">

                                <label class="check-option">
                                    <input type="checkbox" id="inApp" name="in_app" value="1"
                                        @checked($inApp)>
                                    <span>
                                        <strong>In-app notification</strong>
                                        <small>Show inside the school system</small>
                                    </span>
                                </label>

                                <label class="check-option">
                                    <input type="checkbox" id="emailDelivery" name="email_delivery" value="1"
                                        @checked(old('email_delivery'))>
                                    <span>
                                        <strong>Email notification</strong>
                                        <small>Send notification by email</small>
                                    </span>
                                </label>

                                <label class="check-option">
                                    <input type="checkbox" id="smsDelivery" name="sms_delivery" value="1"
                                        @checked(old('sms_delivery'))>
                                    <span>
                                        <strong>SMS notification</strong>
                                        <small>Send notification by SMS</small>
                                    </span>
                                </label>

                                @error('channels')
                                    <small class="field-error">{{ $message }}</small>
                                @enderror

                            </div>

                        </div>

                    </div>

                </div>

                <div class="form-actions">

                    <a href="{{ route('admin.notifications.index') }}" class="cancel-button">
                        Cancel
                    </a>

                    <button type="submit" class="save-button">
                        <span class="material-icons">save</span>
                        Save as Draft
                    </button>

                </div>

            </form>

        </section>

    </main>

    {{-- Character counters only. The form is submitted normally to the server. --}}
    <script>
        (function() {
            function counter(inputId, counterId, max) {
                var input = document.getElementById(inputId);
                var output = document.getElementById(counterId);

                if (!input || !output) {
                    return;
                }

                function update() {
                    output.textContent = input.value.length + '/' + max;
                }

                input.addEventListener('input', update);
                update();
            }

            counter('notificationTitle', 'titleCounter', 100);
            counter('notificationMessage', 'messageCounter', 1000);
        })();
    </script>

@endsection
