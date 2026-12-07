<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\FeeRequest;
use App\Models\AcademicYear;
use App\Models\Fee;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeController extends Controller
{
    /**
     * Display fees and apply filters.
     */
    public function index(Request $request): View
    {
        $query = Fee::query()
            ->with(['student', 'schoolClass', 'academicYear']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->input('student_id'));
        }

        if ($request->filled('school_class_id')) {
            $query->where('school_class_id', $request->input('school_class_id'));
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

        if ($request->boolean('overdue')) {
            $query->overdue();
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->whereHas('student', function ($studentQuery) use ($search) {
                $studentQuery->where(function ($nestedQuery) use ($search) {
                    $nestedQuery
                        ->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('admission_no', 'like', "%{$search}%");
                });
            });
        }

        $fees = $query
            ->latest('created_at')
            ->paginateForIndex(15)
            ->withQueryString();

        $students = Student::query()
            ->orderBy('first_name')
            ->get();

        $classes = SchoolClass::query()
            ->orderBy('class_name')
            ->get();

        $academicYears = AcademicYear::query()
            ->orderByDesc('id')
            ->get();

        return view($this->feeView('index'), compact(
            'fees',
            'students',
            'classes',
            'academicYears'
        ));
    }

    /**
     * Show the form for creating a fee.
     */
    public function create(): View
    {
        $students = Student::query()
            ->orderBy('first_name')
            ->get();

        $classes = SchoolClass::query()
            ->orderBy('class_name')
            ->get();

        $academicYears = AcademicYear::query()
            ->orderByDesc('id')
            ->get();

        return view($this->feeView('create'), compact(
            'students',
            'classes',
            'academicYears'
        ));
    }

    /**
     * Store a new fee.
     */
    public function store(FeeRequest $request): RedirectResponse
    {
        $fee = Fee::create($request->validated());

        return redirect()
            ->route($this->feeRoute('show'), $fee)
            ->with('success', 'Fee created successfully.');
    }

    /**
     * Display a single fee.
     */
    public function show(Fee $fee): View
    {
        $fee->load([
            'student',
            'schoolClass',
            'academicYear',
        ]);

        return view($this->feeView('show'), compact('fee'));
    }

    /**
     * Show the form for editing a fee.
     */
    public function edit(Fee $fee): View
    {
        $students = Student::query()
            ->orderBy('first_name')
            ->get();

        $classes = SchoolClass::query()
            ->orderBy('class_name')
            ->get();

        $academicYears = AcademicYear::query()
            ->orderByDesc('id')
            ->get();

        return view($this->feeView('edit'), compact(
            'fee',
            'students',
            'classes',
            'academicYears'
        ));
    }

    /**
     * Update an existing fee.
     */
    public function update(
        FeeRequest $request,
        Fee $fee
    ): RedirectResponse {
        $fee->update($request->validated());

        return redirect()
            ->route($this->feeRoute('show'), $fee)
            ->with('success', 'Fee updated successfully.');
    }

    /**
     * Delete a fee if no payment has been recorded.
     */
    public function destroy(Fee $fee): RedirectResponse
    {
        if ((float) $fee->amount_paid > 0) {
            return redirect()
                ->route($this->feeRoute('index'))
                ->with(
                    'error',
                    'This fee cannot be deleted because a payment has already been recorded.'
                );
        }

        $fee->delete();

        return redirect()
            ->route($this->feeRoute('index'))
            ->with('success', 'Fee deleted successfully.');
    }

    /**
     * Determine the correct Blade view for the current route area.
     */
    private function feeView(string $page): string
    {
        return $this->routeArea().'.fees.'.$page;
    }

    /**
     * Determine the correct named route for the current route area.
     */
    private function feeRoute(string $action): string
    {
        return $this->routeArea().'.fees.'.$action;
    }

    /**
     * Identify which section of the application is being accessed.
     */
    private function routeArea(): string
    {
        return match (true) {
            request()->routeIs('accountant.*') => 'accountant',
            request()->routeIs('parent.*') => 'parent',
            request()->routeIs('student.*') => 'student',
            default => 'admin',
        };
    }
}
