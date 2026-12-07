<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\EmploymentType;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StaffRequest extends FormRequest
{
    use SyncsUserAccountData;

    public function authorize(): bool
    {
        // Only administrators can manage staff records.
        return $this->user() !== null
            && $this->user()->role === UserRole::Admin;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT')
            || $this->isMethod('PATCH');

        return [
            /*
            |--------------------------------------------------------------------------
            | User Account
            |--------------------------------------------------------------------------
            */

            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::Staff->value),
                Rule::unique('staffs', 'user_id')
                    ->ignore($this->route('staff')),
            ],

            /*
            |--------------------------------------------------------------------------
            | Personal Information
            |--------------------------------------------------------------------------
            */

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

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
                'nullable',
                Rule::enum(Gender::class),
            ],

            'date_of_birth' => [
                'nullable',
                'date',
                'before:today',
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
                Rule::unique('staffs', 'email')
                    ->ignore($this->route('staff')),
            ],

            'phone_number' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:30',
            ],

            'alternative_number' => [
                'nullable',
                'string',
                'max:30',
            ],

            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'city' => [
                'nullable',
                'string',
                'max:100',
            ],

            'state' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Employment Information
            |--------------------------------------------------------------------------
            */

            'qualification' => [
                'nullable',
                'string',
                'max:255',
            ],

            // Keep the spelling consistent with your migration.
            'specialisition' => [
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

            'employment_type' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(EmploymentType::class),
            ],

            'status' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(UserStatus::class),
            ],

            'notes' => [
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

            'user_id.unique' => 'This user account is already linked to a staff record.',

            'photo.image' => 'The staff photo must be a valid image.',

            'photo.mimes' => 'The photo must be JPG, JPEG, PNG, or WEBP.',

            'photo.max' => 'The photo cannot exceed 2 MB.',

            'first_name.required' => 'Please enter the staff first name.',

            'last_name.required' => 'Please enter the staff last name.',

            'gender.enum' => 'Please select a valid gender.',

            'date_of_birth.date' => 'Please enter a valid date of birth.',

            'date_of_birth.before' => 'The date of birth must be before today.',

            'email.required' => 'Please enter the staff email address.',

            'email.email' => 'Please enter a valid email address.',

            'email.unique' => 'This email address is already assigned to another staff record.',

            'phone_number.required' => 'Please enter the staff phone number.',

            'department.required' => 'Please enter the staff department.',

            'position.required' => 'Please enter the staff position.',

            'employment_type.required' => 'Please select the employment type.',

            'employment_type.enum' => 'Please select a valid employment type.',

            'status.required' => 'Please select the staff status.',

            'status.enum' => 'Please select a valid staff status.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->syncUserAccountData();
    }
}
