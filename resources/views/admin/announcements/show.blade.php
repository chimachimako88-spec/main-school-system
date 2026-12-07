{{-- resources/views/admin/announcements/show.blade.php --}}

@extends('layouts.admin')

@section('title', 'Announcement Details')

@section('content')
    @php
        $statusValue =
            $announcement->status instanceof \BackedEnum
                ? $announcement->status->value
                : (string) $announcement->status;

        $statusKey = strtolower($statusValue);

        $statusClass = match ($statusKey) {
            'published' => 'status-published',
            'draft' => 'status-draft',
            'pending' => 'status-pending',
            'scheduled' => 'status-scheduled',
            'rejected' => 'status-rejected',
            default => 'status-default',
        };

        $statusLabel =
            $announcement->status instanceof \BackedEnum && method_exists($announcement->status, 'label')
                ? $announcement->status->label()
                : \Illuminate\Support\Str::headline($statusValue);

        $audienceValue =
            $announcement->audience instanceof \BackedEnum
                ? $announcement->audience->value
                : (string) $announcement->audience;

        $audienceLabels = [
            'all' => 'Everyone',
            'admin' => 'Administrators',
            'teacher' => 'Teachers',
            'student' => 'Students',
            'parent' => 'Parents',
            'accountant' => 'Accountants',
            'staff' => 'Staff',
        ];

        $audienceLabel =
            $audienceLabels[strtolower($audienceValue)] ?? \Illuminate\Support\Str::headline($audienceValue);

        $priorityValue =
            $announcement->priority instanceof \BackedEnum
                ? $announcement->priority->value
                : (string) ($announcement->priority ?: 'normal');

        $priorityKey = strtolower($priorityValue);

        $priorityClass = match ($priorityKey) {
            'urgent', 'high' => 'priority-high',
            'low' => 'priority-low',
            default => 'priority-normal',
        };

        $channels = collect($announcement->channels ?? [])
            ->map(fn($channel) => \Illuminate\Support\Str::headline((string) $channel))
            ->filter()
            ->values();

        $isExpired = $announcement->expiry_date && $announcement->expiry_date->copy()->endOfDay()->isPast();

        $canManageAnnouncement =
            auth()->user()->isAdmin() ||
            ($announcement->created_by === auth()->id() &&
                in_array($statusKey, ['draft', 'pending', 'rejected'], true));
    @endphp

    <style>
        .announcement-page {
            --an-primary: #2563eb;
            --an-primary-dark: #1d4ed8;
            --an-text: #1f2937;
            --an-heading: #111827;
            --an-muted: #6b7280;
            --an-label: #374151;
            --an-surface: #ffffff;
            --an-surface-alt: #f9fafb;
            --an-border: #e5e7eb;
            --an-border-strong: #d1d5db;

            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 32px 20px;
            color: var(--an-text);
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
        }

        .announcement-page,
        .announcement-page *,
        .announcement-page *::before,
        .announcement-page *::after {
            box-sizing: border-box;
        }

        .announcement-page a {
            text-decoration: none;
        }

        /* Header */
        .announcement-page .announcement-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 24px;
        }

        .announcement-page .announcement-header h1 {
            margin: 0 0 6px;
            font-size: 26px;
            font-weight: 700;
            color: var(--an-heading);
        }

        .announcement-page .announcement-header p {
            margin: 0;
            font-size: 14px;
            color: var(--an-muted);
        }

        .announcement-page .announcement-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 41px;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease;
        }

        .announcement-page .announcement-btn:focus-visible {
            outline: 3px solid #bfdbfe;
            outline-offset: 2px;
        }

        .announcement-page .announcement-back {
            background: #fff;
            border-color: var(--an-border-strong);
            color: var(--an-label);
        }

        .announcement-page .announcement-back:hover {
            background: var(--an-surface-alt);
        }

        .announcement-page .announcement-edit {
            background: var(--an-primary);
            color: #fff;
        }

        .announcement-page .announcement-edit:hover {
            background: var(--an-primary-dark);
        }

        .announcement-page .announcement-delete {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        .announcement-page .announcement-delete:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #fff;
        }

        /* Alerts */
        .announcement-page .announcement-alert {
            margin-bottom: 20px;
            padding: 13px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 14px;
        }

        .announcement-page .announcement-alert-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        .announcement-page .announcement-alert-error {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .announcement-page .announcement-alert ul {
            margin: 0 0 0 20px;
            padding: 0;
        }

        /* Card */
        .announcement-page .announcement-card {
            overflow: hidden;
            background: var(--an-surface);
            border: 1px solid var(--an-border);
            border-radius: 14px;
            box-shadow: 0 1px 2px rgb(16 24 40 / 5%);
        }

        .announcement-page .announcement-title-section {
            padding: 30px 32px 26px;
            border-bottom: 1px solid var(--an-border);
        }

        .announcement-page .badge-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }

        .announcement-page .announcement-title-section h2 {
            margin: 0 0 14px;
            font-size: 26px;
            font-weight: 700;
            line-height: 1.35;
            color: var(--an-heading);
            overflow-wrap: anywhere;
        }

        .announcement-page .announcement-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 22px;
            font-size: 13px;
            color: var(--an-muted);
        }

        .announcement-page .announcement-meta strong {
            font-weight: 600;
            color: var(--an-label);
        }

        /* Badges */
        .announcement-page .announcement-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .announcement-page .announcement-badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .announcement-page .status-published {
            background: #dcfce7;
            color: #166534;
        }

        .announcement-page .status-draft {
            background: #f3f4f6;
            color: #374151;
        }

        .announcement-page .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .announcement-page .status-scheduled {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .announcement-page .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .announcement-page .status-default {
            background: #e5e7eb;
            color: #374151;
        }

        .announcement-page .status-expired {
            background: #f3f4f6;
            color: #6b7280;
        }

        .announcement-page .priority-high {
            background: #fee2e2;
            color: #b91c1c;
        }

        .announcement-page .priority-normal {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .announcement-page .priority-low {
            background: #f3f4f6;
            color: #4b5563;
        }

        /* Details */
        .announcement-page .announcement-body {
            padding: 28px 32px 32px;
        }

        .announcement-page .section-heading {
            margin: 0 0 14px;
            font-size: 15px;
            font-weight: 700;
            color: var(--an-heading);
        }

        .announcement-page .announcement-details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 32px;
        }

        .announcement-page .announcement-detail {
            min-width: 0;
            padding: 15px 16px;
            border: 1px solid #eef0f4;
            border-radius: 10px;
            background: var(--an-surface-alt);
        }

        .announcement-page .announcement-detail span {
            display: block;
            margin-bottom: 6px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--an-muted);
        }

        .announcement-page .announcement-detail strong {
            display: block;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.5;
            color: var(--an-heading);
            overflow-wrap: anywhere;
        }

        .announcement-page .channel-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .announcement-page .channel-chip {
            padding: 3px 9px;
            border-radius: 999px;
            background: #eef2ff;
            color: #4338ca;
            font-size: 12px;
            font-weight: 600;
        }

        /* Message */
        .announcement-page .announcement-message-content {
            padding: 20px 22px;
            border: 1px solid var(--an-border);
            border-left: 4px solid var(--an-primary);
            border-radius: 10px;
            background: var(--an-surface-alt);
            color: var(--an-label);
            font-size: 15px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* Footer actions */
        .announcement-page .announcement-footer {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--an-border);
        }

        .announcement-page .announcement-footer form {
            display: inline-flex;
            margin: 0;
        }

        /* Responsive */
        @media (max-width: 800px) {
            .announcement-page .announcement-details {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .announcement-page {
                padding: 22px 14px;
            }

            .announcement-page .announcement-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .announcement-page .announcement-header h1 {
                font-size: 23px;
            }

            .announcement-page .announcement-title-section,
            .announcement-page .announcement-body {
                padding-right: 20px;
                padding-left: 20px;
            }

            .announcement-page .announcement-title-section h2 {
                font-size: 21px;
            }

            .announcement-page .announcement-details {
                grid-template-columns: 1fr;
            }

            .announcement-page .announcement-footer {
                flex-direction: column-reverse;
            }

            .announcement-page .announcement-footer form,
            .announcement-page .announcement-footer .announcement-btn {
                width: 100%;
            }
        }
    </style>

    <div class="announcement-page">

        {{-- Page header --}}
        <header class="announcement-header">
            <div>
                <h1>Announcement Details</h1>
                <p>Review the message, audience and schedule of this announcement.</p>
            </div>

            <a href="{{ route('admin.announcements.index') }}" class="announcement-btn announcement-back">
                <span aria-hidden="true">←</span> Back to Announcements
            </a>
        </header>

        {{-- Messages --}}
        @if (session('status'))
            <div class="announcement-alert announcement-alert-success" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if (session('success'))
            <div class="announcement-alert announcement-alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="announcement-alert announcement-alert-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <article class="announcement-card">

            {{-- Title and meta --}}
            <div class="announcement-title-section">
                <div class="badge-row">
                    <span class="announcement-badge {{ $statusClass }}">{{ $statusLabel }}</span>

                    <span class="announcement-badge {{ $priorityClass }}">
                        {{ \Illuminate\Support\Str::headline($priorityValue) }} priority
                    </span>

                    @if ($isExpired)
                        <span class="announcement-badge status-expired">Expired</span>
                    @endif
                </div>

                <h2>{{ $announcement->title }}</h2>

                <div class="announcement-meta">
                    <span>
                        Created by
                        <strong>{{ $announcement->creator?->name ?? 'Unknown' }}</strong>
                    </span>

                    <span>
                        Created on
                        <strong>{{ $announcement->created_at?->format('d F Y') ?? 'N/A' }}</strong>
                    </span>
                </div>
            </div>

            <div class="announcement-body">

                {{-- Details --}}
                <h3 class="section-heading">Announcement Information</h3>

                <div class="announcement-details">

                    <div class="announcement-detail">
                        <span>Audience</span>
                        <strong>{{ $audienceLabel }}</strong>
                    </div>

                    <div class="announcement-detail">
                        <span>Publish Date</span>
                        <strong>{{ $announcement->publish_date?->format('d F Y') ?? 'Not scheduled' }}</strong>
                    </div>

                    <div class="announcement-detail">
                        <span>Expiry Date</span>
                        <strong>{{ $announcement->expiry_date?->format('d F Y') ?? 'No expiry date' }}</strong>
                    </div>

                    <div class="announcement-detail">
                        <span>Priority</span>
                        <strong>{{ \Illuminate\Support\Str::headline($priorityValue) }}</strong>
                    </div>

                    <div class="announcement-detail">
                        <span>Last Updated</span>
                        <strong>{{ $announcement->updated_at?->format('d F Y, h:i A') ?? 'N/A' }}</strong>
                    </div>

                    <div class="announcement-detail">
                        <span>Delivery Channels</span>

                        @if ($channels->isNotEmpty())
                            <div class="channel-list">
                                @foreach ($channels as $channel)
                                    <span class="channel-chip">{{ $channel }}</span>
                                @endforeach
                            </div>
                        @else
                            <strong>Not specified</strong>
                        @endif
                    </div>

                </div>

                {{-- Message --}}
                <h3 class="section-heading">Announcement Message</h3>

                <div class="announcement-message-content">{{ $announcement->message }}</div>

                {{-- Actions --}}
                @if ($canManageAnnouncement)
                    <div class="announcement-footer">
                        <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this announcement? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="announcement-btn announcement-delete">
                                Delete Announcement
                            </button>
                        </form>

                        <a href="{{ route('admin.announcements.edit', $announcement) }}"
                            class="announcement-btn announcement-edit">
                            Edit Announcement
                        </a>
                    </div>
                @endif

            </div>
        </article>
    </div>
@endsection
