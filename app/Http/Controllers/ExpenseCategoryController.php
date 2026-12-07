<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseCategoryRequest;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseCategoryController extends Controller
{
    /**
     * Display all expense categories.
     */
    public function index(Request $request): View
    {
        $query = ExpenseCategory::query()
            ->withCount(['expenses', 'expenseStructures']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query
            ->orderBy('name')
            ->paginateForIndex(15)
            ->withQueryString();

        return view($this->expenseCategoryView('index'), compact('categories'));
    }

    /**
     * Show the form for creating a category.
     */
    public function create(): View
    {
        return view($this->expenseCategoryView('create'));
    }

    /**
     * Store a new category.
     */
    public function store(
        ExpenseCategoryRequest $request
    ): RedirectResponse {
        ExpenseCategory::create($request->validated());

        return redirect()
            ->route($this->expenseCategoryRoute('index'))
            ->with('success', 'Expense category created successfully.');
    }

    /**
     * Display a single category.
     */
    public function show(ExpenseCategory $expenseCategory): View
    {
        $expenseCategory->loadCount([
            'expenses',
            'expenseStructures',
        ]);

        $expenseCategory->load([
            'expenses' => fn ($query) => $query
                ->latest('expense_date')
                ->limit(10),
            'expenseStructures',
        ]);

        return view(
            $this->expenseCategoryView('show'),
            compact('expenseCategory')
        );
    }

    /**
     * Show the form for editing a category.
     */
    public function edit(ExpenseCategory $expenseCategory): View
    {
        return view(
            $this->expenseCategoryView('edit'),
            compact('expenseCategory')
        );
    }

    /**
     * Update an existing category.
     */
    public function update(
        ExpenseCategoryRequest $request,
        ExpenseCategory $expenseCategory
    ): RedirectResponse {
        $expenseCategory->update($request->validated());

        return redirect()
            ->route($this->expenseCategoryRoute('index'))
            ->with('success', 'Expense category updated successfully.');
    }

    /**
     * Delete a category if it has no related records.
     */
    public function destroy(
        ExpenseCategory $expenseCategory
    ): RedirectResponse {
        if (
            $expenseCategory->expenses()->exists()
            || $expenseCategory->expenseStructures()->exists()
        ) {
            return redirect()
                ->route($this->expenseCategoryRoute('index'))
                ->with(
                    'error',
                    'This category cannot be deleted because it has related expenses or expense structures.'
                );
        }

        $expenseCategory->delete();

        return redirect()
            ->route($this->expenseCategoryRoute('index'))
            ->with('success', 'Expense category deleted successfully.');
    }

    private function expenseCategoryView(string $page): string
    {
        $area = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        return "{$area}.expense-categories.{$page}";
    }

    private function expenseCategoryRoute(string $action): string
    {
        $area = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        return "{$area}.expense-categories.{$action}";
    }
}
