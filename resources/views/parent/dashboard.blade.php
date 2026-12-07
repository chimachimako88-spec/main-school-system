@extends('layouts.parent')

@section('title', 'Parent Dashboard')

@section('content')

    @php
        use Illuminate\Support\Facades\Route;
        use Illuminate\Support\Str;

        $user = auth()->user();

        $parentName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        $parentName = $parentName !== '' ? $parentName : $user->name ?? 'Parent';

        // Collections and controller defaults
        $children = collect($children ?? []);
        $childrenSummary = collect($childrenSummary ?? []);
        $childPerformance = collect($childPerformance ?? []);
        $recentActivity = collect($recentActivity ?? []);
        $upcomingAssignments = collect($upcomingAssignments ?? []);
        $childFees = collect($childFees ?? []);

        $latestAnnouncement = $latestAnnouncement ?? null;
        $academicYear = $academicYear ?? null;

        $totalChildren = $totalChildren ?? $children->count();
        $reportCardsCount = $reportCardsCount ?? 0;
        $totalInvoices = $totalInvoices ?? 0;
        $pendingInvoicesCount = $pendingInvoicesCount ?? 0;

        $presentPercentage = max(0, (float) ($presentPercentage ?? 0));
        $absentPercentage = max(0, (float) ($absentPercentage ?? 0));

        $academicYearName =
            data_get($academicYear, 'name') ?? (data_get($academicYear, 'year') ?? 'Academic year not set');

        // Fee calculations
        $totalFees = max(0, (float) ($totalFees ?? 0));
        $paidFees = max(0, (float) ($paidFees ?? 0));
        $remainingFees = max(0, (float) ($remainingFees ?? $totalFees - $paidFees));

        $feePct =
            $totalFees > 0
                ? min(100, max(0, ($paidFees / $totalFees) * 100))
                : min(100, max(0, (float) ($feePaidPercentage ?? 0)));

        $feesCleared = $totalFees > 0 && $remainingFees <= 0;
        $noFees = $totalFees <= 0;

        // Helpers
        $routeUrl = fn(string $name, array $params = []) => Route::has($name) ? route($name, $params) : null;

        $plain = fn($value) => $value instanceof \BackedEnum ? (string) $value->value : (string) $value;

        $fullName = function ($student) {
            if (!$student) {
                return 'Student';
            }

            $name = trim(
                (string) data_get($student, 'first_name', '') . ' ' . (string) data_get($student, 'last_name', ''),
            );

            return $name !== '' ? $name : (string) data_get($student, 'name', 'Student');
        };

        $childUrl = function ($student) use ($routeUrl) {
            $studentId = data_get($student, 'id');

            return $studentId ? $routeUrl('parent.children.show', ['student' => $studentId]) : null;
        };

        $timeAgo = function ($value) {
            $time = $value ? strtotime((string) $value) : false;

            if (!$time) {
                return 'Recently';
            }

            $diff = max(0, time() - $time);

            return match (true) {
                $diff < 60 => 'Just now',
                $diff < 3600 => floor($diff / 60) . ' min ago',
                $diff < 86400 => floor($diff / 3600) . ' hr ago',
                $diff < 604800 => floor($diff / 86400) . ' days ago',
                default => date('d M Y', $time),
            };
        };

        $formatDate = function ($value, string $format = 'd M Y') {
            $time = $value ? strtotime((string) $value) : false;

            return $time ? date($format, $time) : '—';
        };

        // Dashboard routes
        $childrenUrl = $routeUrl('parent.children.index');
        $invoicesUrl = $routeUrl('parent.invoices.index');
        $payUrl = $routeUrl('parent.payments.create');
        $historyUrl = $routeUrl('parent.transactions.index');
        $viewAllActivity = $routeUrl('parent.activity.index') ?? $routeUrl('parent.inbox.index');

        // Activity display
        $activityLimit = 3;
        $activityTotal = $recentActivity->count();
        $activityList = $viewAllActivity ? $recentActivity->take($activityLimit) : $recentActivity;

        $hasMoreActivity = $activityTotal > $activityLimit;
    @endphp

    <style>
        /* =========================================================
               Parent Dashboard
            ========================================================= */

        .parent-dashboard {
            --pd-primary: #2563eb;
            --pd-primary-dark: #1d4ed8;
            --pd-primary-light: #eff6ff;
            --pd-success: #059669;
            --pd-success-light: #ecfdf5;
            --pd-warning: #d97706;
            --pd-warning-light: #fffbeb;
            --pd-danger: #dc2626;
            --pd-danger-light: #fef2f2;
            --pd-purple: #7c3aed;
            --pd-purple-light: #f5f3ff;
            --pd-text: #0f172a;
            --pd-body: #334155;
            --pd-muted: #64748b;
            --pd-border: #e2e8f0;
            --pd-soft: #f8fafc;
            --pd-background: #f1f5f9;
            --pd-radius: 18px;
            --pd-radius-sm: 12px;
            --pd-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px rgba(15, 23, 42, .05);
            --pd-shadow-hover: 0 14px 32px rgba(15, 23, 42, .11);
            --pd-gap: 20px;

            min-height: 100vh;
            padding: 28px;
            background: var(--pd-background);
            color: var(--pd-body);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .parent-dashboard *,
        .parent-dashboard *::before,
        .parent-dashboard *::after {
            box-sizing: border-box;
        }

        .parent-dashboard h1,
        .parent-dashboard h2,
        .parent-dashboard h3,
        .parent-dashboard p {
            margin-top: 0;
        }

        .parent-dashboard a {
            color: inherit;
            text-decoration: none;
        }

        .parent-dashboard button,
        .parent-dashboard select {
            font: inherit;
        }

        .parent-dashboard a:focus-visible,
        .parent-dashboard button:focus-visible,
        .parent-dashboard select:focus-visible {
            outline: 3px solid #93c5fd;
            outline-offset: 2px;
        }

        /* ---------- Header banner ---------- */

        .parent-dashboard .dashboard-header {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 24px;
            padding: 30px 32px;
            overflow: hidden;
            border-radius: 22px;
            background: linear-gradient(120deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);
            box-shadow: 0 16px 36px rgba(30, 58, 138, .22);
        }

        .parent-dashboard .dashboard-header::after {
            content: "";
            position: absolute;
            top: -90px;
            right: -50px;
            width: 260px;
            height: 260px;
            border: 38px solid rgba(255, 255, 255, .07);
            border-radius: 50%;
            pointer-events: none;
        }

        .parent-dashboard .header-title {
            position: relative;
            z-index: 1;
            min-width: 0;
        }

        .parent-dashboard .header-title h1 {
            margin-bottom: 8px;
            color: #fff;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.6px;
            overflow-wrap: anywhere;
        }

        .parent-dashboard .header-title p {
            margin-bottom: 0;
            color: #dbeafe;
            font-size: 13px;
        }

        .parent-dashboard .year-badge {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 17px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 999px;
            background: rgba(255, 255, 255, .13);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            backdrop-filter: blur(8px);
        }

        .parent-dashboard .year-badge i {
            font-size: 14px;
        }

        /* ---------- Summary cards ---------- */

        .parent-dashboard .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: var(--pd-gap);
            margin-bottom: 24px;
        }

        .parent-dashboard .stat-card {
            display: flex;
            flex-direction: row-reverse;
            align-items: center;
            justify-content: flex-end;
            gap: 15px;
            min-width: 0;
            padding: 20px;
            border: 1px solid var(--pd-border);
            border-radius: var(--pd-radius);
            background: #fff;
            box-shadow: var(--pd-shadow);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .parent-dashboard a.stat-card:hover {
            transform: translateY(-3px);
            border-color: #bfdbfe;
            box-shadow: var(--pd-shadow-hover);
        }

        .parent-dashboard .stat-info {
            min-width: 0;
        }

        .parent-dashboard .stat-label {
            margin-bottom: 5px;
            color: var(--pd-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .parent-dashboard .stat-value {
            margin-bottom: 0;
            color: var(--pd-text);
            font-size: 28px;
            font-weight: 800;
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }

        .parent-dashboard .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            border-radius: 16px;
            color: #fff;
            font-size: 20px;
        }

        .parent-dashboard .blue-icon {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            box-shadow: 0 8px 18px rgba(37, 99, 235, .28);
        }

        .parent-dashboard .green-icon {
            background: linear-gradient(135deg, #10b981, #047857);
            box-shadow: 0 8px 18px rgba(5, 150, 105, .28);
        }

        .parent-dashboard .purple-icon {
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
            box-shadow: 0 8px 18px rgba(124, 58, 237, .28);
        }

        .parent-dashboard .orange-icon {
            background: linear-gradient(135deg, #f59e0b, #c2410c);
            box-shadow: 0 8px 18px rgba(217, 119, 6, .28);
        }

        /* ---------- Panels ---------- */

        .parent-dashboard .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(280px, 1fr);
            gap: var(--pd-gap);
            margin-bottom: 24px;
        }

        .parent-dashboard .panel,
        .parent-dashboard .child-card {
            min-width: 0;
            padding: 24px;
            border: 1px solid var(--pd-border);
            border-radius: var(--pd-radius);
            background: #fff;
            box-shadow: var(--pd-shadow);
        }

        .parent-dashboard .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        .parent-dashboard .panel-header h2 {
            margin-bottom: 4px;
            color: var(--pd-text);
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -.2px;
        }

        .parent-dashboard .panel-subtitle {
            margin-bottom: 0;
            color: var(--pd-muted);
            font-size: 12px;
        }

        .parent-dashboard .filter-select {
            max-width: 100%;
            padding: 9px 32px 9px 13px;
            border: 1px solid var(--pd-border);
            border-radius: 10px;
            outline: none;
            background-color: var(--pd-soft);
            color: var(--pd-body);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .parent-dashboard .filter-select:focus {
            border-color: var(--pd-primary);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .12);
        }

        /* ---------- Charts ---------- */

        .parent-dashboard .chart-container {
            position: relative;
            width: 100%;
            height: 280px;
        }

        .parent-dashboard .attendance-chart-container {
            position: relative;
            width: 100%;
            max-width: 260px;
            height: 205px;
            margin: 0 auto 18px;
        }

        .parent-dashboard .attendance-legend {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 12px;
        }

        .parent-dashboard .legend-item {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 12px 14px;
            border-radius: var(--pd-radius-sm);
            background: var(--pd-soft);
            color: var(--pd-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .parent-dashboard .legend-dot {
            width: 10px;
            height: 10px;
            margin-top: 3px;
            flex-shrink: 0;
            border-radius: 4px;
        }

        .parent-dashboard .legend-value {
            display: block;
            margin-top: 4px;
            color: var(--pd-text);
            font-size: 18px;
            font-weight: 800;
        }

        /* ---------- Section headings ---------- */

        .parent-dashboard .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }

        .parent-dashboard .section-heading h2 {
            margin-bottom: 4px;
            color: var(--pd-text);
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.3px;
        }

        .parent-dashboard .section-heading p {
            margin-bottom: 0;
            color: var(--pd-muted);
            font-size: 12px;
        }

        .parent-dashboard .text-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 13px;
            border-radius: 999px;
            background: var(--pd-primary-light);
            color: var(--pd-primary-dark);
            font-size: 12px;
            font-weight: 700;
            transition: background .2s ease;
        }

        .parent-dashboard .text-link:hover {
            background: #dbeafe;
        }

        /* ---------- Children performance ---------- */

        .parent-dashboard .children-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: var(--pd-gap);
            margin-bottom: 24px;
        }

        .parent-dashboard .child-card {
            transition: box-shadow .2s ease, border-color .2s ease;
        }

        .parent-dashboard .child-card:hover {
            border-color: #bfdbfe;
            box-shadow: var(--pd-shadow-hover);
        }

        .parent-dashboard .child-card-header {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 18px;
        }

        .parent-dashboard .child-avatar,
        .parent-dashboard .small-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            background: linear-gradient(135deg, #dbeafe, #ede9fe);
            color: #1e40af;
            font-weight: 800;
        }

        .parent-dashboard .child-avatar {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            font-size: 19px;
        }

        .parent-dashboard .small-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            font-size: 12px;
        }

        .parent-dashboard .child-avatar img,
        .parent-dashboard .small-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .parent-dashboard .child-card-header h3 {
            margin-bottom: 4px;
            color: var(--pd-text);
            font-size: 15px;
            font-weight: 800;
        }

        .parent-dashboard .child-card-header p {
            margin-bottom: 0;
            color: var(--pd-muted);
            font-size: 12px;
        }

        .parent-dashboard .child-name-link:hover {
            color: var(--pd-primary);
        }

        .parent-dashboard .average-box {
            margin-bottom: 20px;
            padding: 17px;
            border: 1px solid #dbeafe;
            border-radius: var(--pd-radius-sm);
            background: linear-gradient(135deg, #eff6ff, #f5f3ff);
        }

        .parent-dashboard .average-box span {
            display: block;
            margin-bottom: 5px;
            color: var(--pd-muted);
            font-size: 11px;
            font-weight: 700;
        }

        .parent-dashboard .average-box strong {
            color: var(--pd-primary-dark);
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .parent-dashboard .average-box .progress-track {
            background: #fff;
        }

        .parent-dashboard .subject-heading {
            margin-bottom: 12px;
            color: var(--pd-text);
            font-size: 13px;
            font-weight: 800;
        }

        .parent-dashboard .subject-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 14px 0 0;
            font-size: 12px;
        }

        .parent-dashboard .subject-row span:first-child {
            overflow-wrap: anywhere;
            color: var(--pd-body);
            font-weight: 600;
        }

        .parent-dashboard .subject-score {
            color: var(--pd-text);
            font-weight: 800;
            white-space: nowrap;
        }

        .parent-dashboard .progress-track {
            height: 8px;
            margin-top: 8px;
            overflow: hidden;
            border-radius: 999px;
            background: #e2e8f0;
        }

        .parent-dashboard .progress-fill {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #2563eb, #60a5fa);
            transition: width .3s ease;
        }

        .parent-dashboard .progress-fill.green {
            background: linear-gradient(90deg, #047857, #34d399);
        }

        /* ---------- Table ---------- */

        .parent-dashboard .table-panel {
            margin-bottom: 24px;
        }

        .parent-dashboard .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--pd-border);
            border-radius: var(--pd-radius-sm);
        }

        .parent-dashboard table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
        }

        .parent-dashboard th,
        .parent-dashboard td {
            padding: 14px;
            border-bottom: 1px solid #f1f5f9;
            text-align: left;
            font-size: 12px;
            white-space: nowrap;
        }

        .parent-dashboard th {
            background: var(--pd-soft);
            color: var(--pd-muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        .parent-dashboard td {
            color: var(--pd-body);
        }

        .parent-dashboard tbody tr {
            transition: background .15s ease;
        }

        .parent-dashboard tbody tr:hover {
            background: #f8fbff;
        }

        .parent-dashboard tbody tr:last-child td {
            border-bottom: 0;
        }

        .parent-dashboard .student-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ---------- Status badges ---------- */

        .parent-dashboard .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .parent-dashboard .status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .parent-dashboard .status-active,
        .parent-dashboard .status-paid,
        .parent-dashboard .status-submitted,
        .parent-dashboard .status-completed {
            background: #d1fae5;
            color: #047857;
        }

        .parent-dashboard .status-pending,
        .parent-dashboard .status-upcoming,
        .parent-dashboard .status-unpaid {
            background: #fef3c7;
            color: #92400e;
        }

        .parent-dashboard .status-inactive,
        .parent-dashboard .status-overdue,
        .parent-dashboard .status-missing {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* ---------- Finance ---------- */

        .parent-dashboard .finance-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
            gap: var(--pd-gap);
            margin-bottom: 24px;
        }

        .parent-dashboard .fee-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 15px;
        }

        .parent-dashboard .fee-amount {
            margin-bottom: 4px;
            color: var(--pd-text);
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.6px;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .parent-dashboard .fee-description {
            margin-bottom: 0;
            color: var(--pd-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .parent-dashboard .fee-progress {
            margin: 20px 0 7px;
        }

        .parent-dashboard .fee-progress-text {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 9px;
            color: var(--pd-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .parent-dashboard .fee-details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 11px;
            margin-top: 18px;
        }

        .parent-dashboard .fee-detail {
            min-width: 0;
            padding: 14px;
            border: 1px solid var(--pd-border);
            border-radius: var(--pd-radius-sm);
            background: var(--pd-soft);
        }

        .parent-dashboard .fee-detail span {
            display: block;
            margin-bottom: 6px;
            color: var(--pd-muted);
            font-size: 10px;
            font-weight: 700;
        }

        .parent-dashboard .fee-detail strong {
            font-size: 14px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .parent-dashboard .fee-note {
            margin-top: 16px;
            padding: 13px 15px;
            border-left: 4px solid currentColor;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.6;
        }

        .parent-dashboard .fee-note i {
            margin-right: 6px;
        }

        .parent-dashboard .fee-note.ok {
            background: var(--pd-success-light);
            color: #047857;
        }

        .parent-dashboard .fee-note.warn {
            background: var(--pd-warning-light);
            color: #9a3412;
        }

        .parent-dashboard .fee-note.none {
            background: #f1f5f9;
            color: #475569;
        }

        .parent-dashboard .fee-children {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px dashed #cbd5e1;
        }

        .parent-dashboard .fee-children h3 {
            margin-bottom: 8px;
            color: var(--pd-text);
            font-size: 12px;
            font-weight: 800;
        }

        .parent-dashboard .fee-child-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 12px;
        }

        .parent-dashboard .fee-child-row:last-child {
            border-bottom: 0;
        }

        .parent-dashboard .fee-child-row strong {
            white-space: nowrap;
        }

        .parent-dashboard .fee-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .parent-dashboard .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        .parent-dashboard .btn:hover {
            transform: translateY(-1px);
        }

        .parent-dashboard .btn-primary {
            background: var(--pd-primary);
            box-shadow: 0 7px 16px rgba(37, 99, 235, .26);
            color: #fff;
        }

        .parent-dashboard .btn-primary:hover {
            background: var(--pd-primary-dark);
            color: #fff;
        }

        .parent-dashboard .btn-light {
            border-color: var(--pd-border);
            background: #fff;
            color: var(--pd-body);
        }

        .parent-dashboard .btn-light:hover {
            border-color: #cbd5e1;
            background: var(--pd-soft);
        }

        /* ---------- Recent activity (timeline) ---------- */

        .parent-dashboard .activity-list {
            display: flex;
            flex-direction: column;
        }

        .parent-dashboard .activity-item {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding-bottom: 20px;
        }

        .parent-dashboard .activity-item::before {
            content: "";
            position: absolute;
            top: 42px;
            bottom: 4px;
            left: 19px;
            width: 2px;
            background: var(--pd-border);
        }

        .parent-dashboard .activity-item:last-child {
            padding-bottom: 0;
        }

        .parent-dashboard .activity-item:last-child::before {
            display: none;
        }

        .parent-dashboard .activity-item.extra {
            display: none;
        }

        .parent-dashboard .activity-list.is-open .activity-item.extra {
            display: flex;
        }

        /* Keep the line from trailing off while hidden items are collapsed */
        .parent-dashboard .activity-list:not(.is-open) .activity-item:has(+ .activity-item.extra):not(.extra) {
            padding-bottom: 0;
        }

        .parent-dashboard .activity-list:not(.is-open) .activity-item:has(+ .activity-item.extra):not(.extra)::before {
            display: none;
        }

        .parent-dashboard .activity-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border: 1px solid #dbeafe;
            border-radius: 50%;
            background: var(--pd-primary-light);
            color: var(--pd-primary);
            font-size: 14px;
        }

        .parent-dashboard .activity-item h3 {
            margin-bottom: 4px;
            color: var(--pd-text);
            font-size: 13px;
            font-weight: 700;
        }

        .parent-dashboard .activity-item p {
            margin-bottom: 4px;
            color: var(--pd-muted);
            font-size: 12px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .parent-dashboard .activity-item small {
            color: var(--pd-muted);
            font-size: 10px;
            font-weight: 600;
        }

        .parent-dashboard .view-all {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            margin-top: 18px;
            padding: 11px;
            border: 1px solid var(--pd-border);
            border-radius: 10px;
            background: var(--pd-soft);
            color: var(--pd-primary-dark);
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: background .2s ease;
        }

        .parent-dashboard .view-all:hover {
            background: var(--pd-primary-light);
        }

        /* ---------- Assignments ---------- */

        .parent-dashboard .assignment-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .parent-dashboard .assignment-item {
            padding: 16px;
            border: 1px solid var(--pd-border);
            border-left: 4px solid var(--pd-primary);
            border-radius: var(--pd-radius-sm);
            background: #fff;
            transition: background .2s ease, transform .2s ease;
        }

        .parent-dashboard .assignment-item:hover {
            transform: translateX(3px);
            background: #f8fbff;
        }

        .parent-dashboard .assignment-item h3 {
            margin-bottom: 8px;
            color: var(--pd-text);
            font-size: 13px;
            font-weight: 800;
        }

        .parent-dashboard .assignment-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 18px;
            margin-bottom: 12px;
            color: var(--pd-muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .parent-dashboard .assignment-meta i {
            width: 14px;
            margin-right: 3px;
            text-align: center;
        }

        /* ---------- Announcement ---------- */

        .parent-dashboard .announcement-box {
            padding: 20px;
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            background: linear-gradient(145deg, #eff6ff, #eef2ff);
        }

        .parent-dashboard .announcement-box h3 {
            margin-bottom: 10px;
            color: #1e3a8a;
            font-size: 15px;
            font-weight: 800;
            line-height: 1.5;
        }

        .parent-dashboard .announcement-box h3 i {
            margin-right: 6px;
        }

        .parent-dashboard .announcement-box p {
            margin-bottom: 0;
            color: var(--pd-body);
            font-size: 13px;
            line-height: 1.75;
            overflow-wrap: anywhere;
            white-space: normal;
        }

        .parent-dashboard .announcement-meta {
            margin-top: 15px;
            padding-top: 11px;
            border-top: 1px solid #c7d2fe;
            color: var(--pd-muted);
            font-size: 11px;
        }

        /* ---------- Empty states ---------- */

        .parent-dashboard .empty-state {
            margin-bottom: 0;
            padding: 28px 14px;
            color: var(--pd-muted);
            font-size: 12px;
            text-align: center;
        }

        .parent-dashboard .empty-state i {
            display: block;
            margin-bottom: 11px;
            color: #cbd5e1;
            font-size: 28px;
        }

        /* ---------- Responsive ---------- */

        @media (max-width: 1100px) {
            .parent-dashboard .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .parent-dashboard .dashboard-grid,
            .parent-dashboard .finance-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 700px) {
            .parent-dashboard {
                --pd-gap: 12px;
                padding: 14px;
            }

            .parent-dashboard .dashboard-header {
                padding: 22px 18px;
                border-radius: var(--pd-radius);
            }

            .parent-dashboard .header-title h1 {
                font-size: 21px;
            }

            .parent-dashboard .children-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .parent-dashboard .stat-card {
                flex-direction: column-reverse;
                align-items: flex-start;
                justify-content: flex-end;
                gap: 12px;
                padding: 15px;
            }

            .parent-dashboard .stat-icon {
                width: 44px;
                height: 44px;
                border-radius: 13px;
                font-size: 17px;
            }

            .parent-dashboard .stat-value {
                font-size: 24px;
            }

            .parent-dashboard .panel,
            .parent-dashboard .child-card {
                padding: 16px;
            }

            .parent-dashboard .chart-container {
                height: 240px;
            }

            .parent-dashboard .attendance-chart-container {
                height: 190px;
            }

            .parent-dashboard .fee-details {
                grid-template-columns: minmax(0, 1fr);
            }

            .parent-dashboard .fee-amount {
                font-size: 23px;
            }
        }

        @media (max-width: 420px) {
            .parent-dashboard .stats-grid {
                gap: 10px;
            }

            .parent-dashboard .fee-actions {
                flex-direction: column;
            }

            .parent-dashboard .fee-actions .btn {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .parent-dashboard *,
            .parent-dashboard *::before,
            .parent-dashboard *::after {
                transition: none !important;
            }
        }
    </style>

    <div class="parent-dashboard">

        {{-- PAGE HEADER --}}
        <header class="dashboard-header">
            <div class="header-title">
                <h1>Welcome back, {{ $parentName }}</h1>
                <p>Here is an overview of your children's school activities and progress.</p>
            </div>

            <div class="year-badge">
                <i class="fas fa-calendar-alt"></i>
                <span>{{ $academicYearName }}</span>
            </div>
        </header>

        {{-- SUMMARY CARDS --}}
        <section class="stats-grid">

            @if ($childrenUrl)
                <a href="{{ $childrenUrl }}" class="stat-card">
                @else
                    <article class="stat-card">
            @endif
            <div class="stat-info">
                <p class="stat-label">My Children</p>
                <h2 class="stat-value">{{ $totalChildren }}</h2>
            </div>
            <div class="stat-icon blue-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            @if ($childrenUrl)
                </a>
            @else
                </article>
            @endif

            <article class="stat-card">
                <div class="stat-info">
                    <p class="stat-label">Report Cards</p>
                    <h2 class="stat-value">{{ $reportCardsCount }}</h2>
                </div>
                <div class="stat-icon purple-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </article>

            @if ($invoicesUrl)
                <a href="{{ $invoicesUrl }}" class="stat-card">
                @else
                    <article class="stat-card">
            @endif
            <div class="stat-info">
                <p class="stat-label">Total Invoices</p>
                <h2 class="stat-value">{{ $totalInvoices }}</h2>
            </div>
            <div class="stat-icon green-icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            @if ($invoicesUrl)
                </a>
            @else
                </article>
            @endif

            @if ($invoicesUrl)
                <a href="{{ $invoicesUrl }}" class="stat-card">
                @else
                    <article class="stat-card">
            @endif
            <div class="stat-info">
                <p class="stat-label">Pending Invoices</p>
                <h2 class="stat-value">{{ $pendingInvoicesCount }}</h2>
            </div>
            <div class="stat-icon orange-icon">
                <i class="fas fa-clock"></i>
            </div>
            @if ($invoicesUrl)
                </a>
            @else
                </article>
            @endif

        </section>

        {{-- CHARTS --}}
        <section class="dashboard-grid">

            <article class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Academic Performance</h2>
                        <p class="panel-subtitle">Compare academic results across school terms</p>
                    </div>

                    @if ($children->isNotEmpty())
                        <select id="performanceFilter" class="filter-select" aria-label="Filter academic performance">
                            <option value="both">All my children</option>

                            @foreach ($children as $child)
                                <option value="{{ data_get($child, 'id') }}">
                                    {{ $fullName($child) }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <div class="chart-container">
                    <canvas id="performanceChart"></canvas>
                </div>
            </article>

            <article class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Attendance Overview</h2>
                        <p class="panel-subtitle">Attendance summary for your children</p>
                    </div>
                </div>

                <div class="attendance-chart-container">
                    <canvas id="attendanceChart"></canvas>
                </div>

                <div class="attendance-legend">
                    <div class="legend-item">
                        <span class="legend-dot" style="background:#2563eb;"></span>
                        <div>
                            Present
                            <span class="legend-value">{{ number_format($presentPercentage, 1) }}%</span>
                        </div>
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#f97316;"></span>
                        <div>
                            Absent
                            <span class="legend-value">{{ number_format($absentPercentage, 1) }}%</span>
                        </div>
                    </div>
                </div>
            </article>

        </section>

        {{-- CHILDREN PERFORMANCE --}}
        <section>
            <div class="section-heading">
                <div>
                    <h2>My Children's Performance</h2>
                    <p>Review each child's latest academic results and subject scores.</p>
                </div>

                @if ($childrenUrl)
                    <a href="{{ $childrenUrl }}" class="text-link">
                        View all children <i class="fas fa-arrow-right"></i>
                    </a>
                @endif
            </div>

            <div class="children-grid">

                @forelse ($childPerformance as $performance)
                    @php
                        $student = data_get($performance, 'student');
                        $studentName = $fullName($student);
                        $studentUrl = $childUrl($student);
                        $photo = data_get($student, 'photo');

                        $subjects = collect(data_get($performance, 'subjects', []));
                        $average = (float) data_get($performance, 'average', 0);

                        $className =
                            data_get($student, 'schoolClass.name') ??
                            (data_get($student, 'schoolClass.class_name') ?? 'Class not assigned');

                        $averageWidth = max(0, min(100, $average));
                    @endphp

                    <article class="child-card">
                        <div class="child-card-header">
                            <div class="child-avatar">
                                @if ($photo)
                                    <img src="{{ asset('storage/' . $photo) }}" alt="{{ $studentName }}">
                                @else
                                    {{ strtoupper(substr($studentName, 0, 1)) }}
                                @endif
                            </div>

                            <div>
                                <h3>
                                    @if ($studentUrl)
                                        <a href="{{ $studentUrl }}" class="child-name-link">
                                            {{ $studentName }}
                                        </a>
                                    @else
                                        {{ $studentName }}
                                    @endif
                                </h3>
                                <p>{{ $className }}</p>
                            </div>
                        </div>

                        <div class="average-box">
                            <span>Overall Average</span>
                            <strong>{{ number_format($average, 1) }}%</strong>

                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $averageWidth }}%;"></div>
                            </div>
                        </div>

                        <h3 class="subject-heading">Subject Results</h3>

                        @forelse ($subjects as $subjectResult)
                            @php
                                $subjectName =
                                    data_get($subjectResult, 'subject_name') ??
                                    (data_get($subjectResult, 'subject.name') ??
                                        (data_get($subjectResult, 'subject.subject_name') ?? 'Subject'));

                                $score = (float) data_get($subjectResult, 'score', 0);
                                $scoreWidth = max(0, min(100, $score));
                            @endphp

                            <div class="subject-row">
                                <span>{{ $subjectName }}</span>
                                <span class="subject-score">{{ number_format($score, 1) }}%</span>
                            </div>

                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $scoreWidth }}%;"></div>
                            </div>
                        @empty
                            <p class="empty-state">
                                <i class="fas fa-book-open"></i>
                                No subject results available yet.
                            </p>
                        @endforelse
                    </article>

                @empty
                    <div class="panel" style="grid-column:1 / -1;">
                        <p class="empty-state">
                            <i class="fas fa-user-graduate"></i>
                            No children or academic results were found for your account.
                        </p>
                    </div>
                @endforelse

            </div>
        </section>

        {{-- CHILDREN SUMMARY TABLE --}}
        <section class="panel table-panel">
            <div class="panel-header">
                <div>
                    <h2>My Children</h2>
                    <p class="panel-subtitle">Class, attendance and academic overview</p>
                </div>

                @if ($childrenUrl)
                    <a href="{{ $childrenUrl }}" class="text-link">
                        Manage children <i class="fas fa-arrow-right"></i>
                    </a>
                @endif
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Admission Number</th>
                            <th>Class</th>
                            <th>Attendance</th>
                            <th>Average Result</th>
                            <th>Latest Term</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($childrenSummary as $summary)
                            @php
                                $student = data_get($summary, 'student', $summary);
                                $studentName = $fullName($student);
                                $studentUrl = $childUrl($student);
                                $photo = data_get($student, 'photo');

                                $studentStatus = $plain(
                                    data_get($summary, 'status') ?? data_get($student, 'status', 'Active'),
                                );

                                $statusClass =
                                    strtolower($studentStatus) === 'active' ? 'status-active' : 'status-inactive';

                                $attendanceRate = (float) data_get($summary, 'attendance_percentage', 0);
                                $averageResult = (float) data_get($summary, 'average_result', 0);

                                $className =
                                    data_get($student, 'schoolClass.name') ??
                                    (data_get($student, 'schoolClass.class_name') ?? 'Not assigned');
                            @endphp

                            <tr>
                                <td>
                                    <div class="student-cell">
                                        <div class="small-avatar">
                                            @if ($photo)
                                                <img src="{{ asset('storage/' . $photo) }}" alt="{{ $studentName }}">
                                            @else
                                                {{ strtoupper(substr($studentName, 0, 1)) }}
                                            @endif
                                        </div>

                                        @if ($studentUrl)
                                            <a href="{{ $studentUrl }}" class="child-name-link">
                                                <strong>{{ $studentName }}</strong>
                                            </a>
                                        @else
                                            <strong>{{ $studentName }}</strong>
                                        @endif
                                    </div>
                                </td>

                                <td>{{ data_get($student, 'admission_no', '—') }}</td>

                                <td>
                                    {{ $className }}
                                    @if (data_get($student, 'section'))
                                        - {{ data_get($student, 'section') }}
                                    @endif
                                </td>

                                <td>{{ number_format($attendanceRate, 1) }}%</td>
                                <td>{{ number_format($averageResult, 1) }}%</td>
                                <td>{{ data_get($summary, 'latest_term', '—') }}</td>

                                <td>
                                    <span class="status {{ $statusClass }}">
                                        {{ ucfirst($studentStatus) }}
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7">
                                    <p class="empty-state">
                                        No children have been linked to your parent account.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- FEES AND RECENT ACTIVITY --}}
        <section class="finance-grid">

            {{-- SCHOOL FEES --}}
            <article class="panel">
                <div class="panel-header">
                    <div>
                        <h2>School Fees Summary</h2>
                        <p class="panel-subtitle">Fee payment position for your children</p>
                    </div>

                    @if ($noFees)
                        <span class="status status-upcoming">No invoices</span>
                    @elseif ($feesCleared)
                        <span class="status status-paid">Fully paid</span>
                    @else
                        <span class="status status-overdue">Balance due</span>
                    @endif
                </div>

                <div class="fee-top">
                    <div>
                        <p class="fee-amount">₦{{ number_format($totalFees, 2) }}</p>
                        <p class="fee-description">Total invoiced fees</p>
                    </div>

                    @if (!$noFees)
                        <div style="text-align:right;">
                            <p class="fee-amount" style="color:{{ $feesCleared ? '#059669' : '#ea580c' }};">
                                ₦{{ number_format($remainingFees, 2) }}
                            </p>
                            <p class="fee-description">Outstanding balance</p>
                        </div>
                    @endif
                </div>

                <div class="fee-progress">
                    <div class="progress-track" style="height:10px;">
                        <div class="progress-fill green" style="width: {{ $feePct }}%;"></div>
                    </div>

                    <div class="fee-progress-text">
                        <span>{{ number_format($feePct, 1) }}% paid</span>
                        <span>{{ number_format(100 - $feePct, 1) }}% remaining</span>
                    </div>
                </div>

                <div class="fee-details">
                    <div class="fee-detail">
                        <span>Amount Paid</span>
                        <strong style="color:#059669;">
                            ₦{{ number_format($paidFees, 2) }}
                        </strong>
                    </div>

                    <div class="fee-detail">
                        <span>Outstanding</span>
                        <strong style="color:#ea580c;">
                            ₦{{ number_format($remainingFees, 2) }}
                        </strong>
                    </div>

                    <div class="fee-detail">
                        <span>Pending Invoices</span>
                        <strong>{{ $pendingInvoicesCount }}</strong>
                    </div>
                </div>

                @if ($noFees)
                    <div class="fee-note none">
                        <i class="fas fa-info-circle"></i>
                        No fee invoices have been issued for your children yet.
                    </div>
                @elseif ($feesCleared)
                    <div class="fee-note ok">
                        <i class="fas fa-check-circle"></i>
                        All fees are fully paid. Thank you!
                    </div>
                @else
                    <div class="fee-note warn">
                        <i class="fas fa-exclamation-circle"></i>
                        You have <strong>₦{{ number_format($remainingFees, 2) }}</strong> outstanding
                        across {{ $pendingInvoicesCount }} pending
                        {{ Str::plural('invoice', (int) $pendingInvoicesCount) }}.
                    </div>
                @endif

                @if ($childFees->isNotEmpty())
                    <div class="fee-children">
                        <h3>Balance per child</h3>

                        @foreach ($childFees as $row)
                            @php
                                $rowBalance = (float) data_get($row, 'balance', 0);
                                $rowStudent = data_get($row, 'student');
                            @endphp

                            <div class="fee-child-row">
                                <span>
                                    {{ $rowStudent ? $fullName($rowStudent) : data_get($row, 'name', 'Student') }}
                                </span>

                                <strong style="color:{{ $rowBalance > 0 ? '#ea580c' : '#059669' }};">
                                    {{ $rowBalance > 0 ? '₦' . number_format($rowBalance, 2) : 'Paid' }}
                                </strong>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="fee-actions">
                    @if ($payUrl && !$noFees && !$feesCleared)
                        <a href="{{ $payUrl }}" class="btn btn-primary">
                            <i class="fas fa-credit-card"></i>
                            Pay School Fees
                        </a>
                    @endif

                    @if ($invoicesUrl)
                        <a href="{{ $invoicesUrl }}" class="btn btn-light">
                            <i class="fas fa-file-invoice"></i>
                            View Invoices
                        </a>
                    @endif

                    @if ($historyUrl)
                        <a href="{{ $historyUrl }}" class="btn btn-light">
                            <i class="fas fa-history"></i>
                            Payment History
                        </a>
                    @endif
                </div>
            </article>

            {{-- RECENT ACTIVITY --}}
            <article class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Recent Activity</h2>
                        <p class="panel-subtitle">Recent updates from the school</p>
                    </div>
                </div>

                @if ($recentActivity->isEmpty())
                    <p class="empty-state">
                        <i class="fas fa-bell-slash"></i>
                        There is no recent activity to display.
                    </p>
                @else
                    <div class="activity-list" id="activityList">
                        @foreach ($activityList as $index => $activity)
                            @php
                                $type = strtolower((string) data_get($activity, 'type', 'activity'));

                                $activityIcon = match ($type) {
                                    'payment' => 'fa-credit-card',
                                    'result', 'report' => 'fa-chart-column',
                                    'assignment' => 'fa-book-open',
                                    'announcement' => 'fa-bullhorn',
                                    default => 'fa-bell',
                                };
                            @endphp

                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas {{ $activityIcon }}"></i>
                                </div>

                                <div>
                                    <h3>{{ data_get($activity, 'title', 'School update') }}</h3>
                                    <p>{{ data_get($activity, 'description', '') }}</p>
                                    <small>{{ $timeAgo(data_get($activity, 'created_at')) }}</small>
                                </div>
                            </div>
                        @endforeach

                        @if (!$viewAllActivity && $hasMoreActivity)
                            @foreach ($recentActivity->skip($activityLimit) as $activity)
                                @php
                                    $type = strtolower((string) data_get($activity, 'type', 'activity'));

                                    $activityIcon = match ($type) {
                                        'payment' => 'fa-credit-card',
                                        'result', 'report' => 'fa-chart-column',
                                        'assignment' => 'fa-book-open',
                                        'announcement' => 'fa-bullhorn',
                                        default => 'fa-bell',
                                    };
                                @endphp

                                <div class="activity-item extra">
                                    <div class="activity-icon">
                                        <i class="fas {{ $activityIcon }}"></i>
                                    </div>

                                    <div>
                                        <h3>{{ data_get($activity, 'title', 'School update') }}</h3>
                                        <p>{{ data_get($activity, 'description', '') }}</p>
                                        <small>{{ $timeAgo(data_get($activity, 'created_at')) }}</small>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    @if ($hasMoreActivity)
                        @if ($viewAllActivity)
                            <a href="{{ $viewAllActivity }}" class="view-all">
                                View all ({{ $activityTotal }})
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        @else
                            <button type="button" class="view-all" id="activityToggle"
                                data-more="View all ({{ $activityTotal }})" data-less="Show less">
                                View all ({{ $activityTotal }})
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        @endif
                    @endif
                @endif
            </article>

        </section>

        {{-- ASSIGNMENTS AND ANNOUNCEMENTS --}}
        <section class="dashboard-grid">

            {{-- UPCOMING ASSIGNMENTS --}}
            <article class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Upcoming Assignments</h2>
                        <p class="panel-subtitle">Assignments for your children's classes</p>
                    </div>
                </div>

                <div class="assignment-list">
                    @forelse ($upcomingAssignments as $item)
                        @php
                            $assignment = data_get($item, 'assignment', $item);
                            $assignmentTitle = data_get($assignment, 'title', 'Assignment');

                            $childName =
                                data_get($item, 'child_name') ??
                                (data_get($item, 'child.name') ?? data_get($item, 'child.first_name', 'Your child'));

                            $subjectName =
                                data_get($item, 'subject_name') ??
                                (data_get($assignment, 'subject.name') ??
                                    (data_get($assignment, 'subject.subject_name') ?? 'Subject not specified'));

                            $dueDate = data_get($item, 'due_date') ?? data_get($assignment, 'due_date');

                            $assignmentStatus = $plain(data_get($item, 'status', 'Upcoming'));

                            $assignmentStatusClass = match (strtolower($assignmentStatus)) {
                                'submitted', 'completed' => 'status-submitted',
                                'missing', 'overdue' => 'status-missing',
                                default => 'status-upcoming',
                            };
                        @endphp

                        <div class="assignment-item">
                            <h3>
                                <i class="fas fa-book-open" style="color:#2563eb;margin-right:6px;"></i>
                                {{ $assignmentTitle }}
                            </h3>

                            <div class="assignment-meta">
                                <div>
                                    <i class="fas fa-user-graduate"></i>
                                    Child: {{ $childName }}
                                </div>

                                <div>
                                    <i class="fas fa-book"></i>
                                    Subject: {{ $subjectName }}
                                </div>

                                <div>
                                    <i class="fas fa-calendar-alt"></i>
                                    Due: {{ $dueDate ? $formatDate($dueDate) : 'Not specified' }}
                                </div>
                            </div>

                            <span class="status {{ $assignmentStatusClass }}">
                                {{ ucfirst($assignmentStatus) }}
                            </span>
                        </div>
                    @empty
                        <p class="empty-state">
                            <i class="fas fa-clipboard-check"></i>
                            There are no upcoming assignments.
                        </p>
                    @endforelse
                </div>
            </article>

            {{-- ANNOUNCEMENTS --}}
            <article class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Important Announcement</h2>
                        <p class="panel-subtitle">Latest news and updates from the school</p>
                    </div>
                </div>

                @if ($latestAnnouncement)
                    <div class="announcement-box">
                        <h3>
                            <i class="fas fa-bullhorn"></i>
                            {{ data_get($latestAnnouncement, 'title', 'School Announcement') }}
                        </h3>

                        <p>
                            {{ data_get($latestAnnouncement, 'message') ??
                                (data_get($latestAnnouncement, 'content') ??
                                    (data_get($latestAnnouncement, 'body') ?? 'No announcement details are available.')) }}
                        </p>

                        <div class="announcement-meta">
                            @if (data_get($latestAnnouncement, 'created_at'))
                                <i class="fas fa-calendar-alt"></i>
                                Posted {{ $formatDate(data_get($latestAnnouncement, 'created_at')) }}
                            @endif

                            @if (data_get($latestAnnouncement, 'audience'))
                                · {{ ucfirst($plain(data_get($latestAnnouncement, 'audience'))) }}
                            @endif
                        </div>
                    </div>
                @else
                    <p class="empty-state">
                        <i class="fas fa-bullhorn"></i>
                        There are no announcements available at the moment.
                    </p>
                @endif
            </article>

        </section>

    </div>

    {{-- CHART.JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const performanceLabels = @json($performanceLabels ?? []);
            const performanceDatasets = @json($performanceDatasets ?? []);

            const presentPercentage = Number(@json($presentPercentage));
            const absentPercentage = Number(@json($absentPercentage));

            const performanceCanvas = document.getElementById('performanceChart');
            const attendanceCanvas = document.getElementById('attendanceChart');
            const performanceFilter = document.getElementById('performanceFilter');

            let performanceChart = null;

            // Academic performance chart
            if (performanceCanvas && typeof Chart !== 'undefined') {
                performanceChart = new Chart(performanceCanvas, {
                    type: 'line',

                    data: {
                        labels: performanceLabels,
                        datasets: performanceDatasets.map(function(dataset) {
                            return {
                                ...dataset,
                                fill: false,
                                tension: 0.35,
                                borderWidth: 3,
                                pointRadius: 4,
                                pointHoverRadius: 6
                            };
                        })
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        interaction: {
                            mode: 'index',
                            intersect: false
                        },

                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    padding: 18,
                                    font: {
                                        size: 11
                                    }
                                }
                            },

                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' +
                                            context.parsed.y + '%';
                                    }
                                }
                            }
                        },

                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    callback: function(value) {
                                        return value + '%';
                                    }
                                }
                            },

                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            // Filter performance by child
            if (performanceFilter && performanceChart) {
                performanceFilter.addEventListener('change', function() {
                    const selected = String(this.value);

                    performanceChart.data.datasets.forEach(function(dataset) {
                        const childId = String(
                            dataset.student_id ?? dataset.child_id ?? ''
                        );

                        dataset.hidden = selected !== 'both' && childId !== selected;
                    });

                    performanceChart.update();
                });
            }

            // Attendance chart
            if (attendanceCanvas && typeof Chart !== 'undefined') {
                const hasData = presentPercentage + absentPercentage > 0;

                new Chart(attendanceCanvas, {
                    type: 'doughnut',

                    data: {
                        labels: hasData ? ['Present', 'Absent'] : ['No data'],

                        datasets: [{
                            data: hasData ?
                                [
                                    Math.max(0, presentPercentage),
                                    Math.max(0, absentPercentage)
                                ] :
                                [1],

                            backgroundColor: hasData ?
                                ['#2563eb', '#f97316'] :
                                ['#e5e7eb'],

                            borderWidth: 0,
                            hoverOffset: hasData ? 6 : 0
                        }]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',

                        plugins: {
                            legend: {
                                display: false
                            },

                            tooltip: {
                                enabled: hasData,

                                callbacks: {
                                    label: function(context) {
                                        return context.label + ': ' +
                                            Number(context.parsed).toFixed(1) + '%';
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Expand and collapse recent activity
            const toggle = document.getElementById('activityToggle');
            const list = document.getElementById('activityList');

            if (toggle && list) {
                toggle.addEventListener('click', function() {
                    const open = list.classList.toggle('is-open');

                    toggle.innerHTML = open ?
                        'Show less <i class="fas fa-chevron-up"></i>' :
                        this.dataset.more + ' <i class="fas fa-chevron-down"></i>';
                });
            }
        });
    </script>

@endsection
