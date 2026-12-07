@extends('layouts.admin')

@section('title', 'Edit Notification')

@section('content')

    {{-- Page assets (move these into your layout's @stack('styles') if it has one) --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/notification/edit.css') }}">

    @php
        // Display text for an enum case: uses label() when the enum has one
        $label = fn($case) => method_exists($case, 'label')
            ? $case->label()
            : \Illuminate\Support\Str::headline($case->name);

        // After a failed submit keep what the user chose. Otherwise show what is saved.
        $hasOldInput = session()->hasOldInput();
        $inApp = $hasOldInput ? old('in_app') : $notification->in_app;
        $emailDelivery = $hasOldInput ? old('email_delivery') : $notification->email_delivery;
        $smsDelivery = $hasOldInput ? old('sms_delivery') : $notification->sms_delivery;

        $selectedType = old('type', $notification->type?->value);
        $selectedPriority = old('priority', $notification->priority?->value);
        $selectedRecipient = old('recipient', $notification->recipient?->value);
    @endphp

    <div class="edit-container">

        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                Please fix the errors below and try again.
            </div>
        @endif

        <form id="editNotificationForm" method="POST" action="{{ route('admin.notifications.update', $notification) }}"
            novalidate>
            @csrf
            @method('PUT')

            <div class="edit-grid">

                <section class="edit-card">

                    <div class="card-title">
                        <div class="title-icon">
                            <span class="material-icons">edit_notifications</span>
                        </div>

                        <div>
                            <h2>Notification Details</h2>
                            <p>Edit notification content.</p>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label for="notificationType">Notification Type</label>

                            <select id="notificationType" name="type" required>
                                @foreach ($types as $type)
                                    <option value="{{ $type->value }}" @selected($selectedType === $type->value)>
                                        {{ $label($type) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('type')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="notificationTitle">Title</label>

                            <input type="text" id="notificationTitle" name="title"
                                value="{{ old('title', $notification->title) }}" maxlength="100" required>

                            <small id="titleCounter">
                                {{ strlen(old('title', $notification->title)) }}/100
                            </small>

                            @error('title')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="notificationMessage">Message</label>

                            <textarea id="notificationMessage" name="message" rows="9" maxlength="1000" required>{{ old('message', $notification->message) }}</textarea>

                            <small id="messageCounter">
                                {{ strlen(old('message', $notification->message)) }}/1000
                            </small>

                            @error('message')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                </section>

                <aside>

                    <section class="edit-card">

                        <div class="card-title">
                            <div class="title-icon">
                                <span class="material-icons">groups</span>
                            </div>

                            <div>
                                <h2>Recipient</h2>
                                <p>Who receives this notification?</p>
                            </div>
                        </div>

                        <div class="card-body">

                            <select id="recipient" name="recipient" required>
                                @foreach ($recipients as $recipient)
                                    <option value="{{ $recipient->value }}" @selected($selectedRecipient === $recipient->value)>
                                        {{ $recipient === \App\Enums\NotificationRecipient::All ? 'Everyone' : $label($recipient) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('recipient')
                                <small class="field-error">{{ $message }}</small>
                            @enderror

                        </div>

                    </section>

                    <section class="edit-card">

                        <div class="card-title">
                            <div class="title-icon">
                                <span class="material-icons">priority_high</span>
                            </div>

                            <div>
                                <h2>Priority</h2>
                                <p>Set notification priority.</p>
                            </div>
                        </div>

                        <div class="card-body">

                            <select id="priority" name="priority" required>
                                @foreach ($priorities as $priority)
                                    <option value="{{ $priority->value }}" @selected($selectedPriority === $priority->value)>
                                        {{ $label($priority) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('priority')
                                <small class="field-error">{{ $message }}</small>
                            @enderror

                        </div>

                    </section>

                    {{-- Delivery channels. The controller requires at least one, so they must be editable here. --}}
                    <section class="edit-card">

                        <div class="card-title">
                            <div class="title-icon">
                                <span class="material-icons">send</span>
                            </div>

                            <div>
                                <h2>Delivery</h2>
                                <p>Select how the notification is delivered.</p>
                            </div>
                        </div>

                        <div class="card-body">

                            <label class="switch-row">
                                <span>
                                    <strong>In-app</strong>
                                    <small>Show inside the school system</small>
                                </span>

                                <input type="checkbox" id="inApp" name="in_app" value="1"
                                    @checked($inApp)>
                                <span class="switch"></span>
                            </label>

                            <label class="switch-row">
                                <span>
                                    <strong>Email</strong>
                                    <small>Send notification by email</small>
                                </span>

                                <input type="checkbox" id="emailDelivery" name="email_delivery" value="1"
                                    @checked($emailDelivery)>
                                <span class="switch"></span>
                            </label>

                            <label class="switch-row">
                                <span>
                                    <strong>SMS</strong>
                                    <small>Send notification by SMS</small>
                                </span>

                                <input type="checkbox" id="smsDelivery" name="sms_delivery" value="1"
                                    @checked($smsDelivery)>
                                <span class="switch"></span>
                            </label>

                            @error('channels')
                                <small class="field-error">{{ $message }}</small>
                            @enderror

                        </div>

                    </section>

                    {{-- Status is controlled by the application (draft -> sent / failed), so it is shown, not edited. --}}
                    <section class="edit-card">

                        <div class="card-title">
                            <div class="title-icon">
                                <span class="material-icons">toggle_on</span>
                            </div>

                            <div>
                                <h2>Status</h2>
                                <p>Notification status.</p>
                            </div>
                        </div>

                        <div class="card-body">
                            <strong>{{ $label($notification->status) }}</strong>
                            <small>Only drafts can be edited. Send the notification from its details page.</small>
                        </div>

                    </section>

                </aside>

            </div>

            <div class="bottom-actions">

                <a href="{{ route('admin.notifications.show', $notification) }}" class="cancel">
                    Cancel
                </a>

                <button type="submit" class="update">
                    <span class="material-icons">save</span>
                    Update Notification
                </button>

            </div>

        </form>

    </div>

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
