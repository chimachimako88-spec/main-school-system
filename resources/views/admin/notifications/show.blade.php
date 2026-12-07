@extends('layouts.admin')

@section('title', 'Notification Details')

@section('content')

    @php
        use Illuminate\Support\Str;
        use App\Enums\NotificationRecipient;

        $label = function ($case) {
            if ($case === null) {
                return '—';
            }

            if (method_exists($case, 'label')) {
                return $case->label();
            }

            return Str::headline($case->value ?? ($case->name ?? (string) $case));
        };

        $typeKey = $notification->type?->value;
        $statusKey = $notification->status?->value;

        $typeIcons = [
            'announcement' => 'campaign',
            'payment' => 'payments',
            'attendance' => 'event_available',
            'academic' => 'school',
            'system' => 'settings',
        ];

        $isAll = $notification->recipient === NotificationRecipient::All;

        $recipientName = $notification->recipient ? ($isAll ? 'Everyone' : $label($notification->recipient)) : '—';

        $paragraphs = preg_split('/\R{2,}/', trim($notification->message ?? '')) ?: [];

        $channels = [
            [
                'name' => 'In-App',
                'icon' => 'notifications',
                'enabled' => (bool) $notification->in_app,
            ],
            [
                'name' => 'Email',
                'icon' => 'mail',
                'enabled' => (bool) $notification->email_delivery,
            ],
            [
                'name' => 'SMS',
                'icon' => 'sms',
                'enabled' => (bool) $notification->sms_delivery,
            ],
        ];

        $channelState = match ($statusKey) {
            'sent' => 'Sent',
            'failed' => 'Failed',
            default => 'Selected',
        };

        $dateFormat = 'F j, Y \a\t g:i A';
    @endphp

    <style>
        .notification-show {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --text: #172033;
            --muted: #64748b;
            --border: #e2e8f0;
            --background: #f5f7fb;
            --success: #15803d;
            --danger: #dc2626;

            width: 100%;
            min-width: 0;
            padding: 28px;
            color: var(--text);
            background: var(--background);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            box-sizing: border-box;
        }

        .notification-show *,
        .notification-show *::before,
        .notification-show *::after {
            box-sizing: border-box;
        }

        .notification-show .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
        }

        .notification-show .breadcrumb {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
            color: var(--muted);
            font-size: 13px;
        }

        .notification-show .breadcrumb a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .notification-show .page-header h1 {
            margin: 0;
            color: #172554;
            font-size: 28px;
            font-weight: 750;
            letter-spacing: -.6px;
        }

        .notification-show .header-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
        }

        .notification-show .header-actions form {
            display: inline-flex;
            margin: 0;
        }

        .notification-show .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 41px;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #334155;
            font: inherit;
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .notification-show .btn:hover {
            background: #eff6ff;
            border-color: #93c5fd;
            color: var(--primary);
        }

        .notification-show .btn-primary {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        .notification-show .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            color: #fff;
        }

        .notification-show .btn-danger {
            color: var(--danger);
            border-color: #fecaca;
        }

        .notification-show .btn-danger:hover {
            background: #fef2f2;
            border-color: #fca5a5;
        }

        .notification-show .btn .material-icons {
            font-size: 18px;
        }

        .notification-show .alert {
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 14px;
            line-height: 1.6;
        }

        .notification-show .alert-success {
            color: #166534;
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .notification-show .alert-error {
            color: #991b1b;
            background: #fef2f2;
            border-color: #fecaca;
        }

        .notification-show .details-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(280px, 1fr);
            align-items: start;
            gap: 22px;
        }

        .notification-show .main-column,
        .notification-show .side-column {
            min-width: 0;
        }

        .notification-show .side-column {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .notification-show .card {
            padding: 23px;
            margin-bottom: 20px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 3px 12px rgb(15 23 42 / 3%);
        }

        .notification-show .side-column .card {
            margin-bottom: 0;
        }

        .notification-show .notification-heading {
            display: flex;
            align-items: flex-start;
            gap: 17px;
            padding-bottom: 23px;
            border-bottom: 1px solid var(--border);
        }

        .notification-show .large-icon {
            display: flex;
            flex: 0 0 64px;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            color: var(--primary);
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 50%;
        }

        .notification-show .large-icon .material-icons {
            font-size: 32px;
        }

        .notification-show .type-badge {
            display: inline-flex;
            padding: 5px 10px;
            margin-bottom: 8px;
            color: #1d4ed8;
            background: #eff6ff;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 750;
            text-transform: uppercase;
        }

        .notification-show .notification-heading h2 {
            margin: 0 0 8px;
            color: #172554;
            font-size: 24px;
            font-weight: 750;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .notification-show .notification-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .notification-show .message-box {
            margin-top: 24px;
        }

        .notification-show .section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 16px;
            color: #172554;
            font-size: 16px;
            font-weight: 750;
        }

        .notification-show .section-heading .material-icons {
            color: var(--primary);
            font-size: 22px;
        }

        .notification-show .message-content {
            padding: 20px;
            background: #f8fafc;
            border: 1px solid #edf2f7;
            border-radius: 9px;
        }

        .notification-show .message-content p {
            margin: 0 0 16px;
            color: #475569;
            font-size: 14px;
            line-height: 1.9;
            overflow-wrap: anywhere;
        }

        .notification-show .message-content p:last-child {
            margin-bottom: 0;
        }

        .notification-show .info-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            margin-top: 23px;
            padding: 17px 8px;
            background: #f8fafc;
            border: 1px solid #edf2f7;
            border-radius: 9px;
        }

        .notification-show .info-item {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            min-width: 0;
            padding: 4px 12px;
            border-right: 1px solid var(--border);
        }

        .notification-show .info-item:last-child {
            border-right: 0;
        }

        .notification-show .info-item .material-icons {
            color: #64748b;
            font-size: 20px;
        }

        .notification-show .info-item>span {
            color: var(--muted);
            font-size: 12px;
        }

        .notification-show .info-item strong {
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .notification-show .status-pill {
            display: inline-flex;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 750;
        }

        .notification-show .status-pill.sent {
            color: #166534;
            background: #dcfce7;
        }

        .notification-show .status-pill.draft {
            color: #92400e;
            background: #fef3c7;
        }

        .notification-show .status-pill.failed {
            color: #991b1b;
            background: #fee2e2;
        }

        .notification-show .status-pill.priority {
            color: #92400e;
            background: #fef3c7;
        }

        .notification-show .status-pill.normal {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .notification-show .side-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 17px;
            margin: 0;
            color: #172554;
            font-size: 16px;
            font-weight: 750;
        }

        .notification-show .side-heading .material-icons {
            color: #475569;
            font-size: 22px;
        }

        .notification-show .recipient-box {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px;
            background: #f8fafc;
            border: 1px solid #edf2f7;
            border-radius: 9px;
        }

        .notification-show .recipient-icon {
            display: flex;
            flex: 0 0 46px;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            color: var(--primary);
            background: #dbeafe;
            border-radius: 50%;
        }

        .notification-show .recipient-box>div:last-child {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 0;
        }

        .notification-show .recipient-box strong {
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .notification-show .recipient-box span {
            color: var(--muted);
            font-size: 12px;
        }

        .notification-show .delivery-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 11px;
            margin-bottom: 9px;
            border: 1px solid var(--border);
            border-radius: 9px;
        }

        .notification-show .delivery-row:last-child {
            margin-bottom: 0;
        }

        .notification-show .delivery-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .notification-show .delivery-icon {
            display: flex;
            flex: 0 0 39px;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            color: #334155;
            background: #f1f5f9;
            border-radius: 50%;
        }

        .notification-show .delivery-left>div:last-child {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .notification-show .delivery-left strong {
            font-size: 13px;
        }

        .notification-show .delivery-left small {
            color: var(--muted);
            font-size: 12px;
        }

        .notification-show .delivery-state {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .notification-show .delivery-state.enabled {
            color: var(--success);
        }

        .notification-show .delivery-state.disabled {
            color: var(--muted);
        }

        .notification-show .delivery-state .material-icons {
            font-size: 16px;
        }

        .notification-show .timeline {
            padding-left: 6px;
        }

        .notification-show .timeline-item {
            position: relative;
            display: flex;
            gap: 12px;
            padding-bottom: 22px;
        }

        .notification-show .timeline-item:last-child {
            padding-bottom: 0;
        }

        .notification-show .timeline-dot {
            position: relative;
            z-index: 1;
            flex: 0 0 12px;
            width: 12px;
            height: 12px;
            margin-top: 4px;
            background: var(--primary);
            border-radius: 50%;
            box-shadow: 0 0 0 4px #eff6ff;
        }

        .notification-show .timeline-item:nth-child(2) .timeline-dot {
            background: #16a34a;
            box-shadow: 0 0 0 4px #dcfce7;
        }

        .notification-show .timeline-item:not(:last-child)::after {
            position: absolute;
            top: 18px;
            bottom: 3px;
            left: 5px;
            width: 2px;
            background: #e2e8f0;
            content: "";
        }

        .notification-show .timeline-item>div:last-child {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .notification-show .timeline-item strong {
            font-size: 13px;
            line-height: 1.5;
        }

        .notification-show .timeline-item small {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .notification-show .additional-card {
            margin-top: 20px;
        }

        .notification-show .additional-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .notification-show .additional-item {
            padding: 15px;
            background: #f8fafc;
            border: 1px solid #edf2f7;
            border-radius: 9px;
        }

        .notification-show .additional-item span {
            display: block;
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 12px;
        }

        .notification-show .additional-item strong {
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        @media (max-width: 1100px) {
            .notification-show .details-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .notification-show .side-column {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                align-items: start;
            }
        }

        @media (max-width: 700px) {
            .notification-show {
                padding: 17px;
            }

            .notification-show .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .notification-show .page-header h1 {
                font-size: 24px;
            }

            .notification-show .header-actions {
                width: 100%;
            }

            .notification-show .header-actions>a,
            .notification-show .header-actions>form {
                flex: 1 1 auto;
            }

            .notification-show .header-actions form .btn {
                width: 100%;
            }

            .notification-show .card {
                padding: 17px;
            }

            .notification-show .side-column {
                grid-template-columns: minmax(0, 1fr);
            }

            .notification-show .info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 17px 0;
            }

            .notification-show .info-item:nth-child(2) {
                border-right: 0;
            }

            .notification-show .additional-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 420px) {
            .notification-show {
                padding: 12px;
            }

            .notification-show .header-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .notification-show .header-actions>a,
            .notification-show .header-actions>form {
                min-width: 0;
            }

            .notification-show .header-actions .btn {
                padding: 9px 7px;
                font-size: 11px;
            }

            .notification-show .notification-heading {
                flex-direction: column;
            }

            .notification-show .notification-heading h2 {
                font-size: 21px;
            }

            .notification-show .delivery-row {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <div class="notification-show">

        {{-- Page header --}}
        <header class="page-header">
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('admin.notifications.index') }}">Notifications</a>
                    <span>/</span>
                    <span>Notification Details</span>
                </div>

                <h1>Notification Details</h1>
            </div>

            <div class="header-actions">

                <a href="{{ route('admin.notifications.index') }}" class="btn">
                    <span class="material-icons">arrow_back</span>
                    Back
                </a>

                @if ($notification->canBeSent())
                    <form method="POST" action="{{ route('admin.notifications.send', $notification) }}"
                        onsubmit="return confirm('Send this notification now?');">
                        @csrf

                        <button type="submit" class="btn btn-primary">
                            <span class="material-icons">send</span>
                            Send
                        </button>
                    </form>
                @endif

                @if (!$notification->isSent() && $statusKey !== 'failed')
                    <form method="POST" action="{{ route('admin.notifications.mark-failed', $notification) }}"
                        onsubmit="return confirm('Mark this notification as failed?');">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn">
                            <span class="material-icons">error_outline</span>
                            Mark Failed
                        </button>
                    </form>
                @endif

                @if ($notification->isDraft())
                    <a href="{{ route('admin.notifications.edit', $notification) }}" class="btn btn-primary">
                        <span class="material-icons">edit</span>
                        Edit
                    </a>

                    <form method="POST" action="{{ route('admin.notifications.destroy', $notification) }}"
                        onsubmit="return confirm('Delete this notification? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            <span class="material-icons">delete</span>
                            Delete
                        </button>
                    </form>
                @endif

            </div>
        </header>

        {{-- Feedback --}}
        @if (session('success'))
            <div class="alert alert-success" role="status">
                <span class="material-icons" style="vertical-align:middle">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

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

        <main class="details-grid">

            {{-- Main column --}}
            <div class="main-column">

                <section class="card">

                    <div class="notification-heading">

                        <div class="large-icon">
                            <span class="material-icons">
                                {{ $typeIcons[$typeKey] ?? 'notifications' }}
                            </span>
                        </div>

                        <div>
                            <span class="type-badge">
                                {{ $notification->type ? $label($notification->type) : 'Notification' }}
                            </span>

                            <h2>{{ $notification->title }}</h2>

                            <p>
                                Created on
                                {{ $notification->created_at?->format($dateFormat) ?? '—' }}
                            </p>
                        </div>

                    </div>

                    {{-- Message --}}
                    <div class="message-box">

                        <h3 class="section-heading">
                            <span class="material-icons">chat</span>
                            Notification Message
                        </h3>

                        <div class="message-content">
                            @forelse ($paragraphs as $paragraph)
                                <p>{!! nl2br(e($paragraph)) !!}</p>
                            @empty
                                <p>No message content is available.</p>
                            @endforelse
                        </div>

                    </div>

                    {{-- Information --}}
                    <div class="info-grid">

                        <div class="info-item">
                            <span class="material-icons">tag</span>
                            <span>Notification ID</span>
                            <strong>#{{ $notification->getKey() }}</strong>
                        </div>

                        <div class="info-item">
                            <span class="material-icons">category</span>
                            <span>Type</span>
                            <strong>
                                {{ $notification->type ? $label($notification->type) : '—' }}
                            </strong>
                        </div>

                        <div class="info-item">
                            <span class="material-icons">priority_high</span>
                            <span>Priority</span>

                            <strong>
                                @if ($notification->priority)
                                    <span
                                        class="status-pill {{ in_array($notification->priority->value, ['high', 'urgent', 'critical']) ? 'priority' : 'normal' }}">
                                        {{ $label($notification->priority) }}
                                    </span>
                                @else
                                    —
                                @endif
                            </strong>
                        </div>

                        <div class="info-item">
                            <span class="material-icons">check_circle</span>
                            <span>Status</span>

                            <strong>
                                <span
                                    class="status-pill {{ $statusKey === 'sent' ? 'sent' : ($statusKey === 'failed' ? 'failed' : 'draft') }}">
                                    {{ $notification->status ? $label($notification->status) : '—' }}
                                </span>
                            </strong>
                        </div>

                    </div>

                </section>

                {{-- Additional information --}}
                <section class="card additional-card">

                    <h3 class="section-heading">
                        <span class="material-icons">info</span>
                        Additional Information
                    </h3>

                    <div class="additional-grid">

                        <div class="additional-item">
                            <span>Recipient Group</span>
                            <strong>{{ $recipientName }}</strong>
                        </div>

                        <div class="additional-item">
                            <span>Created At</span>
                            <strong>
                                {{ $notification->created_at?->format('M j, Y g:i A') ?? '—' }}
                            </strong>
                        </div>

                        <div class="additional-item">
                            <span>Last Updated</span>
                            <strong>
                                {{ $notification->updated_at?->format('M j, Y g:i A') ?? '—' }}
                            </strong>
                        </div>

                    </div>

                </section>

            </div>

            {{-- Sidebar --}}
            <aside class="side-column">

                {{-- Recipients --}}
                <section class="card">

                    <h3 class="side-heading">
                        <span class="material-icons">groups</span>
                        Recipients
                    </h3>

                    <div class="recipient-box">

                        <div class="recipient-icon">
                            <span class="material-icons">
                                {{ $isAll ? 'public' : 'groups' }}
                            </span>
                        </div>

                        <div>
                            <strong>{{ $recipientName }}</strong>
                            <span>
                                {{ $isAll ? 'All users' : 'Recipient group' }}
                            </span>
                        </div>

                    </div>

                </section>

                {{-- Delivery channels --}}
                <section class="card">

                    <h3 class="side-heading">
                        <span class="material-icons">send</span>
                        Delivery Channels
                    </h3>

                    @foreach ($channels as $channel)
                        <div class="delivery-row">

                            <div class="delivery-left">

                                <div class="delivery-icon">
                                    <span class="material-icons">
                                        {{ $channel['icon'] }}
                                    </span>
                                </div>

                                <div>
                                    <strong>{{ $channel['name'] }}</strong>

                                    <small>
                                        {{ $channel['enabled'] ? $channelState : 'Not selected' }}
                                    </small>
                                </div>

                            </div>

                            <span class="delivery-state {{ $channel['enabled'] ? 'enabled' : 'disabled' }}">
                                <span class="material-icons">
                                    {{ $channel['enabled'] ? 'check_circle' : 'cancel' }}
                                </span>

                                {{ $channel['enabled'] ? 'Enabled' : 'Disabled' }}
                            </span>

                        </div>
                    @endforeach

                </section>

                {{-- Activity timeline --}}
                <section class="card">

                    <h3 class="side-heading">
                        <span class="material-icons">history</span>
                        Activity
                    </h3>

                    <div class="timeline">

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>

                            <div>
                                <strong>Notification created</strong>
                                <small>
                                    {{ $notification->created_at?->format('M j, Y g:i A') ?? '—' }}
                                </small>
                            </div>
                        </div>

                        @if ($notification->sent_at)
                            <div class="timeline-item">
                                <span class="timeline-dot"></span>

                                <div>
                                    <strong>Notification sent</strong>
                                    <small>
                                        {{ $notification->sent_at->format('M j, Y g:i A') }}
                                    </small>
                                </div>
                            </div>
                        @endif

                        @if ($statusKey === 'failed')
                            <div class="timeline-item">
                                <span class="timeline-dot"></span>

                                <div>
                                    <strong>Notification marked as failed</strong>
                                    <small>
                                        {{ $notification->updated_at?->format('M j, Y g:i A') ?? '—' }}
                                    </small>
                                </div>
                            </div>
                        @endif

                        @if (
                            $notification->updated_at &&
                                $notification->created_at &&
                                $notification->updated_at->gt($notification->created_at) &&
                                $statusKey === 'draft')
                            <div class="timeline-item">
                                <span class="timeline-dot"></span>

                                <div>
                                    <strong>Draft last updated</strong>
                                    <small>
                                        {{ $notification->updated_at->format('M j, Y g:i A') }}
                                    </small>
                                </div>
                            </div>
                        @endif

                    </div>

                </section>

            </aside>

        </main>

    </div>

@endsection
