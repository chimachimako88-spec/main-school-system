@extends($layout)

@section('title', 'My Profile')

@section('content')
    @php
        $photo = $user->photo;
        $photoExists = $photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($photo);
        $photoUrl = $photoExists ? \Illuminate\Support\Facades\Storage::disk('public')->url($photo) : null;
        $gender = $user->gender?->label() ?? 'Not provided';
        $emailVerification = $user->email_verified_at ? 'Verified' : 'Not verified';
        $theme = ucfirst($user->theme_preference ?? 'light');
    @endphp

    <section class="profile-overview-page">
        <header class="profile-overview-heading">
            <div>
                <h1>My Profile</h1>
                <p>View your personal and account information.</p>
            </div>
            <a class="profile-overview-edit" href="{{ route('profile.edit') }}">Edit Profile</a>
        </header>

        @if (session('success'))
            <div class="profile-overview-success" role="status">{{ session('success') }}</div>
        @endif

        <section class="profile-overview-card" aria-labelledby="profile-overview-name">
            <div class="profile-overview-summary">
                @if ($photoExists)
                    <img class="profile-overview-photo" id="profilePhotoThumb" src="{{ $photoUrl }}"
                        alt="{{ $user->full_name }} profile photo" title="Click to view full image" tabindex="0"
                        role="button" aria-haspopup="dialog">
                @else
                    <div class="profile-overview-photo profile-overview-placeholder" role="img"
                        aria-label="Default profile icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-4.2 0-7.5 2.1-7.5 4.75V21h15v-2.25C19.5 16.1 16.2 14 12 14Z" />
                        </svg>
                    </div>
                @endif
                <div>
                    <h2 id="profile-overview-name">{{ $user->full_name }}</h2>
                    <p>{{ $user->role_label }} · User #{{ $user->id }}</p>
                </div>
            </div>

            <div class="profile-overview-grid">
                <div class="profile-overview-item">
                    <span>First name</span>
                    <strong>{{ $user->first_name }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Last name</span>
                    <strong>{{ $user->last_name }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Email address</span>
                    <strong>{{ $user->email }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Email verification</span>
                    <strong>{{ $emailVerification }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Username</span>
                    <strong>{{ $user->username }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Phone number</span>
                    <strong>{{ $user->phone_number ?: 'Not provided' }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Date of birth</span>
                    <strong>{{ $user->date_of_birth?->format('j F Y') ?? 'Not provided' }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Gender</span>
                    <strong>{{ $gender }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Role</span>
                    <strong>{{ $user->role_label }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Account status</span>
                    <strong>{{ $user->status_label }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Portal appearance</span>
                    <strong>{{ $theme }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Date joined</span>
                    <strong>{{ $user->created_at?->format('j F Y, g:i A') ?? 'Not available' }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Last login</span>
                    <strong>{{ $user->last_login_at?->format('j F Y, g:i A') ?? 'Not available' }}</strong>
                </div>
                <div class="profile-overview-item">
                    <span>Last updated</span>
                    <strong>{{ $user->updated_at?->format('j F Y, g:i A') ?? 'Not available' }}</strong>
                </div>
            </div>
        </section>

        {{-- Photo viewer: covers only this page's content area with solid white, showing just the photo --}}
        @if ($photoExists)
            <div class="photo-viewer" id="photoViewer" role="dialog" aria-modal="true"
                aria-label="{{ $user->full_name }} profile photo" hidden>
                <figure class="photo-viewer-frame" id="photoViewerFrame">
                    <button type="button" class="photo-viewer-close" id="photoViewerClose" aria-label="Close photo">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>

                    <img id="photoViewerImage" src="{{ $photoUrl }}" alt="{{ $user->full_name }} profile photo">
                </figure>
            </div>
        @endif
    </section>

    <style>
        .profile-overview-page {
            position: relative;
            max-width: 1100px;
            margin: 28px auto;
            padding: 24px;
            color: #1f2937;
        }

        .profile-overview-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .profile-overview-heading h1,
        .profile-overview-summary h2 {
            margin: 0;
        }

        .profile-overview-heading p,
        .profile-overview-summary p {
            margin: 6px 0 0;
            color: #64748b;
        }

        .profile-overview-edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 18px;
            border-radius: 8px;
            background: #2563eb;
            color: #fff;
            font-weight: 600;
            text-decoration: none;
        }

        .profile-overview-edit:hover {
            background: #1d4ed8;
            color: #fff;
        }

        .profile-overview-success,
        .profile-overview-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
        }

        .profile-overview-success {
            margin-bottom: 16px;
            padding: 12px 16px;
            color: #166534;
            background: #dcfce7;
        }

        .profile-overview-card {
            padding: 24px;
        }

        .profile-overview-summary {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 22px;
            border-bottom: 1px solid #e2e8f0;
        }

        .profile-overview-photo {
            width: 76px;
            height: 76px;
            flex: 0 0 76px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Clickable profile image */
        img.profile-overview-photo {
            cursor: zoom-in;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        img.profile-overview-photo:hover,
        img.profile-overview-photo:focus-visible {
            transform: scale(1.05);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .35);
            outline: none;
        }

        .profile-overview-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e2e8f0;
            color: #475569;
        }

        .profile-overview-placeholder svg {
            width: 42px;
            height: 42px;
            fill: currentColor;
        }

        .profile-overview-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 28px;
        }

        .profile-overview-item {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
            padding: 15px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .profile-overview-item span {
            color: #64748b;
            font-size: 13px;
        }

        .profile-overview-item strong {
            overflow-wrap: anywhere;
            font-size: 15px;
        }

        body.dark .profile-overview-page {
            color: #e5e7eb;
        }

        body.dark .profile-overview-card {
            border-color: #343b46;
            background: #1b1f24;
        }

        body.dark .profile-overview-summary,
        body.dark .profile-overview-item {
            border-color: #343b46;
        }

        body.dark .profile-overview-heading p,
        body.dark .profile-overview-summary p,
        body.dark .profile-overview-item span {
            color: #aab0bb;
        }

        /* ---------- Photo viewer ---------- */

        /* Covers only the profile page area (not the sidebar/header), solid white */
        .photo-viewer {
            position: absolute;
            inset: 0;
            z-index: 1;
            /* low on purpose so the navbar stays above it when scrolling */
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 80px 32px 32px;
            background: #fff;
            border-radius: 12px;
            cursor: zoom-out;
            opacity: 0;
            transition: opacity .2s ease;
        }

        .photo-viewer[hidden] {
            display: none;
        }

        .photo-viewer.is-open {
            opacity: 1;
        }

        /* Thick white frame around the photo */
        .photo-viewer-frame {
            position: sticky;
            top: 80px;
            max-width: 100%;
            margin: 0;
            padding: 0;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, .18);
            cursor: default;
            transform: scale(.94);
            transition: transform .2s ease;
            line-height: 0;
        }

        .photo-viewer.is-open .photo-viewer-frame {
            transform: scale(1);
        }

        .photo-viewer-frame img {
            display: block;
            max-width: 100%;
            max-height: 72vh;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 10px;
        }

        .photo-viewer-close {
            position: absolute;
            top: -62px;
            right: 0;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: none;
            border-radius: 50%;
            background: #f1f5f9;
            color: #111827;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .2);
            transition: background .15s ease, transform .15s ease;
        }

        .photo-viewer-close:hover {
            background: #e2e8f0;
            transform: scale(1.06);
        }

        .photo-viewer-close:focus-visible {
            outline: 3px solid #93c5fd;
            outline-offset: 2px;
        }

        .photo-viewer-close svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2.2;
            stroke-linecap: round;
        }

        @media (max-width: 640px) {
            .profile-overview-page {
                margin: 12px auto;
                padding: 16px;
            }

            .profile-overview-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .profile-overview-card {
                padding: 18px;
            }

            .profile-overview-grid {
                grid-template-columns: 1fr;
            }

            .photo-viewer {
                padding: 72px 12px 16px;
            }

            .photo-viewer-frame {
                top: 72px;
            }

            .photo-viewer-frame img {
                max-height: 65vh;
            }

            .photo-viewer-close {
                top: -56px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .photo-viewer,
            .photo-viewer-frame,
            img.profile-overview-photo {
                transition: none;
            }
        }
    </style>

    @if ($photoExists)
        <script>
            (function() {
                const thumb = document.getElementById('profilePhotoThumb');
                const viewer = document.getElementById('photoViewer');
                const frame = document.getElementById('photoViewerFrame');
                const closeBtn = document.getElementById('photoViewerClose');

                if (!thumb || !viewer) return;

                function openViewer() {
                    viewer.hidden = false;
                    // next frame so the fade/scale transition runs
                    requestAnimationFrame(function() {
                        viewer.classList.add('is-open');
                    });
                    closeBtn.focus();
                }

                function closeViewer() {
                    viewer.classList.remove('is-open');
                    setTimeout(function() {
                        viewer.hidden = true;
                    }, 200);
                    thumb.focus();
                }

                thumb.addEventListener('click', openViewer);
                thumb.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        openViewer();
                    }
                });

                // Click on the dark backdrop closes; clicking the photo itself does not
                viewer.addEventListener('click', function(e) {
                    if (!frame.contains(e.target)) closeViewer();
                });

                closeBtn.addEventListener('click', closeViewer);

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && !viewer.hidden) closeViewer();
                });
            })();
        </script>
    @endif
@endsection
