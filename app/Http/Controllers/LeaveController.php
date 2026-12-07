<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\LeavePriority;
use App\Enums\LeaveStatus;
use App\Enums\LeaveType;
use App\Enums\UserRole;
use App\Http\Requests\StoreLeaveRequest;
use App\Models\LeaveRequest;
use App\Notifications\LeaveApprovedNotification;
use App\Notifications\LeaveRejectedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeaveController extends Controller
{
    /**
     * Display leave requests with search and filters.
     */
    public function index(Request $request): View
    {
        $query = LeaveRequest::with('user')
            ->latest('id');
        $user = Auth::user();

        if ($user->hasAnyRole(UserRole::Accountant, UserRole::Teacher, UserRole::Staff)) {
            $user->unreadNotifications()
                ->whereIn('type', [
                    LeaveApprovedNotification::class,
                    LeaveRejectedNotification::class,
                ])
                ->update([
                    'read_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery
                            ->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('leave_type')) {
            $type = LeaveType::tryFrom($request->input('leave_type'));

            if ($type !== null) {
                $query->where('leave_type', $type);
            }
        }

        if ($request->filled('priority')) {
            $priority = LeavePriority::tryFrom(
                $request->input('priority')
            );

            if ($priority !== null) {
                $query->where('priority', $priority);
            }
        }

        if ($request->filled('status')) {
            $status = LeaveStatus::tryFrom($request->input('status'));

            if ($status !== null) {
                $query->where('status', $status);
            }
        }

        $leaveRequests = $query
            ->paginateForIndex(15)
            ->withQueryString();

        return view('admin.leaves.index', [
            'leaveRequests' => $leaveRequests,
            'leaveTypes' => LeaveType::cases(),
            'priorities' => LeavePriority::cases(),
            'statuses' => LeaveStatus::cases(),
            'layout' => $this->layout(),
            'leaveRoutePrefix' => $this->routePrefix(),
        ]);
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        return view('admin.leaves.create', [
            'leaveTypes' => LeaveType::cases(),
            'priorities' => LeavePriority::cases(),
            'layout' => $this->layout(),
            'leaveRoutePrefix' => $this->routePrefix(),
        ]);
    }

    /**
     * Store a leave request.
     */
    public function store(
        StoreLeaveRequest $request
    ): RedirectResponse {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['status'] = LeaveStatus::Pending;

        $leaveRequest = DB::transaction(function () use ($data) {
            $leaveRequest = LeaveRequest::create($data);
            $this->recordHistory($leaveRequest, 'submitted', null, 'Leave request submitted.');

            return $leaveRequest;
        });

        return redirect()
            ->route($this->routePrefix().'.leaves.show', $leaveRequest)
            ->with('success', 'Leave request submitted successfully.');
    }

    /**
     * Display a leave request.
     */
    public function show(LeaveRequest $leaveRequest): View
    {
        $this->authorizeLeaveRequest($leaveRequest);

        $leaveRequest->load('user');

        return view('admin.leaves.show', [
            'leaveRequest' => $leaveRequest,
            'layout' => $this->layout(),
            'leaveRoutePrefix' => $this->routePrefix(),
        ]);
    }

    /**
     * Show the edit form.
     */
    public function edit(LeaveRequest $leaveRequest): View
    {
        $this->authorizeLeaveRequest($leaveRequest);

        if (! $leaveRequest->isPending()) {
            abort(403, 'Only pending leave requests can be edited.');
        }

        return view('admin.leaves.edit', [
            'leaveRequest' => $leaveRequest->load('user'),
            'leaveTypes' => LeaveType::cases(),
            'priorities' => LeavePriority::cases(),
            'layout' => $this->layout(),
            'leaveRoutePrefix' => $this->routePrefix(),
        ]);
    }

    /**
     * Update a pending leave request.
     */
    public function update(
        StoreLeaveRequest $request,
        LeaveRequest $leaveRequest
    ): RedirectResponse {
        $this->authorizeLeaveRequest($leaveRequest);

        if (! $leaveRequest->isPending()) {
            return back()->with(
                'error',
                'Only pending leave requests can be edited.'
            );
        }

        $data = $request->validated();

        DB::transaction(function () use ($leaveRequest, $data) {
            $fromStatus = $leaveRequest->status;
            $leaveRequest->update($data);
            $this->recordHistory($leaveRequest, 'updated', $fromStatus, 'Leave request details updated.');
        });

        return redirect()
            ->route($this->routePrefix().'.leaves.show', $leaveRequest)
            ->with('success', 'Leave request updated successfully.');
    }

    /**
     * Approve a pending leave request.
     */
    public function approve(
        LeaveRequest $leaveRequest
    ): RedirectResponse {
        $this->requireAdmin();

        if (! $leaveRequest->isPending()) {
            return back()->with(
                'error',
                'Only pending requests can be approved.'
            );
        }

        DB::transaction(function () use ($leaveRequest) {
            $fromStatus = $leaveRequest->status;
            $leaveRequest->update(['status' => LeaveStatus::Approved]);
            $this->recordHistory($leaveRequest, 'approved', $fromStatus, 'Approved by an administrator.');

            $requester = $leaveRequest->user()->firstOrFail();
            if ($requester->hasAnyRole(UserRole::Accountant, UserRole::Teacher, UserRole::Staff)) {
                $requester->notify(new LeaveApprovedNotification(
                    $leaveRequest->leave_type->label(),
                    $leaveRequest->start_date->format('M j, Y'),
                    $leaveRequest->end_date->format('M j, Y'),
                    route($requester->role->value.'.leaves.show', $leaveRequest, false),
                ));
            }
        });

        return back()->with(
            'success',
            'Leave request approved successfully.'
        );
    }

    /**
     * Reject a pending leave request.
     */
    public function reject(
        LeaveRequest $leaveRequest
    ): RedirectResponse {
        $this->requireAdmin();

        if (! $leaveRequest->isPending()) {
            return back()->with(
                'error',
                'Only pending requests can be rejected.'
            );
        }

        DB::transaction(function () use ($leaveRequest) {
            $fromStatus = $leaveRequest->status;
            $leaveRequest->update(['status' => LeaveStatus::Rejected]);
            $this->recordHistory($leaveRequest, 'rejected', $fromStatus, 'Rejected by an administrator.');

            $requester = $leaveRequest->user()->firstOrFail();
            if ($requester->hasAnyRole(UserRole::Accountant, UserRole::Teacher, UserRole::Staff)) {
                $requester->notify(new LeaveRejectedNotification(
                    $leaveRequest->leave_type->label(),
                    $leaveRequest->start_date->format('M j, Y'),
                    $leaveRequest->end_date->format('M j, Y'),
                    route($requester->role->value.'.leaves.show', $leaveRequest, false),
                ));
            }
        });

        return back()->with(
            'success',
            'Leave request rejected successfully.'
        );
    }

    /**
     * Cancel a request if its model rules allow cancellation.
     */
    public function cancel(
        LeaveRequest $leaveRequest
    ): RedirectResponse {
        abort_unless(
            (int) $leaveRequest->user_id === (int) Auth::id(),
            403,
            'Only the requester can cancel this leave request.'
        );

        if (! $leaveRequest->canBeCancelled()) {
            return back()->with(
                'error',
                'This leave request can no longer be cancelled.'
            );
        }

        DB::transaction(function () use ($leaveRequest) {
            $fromStatus = $leaveRequest->status;
            $leaveRequest->update(['status' => LeaveStatus::Cancelled]);
            $this->recordHistory($leaveRequest, 'cancelled', $fromStatus, 'Cancelled by the requester.');
        });

        return back()->with(
            'success',
            'Leave request cancelled successfully.'
        );
    }

    /**
     * Ensure users can only access their own requests,
     * unless they are administrators.
     */
    private function authorizeLeaveRequest(
        LeaveRequest $leaveRequest
    ): void {
        if (
            ! Auth::user()->isAdmin()
            && (int) $leaveRequest->user_id !== (int) Auth::id()
        ) {
            abort(403, 'You are not authorized to access this request.');
        }
    }

    /**
     * Restrict approval and rejection to administrators.
     */
    private function requireAdmin(): void
    {
        abort_unless(
            Auth::user()->isAdmin(),
            403,
            'Only administrators can perform this action.'
        );
    }

    private function recordHistory(
        LeaveRequest $leaveRequest,
        string $action,
        ?LeaveStatus $fromStatus,
        string $remarks
    ): void {
        $leaveRequest->refresh();
        $leaveRequest->histories()->create([
            'user_id' => $leaveRequest->user_id,
            'performed_by' => Auth::id(),
            'action' => $action,
            'from_status' => $fromStatus,
            'to_status' => $leaveRequest->status,
            'leave_type' => $leaveRequest->leave_type,
            'start_date' => $leaveRequest->start_date,
            'end_date' => $leaveRequest->end_date,
            'days' => $leaveRequest->days,
            'remarks' => $remarks,
        ]);
    }

    private function routePrefix(): string
    {
        return Auth::user()->role->value;
    }

    private function layout(): string
    {
        return match (Auth::user()->role) {
            UserRole::Admin => 'layouts.admin',
            UserRole::Accountant => 'layouts.accountants',
            UserRole::Staff => 'layouts.staff',
            UserRole::Teacher => 'layouts.teacher',
            default => abort(403),
        };
    }
}
