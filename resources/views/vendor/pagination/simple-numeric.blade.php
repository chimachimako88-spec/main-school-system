@if ($paginator->hasPages())
    @once
        <style>
            .numeric-pagination {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 4px;
            }

            .numeric-pagination__link,
            .numeric-pagination__current {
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
        </style>
    @endonce

    <nav class="numeric-pagination" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        @if ($paginator->onFirstPage())
            <span class="numeric-pagination__current" aria-current="page">{{ $paginator->currentPage() }}</span>
        @else
            <a class="numeric-pagination__link" href="{{ $paginator->previousPageUrl() }}"
                aria-label="{{ __('Go to page :page', ['page' => $paginator->currentPage() - 1]) }}">
                {{ $paginator->currentPage() - 1 }}
            </a>
            <span class="numeric-pagination__current" aria-current="page">{{ $paginator->currentPage() }}</span>
        @endif

        @if ($paginator->hasMorePages())
            <a class="numeric-pagination__link" href="{{ $paginator->nextPageUrl() }}"
                aria-label="{{ __('Go to page :page', ['page' => $paginator->currentPage() + 1]) }}">
                {{ $paginator->currentPage() + 1 }}
            </a>
        @endif
    </nav>
@endif
