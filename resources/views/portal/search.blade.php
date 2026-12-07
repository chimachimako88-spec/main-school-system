@extends($layout)

@section('title', 'Search Results')

@section('content')
    <section class="portal-search" style="max-width: 1000px; margin: 0 auto; padding: 28px;">
        <header style="margin-bottom: 24px;">
            <h1 style="margin: 0 0 8px;">Search results</h1>
            <p style="margin: 0; color: #64748b;">
                Results for <strong>{{ $term }}</strong> in your portal.
            </p>
        </header>

        @if ($results->isEmpty())
            <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 24px;">
                <h2 style="margin: 0 0 8px; font-size: 18px;">No matching records found</h2>
                <p style="margin: 0; color: #64748b;">
                    Try another name, reference, class, subject, or keyword.
                </p>
            </div>
        @else
            <p style="color: #64748b;">{{ $results->count() }} matching records</p>
            <ul style="display: grid; gap: 12px; list-style: none; margin: 0; padding: 0;">
                @foreach ($results as $result)
                    <li style="background: #fff; border: 1px solid #e5e7eb; border-radius: 10px;">
                        <a href="{{ $result['url'] }}"
                            style="display: block; padding: 16px 20px; color: inherit; text-decoration: none;">
                            <span style="display: block; color: #2563eb; font-size: 12px; font-weight: 700; text-transform: uppercase;">
                                {{ $result['type'] }}
                            </span>
                            <strong style="display: block; margin: 5px 0;">{{ $result['title'] }}</strong>
                            @if (filled($result['details']))
                                <span style="color: #64748b; font-size: 13px;">{{ $result['details'] }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
