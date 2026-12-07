@extends('layouts.admin')

@section('title', 'Edit Announcement')


<style>
    .announcement-page {
        max-width: 1000px;
        margin: auto;
        padding: 35px 20px;
        color: #1f2937;
    }

    .announcement-header {
        margin-bottom: 25px;
    }

    .announcement-header h1 {
        font-size: 28px;
        margin-bottom: 7px;
    }

    .announcement-header p {
        color: #6b7280;
    }

    .announcement-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 28px;
    }

    .announcement-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
    }

    .announcement-full {
        grid-column: 1 / -1;
    }

    .announcement-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .announcement-group>label {
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
    }

    .announcement-input,
    .announcement-select,
    .announcement-textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        outline: none;
        font-size: 14px;
        background: #fff;
        color: #1f2937;
    }

    .announcement-input:focus,
    .announcement-select:focus,
    .announcement-textarea:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgb(37 99 235 / 10%);
    }

    .announcement-textarea {
        min-height: 180px;
        resize: vertical;
    }

    .announcement-status {
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #dcfce7;
        color: #166534;
        width: fit-content;
        text-transform: capitalize;
    }

    .announcement-status.pending,
    .announcement-status.draft {
        background: #fef3c7;
        color: #92400e;
    }

    .announcement-status.rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .announcement-status.scheduled {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .announcement-help {
        margin-top: 6px;
        font-size: 12px;
        color: #6b7280;
    }

    .announcement-error {
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .is-invalid {
        border-color: #dc2626 !important;
    }

    .announcement-checkboxes {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .announcement-checkbox {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #374151;
    }

    .announcement-checkbox input {
        accent-color: #2563eb;
    }

    .announcement-alert {
        padding: 13px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .announcement-alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .announcement-actions {
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        gap: 15px;
    }

    .announcement-left-actions,
    .announcement-right-actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .announcement-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        padding: 11px 18px;
        border-radius: 7px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        font-size: 14px;
    }

    .announcement-back {
        background: #f3f4f6;
        color: #374151;
    }

    .announcement-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .announcement-update {
        background: #2563eb;
        color: #fff;
    }

    @media (max-width: 700px) {
        .announcement-grid {
            grid-template-columns: 1fr;
        }

        .announcement-full {
            grid-column: auto;
        }

        .announcement-card {
            padding: 20px;
        }

        .announcement-actions {
            flex-direction: column;
        }

        .announcement-left-actions,
        .announcement-right-actions {
            width: 100%;
        }

        .announcement-btn {
            flex: 1;
            text-align: center;
        }
    }
</style>


@section('content')

    @php
        $statusValue =
            $announcement->status instanceof \BackedEnum
                ? $announcement->status->value
                : (string) $announcement->status;

        $audienceValue =
            $announcement->audience instanceof \BackedEnum
                ? $announcement->audience->value
                : (string) $announcement->audience;

        $channels = old('channels', $announcement->channels ?? ['dashboard']);

        if (!is_array($channels)) {
            $channels = [];
        }
    @endphp

    <div class="announcement-page">

        <div class="announcement-header">
            <h1>Edit Announcement</h1>
            <p>Update the announcement information below.</p>
        </div>

        @if ($errors->any())
            <div class="announcement-alert announcement-alert-error">
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('status'))
            <div class="announcement-alert" style="background:#dcfce7;color:#166534;">
                {{ session('status') }}
            </div>
        @endif

        <div class="announcement-card">

            <form action="{{ route('admin.announcements.update', $announcement) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="announcement-grid">

                    {{-- Title --}}
                    <div class="announcement-group announcement-full">
                        <label for="title">Announcement Title *</label>

                        <input type="text" name="title" id="title"
                            class="announcement-input @error('title') is-invalid @enderror"
                            value="{{ old('title', $announcement->title) }}" maxlength="255" required>

                        @error('title')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Audience --}}
                    <div class="announcement-group">
                        <label for="audience">Audience *</label>

                        <select name="audience" id="audience"
                            class="announcement-select @error('audience') is-invalid @enderror" required>
                            @foreach ($audiences as $value => $label)
                                <option value="{{ $value }}" @selected(old('audience', $audienceValue) === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        @error('audience')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Current status --}}
                    <div class="announcement-group">
                        <label>Current Status</label>

                        <span class="announcement-status {{ strtolower($statusValue) }}">
                            {{ str_replace('_', ' ', $statusValue) }}
                        </span>

                        <span class="announcement-help">
                            Approval status is managed through the admin review process.
                        </span>
                    </div>

                    {{-- Priority --}}
                    <div class="announcement-group">
                        <label for="priority">Priority *</label>

                        <select name="priority" id="priority"
                            class="announcement-select @error('priority') is-invalid @enderror" required>
                            <option value="normal" @selected(old('priority', $announcement->priority) === 'normal')>
                                Normal
                            </option>

                            <option value="important" @selected(old('priority', $announcement->priority) === 'important')>
                                Important
                            </option>

                            <option value="urgent" @selected(old('priority', $announcement->priority) === 'urgent')>
                                Urgent
                            </option>
                        </select>

                        @error('priority')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Publish date --}}
                    <div class="announcement-group">
                        <label for="publish_date">Publish Date</label>

                        <input type="date" name="publish_date" id="publish_date"
                            class="announcement-input @error('publish_date') is-invalid @enderror"
                            value="{{ old('publish_date', $announcement->publish_date?->format('Y-m-d')) }}">

                        @error('publish_date')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Expiry date --}}
                    <div class="announcement-group">
                        <label for="expiry_date">Expiry Date</label>

                        <input type="date" name="expiry_date" id="expiry_date"
                            class="announcement-input @error('expiry_date') is-invalid @enderror"
                            value="{{ old('expiry_date', $announcement->expiry_date?->format('Y-m-d')) }}">

                        @error('expiry_date')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Message --}}
                    <div class="announcement-group announcement-full">
                        <label for="message">Announcement Message *</label>

                        <textarea name="message" id="message" class="announcement-textarea @error('message') is-invalid @enderror" required>{{ old('message', $announcement->message) }}</textarea>

                        @error('message')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Notification channels --}}
                    <div class="announcement-group announcement-full">
                        <label>Notification Channels</label>

                        <div class="announcement-checkboxes">
                            @foreach ([
            'dashboard' => 'Dashboard',
            'email' => 'Email',
            'sms' => 'SMS',
        ] as $channelValue => $channelLabel)
                                <label class="announcement-checkbox">
                                    <input type="checkbox" name="channels[]" value="{{ $channelValue }}"
                                        @checked(in_array($channelValue, $channels, true))>
                                    {{ $channelLabel }}
                                </label>
                            @endforeach
                        </div>

                        @error('channels')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="announcement-actions">

                    <div class="announcement-left-actions">
                        <a href="{{ route('admin.announcements.show', $announcement) }}"
                            class="announcement-btn announcement-back">
                            &larr; Back
                        </a>
                    </div>

                    <div class="announcement-right-actions">
                        <button type="submit" class="announcement-btn announcement-update">
                            Update Announcement
                        </button>
                    </div>

                </div>
            </form>

            {{-- Delete is a separate form, not nested inside the update form --}}
            <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this announcement? This action cannot be undone.');"
                style="margin-top:15px;">
                @csrf
                @method('DELETE')

                <button type="submit" class="announcement-btn announcement-delete">
                    Delete Announcement
                </button>
            </form>

        </div>
    </div>

@endsection
