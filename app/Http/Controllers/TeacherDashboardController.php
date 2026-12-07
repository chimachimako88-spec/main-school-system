<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\SubjectResult;
use App\Models\Teacher;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class TeacherDashboardController extends Controller
{
    /**
     * Display the authenticated teacher's dashboard.
     *
     * The route must be protected by auth + a teacher role middleware.
     */
    public function index(): View
    {
        $user = Auth::user();

        abort_if($user === null, 403, 'You must be logged in.');

        $teacher = $this->resolveTeacher($user);

        abort_if($teacher === null, 403, 'No teacher profile is linked to this account.');

        /*
         * ASSIGNED CLASSES
         * A teacher's classes are the school_classes rows whose
         * teacher_id points to this teacher.
         */
        $classes = SchoolClass::query()
            ->with(['academicYear', 'subjects'])
            ->where('teacher_id', $teacher->id)
            ->get();

        $classIds = $classes->pluck('id')->values();

        /*
         * SUBJECTS IN THOSE CLASSES
         * Only loaded if subjects has a school_class_id column.
         */
        $classSubjects = $classes->flatMap(fn (SchoolClass $class) => $class->subjects)->unique('id');

        /*
         * STUDENTS IN THE TEACHER'S CLASSES
         */
        $students = Student::query()
            ->with('schoolClass')
            ->whereIn('school_class_id', $classIds)
            ->get();

        $totalStudents = $students->count();

        /*
         * TODAY'S ATTENDANCE (counted in the database)
         * Assumes attendances.attendance_date and
         * attendance_records.attendance_id / student_id / status.
         */
        $attendanceCounts = AttendanceRecord::query()
            ->whereIn(
                'attendance_id',
                Attendance::query()
                    ->whereDate('attendance_date', today())
                    ->select('id')
            )
            ->whereIn('student_id', $students->pluck('id'))
            ->selectRaw('LOWER(status) as status_key, COUNT(*) as total')
            ->groupBy('status_key')
            ->pluck('total', 'status_key');

        $presentCount = (int) ($attendanceCounts['present'] ?? 0);
        $absentCount = (int) ($attendanceCounts['absent'] ?? 0);
        $lateCount = (int) ($attendanceCounts['late'] ?? 0);

        $studentsPresentToday = $presentCount;

        /*
         * ASSIGNMENTS
         * Assumes assignments has school_class_id and due_date.
         */
        $assignmentsQuery = Assignment::query()->where(function ($query) use ($classes): void {
            foreach ($classes as $class) {
                if ($class->subjects->isNotEmpty()) {
                    $query->orWhere(function ($pair) use ($class): void {
                        $pair->where('school_class_id', $class->id)
                            ->whereIn('subject_id', $class->subjects->modelKeys());
                    });
                }
            }
        });

        $activeAssignments = (clone $assignmentsQuery)
            ->where(function ($query) {
                $query->whereNull('due_date')
                    ->orWhereDate('due_date', '>=', today()->toDateString());
            })
            ->count();

        $latestAssignments = (clone $assignmentsQuery)
            ->latest()
            ->limit(5)
            ->get();

        /*
         * SUBJECT RESULTS
         * Assumes subject_results has student_id and score.
         */
        $resultsQuery = SubjectResult::query()->where(function ($query) use ($classes): void {
            foreach ($classes as $class) {
                if ($class->subjects->isNotEmpty()) {
                    $query->orWhere(function ($pair) use ($class): void {
                        $pair->whereIn('subject_id', $class->subjects->modelKeys())
                            ->whereHas('student', fn ($students) => $students->where('school_class_id', $class->id));
                    });
                }
            }
        });

        $resultsCompleted = (clone $resultsQuery)->count();

        $studentUpdates = (clone $resultsQuery)
            ->with(['student', 'subject'])
            ->latest()
            ->limit(5)
            ->get();

        /*
         * PERFORMANCE CHART
         * Monthly average score for the last 6 months (MySQL).
         */
        $scoreColumn = $this->resolveScoreColumn();

        $monthlyAverages = $scoreColumn === null
            ? collect()
            : (clone $resultsQuery)
                ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month_key, AVG(`{$scoreColumn}`) as average_score")
                ->groupBy('month_key')
                ->pluck('average_score', 'month_key');

        $performanceLabels = [];
        $performanceScores = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->startOfMonth();

            $performanceLabels[] = $month->format('M Y');
            $performanceScores[] = round(
                (float) ($monthlyAverages[$month->format('Y-m')] ?? 0),
                1
            );
        }

        /*
         * TODAY'S TIMETABLE
         * Assumes subjects has day_of_week and start_time.
         * Rows without these columns are simply skipped.
         */
        $todayName = strtolower(now()->format('l'));

        $todaySchedule = $classSubjects
            ->filter(fn ($classSubject) => isset($classSubject->day_of_week)
                && strtolower((string) $classSubject->day_of_week) === $todayName)
            ->sortBy('start_time')
            ->values();

        /*
         * SCHOOL ANNOUNCEMENTS
         */
        $recentUpdates = Announcement::query()
            ->whereRaw('LOWER(status) = ?', ['published'])
            ->latest()
            ->limit(5)
            ->get();

        /*
         * ASSIGNMENT PROGRESS
         * Without a submissions table, progress cannot be calculated,
         * so it stays at 0 until you add one.
         */
        $assignmentProgress = $latestAssignments
            ->map(fn ($assignment) => [
                'title' => $assignment->title ?? 'Assignment',
                'progress' => 0,
            ])
            ->values();

        return view('teacher.dashboard', compact(
            'teacher',
            'students',
            'totalStudents',
            'studentsPresentToday',
            'activeAssignments',
            'resultsCompleted',
            'presentCount',
            'absentCount',
            'lateCount',
            'performanceLabels',
            'performanceScores',
            'todaySchedule',
            'studentUpdates',
            'recentUpdates',
            'assignmentProgress'
        ));
    }

    /**
     * Find which column on subject_results holds the score.
     * Returns null if none of the common names exist.
     * Once you know the real column name, replace this with it.
     */
    private function resolveScoreColumn(): ?string
    {
        foreach (['score', 'marks', 'mark', 'total_score', 'total_marks', 'total', 'percentage'] as $column) {
            if (Schema::hasColumn('subject_results', $column)) {
                return $column;
            }
        }

        return null;
    }

    /**
     * Find the teacher profile that belongs to the logged-in user.
     *
     * 1. Prefer the teachers.user_id link (when that column exists).
     * 2. Fall back to a case-insensitive email match.
     * 3. If found by email, save the user_id for future lookups.
     */
    private function resolveTeacher(Authenticatable $user): ?Teacher
    {
        $hasUserId = Schema::hasColumn('teachers', 'user_id');

        if ($hasUserId) {
            $teacher = Teacher::query()
                ->where('user_id', $user->getAuthIdentifier())
                ->first();

            if ($teacher !== null) {
                return $teacher;
            }
        }

        $teacher = Teacher::query()
            ->whereRaw('LOWER(email) = ?', [strtolower(trim((string) $user->email))])
            ->first();

        if ($teacher !== null && $hasUserId && empty($teacher->user_id)) {
            $teacher->forceFill(['user_id' => $user->getAuthIdentifier()])->save();
        }

        return $teacher;
    }
}
