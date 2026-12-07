<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Validates creating an academic year.
 */
class StoreAcademicYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('academic_years', 'name'),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => [
                'required',
                'date',
                'after:start_date',
                function (string $attribute, mixed $value, Closure $fail) {
                    if ($this->overlapsAnotherYear($value)) {
                        $fail('These dates overlap another academic year.');
                    }
                },
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'is_current' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'start_date' => 'start date',
            'end_date' => 'end date',
            'is_current' => 'current year',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'An academic year with this name already exists.',
            'end_date.after' => 'The end date must be after the start date.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('name')) {
            $this->merge(['name' => trim($this->input('name'))]);
        }

        // Unchecked checkboxes are omitted from the request.
        $this->merge(['is_current' => $this->boolean('is_current')]);
    }

    private function overlapsAnotherYear(mixed $endDate): bool
    {
        $start = $this->input('start_date');

        if (! $start || ! $endDate) {
            return false;
        }

        return DB::table('academic_years')
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $start)
            ->exists();
    }
}
