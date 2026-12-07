@php
    $unread = auth()->user()?->unreadNotifications()->count() ?? 0;
@endphp

@once
    <style>
        .notify-bell {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: inherit;
        }

        .notify-bell svg {
            width: 24px;
            height: 24px;
            fill: currentColor;
        }

        .notify-count {
            position: absolute;
            top: -5px;
            right: -7px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 999px;
            background: #ef4444;
            color: #fff;
            border: 2px solid #fff;
            font-size: 10px;
            font-weight: 700;
            line-height: 1;
            font-family: Arial, sans-serif;
            z-index: 10;
        }
    </style>
@endonce

<a href="{{ route($route) }}" class="notify-bell" title="{{ $unread }} unread notifications"
    aria-label="Notifications{{ $unread > 0 ? ', ' . $unread . ' unread' : '' }}">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" aria-hidden="true">
        <path
            d="M160-200v-80h80v-280q0-83 50-147.5T420-792v-28q0-25 17.5-42.5T480-880q25 0 42.5 17.5T540-820v28q80 20 130 84.5T720-560v280h80v80H160Zm320-300Zm0 420q-33 0-56.5-23.5T400-160h160q0 33-23.5 56.5T480-80ZM320-280h320v-280q0-66-47-113t-113-47q-66 0-113 47t-47 113v280Z" />
    </svg>

    @if ($unread > 0)
        <span class="notify-count" aria-hidden="true">{{ $unread > 99 ? '99+' : $unread }}</span>
    @endif
</a>