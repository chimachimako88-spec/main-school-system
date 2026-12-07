@extends($layout)

@section('title', 'Notifications Inbox')

@section('content')

@php
    // Same area rule as UserNotificationController::UserNotifyView() / UserNotifyRoute()
    $area = match (true) {
        request()->routeIs('teacher.*') => 'teacher',
        request()->routeIs('accountant.*') => 'accountant',
        request()->routeIs('staff.*') => 'staff',
        request()->routeIs('parent.*') => 'parent',
        request()->routeIs('admin.*') => 'admin',
        default => 'student',
    };

    $layout = match ($area) {
        'accountant' => 'layouts.accountants',
        default => "layouts.{$area}",
    };

    if (! view()->exists($layout)) {
        $layout = 'layouts.admin';
    }

    // Route names look like "parent.notify.index"
    $routePrefix = $area;
@endphp
    <style>
        .inbox-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px;
            color: #111827;
        }

        .inbox-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .inbox-header h1 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 7px;
            font-size: 26px;
            font-weight: 700;
        }

        .inbox-header p {
            margin: 0;
            color: #6b7280;
        }

        .inbox-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .inbox-stat {
            padding: 20px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .inbox-stat span {
            display: block;
            margin-bottom: 8px;
            color: #6b7280;
            font-size: 13px;
        }

        .inbox-stat strong {
            color: #111827;
            font-size: 28px;
        }

        .inbox-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px 12px 0 0;
        }

        .inbox-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .inbox-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 13px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            background: #fff;
            color: #374151;
            text-decoration: none !important;
            font-size: 13px;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }

        .inbox-btn:hover {
            background: #f3f4f6;
            text-decoration: none !important;
        }

        .inbox-btn-primary {
            border-color: #2563eb;
            background: #2563eb;
            color: #fff;
        }

        .inbox-btn-primary:hover {
            border-color: #1d4ed8;
            background: #1d4ed8;
            color: #fff;
        }

        .inbox-list {
            overflow: hidden;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-top: 0;
            border-radius: 0 0 12px 12px;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
            transition: background-color .2s ease;
        }

        .notification-item:last-child {
            border-bottom: 0;
        }

        /* UNREAD NOTIFICATIONS */
        .notification-item.unread {
            background: #eff6ff;
            border-left: 5px solid #2563eb;
        }

        .notification-item.unread:hover {
            background: #dbeafe;
        }

        .notification-item.unread .notification-title,
        .notification-item.unread .notification-link {
            color: #1d4ed8;
            font-weight: 700;
        }

        /* READ NOTIFICATIONS */
        .notification-item.read {
            background: #f9fafb;
            border-left: 5px solid #9ca3af;
        }

        .notification-item.read:hover {
            background: #f3f4f6;
        }

        .notification-item.read .notification-title,
        .notification-item.read .notification-link {
            color: #6b7280;
            font-weight: 500;
        }

        .notification-icon {
            display: flex;
            flex: 0 0 44px;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            font-size: 17px;
        }

        .notification-item.read .notification-icon {
            background: #e5e7eb;
            color: #6b7280;
        }

        .notification-body {
            flex: 1;
            min-width: 0;
        }

        .notification-title {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 7px;
            font-size: 15px;
        }

        /* Notification title link */
        .notification-link {
            color: inherit;
            text-decoration: none !important;
            overflow-wrap: anywhere;
        }

        .notification-link:hover,
        .notification-link:focus,
        .notification-link:active {
            color: inherit;
            text-decoration: none !important;
        }

        .notification-message {
            margin: 0 0 10px;
            font-size: 14px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            white-space: pre-line;
            color: #1d1d1d;
        }

        /* Message stays clickable with NO underline on hover */
        .notification-message-link,
        .notification-message-link:link,
        .notification-message-link:visited,
        .notification-message-link:hover,
        .notification-message-link:focus,
        .notification-message-link:active {
            display: block;
            color: inherit;
            text-decoration: none !important;
            border-bottom: none !important;
            box-shadow: none;
        }

        .notification-message-link:hover .notification-message,
        .notification-message-link:focus .notification-message {
            text-decoration: none !important;
        }

        .notification-message-link:focus-visible {
            outline: 2px solid #2563eb;
            outline-offset: 3px;
            border-radius: 3px;
        }

        .notification-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            color: #6b7280;
            font-size: 12px;
        }

        .unread-badge,
        .read-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .unread-badge {
            background: #dbeafe;
            color: #080808;
        }

        .read-badge {
            background: #e5e7eb;
            color: #4b5563;
        }

        .notification-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .notification-actions form {
            margin: 0;
        }

        .inbox-empty {
            padding: 60px 20px;
            color: #6b7280;
            text-align: center;
        }

        .inbox-empty>i {
            display: block;
            margin-bottom: 15px;
            color: #9ca3af;
            font-size: 42px;
        }

        .inbox-empty h3 {
            margin: 0 0 8px;
            color: #111827;
        }

        .inbox-empty p {
            margin: 0;
        }

        .inbox-pagination {
            padding: 18px;
            background: #fff;
            border-top: 1px solid #e5e7eb;
        }

        .inbox-alert {
            padding: 12px 16px;
            margin-bottom: 18px;
            border-radius: 8px;
            background: #dcfce7;
            color: #166534;
        }

        .inbox-error {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 700px) {
            .inbox-container {
                padding: 14px;
            }

            .notification-item {
                flex-wrap: wrap;
                padding: 15px;
            }

            .notification-body {
                flex: 1 1 calc(100% - 60px);
            }

            .notification-actions {
                width: 100%;
                margin-left: 59px;
            }
        }

        @media (max-width: 450px) {
            .inbox-stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .inbox-header h1 {
                font-size: 22px;
            }

            .inbox-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    @php
        // $routePrefix is set at the top of this file,
        // e.g. "teacher" => route names like teacher.notify.index
        $showRoute = $routePrefix . '.notify.show';
        $readRoute = $routePrefix . '.notify.read';
        $deleteRoute = $routePrefix . '.notify.destroy';
        $readAllRoute = $routePrefix . '.notify.read-all';
        $indexRoute = $routePrefix . '.notify.index';

        $activeFilter = request('filter');
    @endphp

    <div class="inbox-container">

        {{-- Page heading --}}
        <div class="inbox-header">
            <div>
                <h1>
                    <i class="fa-solid fa-inbox"></i>
                    Notifications Inbox
                </h1>
                <p>View announcements and messages sent to your account.</p>
            </div>

            @if (($unreadCount ?? 0) > 0)
                <form method="POST" action="{{ route($readAllRoute) }}"
                    onsubmit="return confirm('Mark all notifications as read?');">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="inbox-btn inbox-btn-primary">
                        <i class="fa-solid fa-check-double"></i>
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="inbox-alert" role="status">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="inbox-alert inbox-error" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="inbox-alert inbox-error" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Statistics --}}
        <div class="inbox-stats">
            <div class="inbox-stat">
                <span>
                    <i class="fa-solid fa-envelope"></i>
                    Unread notifications
                </span>
                <strong>{{ $unreadCount ?? 0 }}</strong>
            </div>

            <div class="inbox-stat">
                <span>
                    <i class="fa-solid fa-bell"></i>
                    Notifications in this result
                </span>
                <strong>{{ $notifications->total() }}</strong>
            </div>
        </div>

        {{-- Filters --}}
        <div class="inbox-toolbar">
            <div class="inbox-filters">
                <a href="{{ route($indexRoute) }}"
                    class="inbox-btn {{ $activeFilter !== 'unread' ? 'inbox-btn-primary' : '' }}">
                    <i class="fa-solid fa-inbox"></i>
                    All notifications
                </a>

                <a href="{{ route($indexRoute, ['filter' => 'unread']) }}"
                    class="inbox-btn {{ $activeFilter === 'unread' ? 'inbox-btn-primary' : '' }}">
                    <i class="fa-solid fa-envelope"></i>
                    Unread only
                </a>
            </div>

            <span style="font-size:13px;color:#6b7280">
                {{ $notifications->total() }} notification(s)
            </span>
        </div>

        {{-- Notification list --}}
        <div class="inbox-list">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data ?? [];

                    $title = data_get($data, 'title', 'School notification');
                    $message = data_get($data, 'message', '');
                    $url = data_get($data, 'url');
                    $type = data_get($data, 'type', 'info');

                    $isUnread = $notification->read_at === null;
                    $showUrl = route($showRoute, ['id' => $notification->getKey()]);

                    $icon = match ($type) {
                        'success' => 'fa-circle-check',
                        'warning' => 'fa-triangle-exclamation',
                        'error', 'danger' => 'fa-circle-exclamation',
                        'payment' => 'fa-money-bill-wave',
                        'attendance' => 'fa-calendar-check',
                        'announcement' => 'fa-bullhorn',
                        default => 'fa-bell',
                    };
                @endphp

                <article class="notification-item {{ $isUnread ? 'unread' : 'read' }}">

                    <div class="notification-icon" aria-hidden="true">
                        <i class="fa-solid {{ $icon }}"></i>
                    </div>

                    <div class="notification-body">

                        <div class="notification-title">
                            <a href="{{ $showUrl }}" class="notification-link">
                                {{ $title }}
                            </a>

                            @if ($isUnread)
                                <span class="unread-badge">
                                    <i class="fa-solid fa-envelope"></i>
                                    Unread
                                </span>
                            @else
                                <span class="read-badge">
                                    <i class="fa-solid fa-check-double"></i>
                                    Read
                                </span>
                            @endif
                        </div>

                        {{-- Click the message to open and mark as read --}}
                        <a href="{{ $showUrl }}" class="notification-message-link">
                            <p class="notification-message">
                                {{ $message !== '' ? $message : 'No message content available.' }}
                            </p>
                        </a>

                        <div class="notification-meta">
                            <span>
                                <i class="fa-regular fa-clock"></i>
                                {{ $notification->created_at?->format('d M Y, h:i A') ?? 'Date unavailable' }}
                            </span>

                            @if ($notification->read_at)
                                <span>
                                    <i class="fa-solid fa-check-double"></i>
                                    Read {{ $notification->read_at->format('d M Y, h:i A') }}
                                </span>
                            @endif
                        </div>

                    </div>

                    <div class="notification-actions">

                        {{-- Optional related page (internal links only) --}}
                        @if (is_string($url) && $url !== '' && str_starts_with($url, '/') && !str_starts_with($url, '//'))
                            <a href="{{ $url }}" class="inbox-btn">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                View
                            </a>
                        @endif

                        {{-- Mark individual notification as read --}}
                        @if ($isUnread)
                            <form method="POST" action="{{ route($readRoute, ['id' => $notification->getKey()]) }}">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="inbox-btn">
                                    <i class="fa-solid fa-check"></i>
                                    Mark read
                                </button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route($deleteRoute, ['id' => $notification->getKey()]) }}"
                            onsubmit="return confirm('Delete this notification from your inbox?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="inbox-btn">
                                <i class="fa-solid fa-trash"></i>
                                Delete
                            </button>
                        </form>

                    </div>
                </article>
            @empty
                <div class="inbox-empty">
                    <i class="fa-regular fa-bell-slash"></i>
                    <h3>No notifications found</h3>
                    <p>Notifications sent to your account will appear here.</p>
                </div>
            @endforelse

            {{-- Pagination --}}
            @if ($notifications->hasPages())
                <div class="inbox-pagination">
                    {{ $notifications->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection