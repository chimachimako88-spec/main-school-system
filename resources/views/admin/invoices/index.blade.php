@extends('layouts.admin')

@section('title', 'Invoices')

@section('content')

    @php
        use Illuminate\Support\Str;
        use Illuminate\Support\Carbon;
        use Illuminate\Support\Facades\Route;

        $canBulkDelete = request()->routeIs('admin.invoices.index')
            && Route::has('admin.bulk-delete');

        // Number of columns in the table (used by the bulk toolbar and the empty state).
        $columnCount = $canBulkDelete ? 11 : 10;

        // Keep search and filters in the pagination links.
        $invoices->appends(request()->query());

        /*
        |--------------------------------------------------------------------------
        | Invoice amounts
        |--------------------------------------------------------------------------
        | Reads the real database columns, so a missing column can never break the page.
        | Total   : total, total_amount, amount or subtotal (first one that exists)
        | Paid    : amount_paid, paid_amount or paid (partial payments received)
        | Balance : total minus paid, never below zero
        */

        $attributeValue = function ($model, array $keys) {
            $attributes = $model->getAttributes();

            foreach ($keys as $key) {
                if (array_key_exists($key, $attributes) && $attributes[$key] !== null) {
                    return (float) $attributes[$key];
                }
            }

            return 0.0;
        };

        $invoiceTotal = fn($invoice) => $attributeValue($invoice, ['total', 'total_amount', 'amount', 'subtotal']);
        $invoicePaid = fn($invoice) => $attributeValue($invoice, ['amount_paid', 'paid_amount', 'paid']);
        $invoiceBalance = fn($invoice) => max(0, $invoiceTotal($invoice) - $invoicePaid($invoice));

        /*
        |--------------------------------------------------------------------------
        | Summary cards: Billed, Collected, Outstanding
        |--------------------------------------------------------------------------
        | Preferred: the controller passes $invoiceTotals (billed, collected,
        | outstanding) calculated across ALL invoices that match the filters.
        | Fallback: the totals of the invoices shown on this page.
        */

        $pageInvoices = $invoices->getCollection();

        $pageBilled = $pageInvoices->sum(fn($invoice) => $invoiceTotal($invoice));
        $pageCollected = $pageInvoices->sum(fn($invoice) => $invoicePaid($invoice));
        $pageOutstanding = $pageInvoices->sum(fn($invoice) => $invoiceBalance($invoice));

        $invoiceTotals = $invoiceTotals ?? null;

        $hasOverallTotals =
            is_array($invoiceTotals) &&
            isset($invoiceTotals['billed'], $invoiceTotals['collected'], $invoiceTotals['outstanding']);

        $cardBilled = $hasOverallTotals ? (float) $invoiceTotals['billed'] : $pageBilled;
        $cardCollected = $hasOverallTotals ? (float) $invoiceTotals['collected'] : $pageCollected;
        $cardOutstanding = $hasOverallTotals ? (float) $invoiceTotals['outstanding'] : $pageOutstanding;

        $cardScope = $hasOverallTotals ? 'across all matching invoices' : 'on this page';

        $hasActiveFilters =
            filled(request('search')) ||
            filled(request('student_id')) ||
            filled(request('academic_year_id')) ||
            filled(request('term')) ||
            filled(request('status')) ||
            request()->boolean('overdue');

        /*
        |--------------------------------------------------------------------------
        | Helpers
        |--------------------------------------------------------------------------
        */

        // Readable text for an enum, a plain string or an empty value.
        $enumLabel = function ($value, $fallback = '—') {
            if ($value instanceof \BackedEnum) {
                return method_exists($value, 'label') ? $value->label() : Str::headline((string) $value->value);
            }

            if ($value instanceof \UnitEnum) {
                return Str::headline($value->name);
            }

            return filled($value) ? (string) $value : $fallback;
        };

        $enumValue = fn($value) => $value instanceof \BackedEnum
            ? (string) $value->value
            : ($value instanceof \UnitEnum
                ? $value->name
                : (string) $value);

        // Term filter options: use the controller's list when given, otherwise the standard three terms.
        $termOptions = isset($terms)
            ? collect($terms)->map(fn($term) => ['value' => $enumValue($term), 'label' => $enumLabel($term)])
            : collect(['First Term', 'Second Term', 'Third Term'])->map(
                fn($term) => ['value' => $term, 'label' => $term],
            );

        // Page numbers for the pager: first, last and the pages around the current one.
        $currentPage = $invoices->currentPage();
        $lastPage = $invoices->lastPage();

        $pagerPages = collect([1, $lastPage])
            ->merge(range(max(1, $currentPage - 1), min($lastPage, $currentPage + 1)))
            ->unique()
            ->sort()
            ->values();
    @endphp

    <style>
        .invoices-page {
            width: 100%;
            min-height: 100vh;
            padding: 25px;
            background: #f5f7fb;
            color: #111827;
            font-family: 'Inter', Arial, sans-serif;
        }

        .invoices-page *,
        .invoices-page *::before,
        .invoices-page *::after {
            box-sizing: border-box;
        }

        .invoices-content {
            max-width: 1600px;
            margin: 0 auto;
        }

        .invoices-page svg.icon {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        /* ---------- Header ---------- */

        .invoices-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .page-eyebrow {
            display: block;
            margin-bottom: 8px;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

        .invoices-header h1 {
            margin: 0;
            color: #111827;
            font-size: 28px;
            font-weight: 750;
        }

        .invoices-header p {
            margin: 7px 0 0;
            color: #64748b;
            font-size: 13px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 650;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            color: #fff;
        }

        .btn-light {
            background: #fff;
            border-color: #e2e8f0;
            color: #475569;
        }

        .btn-light:hover {
            background: #f1f5f9;
        }

        .btn-danger {
            background: #dc2626;
            color: #fff;
        }

        .btn-danger:hover:not(:disabled) {
            background: #b91c1c;
        }

        .btn-danger:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .btn-icon {
            font-size: 19px;
            line-height: 1;
        }

        /* ---------- Statistics ---------- */

        .invoices-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 25px;
        }

        .stat-card {
            min-width: 0;
            padding: 20px;
            background: #fff;
            border: 1px solid #e5eaf1;
            border-radius: 11px;
            box-shadow: 0 2px 7px rgba(15, 23, 42, .025);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-label {
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
        }

        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 9px;
        }

        .stat-icon svg.icon {
            width: 18px;
            height: 18px;
        }

        .icon-blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .icon-purple {
            background: #f3e8ff;
            color: #9333ea;
        }

        .icon-green {
            background: #dcfce7;
            color: #16a34a;
        }

        .icon-amber {
            background: #fef3c7;
            color: #d97706;
        }

        .stat-card h2 {
            margin: 17px 0 5px;
            color: #111827;
            font-size: 24px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .stat-description {
            margin: 0;
            color: #94a3b8;
            font-size: 11px;
        }

        /* ---------- Alerts ---------- */

        .invoices-alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 8px;
            font-size: 13px;
        }

        .invoices-alert ul {
            margin: 8px 0 0 18px;
            padding: 0;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        /* ---------- Main panel ---------- */

        .invoices-panel {
            background: #fff;
            border: 1px solid #e5eaf1;
            border-radius: 12px;
            overflow: hidden;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 22px;
            border-bottom: 1px solid #edf0f5;
        }

        .panel-heading h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 750;
        }

        .panel-heading p {
            margin: 6px 0 0;
            color: #94a3b8;
            font-size: 12px;
        }

        .results-count {
            padding: 7px 11px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* ---------- Filters ---------- */

        .invoices-filters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 11px;
            padding: 20px;
            border-bottom: 1px solid #edf0f5;
        }

        .search-field {
            position: relative;
            flex: 1 1 230px;
        }

        .search-field input,
        .invoices-filters select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            outline: none;
            color: #334155;
            font-family: inherit;
            font-size: 12px;
        }

        .search-field input {
            padding-left: 36px;
            padding-right: 35px;
        }

        .search-field input:focus,
        .invoices-filters select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 12px;
            display: flex;
            color: #94a3b8;
            pointer-events: none;
        }

        .clear-search {
            position: absolute;
            right: 8px;
            top: 7px;
            width: 26px;
            height: 26px;
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
        }

        .clear-search[hidden] {
            display: none;
        }

        .invoices-filters select {
            flex: 1 1 135px;
            min-width: 120px;
        }

        .overdue-toggle {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #64748b;
            font-size: 11px;
            cursor: pointer;
        }

        .overdue-toggle input {
            accent-color: #2563eb;
        }

        .quick-filter-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 13px 20px;
            color: #94a3b8;
            font-size: 11px;
        }

        /* ---------- Bulk delete toolbar (inside the table header) ---------- */

        .bulk-toolbar-heading {
            padding: 13px 16px !important;
            background: #f8fafc;
        }

        .table-bulk-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            width: 100%;
        }

        .select-all-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #475569;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
            cursor: pointer;
        }

        .select-all-label input,
        .bulk-select-cell input {
            width: 17px;
            height: 17px;
            accent-color: #2563eb;
            cursor: pointer;
            vertical-align: middle;
        }

        .bulk-delete-invoices {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex: 1;
            flex-wrap: wrap;
            gap: 12px;
            margin: 0;
            padding: 0;
            background: transparent;
            border: 0;
        }

        .bulk-selection-text,
        .bulk-delete-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .bulk-selection-text {
            color: #475569;
            font-size: 12px;
            font-weight: 400;
        }

        .bulk-selection-text strong {
            color: #2563eb;
            font-size: 16px;
        }

        .selection-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 29px;
            height: 29px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 50%;
        }

        .bulk-select-heading,
        .bulk-select-cell {
            width: 56px;
            min-width: 56px;
            text-align: center !important;
        }

        .invoice-row.is-selected,
        .invoice-row.is-selected:hover {
            background: #eff6ff !important;
        }

        .invoice-row.is-selected td {
            border-bottom-color: #bfdbfe;
        }

        /* ---------- Table ---------- */

        .invoices-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .invoices-table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
        }

        .invoices-table thead {
            background: #f8fafc;
        }

        .invoices-table th {
            padding: 14px 13px;
            color: #64748b;
            font-size: 10px;
            font-weight: 750;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
            border-top: 1px solid #edf0f5;
            border-bottom: 1px solid #edf0f5;
        }

        .invoices-table td {
            padding: 15px 13px;
            color: #475569;
            font-size: 11px;
            border-bottom: 1px solid #edf0f5;
            vertical-align: middle;
        }

        .invoices-table tbody tr:hover {
            background: #fafcff;
        }

        .invoice-number {
            color: #2563eb;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .invoice-number:hover {
            color: #1d4ed8;
        }

        .student-details {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 160px;
        }

        .student-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 50%;
            font-size: 10px;
            font-weight: 750;
        }

        .student-text {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .student-name {
            color: #1e293b;
            font-size: 11px;
            font-weight: 650;
        }

        .student-id {
            color: #94a3b8;
            font-size: 10px;
        }

        .nowrap {
            white-space: nowrap;
        }

        .text-due {
            color: #dc2626;
            font-weight: 650;
        }

        .money-heading,
        .money-cell {
            text-align: right !important;
            white-space: nowrap;
        }

        .money-cell {
            font-weight: 650;
        }

        .money-cell.amount {
            color: #1e293b;
        }

        .money-cell.paid {
            color: #16a34a;
        }

        .money-cell.balance {
            color: #d97706;
        }

        .money-cell.due {
            color: #dc2626;
        }

        .center-heading,
        .center-cell {
            text-align: center !important;
        }

        /* ---------- Status ---------- */

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 650;
            white-space: nowrap;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            background: currentColor;
            border-radius: 50%;
        }

        .status-paid {
            background: #dcfce7;
            color: #15803d;
        }

        .status-pending {
            background: #fef3c7;
            color: #b45309;
        }

        .status-overdue {
            background: #fee2e2;
            color: #dc2626;
        }

        .status-partial {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-default {
            background: #f1f5f9;
            color: #64748b;
        }

        /* ---------- Row actions ---------- */

        .invoice-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .invoice-actions form {
            margin: 0;
        }

        .action-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            padding: 0;
            border: 1px solid transparent;
            border-radius: 6px;
            background: transparent;
            cursor: pointer;
            transition: .2s ease;
        }

        .action-button svg.icon {
            width: 15px;
            height: 15px;
        }

        .view-action {
            color: #2563eb;
            background: #eff6ff;
        }

        .edit-action {
            color: #d97706;
            background: #fffbeb;
        }

        .delete-action {
            color: #dc2626;
            background: #fef2f2;
        }

        .view-action:hover {
            background: #dbeafe;
        }

        .edit-action:hover {
            background: #fef3c7;
        }

        .delete-action:hover {
            background: #fee2e2;
        }

        /* ---------- Empty state ---------- */

        .invoices-empty {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            display: inline-flex;
            color: #94a3b8;
        }

        .empty-icon svg.icon {
            width: 38px;
            height: 38px;
        }

        .invoices-empty h3 {
            margin: 12px 0 5px;
            color: #334155;
            font-size: 16px;
        }

        .invoices-empty p {
            margin: 0 0 18px;
            color: #94a3b8;
            font-size: 12px;
        }

        /* ---------- Footer and pager ---------- */

        .invoices-table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 18px 20px;
        }

        .invoices-table-footer p {
            margin: 0;
            color: #64748b;
            font-size: 11px;
        }

        .invoices-table-footer strong {
            color: #1e293b;
        }

        .pager {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .pager a,
        .pager span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            background: #fff;
            color: #475569;
            font-size: 11px;
            font-weight: 650;
            text-decoration: none;
        }

        .pager a:hover {
            background: #f1f5f9;
        }

        .pager .is-current {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }

        .pager .is-disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .pager .is-gap {
            border-color: transparent;
            background: transparent;
            min-width: 20px;
            padding: 0;
        }

        /* ---------- Responsive ---------- */

        @media (max-width: 1100px) {
            .invoices-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .invoices-page {
                padding: 13px;
            }

            .invoices-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .invoices-header h1 {
                font-size: 23px;
            }

            .invoices-stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-card h2 {
                font-size: 19px;
            }

            .panel-heading {
                padding: 16px;
            }

            .invoices-filters {
                padding: 14px;
            }

            .search-field {
                flex-basis: 100%;
            }

            .invoices-filters select {
                flex-basis: 45%;
            }

            .table-bulk-toolbar,
            .bulk-delete-invoices {
                align-items: flex-start;
                flex-direction: column;
                width: 100%;
            }

            .bulk-delete-actions {
                width: 100%;
            }

            .bulk-delete-actions button {
                flex: 1;
            }

            .invoices-table-footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="invoices-page">
        <div class="invoices-content">

            {{-- HEADER --}}
            <header class="invoices-header">
                <div class="header-text">
                    <span class="page-eyebrow">FINANCE / INVOICE MANAGEMENT</span>
                    <h1>Invoices</h1>
                    <p>Create, manage and monitor student invoices.</p>
                </div>

                <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary">
                    <span class="btn-icon">+</span>
                    Create Invoice
                </a>
            </header>

            {{-- STATISTICS --}}
            <section class="invoices-stats">

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Invoices</span>
                        <span class="stat-icon icon-blue">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M7 3h10a2 2 0 0 1 2 2v16l-3-2-2 2-2-2-2 2-2-2-3 2V5a2 2 0 0 1 2-2Z" />
                                <path d="M9 8h6M9 12h6" />
                            </svg>
                        </span>
                    </div>
                    <h2>{{ number_format($invoices->total()) }}</h2>
                    <p class="stat-description">Invoices matching your filters</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Billed</span>
                        <span class="stat-icon icon-purple">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="6" width="18" height="12" rx="2" />
                                <circle cx="12" cy="12" r="2.5" />
                            </svg>
                        </span>
                    </div>
                    <h2>₦{{ number_format($cardBilled, 2) }}</h2>
                    <p class="stat-description">Total amount billed {{ $cardScope }}</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Collected</span>
                        <span class="stat-icon icon-green">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m5 12 4.5 4.5L19 7" />
                            </svg>
                        </span>
                    </div>
                    <h2>₦{{ number_format($cardCollected, 2) }}</h2>
                    <p class="stat-description">Payments collected {{ $cardScope }}</p>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Outstanding</span>
                        <span class="stat-icon icon-amber">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg>
                        </span>
                    </div>
                    <h2>₦{{ number_format($cardOutstanding, 2) }}</h2>
                    <p class="stat-description">Balance still unpaid {{ $cardScope }}</p>
                </article>

            </section>

            {{-- MESSAGES --}}
            @if (session('status'))
                <div class="invoices-alert alert-success" role="status">{{ session('status') }}</div>
            @endif

            @if (session('success'))
                <div class="invoices-alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="invoices-alert alert-danger" role="alert">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="invoices-alert alert-danger" role="alert">
                    <strong>Please check the following errors:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- INVOICE PANEL --}}
            <section class="invoices-panel">

                <div class="panel-heading">
                    <div>
                        <h2>All Invoices</h2>
                        <p>Search and filter invoices across all pages.</p>
                    </div>

                    <span class="results-count">
                        {{ number_format($invoices->total()) }}
                        {{ Str::plural('invoice', $invoices->total()) }}
                    </span>
                </div>

                {{-- FILTERS --}}
                <form action="{{ route('admin.invoices.index') }}" method="GET" class="invoices-filters"
                    id="invoicesFilters">

                    <div class="search-field">
                        <span class="search-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-3.5-3.5" />
                            </svg>
                        </span>

                        <input type="search" id="invoiceSearch" name="search" value="{{ request('search') }}"
                            placeholder="Search invoice number or student..." autocomplete="off"
                            aria-label="Search invoices">

                        <button type="button" id="clearInvoiceSearch" class="clear-search" aria-label="Clear search"
                            @if (blank(request('search'))) hidden @endif>&times;</button>
                    </div>

                    <select id="studentFilter" name="student_id" aria-label="Filter by student">
                        <option value="">All Students</option>

                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected((string) request('student_id') === (string) $student->id)>
                                {{ $student->first_name }} {{ $student->last_name }}
                                @if ($student->admission_no)
                                    — {{ $student->admission_no }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                    <select id="academicYearFilter" name="academic_year_id" aria-label="Filter by academic year">
                        <option value="">All Academic Years</option>

                        @foreach ($academicYears as $academicYear)
                            <option value="{{ $academicYear->id }}" @selected((string) request('academic_year_id') === (string) $academicYear->id)>
                                {{ $academicYear->name ?? ($academicYear->year ?? ($academicYear->academic_year ?? 'Academic Year ' . $academicYear->id)) }}
                            </option>
                        @endforeach
                    </select>

                    <select id="termFilter" name="term" aria-label="Filter by term">
                        <option value="">All Terms</option>

                        @foreach ($termOptions as $termOption)
                            <option value="{{ $termOption['value'] }}" @selected((string) request('term') === (string) $termOption['value'])>
                                {{ $termOption['label'] }}
                            </option>
                        @endforeach
                    </select>

                    <select id="statusFilter" name="status" aria-label="Filter by status">
                        <option value="">All Statuses</option>

                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                                {{ $enumLabel($status) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="button" id="resetInvoiceFilters" class="btn btn-light">
                        Reset Filters
                    </button>

                    <label class="overdue-toggle">
                        <input type="checkbox" id="overdueFilter" name="overdue" value="1"
                            @checked(request()->boolean('overdue'))>
                        Show overdue invoices only
                    </label>
                </form>

                <div class="quick-filter-info">
                    <span>
                        Showing {{ $invoices->firstItem() ?? 0 }}–{{ $invoices->lastItem() ?? 0 }}
                        of {{ number_format($invoices->total()) }} matching invoices
                    </span>
                    <span>Search and filters run across all invoices</span>
                </div>

                {{-- INVOICE TABLE --}}
                <div class="invoices-table-wrapper">
                    <table class="invoices-table">

                        <thead>

                            {{-- BULK DELETE CONTROLS ARE INSIDE THE TABLE HEADER --}}
                            @if ($canBulkDelete)
                                <tr>
                                    <th colspan="{{ $columnCount }}" class="bulk-toolbar-heading">
                                        <div class="table-bulk-toolbar">

                                            <label class="select-all-label" for="selectAllInvoices">
                                                <input type="checkbox" id="selectAllInvoices"
                                                    aria-label="Select all invoices on this page"
                                                    title="Select all invoices on this page">
                                                <span>Select all on this page</span>
                                            </label>

                                            <form id="bulkDeleteInvoicesForm"
                                                action="{{ route('admin.bulk-delete', ['resource' => 'invoices']) }}" method="POST"
                                                class="bulk-delete-invoices">
                                                @csrf
                                                @method('DELETE')

                                                <div class="bulk-selection-text">
                                                    <span class="selection-icon" aria-hidden="true">
                                                        <svg class="icon" viewBox="0 0 24 24">
                                                            <path d="m5 12 4.5 4.5L19 7" />
                                                        </svg>
                                                    </span>
                                                    <span>
                                                        <strong id="selectedInvoicesCount">0</strong>
                                                        <span id="selectedInvoicesLabel">invoices selected</span>
                                                    </span>
                                                </div>

                                                <div class="bulk-delete-actions">
                                                    <button type="button" id="clearSelectedInvoices"
                                                        class="btn btn-light">
                                                        Clear Selection
                                                    </button>

                                                    <button type="submit" id="deleteSelectedInvoices"
                                                        class="btn btn-danger" disabled>
                                                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" />
                                                        </svg>
                                                        Delete Selected
                                                    </button>
                                                </div>
                                            </form>

                                        </div>
                                    </th>
                                </tr>
                            @endif

                            {{-- COLUMN HEADINGS (must match the cells in each row below) --}}
                            <tr>
                                @if ($canBulkDelete)
                                    <th scope="col" class="bulk-select-heading">
                                        <span class="sr-only" style="position:absolute;left:-9999px">Select</span>
                                    </th>
                                @endif

                                <th scope="col">Invoice</th>
                                <th scope="col">Student</th>
                                <th scope="col">Academic Year</th>
                                <th scope="col">Term</th>
                                <th scope="col" class="money-heading">Total</th>
                                <th scope="col" class="money-heading">Partial Payment</th>
                                <th scope="col" class="money-heading">Balance</th>
                                <th scope="col">Due Date</th>
                                <th scope="col" class="center-heading">Status</th>
                                <th scope="col" class="center-heading">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($invoices as $invoice)

                                @php
                                    $student = $invoice->student;
                                    $academicYear = $invoice->academicYear;

                                    $studentName = trim(
                                        ($student?->first_name ?? '') . ' ' . ($student?->last_name ?? ''),
                                    );

                                    $studentName = $studentName ?: 'Student not assigned';

                                    $initials = collect(explode(' ', $studentName))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                        ->implode('');

                                    $totalAmount = $invoiceTotal($invoice);
                                    $paidAmount = $invoicePaid($invoice);
                                    $balanceAmount = $invoiceBalance($invoice);

                                    $statusValue = $enumValue($invoice->status);
                                    $normalizedStatus = strtolower(str_replace([' ', '-'], '_', $statusValue));
                                    $statusLabel = $enumLabel($invoice->status, Str::headline($statusValue));

                                    $statusClass = match ($normalizedStatus) {
                                        'paid' => 'status-paid',
                                        'pending', 'unpaid' => 'status-pending',
                                        'overdue', 'past_due' => 'status-overdue',
                                        'partial', 'partially_paid', 'part_paid' => 'status-partial',
                                        default => 'status-default',
                                    };

                                    $dueDate = $invoice->due_date ? Carbon::parse($invoice->due_date) : null;
                                    $isPastDue = $dueDate && $dueDate->isPast() && $balanceAmount > 0;

                                    $invoiceLabel = $invoice->invoice_number ?? 'INV-' . $invoice->id;
                                @endphp

                                <tr class="invoice-row" data-invoice-id="{{ $invoice->id }}">

                                    {{-- INDIVIDUAL BULK SELECTION CHECKBOX --}}
                                    @if ($canBulkDelete)
                                        <td class="bulk-select-cell">
                                            <input type="checkbox" class="bulk-invoice-checkbox" name="ids[]"
                                                value="{{ $invoice->id }}" form="bulkDeleteInvoicesForm"
                                                aria-label="Select invoice {{ $invoiceLabel }}">
                                        </td>
                                    @endif

                                    <td>
                                        <a href="{{ route('admin.invoices.show', $invoice) }}" class="invoice-number">
                                            {{ $invoiceLabel }}
                                        </a>
                                    </td>

                                    <td>
                                        <div class="student-details">
                                            <div class="student-avatar">{{ $initials ?: 'ST' }}</div>

                                            <div class="student-text">
                                                <span class="student-name">{{ $studentName }}</span>
                                                <span class="student-id">
                                                    {{ $student?->admission_no ?? 'No admission number' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="nowrap">
                                        {{ $academicYear?->name ?? ($academicYear?->year ?? ($academicYear?->academic_year ?? '—')) }}
                                    </td>

                                    <td class="nowrap">{{ $enumLabel($invoice->term) }}</td>

                                    <td class="money-cell amount">₦{{ number_format($totalAmount, 2) }}</td>

                                    <td class="money-cell paid">₦{{ number_format($paidAmount, 2) }}</td>

                                    <td class="money-cell {{ $isPastDue ? 'due' : 'balance' }}">
                                        ₦{{ number_format($balanceAmount, 2) }}
                                    </td>

                                    <td class="nowrap {{ $isPastDue ? 'text-due' : '' }}">
                                        {{ $dueDate ? $dueDate->format('d M Y') : '—' }}
                                    </td>

                                    <td class="center-cell">
                                        <span class="status-badge {{ $statusClass }}">
                                            <span class="status-dot"></span>
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="invoice-actions">

                                            <a href="{{ route('admin.invoices.show', $invoice) }}"
                                                class="action-button view-action" title="View invoice"
                                                aria-label="View invoice {{ $invoiceLabel }}">
                                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </a>

                                            <a href="{{ route('admin.invoices.edit', $invoice) }}"
                                                class="action-button edit-action" title="Edit invoice"
                                                aria-label="Edit invoice {{ $invoiceLabel }}">
                                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" />
                                                </svg>
                                            </a>

                                            <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST"
                                                onsubmit="return confirm('Delete this invoice?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-button delete-action"
                                                    title="Delete invoice"
                                                    aria-label="Delete invoice {{ $invoiceLabel }}">
                                                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" />
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="{{ $columnCount }}">
                                        <div class="invoices-empty">
                                            <div class="empty-icon">
                                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path
                                                        d="M7 3h10a2 2 0 0 1 2 2v16l-3-2-2 2-2-2-2 2-2-2-3 2V5a2 2 0 0 1 2-2Z" />
                                                    <path d="M9 8h6M9 12h6" />
                                                </svg>
                                            </div>

                                            <h3>No invoices found</h3>

                                            @if ($hasActiveFilters)
                                                <p>There are no invoices matching your search or filters.</p>

                                                <a href="{{ route('admin.invoices.index') }}" class="btn btn-light">
                                                    Clear Filters
                                                </a>
                                            @else
                                                <p>No invoices have been created yet.</p>

                                                <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary">
                                                    Create an Invoice
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- FOOTER AND PAGINATION --}}
                <footer class="invoices-table-footer">

                    <p>
                        Showing
                        <strong>{{ $invoices->firstItem() ?? 0 }}</strong>
                        to
                        <strong>{{ $invoices->lastItem() ?? 0 }}</strong>
                        of
                        <strong>{{ number_format($invoices->total()) }}</strong>
                        invoices
                    </p>

                    @if ($invoices->hasPages())
                        <nav class="pager" aria-label="Invoice pages">

                            @if ($invoices->onFirstPage())
                                <span class="is-disabled" aria-disabled="true">&larr; Previous</span>
                            @else
                                <a href="{{ $invoices->previousPageUrl() }}" rel="prev">&larr; Previous</a>
                            @endif

                            @php($previousPage = 0)

                            @foreach ($pagerPages as $page)
                                @if ($page - $previousPage > 1)
                                    <span class="is-gap">…</span>
                                @endif

                                @if ($page === $currentPage)
                                    <span class="is-current" aria-current="page">{{ $page }}</span>
                                @else
                                    <a href="{{ $invoices->url($page) }}">{{ $page }}</a>
                                @endif

                                @php($previousPage = $page)
                            @endforeach

                            @if ($invoices->hasMorePages())
                                <a href="{{ $invoices->nextPageUrl() }}" rel="next">Next &rarr;</a>
                            @else
                                <span class="is-disabled" aria-disabled="true">Next &rarr;</span>
                            @endif

                        </nav>
                    @endif

                </footer>

            </section>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* =====================================
               BULK SELECT AND DELETE INVOICES
            ===================================== */

            const bulkForm = document.getElementById('bulkDeleteInvoicesForm');

            if (bulkForm) {
                const selectAll = document.getElementById('selectAllInvoices');
                const selectedCount = document.getElementById('selectedInvoicesCount');
                const selectedLabel = document.getElementById('selectedInvoicesLabel');
                const deleteButton = document.getElementById('deleteSelectedInvoices');
                const clearButton = document.getElementById('clearSelectedInvoices');

                const checkboxes = Array.from(document.querySelectorAll('.bulk-invoice-checkbox'));

                const getSelectedInvoices = () => checkboxes.filter(checkbox => checkbox.checked);

                function updateBulkSelection() {
                    const count = getSelectedInvoices().length;

                    selectedCount.textContent = count;
                    selectedLabel.textContent = count === 1 ? 'invoice selected' : 'invoices selected';
                    deleteButton.disabled = count === 0;

                    checkboxes.forEach(checkbox => {
                        const row = checkbox.closest('.invoice-row');

                        if (row) {
                            row.classList.toggle('is-selected', checkbox.checked);
                        }
                    });

                    if (selectAll) {
                        selectAll.disabled = checkboxes.length === 0;
                        selectAll.checked = checkboxes.length > 0 && count === checkboxes.length;
                        selectAll.indeterminate = count > 0 && count < checkboxes.length;
                    }
                }

                // Select or deselect every invoice on the current page.
                if (selectAll) {
                    selectAll.addEventListener('change', function() {
                        checkboxes.forEach(checkbox => {
                            checkbox.checked = this.checked;
                        });

                        updateBulkSelection();
                    });
                }

                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', updateBulkSelection);
                });

                clearButton.addEventListener('click', function() {
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = false;
                    });

                    updateBulkSelection();
                });

                // Confirm before deleting the selected invoices.
                bulkForm.addEventListener('submit', function(event) {
                    const count = getSelectedInvoices().length;

                    if (count === 0) {
                        event.preventDefault();
                        alert('Please select at least one invoice.');
                        return;
                    }

                    const confirmed = confirm(
                        `Are you sure you want to delete ${count} selected invoice(s)? This action cannot be undone.`
                    );

                    if (!confirmed) {
                        event.preventDefault();
                    }
                });

                updateBulkSelection();
            }

            /* =====================================
               SEARCH AND FILTERS
            ===================================== */

            const searchInput = document.getElementById('invoiceSearch');

            if (!searchInput) {
                return;
            }

            const filtersForm = searchInput.form;
            const studentFilter = document.getElementById('studentFilter');
            const academicYearFilter = document.getElementById('academicYearFilter');
            const termFilter = document.getElementById('termFilter');
            const statusFilter = document.getElementById('statusFilter');
            const overdueFilter = document.getElementById('overdueFilter');
            const resetButton = document.getElementById('resetInvoiceFilters');
            const clearSearchButton = document.getElementById('clearInvoiceSearch');

            const submitFilters = () => filtersForm.requestSubmit();

            // Dropdowns and the overdue checkbox apply immediately.
            [studentFilter, academicYearFilter, termFilter, statusFilter, overdueFilter].forEach(control => {
                if (control) {
                    control.addEventListener('change', submitFilters);
                }
            });

            // The search runs when Enter is pressed; the clear button shows while there is text.
            searchInput.addEventListener('input', function() {
                if (clearSearchButton) {
                    clearSearchButton.hidden = this.value.trim() === '';
                }
            });

            if (clearSearchButton) {
                clearSearchButton.addEventListener('click', function() {
                    searchInput.value = '';
                    submitFilters();
                });
            }

            if (resetButton) {
                resetButton.addEventListener('click', function() {
                    searchInput.value = '';

                    [studentFilter, academicYearFilter, termFilter, statusFilter].forEach(control => {
                        if (control) {
                            control.value = '';
                        }
                    });

                    if (overdueFilter) {
                        overdueFilter.checked = false;
                    }

                    submitFilters();
                });
            }

        });
    </script>

@endsection
