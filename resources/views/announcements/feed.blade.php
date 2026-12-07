@extends($layout)

@section('title', 'Announcements')

@section('content')
    <main class="announcement-feed">
        <header class="announcement-feed__header">
            <h1>Announcements</h1>
            <p>Updates and notices for {{ $audienceLabel }}.</p>
        </header>

        @forelse ($announcements as $announcement)
            <article class="announcement-feed__item">
                <h2>{{ $announcement->title }}</h2>
                <p class="announcement-feed__meta">
                    {{ $announcement->publish_date?->format('d M Y') ?? 'Recently published' }}
                    @if ($announcement->creator)
                        <span> · {{ $announcement->creator->name }}</span>
                    @endif
                </p>
                <div class="announcement-feed__message">{{ $announcement->message }}</div>
            </article>
        @empty
            <p class="announcement-feed__empty">There are no current announcements.</p>
        @endforelse

        {{ $announcements->links() }}
    </main>

    <style>
        .announcement-feed {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }

        .announcement-feed__header {
            margin-bottom: 1.5rem;
        }

        .announcement-feed__item {
            margin-bottom: 1rem;
            padding: 1.25rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            background: #fff;
        }

        .announcement-feed__item h2 {
            margin: 0 0 0.5rem;
        }

        .announcement-feed__meta,
        .announcement-feed__empty {
            color: #64748b;
        }

        .announcement-feed__message {
            white-space: pre-line;
        }
    </style>
@endsection
