@extends('layouts.admin')

@section('title', 'Report Cards')

@section('content')

    <style>
        .rc-page {
            --rc-primary: #2563eb;
            --rc-primary-dark: #1d4ed8;
            --rc-bg: #f5f7fb;
            --rc-surface: #ffffff;
            --rc-surface-muted: #f9fafb;
            --rc-surface-soft: #fbfcfe;
            --rc-surface-hover: #f8faff;
            --rc-text: #111827;
            --rc-text-secondary: #374151;
            --rc-muted: #6b7280;
            --rc-subtle: #64748b;
            --rc-border: #e5e7eb;
            --rc-border-strong: #dfe3eb;
            --rc-border-soft: #edf0f4;
            --rc-row-border: #f0f2f5;
            --rc-primary-soft: #eff6ff;
            --rc-primary-soft-text: #1d4ed8;
            --rc-success: #166534;
            --rc-success-soft: #f0fdf4;
            --rc-success-border: #bbf7d0;
            --rc-danger: #991b1b;
            --rc-danger-soft: #fef2f2;
            --rc-danger-border: #fecaca;
            --rc-green: #059669;
            --rc-red: #dc2626;
            --rc-blue-soft: #eff6ff;
            --rc-blue-text: #2563eb;
            --rc-green-soft: #ecfdf5;
            --rc-orange: #d97706;
            --rc-orange-soft: #fffbeb;
            --rc-purple: #7c3aed;
            --rc-purple-soft: #f5f3ff;
            --rc-draft: #92400e;
            --rc-draft-soft: #fef3c7;
            --rc-scheduled: #1d4ed8;
            --rc-scheduled-soft: #dbeafe;
            --rc-published: #047857;
            --rc-published-soft: #d1fae5;
            --rc-pending: #b45309;
            --rc-pending-soft: #fef3c7;
            --rc-radius: 14px;
            --rc-shadow: 0 4px 18px rgba(15, 23, 42, .035);
            --rc-shadow-hover: 0 8px 24px rgba(15, 23, 42, .06);
            --rc-focus-ring: rgba(37, 99, 235, .16);
            color-scheme: light;
        }

        .rc-page,
        .rc-page * {
            box-sizing: border-box;
        }

        .rc-page {
            width: 100%;
            min-width: 0;
            padding: 28px;
            background: var(--rc-bg);
            color: var(--rc-text);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            transition: background-color .2s ease, color .2s ease;
        }

        .rc-page :focus-visible {
            outline: 3px solid var(--rc-primary);
            outline-offset: 2px;
        }

        /* PAGE HEADER */

        .rc-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 25px;
        }

        .rc-heading {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .rc-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 51px;
            height: 51px;
            color: var(--rc-primary-soft-text);
            background: var(--rc-primary-soft);
            border-radius: 14px;
            font-size: 25px;
        }

        .rc-heading h1 {
            margin: 0 0 7px;
            font-size: clamp(22px, 2vw, 29px);
            font-weight: 750;
            letter-spacing: -.7px;
        }

        .rc-heading p {
            margin: 0;
            color: var(--rc-muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .rc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 11px 17px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: background .2s, border-color .2s, transform .2s;
        }

        .rc-btn:hover {
            transform: translateY(-1px);
        }

        .rc-page .rc-btn-primary {
            color: #fff;
            background: var(--rc-primary);
            box-shadow: 0 4px 10px rgba(37, 99, 235, .16);
        }

        .rc-page .rc-btn-primary:hover {
            color: #fff;
            background: var(--rc-primary-dark);
        }

        .rc-btn .material-icons {
            font-size: 18px;
        }

        /* ALERTS */

        .rc-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
        }

        .rc-alert-success {
            color: var(--rc-success);
            background: var(--rc-success-soft);
            border-color: var(--rc-success-border);
        }

        .rc-alert-danger {
            color: var(--rc-danger);
            background: var(--rc-danger-soft);
            border-color: var(--rc-danger-border);
        }

        .rc-alert .material-icons {
            flex-shrink: 0;
            font-size: 19px;
        }

        /* SUMMARY CARDS */

        .rc-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .rc-stat-card {
            min-width: 0;
            padding: 21px;
            background: var(--rc-surface);
            border: 1px solid var(--rc-border);
            border-radius: var(--rc-radius);
            box-shadow: var(--rc-shadow);
            transition: transform .2s, box-shadow .2s, background-color .2s ease, border-color .2s ease;
        }

        .rc-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--rc-shadow-hover);
        }

        .rc-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }

        .rc-stat-label {
            color: var(--rc-muted);
            font-size: 12px;
            font-weight: 600;
            line-height: 1.6;
        }

        .rc-stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 41px;
            height: 41px;
            border-radius: 12px;
            font-size: 21px;
        }

        .rc-blue {
            color: var(--rc-blue-text);
            background: var(--rc-blue-soft);
        }

        .rc-green {
            color: var(--rc-green);
            background: var(--rc-green-soft);
        }

        .rc-orange {
            color: var(--rc-orange);
            background: var(--rc-orange-soft);
        }

        .rc-purple {
            color: var(--rc-purple);
            background: var(--rc-purple-soft);
        }

        .rc-stat-value {
            margin: 0;
            color: var(--rc-text);
            font-size: clamp(24px, 2.3vw, 31px);
            font-weight: 750;
            letter-spacing: -.8px;
            overflow-wrap: anywhere;
        }

        .rc-stat-note {
            display: block;
            margin-top: 8px;
            color: var(--rc-subtle);
            font-size: 11px;
            line-height: 1.5;
        }

        /* PANELS */

        .rc-panel {
            margin-bottom: 24px;
            overflow: hidden;
            background: var(--rc-surface);
            border: 1px solid var(--rc-border);
            border-radius: var(--rc-radius);
            box-shadow: var(--rc-shadow);
            transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .rc-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 19px 22px;
            border-bottom: 1px solid var(--rc-border-soft);
        }

        .rc-panel-header h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 750;
        }

        .rc-panel-header p {
            margin: 5px 0 0;
            color: var(--rc-muted);
            font-size: 12px;
            line-height: 1.6;
        }

        /* FILTERS */

        .rc-filter-form {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            align-items: end;
            gap: 17px;
            padding: 22px;
        }

        .rc-filter-group {
            min-width: 0;
        }

        .rc-filter-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--rc-text-secondary);
            font-size: 12px;
            font-weight: 700;
        }

        .rc-page .rc-input {
            display: block;
            width: 100%;
            min-width: 0;
            height: 44px;
            padding: 0 12px;
            color: var(--rc-text-secondary);
            background: var(--rc-surface);
            border: 1px solid var(--rc-border-strong);
            border-radius: 8px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            transition: border-color .2s, box-shadow .2s;
        }

        .rc-page .rc-input:focus {
            border-color: var(--rc-primary);
            box-shadow: 0 0 0 3px var(--rc-focus-ring);
        }

        .rc-filter-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            grid-column: 1 / -1;
            padding-top: 3px;
        }

        .rc-filter-submit,
        .rc-page .rc-filter-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 41px;
            padding: 10px 16px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s;
        }

        .rc-filter-submit {
            color: #fff;
            background: var(--rc-primary-dark);
            border: 1px solid var(--rc-primary-dark);
        }

        .rc-filter-submit:hover {
            background: var(--rc-primary);
        }

        .rc-filter-reset {
            color: var(--rc-text-secondary);
            background: var(--rc-surface);
            border: 1px solid var(--rc-border-strong);
        }

        .rc-page .rc-filter-reset:hover {
            background: var(--rc-surface-muted);
        }

        .rc-filter-actions .material-icons {
            font-size: 17px;
        }

        .rc-publication-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            padding: 22px;
        }

        .rc-publication-form {
            display: grid;
            gap: 14px;
            padding: 18px;
            border: 1px solid var(--rc-border);
            border-radius: 10px;
            background: var(--rc-surface-soft);
            transition: background-color .2s ease, border-color .2s ease;
        }

        .rc-publication-form h3 {
            margin: 0;
            font-size: 14px;
        }

        .rc-publication-form p {
            margin: -7px 0 0;
            color: var(--rc-muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .rc-publication-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .rc-publication-fields label {
            display: block;
            margin-bottom: 6px;
            color: var(--rc-text-secondary);
            font-size: 11px;
            font-weight: 700;
        }

        .rc-status-draft {
            color: var(--rc-draft);
            background: var(--rc-draft-soft);
        }

        .rc-status-scheduled {
            color: var(--rc-scheduled);
            background: var(--rc-scheduled-soft);
        }

        .rc-schedule-details summary {
            color: var(--rc-primary-soft-text);
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
        }

        .rc-individual-publication-form {
            display: grid;
            gap: 7px;
            min-width: 190px;
            margin-top: 8px;
            padding: 10px;
            background: var(--rc-surface-soft);
            border: 1px solid var(--rc-border);
            border-radius: 8px;
            transition: background-color .2s ease, border-color .2s ease;
        }

        .rc-individual-publication-form label {
            color: var(--rc-text-secondary);
            font-size: 10px;
            font-weight: 700;
        }

        .rc-page .rc-individual-publication-form input {
            width: 100%;
            min-height: 36px;
            padding: 7px 8px;
            color: var(--rc-text-secondary);
            background: var(--rc-surface);
            border: 1px solid var(--rc-border-strong);
            border-radius: 6px;
            font: inherit;
            font-size: 11px;
        }

        .rc-individual-publication-form button {
            color: #fff;
            background: var(--rc-primary);
            border: 0;
            border-radius: 6px;
            padding: 8px;
            font: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        /* TABLE */

        .rc-table-panel {
            overflow: hidden;
            background: var(--rc-surface);
            border: 1px solid var(--rc-border);
            border-radius: var(--rc-radius);
            box-shadow: var(--rc-shadow);
            transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .rc-table-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 20px 22px;
            border-bottom: 1px solid var(--rc-border-soft);
        }

        .rc-table-heading h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 750;
        }

        .rc-table-heading p {
            margin: 5px 0 0;
            color: var(--rc-muted);
            font-size: 12px;
        }

        .rc-total-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 11px;
            color: var(--rc-primary-soft-text);
            background: var(--rc-primary-soft);
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
        }

        .rc-total-badge .material-icons {
            font-size: 16px;
        }

        .rc-table-wrap {
            width: 100%;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .rc-table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
            text-align: left;
        }

        .rc-page .rc-table th {
            padding: 15px 17px;
            color: var(--rc-muted);
            background: var(--rc-surface-muted);
            border-bottom: 1px solid var(--rc-border);
            font-size: 10px;
            font-weight: 750;
            letter-spacing: .5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .rc-page .rc-table td {
            padding: 17px;
            color: var(--rc-text-secondary);
            border-bottom: 1px solid var(--rc-row-border);
            font-size: 12px;
            vertical-align: middle;
        }

        .rc-table tbody tr {
            transition: background .15s;
        }

        .rc-table tbody tr:hover {
            background: var(--rc-surface-hover);
        }

        .rc-table tbody tr:last-child td {
            border-bottom: none;
        }

        .rc-student {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 170px;
        }

        .rc-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 38px;
            height: 38px;
            color: var(--rc-primary-soft-text);
            background: var(--rc-primary-soft);
            border-radius: 11px;
            font-size: 15px;
            font-weight: 750;
            text-transform: uppercase;
        }

        .rc-student-name {
            display: block;
            max-width: 190px;
            color: var(--rc-text);
            font-size: 12px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .rc-subtext {
            display: block;
            margin-top: 4px;
            color: var(--rc-subtle);
            font-size: 11px;
            line-height: 1.5;
        }

        .rc-term-badge {
            display: inline-flex;
            padding: 6px 9px;
            color: var(--rc-primary-soft-text);
            background: var(--rc-primary-soft);
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .rc-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .rc-status::before {
            width: 6px;
            height: 6px;
            content: "";
            background: currentColor;
            border-radius: 50%;
        }

        .rc-status-published {
            color: var(--rc-published);
            background: var(--rc-published-soft);
        }

        .rc-status-pending {
            color: var(--rc-pending);
            background: var(--rc-pending-soft);
        }

        /* ACTIONS */

        .rc-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }

        .rc-action {
            padding: 0;
            background: none;
            border: none;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .rc-page .rc-action-view {
            color: var(--rc-primary-soft-text);
        }

        .rc-page .rc-action-edit {
            color: var(--rc-green);
        }

        .rc-page .rc-action-delete {
            color: var(--rc-red);
        }

        .rc-action:hover {
            text-decoration: underline;
        }

        .rc-delete-form {
            display: inline-flex;
            margin: 0;
        }

        /* EMPTY STATE */

        .rc-empty {
            padding: 48px 20px !important;
            text-align: center;
        }

        .rc-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 15px;
            color: var(--rc-muted);
            background: var(--rc-surface-muted);
            border-radius: 16px;
        }

        .rc-empty-icon .material-icons {
            font-size: 27px;
        }

        .rc-empty strong {
            display: block;
            margin-bottom: 8px;
            color: var(--rc-text);
            font-size: 14px;
        }

        .rc-empty p {
            margin: 0 0 18px;
            color: var(--rc-muted);
            font-size: 12px;
            line-height: 1.7;
        }

        /* PAGINATION */

        .rc-pagination {
            padding: 18px 22px;
            border-top: 1px solid var(--rc-border-soft);
            overflow-x: auto;
        }

        .rc-page .rc-pagination .numeric-pagination__summary {
            color: var(--rc-muted);
        }

        .rc-page .rc-pagination .numeric-pagination__link,
        .rc-page .rc-pagination .numeric-pagination__current,
        .rc-page .rc-pagination .numeric-pagination__ellipsis {
            border-color: var(--rc-border-strong);
            background: var(--rc-surface);
            color: var(--rc-text-secondary);
        }

        .rc-page .rc-pagination .numeric-pagination__link:hover {
            border-color: var(--rc-primary);
            background: var(--rc-surface-hover);
            color: var(--rc-primary-soft-text);
        }

        .rc-page .rc-pagination .numeric-pagination__current {
            border-color: var(--rc-primary);
            background: var(--rc-primary);
            color: #fff;
        }

        .rc-page .rc-pagination .numeric-pagination__ellipsis {
            border-color: transparent;
            background: transparent;
        }

        .rc-pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .rc-pagination svg {
            width: 17px;
            height: 17px;
        }

        .rc-pagination p {
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 1200px) {
            .rc-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .rc-filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .rc-page {
                padding: 20px 14px;
            }

            .rc-header {
                align-items: stretch;
                flex-direction: column;
            }

            .rc-header>.rc-btn {
                width: 100%;
            }

            .rc-heading {
                gap: 11px;
            }

            .rc-heading-icon {
                width: 44px;
                height: 44px;
                font-size: 22px;
            }

            .rc-heading h1 {
                font-size: 23px;
            }

            .rc-stat-card {
                padding: 17px;
            }

            .rc-panel-header,
            .rc-table-heading {
                padding: 17px;
            }

            .rc-filter-form {
                padding: 17px;
                gap: 14px;
            }

            .rc-publication-grid {
                grid-template-columns: 1fr;
                padding: 17px;
            }

            .rc-pagination {
                padding: 15px;
            }
        }

        @media (max-width: 480px) {
            .rc-stats {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .rc-stat-card {
                padding: 18px;
            }

            .rc-stat-top {
                margin-bottom: 11px;
            }

            .rc-stat-value {
                font-size: 26px;
            }

            .rc-filter-form {
                grid-template-columns: 1fr;
            }

            .rc-publication-fields {
                grid-template-columns: 1fr;
            }

            .rc-filter-actions {
                grid-column: auto;
            }

            .rc-filter-actions>* {
                flex: 1;
            }

            .rc-total-badge {
                width: fit-content;
            }
        }
    </style>

    <main class="rc-page">

        {{-- PAGE HEADER --}}
        <header class="rc-header">
            <div class="rc-heading">
                <div class="rc-heading-icon">
                    <span class="material-icons">auto_stories</span>
                </div>

                <div>
                    <h1>Report Cards</h1>
                    <p>Manage student academic reports, publication status, and results.</p>
                </div>
            </div>

            <a href="{{ route('admin.report-cards.create') }}" class="rc-btn rc-btn-primary">
                <span class="material-icons">add</span>
                Generate Report Card
            </a>
        </header>

        {{-- FLASH MESSAGES --}}
        @if (session('success'))
            <div class="rc-alert rc-alert-success" role="status">
                <span class="material-icons">check_circle</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="rc-alert rc-alert-danger" role="alert">
                <span class="material-icons">error</span>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="rc-alert rc-alert-danger" role="alert">
                <span class="material-icons">error</span>
                <div>
                    <strong>Please correct the following:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- SUMMARY CARDS --}}
        @php
            $totalReportCards = $reportCards->total();
        @endphp

        <section class="rc-stats">

            <article class="rc-stat-card">
                <div class="rc-stat-top">
                    <span class="rc-stat-label">Total Report Cards</span>
                    <div class="rc-stat-icon rc-blue">
                        <span class="material-icons">description</span>
                    </div>
                </div>

                <h2 class="rc-stat-value">
                    {{ number_format($totalReportCards) }}
                </h2>

                <span class="rc-stat-note">Matching current filters</span>
            </article>

            <article class="rc-stat-card">
                <div class="rc-stat-top">
                    <span class="rc-stat-label">Published Reports</span>
                    <div class="rc-stat-icon rc-green">
                        <span class="material-icons">task_alt</span>
                    </div>
                </div>

                <h2 class="rc-stat-value">
                    {{ number_format($publishedReportCards) }}
                </h2>

                <span class="rc-stat-note">Available to parents</span>
            </article>

            <article class="rc-stat-card">
                <div class="rc-stat-top">
                    <span class="rc-stat-label">Draft / Scheduled</span>
                    <div class="rc-stat-icon rc-orange">
                        <span class="material-icons">pending_actions</span>
                    </div>
                </div>

                <h2 class="rc-stat-value">
                    {{ number_format($pendingReportCards) }}
                </h2>

                <span class="rc-stat-note">Not yet available to students and families</span>
            </article>

            <article class="rc-stat-card">
                <div class="rc-stat-top">
                    <span class="rc-stat-label">Classes Represented</span>
                    <div class="rc-stat-icon rc-purple">
                        <span class="material-icons">school</span>
                    </div>
                </div>

                <h2 class="rc-stat-value">
                    {{ number_format($classesWithReports) }}
                </h2>

                <span class="rc-stat-note">Classes with report cards</span>
            </article>

        </section>

        {{-- FILTER PANEL --}}
        <section class="rc-panel">

            <div class="rc-panel-header">
                <div>
                    <h2>Filter Report Cards</h2>
                    <p>Find reports by class, academic year, term, or publication status.</p>
                </div>
            </div>

            <form action="{{ route('admin.report-cards.index') }}" method="GET" class="rc-filter-form">

                {{-- CLASS --}}
                <div class="rc-filter-group">
                    <label for="school_class_id">School Class</label>

                    <select name="school_class_id" id="school_class_id" class="rc-input">
                        <option value="">All Classes</option>

                        @foreach ($schoolClasses as $schoolClass)
                            <option value="{{ $schoolClass->id }}" @selected(request('school_class_id') == $schoolClass->id)>
                                {{ $schoolClass->class_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- ACADEMIC YEAR --}}
                <div class="rc-filter-group">
                    <label for="academic_year_id">Academic Year</label>

                    <select name="academic_year_id" id="academic_year_id" class="rc-input">
                        @if ($activeAcademicYear)
                            <option value="{{ $activeAcademicYear->id }}" selected>
                                {{ $activeAcademicYear->name ?? ($activeAcademicYear->academic_year ?? 'Academic Year #' . $activeAcademicYear->id) }}
                            </option>
                        @else
                            <option value="">No active academic year</option>
                        @endif
                    </select>
                </div>

                {{-- TERM --}}
                <div class="rc-filter-group">
                    <label for="term">Academic Term</label>

                    <select name="term" id="term" class="rc-input">
                        <option value="">All Terms</option>

                        <option value="first" @selected(request('term') === 'first')>
                            First Term
                        </option>

                        <option value="second" @selected(request('term') === 'second')>
                            Second Term
                        </option>

                        <option value="third" @selected(request('term') === 'third')>
                            Third Term
                        </option>
                    </select>
                </div>

                {{-- PUBLICATION STATUS --}}
                <div class="rc-filter-group">
                    <label for="publication">Publication Status</label>

                    <select name="publication" id="publication" class="rc-input">
                        <option value="">All Statuses</option>

                        <option value="draft" @selected(request('publication') === 'draft')>
                            Draft
                        </option>

                        <option value="scheduled" @selected(request('publication') === 'scheduled')>
                            Scheduled
                        </option>

                        <option value="published" @selected(request('publication') === 'published')>
                            Published
                        </option>
                    </select>
                </div>

                {{-- FILTER ACTIONS --}}
                <div class="rc-filter-actions">

                    <button type="submit" class="rc-filter-submit">
                        <span class="material-icons">filter_alt</span>
                        Apply Filters
                    </button>

                    <a href="{{ route('admin.report-cards.index') }}" class="rc-filter-reset">
                        <span class="material-icons">restart_alt</span>
                        Reset Filters
                    </a>

                </div>

            </form>
        </section>

        {{-- BULK PUBLICATION --}}
        <section class="rc-panel">
            <div class="rc-panel-header">
                <div>
                    <h2>Schedule Report Card Publishing</h2>
                    <p>Choose a date. Reports become visible automatically on that date.</p>
                </div>
            </div>

            @if ($activeAcademicYear)
                <div class="rc-publication-grid">
                <form action="{{ route('admin.report-cards.publication.bulk') }}" method="POST"
                    class="rc-publication-form">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="scope" value="class">
                    <h3>Publish by class</h3>
                    <p>Applies to draft and scheduled reports for the selected class, academic year, and term. Already
                        published reports are left unchanged.</p>

                    <div class="rc-publication-fields">
                        <div>
                            <label for="class_publish_year">Academic year</label>
                            <select class="rc-input" id="class_publish_year" name="academic_year_id" required>
                                <option value="{{ $activeAcademicYear->id }}" selected>
                                    {{ $activeAcademicYear->name ?? ($activeAcademicYear->academic_year ?? 'Academic Year #' . $activeAcademicYear->id) }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="class_publish_term">Term</label>
                            <select class="rc-input" id="class_publish_term" name="term" required>
                                <option value="">Select term</option>
                                @foreach (\App\Enums\Term::cases() as $termOption)
                                    <option value="{{ $termOption->value }}" @selected(old('scope') === 'class' && old('term') === $termOption->value)>
                                        {{ $termOption->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="class_publish_class">Class</label>
                            <select class="rc-input" id="class_publish_class" name="school_class_id" required>
                                <option value="">Select class</option>
                                @foreach ($schoolClasses as $schoolClass)
                                    <option value="{{ $schoolClass->id }}" @selected(old('scope') === 'class' && (string) old('school_class_id') === (string) $schoolClass->id)>
                                        {{ $schoolClass->class_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="class_publish_date">Publish date</label>
                            <input class="rc-input" type="date" id="class_publish_date" name="published_at"
                                value="{{ old('scope') === 'class' ? old('published_at', today()->format('Y-m-d')) : today()->format('Y-m-d') }}"
                                min="{{ today()->format('Y-m-d') }}" required>
                        </div>
                    </div>

                    <button class="rc-filter-submit" type="submit">Schedule class reports</button>
                </form>

                <form action="{{ route('admin.report-cards.publication.bulk') }}" method="POST"
                    class="rc-publication-form">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="scope" value="general">
                    <h3>General publishing</h3>
                    <p>Applies to draft and scheduled reports across all classes for the selected academic year and term.
                    </p>

                    <div class="rc-publication-fields">
                        <div>
                            <label for="general_publish_year">Academic year</label>
                            <select class="rc-input" id="general_publish_year" name="academic_year_id" required>
                                <option value="{{ $activeAcademicYear->id }}" selected>
                                    {{ $activeAcademicYear->name ?? ($activeAcademicYear->academic_year ?? 'Academic Year #' . $activeAcademicYear->id) }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="general_publish_term">Term</label>
                            <select class="rc-input" id="general_publish_term" name="term" required>
                                <option value="">Select term</option>
                                @foreach (\App\Enums\Term::cases() as $termOption)
                                    <option value="{{ $termOption->value }}" @selected(old('scope') === 'general' && old('term') === $termOption->value)>
                                        {{ $termOption->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="general_publish_date">Publish date</label>
                            <input class="rc-input" type="date" id="general_publish_date" name="published_at"
                                value="{{ old('scope') === 'general' ? old('published_at', today()->format('Y-m-d')) : today()->format('Y-m-d') }}"
                                min="{{ today()->format('Y-m-d') }}" required>
                        </div>
                    </div>

                    <button class="rc-filter-submit" type="submit">Schedule all reports</button>
                </form>
                </div>
            @else
                <div class="rc-alert rc-alert-danger" role="alert">
                    <span class="material-icons">error</span>
                    <div>No single academic year is active today. Report card publishing is unavailable until an administrator sets one active year.</div>
                </div>
            @endif
        </section>

        {{-- REPORT CARDS TABLE --}}
        <section class="rc-table-panel">

            <div class="rc-table-heading">
                <div>
                    <h2>Student Report Cards</h2>
                    <p>View academic records and manage report card publication.</p>
                </div>

                <span class="rc-total-badge">
                    <span class="material-icons">list_alt</span>
                    {{ number_format($reportCards->total()) }} Records
                </span>
            </div>

            <div class="rc-table-wrap">

                <table class="rc-table">

                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Term</th>
                            <th>Academic Year</th>
                            <th>Generated On</th>
                            <th>Publication Status</th>
                            <th>Generated By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($reportCards as $reportCard)

                            @php
                                $termValue =
                                    $reportCard->term instanceof \BackedEnum
                                        ? $reportCard->term->value
                                        : $reportCard->term;

                                // Handles both "first" and "first_term" style values.
                                $termLabel = match ($termValue) {
                                    'first', 'first_term' => 'First Term',
                                    'second', 'second_term' => 'Second Term',
                                    'third', 'third_term' => 'Third Term',
                                    default => ucwords(str_replace('_', ' ', (string) $termValue)),
                                };

                                $studentName = $reportCard->student
                                    ? trim(
                                        ($reportCard->student->first_name ?? '') .
                                            ' ' .
                                            ($reportCard->student->last_name ?? ''),
                                    )
                                    : '';

                                $studentName = $studentName ?: 'Student #' . $reportCard->student_id;

                                $className =
                                    $reportCard->schoolClass?->class_name ??
                                    ($reportCard->schoolClass?->name ?? 'Class not found');

                                $academicYear = $reportCard->academicYear
                                    ? $reportCard->academicYear->name ??
                                        ($reportCard->academicYear->academic_year ??
                                            'Academic Year #' . $reportCard->academic_year_id)
                                    : 'Not specified';

                                $teacherName = $reportCard->teacher
                                    ? trim(
                                        ($reportCard->teacher->first_name ?? '') .
                                            ' ' .
                                            ($reportCard->teacher->last_name ?? ''),
                                    )
                                    : '';

                                $teacherName = $teacherName ?: 'Not specified';

                                $publicationStatus = $reportCard->publicationStatus();

                                $studentInitials = collect(explode(' ', $studentName))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn($part) => mb_substr($part, 0, 1))
                                    ->implode('');
                            @endphp

                            <tr>

                                {{-- STUDENT --}}
                                <td>
                                    <div class="rc-student">

                                        <div class="rc-avatar">
                                            {{ $studentInitials ?: 'S' }}
                                        </div>

                                        <div>
                                            <span class="rc-student-name">
                                                {{ $studentName }}
                                            </span>

                                            <span class="rc-subtext">
                                                Student ID: {{ $reportCard->student_id }}
                                            </span>
                                        </div>

                                    </div>
                                </td>

                                {{-- CLASS --}}
                                <td>
                                    <span class="rc-student-name">
                                        {{ $className }}
                                    </span>
                                </td>

                                {{-- TERM --}}
                                <td>
                                    <span class="rc-term-badge">
                                        {{ $termLabel }}
                                    </span>
                                </td>

                                {{-- ACADEMIC YEAR --}}
                                <td>
                                    <span>{{ $academicYear }}</span>
                                </td>

                                {{-- GENERATED DATE --}}
                                <td>
                                    @if ($reportCard->created_at)
                                        <span class="rc-student-name">
                                            {{ $reportCard->created_at->format('d M Y') }}
                                        </span>

                                        <span class="rc-subtext">
                                            {{ $reportCard->created_at->format('h:i A') }}
                                        </span>
                                    @else
                                        <span class="rc-subtext">Not available</span>
                                    @endif
                                </td>

                                {{-- PUBLICATION STATUS --}}
                                <td>
                                    @if ($publicationStatus === 'published')
                                        <span class="rc-status rc-status-published">
                                            Published
                                        </span>
                                        <span class="rc-subtext">
                                            {{ $reportCard->published_at?->format('d M Y') }}
                                        </span>
                                    @elseif ($publicationStatus === 'scheduled')
                                        <span class="rc-status rc-status-scheduled">
                                            Scheduled
                                        </span>
                                        <span class="rc-subtext">
                                            On {{ $reportCard->published_at?->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="rc-status rc-status-draft">
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                {{-- TEACHER --}}
                                <td>
                                    <span class="rc-student-name">
                                        {{ $teacherName }}
                                    </span>
                                </td>

                                {{-- ACTIONS --}}
                                <td>
                                    <div class="rc-actions">

                                        <a href="{{ route('admin.report-cards.show', $reportCard) }}"
                                            class="rc-action rc-action-view">
                                            View
                                        </a>

                                        <a href="{{ route('admin.report-cards.edit', $reportCard) }}"
                                            class="rc-action rc-action-edit">
                                            Edit
                                        </a>

                                        <details class="rc-schedule-details">
                                            <summary>Set publish date</summary>
                                            <form
                                                action="{{ route('admin.report-cards.publication.update', $reportCard) }}"
                                                method="POST" class="rc-individual-publication-form">
                                                @csrf
                                                @method('PATCH')
                                                <label for="publish-date-{{ $reportCard->id }}">Publish date</label>
                                                <input type="date" id="publish-date-{{ $reportCard->id }}"
                                                    name="published_at"
                                                    value="{{ $reportCard->published_at?->format('Y-m-d') ?? today()->format('Y-m-d') }}"
                                                    required>
                                                <button type="submit">Save date</button>
                                            </form>
                                        </details>

                                        <form action="{{ route('admin.report-cards.destroy', $reportCard) }}"
                                            method="POST" class="rc-delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this report card?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="rc-action rc-action-delete">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="rc-empty">

                                    <div class="rc-empty-icon">
                                        <span class="material-icons">auto_stories</span>
                                    </div>

                                    <strong>No report cards found</strong>

                                    <p>
                                        No report cards match your current selection,
                                        or no report cards have been generated yet.
                                    </p>

                                    <a href="{{ route('admin.report-cards.create') }}" class="rc-btn rc-btn-primary">
                                        <span class="material-icons">add</span>
                                        Generate Report Card
                                    </a>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if ($reportCards->hasPages())
                <div class="rc-pagination">
                    {{ $reportCards->withQueryString()->links() }}
                </div>
            @endif

        </section>

    </main>

@endsection
