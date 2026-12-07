<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Term;
use App\Enums\UserRole;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\Exam;
use App\Models\Expense;
use App\Models\Fee;
use App\Models\FeeCategory;
use App\Models\FinancialReport;
use App\Models\Invoice;
use App\Models\LeaveRequest;
use App\Models\ParentGuardian;
use App\Models\Payment;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SubjectResult;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\User;
use App\Support\RolePermissionCatalog;
use App\Support\StudentPortalContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PortalSearchController extends Controller
{
    public function __invoke(Request $request, StudentPortalContext $studentContext): View
    {
        $request->merge(['q' => trim((string) $request->input('q'))]);
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:100'],
        ]);
        $term = trim($validated['q']);
        $user = $request->user();
        $role = $user->role;
        abort_unless($role instanceof UserRole, 403);

        $results = collect();
        $this->addNotificationResults($results, $term, $user, $role);

        match ($role) {
            UserRole::Admin => $this->searchAdmin($results, $term),
            UserRole::Accountant => $this->searchAccountant($results, $term),
            UserRole::Teacher => $this->searchTeacher($results, $term, $user),
            UserRole::Staff => $this->searchStaff($results, $term, $user),
            UserRole::Student => $this->searchStudent($results, $term, $studentContext),
            UserRole::Parent => $this->searchParent($results, $term, $user),
        };

        $results = $results->filter(function (array $result) use ($user): bool {
            $permission = RolePermissionCatalog::permissionForSearchResult($result['type']);

            return $permission === null || $user->hasPermission($permission);
        });

        $layout = match ($role) {
            UserRole::Admin => 'layouts.admin',
            UserRole::Accountant => 'layouts.accountants',
            UserRole::Teacher => 'layouts.teacher',
            UserRole::Staff => 'layouts.staff',
            UserRole::Student => 'layouts.student',
            UserRole::Parent => 'layouts.parent',
        };

        return view('portal.search', [
            'layout' => $layout,
            'term' => $term,
            'results' => $results->take(50),
        ]);
    }

    private function addNotificationResults(Collection $results, string $term, User $user, UserRole $role): void
    {
        $notifications = $user->notifications()
            ->where('data', 'like', '%'.$term.'%')
            ->latest()
            ->limit(6)
            ->get();

        foreach ($notifications as $notification) {
            $results->push([
                'type' => 'Notification',
                'title' => $notification->data['title'] ?? 'Notification',
                'details' => $notification->data['message'] ?? '',
                'url' => route($role->value.'.notify.show', $notification->id),
            ]);
        }
    }

    private function searchAdmin(Collection $results, string $term): void
    {
        $this->add($results, User::query(), $term, ['first_name', 'last_name', 'email', 'username', 'phone_number'], 'User', fn (User $item) => $item->full_name, fn (User $item) => $item->email.' · '.$item->role_label, fn (User $item) => route('admin.users.show', $item));
        $this->add($results, Student::query(), $term, ['first_name', 'last_name', 'student_no', 'email', 'username'], 'Student', fn (Student $item) => $item->full_name, fn (Student $item) => 'Student number '.$item->student_no, fn (Student $item) => route('admin.students.show', $item));
        $this->add($results, ParentGuardian::query(), $term, ['first_name', 'last_name', 'email', 'phone_number'], 'Parent', fn (ParentGuardian $item) => $item->full_name, fn (ParentGuardian $item) => $item->email, fn (ParentGuardian $item) => route('admin.parents.show', $item));
        $this->add($results, Teacher::query(), $term, ['first_name', 'last_name', 'employment_number', 'email', 'department'], 'Teacher', fn (Teacher $item) => $item->full_name, fn (Teacher $item) => $item->email.' · '.$item->department, fn (Teacher $item) => route('admin.teachers.show', $item));
        $this->add($results, SchoolClass::query(), $term, ['class_name', 'code', 'section', 'room'], 'Class', fn (SchoolClass $item) => $item->class_name, fn (SchoolClass $item) => trim(($item->code ?? '').' '.$item->section), fn (SchoolClass $item) => route('admin.classes.show', $item));
        $this->add($results, Subject::query(), $term, ['name', 'code', 'category', 'description'], 'Subject', fn (Subject $item) => $item->name, fn (Subject $item) => $item->code, fn (Subject $item) => route('admin.subjects.show', $item));
        $this->add($results, Assignment::query()->with(['subject', 'schoolClass']), $term, ['title', 'instructions'], 'Assignment', fn (Assignment $item) => $item->title, fn (Assignment $item) => trim(($item->subject?->name ?? '').' · '.($item->schoolClass?->class_name ?? '')), fn (Assignment $item) => route('admin.assignments.show', $item));
        $this->add($results, Exam::query(), $term, ['name', 'exam_code', 'instructions'], 'Exam', fn (Exam $item) => $item->name, fn (Exam $item) => $item->exam_code, fn (Exam $item) => route('admin.exams.show', $item));
        $this->add($results, Invoice::query()->with('student'), $term, ['invoice_number', 'notes'], 'Invoice', fn (Invoice $item) => $item->invoice_number, fn (Invoice $item) => ($item->student?->full_name ?? 'Student unavailable').' · '.number_format((float) $item->total_amount, 2), fn (Invoice $item) => route('admin.invoices.show', $item), ['student' => ['first_name', 'last_name', 'student_no']]);
        $this->add($results, Payment::query()->with(['student', 'invoice']), $term, ['reference', 'description'], 'Payment', fn (Payment $item) => $item->reference, fn (Payment $item) => ($item->student?->full_name ?? 'Student unavailable').' · '.number_format((float) $item->amount, 2), fn (Payment $item) => route('admin.payments.show', $item), ['student' => ['first_name', 'last_name', 'student_no'], 'invoice' => ['invoice_number']]);
        $this->add($results, Fee::query()->with('student'), $term, ['term', 'status', 'notes'], 'Fee record', fn (Fee $item) => $item->student?->full_name ?? 'Fee record', fn (Fee $item) => $this->feeTermLabel($item).' · '.number_format((float) $item->total_amount, 2), fn (Fee $item) => route('admin.fees.show', $item), ['student' => ['first_name', 'last_name', 'student_no']]);
        $this->add($results, FeeCategory::query(), $term, ['name', 'category_no', 'description', 'applicable_to'], 'Fee category', fn (FeeCategory $item) => $item->name, fn (FeeCategory $item) => $item->category_no, fn (FeeCategory $item) => route('admin.fee-categories.show', $item));
        $this->add($results, Expense::query(), $term, ['title', 'expense_no', 'vendor', 'reference', 'description'], 'Expense', fn (Expense $item) => $item->title, fn (Expense $item) => $item->expense_no.' · '.number_format((float) $item->amount, 2), fn (Expense $item) => route('admin.expenses.show', $item));
        $this->add($results, LeaveRequest::query()->with('user'), $term, ['reason', 'notes'], 'Leave request', fn (LeaveRequest $item) => $item->user?->full_name ?? 'Leave request', fn (LeaveRequest $item) => $item->leave_type->value.' · '.ucfirst($item->status->value), fn (LeaveRequest $item) => route('admin.leaves.show', $item), ['user' => ['first_name', 'last_name', 'email']]);
        $this->add($results, Announcement::query(), $term, ['title', 'message'], 'Announcement', fn (Announcement $item) => $item->title, fn (Announcement $item) => ucfirst($item->status->value), fn (Announcement $item) => route('admin.announcements.show', $item));
    }

    private function searchAccountant(Collection $results, string $term): void
    {
        $this->add($results, User::query()->whereKey(auth()->id()), $term, ['first_name', 'last_name', 'email', 'username', 'phone_number'], 'Profile', fn (User $item) => $item->full_name, fn (User $item) => $item->email, fn () => route('profile.show'));
        $this->add($results, Student::query(), $term, ['first_name', 'last_name', 'student_no', 'email'], 'Student', fn (Student $item) => $item->full_name, fn (Student $item) => 'Student number '.$item->student_no, fn (Student $item) => route('accountant.students.show', $item));
        $this->add($results, Invoice::query()->with('student'), $term, ['invoice_number', 'notes'], 'Invoice', fn (Invoice $item) => $item->invoice_number, fn (Invoice $item) => ($item->student?->full_name ?? 'Student unavailable').' · '.number_format((float) $item->total_amount, 2), fn (Invoice $item) => route('accountant.invoices.show', $item), ['student' => ['first_name', 'last_name', 'student_no']]);
        $this->add($results, Payment::query()->with(['student', 'invoice']), $term, ['reference', 'description'], 'Payment', fn (Payment $item) => $item->reference, fn (Payment $item) => ($item->student?->full_name ?? 'Student unavailable').' · '.number_format((float) $item->amount, 2), fn (Payment $item) => route('accountant.payments.show', $item), ['student' => ['first_name', 'last_name', 'student_no'], 'invoice' => ['invoice_number']]);
        $this->add($results, Fee::query()->with('student'), $term, ['term', 'status', 'notes'], 'Fee record', fn (Fee $item) => $item->student?->full_name ?? 'Fee record', fn (Fee $item) => ($item->term?->label() ?? '').' · '.number_format((float) $item->total_amount, 2), fn (Fee $item) => route('accountant.fees.show', $item), ['student' => ['first_name', 'last_name', 'student_no']]);
        $this->add($results, FeeCategory::query(), $term, ['name', 'category_no', 'description', 'applicable_to'], 'Fee category', fn (FeeCategory $item) => $item->name, fn (FeeCategory $item) => $item->category_no, fn (FeeCategory $item) => route('accountant.fee-categories.show', $item));
        $this->add($results, Expense::query(), $term, ['title', 'expense_no', 'vendor', 'reference', 'description'], 'Expense', fn (Expense $item) => $item->title, fn (Expense $item) => $item->expense_no.' · '.number_format((float) $item->amount, 2), fn (Expense $item) => route('accountant.expenses.show', $item));
        $this->add($results, FinancialReport::query(), $term, ['title', 'report_type', 'summary', 'notes'], 'Financial report', fn (FinancialReport $item) => $item->title, fn (FinancialReport $item) => $item->report_type, fn (FinancialReport $item) => route('accountant.finance-report.show', $item));
        $this->add($results, LeaveRequest::query()->with('user'), $term, ['reason', 'notes'], 'Leave request', fn (LeaveRequest $item) => $item->user?->full_name ?? 'Leave request', fn (LeaveRequest $item) => $item->leave_type->value.' · '.ucfirst($item->status->value), fn (LeaveRequest $item) => route('accountant.leaves.show', $item), ['user' => ['first_name', 'last_name', 'email']]);
    }

    private function searchTeacher(Collection $results, string $term, User $user): void
    {
        $this->add($results, User::query()->whereKey($user->id), $term, ['first_name', 'last_name', 'email', 'username', 'phone_number'], 'Profile', fn (User $item) => $item->full_name, fn (User $item) => $item->email, fn () => route('profile.show'));
        $teacher = Teacher::query()->where('user_id', $user->id)->first();
        $classes = $teacher?->classes()->with(['academicYear', 'subjects'])->get() ?? collect();
        $classIds = $classes->modelKeys();
        $this->add($results, SchoolClass::query()->whereIn('id', $classIds), $term, ['class_name', 'code', 'section'], 'Class', fn (SchoolClass $item) => $item->class_name, fn (SchoolClass $item) => $item->section ?? '', fn (SchoolClass $item) => route('teacher.classes.index'));
        $studentsInClasses = Student::query()->where(function (Builder $query) use ($classes): void {
            if ($classes->isEmpty()) {
                $query->whereRaw('1 = 0');

                return;
            }

            foreach ($classes as $class) {
                $query->orWhere(function (Builder $classStudents) use ($class): void {
                    $classStudents->where('school_class_id', $class->id)
                        ->orWhereHas('enrollments', fn (Builder $enrollments) => $enrollments
                            ->where('school_class_id', $class->id)
                            ->where('academic_year_id', $class->academic_year_id));
                });
            }
        });
        $this->add($results, $studentsInClasses, $term, ['first_name', 'last_name', 'student_no', 'email'], 'Student', fn (Student $item) => $item->full_name, fn (Student $item) => 'Student number '.$item->student_no, fn (Student $item) => route('teacher.students.show', $item));
        $this->add($results, Assignment::query()->with(['subject', 'schoolClass'])->whereIn('school_class_id', $classIds), $term, ['title', 'instructions'], 'Assignment', fn (Assignment $item) => $item->title, fn (Assignment $item) => trim(($item->subject?->name ?? '').' · '.($item->schoolClass?->class_name ?? '')), fn (Assignment $item) => route('teacher.assignments.show', $item));
        $this->add($results, Exam::query()->whereHas('classes', fn (Builder $examClasses) => $examClasses->whereIn('school_classes.id', $classIds)), $term, ['name', 'exam_code', 'instructions'], 'Exam', fn (Exam $item) => $item->name, fn (Exam $item) => $item->exam_code, fn (Exam $item) => route('teacher.exams.show', $item));
        $this->add($results, Subject::query()->whereHas('schoolClasses', fn (Builder $classes) => $classes->whereIn('school_classes.id', $classIds)), $term, ['name', 'code', 'category', 'description'], 'Subject', fn (Subject $item) => $item->name, fn (Subject $item) => $item->code, fn (Subject $item) => route('teacher.subjects.index'));
        $this->add($results, Announcement::query()->where('created_by', $user->id), $term, ['title', 'message'], 'Announcement', fn (Announcement $item) => $item->title, fn (Announcement $item) => ucfirst($item->status->value), fn (Announcement $item) => route('admin.announcements.show', $item));
        $this->add($results, Attendance::query()->with(['schoolClass', 'subject'])->whereIn('school_class_id', $classIds), $term, ['attendance_date'], 'Attendance', fn (Attendance $item) => $item->attendance_date->format('M j, Y'), fn (Attendance $item) => trim(($item->schoolClass?->class_name ?? '').' · '.($item->subject?->name ?? 'Whole day')), fn (Attendance $item) => route('teacher.attendances.show', $item), ['schoolClass' => ['class_name'], 'subject' => ['name']]);
        $subjectResults = SubjectResult::query()->with(['student', 'subject', 'exam'])->where(function (Builder $query) use ($classes): void {
            $query->whereRaw('1 = 0');

            foreach ($classes as $class) {
                if ($class->subjects->isEmpty()) {
                    continue;
                }

                $query->orWhere(function (Builder $pair) use ($class): void {
                    $pair->whereIn('subject_id', $class->subjects->modelKeys())
                        ->whereHas('exam', fn (Builder $exams) => $exams
                            ->where('academic_year_id', $class->academic_year_id)
                            ->whereHas('classes', fn (Builder $examClasses) => $examClasses->where('school_classes.id', $class->id)))
                        ->whereHas('student', fn (Builder $students) => $students->where(function (Builder $classStudents) use ($class): void {
                            $classStudents->where('school_class_id', $class->id)
                                ->orWhereHas('enrollments', fn (Builder $enrollments) => $enrollments
                                    ->where('school_class_id', $class->id)
                                    ->where('academic_year_id', $class->academic_year_id));
                        }));
                });
            }

        });
        $this->add($results, $subjectResults, $term, ['grade', 'remark', 'status'], 'Subject result', fn (SubjectResult $item) => $item->student?->full_name ?? 'Subject result', fn (SubjectResult $item) => trim(($item->subject?->name ?? '').' · '.($item->exam?->name ?? '').' · '.$item->grade), fn (SubjectResult $item) => route('teacher.subject-results.show', $item), ['subject' => ['name'], 'exam' => ['name'], 'student' => ['first_name', 'last_name', 'student_no']]);
        $this->add($results, LeaveRequest::query()->where('user_id', $user->id), $term, ['reason', 'notes', 'leave_type', 'status'], 'Leave request', fn (LeaveRequest $item) => $item->leave_type->value, fn (LeaveRequest $item) => $item->reason, fn (LeaveRequest $item) => route('teacher.leaves.show', $item));
    }

    private function searchStaff(Collection $results, string $term, User $user): void
    {
        $this->add($results, User::query()->whereKey($user->id), $term, ['first_name', 'last_name', 'email', 'username', 'phone_number'], 'Profile', fn (User $item) => $item->full_name, fn (User $item) => $item->email, fn () => route('profile.show'));
        $this->add($results, Exam::query(), $term, ['name', 'exam_code', 'instructions'], 'Exam', fn (Exam $item) => $item->name, fn (Exam $item) => $item->exam_code, fn (Exam $item) => route('staff.exams.show', $item));
        $this->add($results, LeaveRequest::query()->where('user_id', $user->id), $term, ['reason', 'notes', 'leave_type', 'status'], 'Leave request', fn (LeaveRequest $item) => $item->leave_type->value, fn (LeaveRequest $item) => $item->reason, fn (LeaveRequest $item) => route('staff.leaves.show', $item));
        $this->add($results, Announcement::query()->where('created_by', $user->id), $term, ['title', 'message'], 'Announcement', fn (Announcement $item) => $item->title, fn (Announcement $item) => ucfirst($item->status->value), fn (Announcement $item) => route('admin.announcements.show', $item));
    }

    private function searchStudent(Collection $results, string $term, StudentPortalContext $context): void
    {
        $this->add($results, User::query()->whereKey(auth()->id()), $term, ['first_name', 'last_name', 'email', 'username', 'phone_number'], 'Profile', fn (User $item) => $item->full_name, fn (User $item) => $item->email, fn () => route('profile.show'));
        $student = $context->student();
        $class = $context->schoolClass($student);
        $classIds = collect([$class?->id])->filter()->values();
        $this->add($results, SchoolClass::query()->whereIn('id', $classIds), $term, ['class_name', 'code', 'section'], 'Class', fn (SchoolClass $item) => $item->class_name, fn (SchoolClass $item) => $item->section ?? '', fn (SchoolClass $item) => route('student.classes.show', $item));
        $this->add($results, Subject::query()->whereHas('schoolClasses', fn (Builder $classes) => $classes->whereIn('school_classes.id', $classIds)), $term, ['name', 'code', 'category', 'description'], 'Subject', fn (Subject $item) => $item->name, fn (Subject $item) => $item->code, fn (Subject $item) => route('student.subjects.show', $item));
        $this->add($results, Assignment::query()->with(['subject', 'schoolClass'])->whereIn('school_class_id', $classIds)->whereIn('subject_id', $class?->subjects->modelKeys() ?? []), $term, ['title', 'instructions'], 'Assignment', fn (Assignment $item) => $item->title, fn (Assignment $item) => trim(($item->subject?->name ?? '').' · '.($item->schoolClass?->class_name ?? '')), fn (Assignment $item) => route('student.assignments.show', $item));
        $this->add($results, AttendanceRecord::query()->with(['attendance.subject', 'attendance.schoolClass'])->where('student_id', $student->id)->whereHas('attendance'), $term, ['remarks', 'status'], 'Attendance', fn (AttendanceRecord $item) => $item->attendance?->attendance_date?->format('M j, Y') ?? 'Attendance record', fn (AttendanceRecord $item) => trim(($item->attendance?->subject?->name ?? 'Whole day').' · '.($item->status?->value ?? '')), fn (AttendanceRecord $item) => route('student.attendances.show', $item), ['attendance.schoolClass' => ['class_name'], 'attendance.subject' => ['name']]);
        $this->add($results, Timetable::query()->with(['subject', 'teacher'])->whereIn('school_class_id', $classIds), $term, ['day_of_week', 'room'], 'Timetable', fn (Timetable $item) => $item->day_of_week.' · '.($item->subject?->name ?? 'Lesson'), fn (Timetable $item) => trim(($item->start_time ?? '').'–'.($item->end_time ?? '').' · '.($item->room ?? '')), fn () => route('student.timetable'), ['subject' => ['name'], 'teacher' => ['first_name', 'last_name']]);
        $this->add($results, Invoice::query()->where('student_id', $student->id), $term, ['invoice_number', 'notes', 'status', 'term'], 'Invoice', fn (Invoice $item) => $item->invoice_number, fn (Invoice $item) => number_format((float) $item->total_amount, 2).' · '.$item->status->value, fn (Invoice $item) => route('student.invoices.show', $item));
        $this->add($results, Payment::query()->where('student_id', $student->id), $term, ['reference', 'description', 'status'], 'Payment', fn (Payment $item) => $item->reference, fn (Payment $item) => number_format((float) $item->amount, 2).' · '.$item->status->value, fn (Payment $item) => route('student.payments.show', $item));
        $this->add($results, Exam::query()->whereHas('classes', fn (Builder $classes) => $classes->whereIn('school_classes.id', $classIds)), $term, ['name', 'exam_code', 'instructions'], 'Exam', fn (Exam $item) => $item->name, fn (Exam $item) => $item->exam_code, fn (Exam $item) => route('student.exams.show', $item));
        $this->add($results, ReportCard::query()->where('student_id', $student->id)->published(), $term, ['term', 'teacher_remark', 'head_remark'], 'Report card', fn (ReportCard $item) => 'Report card · '.$item->term->label(), fn (ReportCard $item) => $item->academicYear?->name ?? '', fn (ReportCard $item) => route('student.report-cards.show', $item));
        $this->add($results, SubjectResult::query()->where('student_id', $student->id)->published(), $term, ['grade', 'remark', 'status'], 'Subject result', fn (SubjectResult $item) => $item->subject?->name ?? 'Subject result', fn (SubjectResult $item) => ($item->exam?->name ?? '').' · '.$item->grade, fn (SubjectResult $item) => route('student.subject-results.show', $item), ['subject' => ['name'], 'exam' => ['name']]);
        $this->add($results, Announcement::query()->active()->forAudience('student'), $term, ['title', 'message'], 'Announcement', fn (Announcement $item) => $item->title, fn (Announcement $item) => 'Published announcement', fn (Announcement $item) => route('student.announcements.show', $item));
    }

    private function searchParent(Collection $results, string $term, User $user): void
    {
        $this->add($results, User::query()->whereKey($user->id), $term, ['first_name', 'last_name', 'email', 'username', 'phone_number'], 'Profile', fn (User $item) => $item->full_name, fn (User $item) => $item->email, fn () => route('profile.show'));
        $parent = ParentGuardian::query()->where('user_id', $user->id)->first();
        $children = $parent ? Student::query()->where('parent_guardian_id', $parent->id)->get() : collect();
        $studentIds = $children->modelKeys();
        $classIds = $children->pluck('school_class_id')
            ->concat($children->flatMap(fn (Student $child) => $child->enrollments()->pluck('school_class_id')))
            ->filter()->unique()->values();
        $this->add($results, Student::query()->whereIn('id', $studentIds), $term, ['first_name', 'last_name', 'student_no', 'email'], 'Child', fn (Student $item) => $item->full_name, fn (Student $item) => 'Student number '.$item->student_no, fn (Student $item) => route('parent.children.show', $item));
        $this->add($results, Invoice::query()->whereIn('student_id', $studentIds), $term, ['invoice_number', 'notes', 'status', 'term'], 'Invoice', fn (Invoice $item) => $item->invoice_number, fn (Invoice $item) => number_format((float) $item->total_amount, 2).' · '.$item->status->value, fn (Invoice $item) => route('parent.invoices.show', $item));
        $this->add($results, Payment::query()->whereIn('student_id', $studentIds), $term, ['reference', 'description', 'status'], 'Payment', fn (Payment $item) => $item->reference, fn (Payment $item) => number_format((float) $item->amount, 2).' · '.$item->status->value, fn (Payment $item) => route('parent.payments.show', $item));
        $this->add($results, AttendanceRecord::query()->with(['student', 'attendance.subject', 'attendance.schoolClass'])->whereIn('student_id', $studentIds)->whereHas('attendance'), $term, ['remarks', 'status'], 'Attendance', fn (AttendanceRecord $item) => $item->student?->full_name.' · '.($item->attendance?->attendance_date?->format('M j, Y') ?? 'Attendance record'), fn (AttendanceRecord $item) => trim(($item->attendance?->subject?->name ?? 'Whole day').' · '.($item->status?->value ?? '')), fn (AttendanceRecord $item) => route('parent.attendances.show', $item), ['attendance.schoolClass' => ['class_name'], 'attendance.subject' => ['name']]);
        $this->add($results, Assignment::query()->with(['subject', 'schoolClass'])->whereIn('school_class_id', $classIds), $term, ['title', 'instructions'], 'Assignment', fn (Assignment $item) => $item->title, fn (Assignment $item) => trim(($item->subject?->name ?? '').' · '.($item->schoolClass?->class_name ?? '')), fn (Assignment $item) => route('parent.assignments.show', $item));
        $this->add($results, Exam::query()->whereHas('classes', fn (Builder $examClasses) => $examClasses->whereIn('school_classes.id', $classIds)), $term, ['name', 'exam_code', 'instructions'], 'Exam', fn (Exam $item) => $item->name, fn (Exam $item) => $item->exam_code, fn (Exam $item) => route('parent.exams.show', $item));
        $this->add($results, ReportCard::query()->whereIn('student_id', $studentIds)->published(), $term, ['term', 'teacher_remark', 'head_remark'], 'Report card', fn (ReportCard $item) => 'Report card · '.$item->term->label(), fn (ReportCard $item) => $item->academicYear?->name ?? '', fn (ReportCard $item) => route('parent.report-cards.show', $item));
        $this->add($results, SubjectResult::query()->whereIn('student_id', $studentIds)->published(), $term, ['grade', 'remark', 'status'], 'Subject result', fn (SubjectResult $item) => $item->subject?->name ?? 'Subject result', fn (SubjectResult $item) => ($item->exam?->name ?? '').' · '.$item->grade, fn (SubjectResult $item) => route('parent.subject-results.show', $item), ['subject' => ['name'], 'exam' => ['name']]);
    }

    /**
     * @param  array<int, string>  $columns
     * @param  array<string, array<int, string>>  $relatedColumns
     */
    private function add(
        Collection $results,
        Builder $query,
        string $term,
        array $columns,
        string $type,
        callable $title,
        callable $details,
        callable $url,
        array $relatedColumns = [],
    ): void {
        $like = '%'.$term.'%';
        $records = $query->where(function (Builder $matches) use ($columns, $relatedColumns, $like, $term): void {
            foreach ($columns as $column) {
                $matches->orWhere($column, 'like', $like);
            }

            if (ctype_digit($term)) {
                $matches->orWhereKey((int) $term);
            }

            foreach ($relatedColumns as $relation => $relationColumns) {
                $matches->orWhereHas($relation, function (Builder $related) use ($relationColumns, $like): void {
                    $related->where(function (Builder $fields) use ($relationColumns, $like): void {
                        foreach ($relationColumns as $column) {
                            $fields->orWhere($column, 'like', $like);
                        }
                    });
                });
            }
        })->latest('id')->limit(6)->get();

        foreach ($records as $record) {
            $results->push([
                'type' => $type,
                'title' => $title($record),
                'details' => $details($record),
                'url' => $url($record),
            ]);
        }
    }

    private function feeTermLabel(Fee $fee): string
    {
        $storedTerm = $fee->getRawOriginal('term');

        if (! is_string($storedTerm) || $storedTerm === '') {
            return 'Term unavailable';
        }

        foreach (Term::cases() as $term) {
            if ($term->value === $storedTerm || strcasecmp($term->label(), $storedTerm) === 0) {
                return $term->label();
            }
        }

        return $storedTerm;
    }
}
