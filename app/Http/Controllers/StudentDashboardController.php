<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\AttendanceRecord;
use App\Models\Exam;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\SubjectResult;
use App\Support\StudentPortalContext;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    /**
     * Display the authenticated student's dashboard.
     *
     * Make sure the route is protected by auth + a student role middleware.
     */
    public function index(StudentPortalContext $context): View
    {
        $user = Auth::user();

        abort_if($user === null, 403, 'You must be logged in.');

        $student = $context->student();
        $schoolClass = $context->schoolClass($student);

        $today = now()->toDateString();

        $subjectResults = SubjectResult::query()
            ->with('subject')
            ->where('student_id', $student->id)
            ->published()
            ->latest()
            ->get();

        $totalResults = $subjectResults->count();
        $overallAverage = round((float) $subjectResults->avg('total_score'), 1);

        $subjectPerformance = $subjectResults
            ->groupBy('subject_id')
            ->map(fn ($results) => [
                'subject' => $results->first()->subject?->name ?? 'Unknown Subject',
                'average' => round((float) $results->avg('total_score'), 1),
            ])
            ->values();

        $resultsByDate = $subjectResults
            ->filter(fn ($result) => $result->created_at !== null)
            ->sortBy('created_at')
            ->groupBy(fn ($result) => $result->created_at->format('Y-m-d'));

        $performanceLabels = $resultsByDate
            ->keys()
            ->map(fn ($date) => Carbon::parse($date)->format('d M'))
            ->values();

        $performanceScores = $resultsByDate
            ->map(fn ($group) => round((float) $group->avg('total_score'), 1))
            ->values();

        $attendance = AttendanceRecord::query()
            ->where('student_id', $student->id)
            ->selectRaw(
                'COUNT(*) as total, '
                .'COALESCE(SUM(CASE WHEN LOWER(status) = ? THEN 1 ELSE 0 END), 0) as present',
                ['present']
            )
            ->first();

        $totalAttendance = (int) ($attendance->total ?? 0);
        $presentAttendance = (int) ($attendance->present ?? 0);
        $attendancePercentage = $totalAttendance > 0
            ? round(($presentAttendance / $totalAttendance) * 100, 1)
            : 0;

        $assignments = collect();
        $activeAssignments = 0;
        $assignmentsDueSoon = 0;

        if ($schoolClass !== null && $schoolClass->subjects->isNotEmpty()) {
            $upcomingAssignments = Assignment::query()
                ->where('school_class_id', $schoolClass->id)
                ->whereIn('subject_id', $schoolClass->subjects->modelKeys())
                ->whereDate('due_date', '>=', $today);

            $assignments = (clone $upcomingAssignments)
                ->orderBy('due_date')
                ->limit(5)
                ->get();

            $activeAssignments = (clone $upcomingAssignments)->count();

            $assignmentsDueSoon = (clone $upcomingAssignments)
                ->whereDate('due_date', '<=', now()->addDays(3)->toDateString())
                ->count();
        }

        $upcomingExams = collect();

        if ($schoolClass !== null) {
            $upcomingExams = Exam::query()
                ->whereHas('classes', fn ($query) => $query->whereKey($schoolClass->id))
                ->whereHas('subjects', function ($query) use ($today) {
                    $query->whereDate('exam_date', '>=', $today);
                })
                ->with(['subjects' => function ($query) use ($today) {
                    $query->whereDate('exam_date', '>=', $today)->orderBy('exam_date', 'asc');
                }])
                ->limit(5)
                ->get();
        }

        $billableInvoices = Invoice::query()
            ->where('student_id', $student->id)
            ->whereNotIn('status', ['cancelled']);

        $totalFees = (float) (clone $billableInvoices)->sum('total_amount');

        $paidFees = (float) Payment::query()
            ->where('student_id', $student->id)
            ->completed()
            ->sum('amount');

        $outstandingBalance = max(0, $totalFees - $paidFees);

        $announcements = Announcement::query()
            ->active()
            ->forAudience('student')
            ->latest()
            ->limit(5)
            ->get();

        return view('student.dashboard', compact(
            'user',
            'student',
            'subjectResults',
            'overallAverage',
            'totalResults',
            'attendancePercentage',
            'totalAttendance',
            'presentAttendance',
            'assignments',
            'activeAssignments',
            'assignmentsDueSoon',
            'upcomingExams',
            'totalFees',
            'paidFees',
            'outstandingBalance',
            'announcements',
            'subjectPerformance',
            'performanceLabels',
            'performanceScores',
            'schoolClass'
        ));
    }
}
