@php
    $routeAction = request()->route()?->getActionMethod();
    $paginatedActions = [
        'index',
        'classes',
        'subjects',
        'assignments',
        'attendances',
        'students',
        'subjectResults',
        'assignmentsIndex',
        'subjectResultsIndex',
        'reportCardsIndex',
        'invoicesIndex',
        'paymentsIndex',
        'results',
        'invoices',
        'payments',
        'reportCards',
        'exams',
        'announcements',
        'timetable',
    ];
@endphp

@if (in_array($routeAction, $paginatedActions, true))
    <div class="index-view-toggle" style="position: fixed; right: 24px; bottom: 24px; z-index: 1000;">
        <a href="{{ request()->fullUrlWithQuery([
            'per_page' => request('per_page') === 'all' ? null : 'all',
            'page' => null,
        ]) }}"
            style="display: inline-block; padding: 10px 16px; border-radius: 8px; background: #1d4ed8; color: #fff; font-weight: 600; text-decoration: none; box-shadow: 0 4px 12px rgba(15, 23, 42, .2);">
            {{ request('per_page') === 'all' ? 'Show paginated results' : 'View all records' }}
        </a>
    </div>
@endif
