<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates creating and updating an Assignment.
 * Works for both store and update routes: /assignments/{assignment}
 */
class StoreAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(UserRole::Admin, UserRole::Teacher) ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'academic_year_id' => ['required', 'integer', Rule::exists('academic_years', 'id')],
            'subject_id' => ['required', 'integer', Rule::exists('subjects', 'id')],
            'school_class_id' => ['required', 'integer', Rule::exists('school_classes', 'id')],

            // Teachers are set automatically (see prepareForValidation). Admins pick one.
            'teacher_id' => ['nullable', 'integer', Rule::exists('teachers', 'id')],

            'total_marks' => ['required', 'integer', 'min:1', 'max:1000'],
            'assigned_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:assigned_date'],

            'instructions' => ['nullable', 'string', 'max:5000'],
            'attachment' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,zip',
                'max:10240', // 10 MB
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'academic_year_id' => 'academic year',
            'subject_id' => 'subject',
            'school_class_id' => 'class',
            'teacher_id' => 'teacher',
            'total_marks' => 'total marks',
            'assigned_date' => 'assigned date',
            'due_date' => 'due date',
        ];
    }

    public function messages(): array
    {
        return [
            'due_date.after_or_equal' => 'The due date cannot be before the assigned date.',
            'attachment.max' => 'The attachment must not be larger than 10 MB.',
        ];
    }

    /**
     * A teacher always creates assignments as themselves, so a different
     * teacher_id can't be forged from the form.
     */
    protected function prepareForValidation(): void
    {
        $user = $this->user();

        if ($user?->isTeacher() && $user->teacher) {
            $this->merge(['teacher_id' => $user->teacher->getKey()]);
        }
    }
}
