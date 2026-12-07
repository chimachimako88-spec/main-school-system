@extends('layouts.admin')

@section('title', 'Create Announcement')

@section('content')

    <style>
        .announcement-page {
            max-width: 1000px;
            margin: 0 auto;
            padding: 35px 20px;
            color: #1f2937;
        }

        .announcement-header {
            margin-bottom: 25px;
        }

        .announcement-header h1 {
            font-size: 28px;
            margin: 0 0 7px;
        }

        .announcement-header p {
            color: #6b7280;
            margin: 0;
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

        .announcement-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .announcement-full {
            grid-column: 1 / -1;
        }

        .announcement-group>label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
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
            font-family: inherit;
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

        .announcement-input.is-invalid,
        .announcement-select.is-invalid,
        .announcement-textarea.is-invalid {
            border-color: #dc2626;
        }

        .announcement-help {
            margin-top: 6px;
            font-size: 12px;
            color: #6b7280;
        }

        .announcement-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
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
            font-weight: normal;
        }

        .announcement-checkbox input {
            width: auto;
            accent-color: #2563eb;
        }

        .announcement-notice {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            padding: 13px 16px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .announcement-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid #e5e7eb;
        }

        .announcement-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .announcement-cancel {
            background: #f3f4f6;
            color: #374151;
        }

        .announcement-draft {
            background: #fef3c7;
            color: #92400e;
        }

        .announcement-submit {
            background: #2563eb;
            color: #fff;
        }

        .announcement-submit:hover {
            background: #1d4ed8;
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

        .announcement-alert-error ul {
            margin: 8px 0 0 20px;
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
                flex-direction: column-reverse;
            }

            .announcement-btn {
                width: 100%;
            }
        }
    </style>

    @php
        // Fallback so the page still works if the controller does not pass $audiences.
        $audienceOptions = $audiences ?? [
            'all' => 'Everyone',
            'students' => 'Students',
            'parents' => 'Parents',
            'teachers' => 'Teachers',
            'staff' => 'Staff',
        ];

        $selectedChannels = (array) old('channels', ['dashboard']);
    @endphp

    <div class="announcement-page">

        <div class="announcement-header">
            <h1>Create Announcement</h1>
            <p>Create a school announcement and publish it to your chosen audience.</p>
        </div>

        @if (session('error'))
            <div class="announcement-alert announcement-alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="announcement-alert announcement-alert-error">
                <strong>Please correct the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="announcement-card">
            <form action="{{ route('admin.announcements.store') }}" method="POST">
                @csrf

                <div class="announcement-notice">
                    <strong>Publishing is immediate.</strong>
                    Clicking <em>Publish Announcement</em> makes it visible to the selected audience right away,
                    or on the publish date if you choose a future one. Use <em>Save as Draft</em> to keep it private.
                </div>

                <div class="announcement-grid">

                    {{-- Announcement title --}}
                    <div class="announcement-group announcement-full">
                        <label for="title">Announcement Title *</label>

                        <input type="text" name="title" id="title"
                            class="announcement-input @error('title') is-invalid @enderror" value="{{ old('title') }}"
                            placeholder="Enter announcement title" maxlength="255" required>

                        @error('title')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Audience --}}
                    <div class="announcement-group">
                        <label for="audience">Audience *</label>

                        <select name="audience" id="audience"
                            class="announcement-select @error('audience') is-invalid @enderror" required>
                            <option value="">Select audience</option>

                            @foreach ($audienceOptions as $value => $label)
                                <option value="{{ $value }}" @selected((string) old('audience', 'all') === (string) $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <span class="announcement-help">Choose who should receive this announcement.</span>

                        @error('audience')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Priority --}}
                    <div class="announcement-group">
                        <label for="priority">Priority *</label>

                        <select name="priority" id="priority"
                            class="announcement-select @error('priority') is-invalid @enderror" required>
                            <option value="normal" @selected(old('priority', 'normal') === 'normal')>Normal</option>
                            <option value="important" @selected(old('priority') === 'important')>Important</option>
                            <option value="urgent" @selected(old('priority') === 'urgent')>Urgent</option>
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
                            value="{{ old('publish_date') }}">

                        <span class="announcement-help">
                            Leave blank to publish immediately. Choose a later date to schedule it.
                        </span>

                        @error('publish_date')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Expiry date --}}
                    <div class="announcement-group">
                        <label for="expiry_date">Expiry Date</label>

                        <input type="date" name="expiry_date" id="expiry_date"
                            class="announcement-input @error('expiry_date') is-invalid @enderror"
                            value="{{ old('expiry_date') }}">

                        <span class="announcement-help">Optional. The announcement is hidden after this date.</span>

                        @error('expiry_date')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Message --}}
                    <div class="announcement-group announcement-full">
                        <label for="message">Announcement Message *</label>

                        <textarea name="message" id="message" class="announcement-textarea @error('message') is-invalid @enderror"
                            placeholder="Write the announcement message here..." required>{{ old('message') }}</textarea>

                        <span class="announcement-help">Provide clear information for the selected audience.</span>

                        @error('message')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Notification channels --}}
                    <div class="announcement-group announcement-full">
                        <label>Notification Channels</label>

                        <div class="announcement-checkboxes">
                            @foreach (['dashboard' => 'Dashboard', 'email' => 'Email', 'sms' => 'SMS'] as $channel => $channelLabel)
                                <label class="announcement-checkbox">
                                    <input type="checkbox" name="channels[]" value="{{ $channel }}"
                                        @checked(in_array($channel, $selectedChannels, true))>
                                    {{ $channelLabel }}
                                </label>
                            @endforeach
                        </div>

                        <span class="announcement-help">
                            The selected channels must be supported by your notification implementation.
                        </span>

                        @error('channels')
                            <span class="announcement-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="announcement-actions">
                    <a href="{{ route('admin.announcements.index') }}" class="announcement-btn announcement-cancel">
                        Cancel
                    </a>

                    <button type="submit" name="save_as_draft" value="1" class="announcement-btn announcement-draft">
                        Save as Draft
                    </button>

                    <button type="submit" name="publish_now" value="1" class="announcement-btn announcement-submit"
                        onclick="return confirm('Publish this announcement to the selected audience now?');">
                        Publish Announcement
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
