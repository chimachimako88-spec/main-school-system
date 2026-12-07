<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreAcademicYearRequest;
use App\Http\Requests\UpdateAcademicYearRequest;
use App\Models\AcademicYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin area: manage academic years.
 * Protect the routes with: ['auth.active', 'role:admin']
 */
class AcademicYearController extends Controller
{
    /** Relations that block deleting a year once they hold records. */
    private const LINKED_RELATIONS = [
        'students' => 'students',
        'admissions' => 'admissions',
        'schoolClasses' => 'classes',
        'assignments' => 'assignments',
        'attendances' => 'attendance records',
        'attendanceReports' => 'attendance reports',
        'exams' => 'exams',
        'feeStructures' => 'fee structures',
    ];

    /** How many of the most recent years appear in the students chart. */
    private const CHART_YEARS = 10;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $status = (string) $request->query('status', '');
        $current = (string) $request->query('current', '');
        $today = now()->toDateString();

        $academicYears = AcademicYear::query()
            ->withCount('students')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($status === 'Active', fn ($q) => $q->whereDate('end_date', '>=', $today))
            ->when($status === 'Inactive', fn ($q) => $q->whereDate('end_date', '<', $today))
            ->when($current === 'Current', fn ($q) => $q->where('is_current', true))
            ->when($current === 'Previous', fn ($q) => $q->where('is_current', false))
            ->orderByDesc('start_date')
            ->paginateForIndex(15)
            ->withQueryString();

        return view('admin.academic_year.index', [
            'academicYears' => $academicYears,
            'search' => $search,
            'status' => $status,
            'current' => $current,
            'totalYears' => AcademicYear::count(),
            'activeYears' => AcademicYear::whereDate('end_date', '>=', $today)->count(),
            'inactiveYears' => AcademicYear::whereDate('end_date', '<', $today)->count(),
            'currentYear' => AcademicYear::current()->first(),
            'studentsPerYear' => $this->studentsPerYear(),
        ]);
    }

    public function create(): View
    {
        return view('admin.academic_year.create');
    }

    public function store(StoreAcademicYearRequest $request): RedirectResponse
    {
        // The model's saving hook un-marks the previous current year
        $academicYear = AcademicYear::create($request->validated());

        return redirect()
            ->route('admin.academic-years.index')
            ->with('status', "Academic year {$academicYear->name} has been created.");
    }

    public function show(AcademicYear $academicYear): View
    {
        $academicYear->loadCount(array_keys(self::LINKED_RELATIONS));

        return view('admin.academic_year.show', ['academicYear' => $academicYear]);
    }

    public function edit(AcademicYear $academicYear): View
    {
        return view('admin.academic_year.edit', ['academicYear' => $academicYear]);
    }

    public function update(UpdateAcademicYearRequest $request, AcademicYear $academicYear): RedirectResponse
    {
        $academicYear->update($request->validated());

        return redirect()
            ->route('admin.academic-years.show', $academicYear)
            ->with('status', "Academic year {$academicYear->name} has been updated.");
    }

    /**
     * Make this the current academic year (one-click action from the list).
     */
    public function setCurrent(AcademicYear $academicYear): RedirectResponse
    {
        $academicYear->update(['is_current' => true]);

        return back()->with('status', "{$academicYear->name} is now the current academic year.");
    }

    public function destroy(AcademicYear $academicYear): RedirectResponse
    {
        if ($academicYear->is_current) {
            return back()->withErrors([
                'academic_year' => 'You cannot delete the current academic year. Make another year current first.',
            ]);
        }

        // Do not delete a year that other records depend on
        $linked = [];

        foreach (self::LINKED_RELATIONS as $relation => $label) {
            if ($academicYear->{$relation}()->exists()) {
                $linked[] = $label;
            }
        }

        if ($linked !== []) {
            return back()->withErrors([
                'academic_year' => 'This academic year cannot be deleted because it has '.implode(', ', $linked).'.',
            ]);
        }

        $academicYear->delete();

        return redirect()
            ->route('admin.academic-years.index')
            ->with('status', 'The academic year has been deleted.');
    }

    /**
     * Number of students per academic year for the chart,
     * as [year name => students], oldest to newest.
     *
     * Uses the existing `students` relationship on AcademicYear
     * (the same one used in LINKED_RELATIONS above).
     *
     * @return array<string, int>
     */
    private function studentsPerYear(): array
    {
        return AcademicYear::query()
            ->withCount('students')
            ->orderByDesc('start_date')
            ->limit(self::CHART_YEARS)
            ->get()
            ->reverse()
            ->pluck('students_count', 'name')
            ->map(fn ($count) => (int) $count)
            ->all();
    }
}
