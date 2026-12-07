<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\StudentStatus;
use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\AttendanceRecord;
use App\Models\Invoice;
use App\Models\ParentGuardian;
use App\Models\Payment;
use App\Models\Student;
use App\Models\SubjectResult;
use BackedEnum;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ParentDashboardController extends Controller
{
    /** Payment statuses that count as money received. */
    private const PAID_STATUSES = ['paid', 'success', 'successful', 'completed'];

    /** Invoice statuses that count as still owing. */
    private const PENDING_STATUSES = ['pending', 'unpaid', 'partially_paid', 'partial', 'overdue'];

    private const TERMS = ['First Term', 'Second Term', 'Third Term'];

    public function index(): View
    {
        $user = Auth::user();

        // Parent profile linked to the signed-in user (403 instead of a 404 crash).
        $parent = ParentGuardian::where('user_id', $user->id)->first();

        abort_if($parent === null, 403, 'No parent profile is linked to your account.');

        // Only this parent's own children.
        $children = Student::with('schoolClass')
            ->where('parent_guardian_id', $parent->id)
            ->orderBy('first_name')
            ->get();

        $studentIds = $children->pluck('id');
        $classIds = $children->pluck('school_class_id')->filter()->unique()->values();

        // ------------------------------------------------------------------
        // Results and attendance (one query each, then grouped in memory)
        // ------------------------------------------------------------------
        $subjectResults = SubjectResult::with('subject')
            ->whereIn('student_id', $studentIds)
            ->latest()
            ->get();

        $attendanceRecords = AttendanceRecord::whereIn('student_id', $studentIds)->get();

        $reportCardsCount = $subjectResults
            ->filter(fn ($r) => filled($r->term))
            ->map(fn ($r) => $r->student_id.'-'.$this->plain($r->term))
            ->unique()
            ->count();

        [$presentCount, $absentCount] = $this->attendanceCounts($attendanceRecords);
        $attendanceTotal = $presentCount + $absentCount;

        $presentPercentage = $attendanceTotal > 0 ? round($presentCount / $attendanceTotal * 100, 1) : 0;
        $absentPercentage = $attendanceTotal > 0 ? round($absentCount / $attendanceTotal * 100, 1) : 0;

        // ------------------------------------------------------------------
        // Per-child performance and summary
        // ------------------------------------------------------------------
        $resultsByStudent = $subjectResults->groupBy('student_id');
        $attendanceByStudent = $attendanceRecords->groupBy('student_id');

        $childPerformance = collect();
        $childrenSummary = collect();

        foreach ($children as $child) {
            $results = $resultsByStudent->get($child->id, collect());

            $average = $this->average($results->pluck('score'));

            $subjects = $results
                ->groupBy(fn ($r) => $r->subject->name ?? $r->subject->subject_name ?? 'Subject')
                ->map(fn (Collection $rows, string $name) => [
                    'subject_name' => $name,
                    'score' => $this->average($rows->pluck('score')),
                ])
                ->values();

            [$present, $absent] = $this->attendanceCounts($attendanceByStudent->get($child->id, collect()));
            $childAttendance = ($present + $absent) > 0 ? round($present / ($present + $absent) * 100, 1) : 0;

            $latest = $results->sortByDesc('created_at')->first();

            $childPerformance->push([
                'student' => $child,
                'average' => $average,
                'subjects' => $subjects,
            ]);

            $childrenSummary->push([
                'student' => $child,
                'attendance_percentage' => $childAttendance,
                'average_result' => $average,
                'latest_term' => $latest ? $this->plain($latest->term) : '—',
                'status' => $this->plain(
                    StudentStatus::tryFrom($child->getRawOriginal('status'))?->value ?? 'active'
                ),

            ]);
        }

        // ------------------------------------------------------------------
        // Chart data (student_id lets the dashboard filter by child)
        // ------------------------------------------------------------------
        $performanceLabels = self::TERMS;

        $performanceDatasets = $children->map(function ($child) use ($resultsByStudent) {
            $results = $resultsByStudent->get($child->id, collect());

            $data = collect(self::TERMS)->map(function (string $term) use ($results) {
                $termScores = $results
                    ->filter(fn ($r) => strtolower(str_replace('_', ' ', $this->plain($r->term))) === strtolower($term))
                    ->pluck('score');

                return $termScores->filter(fn ($s) => is_numeric($s))->isNotEmpty()
                    ? $this->average($termScores)
                    : null;
            })->all();

            return [
                'label' => $this->fullName($child),
                'student_id' => $child->id,
                'data' => $data,
            ];
        })->values();

        // ------------------------------------------------------------------
        // Invoices, payments and fees
        // ------------------------------------------------------------------
        $invoices = Invoice::whereIn('student_id', $studentIds)->latest()->get();
        $invoiceStudent = $invoices->pluck('student_id', 'id'); // invoice id => student id

        $payments = Payment::whereIn('invoice_id', $invoices->pluck('id'))->latest()->get();

        $paidPayments = $payments->filter(
            fn ($p) => in_array(strtolower($this->plain($p->status)), self::PAID_STATUSES, true)
        );

        $pendingInvoices = $invoices
            ->filter(fn ($i) => in_array(strtolower($this->plain($i->status)), self::PENDING_STATUSES, true))
            ->sortBy('due_date')
            ->values();

        $totalInvoices = $invoices->count();
        $pendingInvoicesCount = $pendingInvoices->count();

        $totalFees = (float) $invoices->sum('amount');
        $paidFees = min($totalFees, (float) $paidPayments->sum('amount'));
        $remainingFees = max(0, $totalFees - $paidFees);
        $feePaidPercentage = $totalFees > 0 ? round($paidFees / $totalFees * 100, 1) : 0;

        // Balance per child, built from the same invoices and payments as the totals above.
        $paidByStudent = $paidPayments
            ->groupBy(fn ($p) => $invoiceStudent->get($p->invoice_id))
            ->map(fn (Collection $rows) => (float) $rows->sum('amount'));

        $childFees = $children->map(function ($child) use ($invoices, $paidByStudent) {
            $billed = (float) $invoices->where('student_id', $child->id)->sum('amount');
            $paid = (float) ($paidByStudent->get($child->id) ?? 0);

            return [
                'student' => $child,
                'balance' => max(0, $billed - $paid),
            ];
        })->values();

        // ------------------------------------------------------------------
        // Upcoming assignments (one row per child in the assignment's class)
        // ------------------------------------------------------------------
        $upcomingAssignments = Assignment::with('subject')
            ->whereIn('school_class_id', $classIds)
            ->whereDate('due_date', '>=', today())
            ->orderBy('due_date')
            ->take(10)
            ->get()
            ->flatMap(function ($assignment) use ($children) {
                return $children
                    ->where('school_class_id', $assignment->school_class_id)
                    ->map(fn ($child) => [
                        'assignment' => $assignment,
                        'child_name' => $this->fullName($child),
                        'subject_name' => $assignment->subject->name
                            ?? $assignment->subject->subject_name
                            ?? 'Subject not specified',
                        'due_date' => $assignment->due_date,
                        'status' => 'Upcoming',
                    ]);
            })
            ->take(10)
            ->values();

        // ------------------------------------------------------------------
        // Recent activity (the dashboard shows 3 and links to the rest)
        // ------------------------------------------------------------------
        $recentActivity = collect();

        foreach ($payments as $payment) {
            $recentActivity->push([
                'type' => 'payment',
                'title' => 'Payment '.strtolower($this->plain($payment->status)),
                'description' => 'Payment of ₦'.number_format((float) $payment->amount, 2).' recorded.',
                'created_at' => $payment->created_at,
            ]);
        }

        foreach ($subjectResults as $result) {
            $child = $children->firstWhere('id', $result->student_id);

            $recentActivity->push([
                'type' => 'result',
                'title' => 'New result available',
                'description' => ($result->subject->name ?? $result->subject->subject_name ?? 'Subject')
                    .' result for '.($child ? $this->fullName($child) : 'your child').'.',
                'created_at' => $result->created_at,
            ]);
        }

        $recentActivity = $recentActivity
            ->filter(fn ($item) => $item['created_at'] !== null)
            ->sortByDesc('created_at')
            ->take(10)
            ->values();

        // ------------------------------------------------------------------
        // Announcements and academic year
        // ------------------------------------------------------------------
        $recentAnnouncements = Announcement::where('status', 'published')->latest()->take(5)->get();
        $latestAnnouncement = $recentAnnouncements->first();

        // Falls back to a plain label if there is no academic year record yet.
        $academicYear = AcademicYear::query()->orderByDesc('id')->first()
            ?? ['name' => '2026/2027'];

        return view('parent.dashboard', [
            'user' => $user,
            'parent' => $parent,
            'children' => $children,
            'totalChildren' => $children->count(),
            'reportCardsCount' => $reportCardsCount,
            'totalInvoices' => $totalInvoices,
            'pendingInvoicesCount' => $pendingInvoicesCount,
            'pendingInvoices' => $pendingInvoices,
            'invoices' => $invoices,
            'payments' => $payments,
            'totalFees' => $totalFees,
            'paidFees' => $paidFees,
            'remainingFees' => $remainingFees,
            'feePaidPercentage' => $feePaidPercentage,
            'childFees' => $childFees,
            'presentPercentage' => $presentPercentage,
            'absentPercentage' => $absentPercentage,
            'childPerformance' => $childPerformance,
            'childrenSummary' => $childrenSummary,
            'performanceLabels' => $performanceLabels,
            'performanceDatasets' => $performanceDatasets,
            'upcomingAssignments' => $upcomingAssignments,
            'recentActivity' => $recentActivity,
            'recentAnnouncements' => $recentAnnouncements,
            'latestAnnouncement' => $latestAnnouncement,
            'academicYear' => $academicYear,
        ]);
    }

    /**
     * @return array{0: int, 1: int} [present, absent]
     */
    private function attendanceCounts(Collection $records): array
    {
        $status = fn ($r) => strtolower((string) $r->getRawOriginal('status'));

        return [
            $records->filter(fn ($r) => $status($r) === 'present')->count(),
            $records->filter(fn ($r) => $status($r) === 'absent')->count(),
        ];
    }

    private function average(Collection $scores): float
    {
        $numeric = $scores->filter(fn ($s) => is_numeric($s));

        return $numeric->isNotEmpty() ? round((float) $numeric->avg(), 1) : 0.0;
    }

    private function fullName(Student $student): string
    {
        $name = trim(($student->first_name ?? '').' '.($student->last_name ?? ''));

        return $name !== '' ? $name : 'Student';
    }

    /** Plain string for a string or backed enum (avoids "could not be converted to string"). */
    private function plain(mixed $value): string
    {
        return $value instanceof BackedEnum ? (string) $value->value : (string) $value;
    }
}
