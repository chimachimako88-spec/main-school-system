<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\SchoolClassStatus;
use App\Http\Requests\StoreSchoolClassRequest;
use App\Http\Requests\UpdateSchoolClassRequest;
use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    /**
     * Display and filter school classes.
     */
    public function index(Request $request): View
    {
        $query = SchoolClass::with([
            'academicYear',
            'teacher',
        ]);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search) {
                $q->where('class_name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('level', 'like', "%{$search}%")
                    ->orWhere('section', 'like', "%{$search}%")
                    ->orWhere('room', 'like', "%{$search}%");
            });
        }

        if ($request->filled('level')) {
            $query->where('level', $request->input('level'));
        }

        if ($request->filled('section')) {
            $query->where('section', $request->input('section'));
        }

        if ($request->filled('academic_year_id')) {
            $query->where(
                'academic_year_id',
                $request->integer('academic_year_id')
            );
        }

        if ($request->filled('teacher_id')) {
            $query->where(
                'teacher_id',
                $request->integer('teacher_id')
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $schoolClasses = $query
            ->orderBy('class_name')
            ->paginateForIndex(15)
            ->withQueryString();

        $academicYears = AcademicYear::orderByDesc('id')->get();
        $levels = SchoolClass::query()
            ->whereNotNull('level')
            ->distinct()
            ->orderBy('level')
            ->pluck('level');
        $sections = SchoolClass::query()
            ->whereNotNull('section')
            ->distinct()
            ->orderBy('section')
            ->pluck('section');

        return view($this->classView('index'), [
            'schoolClasses' => $schoolClasses,
            'academicYears' => $academicYears,
            'levels' => $levels,
            'sections' => $sections,
            'totalClasses' => SchoolClass::count(),
            'activeClasses' => SchoolClass::where('status', SchoolClassStatus::Active)->count(),
        ]);
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        return view('admin.classes.create', $this->formData());
    }

    /**
     * Store a new school class.
     */
    public function store(
        StoreSchoolClassRequest $request
    ): RedirectResponse {
        $data = $request->validated();
        $subjectIds = $data['subject_ids'] ?? [];
        unset($data['subject_ids']);

        DB::transaction(function () use ($data, $subjectIds): void {
            $schoolClass = SchoolClass::create($data);
            $schoolClass->subjects()->sync($subjectIds);
        });

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'School class created successfully.');
    }

    /**
     * Display a school class.
     */
    public function show(SchoolClass $school_class): View
    {
        $school_class->load([
            'academicYear',
            'teacher',
            'subjects',
            'admissions',
            'assignments',
            'attendances',
            'attendanceReports',
            'feeStructures',
            'exams',
        ]);

        return view($this->classView('show'),
            ['schoolClass' => $school_class]
        );
    }

    /**
     * Show the edit form.
     */
    public function edit(SchoolClass $school_class): View
    {
        $school_class->load('subjects');

        return view(
            'admin.classes.edit',
            array_merge(
                $this->formData(),
                ['schoolClass' => $school_class]
            )
        );
    }

    /**
     * Update a school class.
     */
    public function update(
        UpdateSchoolClassRequest $request,
        SchoolClass $school_class
    ): RedirectResponse {
        $data = $request->validated();
        $subjectIds = $data['subject_ids'] ?? [];
        unset($data['subject_ids']);

        DB::transaction(function () use ($school_class, $data, $subjectIds): void {
            $school_class->update($data);
            $school_class->subjects()->sync($subjectIds);
        });

        return redirect()
            ->route('admin.classes.show', $school_class)
            ->with('success', 'School class updated successfully.');
    }

    /**
     * Delete a school class if it has no dependent records.
     */
    public function destroy(
        SchoolClass $school_class
    ): RedirectResponse {
        $hasRelatedRecords =
            $school_class->admissions()->exists()
            || $school_class->assignments()->exists()
            || $school_class->attendances()->exists()
            || $school_class->attendanceReports()->exists()
            || $school_class->feeStructures()->exists()
            || $school_class->exams()->exists();

        if ($hasRelatedRecords) {
            return redirect()
                ->route('admin.classes.index')
                ->with(
                    'error',
                    'This class cannot be deleted because it has related records.'
                );
        }

        $school_class->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'School class deleted successfully.');
    }

    /**
     * Data shared by the create and edit forms.
     */
    private function formData(): array
    {
        return [
            'academicYears' => AcademicYear::orderByDesc('id')->get(),
            'classNames' => SchoolClass::CLASS_NAMES,
            'teachers' => Teacher::orderBy('id')->get(),
            'subjects' => Subject::active()->orderBy('name')->get(),
            'statuses' => SchoolClassStatus::cases(),
        ];
    }

    private function classView(string $page): string
    {
        $area = match (true) {
            request()->routeIs('teacher.*') => 'teacher',
            request()->routeIs('student.*') => 'student',
            request()->routeIs('parent.*') => 'parent',
            default => 'admin',
        };

        return "{$area}.classes.{$page}";
    }

    private function ClassRoute(string $action): string
    {
        $area = match (true) {
            request()->routeIs('teacher.*') => 'teacher',
            request()->routeIs('student.*') => 'student',
            request()->routeIs('parent.*') => 'parent',
            default => 'admin',
        };

        return "{$area}.classes.{$action}";
    }
}
