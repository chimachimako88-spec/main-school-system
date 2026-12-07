@php
    $user = auth()->user();
    $photo = $user?->photo;
    $photoExists = $photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($photo);
@endphp

<a href="{{ route('profile.show') }}"
    class="portal-profile-avatar{{ $photoExists ? '' : ' profile-avatar-placeholder' }}" aria-label="View profile">
    @if ($photoExists)
        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($photo) }}"
            alt="{{ $user->full_name }} profile photo">
    @else
        <svg viewBox="0 0 24 24" role="img" aria-label="Default profile icon">
            <path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-4.2 0-7.5 2.1-7.5 4.75V21h15v-2.25C19.5 16.1 16.2 14 12 14Z"/>
        </svg>
    @endif
</a>
