@extends($layout)
@section('title', 'Leave Request Details')

@section('content')

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined"
        rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: "Inter", Arial, sans-serif;
        }

        .leave-page {
            background: #f5f7fb;
            color: #1f2937;
            min-height: 100vh;
            padding: 28px;
        }

        .leave-page a {
            text-decoration: none;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 25px;
            font-weight: 700;
            margin: 0;
        }

        .page-header p {
            margin-top: 6px;
            color: #6b7280;
            font-size: 13px;
        }

        .header-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn .material-symbols-outlined {
            font-size: 18px;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-danger {
            background: #dc2626;
            color: #fff;
        }

        .btn-success {
            background: #15803d;
            color: #fff;
        }

        .btn-dark {
            background: #111827;
            color: #fff;
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .card-header h3 {
            font-size: 16px;
            font-weight: 600;
            margin: 0;
        }

        .card-body {
            padding: 24px;
        }

        .status {
            display: inline-flex;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fff7ed;
            color: #c2410c;
        }

        .status-approved {
            background: #dcfce7;
            color: #15803d;
        }

        .status-rejected {
            background: #fee2e2;
            color: #b91c1c;
        }

        .status-cancelled {
            background: #e5e7eb;
            color: #374151;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
        }

        .summary-box {
            padding: 18px;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
            border-radius: 10px;
            min-width: 0;
        }

        .summary-box label,
        .detail-item label {
            display: block;
            color: #6b7280;
            font-size: 11px;
            margin-bottom: 7px;
            text-transform: uppercase;
            font-weight: 700;
        }

        .summary-box strong {
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 40px;
        }

        .detail-item {
            padding: 17px 0;
            border-bottom: 1px solid #eef0f3;
            min-width: 0;
        }

        .detail-item strong {
            font-size: 14px;
            color: #1f2937;
            overflow-wrap: anywhere;
        }

        .priority {
            display: inline-flex;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .priority-low {
            background: #dcfce7;
            color: #15803d;
        }

        .priority-medium {
            background: #fef3c7;
            color: #92400e;
        }

        .priority-high {
            background: #fee2e2;
            color: #b91c1c;
        }

        .reason-text {
            font-size: 14px;
            line-height: 1.8;
            color: #4b5563;
            overflow-wrap: anywhere;
            white-space: pre-line;
        }

        .leave-period {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 20px;
        }

        .date-box {
            padding: 20px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            text-align: center;
        }

        .date-box span {
            display: block;
            color: #6b7280;
            font-size: 11px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .date-box strong {
            font-size: 15px;
        }

        .arrow {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .timeline {
            position: relative;
            padding-left: 35px;
        }

        .timeline::before {
            content: "";
            position: absolute;
            left: 8px;
            top: 5px;
            bottom: 5px;
            width: 2px;
            background: #e5e7eb;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 28px;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -35px;
            top: 2px;
            width: 18px;
            height: 18px;
            background: #2563eb;
            border: 4px solid #dbeafe;
            border-radius: 50%;
        }

        .timeline-item h4 {
            font-size: 13px;
            margin: 0 0 6px;
        }

        .timeline-item p {
            color: #6b7280;
            font-size: 12px;
            line-height: 1.6;
            margin: 0;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .page-footer {
            text-align: center;
            color: #9ca3af;
            font-size: 11px;
            padding: 20px 0;
        }

        .inline-form {
            display: inline-flex;
        }

        @media (max-width: 1000px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {
            .leave-page {
                padding: 18px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .leave-period {
                grid-template-columns: 1fr;
            }

            .arrow {
                margin: auto;
                transform: rotate(90deg);
            }
        }

        @media (max-width: 500px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .header-actions {
                width: 100%;
            }

            .btn {
                padding: 9px 11px;
            }

            .card-body {
                padding: 18px;
            }

            .card-header {
                padding: 16px 18px;
            }
        }

        @media print {

            .header-actions,
            .no-print,
            .alert {
                display: none !important;
            }

            .leave-page {
                padding: 0;
                background: #fff;
            }

            .card {
                border: 1px solid #ccc;
                break-inside: avoid;
            }
        }
    </style>

    @php
        $leaveType = $leaveRequest->leave_type;
        $priority = $leaveRequest->priority;
        $status = $leaveRequest->status;

        $typeValue = $leaveType instanceof \BackedEnum ? $leaveType->value : (string) $leaveType;

        $priorityValue = $priority instanceof \BackedEnum ? $priority->value : (string) $priority;

        $statusValue = strtolower($status instanceof \BackedEnum ? $status->value : (string) $status);

        $typeLabel =
            $leaveType instanceof \BackedEnum && method_exists($leaveType, 'label')
                ? $leaveType->label()
                : ucwords(str_replace('_', ' ', $typeValue));

        $priorityLabel =
            $priority instanceof \BackedEnum && method_exists($priority, 'label')
                ? $priority->label()
                : ucwords(str_replace('_', ' ', $priorityValue));

        $statusLabel =
            $status instanceof \BackedEnum && method_exists($status, 'label')
                ? $status->label()
                : ucwords(str_replace('_', ' ', $statusValue));

        $staffName = trim(($leaveRequest->user?->first_name ?? '') . ' ' . ($leaveRequest->user?->last_name ?? ''));

        if ($staffName === '') {
            $staffName = $leaveRequest->user?->name ?? ($leaveRequest->user?->email ?? 'Unknown staff member');
        }

        $startDate = $leaveRequest->start_date;
        $endDate = $leaveRequest->end_date;

        $duration =
            $startDate && $endDate
                ? \Illuminate\Support\Carbon::parse($startDate)->diffInDays(
                        \Illuminate\Support\Carbon::parse($endDate),
                    ) + 1
                : null;

        $isAdmin = auth()->user()?->isAdmin() ?? false;
        $isPending = method_exists($leaveRequest, 'isPending')
            ? $leaveRequest->isPending()
            : $statusValue === 'pending';
    @endphp

    <div class="leave-page">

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

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Please check the following:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="page-header">
            <div>
                <h1>Leave Request Details</h1>
                <p>View complete information about this staff leave request.</p>
            </div>

            <div class="header-actions">
                <a href="{{ route($leaveRoutePrefix . '.leaves.index') }}" class="btn btn-secondary">
                    <span class="material-symbols-outlined">arrow_back</span>
                    Back
                </a>

                <button type="button" class="btn btn-dark no-print" onclick="window.print()">
                    <span class="material-symbols-outlined">print</span>
                    Print
                </button>

                @if ($isPending)
                    <a href="{{ route($leaveRoutePrefix . '.leaves.edit', $leaveRequest) }}" class="btn btn-primary">
                        <span class="material-symbols-outlined">edit</span>
                        Edit
                    </a>
                @endif

            </div>
        </div>

        {{-- Request summary --}}
        <div class="card">
            <div class="card-header">
                <h3>Request Summary</h3>

                <span class="status status-{{ $statusValue }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <div class="card-body">
                <div class="summary-grid">
                    <div class="summary-box">
                        <label>Request ID</label>
                        <strong>#{{ $leaveRequest->id }}</strong>
                    </div>

                    <div class="summary-box">
                        <label>Staff Member</label>
                        <strong>{{ $staffName }}</strong>
                    </div>

                    <div class="summary-box">
                        <label>Leave Type</label>
                        <strong>{{ $typeLabel }}</strong>
                    </div>

                    <div class="summary-box">
                        <label>Duration</label>
                        <strong>
                            {{ $duration !== null ? $duration . ' ' . ($duration === 1 ? 'Day' : 'Days') : 'Not specified' }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Staff and leave information --}}
        <div class="card">
            <div class="card-header">
                <h3>Staff & Leave Information</h3>
            </div>

            <div class="card-body">
                <div class="details-grid">
                    <div class="detail-item">
                        <label>Staff Name</label>
                        <strong>{{ $staffName }}</strong>
                    </div>

                    <div class="detail-item">
                        <label>Staff Email</label>
                        <strong>{{ $leaveRequest->user?->email ?? 'Not available' }}</strong>
                    </div>

                    <div class="detail-item">
                        <label>Leave Type</label>
                        <strong>{{ $typeLabel }}</strong>
                    </div>

                    <div class="detail-item">
                        <label>Priority</label>
                        <strong>
                            <span class="priority priority-{{ strtolower($priorityValue) }}">
                                {{ $priorityLabel }}
                            </span>
                        </strong>
                    </div>

                    <div class="detail-item">
                        <label>Status</label>
                        <strong>
                            <span class="status status-{{ $statusValue }}">
                                {{ $statusLabel }}
                            </span>
                        </strong>
                    </div>

                    <div class="detail-item">
                        <label>Submitted On</label>
                        <strong>
                            {{ $leaveRequest->created_at?->format('F j, Y \a\t g:i A') ?? 'Not available' }}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <label>Request ID</label>
                        <strong>#{{ $leaveRequest->id }}</strong>
                    </div>

                    <div class="detail-item">
                        <label>Last Updated</label>
                        <strong>
                            {{ $leaveRequest->updated_at?->format('F j, Y \a\t g:i A') ?? 'Not available' }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Leave period --}}
        <div class="card">
            <div class="card-header">
                <h3>Leave Period</h3>
            </div>

            <div class="card-body">
                <div class="leave-period">
                    <div class="date-box">
                        <span>Start Date</span>
                        <strong>
                            {{ $startDate ? \Illuminate\Support\Carbon::parse($startDate)->format('F j, Y') : 'Not specified' }}
                        </strong>
                    </div>

                    <div class="arrow">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </div>

                    <div class="date-box">
                        <span>End Date</span>
                        <strong>
                            {{ $endDate ? \Illuminate\Support\Carbon::parse($endDate)->format('F j, Y') : 'Not specified' }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Reason --}}
        <div class="card">
            <div class="card-header">
                <h3>Reason for Leave</h3>
            </div>

            <div class="card-body">
                <p class="reason-text">{{ $leaveRequest->reason ?: 'No reason provided.' }}</p>
            </div>
        </div>

        {{-- Additional notes --}}
        @if (!empty($leaveRequest->notes))
            <div class="card">
                <div class="card-header">
                    <h3>Additional Notes</h3>
                </div>

                <div class="card-body">
                    <p class="reason-text">{{ $leaveRequest->notes }}</p>
                </div>
            </div>
        @endif

        {{-- Request timeline --}}
        <div class="card">
            <div class="card-header">
                <h3>Request Timeline</h3>
            </div>

            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h4>Leave Request Submitted</h4>
                        <p>
                            {{ $leaveRequest->created_at?->format('F j, Y \a\t g:i A') ?? 'Submission date unavailable' }}
                        </p>
                    </div>

                    @if ($startDate && $endDate)
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <h4>Requested Leave Period</h4>
                            <p>
                                {{ \Illuminate\Support\Carbon::parse($startDate)->format('F j, Y') }}
                                to
                                {{ \Illuminate\Support\Carbon::parse($endDate)->format('F j, Y') }}
                            </p>
                        </div>
                    @endif

                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <h4>Current Status: {{ $statusLabel }}</h4>
                        <p>
                            @switch($statusValue)
                                @case('pending')
                                    This request is waiting for an administrator's decision.
                                @break

                                @case('approved')
                                    This leave request has been approved.
                                @break

                                @case('rejected')
                                    This leave request has been rejected.
                                @break

                                @case('cancelled')
                                    This leave request has been cancelled.
                                @break

                                @default
                                    Current request status: {{ $statusLabel }}.
                            @endswitch
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Admin approval actions --}}
        @if ($isAdmin && $isPending)
            <div class="card no-print">
                <div class="card-header">
                    <h3>Review Leave Request</h3>
                </div>

                <div class="card-body">
                    <p class="reason-text" style="margin-bottom: 18px;">
                        Review the request details before approving or rejecting this leave request.
                    </p>

                    <div class="header-actions">
                        <form class="inline-form" action="{{ route($leaveRoutePrefix . '.leaves.approve', $leaveRequest) }}"
                            method="POST" onsubmit="return confirm('Approve this leave request?')">
                            @csrf

                            <button type="submit" class="btn btn-success">
                                <span class="material-symbols-outlined">check_circle</span>
                                Approve Request
                            </button>
                        </form>

                        <form class="inline-form" action="{{ route($leaveRoutePrefix . '.leaves.reject', $leaveRequest) }}"
                            method="POST" onsubmit="return confirm('Reject this leave request?')">
                            @csrf

                            <button type="submit" class="btn btn-danger">
                                <span class="material-symbols-outlined">cancel</span>
                                Reject Request
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        @if (! $isAdmin && $leaveRequest->canBeCancelled())
            <div class="card no-print">
                <div class="card-body">
                    <form action="{{ route($leaveRoutePrefix . '.leaves.cancel', $leaveRequest) }}" method="POST"
                        onsubmit="return confirm('Cancel this leave request?')">
                        @csrf
                        <button type="submit" class="btn btn-danger">Cancel Request</button>
                    </form>
                </div>
            </div>
        @endif

        <div class="page-footer">
            BANG HS Staff Management System &copy; {{ now()->year }}
        </div>

    </div>

@endsection
