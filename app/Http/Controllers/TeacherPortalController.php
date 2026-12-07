<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AttendanceRecordStatus;
use App\Enums\SubjectResultStatus;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\Exam;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SubjectResult;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TeacherPortalController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TEACHER CLASSES
    |--------------------------------------------------------------------------
    */

    public function classes(): View
    {
        $classes = $this->assignedClasses();

        $rows = $classes->map(fn (SchoolClass $class) => [
            'cells' => [
                $class->class_name,
                $class->section ?: '—',
                $class->academicYear?->name ?? '—',
                $class->subjects->pluck('name')->implode(', ') ?: 'No subjects assigned',
            ],
            'url' => route('teacher.students.index', [
                'class_id' => $class->id,
            ]),
        ]);

        $records = $this->staticPaginator($rows);

        return $this->indexView(
            'My classes',
            ['Class', 'Section', 'Academic year', 'Subjects'],
            $records,
            $classes
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TEACHER SUBJECTS
    |--------------------------------------------------------------------------
    */

    public function subjects(): View
    {
        $classes = $this->assignedClasses();

        $rows = $classes->flatMap(function (SchoolClass $class) {
            return $class->subjects->map(fn (Subject $subject) => [
                'cells' => [
                    $subject->name,
                    $subject->code ?? '—',
                    $class->class_name,
                    $class->academicYear?->name ?? '—',
                ],
                'url' => route('teacher.students.index', [
                    'class_id' => $class->id,
                ]),
            ]);
        })->values();

        $records = $this->staticPaginator($rows);

        return $this->indexView(
            'My assigned subjects',
            ['Subject', 'Code', 'Class', 'Academic year'],
            $records,
            $classes
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STUDENTS IN ASSIGNED CLASSES
    |--------------------------------------------------------------------------
    */

    public function students(Request $request): View
    {
        $classes = $this->assignedClasses();

        $request->validate([
            'class_id' => [
                'nullable',
                'integer',
            ],
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $selectedClass = null;

        if ($request->filled('class_id')) {
            $selectedClass = $classes->firstWhere(
                'id',
                $request->integer('class_id')
            );

            abort_if($selectedClass === null, 404);
        }

        $availableClasses = $selectedClass
            ? collect([$selectedClass])
            : $classes;

        $query = $this->studentsInAssignedClasses($availableClasses)
            ->with([
                'user',
                'schoolClass',
                'enrollment.schoolClass',
            ]);

        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function (Builder $searchQuery) use ($search): void {
                $searchQuery
                    ->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('student_no', 'like', "%{$search}%")
                    ->orWhereHas('user', function (Builder $userQuery) use ($search): void {
                        $userQuery->where('email', 'like', "%{$search}%");
                    });
            });
        }

        $students = $query
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(20)
            ->withQueryString();

        $rows = $students->getCollection()->map(
            fn (Student $student) => [
                'cells' => [
                    $student->student_no ?? '—',

                    $student->full_name
                        ?? trim(
                            ($student->first_name ?? '').' '.
                            ($student->last_name ?? '')
                        ),

                    $student->schoolClass?->class_name
                        ?? $student->enrollment?->schoolClass?->class_name
                        ?? '—',

                    $student->user?->email ?? '—',

                    $this->enumValue($student->status) ?? '—',
                ],

                'url' => route('teacher.students.show', $student),
            ]
        );

        $students->setCollection($rows);

        return $this->indexView(
            'Students in my classes',
            ['Student No.', 'Student', 'Class', 'Email', 'Status'],
            $students,
            $classes
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STUDENT DETAILS
    |--------------------------------------------------------------------------
    */

    public function studentShow(int $student): View
    {
        $classes = $this->assignedClasses();

        $record = $this->studentsInAssignedClasses($classes)
            ->with([
                'user',
                'schoolClass',
                'enrollment.schoolClass',
            ])
            ->findOrFail($student);

        return view('teacher.portal.student', [
            'student' => $record,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ATTENDANCE INDEX
    |--------------------------------------------------------------------------
    */

    public function attendances(): View
    {
        $classes = $this->assignedClasses();

        $records = $this->attendanceQuery($classes)
            ->with([
                'schoolClass',
                'subject',
                'academicYear',
            ])
            ->latest('attendance_date')
            ->paginate(20)
            ->withQueryString();

        $rows = $records->getCollection()->map(
            fn (Attendance $attendance) => [
                'cells' => [
                    $attendance->attendance_date?->format('M j, Y') ?? '—',
                    $attendance->schoolClass?->class_name ?? '—',
                    $attendance->subject?->name ?? '—',
                    $attendance->academicYear?->name ?? '—',
                ],
                'url' => route('teacher.attendances.show', $attendance),
            ]
        );

        $records->setCollection($rows);

        return $this->indexView(
            'Attendance',
            ['Date', 'Class', 'Subject', 'Academic year'],
            $records,
            $classes,
            [
                [
                    'label' => 'Record attendance',
                    'url' => route('teacher.attendances.create'),
                    'icon' => 'fa-plus',
                ],
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE ATTENDANCE
    |--------------------------------------------------------------------------
    */

    public function attendanceCreate(): View
    {
        $assignedClasses = $this->assignedClasses();

        // Get the academic years belonging to the teacher's assigned classes.
        $academicYears = $assignedClasses
            ->pluck('academicYear')
            ->filter()
            ->unique('id')
            ->values();

        // Only classes with assigned subjects can be used for attendance.
        $classes = $assignedClasses
            ->filter(fn (SchoolClass $class) => $class->subjects->isNotEmpty())
            ->values();

        // Load students for each assigned class.
        $studentsByClass = $classes->mapWithKeys(
            fn (SchoolClass $class) => [
                $class->id => $this->studentsForClass($class),
            ]
        );

        return view('teacher.portal.attendance-create', [
            'academicYears' => $academicYears,
            'classes' => $classes,
            'assignedClasses' => $assignedClasses,
            'hasAssignedClasses' => $assignedClasses->isNotEmpty(),
            'studentsByClass' => $studentsByClass,
            'statuses' => AttendanceRecordStatus::cases(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE ATTENDANCE
    |--------------------------------------------------------------------------
    */

    public function attendanceStore(Request $request): RedirectResponse
    {
        $classes = $this->assignedClasses();

        $data = $request->validate([
            'class_id' => [
                'required',
                'integer',
                Rule::in($classes->modelKeys()),
            ],

            'subject_id' => [
                'required',
                'integer',
                'exists:subjects,id',
            ],

            'attendance_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'records' => [
                'required',
                'array',
                'min:1',
            ],

            'records.*.student_id' => [
                'required',
                'integer',
                'distinct',
                'exists:students,id',
            ],

            'records.*.status' => [
                'required',
                Rule::enum(AttendanceRecordStatus::class),
            ],

            'records.*.remarks' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $class = $classes->firstWhere(
            'id',
            (int) $data['class_id']
        );

        abort_if($class === null, 403);

        $this->assertAssignedSubject(
            $class,
            (int) $data['subject_id']
        );

        $students = $this->studentsForClass($class)->keyBy('id');

        $studentIds = collect($data['records'])
            ->pluck('student_id')
            ->map(fn ($id) => (int) $id);

        if ($studentIds->diff($students->keys())->isNotEmpty()) {
            throw ValidationException::withMessages([
                'records' => 'You can only record attendance for students in your assigned class.',
            ]);
        }

        $alreadyRecorded = Attendance::query()
            ->where('school_class_id', $class->id)
            ->where('subject_id', $data['subject_id'])
            ->whereDate('attendance_date', $data['attendance_date'])
            ->exists();

        if ($alreadyRecorded) {
            throw ValidationException::withMessages([
                'attendance_date' => 'Attendance has already been recorded for this class, subject, and date.',
            ]);
        }

        DB::transaction(function () use ($data, $class): void {
            $attendance = Attendance::create([
                'academic_year_id' => $class->academic_year_id,
                'school_class_id' => $class->id,
                'subject_id' => $data['subject_id'],
                'teacher_id' => $this->teacher()->id,
                'attendance_date' => $data['attendance_date'],
            ]);

            foreach ($data['records'] as $record) {
                AttendanceRecord::create([
                    'attendance_id' => $attendance->id,
                    'student_id' => (int) $record['student_id'],
                    'status' => $record['status'],
                    'remarks' => $record['remarks'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('teacher.attendances.index')
            ->with('success', 'Attendance recorded successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | ATTENDANCE DETAILS
    |--------------------------------------------------------------------------
    */

    public function attendanceShow(Attendance $attendance): View
    {
        $classes = $this->assignedClasses();

        $class = $classes->firstWhere(
            'id',
            $attendance->school_class_id
        );

        abort_if($class === null, 404);

        if ($attendance->subject_id !== null) {
            $this->assertAssignedSubject(
                $class,
                (int) $attendance->subject_id
            );
        }

        $attendance->load([
            'schoolClass',
            'subject',
            'academicYear',
            'records.student',
        ]);

        return view('teacher.portal.attendance-show', [
            'attendance' => $attendance,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ASSIGNMENTS INDEX
    |--------------------------------------------------------------------------
    */

    public function assignments(): View
    {
        $classes = $this->assignedClasses();

        $records = $this->assignmentQuery($classes)
            ->with([
                'schoolClass',
                'subject',
                'academicYear',
            ])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $rows = $records->getCollection()->map(
            fn (Assignment $assignment) => [
                'cells' => [
                    $assignment->title,
                    $assignment->schoolClass?->class_name ?? '—',
                    $assignment->subject?->name ?? '—',
                    $assignment->assigned_date?->format('M j, Y') ?? '—',
                    $assignment->due_date?->format('M j, Y') ?? '—',
                ],
                'url' => route('teacher.assignments.show', $assignment),
            ]
        );

        $records->setCollection($rows);

        return $this->indexView(
            'My subject assignments',
            ['Assignment', 'Class', 'Subject', 'Assigned', 'Due'],
            $records,
            $classes,
            [
                [
                    'label' => 'Create assignment',
                    'url' => route('teacher.assignments.create'),
                    'icon' => 'fa-plus',
                ],
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    public function assignmentCreate(): View
    {
        $assignedClasses = $this->assignedClasses();

        $classes = $assignedClasses
            ->filter(fn (SchoolClass $class) => $class->subjects->isNotEmpty())
            ->values();

        return view('teacher.portal.assignment-create', [
            'classes' => $classes,
            'assignedClasses' => $assignedClasses,
            'hasAssignedClasses' => $assignedClasses->isNotEmpty(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    public function assignmentStore(Request $request): RedirectResponse
    {
        $classes = $this->assignedClasses();

        $data = $request->validate([
            'class_id' => [
                'required',
                'integer',
                Rule::in($classes->modelKeys()),
            ],

            'subject_id' => [
                'required',
                'integer',
                'exists:subjects,id',
            ],

            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'total_marks' => [
                'required',
                'integer',
                'min:1',
                'max:1000',
            ],

            'assigned_date' => [
                'required',
                'date',
            ],

            'due_date' => [
                'required',
                'date',
                'after_or_equal:assigned_date',
            ],

            'instructions' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'attachment' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,zip',
                'max:10240',
            ],
        ]);

        $class = $classes->firstWhere(
            'id',
            (int) $data['class_id']
        );

        abort_if($class === null, 403);

        $this->assertAssignedSubject(
            $class,
            (int) $data['subject_id']
        );

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')
                ->store('assignments', 'public');
        }

        try {
            Assignment::create([
                'title' => $data['title'],
                'academic_year_id' => $class->academic_year_id,
                'subject_id' => $data['subject_id'],
                'school_class_id' => $class->id,
                'teacher_id' => $this->teacher()->id,
                'total_marks' => $data['total_marks'],
                'assigned_date' => $data['assigned_date'],
                'due_date' => $data['due_date'],
                'instructions' => $data['instructions'] ?? null,
                'attachment' => $attachmentPath,
            ]);
        } catch (\Throwable $exception) {
            if ($attachmentPath !== null) {
                Storage::disk('public')->delete($attachmentPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('teacher.assignments.index')
            ->with('success', 'Assignment created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | ASSIGNMENT DETAILS
    |--------------------------------------------------------------------------
    */

    public function assignmentShow(Assignment $assignment): View
    {
        $class = $this->assignedClasses()->firstWhere(
            'id',
            $assignment->school_class_id
        );

        abort_if($class === null, 404);

        $this->assertAssignedSubject(
            $class,
            (int) $assignment->subject_id
        );

        $assignment->load([
            'schoolClass',
            'subject',
            'academicYear',
        ]);

        return view('teacher.portal.assignment-show', [
            'assignment' => $assignment,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SUBJECT RESULTS INDEX
    |--------------------------------------------------------------------------
    */

    public function subjectResults(): View
    {
        $classes = $this->assignedClasses();

        $records = $this->subjectResultQuery($classes)
            ->with([
                'student',
                'subject',
                'exam',
            ])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $rows = $records->getCollection()->map(
            fn (SubjectResult $result) => [
                'cells' => [
                    $result->student?->full_name ?? '—',
                    $result->subject?->name ?? '—',
                    $result->exam?->name ?? '—',
                    $result->total_score ?? '—',
                    $result->grade ?? '—',
                    $this->enumValue($result->status) ?? '—',
                ],
                'url' => route('teacher.subject-results.show', $result),
            ]
        );

        $records->setCollection($rows);

        return $this->indexView(
            'Subject results',
            ['Student', 'Subject', 'Assessment', 'Score', 'Grade', 'Status'],
            $records,
            $classes,
            [
                [
                    'label' => 'Create result',
                    'url' => route('teacher.subject-results.create'),
                    'icon' => 'fa-plus',
                ],
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE SUBJECT RESULT
    |--------------------------------------------------------------------------
    */

    public function subjectResultCreate(): View
    {
        $classes = $this->assignedClasses()
            ->filter(fn (SchoolClass $class) => $class->subjects->isNotEmpty())
            ->values();

        $classIds = $classes->modelKeys();

        $subjectIds = $classes
            ->flatMap(fn (SchoolClass $class) => $class->subjects->modelKeys())
            ->unique()
            ->values();

        $academicYearIds = $classes
            ->pluck('academic_year_id')
            ->filter()
            ->unique()
            ->values();

        $exams = Exam::query()
            ->with([
                'classes',
                'subjects',
            ])
            ->whereIn('academic_year_id', $academicYearIds)
            ->whereHas('subjects', function (Builder $query) use ($subjectIds): void {
                $query->whereIn('subjects.id', $subjectIds);
            })
            ->whereHas('classes', function (Builder $query) use ($classIds): void {
                $query->whereIn('school_classes.id', $classIds);
            })
            ->orderByDesc('start_date')
            ->get();

        $studentsByClass = $classes->mapWithKeys(
            fn (SchoolClass $class) => [
                $class->id => $this->studentsForClass($class),
            ]
        );
        $hasAssignedClassesWithSubjects = $classes->isNotEmpty();
        $hasStudentsInAssignedClasses = $studentsByClass->contains(
            fn (Collection $students): bool => $students->isNotEmpty()
        );
        $hasMatchingExams = $exams->isNotEmpty();

        $classes = $classes->map(function (SchoolClass $class) use ($exams): SchoolClass {
            $availableSubjectIds = $exams
                ->filter(fn (Exam $exam) => $exam->classes->contains('id', $class->id))
                ->flatMap(fn (Exam $exam) => $exam->subjects->modelKeys())
                ->unique();

            $class->setRelation(
                'subjects',
                $class->subjects->whereIn('id', $availableSubjectIds)->values()
            );

            return $class;
        });

        $classes = $classes->filter(function (SchoolClass $class) use ($exams, $studentsByClass): bool {
            if ($class->subjects->isEmpty()
                || $studentsByClass->get($class->id, collect())->isEmpty()) {
                return false;
            }

            return $exams->contains(function (Exam $exam) use ($class): bool {
                return $exam->classes->contains('id', $class->id)
                    && $exam->subjects->contains(
                        fn (Subject $subject) => $class->subjects->contains('id', $subject->id)
                    );
            });
        })->values();

        return view('teacher.portal.subject-result-create', [
            'classes' => $classes,
            'studentsByClass' => $studentsByClass,
            'exams' => $exams,
            'hasAssignedClassesWithSubjects' => $hasAssignedClassesWithSubjects,
            'hasStudentsInAssignedClasses' => $hasStudentsInAssignedClasses,
            'hasMatchingExams' => $hasMatchingExams,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE SUBJECT RESULT
    |--------------------------------------------------------------------------
    */

    public function subjectResultStore(Request $request): RedirectResponse
    {
        $classes = $this->assignedClasses();

        $data = $request->validate([
            'class_id' => [
                'required',
                'integer',
                Rule::in($classes->modelKeys()),
            ],

            'subject_id' => [
                'required',
                'integer',
                'exists:subjects,id',
            ],

            'student_id' => [
                'required',
                'integer',
                'exists:students,id',
            ],

            'exam_id' => [
                'required',
                'integer',
                'exists:exams,id',
            ],

            'ca_score' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],

            'exam_score' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
        ]);

        $class = $classes->firstWhere(
            'id',
            (int) $data['class_id']
        );

        abort_if($class === null, 403);

        $this->assertAssignedSubject(
            $class,
            (int) $data['subject_id']
        );

        $studentBelongsToClass = $this->studentsForClass($class)
            ->contains('id', (int) $data['student_id']);

        abort_unless($studentBelongsToClass, 403);

        $examBelongsToClassSubject = $class->exams()
            ->whereKey($data['exam_id'])
            ->whereHas('subjects', function (Builder $query) use ($data): void {
                $query->whereKey($data['subject_id']);
            })
            ->exists();

        if (! $examBelongsToClassSubject) {
            throw ValidationException::withMessages([
                'exam_id' => 'Choose an exam assigned to this subject and class.',
            ]);
        }

        $duplicate = SubjectResult::query()
            ->where('student_id', $data['student_id'])
            ->where('subject_id', $data['subject_id'])
            ->where('exam_id', $data['exam_id'])
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'student_id' => 'A result already exists for this student, subject, and exam.',
            ]);
        }

        SubjectResult::create([
            'student_id' => $data['student_id'],
            'subject_id' => $data['subject_id'],
            'exam_id' => $data['exam_id'],
            'ca_score' => $data['ca_score'],
            'exam_score' => $data['exam_score'],
            'status' => SubjectResultStatus::Draft,
        ]);

        return redirect()
            ->route('teacher.subject-results.index')
            ->with('success', 'Subject result saved as a draft for review.');
    }

    /*
    |--------------------------------------------------------------------------
    | SUBJECT RESULT DETAILS
    |--------------------------------------------------------------------------
    */

    public function subjectResultShow(SubjectResult $subjectResult): View
    {
        abort_unless(
            $this->subjectResultQuery($this->assignedClasses())
                ->whereKey($subjectResult->id)
                ->exists(),
            404
        );

        $subjectResult->load([
            'student',
            'subject',
            'exam',
        ]);

        return view('teacher.portal.subject-result-show', [
            'result' => $subjectResult,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REPORT CARDS INDEX
    |--------------------------------------------------------------------------
    */

    public function reportCards(): View
    {
        $classes = $this->assignedClasses();

        $reportCards = ReportCard::query()
            ->whereIn('school_class_id', $classes->modelKeys())
            ->with([
                'student',
                'schoolClass',
                'academicYear',
            ])
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $rows = $reportCards->getCollection()->map(
            fn (ReportCard $reportCard) => [
                'cells' => [
                    $reportCard->student?->full_name ?? '—',
                    $reportCard->schoolClass?->class_name ?? '—',
                    $reportCard->academicYear?->name ?? '—',
                    $this->enumLabel($reportCard->term),
                    $reportCard->isPublished() ? 'Published' : 'Draft',
                ],
                'url' => route('teacher.report-cards.show', $reportCard),
            ]
        );

        $reportCards->setCollection($rows);

        return $this->indexView(
            'Report cards for my classes',
            ['Student', 'Class', 'Academic year', 'Term', 'Status'],
            $reportCards,
            $classes
        );
    }

    /*
    |--------------------------------------------------------------------------
    | REPORT CARD DETAILS
    |--------------------------------------------------------------------------
    */

    public function reportCardShow(ReportCard $reportCard): View
    {
        $classes = $this->assignedClasses();

        $class = $classes->firstWhere(
            'id',
            $reportCard->school_class_id
        );

        abort_if($class === null, 404);

        $subjectIds = $class->subjects->modelKeys();

        $reportCard->load([
            'student',
            'schoolClass',
            'academicYear',
            'teacher',
        ]);

        /*
         * Load only results for subjects assigned to this class.
         *
         * This avoids relying on Subject::schoolClasses(),
         * which may not exist in the current project.
         */
        $reportCard->setRelation(
            'subjectResults',
            $reportCard->subjectResults()
                ->whereIn('subject_id', $subjectIds)
                ->with([
                    'subject',
                    'exam',
                ])
                ->get()
        );

        return view('teacher.portal.report-card-show', [
            'reportCard' => $reportCard,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SHARED INDEX VIEW
    |--------------------------------------------------------------------------
    */

    private function indexView(
        string $title,
        array $columns,
        $records,
        $classes,
        array $actions = []
    ): View {
        return view('teacher.portal.index', [
            'title' => $title,
            'columns' => $columns,
            'records' => $records,
            'classes' => $classes,
            'actions' => $actions,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | STATIC PAGINATOR
    |--------------------------------------------------------------------------
    */

    private function staticPaginator(Collection $rows): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            $rows,
            $rows->count(),
            max(1, $rows->count()),
            1,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RESOLVE AUTHENTICATED TEACHER
    |--------------------------------------------------------------------------
    */

    private function teacher(): Teacher
    {
        $user = auth()->user();

        abort_if($user === null, 403);

        $teacher = Teacher::query()
            ->where('user_id', $user->id)
            ->first();

        /*
         * Fallback to matching email when user_id is not linked.
         */
        if ($teacher === null && filled($user->email)) {
            $teacher = Teacher::query()
                ->whereRaw(
                    'LOWER(email) = ?',
                    [strtolower(trim((string) $user->email))]
                )
                ->first();

            if ($teacher !== null && $teacher->user_id === null) {
                $teacher->forceFill([
                    'user_id' => $user->id,
                ])->save();
            }
        }

        abort_if(
            $teacher === null,
            403,
            'No teacher profile is linked to your account.'
        );

        return $teacher;
    }

    /*
    |--------------------------------------------------------------------------
    | ASSIGNED CLASSES
    |--------------------------------------------------------------------------
    */

    private function assignedClasses(): Collection
    {
        return $this->teacher()
            ->classes()
            ->with([
                'academicYear',
                'subjects',
            ])
            ->orderBy('class_name')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | STUDENTS IN ASSIGNED CLASSES
    |--------------------------------------------------------------------------
    */

    private function studentsInAssignedClasses(Collection $classes): Builder
    {
        $query = Student::query();

        if ($classes->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function (Builder $students) use ($classes): void {
            foreach ($classes as $class) {
                $students->orWhere(function (Builder $classStudents) use ($class): void {
                    $classStudents
                        ->where('school_class_id', $class->id)
                        ->orWhereHas('enrollments', function (Builder $enrollments) use ($class): void {
                            $enrollments
                                ->where('school_class_id', $class->id)
                                ->where('academic_year_id', $class->academic_year_id);
                        });
                });
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | STUDENTS IN ONE ASSIGNED CLASS
    |--------------------------------------------------------------------------
    */

    private function studentsForClass(SchoolClass $class): Collection
    {
        return Student::query()
            ->with([
                'user',
                'schoolClass',
                'enrollment.schoolClass',
            ])
            ->where(function (Builder $query) use ($class): void {
                $query
                    ->where('school_class_id', $class->id)
                    ->orWhereHas('enrollments', function (Builder $enrollments) use ($class): void {
                        $enrollments
                            ->where('school_class_id', $class->id)
                            ->where('academic_year_id', $class->academic_year_id);
                    });
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK ASSIGNED SUBJECT
    |--------------------------------------------------------------------------
    */

    private function assertAssignedSubject(
        ?SchoolClass $class,
        int $subjectId
    ): void {
        abort_if($class === null, 403);

        abort_unless(
            $class->subjects->contains(
                fn (Subject $subject) => (int) $subject->id === $subjectId
            ),
            403,
            'This subject is not assigned to your class.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ASSIGNMENT QUERY
    |--------------------------------------------------------------------------
    */

    private function assignmentQuery(Collection $classes): Builder
    {
        $query = Assignment::query();

        if ($classes->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function (Builder $assignments) use ($classes): void {
            foreach ($classes as $class) {
                $subjectIds = $class->subjects->modelKeys();

                if ($subjectIds === []) {
                    continue;
                }

                $assignments->orWhere(function (Builder $pair) use ($class, $subjectIds): void {
                    $pair
                        ->where('school_class_id', $class->id)
                        ->whereIn('subject_id', $subjectIds);
                });
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ATTENDANCE QUERY
    |--------------------------------------------------------------------------
    */

    private function attendanceQuery(Collection $classes): Builder
    {
        $query = Attendance::query();

        if ($classes->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function (Builder $attendances) use ($classes): void {
            foreach ($classes as $class) {
                $subjectIds = $class->subjects->modelKeys();

                $attendances->orWhere(function (Builder $attendance) use ($class, $subjectIds): void {
                    $attendance
                        ->where('school_class_id', $class->id)
                        ->where(function (Builder $subjects) use ($subjectIds): void {
                            $subjects->whereNull('subject_id');

                            if ($subjectIds !== []) {
                                $subjects->orWhereIn('subject_id', $subjectIds);
                            }
                        });
                });
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | SUBJECT RESULT QUERY
    |--------------------------------------------------------------------------
    */

    private function subjectResultQuery(Collection $classes): Builder
    {
        $query = SubjectResult::query();

        if ($classes->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function (Builder $results) use ($classes): void {
            foreach ($classes as $class) {
                $subjectIds = $class->subjects->modelKeys();

                if ($subjectIds === []) {
                    continue;
                }

                $results->orWhere(function (Builder $pair) use ($class, $subjectIds): void {
                    $pair
                        ->whereIn('subject_id', $subjectIds)
                        ->whereHas('exam', function (Builder $exams) use ($class): void {
                            $exams
                                ->where('academic_year_id', $class->academic_year_id)
                                ->whereHas('classes', function (Builder $examClasses) use ($class): void {
                                    $examClasses->where(
                                        'school_classes.id',
                                        $class->id
                                    );
                                });
                        })
                        ->whereHas('student', function (Builder $students) use ($class): void {
                            $students->where(function (Builder $classStudents) use ($class): void {
                                $classStudents
                                    ->where('school_class_id', $class->id)
                                    ->orWhereHas('enrollments', function (Builder $enrollments) use ($class): void {
                                        $enrollments
                                            ->where('school_class_id', $class->id)
                                            ->where('academic_year_id', $class->academic_year_id);
                                    });
                            });
                        });
                });
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ENUM VALUE HELPER
    |--------------------------------------------------------------------------
    */

    private function enumValue(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof \BackedEnum) {
            return (string) $value->value;
        }

        if ($value instanceof \UnitEnum) {
            return $value->name;
        }

        return (string) $value;
    }

    /*
    |--------------------------------------------------------------------------
    | ENUM LABEL HELPER
    |--------------------------------------------------------------------------
    */

    private function enumLabel(mixed $value): string
    {
        if ($value === null) {
            return '—';
        }

        if (is_object($value) && method_exists($value, 'label')) {
            return (string) $value->label();
        }

        $value = $this->enumValue($value);

        if ($value === null || $value === '') {
            return '—';
        }

        return ucfirst(str_replace(['_', '-'], ' ', $value));
    }
}
