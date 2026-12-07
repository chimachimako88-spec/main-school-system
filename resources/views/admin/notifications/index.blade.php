@extends('layouts.admin')

@section('title', 'Notifications')

@section('content')


    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="{{ asset('admin/notification/index.css') }}">


    @php
        use Illuminate\Support\Str;
        use App\Enums\NotificationRecipient;

        /*
        |--------------------------------------------------------------------------
        | Notification presentation helpers
        |--------------------------------------------------------------------------
        */

        $label = function ($case) {
            if ($case === null) {
                return 'N/A';
            }

            if (method_exists($case, 'label')) {
                return $case->label();
            }

            return Str::headline($case->value ?? ($case->name ?? (string) $case));
        };

        $recipientLabel = function ($recipient) use ($label) {
            if ($recipient === null) {
                return 'N/A';
            }

            return $recipient === NotificationRecipient::All ? 'All Users' : $label($recipient);
        };

        $typeIcons = [
            'announcement' => 'campaign',
            'payment' => 'payments',
            'attendance' => 'event_available',
            'academic' => 'school',
            'system' => 'settings',
        ];

        $statusBadge = [
            'draft' => 'unread-badge',
            'sent' => 'read-badge',
            'failed' => 'failed-badge',
        ];

        $channelNames = [
            'in_app' => 'In-app',
            'email' => 'Email',
            'sms' => 'SMS',
        ];

        $currentStatus = $filters['status'] ?? request('status');

        /*
        |--------------------------------------------------------------------------
        | Preserve current search and filter parameters
        |--------------------------------------------------------------------------
        */

        $tabUrl = function ($status) {
            $parameters = array_merge(request()->except(['page', 'status']), ['status' => $status]);

            return route(
                'admin.notifications.index',
                array_filter($parameters, fn($value) => $value !== null && $value !== ''),
            );
        };
    @endphp

    <main class="main-content">
        <section class="content">

            {{-- Success message --}}
            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error message --}}
            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Please correct the following errors:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Statistics --}}
            @isset($stats)
                <div class="stats-grid">

                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <span class="material-icons">notifications</span>
                        </div>

                        <div>
                            <span>Total Notifications</span>
                            <h2>{{ number_format($stats['total'] ?? 0) }}</h2>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <span class="material-icons">drafts</span>
                        </div>

                        <div>
                            <span>Drafts</span>
                            <h2>{{ number_format($stats['draft'] ?? 0) }}</h2>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon green">
                            <span class="material-icons">mark_email_read</span>
                        </div>

                        <div>
                            <span>Sent</span>
                            <h2>{{ number_format($stats['sent'] ?? 0) }}</h2>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon purple">
                            <span class="material-icons">send</span>
                        </div>

                        <div>
                            <span>Sent This Month</span>
                            <h2>{{ number_format($stats['sent_this_month'] ?? 0) }}</h2>
                        </div>
                    </div>

                </div>
            @endisset

            <div class="notification-card">

                {{-- Page header --}}
                <div class="card-header">
                    <div>
                        <h2>All Notifications</h2>
                        <p>View, create, and manage notifications sent to users.</p>
                    </div>

                    <a href="{{ route('admin.notifications.create') }}" class="primary-button">
                        <span class="material-icons">add</span>
                        Create Notification
                    </a>
                </div>

                {{-- Status tabs --}}
                <div class="notification-tabs">

                    <a href="{{ $tabUrl(null) }}" class="tab {{ blank($currentStatus) ? 'active' : '' }}"
                        @if (blank($currentStatus)) aria-current="page" @endif>
                        All

                        @isset($stats)
                            <span>{{ $stats['total'] ?? 0 }}</span>
                        @endisset
                    </a>

                    @foreach ($statuses ?? [] as $status)
                        @php
                            $statusValue = $status->value;
                        @endphp

                        <a href="{{ $tabUrl($statusValue) }}"
                            class="tab {{ $currentStatus === $statusValue ? 'active' : '' }}"
                            @if ($currentStatus === $statusValue) aria-current="page" @endif>
                            {{ $label($status) }}

                            @isset($stats)
                                @if (array_key_exists($statusValue, $stats))
                                    <span>{{ $stats[$statusValue] }}</span>
                                @endif
                            @endisset
                        </a>
                    @endforeach

                </div>

                {{-- Search and filters --}}
                <form method="GET" action="{{ route('admin.notifications.index') }}" class="toolbar"
                    id="notificationFilterForm">

                    @if (filled($currentStatus))
                        <input type="hidden" name="status" value="{{ $currentStatus }}">
                    @endif

                    <div class="search-box">
                        <label for="notificationSearch" class="sr-only">
                            Search notifications
                        </label>

                        <span class="material-icons" aria-hidden="true">search</span>

                        <input type="search" id="notificationSearch" name="search" value="{{ request('search') }}"
                            placeholder="Search notifications..." autocomplete="off">
                    </div>

                    <label for="typeFilter" class="sr-only">
                        Filter by notification type
                    </label>

                    <select id="typeFilter" name="type">
                        <option value="">All Types</option>

                        @foreach ($types ?? [] as $type)
                            <option value="{{ $type->value }}" @selected(request('type') === $type->value)>
                                {{ $label($type) }}
                            </option>
                        @endforeach
                    </select>

                    <label for="priorityFilter" class="sr-only">
                        Filter by priority
                    </label>

                    <select id="priorityFilter" name="priority">
                        <option value="">All Priorities</option>

                        @foreach ($priorities ?? [] as $priority)
                            <option value="{{ $priority->value }}" @selected(request('priority') === $priority->value)>
                                {{ $label($priority) }}
                            </option>
                        @endforeach
                    </select>

                    <label for="recipientFilter" class="sr-only">
                        Filter by recipient
                    </label>

                    <select id="recipientFilter" name="recipient">
                        <option value="">All Recipients</option>

                        @foreach ($recipients ?? [] as $recipient)
                            <option value="{{ $recipient->value }}" @selected(request('recipient') === $recipient->value)>
                                {{ $recipientLabel($recipient) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="primary-button">
                        <span class="material-icons" aria-hidden="true">filter_list</span>
                        Filter
                    </button>

                    @if (request()->hasAny(['search', 'type', 'priority', 'recipient']))
                        <a href="{{ $tabUrl($currentStatus ?: null) }}" class="action-button">
                            Clear Filters
                        </a>
                    @endif

                </form>

                {{-- Notification list --}}
                <div class="notification-list" id="notificationList">

                    @forelse ($notifications as $notification)
                        @php
                            $typeKey = $notification->type?->value;
                            $statusKey = $notification->status?->value;

                            $channels = collect($notification->channels() ?? [])
                                ->map(function ($channel) use ($channelNames) {
                                    $value = $channel instanceof \BackedEnum ? $channel->value : (string) $channel;

                                    return $channelNames[$value] ?? Str::headline($value);
                                })
                                ->implode(', ');

                            $timestamp = $notification->sent_at ?? $notification->created_at;
                        @endphp

                        <article class="notification-item {{ $statusKey === 'draft' ? 'unread' : 'read' }}"
                            data-status="{{ $statusKey }}" data-type="{{ $typeKey }}"
                            data-recipient="{{ $notification->recipient?->value }}">

                            {{-- Type icon --}}
                            <div class="notification-icon {{ $typeKey ?? 'system' }}">
                                <span class="material-icons" aria-hidden="true">
                                    {{ $typeIcons[$typeKey] ?? 'notifications' }}
                                </span>
                            </div>

                            {{-- Notification details --}}
                            <div class="notification-body">

                                <div class="notification-title-row">
                                    <h3>{{ $notification->title }}</h3>

                                    <span class="status-badge {{ $statusBadge[$statusKey] ?? '' }}">
                                        {{ $label($notification->status) }}
                                    </span>

                                    @if ($notification->isUrgent())
                                        <span class="status-badge failed-badge">
                                            Urgent
                                        </span>
                                    @endif
                                </div>

                                <p>
                                    {{ Str::limit($notification->message ?? '', 160) }}
                                </p>

                                <div class="notification-meta">

                                    <span>
                                        <span class="material-icons" aria-hidden="true">group</span>
                                        {{ $recipientLabel($notification->recipient) }}
                                    </span>

                                    <span>
                                        <span class="material-icons" aria-hidden="true">schedule</span>

                                        @if ($timestamp)
                                            <time datetime="{{ $timestamp->toIso8601String() }}">
                                                {{ $timestamp->diffForHumans() }}
                                            </time>
                                        @else
                                            Not scheduled
                                        @endif
                                    </span>

                                    @if ($channels !== '')
                                        <span>
                                            <span class="material-icons" aria-hidden="true">send</span>
                                            {{ $channels }}
                                        </span>
                                    @endif

                                    @if ($notification->type)
                                        <span class="type-label">
                                            {{ $label($notification->type) }}
                                        </span>
                                    @endif

                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="notification-actions">

                                {{-- Send notification --}}
                                @if ($notification->canBeSent())
                                    <form method="POST" action="{{ route('admin.notifications.send', $notification) }}"
                                        onsubmit="return confirm('Are you sure you want to send this notification?');">
                                        @csrf

                                        <button type="submit" class="action-button" title="Send notification"
                                            aria-label="Send notification">
                                            <span class="material-icons" aria-hidden="true">send</span>
                                        </button>
                                    </form>
                                @endif

                                {{-- Mark as failed --}}
                                @if (!$notification->isSent() && $statusKey !== 'failed')
                                    <form method="POST"
                                        action="{{ route('admin.notifications.mark-failed', $notification) }}"
                                        onsubmit="return confirm('Are you sure you want to mark this notification as failed?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="action-button" title="Mark as failed"
                                            aria-label="Mark notification as failed">
                                            <span class="material-icons" aria-hidden="true">error_outline</span>
                                        </button>
                                    </form>
                                @endif

                                {{-- View notification --}}
                                <a href="{{ route('admin.notifications.show', $notification) }}" class="action-button"
                                    title="View notification" aria-label="View notification">
                                    <span class="material-icons" aria-hidden="true">visibility</span>
                                </a>

                                {{-- Edit draft --}}
                                @if ($notification->isDraft())
                                    <a href="{{ route('admin.notifications.edit', $notification) }}"
                                        class="action-button" title="Edit notification" aria-label="Edit notification">
                                        <span class="material-icons" aria-hidden="true">edit</span>
                                    </a>

                                    {{-- Delete draft --}}
                                    <button type="button" class="action-button delete-button"
                                        title="Delete notification" aria-label="Delete notification"
                                        data-delete-url="{{ route('admin.notifications.destroy', $notification) }}">
                                        <span class="material-icons" aria-hidden="true">delete</span>
                                    </button>
                                @endif

                            </div>
                        </article>

                    @empty
                        <div class="notification-item empty-state">
                            <div class="notification-body">
                                <span class="material-icons" aria-hidden="true">
                                    notifications_off
                                </span>

                                <h3>No notifications found</h3>

                                <p>
                                    Try changing your search criteria or filters,
                                    or create a new notification.
                                </p>
                            </div>
                        </div>
                    @endforelse

                </div>

                {{-- Pagination --}}
                @if ($notifications->total() > 0)
                    <div class="pagination">

                        <span>
                            Showing {{ $notifications->firstItem() ?? 0 }}
                            to {{ $notifications->lastItem() ?? 0 }}
                            of {{ $notifications->total() }} notifications
                        </span>

                        {{ $notifications->appends(request()->query())->links() }}

                    </div>
                @endif

            </div>
        </section>
    </main>

    {{-- Delete confirmation modal --}}
    <div class="modal-overlay" id="deleteModal" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle"
        aria-describedby="deleteModalDescription" aria-hidden="true" style="display: none;">

        <div class="delete-modal">

            <div class="delete-icon">
                <span class="material-icons" aria-hidden="true">delete_forever</span>
            </div>

            <h2 id="deleteModalTitle">Delete Notification?</h2>

            <p id="deleteModalDescription">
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

    @push('scripts')
        <script src="{{ asset('admin/notification/index.js') }}" defer></script>
    @endpush

@endsection
