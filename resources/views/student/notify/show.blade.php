
@extends($layout)

@section('title', 'Notification Details')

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

    // Back link: this portal's inbox route, or the previous page if that route isn't registered.
    $inboxRoute = collect(["{$area}.notify.inbox", "{$area}.notify.index"])
        ->first(fn ($name) => \Illuminate\Support\Facades\Route::has($name));

    $backUrl = $inboxRoute ? route($inboxRoute) : url()->previous();
@endphp

    @php
        // Safely read Laravel database notification data.
        $data = is_array($notification->data)
            ? $notification->data
            : (array) $notification->data;

        $title = data_get($data, 'title', 'School Notification');

        $message = data_get(
            $data,
            'message',
            data_get($data, 'body', 'No message content available.')
        );

        $url = data_get($data, 'url');

        // The controller marks the notification as read when it is opened.
        $isRead = $notification->read_at !== null;

        // Allow only safe internal links.
        $safeUrl = is_string($url)
            && str_starts_with($url, '/')
            && ! str_starts_with($url, '//')
                ? $url
                : null;

        $createdAt = $notification->created_at;
    @endphp

    <style>
        .notification-show {
            color: #1f2937;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .notification-show *,
        .notification-show *::before,
        .notification-show *::after {
            box-sizing: border-box;
        }

        .notification-show a {
            text-decoration: none;
        }

        .notification-show .content {
            padding: 28px;
        }

        .notification-show .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 25px;
        }

        .notification-show .page-header h1 {
            font-size: 25px;
            margin: 0;
            font-weight: 700;
        }

        .notification-show .page-header p {
            color: #6b7280;
            font-size: 14px;
            margin-top: 5px;
        }

        .notification-show .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            white-space: nowrap;
            transition: .2s ease;
        }

        .notification-show .btn-primary {
            background: #2563eb;
            color: white;
        }

        .notification-show .btn-primary:hover {
            background: #1d4ed8;
            color: white;
        }

        .notification-show .btn-light {
            background: white;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .notification-show .btn-light:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .notification-show .notification-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .notification-show .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .notification-show .card-header h3 {
            font-size: 16px;
            margin: 0;
            font-weight: 700;
        }

        .notification-show .notification-body {
            padding: 28px;
        }

        .notification-show .notification-heading {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 25px;
        }

        .notification-show .notification-icon {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .notification-show .notification-info {
            min-width: 0;
            flex: 1;
        }

        .notification-show .notification-info h2 {
            margin: 0 0 9px;
            font-size: 21px;
            font-weight: 700;
            overflow-wrap: anywhere;
            color: #111827;
        }

        .notification-show .notification-date {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #6b7280;
            font-size: 12px;
        }

        .notification-show .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .notification-show .badge-read {
            background: #ecfdf5;
            color: #059669;
        }

        .notification-show .badge-unread {
            background: #fffbeb;
            color: #d97706;
        }

        .notification-show .message-section {
            border-top: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
            padding: 24px 0;
        }

        .notification-show .message-section h4 {
            margin: 0 0 14px;
            color: #374151;
            font-size: 14px;
            font-weight: 700;
        }

        .notification-show .notification-message {
            color: #4b5563;
            font-size: 14px;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
            margin: 0;
        }

        .notification-show .notification-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
        }

        @media (max-width: 768px) {
            .notification-show .content {
                padding: 18px;
            }

            .notification-show .notification-body {
                padding: 20px;
            }

            .notification-show .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .notification-show .notification-info h2 {
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .notification-show .notification-heading {
                gap: 11px;
            }

            .notification-show .notification-icon {
                width: 43px;
                height: 43px;
                font-size: 18px;
            }

            .notification-show .notification-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .notification-show .notification-actions .btn {
                width: 100%;
            }
        }
    </style>

    <div class="notification-show">

        <main class="content">

            {{-- Page heading --}}
            <div class="page-header">
                <div>
                    <h1>Notification Details</h1>
                    <p>View the complete details of this school notification.</p>
                </div>

                <a href="{{ $backUrl }}" class="btn btn-light">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back
                </a>
            </div>

            {{-- Notification details --}}
            <div class="notification-card">

                <div class="card-header">
                    <h3>
                        <i class="fa-solid fa-bell"></i>
                        Notification Information
                    </h3>

                    @if ($isRead)
                        <span class="badge badge-read">
                            <i class="fa-solid fa-check-double"></i>
                            Read
                        </span>
                    @else
                        <span class="badge badge-unread">
                            <i class="fa-solid fa-envelope"></i>
                            Unread
                        </span>
                    @endif
                </div>

                <div class="notification-body">

                    {{-- Notification heading --}}
                    <div class="notification-heading">

                        <div class="notification-icon">
                            <i class="fa-solid fa-bell"></i>
                        </div>

                        <div class="notification-info">
                            <h2>{{ $title }}</h2>

                            <div class="notification-date">
                                <i class="fa-regular fa-clock"></i>
                                {{ $createdAt?->format('d F Y, h:i A') ?? 'Date unavailable' }}
                            </div>
                        </div>

                    </div>

                    {{-- Notification message --}}
                    <div class="message-section">

                        <h4>
                            <i class="fa-solid fa-align-left"></i>
                            Message
                        </h4>

                        <p class="notification-message">{{ $message ?: 'No message content available.' }}</p>

                    </div>

                    {{-- Actions --}}
                    <div class="notification-actions">

                        @if ($safeUrl)
                            <a href="{{ $safeUrl }}" class="btn btn-primary">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                Open Related Page
                            </a>
                        @endif

                        <a href="{{ $backUrl }}" class="btn btn-light">
                            <i class="fa-solid fa-inbox"></i>
                            Back to Notifications
                        </a>

                    </div>

                </div>

            </div>

        </main>

    </div>

@endsection