<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseStructureRequest;
use App\Models\ExpenseCategory;
use App\Models\ExpenseStructure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseStructureController extends Controller
{
    /**
     * Display all expense structures.
     */
    public function index(Request $request): View
    {
        $query = ExpenseStructure::query()
            ->with('expenseCategory');

        if ($request->filled('expense_category_id')) {
            $query->where(
                'expense_category_id',
                $request->input('expense_category_id')
            );
        }

        if ($request->filled('period')) {
            $query->where('period', $request->input('period'));
        }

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

        $expenseStructures = $query
            ->latest()
            ->paginateForIndex(15)
            ->withQueryString();

        $categories = ExpenseCategory::query()
            ->orderBy('name')
            ->get();

        return view($this->expenseStructureView('index'), compact(
            'expenseStructures',
            'categories'
        ));

    }

    /**
     * Show the form for creating an expense structure.
     */
    public function create(): View
    {
        $categories = ExpenseCategory::query()
            ->orderBy('name')
            ->get();

        return view($this->expenseStructureView('create'), compact('categories'));

    }

    /**
     * Store a new expense structure.
     */
    public function store(
        ExpenseStructureRequest $request
    ): RedirectResponse {
        ExpenseStructure::create($request->validated());

        return redirect()
            ->route($this->expenseStructureRoute('index'))
            ->with('success', 'Expense structure created successfully.');
    }

    /**
     * Display a single expense structure.
     */
    public function show(ExpenseStructure $expenseStructure): View
    {
        $expenseStructure->load('expenseCategory');

        return view(
            $this->expenseStructureView('show'),
            compact('expenseStructure')
        );
    }

    /**
     * Show the form for editing an expense structure.
     */
    public function edit(ExpenseStructure $expenseStructure): View
    {
        $categories = ExpenseCategory::query()
            ->orderBy('name')
            ->get();

        return view(
            $this->expenseStructureView('edit'),
            compact('expenseStructure', 'categories')
        );
    }

    /**
     * Update an existing expense structure.
     */
    public function update(
        ExpenseStructureRequest $request,
        ExpenseStructure $expenseStructure
    ): RedirectResponse {
        $expenseStructure->update($request->validated());

        return redirect()
            ->route($this->expenseStructureRoute('index'))
            ->with('success', 'Expense structure updated successfully.');
    }

    /**
     * Delete an expense structure.
     */
    public function destroy(
        ExpenseStructure $expenseStructure
    ): RedirectResponse {
        $expenseStructure->delete();

        return redirect()
            ->route($this->expenseStructureRoute('index'))
            ->with('success', 'Expense structure deleted successfully.');
    }

    private function expenseStructureView(string $page): string
    {
        $area = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        return "{$area}.expense-structures.{$page}";
    }

    private function expenseStructureRoute(string $action): string
    {
        $area = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        return "{$area}.expense-structures.{$action}";
    }
}
