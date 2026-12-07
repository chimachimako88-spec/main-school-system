<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Term;
use App\Enums\UserRole;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates creating and updating a Fee.
 * Works for both store and update routes: /fees/{fee}
 *
 * Note: total_amount, balance and status are derived by Fee::recalculate(),
 * so they are NOT accepted from input.
 */
class FeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(UserRole::Admin, UserRole::Accountant) ?? false;
    }

    public function rules(): array
    {
        $fee = $this->route('fee');
        $feeId = is_object($fee) ? $fee->getKey() : $fee;

        return [
            // One fee record per student, academic year and term
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id'),
                Rule::unique('fees', 'student_id')
                    ->where('academic_year_id', $this->input('academic_year_id'))
                    ->where('term', $this->input('term'))
                    ->ignore($feeId),
            ],
            'school_class_id' => ['required', 'integer', Rule::exists('school_classes', 'id')],
            'academic_year_id' => ['required', 'integer', Rule::exists('academic_years', 'id')],
            'term' => ['required', Rule::enum(Term::class)],

            'subtotal' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999.99'],
            'discount' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'lte:subtotal'],
            'amount_paid' => [
                'nullable',
                'numeric',
                'decimal:0,2',
                'min:0',
                // Cannot pay more than subtotal minus discount
                function (string $attribute, mixed $value, Closure $fail) {
                    $total = (float) $this->input('subtotal', 0) - (float) $this->input('discount', 0);

                    if ((float) $value > $total + 0.00001) {
                        $fail('The amount paid cannot be more than the total fee after discount.');
                    }
                },
            ],

            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'student_id' => 'student',
            'school_class_id' => 'class',
            'academic_year_id' => 'academic year',
            'amount_paid' => 'amount paid',
            'due_date' => 'due date',
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.unique' => 'This student already has a fee record for this academic year and term.',
            'subtotal.gt' => 'The subtotal must be greater than zero.',
            'discount.lte' => 'The discount cannot be more than the subtotal.',
            '*.decimal' => 'The :attribute can have at most 2 decimal places.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Accept "150,000.50" as well as "150000.50"; empty money fields become 0
        $clean = [];

        foreach (['subtotal', 'discount', 'amount_paid'] as $field) {
            $value = $this->input($field);

            if (is_string($value)) {
                $value = str_replace(',', '', trim($value));
                $clean[$field] = $value === '' ? null : $value;
            }
        }

        $this->merge($clean);
    }
}
