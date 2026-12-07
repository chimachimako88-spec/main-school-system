<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ExpenseCategoryStatus;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates creating and updating an ExpenseCategory.
 * Works for both store and update routes: /expense-categories/{expense_category}
 */
class ExpenseCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(UserRole::Admin, UserRole::Accountant) ?? false;
    }

    public function rules(): array
    {
        $category = $this->route('expense_category');
        $categoryId = is_object($category) ? $category->getKey() : $category;

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('expense_categories', 'name')->ignore($categoryId),
            ],
            // Defaults to "active" (see prepareForValidation) when not sent
            'status' => ['required', Rule::enum(ExpenseCategoryStatus::class)],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'category name',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'An expense category with this name already exists.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('name')) {
            $this->merge(['name' => trim($this->input('name'))]);
        }

        // Matches the model's default status
        if (! $this->filled('status')) {
            $this->merge(['status' => 'active']);
        }
    }
}
