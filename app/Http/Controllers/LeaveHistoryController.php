<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\LeaveStatus;
use App\Enums\LeaveType;
use App\Enums\UserRole;
use App\Models\LeaveHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LeaveHistoryController extends Controller
{
    /**
     * Display and filter leave history records.
     */
    public function index(Request $request): View
    {
        $query = LeaveHistory::with([
            'leaveRequest',
            'user',
            'performer',
        ])->newestFirst();

        $user = Auth::user();
        $isAdmin = $user->isAdmin();
        if (! $isAdmin) {
            $query->forUser($user->id);
        }

        if ($request->filled('search')) {
            $search = trim(
                $request->string('search')->toString()
            );

            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('remarks', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery
                            ->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('performer', function ($userQuery) use ($search) {
                        $userQuery
                            ->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by the staff member whose leave was changed.
        if ($isAdmin && $request->filled('user_id')) {
            $query->forUser($request->integer('user_id'));
        }

        // Filter by the resulting status.
        if ($request->filled('to_status')) {
            $status = LeaveStatus::tryFrom(
                $request->input('to_status')
            );

            if ($status !== null) {
                $query->withToStatus($status);
            }
        }

        // Filter by leave type.
        if ($request->filled('leave_type')) {
            $type = LeaveType::tryFrom(
                $request->input('leave_type')
            );

            if ($type !== null) {
                $query->where('leave_type', $type);
            }
        }

        // Filter by action date range.
        if ($request->filled('from_date')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->input('from_date')
            );
        }

        if ($request->filled('to_date')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->input('to_date')
            );
        }

        $histories = $query
            ->paginateForIndex(15)
            ->withQueryString();

        $routePrefix = $user->role->value;
        $layout = match ($user->role) {
            UserRole::Admin => 'layouts.admin',
            UserRole::Accountant => 'layouts.accountants',
            UserRole::Staff => 'layouts.staff',
            UserRole::Teacher => 'layouts.teacher',
            default => abort(403),
        };

        return view('admin.leave-history.index', [
            'histories' => $histories,
            'statuses' => LeaveStatus::cases(),
            'leaveTypes' => LeaveType::cases(),
            'isAdmin' => $isAdmin,
            'leaveRoutePrefix' => $routePrefix,
            'layout' => $layout,
        ]);
    }
}
