@if ($paginator->hasPages())
    @once
        <style>
            .numeric-pagination {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 12px;
                width: 100%;
            }

            .numeric-pagination__summary {
                margin: 0;
                color: #64748b;
                font-size: 13px;
            }

            .numeric-pagination__pages {
                display: inline-flex;
                align-items: center;
                gap: 4px;
            }

            .numeric-pagination__link,
            .numeric-pagination__current,
            .numeric-pagination__ellipsis {
                display: inline-flex;
                min-width: 36px;
                min-height: 36px;
                align-items: center;
                justify-content: center;
                padding: 6px 10px;
                border: 1px solid #d1d5db;
                border-radius: 6px;
                background: #fff;
                color: #374151;
                font-size: 14px;
                line-height: 1;
                text-decoration: none;
            }

            .numeric-pagination__link:hover {
                background: #f3f4f6;
                border-color: #9ca3af;
            }

            .numeric-pagination__current {
                border-color: #2563eb;
                background: #2563eb;
                color: #fff;
                font-weight: 700;
            }

            .numeric-pagination__ellipsis {
                border-color: transparent;
                background: transparent;
            }

            @media (max-width: 640px) {
                .numeric-pagination {
                    justify-content: center;
                }

                .numeric-pagination__summary {
                    width: 100%;
                    text-align: center;
                }
            }
        </style>
    @endonce

    <nav class="numeric-pagination" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        <p class="numeric-pagination__summary">
            {!! __('Showing') !!}
            @if ($paginator->firstItem())
                <strong>{{ $paginator->firstItem() }}</strong>
                {!! __('to') !!}
                <strong>{{ $paginator->lastItem() }}</strong>
            @else
                {{ $paginator->count() }}
            @endif
            {!! __('of') !!}
            <strong>{{ $paginator->total() }}</strong>
            {!! __('results') !!}
        </p>

        <div class="numeric-pagination__pages">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="numeric-pagination__ellipsis" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="numeric-pagination__current" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="numeric-pagination__link" href="{{ $url }}"
                                aria-label="{{ __('Go to page :page', ['page' => $page]) }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>
    </nav>
@endif
