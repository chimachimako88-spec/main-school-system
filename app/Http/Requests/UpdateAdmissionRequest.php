<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(
            UserRole::Admin,
            UserRole::Staff,
        ) ?? false;
    }

    public function rules(): array
    {
        $admission = $this->route('admission');

        $admissionId = is_object($admission)
            ? $admission->getKey()
            : $admission;

        return [
            'academic_year_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('academic_years', 'id'),
            ],

            'admission_date' => [
                'sometimes',
                'required',
                'date',
                'before_or_equal:today',
            ],

            'first_name' => [
                'sometimes',
                'required',
                'string',
                'max:100',
            ],

            'last_name' => [
                'sometimes',
                'required',
                'string',
                'max:100',
            ],

            'gender' => [
                'sometimes',
                'required',
                'string',
                'max:20',
            ],

            'date_of_birth' => [
                'sometimes',
                'required',
                'date',
                'before:today',
            ],

            'email' => [
                'sometimes',
                'nullable',
                'email:rfc',
                'max:255',
                Rule::unique('admissions', 'email')
                    ->ignore($admissionId),
            ],

            'phone_number' => [
                'sometimes',
                'required',
                'string',
                'regex:/^\+?[0-9\s\-]{7,20}$/',
                Rule::unique('admissions', 'phone_number')
                    ->ignore($admissionId),
            ],

            'country_of_origin' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],

            'place_of_birth' => [
                'sometimes',
                'nullable',
                'string',
                'max:150',
            ],

            'state_of_origin' => [
                'sometimes',
                'nullable',
                'string',
                'max:150',
            ],

            'address' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'school_class_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('school_classes', 'id'),
            ],

            'section' => [
                'sometimes',
                'nullable',
                'string',
                'max:50',
            ],

            'status' => [
                'prohibited',
            ],

            'relationship' => [
                'sometimes',
                'nullable',
                Rule::in(['father', 'mother', 'guardian', 'other']),
            ],

            'parent_name' => [
                'sometimes',
                'nullable',
                'string',
                'max:150',
            ],

            'parent_phone' => [
                'sometimes',
                'nullable',
                'string',
                'max:30',
            ],

            'parent_email' => [
                'sometimes',
                'nullable',
                'email:rfc',
                'max:255',
            ],

            'previous_school' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'note' => [
                'sometimes',
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'admission_number' => 'admission number',
            'academic_year_id' => 'academic year',
            'admission_date' => 'admission date',
            'first_name' => 'first name',
            'last_name' => 'last name',
            'date_of_birth' => 'date of birth',
            'phone_number' => 'phone number',
            'country_of_origin' => 'country of origin',
            'place_of_birth' => 'place of birth',
            'school_class_id' => 'class',
            'previous_school' => 'previous school',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('email')) {
            $this->merge([
                'email' => strtolower(trim($this->input('email'))),
            ]);
        }

        if ($this->filled('phone_number')) {
            $this->merge([
                'phone_number' => trim($this->input('phone_number')),
            ]);
        }

        if ($this->filled('parent_email')) {
            $this->merge([
                'parent_email' => strtolower(trim($this->input('parent_email'))),
            ]);
        }

        if ($this->filled('relationship')) {
            $this->merge([
                'relationship' => strtolower(trim($this->input('relationship'))),
            ]);
        }
    }
}
