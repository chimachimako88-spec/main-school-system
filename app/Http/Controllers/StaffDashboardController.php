<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class StaffDashboardController extends Controller
{
    /**
     * Display the staff dashboard.
     *
     * The route is already protected by the role:staff middleware;
     * the check below is an extra safeguard.
     */
    public function index(): View
    {
        $user = Auth::user();

        abort_if($user === null, 403, 'You must be logged in.');

        // `role` is cast to the UserRole enum, so compare enum cases, not strings.
        $role = $user->role instanceof UserRole
            ? $user->role
            : UserRole::tryFrom((string) $user->role);

        abort_unless($role === UserRole::Staff, 403, 'Unauthorized access.');

        $today = Carbon::today();

        /*
         * STAFF PROFILE
         */
        $staffName = trim(
            ($user->first_name ?? '').' '.($user->last_name ?? '')
        );

        if ($staffName === '') {
            $staffName = $user->name ?? 'Staff Member';
        }

        /*
         * ATTENDANCE
         *
         * AttendanceRecord holds student attendance in this project, so it
         * is NOT used here. These stay at zero until a staff-attendance
         * table is connected.
         */
        $presentDays = 0;
        $absentDays = 0;
        $lateDays = 0;

        $attendanceTotal = $presentDays + $absentDays + $lateDays;

        $attendanceRate = $attendanceTotal > 0
            ? round(($presentDays / $attendanceTotal) * 100, 1)
            : 0;

        /*
         * TASKS (placeholders until a staff task model exists)
         */
        $completedTasks = 0;
        $pendingTasks = 0;
        $dueTasks = 0;
        $todayTasks = collect();

        /*
         * LEAVE OVERVIEW (placeholders until a leave model exists)
         */
        $annualLeaveRemaining = 0;
        $sickLeaveRemaining = 0;
        $pendingLeaveRequests = 0;

        /*
         * WORK ACTIVITY CHARTS (placeholders until tasks are connected)
         */
        $activityLabels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $completedActivity = array_fill(0, count($activityLabels), 0);
        $pendingActivity = array_fill(0, count($activityLabels), 0);

        $monthlyActivityLabels = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
        $monthlyCompletedActivity = array_fill(0, count($monthlyActivityLabels), 0);
        $monthlyPendingActivity = array_fill(0, count($monthlyActivityLabels), 0);

        /*
         * SCHOOL ANNOUNCEMENTS
         */
        $schoolUpdates = Announcement::query()
            ->whereRaw('LOWER(status) = ?', ['published'])
            ->latest()
            ->limit(5)
            ->get();

        /*
         * TODAY'S SCHEDULE (placeholder until an events/schedule model exists)
         */
        $todaySchedule = collect();

        return view('staff.dashboard', compact(
            'user',
            'staffName',
            'today',
            'attendanceRate',
            'presentDays',
            'absentDays',
            'lateDays',
            'completedTasks',
            'pendingTasks',
            'dueTasks',
            'todayTasks',
            'annualLeaveRemaining',
            'sickLeaveRemaining',
            'pendingLeaveRequests',
            'activityLabels',
            'completedActivity',
            'pendingActivity',
            'monthlyActivityLabels',
            'monthlyCompletedActivity',
            'monthlyPendingActivity',
            'schoolUpdates',
            'todaySchedule'
        ));
    }
}
