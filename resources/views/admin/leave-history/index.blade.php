@extends($layout)

@section('title', 'Staff Leave History')

@section('content')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .leave-history-page {
            font-family: "Inter", sans-serif;
            color: #1f2937;
            background: #f5f7fb;
            min-height: 100vh;
            padding: 1rem;
        }

        .leave-history-page * {
            box-sizing: border-box;
        }

        .leave-history-page a {
            text-decoration: none;
            color: inherit;
        }

        .leave-history-page button,
        .leave-history-page input,
        .leave-history-page select {
            font: inherit;
        }

        .leave-history-page .content {
            padding: 30px;
        }

        .leave-history-page .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 25px;
        }

        .leave-history-page .page-header h1 {
            font-size: 25px;
            color: #111827;
            margin: 0 0 6px;
        }

        .leave-history-page .page-header p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.6;
        }

        .leave-history-page .selector-card,
        .leave-history-page .filter-card,
        .leave-history-page .table-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 22px;
        }

        .leave-history-page .selector-card {
            padding: 22px;
        }

        .leave-history-page .selector-header {
            margin-bottom: 18px;
        }

        .leave-history-page .selector-header h2 {
            font-size: 15px;
            color: #111827;
            margin: 0 0 5px;
        }

        .leave-history-page .selector-header p {
            color: #6b7280;
            font-size: 11px;
            line-height: 1.6;
        }

        .leave-history-page .filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            align-items: end;
        }

        .leave-history-page .form-group label {
            display: block;
            color: #374151;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .leave-history-page .form-control {
            width: 100%;
            min-height: 42px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 10px 12px;
            outline: none;
            background: white;
            color: #374151;
            font-size: 12px;
        }

        .leave-history-page .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, .08);
        }

        .leave-history-page .filter-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .leave-history-page .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 40px;
            padding: 10px 16px;
            border-radius: 7px;
            border: 1px solid transparent;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .leave-history-page .btn-primary {
            background: #2563eb;
            color: white;
        }

        .leave-history-page .btn-primary:hover {
            background: #1d4ed8;
        }

        .leave-history-page .btn-secondary {
            background: white;
            color: #374151;
            border-color: #d1d5db;
        }

        .leave-history-page .btn-secondary:hover {
            background: #f9fafb;
        }

        .leave-history-page .table-card {
            overflow: hidden;
        }

        .leave-history-page .table-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .leave-history-page .table-header h2 {
            font-size: 15px;
            margin: 0;
        }

        .leave-history-page .record-count {
            color: #6b7280;
            font-size: 11px;
        }

        .leave-history-page .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .leave-history-page table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        .leave-history-page th {
            background: #f9fafb;
            color: #6b7280;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 14px 16px;
            white-space: nowrap;
        }

        .leave-history-page td {
            border-top: 1px solid #f0f1f3;
            padding: 15px 16px;
            font-size: 11px;
            vertical-align: top;
        }

        .leave-history-page tbody tr:hover td {
            background: #fafafa;
        }

        .leave-history-page .person-name {
            font-weight: 600;
            color: #111827;
            margin-bottom: 4px;
        }

        .leave-history-page .muted {
            color: #6b7280;
            font-size: 10px;
            line-height: 1.6;
            overflow-wrap: anywhere;
            white-space: normal;
            max-width: 240px;
        }

        .leave-history-page .status {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        .leave-history-page .status-approved {
            background: #dcfce7;
            color: #15803d;
        }

        .leave-history-page .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .leave-history-page .status-rejected {
            background: #fee2e2;
            color: #b91c1c;
        }

        .leave-history-page .status-cancelled {
            background: #f3f4f6;
            color: #4b5563;
        }

        .leave-history-page .status-default {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .leave-history-page .action-label {
            font-weight: 600;
            color: #374151;
        }

        .leave-history-page .view-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 8px 11px;
            border-radius: 6px;
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 10px;
            font-weight: 600;
        }

        .leave-history-page .view-btn:hover {
            background: #dbeafe;
        }

        .leave-history-page .empty-state {
            padding: 55px 20px;
            text-align: center;
        }

        .leave-history-page .empty-icon {
            width: 52px;
            height: 52px;
            background: #f3f4f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            font-size: 22px;
        }

        .leave-history-page .empty-state h3 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .leave-history-page .empty-state p {
            color: #6b7280;
            font-size: 11px;
            line-height: 1.7;
        }

        .leave-history-page .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .leave-history-page .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .leave-history-page .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .leave-history-page .pagination-wrap {
            padding: 18px 20px;
            border-top: 1px solid #e5e7eb;
        }

        .leave-history-page .pagination-wrap nav p {
            font-size: 11px;
            color: #6b7280;
        }

        .leave-history-page .pagination-wrap nav a,
        .leave-history-page .pagination-wrap nav span {
            font-size: 12px;
        }

        @media (max-width: 1000px) {
            .leave-history-page .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .leave-history-page {
                padding: 0;
            }

            .leave-history-page .content {
                padding: 18px;
            }

            .leave-history-page .page-header h1 {
                font-size: 21px;
            }

            .leave-history-page .selector-card {
                padding: 18px;
            }

            .leave-history-page .filter-grid {
                grid-template-columns: 1fr;
            }

            .leave-history-page .filter-actions .btn {
                flex: 1;
            }

            .leave-history-page .table-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    @php
        $formatEnum = function ($value) {
            if ($value instanceof \BackedEnum) {
                $value = $value->value;
            }

            return \Illuminate\Support\Str::headline(str_replace('_', ' ', (string) ($value ?? 'N/A')));
        };

        $statusClass = function ($value) {
            if ($value instanceof \BackedEnum) {
                $value = $value->value;
            }

            return match (strtolower((string) $value)) {
                'approved' => 'status-approved',
                'pending' => 'status-pending',
                'rejected', 'declined' => 'status-rejected',
                'cancelled', 'canceled' => 'status-cancelled',
                default => 'status-default',
            };
        };
    @endphp

    <div class="leave-history-page">
        <main class="main">
            <section class="content">

                {{-- Page heading --}}
                <div class="page-header">
                    <div>
                        <h1>Staff Leave History</h1>
                        <p>
                            Review changes made to staff leave requests,
                            including status updates, actions, and remarks.
                        </p>
                    </div>
                </div>

                {{-- Flash messages --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Search and filters --}}
                <div class="selector-card">
                    <div class="selector-header">
                        <h2>Search and Filter History</h2>
                        <p>
                            Search by action, remarks, staff name, or email.
                            Narrow the results by staff member, status, leave type,
                            or action date.
                        </p>
                    </div>

                    <form action="{{ route($leaveRoutePrefix . '.leave-history.index') }}" method="GET">
                        <div class="filter-grid">

                            <div class="form-group">
                                <label for="search">Search Records</label>
                                <input type="search" id="search" name="search" class="form-control"
                                    value="{{ request('search') }}" placeholder="Action, remarks, name, email...">
                            </div>

                            @if ($isAdmin)
                                <div class="form-group">
                                    <label for="user_id">Staff User ID</label>
                                    <input type="number" id="user_id" name="user_id" class="form-control" min="1"
                                        value="{{ request('user_id') }}" placeholder="Enter staff user ID">
                                </div>
                            @endif

                            <div class="form-group">
                                <label for="leave_type">Leave Type</label>
                                <select id="leave_type" name="leave_type" class="form-control">
                                    <option value="">All Leave Types</option>

                                    @foreach ($leaveTypes as $leaveType)
                                        @php
                                            $typeValue =
                                                $leaveType instanceof \BackedEnum
                                                    ? $leaveType->value
                                                    : (string) $leaveType;

                                            $typeLabel = method_exists($leaveType, 'label')
                                                ? $leaveType->label()
                                                : $formatEnum($typeValue);
                                        @endphp

                                        <option value="{{ $typeValue }}" @selected((string) request('leave_type') === (string) $typeValue)>
                                            {{ $typeLabel }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="to_status">Resulting Status</label>
                                <select id="to_status" name="to_status" class="form-control">
                                    <option value="">All Statuses</option>

                                    @foreach ($statuses as $status)
                                        @php
                                            $statusValue =
                                                $status instanceof \BackedEnum ? $status->value : (string) $status;

                                            $statusLabel = method_exists($status, 'label')
                                                ? $status->label()
                                                : $formatEnum($statusValue);
                                        @endphp

                                        <option value="{{ $statusValue }}" @selected((string) request('to_status') === (string) $statusValue)>
                                            {{ $statusLabel }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="from_date">Action From</label>
                                <input type="date" id="from_date" name="from_date" class="form-control"
                                    value="{{ request('from_date') }}">
                            </div>

                            <div class="form-group">
                                <label for="to_date">Action To</label>
                                <input type="date" id="to_date" name="to_date" class="form-control"
                                    value="{{ request('to_date') }}">
                            </div>

                        </div>

                        <div class="filter-actions">
                            <button type="submit" class="btn btn-primary">
                                Apply Filters
                            </button>

                            <a href="{{ route($leaveRoutePrefix . '.leave-history.index') }}" class="btn btn-secondary">
                                Clear Filters
                            </a>
                        </div>
                    </form>
                </div>

                {{-- History table --}}
                <div class="table-card">

                    <div class="table-header">
                        <h2>Leave History Records</h2>

                        <span class="record-count">
                            Showing {{ $histories->firstItem() ?? 0 }}
                            – {{ $histories->lastItem() ?? 0 }}
                            of {{ $histories->total() }} records
                        </span>
                    </div>

                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Action Date</th>
                                    <th>Staff Member</th>
                                    <th>Leave Type</th>
                                    <th>Action</th>
                                    <th>Previous Status</th>
                                    <th>Resulting Status</th>
                                    <th>Performed By</th>
                                    <th>Remarks</th>
                                    <th>Details</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($histories as $history)
                                    @php
                                        $staff = $history->user;
                                        $performer = $history->performer;
                                        $leaveRequest = $history->leaveRequest;

                                        $staffName = $staff
                                            ? trim(($staff->first_name ?? '') . ' ' . ($staff->last_name ?? ''))
                                            : 'User unavailable';

                                        if ($staffName === '' && $staff) {
                                            $staffName = $staff->email ?? 'User unavailable';
                                        }

                                        $performerName = $performer
                                            ? trim(($performer->first_name ?? '') . ' ' . ($performer->last_name ?? ''))
                                            : 'Not available';

                                        if ($performerName === '' && $performer) {
                                            $performerName = $performer->email ?? 'Not available';
                                        }

                                        $leaveTypeValue = $history->leave_type ?? $leaveRequest?->leave_type;

                                        $actionLabel = $formatEnum($history->action);
                                    @endphp

                                    <tr>
                                        <td>
                                            <div class="person-name">
                                                {{ $history->created_at?->format('d M Y') ?? 'N/A' }}
                                            </div>

                                            <div class="muted">
                                                {{ $history->created_at?->format('h:i A') ?? '' }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="person-name">
                                                {{ $staffName }}
                                            </div>

                                            <div class="muted">
                                                {{ $staff->email ?? 'No email available' }}
                                            </div>

                                            <div class="muted">
                                                User ID: {{ $history->user_id ?? 'N/A' }}
                                            </div>
                                        </td>

                                        <td>
                                            <span class="leave-name">
                                                {{ $formatEnum($leaveTypeValue) }}
                                            </span>

                                            @if ($leaveRequest)
                                                <div class="muted">
                                                    Leave Request #{{ $leaveRequest->id }}
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="action-label">
                                                {{ $actionLabel }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($history->from_status !== null)
                                                <span class="status {{ $statusClass($history->from_status) }}">
                                                    {{ $formatEnum($history->from_status) }}
                                                </span>
                                            @else
                                                <span class="muted">N/A</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($history->to_status !== null)
                                                <span class="status {{ $statusClass($history->to_status) }}">
                                                    {{ $formatEnum($history->to_status) }}
                                                </span>
                                            @else
                                                <span class="muted">N/A</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="person-name">
                                                {{ $performerName }}
                                            </div>

                                            <div class="muted">
                                                {{ $performer->email ?? '' }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="muted">
                                                {{ $history->remarks ?: 'No remarks recorded.' }}
                                            </div>
                                        </td>

                                        <td>
                                            @if ($history->leaveRequest)
                                                <a href="{{ route($leaveRoutePrefix . '.leaves.show', $history->leaveRequest) }}" class="view-btn">
                                                    View request
                                                </a>
                                            @else
                                                <span class="muted">Request unavailable</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9">
                                            <div class="empty-state">
                                                <div class="empty-icon">📋</div>

                                                <h3>No Leave History Found</h3>

                                                <p>
                                                    No history records match your current filters.
                                                    Try changing your search or clearing the filters.
                                                </p>

                                                <a href="{{ route($leaveRoutePrefix . '.leave-history.index') }}"
                                                    class="btn btn-secondary" style="margin-top: 16px;">
                                                    View All Records
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($histories->hasPages())
                        <div class="pagination-wrap">
                            {{ $histories->onEachSide(1)->links() }}
                        </div>
                    @endif

                </div>

            </section>
        </main>
    </div>

@endsection
