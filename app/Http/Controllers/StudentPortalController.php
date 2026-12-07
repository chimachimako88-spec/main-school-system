<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\SchoolClassStatus;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\AttendanceRecord;
use App\Models\Exam;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\SubjectResult;
use App\Models\Timetable;
use App\Support\StudentPortalContext;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function __construct(private readonly StudentPortalContext $context) {}

    /**
     * Renders the student.classes.index view.
     *
     * Variables passed to the view: $classes (paginator), $schoolClass
     * (the student's current class) and $search.
     */
    public function classes(): View
    {
        $schoolClass = $this->context->schoolClass($this->context->student());

        // A student can only see their own current class.
        $query = SchoolClass::query()
            ->with(['academicYear', 'teacher'])
            ->withCount('subjects');

        if ($schoolClass === null) {
            $query->whereRaw('1 = 0');
        } else {
            $query->whereKey($schoolClass->id);
        }

        $search = trim((string) request()->query('search'));

        $schoolClasses = $query
            ->when($search !== '', function (Builder $classes) use ($search): void {
                $like = '%'.$search.'%';

                $classes->where(function (Builder $matches) use ($like): void {
                    $matches->where('class_name', 'like', $like)
                        ->orWhere('code', 'like', $like)
                        ->orWhere('section', 'like', $like)
                        ->orWhereHas('academicYear', fn (Builder $year) => $year->where('name', 'like', $like))
                        ->orWhereHas('teacher', fn (Builder $teacher) => $teacher
                            ->where('first_name', 'like', $like)
                            ->orWhere('last_name', 'like', $like));
                });
            })
            ->orderBy('class_name')
            ->paginate(15)
            ->withQueryString();

        $academicYears = $schoolClass?->academicYear !== null
            ? collect([$schoolClass->academicYear])
            : collect();
        $levels = filled($schoolClass?->level)
            ? collect([$schoolClass->level])
            : collect();
        $sections = filled($schoolClass?->section)
            ? collect([$schoolClass->section])
            : collect();
        $totalClasses = $schoolClasses->total();
        $activeClasses = $schoolClass === null
            ? 0
            : SchoolClass::query()
                ->whereKey($schoolClass->getKey())
                ->where('status', SchoolClassStatus::Active)
                ->count();

        return view('student.classes.index', compact(
            'schoolClasses',
            'schoolClass',
            'search',
            'academicYears',
            'levels',
            'sections',
            'totalClasses',
            'activeClasses',
        ));
    }

    /**
     * Renders the student.classes.show view.
     *
     * Variable passed to the view: $schoolClass (with academic year,
     * class teacher and subjects loaded).
     */
    public function classShow(SchoolClass $schoolClass): View
    {
        $student = $this->context->student();
        abort_unless($this->context->schoolClass($student)?->is($schoolClass), 404);

        $schoolClass->load(['academicYear', 'teacher', 'subjects']);

        return view('student.classes.show', compact('schoolClass'));
    }

    /**
     * Renders the student.subjects.index view.
     *
     * Variables passed to the view: $subjects (paginator), $categories,
     * $levels, $statuses and $schoolClass.
     */
    public function subjects(): View
    {
        $schoolClass = $this->context->schoolClass($this->context->student());

        // Base query: only subjects assigned to the student's current class.
        $base = Subject::query();

        if ($schoolClass === null) {
            $base->whereRaw('1 = 0');
        } else {
            $base->whereHas('schoolClasses', fn (Builder $classes) => $classes->whereKey($schoolClass->id));
        }

        // Filter dropdown options come from the student's own subjects.
        $categories = (clone $base)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $levels = (clone $base)
            ->whereNotNull('level')
            ->distinct()
            ->pluck('level');

        $statuses = (clone $base)
            ->whereNotNull('status')
            ->distinct()
            ->pluck('status');

        // Listing query with search and filters.
        $search = trim((string) request()->query('search'));

        $subjects = (clone $base)
            ->withCount('exams')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $like = '%'.$search.'%';

                $query->where(function (Builder $matches) use ($like): void {
                    $matches->where('name', 'like', $like)
                        ->orWhere('code', 'like', $like);
                });
            })
            ->when(request()->filled('category'), fn (Builder $query) => $query->where('category', request()->query('category')))
            ->when(request()->filled('level'), fn (Builder $query) => $query->where('level', request()->query('level')))
            ->when(request()->filled('status'), fn (Builder $query) => $query->where('status', request()->query('status')))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('student.subjects.index', compact(
            'subjects',
            'categories',
            'levels',
            'statuses',
            'schoolClass'
        ));
    }

    /**
     * Renders the student.subjects.show view.
     *
     * Variables passed to the view: $subject and $schoolClass.
     */
    public function subjectShow(Subject $subject): View
    {
        $schoolClass = $this->context->schoolClass($this->context->student());
        abort_unless($schoolClass !== null && $schoolClass->subjects()->whereKey($subject->id)->exists(), 404);

        $subject->loadCount('exams');

        return view('student.subjects.show', compact('subject', 'schoolClass'));
    }

    /**
     * Renders the student.assignments.index view.
     *
     * Variables passed to the view: $assignments (paginator), $subjects
     * (for the subject filter), $schoolClass and $search.
     */
    public function assignments(): View
    {
        $schoolClass = $this->context->schoolClass($this->context->student());

        // Only assignments for the student's class and its subjects.
        $query = Assignment::query()->with(['subject', 'teacher']);

        if ($schoolClass === null || $schoolClass->subjects->isEmpty()) {
            $query->whereRaw('1 = 0');
        } else {
            $query->where('school_class_id', $schoolClass->id)
                ->whereIn('subject_id', $schoolClass->subjects->modelKeys());
        }

        $subjects = $schoolClass?->subjects->sortBy('name')->values() ?? collect();

        $search = trim((string) request()->query('search'));

        $assignments = $query
            ->when($search !== '', function (Builder $assignments) use ($search): void {
                $like = '%'.$search.'%';

                $assignments->where(function (Builder $matches) use ($like): void {
                    $matches->where('title', 'like', $like)
                        ->orWhere('instructions', 'like', $like)
                        ->orWhereHas('subject', fn (Builder $subject) => $subject
                            ->where('name', 'like', $like)
                            ->orWhere('code', 'like', $like))
                        ->orWhereHas('teacher', fn (Builder $teacher) => $teacher
                            ->where('first_name', 'like', $like)
                            ->orWhere('last_name', 'like', $like));
                });
            })
            ->when(request()->filled('subject_id'), fn (Builder $assignments) => $assignments->where('subject_id', request()->query('subject_id')))
            ->orderByDesc('assigned_date')
            ->paginate(15)
            ->withQueryString();

        return view('student.assignments.index', compact('assignments', 'subjects', 'schoolClass', 'search'));
    }

    /**
     * Renders the student.assignments.show view.
     *
     * Variables passed to the view: $assignment (with subject, teacher and
     * academic year loaded), $schoolClass and $downloadUrl (attachment link
     * or null).
     */
    public function assignmentShow(Assignment $assignment): View
    {
        $schoolClass = $this->context->schoolClass($this->context->student());
        abort_unless(
            $schoolClass !== null
                && (int) $assignment->school_class_id === (int) $schoolClass->id
                && $schoolClass->subjects->contains('id', $assignment->subject_id),
            404
        );

        $assignment->load(['subject', 'teacher', 'academicYear']);

        $downloadUrl = $assignment->attachment
            ? asset('storage/'.ltrim($assignment->attachment, '/'))
            : null;

        return view('student.assignments.show', compact('assignment', 'schoolClass', 'downloadUrl'));
    }

    public function attendances(): View
    {
        $student = $this->context->student();
        $query = AttendanceRecord::query()
            ->with(['attendance.schoolClass', 'attendance.subject'])
            ->where('student_id', $student->id)
            ->whereHas('attendance')
            ->latest('id');

        return $this->listing(
            'My attendance',
            'Attendance records for your student profile.',
            ['Date', 'Class', 'Subject', 'Status', 'Remarks'],
            $query,
            fn (AttendanceRecord $record) => [
                'cells' => [
                    $record->attendance?->attendance_date?->format('d M Y') ?? '—',
                    $record->attendance?->schoolClass?->class_name ?? '—',
                    $record->attendance?->subject?->name ?? 'Whole day',
                    $record->status?->label() ?? (string) $record->status,
                    $record->remarks ?: '—',
                ],
                'url' => route('student.attendances.show', $record),
            ],
            'No attendance records are available yet.',
            $this->context->schoolClass($student)
        );
    }

    public function attendanceShow(AttendanceRecord $record): View
    {
        $student = $this->context->student();
        abort_unless((int) $record->student_id === (int) $student->id, 404);
        $record->load(['attendance.schoolClass', 'attendance.subject', 'attendance.academicYear']);

        return $this->details(
            'Attendance details',
            'student.attendances.index',
            'attendance',
            $record,
            [
                ['Date', $record->attendance?->attendance_date?->format('d M Y')],
                ['Class', $record->attendance?->schoolClass?->class_name],
                ['Subject', $record->attendance?->subject?->name ?? 'Whole day'],
                ['Academic year', $record->attendance?->academicYear?->name],
                ['Status', $record->status?->label() ?? (string) $record->status],
                ['Remarks', $record->remarks],
            ],
            $this->context->schoolClass($student)
        );
    }

    public function results(): View
    {
        $student = $this->context->student();
        $query = SubjectResult::query()
            ->published()
            ->with(['subject', 'exam'])
            ->where('student_id', $student->id)
            ->latest();

        return $this->listing(
            'My subject results',
            'Published results recorded for you.',
            ['Subject', 'Assessment', 'Score', 'Grade', 'Remark'],
            $query,
            fn (SubjectResult $result) => [
                'cells' => [
                    $result->subject?->name ?? '—',
                    $result->exam?->name ?? '—',
                    $result->total_score,
                    $result->grade,
                    $result->remark,
                ],
                'url' => route('student.subject-results.show', $result),
            ],
            'No published subject results are available yet.',
            $this->context->schoolClass($student)
        );
    }

    public function resultShow(SubjectResult $result): View
    {
        $student = $this->context->student();
        abort_unless((int) $result->student_id === (int) $student->id && $result->status?->isPublished(), 404);
        $result->load(['subject', 'exam']);

        return $this->details(
            'Subject result',
            'student.subject-results.index',
            'subject results',
            $result,
            [
                ['Subject', $result->subject?->name],
                ['Assessment', $result->exam?->name],
                ['CA score', $result->ca_score],
                ['Exam score', $result->exam_score],
                ['Total score', $result->total_score],
                ['Grade', $result->grade],
                ['Remark', $result->remark],
            ],
            $this->context->schoolClass($student)
        );
    }

    public function invoices(): View
    {
        $student = $this->context->student();
        $query = Invoice::query()
            ->with('academicYear')
            ->where('student_id', $student->id)
            ->latest('invoice_date');

        return $this->listing(
            'My invoices',
            'Invoices associated with your student account.',
            ['Invoice', 'Academic year', 'Term', 'Due date', 'Amount', 'Status'],
            $query,
            fn (Invoice $invoice) => [
                'cells' => [
                    $invoice->invoice_number,
                    $invoice->academicYear?->name ?? '—',
                    $invoice->term?->label() ?? '—',
                    $invoice->due_date?->format('d M Y') ?? '—',
                    number_format((float) $invoice->total_amount, 2),
                    $invoice->status?->label() ?? '—',
                ],
                'url' => route('student.invoices.show', $invoice),
            ],
            'No invoices are available for your student account.',
            $this->context->schoolClass($student)
        );
    }

    public function invoiceShow(Invoice $invoice): RedirectResponse
    {
        $student = $this->context->student();
        abort_unless((int) $invoice->student_id === (int) $student->id, 404);

        return redirect()->route('invoices.receipt', $invoice);
    }

    public function payments(): View
    {
        $student = $this->context->student();
        $query = Payment::query()
            ->with('invoice')
            ->where('student_id', $student->id)
            ->newestFirst();

        return $this->listing(
            'My payment history',
            'Payments associated with your student account.',
            ['Reference', 'Invoice', 'Date', 'Method', 'Amount', 'Status'],
            $query,
            fn (Payment $payment) => [
                'cells' => [
                    $payment->reference,
                    $payment->invoice?->invoice_number ?? '—',
                    $payment->payment_date?->format('d M Y') ?? '—',
                    $payment->payment_method?->label() ?? '—',
                    number_format((float) $payment->amount, 2),
                    $payment->status?->label() ?? '—',
                ],
                'url' => route('student.payments.show', $payment),
            ],
            'No payments have been recorded for your student account.',
            $this->context->schoolClass($student)
        );
    }

    public function paymentShow(Payment $payment): RedirectResponse
    {
        $student = $this->context->student();
        abort_unless((int) $payment->student_id === (int) $student->id, 404);

        return redirect()->route('payments.receipt.show', $payment);
    }

    public function reportCards(): View
    {
        $student = $this->context->student();
        $query = ReportCard::query()
            ->published()
            ->with(['schoolClass', 'academicYear'])
            ->where('student_id', $student->id)
            ->latest('published_at');

        return $this->listing(
            'My report cards',
            'Report cards published for your student profile.',
            ['Class', 'Academic year', 'Term', 'Published', 'Attendance'],
            $query,
            fn (ReportCard $card) => [
                'cells' => [
                    $card->schoolClass?->class_name ?? '—',
                    $card->academicYear?->name ?? '—',
                    $card->term?->label() ?? '—',
                    $card->published_at?->format('d M Y') ?? '—',
                    $card->attendance_percentage === null ? '—' : $card->attendance_percentage.'%',
                ],
                'url' => route('student.report-cards.show', $card),
            ],
            'No published report cards are available yet.',
            $this->context->schoolClass($student)
        );
    }

    /**
     * Display an individual published report card to a student.
     */

    /**
     * Display an individual published report card to a student.
     */
    public function reportCardShow(ReportCard $reportCard): View
    {
        // Get the currently authenticated student's profile.
        $student = $this->context->student();

        abort_unless($student, 404);

        // Ensure students can only access their own published report cards.
        abort_unless(
            (int) $reportCard->student_id === (int) $student->id
            && $reportCard->isPublished(),
            404
        );

        // Load all relationships required by the report card Blade.
        $reportCard->load([
            'student',
            'schoolClass',
            'academicYear',
            'teacher',
            'subjectResults' => fn ($results) => $results
                ->published()
                ->with(['subject', 'exam']),
        ]);

        // Dedicated report card page.
        return view('student.report-cards.show', [
            'reportCard' => $reportCard,
            'backUrl' => route('student.report-cards.index'),
        ]);
    }

    public function exams(): View
    {
        $schoolClass = $this->context->schoolClass($this->context->student());
        $query = Exam::query()->with('subjects')->orderBy('start_date');

        if ($schoolClass === null) {
            $query->whereRaw('1 = 0');
        } else {
            $query->whereHas('classes', fn (Builder $classes) => $classes->whereKey($schoolClass->id));
        }

        return $this->listing(
            'My exams',
            'Exam sessions assigned to your current class.',
            ['Exam', 'Term', 'Start date', 'End date', 'Subjects'],
            $query,
            fn (Exam $exam) => [
                'cells' => [
                    $exam->name,
                    $exam->term?->label() ?? '—',
                    $exam->start_date?->format('d M Y') ?? '—',
                    $exam->end_date?->format('d M Y') ?? '—',
                    $exam->subjects->pluck('name')->implode(', ') ?: '—',
                ],
                'url' => route('student.exams.show', $exam),
            ],
            'No exams are scheduled for your current class.',
            $schoolClass
        );
    }

    public function examShow(Exam $exam): View
    {
        $schoolClass = $this->context->schoolClass($this->context->student());
        abort_unless($schoolClass !== null && $exam->classes()->whereKey($schoolClass->id)->exists(), 404);
        $exam->load(['academicYear', 'classes', 'subjects']);
        $exam->setRelation('classes', $exam->classes->where('id', $schoolClass->id)->values());

        return $this->details(
            $exam->name,
            'student.exams.index',
            'exams',
            $exam,
            [
                ['Exam', $exam->name],
                ['Academic year', $exam->academicYear?->name],
                ['Term', $exam->term?->label()],
                ['Status', $exam->status?->label()],
                ['Start date', $exam->start_date?->format('d M Y')],
                ['End date', $exam->end_date?->format('d M Y')],
                ['Class', $schoolClass->class_name],
                ['Subject schedule', $exam->subjects
                    ->map(fn ($subject) => $subject->name.' — '
                        .($subject->pivot->exam_date
                            ? \Illuminate\Support\Carbon::parse($subject->pivot->exam_date)->format('d M Y')
                            : '—')
                        .' '.$subject->pivot->start_time.'–'.$subject->pivot->end_time
                        .' · '.$subject->pivot->max_marks.' marks'
                        .($subject->pivot->pass_marks !== null ? ' · '.$subject->pivot->pass_marks.' to pass' : ''))
                    ->implode('; ') ?: '—'],
                ['Instructions', $exam->instructions],
            ],
            $schoolClass
        );
    }

    public function timetable(): View
    {
        $schoolClass = $this->context->schoolClass($this->context->student());
        $query = Timetable::query()
            ->with(['subject', 'teacher'])
            ->orderByRaw("CASE day_of_week WHEN 'Monday' THEN 1 WHEN 'Tuesday' THEN 2 WHEN 'Wednesday' THEN 3 WHEN 'Thursday' THEN 4 WHEN 'Friday' THEN 5 WHEN 'Saturday' THEN 6 WHEN 'Sunday' THEN 7 ELSE 8 END")
            ->orderBy('start_time');

        if ($schoolClass === null) {
            $query->whereRaw('1 = 0');
        } else {
            $query->where('school_class_id', $schoolClass->id);
        }

        return $this->listing(
            'My timetable',
            'Weekly lessons scheduled for your current class.',
            ['Day', 'Time', 'Subject', 'Teacher', 'Room'],
            $query,
            fn (Timetable $slot) => [
                'cells' => [
                    $slot->day_of_week,
                    substr($slot->start_time, 0, 5).'–'.substr($slot->end_time, 0, 5),
                    $slot->subject?->name ?? '—',
                    $slot->teacher?->full_name ?? '—',
                    $slot->room ?: '—',
                ],
                'url' => null,
            ],
            'The school has not published a timetable for your class yet.',
            $schoolClass
        );
    }

    public function announcements(): View
    {
        $query = Announcement::query()
            ->active()
            ->forAudience('student')
            ->latest('publish_date');

        return $this->listing(
            'Announcements',
            'Current announcements for students.',
            ['Announcement', 'Priority', 'Published', 'Expires'],
            $query,
            fn (Announcement $announcement) => [
                'cells' => [
                    $announcement->title,
                    $announcement->priority,
                    $announcement->publish_date?->format('d M Y') ?? '—',
                    $announcement->expiry_date?->format('d M Y') ?? '—',
                ],
                'url' => route('student.announcements.show', $announcement),
            ],
            'There are no current announcements for students.',
            $this->context->schoolClass($this->context->student())
        );
    }

    public function announcementShow(Announcement $announcement): View
    {
        abort_unless(
            Announcement::query()
                ->active()
                ->forAudience('student')
                ->whereKey($announcement->id)
                ->exists(),
            404
        );

        return $this->details(
            $announcement->title,
            'student.announcements.index',
            'announcements',
            $announcement,
            [
                ['Priority', $announcement->priority],
                ['Published', $announcement->publish_date?->format('d M Y')],
                ['Expires', $announcement->expiry_date?->format('d M Y')],
                ['Message', $announcement->message],
            ],
            $this->context->schoolClass($this->context->student())
        );
    }

    private function listing(
        string $title,
        string $description,
        array $columns,
        Builder $query,
        Closure $map,
        string $emptyMessage,
        ?SchoolClass $schoolClass = null
    ): View {
        $search = trim((string) request()->query('search'));
        if ($search !== '') {
            $this->applyListingSearch($query, $search);
        }

        /** @var LengthAwarePaginator $records */
        $records = $query->paginateForIndex(20);
        $records->setCollection($records->getCollection()->map($map));

        return view('student.portal.index', compact(
            'title',
            'description',
            'columns',
            'records',
            'emptyMessage',
            'schoolClass',
            'search'
        ));
    }

    private function applyListingSearch(Builder $query, string $search): void
    {
        $like = '%'.$search.'%';
        $model = $query->getModel();

        $query->where(function (Builder $matches) use ($model, $like, $search): void {
            if ($model instanceof AttendanceRecord) {
                $matches->where('remarks', 'like', $like)
                    ->orWhere('status', 'like', $like)
                    ->orWhereHas('attendance', fn (Builder $attendance) => $attendance
                        ->where('attendance_date', 'like', $like)
                        ->orWhereHas('schoolClass', fn (Builder $schoolClass) => $schoolClass
                            ->where('class_name', 'like', $like))
                        ->orWhereHas('subject', fn (Builder $subject) => $subject
                            ->where('name', 'like', $like)));
            } elseif ($model instanceof SubjectResult) {
                $matches->where('grade', 'like', $like)
                    ->orWhere('remark', 'like', $like)
                    ->orWhereHas('subject', fn (Builder $subject) => $subject->where('name', 'like', $like))
                    ->orWhereHas('exam', fn (Builder $exam) => $exam->where('name', 'like', $like));
            } elseif ($model instanceof Invoice) {
                $matches->where('invoice_number', 'like', $like)
                    ->orWhere('notes', 'like', $like)
                    ->orWhere('status', 'like', $like)
                    ->orWhere('term', 'like', $like)
                    ->orWhereHas('academicYear', fn (Builder $year) => $year->where('name', 'like', $like));
            } elseif ($model instanceof Payment) {
                $matches->where('reference', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('status', 'like', $like);
            } elseif ($model instanceof ReportCard) {
                $matches->where('term', 'like', $like)
                    ->orWhere('teacher_remark', 'like', $like)
                    ->orWhere('head_remark', 'like', $like)
                    ->orWhereHas('academicYear', fn (Builder $year) => $year->where('name', 'like', $like));
            } elseif ($model instanceof Exam) {
                $matches->where('name', 'like', $like)
                    ->orWhere('exam_code', 'like', $like)
                    ->orWhere('instructions', 'like', $like);
            } elseif ($model instanceof Timetable) {
                $matches->where('day_of_week', 'like', $like)
                    ->orWhere('room', 'like', $like)
                    ->orWhereHas('subject', fn (Builder $subject) => $subject->where('name', 'like', $like))
                    ->orWhereHas('teacher', fn (Builder $teacher) => $teacher
                        ->where('first_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like));
            } elseif ($model instanceof Announcement) {
                $matches->where('title', 'like', $like)
                    ->orWhere('message', 'like', $like);
            }

            if (ctype_digit($search)) {
                $matches->orWhereKey((int) $search);
            }
        });
    }

    private function details(
        string $title,
        string $backRoute,
        string $backLabel,
        object $record,
        array $details,
        ?SchoolClass $schoolClass = null,
        ?string $downloadUrl = null,
        ?string $receiptUrl = null
    ): View {
        return view('student.portal.show', [
            'title' => $title,
            'backUrl' => route($backRoute),
            'backLabel' => $backLabel,
            'details' => $details,
            'schoolClass' => $schoolClass,
            'downloadUrl' => $downloadUrl,
            'receiptUrl' => $receiptUrl,
        ]);
    }
}
