@extends('layouts.admin')

@section('title', 'Notifications')

@section('content')

    {{-- Page assets (move these into your layout's @stack('styles') if it has one) --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/notification/index.css') }}">

    @php
        // Display text for an enum case: uses label() when the enum has one
        $label = fn ($case) => method_exists($case, 'label')
            ? $case->label()
            : \Illuminate\Support\Str::headline($case->name);

        $recipientLabel = fn ($case) => $case === \App\Enums\NotificationRecipient::All
            ? 'All Users'
            : $label($case);

        // Icon for each notification type (falls back to a bell)
        $typeIcons = [
            'announcement' => 'campaign',
            'payment' => 'payments',
            'attendance' => 'event_available',
            'academic' => 'school',
            'system' => 'settings',
        ];

        // Status badge styles that already exist in index.css, plus "failed"
        $statusBadge = [
            'draft' => 'unread-badge',
            'sent' => 'read-badge',
            'failed' => 'failed-badge',
        ];

        $channelNames = ['in_app' => 'In-app', 'email' => 'Email', 'sms' => 'SMS'];

        $currentStatus = $filters['status'] ?? request('status');

        // Keep the search and filters when switching tabs
        $tabUrl = fn (?string $status) => route(
            'admin.notifications.index',
            array_filter(
                array_merge(request()->except(['page', 'status']), ['status' => $status]),
                fn ($value) => $value !== null && $value !== ''
            )
        );
    @endphp

    <main class="main-content">

        <section class="content">

            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif

            {{-- Statistics. Needs a $stats array from the controller (see notes); hidden without it. --}}
            @isset($stats)
                <div class="stats-grid">

                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <span class="material-icons">notifications</span>
                        </div>
                        <div>
                            <span>Total Notifications</span>
                            <h2>{{ number_format($stats['total']) }}</h2>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <span class="material-icons">drafts</span>
                        </div>
                        <div>
                            <span>Drafts</span>
                            <h2>{{ number_format($stats['draft']) }}</h2>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon green">
                            <span class="material-icons">mark_email_read</span>
                        </div>
                        <div>
                            <span>Sent</span>
                            <h2>{{ number_format($stats['sent']) }}</h2>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon purple">
                            <span class="material-icons">send</span>
                        </div>
                        <div>
                            <span>Sent This Month</span>
                            <h2>{{ number_format($stats['sent_this_month']) }}</h2>
                        </div>
                    </div>

                </div>
            @endisset

            <div class="notification-card">

                <div class="card-header">

                    <div>
                        <h2>All Notifications</h2>
                        <p>View and manage notifications sent to users.</p>
                    </div>

                    <a href="{{ route('admin.notifications.create') }}" class="primary-button">
                        <span class="material-icons">add</span>
                        Create Notification
                    </a>

                </div>

                {{-- Status tabs --}}
                <div class="notification-tabs">

                    <a href="{{ $tabUrl(null) }}" class="tab {{ blank($currentStatus) ? 'active' : '' }}">
                        All
                        @isset($stats)<span>{{ $stats['total'] }}</span>@endisset
                    </a>

                    @foreach ($statuses as $status)
                        <a
                            href="{{ $tabUrl($status->value) }}"
                            class="tab {{ $currentStatus === $status->value ? 'active' : '' }}"
                        >
                            {{ $label($status) }}
                            @isset($stats[$status->value])<span>{{ $stats[$status->value] }}</span>@endisset
                        </a>
                    @endforeach

                </div>

                {{-- Search and filters (GET, so results can be bookmarked and paged) --}}
                <form method="GET" action="{{ route('admin.notifications.index') }}" class="toolbar">

                    @if (filled($currentStatus))
                        <input type="hidden" name="status" value="{{ $currentStatus }}">
                    @endif

                    <div class="search-box">
                        <span class="material-icons">search</span>

                        <input
                            type="text"
                            id="notificationSearch"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search notifications..."
                        >
                    </div>

                    <select id="typeFilter" name="type" onchange="this.form.submit()">
                        <option value="">All Types</option>

                        @foreach ($types as $type)
                            <option value="{{ $type->value }}" @selected(request('type') === $type->value)>
                                {{ $label($type) }}
                            </option>
                        @endforeach
                    </select>

                    <select id="priorityFilter" name="priority" onchange="this.form.submit()">
                        <option value="">All Priorities</option>

                        @foreach ($priorities as $priority)
                            <option value="{{ $priority->value }}" @selected(request('priority') === $priority->value)>
                                {{ $label($priority) }}
                            </option>
                        @endforeach
                    </select>

                    <select id="recipientFilter" name="recipient" onchange="this.form.submit()">
                        <option value="">All Recipients</option>

                        @foreach ($recipients as $recipient)
                            <option value="{{ $recipient->value }}" @selected(request('recipient') === $recipient->value)>
                                {{ $recipientLabel($recipient) }}
                            </option>
                        @endforeach
                    </select>

                </form>

                <div class="notification-list" id="notificationList">

                    @forelse ($notifications as $notification)
                        @php
                            $typeKey = $notification->type?->value;
                            $statusKey = $notification->status?->value;
                            $channels = collect($notification->channels())
                                ->map(fn ($channel) => $channelNames[$channel] ?? $channel)
                                ->implode(', ');
                        @endphp

                        <div
                            class="notification-item {{ $statusKey === 'draft' ? 'unread' : 'read' }}"
                            data-status="{{ $statusKey }}"
                            data-type="{{ $typeKey }}"
                            data-recipient="{{ $notification->recipient?->value }}"
                        >

                            <div class="notification-icon {{ $typeKey }}">
                                <span class="material-icons">{{ $typeIcons[$typeKey] ?? 'notifications' }}</span>
                            </div>

                            <div class="notification-body">

                                <div class="notification-title-row">

                                    <h3>{{ $notification->title }}</h3>

                                    <span class="status-badge {{ $statusBadge[$statusKey] ?? '' }}">
                                        {{ $label($notification->status) }}
                                    </span>

                                    @if ($notification->isUrgent())
                                        <span class="status-badge failed-badge">Urgent</span>
                                    @endif

                                </div>

                                <p>{{ \Illuminate\Support\Str::limit($notification->message, 160) }}</p>

                                <div class="notification-meta">

                                    <span>
                                        <span class="material-icons">group</span>
                                        {{ $notification->recipient ? $recipientLabel($notification->recipient) : '—' }}
                                    </span>

                                    <span>
                                        <span class="material-icons">schedule</span>
                                        {{ ($notification->sent_at ?? $notification->created_at)?->diffForHumans() }}
                                    </span>

                                    @if ($channels !== '')
                                        <span>
                                            <span class="material-icons">send</span>
                                            {{ $channels }}
                                        </span>
                                    @endif

                                    <span class="type-label">
                                        {{ $notification->type ? $label($notification->type) : '' }}
                                    </span>

                                </div>

                            </div>

                            <div class="notification-actions">

                                @if ($notification->canBeSent())
                                    <form method="POST" action="{{ route('admin.notifications.send', $notification) }}" style="display:inline">
                                        @csrf
                                        <button type="submit" class="action-button" title="Send">
                                            <span class="material-icons">send</span>
                                        </button>
                                    </form>
                                @endif

                                @if (! $notification->isSent() && $statusKey !== 'failed')
                                    <form method="POST" action="{{ route('admin.notifications.mark-failed', $notification) }}" style="display:inline">
                                        @csrf
                                        <button type="submit" class="action-button" title="Mark as failed">
                                            <span class="material-icons">error_outline</span>
                                        </button>
                                    </form>
                                @endif

                                <a
                                    href="{{ route('admin.notifications.show', $notification) }}"
                                    class="action-button"
                                    title="View"
                                >
                                    <span class="material-icons">visibility</span>
                                </a>

                                @if ($notification->isDraft())
                                    <a
                                        href="{{ route('admin.notifications.edit', $notification) }}"
                                        class="action-button"
                                        title="Edit"
                                    >
                                        <span class="material-icons">edit</span>
                                    </a>

                                    <button
                                        type="button"
                                        class="action-button delete-button"
                                        title="Delete"
                                        data-delete-url="{{ route('admin.notifications.destroy', $notification) }}"
                                    >
                                        <span class="material-icons">delete</span>
                                    </button>
                                @endif

                            </div>

                        </div>

                    @empty
                        <div class="notification-item">
                            <div class="notification-body">
                                <p>No notifications found.</p>
                            </div>
                        </div>
                    @endforelse

                </div>

                @if ($notifications->hasPages() || $notifications->total() > 0)
                    <div class="pagination">

                        <span>
                            Showing {{ $notifications->firstItem() ?? 0 }}–{{ $notifications->lastItem() ?? 0 }}
                            of {{ $notifications->total() }} notifications
                        </span>

                        {{ $notifications->links() }}

                    </div>
                @endif

            </div>

        </section>

    </main>

    {{-- Delete confirmation. Only drafts show a delete button. --}}
    <div class="modal-overlay" id="deleteModal">

        <div class="delete-modal">

            <div class="delete-icon">
                <span class="material-icons">delete_forever</span>
            </div>

            <h2>Delete Notification?</h2>

            <p>
                Are you sure you want to delete this notification?
                This action cannot be undone.
            </p>

            <form method="POST" id="deleteForm" action="">
                @csrf
                @method('DELETE')

                <div class="modal-actions">
                    <button type="button" id="cancelDelete" class="cancel-button">
                        Cancel
                    </button>

                    <button type="submit" id="confirmDelete" class="danger-button">
                        Delete Notification
                    </button>
                </div>
            </form>

        </div>

    </div>

    <script>
        (function () {
            var modal = document.getElementById('deleteModal');
            var form = document.getElementById('deleteForm');

            if (!modal || !form) {
                return;
            }

            // How the original index.js showed the modal: add "active". Adjust if your CSS uses another class.
            function open(url) {
                form.action = url;
                modal.classList.add('active');
                modal.style.display = 'flex';
            }

            function close() {
                modal.classList.remove('active');
                modal.style.display = '';
                form.action = '';
            }

            document.querySelectorAll('[data-delete-url]').forEach(function (button) {
                button.addEventListener('click', function () {
                    open(button.getAttribute('data-delete-url'));
                });
            });

            document.getElementById('cancelDelete').addEventListener('click', close);

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    close();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    close();
                }
            });
        })();
    </script>

@endsection