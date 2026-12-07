@extends($layout)

@section('title', 'Leave Requests')

@section('content')

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .leave-index,
        .leave-index * {
            box-sizing: border-box;
            font-family: "Inter", sans-serif;
        }

        /* Keep Font Awesome's own font on icons */
        .leave-index .fa-solid,
        .leave-index .fas {
            font-family: "Font Awesome 6 Free" !important;
            font-weight: 900;
        }

        .leave-index {
            width: 100%;
            padding: 28px;
            color: #1f2937;
        }

        .leave-index .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 25px;
        }

        .leave-index .page-header h1 {
            font-size: 25px;
            margin: 0 0 6px;
        }

        .leave-index .page-header p {
            color: #64748b;
            font-size: 13px;
            margin: 0;
        }

        .leave-index .btn {
            border: 0;
            border-radius: 7px;
            padding: 11px 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .leave-index .btn-primary {
            background: #2563eb;
            color: white;
        }

        .leave-index .btn-primary:hover {
            background: #1d4ed8;
        }

        .leave-index .btn-secondary {
            background: #f1f5f9;
            color: #334155;
        }

        .leave-index .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .leave-index .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .leave-index .stat-card p {
            color: #64748b;
            font-size: 12px;
            margin: 0 0 8px;
        }

        .leave-index .stat-card h2 {
            font-size: 25px;
            margin: 0;
        }

        .leave-index .stat-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .leave-index .filter-card {
            background: white;
            border: 1px solid #e5e7eb;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .leave-index .filters {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 12px;
        }

        .leave-index .input-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
            color: #475569;
        }

        .leave-index .input-group input,
        .leave-index .input-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dbe1e8;
            border-radius: 7px;
            outline: none;
            background: white;
            font-size: 13px;
            min-width: 0;
        }

        .leave-index .input-group input:focus,
        .leave-index .input-group select:focus {
            border-color: #2563eb;
        }

        .leave-index .filter-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 15px;
        }

        .leave-index .table-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .leave-index .table-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .leave-index .table-header h3 {
            font-size: 16px;
            margin: 0;
        }

        .leave-index .table-header span {
            color: #64748b;
            font-size: 12px;
        }

        .leave-index .table-wrapper {
            overflow-x: auto;
        }

        .leave-index table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        .leave-index th,
        .leave-index td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #eef0f3;
            font-size: 13px;
            vertical-align: middle;
        }

        .leave-index th {
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            background: #f8fafc;
            white-space: nowrap;
        }

        .leave-index .staff {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .leave-index .staff-avatar {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
        }

        .leave-index .staff-name strong {
            display: block;
            font-size: 13px;
        }

        .leave-index .staff-name small {
            color: #64748b;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .leave-index .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .leave-index .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .leave-index .approved {
            background: #dcfce7;
            color: #166534;
        }

        .leave-index .rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .leave-index .cancelled {
            background: #e5e7eb;
            color: #374151;
        }

        .leave-index .high {
            background: #fee2e2;
            color: #991b1b;
        }

        .leave-index .medium {
            background: #fef3c7;
            color: #92400e;
        }

        .leave-index .low {
            background: #dcfce7;
            color: #166534;
        }

        .leave-index .actions {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .leave-index .action-btn {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            border: 1px solid #e2e8f0;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            text-decoration: none;
        }

        .leave-index .action-btn:hover {
            background: #f1f5f9;
        }

        .leave-index .action-btn.delete:hover {
            color: #dc2626;
            background: #fef2f2;
        }

        .leave-index .action-btn i {
            font-size: 13px;
        }

        .leave-index .inline-form {
            display: inline-flex;
            margin: 0;
        }

        .leave-index .empty {
            text-align: center;
            padding: 45px 20px;
            color: #64748b;
        }

        .leave-index .empty i {
            display: block;
            font-size: 38px;
            margin-bottom: 12px;
        }

        .leave-index .alert {
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .leave-index .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .leave-index .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .leave-index .pagination {
            padding: 18px 20px;
        }

        .leave-index .pagination nav p {
            font-size: 12px;
            color: #64748b;
        }

        @media(max-width: 1100px) {
            .leave-index .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .leave-index .filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 768px) {
            .leave-index {
                padding: 18px;
            }

            .leave-index .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .leave-index .page-header h1 {
                font-size: 22px;
            }

            .leave-index .table-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media(max-width: 520px) {

            .leave-index .stats,
            .leave-index .filters {
                grid-template-columns: 1fr;
            }

            .leave-index .stat-card h2 {
                font-size: 22px;
            }

            .leave-index .filter-actions {
                justify-content: stretch;
            }

            .leave-index .filter-actions .btn {
                flex: 1;
            }
        }
    </style>

    @php
        $enumValue = static function ($value) {
            return $value instanceof \BackedEnum ? $value->value : $value;
        };

        $enumLabel = static function ($value) {
            if ($value instanceof \BackedEnum) {
                return method_exists($value, 'label')
                    ? $value->label()
                    : \Illuminate\Support\Str::headline($value->value);
            }

            return \Illuminate\Support\Str::headline((string) $value);
        };

        $statusClass = static function ($value) use ($enumValue) {
            return match (strtolower((string) $enumValue($value))) {
                'pending' => 'pending',
                'approved' => 'approved',
                'rejected' => 'rejected',
                'cancelled', 'canceled' => 'cancelled',
                default => 'cancelled',
            };
        };

        $priorityClass = static function ($value) use ($enumValue) {
            return match (strtolower((string) $enumValue($value))) {
                'high', 'urgent' => 'high',
                'medium', 'normal' => 'medium',
                'low' => 'low',
                default => 'medium',
            };
        };

        $currentUserIsAdmin = auth()->user()?->isAdmin() ?? false;

        $totalRequests = $leaveRequests->total();

        $pendingCount = $leaveRequests
            ->getCollection()
            ->filter(fn($item) => strtolower((string) $item->getRawOriginal('status')) === 'pending')
            ->count();

        $approvedCount = $leaveRequests
            ->getCollection()
            ->filter(fn($item) => strtolower((string) $item->getRawOriginal('status')) === 'approved')
            ->count();

        $rejectedCount = $leaveRequests
            ->getCollection()
            ->filter(fn($item) => strtolower((string) $item->getRawOriginal('status')) === 'rejected')
            ->count();

    @endphp

    <div class="leave-index">

        <div class="page-header">
            <div>
                <h1>Leave Requests</h1>
                <p>Manage and review leave applications.</p>
            </div>

            <a href="{{ route($leaveRoutePrefix . '.leaves.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i>
                New Leave Request
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="stats">

            <div class="stat-card">
                <div>
                    <p>Total Requests</p>
                    <h2>{{ $totalRequests }}</h2>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <p>Pending on This Page</p>
                    <h2>{{ $pendingCount }}</h2>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <p>Approved on This Page</p>
                    <h2>{{ $approvedCount }}</h2>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <p>Rejected on This Page</p>
                    <h2>{{ $rejectedCount }}</h2>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
            </div>

        </div>

        {{-- Search and filters --}}
        <div class="filter-card">
            <form action="{{ route($leaveRoutePrefix . '.leaves.index') }}" method="GET">

                <div class="filters">

                    <div class="input-group">
                        <label for="search">Search</label>
                        <input type="search" id="search" name="search" value="{{ request('search') }}"
                            placeholder="Search reason, staff name or email...">
                    </div>

                    <div class="input-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="">All Statuses</option>

                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                                    {{ $enumLabel($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-group">
                        <label for="leave_type">Leave Type</label>
                        <select id="leave_type" name="leave_type">
                            <option value="">All Types</option>

                            @foreach ($leaveTypes as $leaveType)
                                <option value="{{ $leaveType->value }}" @selected(request('leave_type') === $leaveType->value)>
                                    {{ $enumLabel($leaveType) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-group">
                        <label for="priority">Priority</label>
                        <select id="priority" name="priority">
                            <option value="">All Priorities</option>

                            @foreach ($priorities as $priority)
                                <option value="{{ $priority->value }}" @selected(request('priority') === $priority->value)>
                                    {{ $enumLabel($priority) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="filter-actions">
                    <a href="{{ route($leaveRoutePrefix . '.leaves.index') }}" class="btn btn-secondary">
                        Clear Filters
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-filter"></i>
                        Apply Filters
                    </button>
                </div>

            </form>
        </div>

        {{-- Leave requests table --}}
        <div class="table-card">

            <div class="table-header">
                <h3>Leave Applications</h3>
                <span>
                    {{ $leaveRequests->total() }}
                    request{{ $leaveRequests->total() === 1 ? '' : 's' }} found
                </span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Staff</th>
                            <th>Leave Type</th>
                            <th>Period</th>
                            <th>Days</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($leaveRequests as $leaveRequest)
                            @php
                                $staff = $leaveRequest->user;

                                $staffName = trim(($staff?->first_name ?? '') . ' ' . ($staff?->last_name ?? ''));

                                if ($staffName === '') {
                                    $staffName = $staff?->email ?? 'User #' . $leaveRequest->user_id;
                                }

                                $initials = collect(preg_split('/\s+/', $staffName, -1, PREG_SPLIT_NO_EMPTY))
                                    ->map(fn($part) => mb_substr($part, 0, 1))
                                    ->take(2)
                                    ->implode('');

                                $typeValue = $enumValue($leaveRequest->leave_type);
                                $priorityValue = $enumValue($leaveRequest->priority);
                                $statusValue = $enumValue($leaveRequest->status);

                                $start = $leaveRequest->start_date
                                    ? \Illuminate\Support\Carbon::parse($leaveRequest->start_date)
                                    : null;

                                $end = $leaveRequest->end_date
                                    ? \Illuminate\Support\Carbon::parse($leaveRequest->end_date)
                                    : null;
                            @endphp

                            <tr>
                                <td>
                                    <div class="staff">
                                        <div class="staff-avatar">
                                            {{ mb_strtoupper($initials ?: '?') }}
                                        </div>

                                        <div class="staff-name">
                                            <strong>{{ $staffName }}</strong>
                                            <small>
                                                {{ $staff?->email ?? 'User ID: ' . $leaveRequest->user_id }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <strong>{{ $enumLabel($leaveRequest->leave_type) }}</strong>
                                </td>

                                <td>
                                    @if ($start)
                                        {{ $start->format('d M Y') }}
                                        <br>
                                        <small style="color:#64748b;">
                                            to {{ $end?->format('d M Y') ?? 'Not specified' }}
                                        </small>
                                    @else
                                        <span style="color:#64748b;">Dates unavailable</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($start && $end && $end->greaterThanOrEqualTo($start))
                                        {{ $start->diffInDays($end) + 1 }}
                                        day{{ $start->diffInDays($end) + 1 === 1 ? '' : 's' }}
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    <span class="badge {{ $priorityClass($leaveRequest->priority) }}">
                                        {{ $enumLabel($leaveRequest->priority) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge {{ $statusClass($leaveRequest->status) }}">
                                        {{ $enumLabel($leaveRequest->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">

                                        <a href="{{ route($leaveRoutePrefix . '.leaves.show', $leaveRequest) }}"
                                            class="action-btn" title="View request" aria-label="View request">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        @if ($leaveRequest->isPending())
                                            <a href="{{ route($leaveRoutePrefix . '.leaves.edit', $leaveRequest) }}"
                                                class="action-btn" title="Edit request" aria-label="Edit request">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        @endif

                                        @if ($currentUserIsAdmin && $leaveRequest->isPending())
                                            <form class="inline-form"
                                                action="{{ route($leaveRoutePrefix . '.leaves.approve', $leaveRequest) }}"
                                                method="POST" onsubmit="return confirm('Approve this leave request?');">
                                                @csrf
                                                <button type="submit" class="action-btn" title="Approve request"
                                                    aria-label="Approve request">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>

                                            <form class="inline-form"
                                                action="{{ route($leaveRoutePrefix . '.leaves.reject', $leaveRequest) }}"
                                                method="POST" onsubmit="return confirm('Reject this leave request?');">
                                                @csrf
                                                <button type="submit" class="action-btn" title="Reject request"
                                                    aria-label="Reject request">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if ((int) $leaveRequest->user_id === (int) auth()->id() && $leaveRequest->canBeCancelled())
                                            <form class="inline-form"
                                                action="{{ route($leaveRoutePrefix . '.leaves.cancel', $leaveRequest) }}"
                                                method="POST" onsubmit="return confirm('Cancel this leave request?');">
                                                @csrf
                                                <button type="submit" class="action-btn" title="Cancel request"
                                                    aria-label="Cancel request">
                                                    <i class="fa-solid fa-calendar-xmark"></i>
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty">
                                        <i class="fa-solid fa-calendar-xmark"></i>
                                        <p>No leave requests found.</p>
                                        <p style="font-size:12px;margin-top:6px;">
                                            Try changing your search or filters.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($leaveRequests->hasPages())
                <div class="pagination">
                    {{ $leaveRequests->onEachSide(1)->links() }}
                </div>
            @endif

        </div>
    </div>

@endsection
