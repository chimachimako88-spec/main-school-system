<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    /**
     * Display expenses and apply filters.
     */
    public function index(Request $request): View
    {
        $query = Expense::query()
            ->with(['category', 'recorder']);

        if ($request->filled('expense_category_id')) {
            $query->where(
                'expense_category_id',
                $request->input('expense_category_id')
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate(
                'expense_date',
                '>=',
                $request->input('date_from')
            );
        }

        if ($request->filled('date_to')) {
            $query->whereDate(
                'expense_date',
                '<=',
                $request->input('date_to')
            );
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('expense_no', 'like', "%{$search}%")
                    ->orWhere('reference', 'like', "%{$search}%")
                    ->orWhere('vendor', 'like', "%{$search}%");
            });
        }

        $expenses = $query
            ->latest('expense_date')
            ->paginateForIndex(15)
            ->withQueryString();

        $categories = ExpenseCategory::query()
            ->orderBy('name')
            ->get();

        return view($this->expenseView('index'), compact(
            'expenses',
            'categories'
        ));
    }

    /**
     * Show the form for creating an expense.
     */
    public function create(): View
    {
        $categories = ExpenseCategory::query()
            ->orderBy('name')
            ->get();

        return view($this->expenseView('create'), compact('categories'));
    }

    /**
     * Store a new expense.
     */
    public function store(ExpenseRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Record the ID of the currently authenticated user.
        $data['recorded_by'] = $request->user()->id;

        Expense::create($data);

        return redirect()
            ->route($this->expenseRoute('index'))
            ->with('success', 'Expense recorded successfully.');
    }

    /**
     * Display a single expense.
     */
    public function show(Expense $expense): View
    {
        $expense->load(['category', 'recorder']);

        return view($this->expenseView('show'), compact('expense'));
    }

    /**
     * Show the form for editing an expense.
     */
    public function edit(Expense $expense): View
    {
        $categories = ExpenseCategory::query()
            ->orderBy('name')
            ->get();

        return view($this->expenseView('edit'), compact(
            'expense',
            'categories'
        ));
    }

    /**
     * Update an existing expense.
     */
    public function update(
        ExpenseRequest $request,
        Expense $expense
    ): RedirectResponse {
        $expense->update($request->validated());

        return redirect()
            ->route($this->expenseRoute('index'))
            ->with('success', 'Expense updated successfully.');
    }

    /**
     * Delete an expense permanently.
     */
    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return redirect()
            ->route($this->expenseRoute('index'))
            ->with('success', 'Expense deleted successfully.');
    }

    private function expenseView(string $page): string
    {
        $area = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        return "{$area}.expenses.{$page}";
    }

    private function expenseRoute(string $action): string
    {
        $area = request()->routeIs('accountant.*') ? 'accountant' : 'admin';

        return "{$area}.expenses.{$action}";
    }
}
