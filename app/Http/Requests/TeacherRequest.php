<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Gender;
use App\Enums\TeacherEmploymentType;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeacherRequest extends FormRequest
{
    use SyncsUserAccountData;

    public function authorize(): bool
    {
        // Only administrators can manage teacher records.
        return $this->user() !== null
            && $this->user()->role === UserRole::Admin;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT')
            || $this->isMethod('PATCH');

        $teacher = $this->route('teacher');

        $teacherId = is_object($teacher)
            ? $teacher->getKey()
            : $teacher;

        return [
            /*
            |--------------------------------------------------------------------------
            | User and Staff Accounts
            |--------------------------------------------------------------------------
            */

            'user_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::Teacher->value),
                Rule::unique('teachers', 'user_id')
                    ->ignore($teacherId),
            ],

            // other validation items...

            /*
            |--------------------------------------------------------------------------
            | Personal Information
            |--------------------------------------------------------------------------
            */

            'first_name' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],

            'last_name' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],

            'gender' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(Gender::class),
            ],

            'date_of_birth' => [
                $isUpdate ? 'sometimes' : 'required',
                'date',
                'before:today',
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'country_of_origin' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Contact Information
            |--------------------------------------------------------------------------
            */

            'email' => [
                $isUpdate ? 'sometimes' : 'required',
                'email',
                'max:255',
                Rule::unique('teachers', 'email')
                    ->ignore($teacherId),
            ],

            'phone_number' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:30',
            ],

            'alt_number' => [
                'nullable',
                'string',
                'max:30',
            ],

            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'state' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],

            'city' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Professional Information
            |--------------------------------------------------------------------------
            */

            'qualification' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:255',
            ],

            'specialization' => [
                'nullable',
                'string',
                'max:255',
            ],

            'department' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],

            'position' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],

            'join_date' => [
                $isUpdate ? 'sometimes' : 'required',
                'date',
            ],

            'employment_type' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(TeacherEmploymentType::class),
            ],

            /*
            |--------------------------------------------------------------------------
            | Salary and Status
            |--------------------------------------------------------------------------
            */

            'monthly_salary' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999.99',
            ],

            'status' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(UserStatus::class),
            ],

            /*
            |--------------------------------------------------------------------------
            | Additional Notes
            |--------------------------------------------------------------------------
            */

            'note' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.exists' => 'The selected user account does not exist.',

            'user_id.unique' => 'This user account is already linked to another teacher.',

            'staff_id.exists' => 'The selected staff record does not exist.',

            'staff_id.unique' => 'This staff record is already linked to another teacher.',

            'first_name.required' => 'Please enter the teacher first name.',

            'last_name.required' => 'Please enter the teacher last name.',

            'gender.enum' => 'Please select a valid gender.',

            'date_of_birth.before' => 'The date of birth must be before today.',

            'photo.image' => 'The uploaded photo must be a valid image.',

            'photo.mimes' => 'The photo must be JPG, JPEG, PNG, or WEBP.',

            'photo.max' => 'The photo cannot exceed 2 MB.',

            'email.required' => 'Please enter the teacher email address.',

            'email.email' => 'Please enter a valid email address.',

            'email.unique' => 'This email address is already assigned to another teacher.',

            'department.required' => 'Please enter the teacher department.',

            'position.required' => 'Please enter the teacher position.',

            'join_date.required' => 'Please select the teacher joining date.',

            'join_date.date' => 'Please enter a valid joining date.',

            'employment_type.required' => 'Please select the employment type.',

            'employment_type.enum' => 'Please select a valid employment type.',

            'monthly_salary.numeric' => 'The monthly salary must be a valid number.',

            'monthly_salary.min' => 'The monthly salary cannot be negative.',

            'status.required' => 'Please select the teacher status.',

            'status.enum' => 'Please select a valid teacher status.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->syncUserAccountData();
    }
}
