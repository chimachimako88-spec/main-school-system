<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\ExamRequest;
use App\Models\AcademicYear;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(Request $request): View
    {
        $role = $this->currentRole();
        $classIds = $role === UserRole::Teacher ? $this->teacherClassIds() : [];

        $query = Exam::query()
            ->with(['academicYear', 'classes', 'subjects'])
            ->withCount(['classes', 'subjects'])
            ->latest('start_date');

        if ($role === UserRole::Teacher) {
            $query->whereHas('classes', fn (Builder $classes) => $classes->whereIn('school_classes.id', $classIds));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->query('search'));
            $like = '%'.$search.'%';
            $query->where(function (Builder $matches) use ($like, $search): void {
                $matches->where('name', 'like', $like)
                    ->orWhere('exam_code', 'like', $like)
                    ->orWhere('instructions', 'like', $like);

                if (ctype_digit($search)) {
                    $matches->orWhereKey((int) $search);
                }
            });
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->input('academic_year_id'));
        }

        if ($request->filled('term')) {
            $query->where('term', $request->input('term'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $exams = $query->paginateForIndex(15);
        $exams->getCollection()->each(function (Exam $exam) use ($role, $classIds): void {
            $examClassIds = $exam->classes->modelKeys();
            $canManage = $role !== UserRole::Teacher || (
                $examClassIds !== [] && array_diff($examClassIds, $classIds) === []
            );
            $exam->setAttribute('can_manage_for_user', $canManage);

            if ($role === UserRole::Teacher) {
                $exam->setRelation('classes', $exam->classes->whereIn('id', $classIds)->values());
            }
        });

        $academicYears = AcademicYear::query()->orderByDesc('id')->get();

        return view('admin.exams.index', [
            'exams' => $exams,
            'academicYears' => $academicYears,
            'layout' => $this->layoutFor($role),
            'routePrefix' => $role->value,
            'canManageExams' => $request->user()->hasPermission('exams.manage'),
        ]);
    }

    public function create(): View
    {
        $role = $this->currentRole();

        return view('admin.exams.create', [
            'academicYears' => AcademicYear::query()->orderByDesc('id')->get(),
            'classes' => $this->classesAvailableToCurrentUser($role),
            'layout' => $this->layoutFor($role),
            'routePrefix' => $role->value,
        ]);
    }

    public function store(ExamRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->validateClassAndSubjectAssignments($data);

        DB::transaction(function () use ($data): void {
            $classIds = $data['classes'];
            $subjects = $data['subjects'];
            unset($data['classes'], $data['subjects']);

            $exam = Exam::query()->create($data);
            $exam->classes()->sync($classIds);
            $exam->subjects()->sync($this->subjectSchedule($subjects));
        });

        return redirect()
            ->route($this->routeName('index'))
            ->with('success', 'Exam created and assigned to its classes and subjects.');
    }

    public function show(Exam $exam): View
    {
        $role = $this->currentRole();
        $this->assertExamVisibleToTeacher($exam, $role);
        $exam->load(['academicYear', 'subjects', 'classes']);

        if ($role === UserRole::Teacher) {
            $classIds = $this->teacherClassIds();
            $examClassIds = $exam->classes->modelKeys();
            $canManage = $examClassIds !== [] && array_diff($examClassIds, $classIds) === [];
            $exam->setRelation('classes', $exam->classes->whereIn('id', $classIds)->values());
            $exam->setAttribute('can_manage_for_user', $canManage);
        } else {
            $exam->setAttribute('can_manage_for_user', true);
        }

        return view('admin.exams.show', [
            'exam' => $exam,
            'layout' => $this->layoutFor($role),
            'routePrefix' => $role->value,
            'canManageExams' => request()->user()->hasPermission('exams.manage'),
        ]);
    }

    public function edit(Exam $exam): View
    {
        $role = $this->currentRole();
        $this->assertExamManageableByTeacher($exam, $role);
        $exam->load(['academicYear', 'classes', 'subjects']);

        return view('admin.exams.edit', [
            'exam' => $exam,
            'academicYears' => AcademicYear::query()->orderByDesc('id')->get(),
            'classes' => $this->classesAvailableToCurrentUser($role),
            'layout' => $this->layoutFor($role),
            'routePrefix' => $role->value,
        ]);
    }

    public function update(ExamRequest $request, Exam $exam): RedirectResponse
    {
        $role = $this->currentRole();
        $this->assertExamManageableByTeacher($exam, $role);
        $data = $request->validated();
        $this->validateClassAndSubjectAssignments($data);

        DB::transaction(function () use ($data, $exam): void {
            $classIds = $data['classes'];
            $subjects = $data['subjects'];
            unset($data['classes'], $data['subjects']);

            $exam->update($data);
            $exam->classes()->sync($classIds);
            $exam->subjects()->sync($this->subjectSchedule($subjects));
        });

        return redirect()
            ->route($this->routeName('index'))
            ->with('success', 'Exam and its assigned classes and subjects were updated.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        $role = $this->currentRole();
        $this->assertExamManageableByTeacher($exam, $role);
        $exam->delete();

        return redirect()
            ->route($this->routeName('index'))
            ->with('success', 'Exam deleted successfully.');
    }

    private function currentRole(): UserRole
    {
        $role = request()->user()?->role;
        abort_unless(in_array($role, [UserRole::Admin, UserRole::Staff, UserRole::Teacher], true), 403);

        return $role;
    }

    private function layoutFor(UserRole $role): string
    {
        return match ($role) {
            UserRole::Admin => 'layouts.admin',
            UserRole::Staff => 'layouts.staff',
            UserRole::Teacher => 'layouts.teacher',
            default => abort(403),
        };
    }

    private function routeName(string $action): string
    {
        return $this->currentRole()->value.'.exams.'.$action;
    }

    /**
     * @return Collection<int, SchoolClass>
     */
    private function classesAvailableToCurrentUser(UserRole $role): Collection
    {
        $query = SchoolClass::query()
            ->with(['academicYear', 'subjects'])
            ->orderBy('class_name');

        if ($role === UserRole::Teacher) {
            $query->whereIn('id', $this->teacherClassIds());
        }

        return $query->get();
    }

    /**
     * @return array<int, int>
     */
    private function teacherClassIds(): array
    {
        $user = request()->user();
        abort_unless($user instanceof User, 403);

        $teacher = Teacher::query()->where('user_id', $user->id)->first();
        if ($teacher === null && filled($user->email)) {
            $teacher = Teacher::query()
                ->whereRaw('LOWER(email) = ?', [strtolower(trim((string) $user->email))])
                ->first();

            if ($teacher !== null && $teacher->user_id === null) {
                $teacher->forceFill(['user_id' => $user->id])->save();
            }
        }

        abort_if($teacher === null, 403, 'No teacher profile is linked to your account.');

        return $teacher->classes()
            ->pluck('school_classes.id')
            ->map(fn ($id): int => (int) $id)
            ->all();
    }

    private function assertExamVisibleToTeacher(Exam $exam, UserRole $role): void
    {
        if ($role !== UserRole::Teacher) {
            return;
        }

        $assignedClassIds = $this->teacherClassIds();
        abort_unless(
            $exam->classes()->whereIn('school_classes.id', $assignedClassIds)->exists(),
            404
        );
    }

    private function assertExamManageableByTeacher(Exam $exam, UserRole $role): void
    {
        if ($role !== UserRole::Teacher) {
            return;
        }

        $examClassIds = $exam->classes()->pluck('school_classes.id')->map(fn ($id): int => (int) $id)->all();
        abort_unless(
            $examClassIds !== [] && array_diff($examClassIds, $this->teacherClassIds()) === [],
            404
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function validateClassAndSubjectAssignments(array $data): void
    {
        $classIds = collect($data['classes'])->map(fn ($id): int => (int) $id)->values();
        $classes = SchoolClass::query()
            ->with('subjects:id')
            ->whereIn('id', $classIds)
            ->get();

        if ($classes->count() !== $classIds->count()) {
            throw ValidationException::withMessages([
                'classes' => 'Choose valid classes for this examination.',
            ]);
        }

        if ($classes->contains(fn (SchoolClass $class): bool => (int) $class->academic_year_id !== (int) $data['academic_year_id'])) {
            throw ValidationException::withMessages([
                'classes' => 'All selected classes must belong to the selected academic year.',
            ]);
        }

        if (request()->user()->role === UserRole::Teacher
            && array_diff($classIds->all(), $this->teacherClassIds()) !== []) {
            throw ValidationException::withMessages([
                'classes' => 'You can only configure exams for your assigned classes.',
            ]);
        }

        $subjectIds = collect($data['subjects'])
            ->pluck('subject_id')
            ->map(fn ($id): int => (int) $id)
            ->values();

        $classWithoutSubjects = $classes->first(
            fn (SchoolClass $class): bool => $subjectIds
                ->diff($class->subjects->modelKeys())
                ->isNotEmpty()
        );

        if ($classWithoutSubjects !== null) {
            throw ValidationException::withMessages([
                'subjects' => 'Every selected subject must be assigned to every selected class.',
            ]);
        }
    }

    /**
     * @param  array<string, array<string, mixed>>  $subjects
     * @return array<int, array<string, mixed>>
     */
    private function subjectSchedule(array $subjects): array
    {
        $schedule = [];

        foreach ($subjects as $subject) {
            $schedule[(int) $subject['subject_id']] = [
                'exam_date' => $subject['exam_date'],
                'start_time' => $subject['start_time'],
                'end_time' => $subject['end_time'],
                'max_marks' => $subject['max_marks'],
                'pass_marks' => $subject['pass_marks'] ?? null,
            ];
        }

        return $schedule;
    }
}
