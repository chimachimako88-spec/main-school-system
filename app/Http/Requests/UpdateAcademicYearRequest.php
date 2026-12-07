<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Validates updating an academic year.
 */
class UpdateAcademicYearRequest extends StoreAcademicYearRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('academic_years', 'name')->ignore($this->academicYearId()),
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
                function (string $attribute, mixed $value, Closure $fail) {
                    $year = $this->route('academic_year');

                    if (is_object($year) && $year->is_current && ! $value) {
                        $fail('This is the current academic year. Mark another year as current instead of unticking this one.');
                    }
                },
            ],
        ];
    }

    private function academicYearId(): ?int
    {
        $academicYear = $this->route('academic_year');

        return is_object($academicYear)
            ? $academicYear->getKey()
            : ($academicYear !== null ? (int) $academicYear : null);
    }

    private function overlapsAnotherYear(mixed $endDate): bool
    {
        $startDate = $this->input('start_date');

        if (! $startDate || ! $endDate) {
            return false;
        }

        return DB::table('academic_years')
            ->where('id', '!=', $this->academicYearId())
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->exists();
    }
}
