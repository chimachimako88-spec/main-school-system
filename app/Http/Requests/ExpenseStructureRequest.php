<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ExpenseCategoryStatus;
use App\Enums\ExpenseStructurePeriod;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates creating and updating an ExpenseStructure (a budget line for a category).
 * Works for both store and update routes: /expense-structures/{expense_structure}
 */
class ExpenseStructureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(UserRole::Admin, UserRole::Accountant) ?? false;
    }

    public function rules(): array
    {
        $structure = $this->route('expense_structure');
        $structureId = is_object($structure) ? $structure->getKey() : $structure;

        return [
            // Name must be unique within the same category
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('expense_structures', 'name')
                    ->where('expense_category_id', $this->input('expense_category_id'))
                    ->ignore($structureId),
            ],
            'expense_category_id' => ['required', 'integer', Rule::exists('expense_categories', 'id')],
            'period' => ['required', Rule::enum(ExpenseStructurePeriod::class)],
            'budget' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999.99'],
            // Defaults to "active" (see prepareForValidation) when not sent
            'status' => ['required', Rule::enum(ExpenseCategoryStatus::class)],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'expense_category_id' => 'expense category',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'This category already has an expense structure with this name.',
            'budget.gt' => 'The budget must be greater than zero.',
            'budget.decimal' => 'The budget can have at most 2 decimal places.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('name')) {
            $this->merge(['name' => trim($this->input('name'))]);
        }

        // Accept "1,250,000.00" as well as "1250000.00"
        if (is_string($this->input('budget'))) {
            $this->merge(['budget' => str_replace(',', '', trim($this->input('budget')))]);
        }

        if (! $this->filled('status')) {
            $this->merge(['status' => 'active']);
        }
    }
}
