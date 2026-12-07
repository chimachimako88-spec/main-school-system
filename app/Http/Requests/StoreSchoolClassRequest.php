<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\SchoolClassStatus;
use App\Enums\UserRole;
use App\Models\SchoolClass;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates creating a school class: POST /admin/school-classes
 * UpdateSchoolClassRequest extends this and only changes how the unique code check works.
 */
class StoreSchoolClassRequest extends FormRequest
{
    /**
     * Only an admin can create or change classes.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(UserRole::Admin) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'class_name' => ['required', 'string', Rule::in(SchoolClass::CLASS_NAMES)],

            'code' => [
                'required',
                'string',
                'max:50',
                // On update this ignores the class being edited, so saving without changing the code works
                Rule::unique('school_classes', 'code')->ignore($this->schoolClassId()),
            ],

            'level' => ['required', 'string', 'max:50'],
            'section' => ['nullable', 'string', 'max:50'],
            'room' => ['nullable', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::enum(SchoolClassStatus::class)],
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'teacher_id' => ['nullable', 'integer', 'exists:teachers,id'],
            'subject_ids' => [
                Rule::requiredIf(fn (): bool => $this->filled('teacher_id')),
                'array',
                Rule::when($this->filled('teacher_id'), ['min:1']),
            ],
            'subject_ids.*' => ['integer', 'distinct', 'exists:subjects,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'class_name' => 'class name',
            'academic_year_id' => 'academic year',
            'teacher_id' => 'teacher',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'class_name.required' => 'Please enter the class name.',
            'class_name.max' => 'The class name cannot exceed 100 characters.',
            'code.required' => 'Please enter the class code.',
            'code.unique' => 'This class code is already in use.',
            'level.required' => 'Please select or enter the class level.',
            'capacity.required' => 'Please enter the class capacity.',
            'capacity.integer' => 'The class capacity must be a whole number.',
            'capacity.min' => 'The class capacity must be at least one.',
            'capacity.max' => 'The class capacity cannot exceed 1000 students.',
            'status.required' => 'Please select the class status.',
            'academic_year_id.required' => 'Please select an academic year.',
            'academic_year_id.exists' => 'The selected academic year does not exist.',
            'teacher_id.exists' => 'The selected teacher does not exist.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Codes are compared in one form, so "ss1 " and "SS1" count as the same
        if ($this->filled('code')) {
            $this->merge(['code' => strtoupper(trim((string) $this->input('code')))]);
        }
    }

    /**
     * Id of the class being edited, or null when creating.
     * The route parameter is "school_class" (from Route::resource('school-classes', ...)).
     */
    protected function schoolClassId(): ?int
    {
        $schoolClass = $this->route('school_class');

        return is_object($schoolClass)
            ? $schoolClass->getKey()
            : ($schoolClass !== null ? (int) $schoolClass : null);
    }
}
