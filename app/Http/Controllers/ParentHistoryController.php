<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\Exam;
use App\Models\Invoice;
use App\Models\ParentGuardian;
use App\Models\Payment;
use App\Models\ReportCard;
use App\Models\Student;
use App\Models\SubjectResult;
use BackedEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParentHistoryController extends Controller
{
    private const TITLES = [
        'attendances' => 'Attendance history',
        'assignments' => 'Assignments',
        'subject-results' => 'Subject results',
        'exams' => 'Examination schedules',
        'report-cards' => 'Report cards',
        'invoices' => 'Invoices',
        'payments' => 'Payment history',
    ];

    public function assignmentsIndex(Request $request): View
    {
        return $this->indexFor($request, 'assignments');
    }

    public function subjectResultsIndex(Request $request): View
    {
        return $this->indexFor($request, 'subject-results');
    }

    public function examsIndex(Request $request): View
    {
        return $this->indexFor($request, 'exams');
    }

    public function reportCardsIndex(Request $request): View
    {
        return $this->indexFor($request, 'report-cards');
    }

    public function invoicesIndex(Request $request): View
    {
        return $this->indexFor($request, 'invoices');
    }

    public function paymentsIndex(Request $request): View
    {
        return $this->indexFor($request, 'payments');
    }

    public function attendanceShow(int $record): View
    {
        return $this->showRecord('attendances', $record);
    }

    public function assignmentShow(int $record): View
    {
        return $this->showRecord('assignments', $record);
    }

    public function subjectResultShow(int $record): View
    {
        return $this->showRecord('subject-results', $record);
    }

    public function examShow(int $record): View
    {
        return $this->showRecord('exams', $record);
    }

    public function reportCardShow(int $record): View
    {
        return $this->showRecord('report-cards', $record);
    }

    public function invoiceShow(int $record): View|RedirectResponse
    {
        return $this->showRecord('invoices', $record);
    }

    public function paymentShow(int $record): View|RedirectResponse
    {
        return $this->showRecord('payments', $record);
    }

    private function indexFor(Request $request, string $type): View
    {
        $children = $this->children();
        $childIds = $children->modelKeys();
        $selectedChild = null;

        if ($request->filled('student_id')) {
            $selectedChild = $children->firstWhere('id', $request->integer('student_id'));
            abort_if($selectedChild === null, 404);
        }

        $request->validate([
            'student_id' => ['nullable', 'integer'],
        ]);

        $studentIds = $selectedChild ? [$selectedChild->id] : $childIds;
        $visibleChildren = $selectedChild === null
            ? $children
            : $children->where('id', $selectedChild->id);
        $classIds = $visibleChildren
            ->pluck('school_class_id')
            ->concat($visibleChildren->flatMap(
                fn ($child) => $child->enrollments->pluck('school_class_id')
            ))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $query = $this->historyQuery($type, $studentIds, $classIds);

        $records = $query->paginateForIndex(20);
        $records->setCollection($records->getCollection()->map(
            fn ($record) => $this->row($type, $record, $visibleChildren)
        ));

        return view('parent.history.index', [
            'type' => $type,
            'title' => self::TITLES[$type],
            'records' => $records,
            'children' => $children,
            'selectedChild' => $selectedChild,
            'columns' => $this->columns($type),
        ]);
    }

    private function showRecord(string $type, int $record): View|RedirectResponse
    {
        $children = $this->children();
        $childIds = $children->modelKeys();
        $classIds = $children->pluck('school_class_id')
            ->concat($children->flatMap(fn ($child) => $child->enrollments->pluck('school_class_id')))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $item = $this->historyQuery($type, $childIds, $classIds)->findOrFail($record);

        $item->loadMissing(match ($type) {
            'attendances' => ['student.schoolClass', 'attendance.subject'],
            'assignments' => ['schoolClass', 'subject', 'academicYear', 'teacher'],
            'subject-results' => ['student.schoolClass', 'subject', 'exam'],
            'report-cards' => ['student.schoolClass', 'academicYear', 'teacher'],
            'invoices' => ['student.schoolClass', 'academicYear'],
            'payments' => ['student.schoolClass', 'invoice'],
            'exams' => ['academicYear', 'classes', 'subjects'],
        });

        if ($type === 'exams') {
            $item->setRelation('classes', $item->classes->whereIn('id', $classIds)->values());
            $item->setAttribute(
                'visible_child_names',
                $this->examChildren($item, $children)->pluck('full_name')->implode(', ')
            );
        }

        if ($type === 'report-cards') {
            $item->load(['subjectResults' => function ($query) use ($item) {
                $results = $query->getRelated();

                $query->where($results->qualifyColumn('student_id'), $item->student_id)
                    ->where($results->qualifyColumn('status'), 'published')
                    ->with(['subject', 'exam']);
            }]);
        }

        if ($type === 'invoices') {
            return redirect()->route('invoices.receipt', $item);
        }

        if ($type === 'payments') {
            return redirect()->route('payments.receipt.show', $item);
        }

        return view('parent.history.show', [
            'type' => $type,
            'title' => self::TITLES[$type],
            'item' => $item,
            'details' => $this->details($type, $item),
            'backUrl' => route($this->indexRoute($type)),
            'receiptUrl' => $type === 'payments'
                ? route('payments.receipt.download', $item)
                : null,
        ]);
    }

    /**
     * @param  array<int, int>  $studentIds
     * @param  array<int, int>  $classIds
     */
    private function historyQuery(string $type, array $studentIds, array $classIds): Builder
    {
        return match ($type) {
            'attendances' => AttendanceRecord::query()
                ->with(['student.schoolClass', 'attendance'])
                ->whereIn('student_id', $studentIds)
                ->orderByDesc(Attendance::select('attendance_date')
                    ->whereColumn('attendances.id', 'attendance_records.attendance_id')),
            'assignments' => Assignment::query()
                ->with(['schoolClass', 'subject', 'academicYear'])
                ->whereIn('school_class_id', $classIds)
                ->orderByDesc('assigned_date'),
            'subject-results' => SubjectResult::query()
                ->with(['student.schoolClass', 'subject', 'exam'])
                ->whereIn('student_id', $studentIds)
                ->where('status', 'published')
                ->latest(),
            'report-cards' => ReportCard::query()
                ->with(['student.schoolClass', 'academicYear', 'teacher'])
                ->whereIn('student_id', $studentIds)
                ->published()
                ->latest('id'),
            'invoices' => Invoice::query()
                ->with(['student.schoolClass', 'academicYear'])
                ->whereIn('student_id', $studentIds)
                ->latest('id'),
            'payments' => Payment::query()
                ->with(['student.schoolClass', 'invoice'])
                ->whereIn('student_id', $studentIds)
                ->newestFirst(),
            'exams' => Exam::query()
                ->with(['academicYear', 'classes', 'subjects'])
                ->whereHas('classes', fn (Builder $classes) => $classes->whereIn('school_classes.id', $classIds))
                ->orderByDesc('start_date'),
        };
    }

    private function row(string $type, mixed $record, $children): array
    {
        $childName = $record->student?->full_name ?? '—';
        $assignmentChildren = $type === 'assignments'
            ? $children->filter(fn ($child) => (int) $child->school_class_id === (int) $record->school_class_id
                || $child->enrollments->contains('school_class_id', $record->school_class_id))
                ->map(fn ($child) => $child->full_name)
                ->implode(', ')
            : '';

        $cells = match ($type) {
            'assignments' => [
                $assignmentChildren ?: '—',
                $record->title,
                $record->subject?->name ?? $record->subject?->subject_name ?? '—',
                $record->schoolClass?->name ?? $record->schoolClass?->class_name ?? '—',
                $this->date($record->assigned_date),
                $this->date($record->due_date),
            ],
            'subject-results' => [
                $childName,
                $record->subject?->name ?? $record->subject?->subject_name ?? '—',
                $record->exam?->name ?? '—',
                $record->total_score ?? '—',
                $record->grade ?? '—',
            ],
            'exams' => [
                $this->examChildren($record, $children)->pluck('full_name')->implode(', ') ?: '—',
                $record->name,
                $record->academicYear?->name ?? '—',
                $this->plain($record->term),
                $this->date($record->start_date),
                $this->date($record->end_date),
                $this->plain($record->status),
            ],
            'report-cards' => [
                $childName,
                $record->academicYear?->name ?? '—',
                $this->plain($record->term),
                $this->date($record->published_at),
            ],
            'invoices' => [
                $childName,
                $record->invoice_number,
                $this->plain($record->term),
                $this->money($record->total_amount),
                $this->plain($record->status),
                $this->date($record->due_date),
            ],
            'payments' => [
                $childName,
                $record->reference,
                $this->paymentInvoice($record)?->invoice_number ?? '—',
                $this->money($record->amount),
                $this->plain($record->status),
                $this->date($record->payment_date),
            ],
        };

        return [
            'cells' => $cells,
            'url' => route($this->showRoute($type), $record->id),
        ];
    }

    private function columns(string $type): array
    {
        return match ($type) {
            'assignments' => ['Child', 'Assignment', 'Subject', 'Class', 'Assigned', 'Due date'],
            'subject-results' => ['Child', 'Subject', 'Assessment', 'Score', 'Grade'],
            'exams' => ['Child', 'Examination', 'Academic year', 'Term', 'Start date', 'End date', 'Status'],
            'report-cards' => ['Child', 'Academic year', 'Term', 'Published'],
            'invoices' => ['Child', 'Invoice', 'Term', 'Amount', 'Status', 'Due date'],
            'payments' => ['Child', 'Reference', 'Invoice', 'Amount', 'Status', 'Paid on'],
        };
    }

    private function details(string $type, mixed $item): array
    {
        $child = $item->student ?? null;
        $class = $item->schoolClass ?? $child?->schoolClass;

        return match ($type) {
            'attendances' => [
                'Child' => $child?->full_name ?? '—',
                'Class' => $class?->name ?? $class?->class_name ?? '—',
                'Date' => $this->date($item->attendance?->attendance_date),
                'Subject' => $item->attendance?->subject?->name ?? 'Whole day',
                'Status' => $this->plain($item->status),
                'Remarks' => $item->remarks ?: '—',
            ],
            'assignments' => [
                'Assignment' => $item->title,
                'Subject' => $item->subject?->name ?? $item->subject?->subject_name ?? '—',
                'Class' => $class?->name ?? $class?->class_name ?? '—',
                'Academic year' => $item->academicYear?->name ?? '—',
                'Assigned date' => $this->date($item->assigned_date),
                'Due date' => $this->date($item->due_date),
                'Instructions' => $item->instructions ?: '—',
            ],
            'subject-results' => [
                'Child' => $child?->full_name ?? '—',
                'Subject' => $item->subject?->name ?? $item->subject?->subject_name ?? '—',
                'Assessment' => $item->exam?->name ?? '—',
                'CA score' => $item->ca_score ?? '—',
                'Exam score' => $item->exam_score ?? '—',
                'Total score' => $item->total_score ?? '—',
                'Grade' => $item->grade ?? '—',
                'Remark' => $item->remark ?? '—',
            ],
            'exams' => [
                'Children' => $item->visible_child_names ?: '—',
                'Examination' => $item->name,
                'Exam code' => $item->exam_code,
                'Academic year' => $item->academicYear?->name ?? '—',
                'Term' => $this->plain($item->term),
                'Status' => $this->plain($item->status),
                'Start date' => $this->date($item->start_date),
                'End date' => $this->date($item->end_date),
                'Classes' => $item->classes->pluck('class_name')->implode(', ') ?: '—',
                'Subject schedule' => $item->subjects
                    ->map(fn ($subject) => $subject->name.' — '.($subject->pivot->exam_date
                        ? \Illuminate\Support\Carbon::parse($subject->pivot->exam_date)->format('M j, Y')
                        : '—')
                        .' '.$subject->pivot->start_time.'–'.$subject->pivot->end_time
                        .' · '.$subject->pivot->max_marks.' marks'
                        .($subject->pivot->pass_marks !== null ? ' · '.$subject->pivot->pass_marks.' to pass' : ''))
                    ->implode('; ') ?: '—',
                'Instructions' => $item->instructions ?: '—',
            ],
            'report-cards' => [
                'Child' => $child?->full_name ?? '—',
                'Class' => $class?->name ?? $class?->class_name ?? '—',
                'Academic year' => $item->academicYear?->name ?? '—',
                'Term' => $this->plain($item->term),
                'Published' => $this->date($item->published_at),
                'Attendance' => $item->attendance_percentage === null
                    ? '—'
                    : $item->attendance_percentage.'%',
                'Teacher remark' => $item->teacher_remark ?: '—',
                'Head remark' => $item->head_remark ?: '—',
            ],
            'invoices' => [
                'Child' => $child?->full_name ?? '—',
                'Invoice number' => $item->invoice_number,
                'Academic year' => $item->academicYear?->name ?? '—',
                'Term' => $this->plain($item->term),
                'Invoice date' => $this->date($item->invoice_date),
                'Due date' => $this->date($item->due_date),
                'Amount' => $this->money($item->total_amount),
                'Status' => $this->plain($item->status),
                'Notes' => $item->notes ?: '—',
            ],
            'payments' => [
                'Child' => $child?->full_name ?? '—',
                'Payment reference' => $item->reference,
                'Invoice' => $this->paymentInvoice($item)?->invoice_number ?? '—',
                'Payment date' => $this->date($item->payment_date),
                'Amount' => $this->money($item->amount),
                'Method' => $this->plain($item->payment_method),
                'Status' => $this->plain($item->status),
                'Description' => $item->description ?: '—',
            ],
        };
    }

    private function children()
    {
        $parent = ParentGuardian::query()
            ->where('user_id', auth()->id())
            ->first();

        abort_if($parent === null, 403, 'No parent profile is linked to your account.');

        return Student::query()
            ->with(['schoolClass', 'enrollments'])
            ->where('parent_guardian_id', $parent->id)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();
    }

    private function examChildren(Exam $exam, $children)
    {
        $examClassIds = $exam->classes->modelKeys();

        return $children->filter(function (Student $child) use ($examClassIds): bool {
            if ($child->school_class_id !== null
                && in_array((int) $child->school_class_id, $examClassIds, true)) {
                return true;
            }

            return $child->enrollments->contains(
                fn ($enrollment): bool => in_array((int) $enrollment->school_class_id, $examClassIds, true)
            );
        });
    }

    private function indexRoute(string $type): string
    {
        return 'parent.'.($type === 'attendances' ? 'attendances' : $type).'.index';
    }

    private function showRoute(string $type): string
    {
        return 'parent.'.($type === 'attendances' ? 'attendances' : $type).'.show';
    }

    private function plain(mixed $value): string
    {
        return $value instanceof BackedEnum ? (string) $value->value : (string) ($value ?? '—');
    }

    private function date(mixed $value): string
    {
        return $value ? $value->format('M j, Y') : '—';
    }

    private function money(mixed $value): string
    {
        return '₦'.number_format((float) $value, 2);
    }

    private function paymentInvoice(Payment $payment): ?Invoice
    {
        return (int) $payment->invoice?->student_id === (int) $payment->student_id
            ? $payment->invoice
            : null;
    }
}
