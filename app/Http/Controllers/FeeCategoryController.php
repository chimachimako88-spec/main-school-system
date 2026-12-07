<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\FeeCategoryRequest;
use App\Models\FeeCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeCategoryController extends Controller
{
    /**
     * Display all fee categories.
     */
    public function index(Request $request): View
    {
        $query = FeeCategory::query()
            ->withCount('feeStructures');

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('frequency')) {
            $query->where('frequency', $request->input('frequency'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('applicable_to')) {
            $query->where(
                'applicable_to',
                $request->input('applicable_to')
            );
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($subQuery) use ($search) {
                $subQuery
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('category_no', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query
            ->orderBy('name')
            ->paginateForIndex(15)
            ->withQueryString();

        return view(
            $this->categoryView('index'),
            compact('categories')
        );
    }

    /**
     * Show the form for creating a fee category.
     */
    public function create(): View
    {
        return view($this->categoryView('create'));
    }

    /**
     * Store a new fee category.
     */
    public function store(
        FeeCategoryRequest $request
    ): RedirectResponse {
        FeeCategory::create($request->validated());

        return redirect()
            ->route($this->categoryRoute('index'))
            ->with('success', 'Fee category created successfully.');
    }

    /**
     * Display a single fee category.
     */
    public function show(FeeCategory $feeCategory): View
    {
        $feeCategory->loadCount('feeStructures');

        $feeCategory->load([
            'feeStructures' => fn ($query) => $query->latest(),
        ]);

        return view(
            $this->categoryView('show'),
            compact('feeCategory')
        );
    }

    /**
     * Show the form for editing a fee category.
     */
    public function edit(FeeCategory $feeCategory): View
    {
        return view(
            $this->categoryView('edit'),
            compact('feeCategory')
        );
    }

    /**
     * Update an existing fee category.
     */
    public function update(
        FeeCategoryRequest $request,
        FeeCategory $feeCategory
    ): RedirectResponse {
        $feeCategory->update($request->validated());

        return redirect()
            ->route($this->categoryRoute('index'))
            ->with('success', 'Fee category updated successfully.');
    }

    /**
     * Delete a fee category if it has no related fee structures.
     */
    public function destroy(
        FeeCategory $feeCategory
    ): RedirectResponse {
        if ($feeCategory->feeStructures()->exists()) {
            return redirect()
                ->route($this->categoryRoute('index'))
                ->with(
                    'error',
                    'This category cannot be deleted because it has associated fee structures.'
                );
        }

        $feeCategory->delete();

        return redirect()
            ->route($this->categoryRoute('index'))
            ->with('success', 'Fee category deleted successfully.');
    }

    /**
     * Generate the view path for the current route area.
     *
     * Examples:
     * admin.fee-categories.index
     * accountant.fee-categories.index
     */
    private function categoryView(string $page): string
    {
        return $this->routeArea().'.fee-categories.'.$page;
    }

    /**
     * Generate a route name for the current route area.
     *
     * Examples:
     * admin.fee-categories.index
     * accountant.fee-categories.index
     */
    private function categoryRoute(string $action): string
    {
        return $this->routeArea().'.fee-categories.'.$action;
    }

    /**
     * Determine which route area is currently being used.
     */
    private function routeArea(): string
    {
        if (request()->routeIs('accountant.*')) {
            return 'accountant';
        }

        return 'admin';
    }
}
