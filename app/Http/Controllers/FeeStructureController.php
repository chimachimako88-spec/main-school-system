<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\FeeStructureRequest;
use App\Models\AcademicYear;
use App\Models\FeeCategory;
use App\Models\FeeStructure;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeStructureController extends Controller
{
    /**
     * Display fee structures with optional filters.
     */
    public function index(Request $request): View
    {
        $query = FeeStructure::query()
            ->with([
                'academicYear',
                'schoolClass',
                'feeCategory',
            ]);

        if ($request->filled('academic_year_id')) {
            $query->where(
                'academic_year_id',
                $request->input('academic_year_id')
            );
        }

        if ($request->filled('term')) {
            $query->where('term', $request->input('term'));
        }

        if ($request->filled('school_class_id')) {
            $query->where(
                'school_class_id',
                $request->input('school_class_id')
            );
        }

        if ($request->filled('fee_category_id')) {
            $query->where(
                'fee_category_id',
                $request->input('fee_category_id')
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            if ($search !== '') {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('structure_id', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('feeCategory', function ($categoryQuery) use ($search) {
                            $categoryQuery->where(
                                'name',
                                'like',
                                "%{$search}%"
                            );
                        });
                });
            }
        }

        $feeStructures = $query
            ->latest('created_at')
            ->paginateForIndex(15)
            ->withQueryString();

        $academicYears = AcademicYear::query()
            ->orderByDesc('id')
            ->get();

        $classes = SchoolClass::query()
            ->orderBy('class_name')
            ->get();

        $categories = FeeCategory::query()
            ->orderBy('name')
            ->get();

        return view(
            $this->structureView('index'),
            compact(
                'feeStructures',
                'academicYears',
                'classes',
                'categories'
            )
        );
    }

    /**
     * Show the form for creating a fee structure.
     */
    public function create(): View
    {
        $academicYears = AcademicYear::query()
            ->orderByDesc('id')
            ->get();

        $classes = SchoolClass::query()
            ->orderBy('class_name')
            ->get();

        $categories = FeeCategory::query()
            ->orderBy('name')
            ->get();

        return view(
            $this->structureView('create'),
            compact(
                'academicYears',
                'classes',
                'categories'
            )
        );
    }

    /**
     * Store a new fee structure.
     */
    public function store(
        FeeStructureRequest $request
    ): RedirectResponse {
        $feeStructure = FeeStructure::create(
            $request->validated()
        );

        return redirect()
            ->route(
                $this->structureRoute('show'),
                $feeStructure
            )
            ->with(
                'success',
                'Fee structure created successfully.'
            );
    }

    /**
     * Display a single fee structure.
     */
    public function show(FeeStructure $feeStructure): View
    {
        $feeStructure->load([
            'academicYear',
            'schoolClass',
            'feeCategory',
        ]);

        return view(
            $this->structureView('show'),
            compact('feeStructure')
        );
    }

    /**
     * Show the form for editing a fee structure.
     */
    public function edit(FeeStructure $feeStructure): View
    {
        $academicYears = AcademicYear::query()
            ->orderByDesc('id')
            ->get();

        $classes = SchoolClass::query()
            ->orderBy('class_name')
            ->get();

        $categories = FeeCategory::query()
            ->orderBy('name')
            ->get();

        return view(
            $this->structureView('edit'),
            compact(
                'feeStructure',
                'academicYears',
                'classes',
                'categories'
            )
        );
    }

    /**
     * Update an existing fee structure.
     */
    public function update(
        FeeStructureRequest $request,
        FeeStructure $feeStructure
    ): RedirectResponse {
        $feeStructure->update(
            $request->validated()
        );

        return redirect()
            ->route(
                $this->structureRoute('show'),
                $feeStructure
            )
            ->with(
                'success',
                'Fee structure updated successfully.'
            );
    }

    /**
     * Delete a fee structure.
     */
    public function destroy(
        FeeStructure $feeStructure
    ): RedirectResponse {
        $feeStructure->delete();

        return redirect()
            ->route($this->structureRoute('index'))
            ->with(
                'success',
                'Fee structure deleted successfully.'
            );
    }

    /**
     * Resolve the correct view folder.
     */
    private function structureView(string $page): string
    {
        return $this->routeArea()
            .'.fee-structures.'
            .$page;
    }

    /**
     * Resolve the correct route name.
     */
    private function structureRoute(string $action): string
    {
        return $this->routeArea()
            .'.fee-structures.'
            .$action;
    }

    /**
     * Determine whether the current request belongs to admin or accountant.
     */
    private function routeArea(): string
    {
        return request()->routeIs('accountant.*')
            ? 'accountant'
            : 'admin';
    }
}
