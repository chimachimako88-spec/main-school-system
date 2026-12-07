<?php

namespace App\Http\Requests;

use App\Enums\Term;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates creating and updating an AttendanceReport.
 * Works for both store and update routes: /attendance-reports/{attendance_report}
 */
class AttendanceReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(
            UserRole::Admin,
            UserRole::Teacher,
            UserRole::Staff,
        ) ?? false;
    }

    public function rules(): array
    {
        return [
            'academic_year_id' => ['required', 'integer', Rule::exists('academic_years', 'id')],
            'term' => ['required', Rule::enum(Term::class)],
            'school_class_id' => ['required', 'integer', Rule::exists('school_classes', 'id')],
            'section' => ['nullable', 'string', 'max:50'],

            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date', 'before_or_equal:today'],

            'report_title' => ['required', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'academic_year_id' => 'academic year',
            'school_class_id' => 'class',
            'start_date' => 'start date',
            'end_date' => 'end date',
            'report_title' => 'report title',
        ];
    }

    public function messages(): array
    {
        return [
            'end_date.after_or_equal' => 'The end date cannot be before the start date.',
            'end_date.before_or_equal' => 'The end date cannot be in the future.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('section') === '') {
            $this->merge(['section' => null]);
        }
    }
}
