<?php

namespace App\Http\Requests;

use App\Enums\Gender;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Validates creating and updating a user. Used for both store and update.
 */
class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only logged-in admins. A guest must never pass.
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'first_name' => [
                'required',
                'string',
                'max:100',
            ],
            'last_name' => [
                'required',
                'string',
                'max:100',
            ],
            'phone_number' => [
                'nullable',
                'string',
                'regex:/^\+?[0-9\s\-]{7,20}$/',
            ],
            'date_of_birth' => [
                'nullable',
                'date',
                'date_format:Y-m-d',
                'before:today',
            ],
            'gender' => [
                'required',
                Rule::enum(Gender::class),
            ],
            // Login uses the email address, so every user needs one
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->userId()),
            ],
            'password' => [
                // Required when creating. Optional when editing (empty keeps the old password).
                $this->isUpdating() ? 'nullable' : 'required',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],
            'role' => [
                'required',
                Rule::enum(UserRole::class),
            ],
            'custom_role_id' => [
                'nullable',
                'integer',
                Rule::prohibitedIf($this->input('role') === UserRole::Admin->value),
                Rule::exists('roles', 'id')->where('base_role', $this->input('role')),
            ],
            'status' => [
                'required',
                Rule::enum(UserStatus::class),
            ],
            'student_enrollment_id' => $this->isUpdating()
                ? ['prohibited']
                : [
                    'nullable',
                    'integer',
                    Rule::exists('student_enrollments', 'id')
                        ->where('status', 'active'),
                ],
        ];
    }

    public function attributes(): array
    {
        return [
            'first_name' => 'first name',
            'last_name' => 'last name',
            'phone_number' => 'phone number',
            'date_of_birth' => 'date of birth',
            'custom_role_id' => 'custom permission profile',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('email')) {
            $this->merge(['email' => strtolower(trim($this->input('email')))]);
        }

        // Blank password on update = keep the current one
        if ($this->has('password') && blank($this->input('password'))) {
            $this->request->remove('password');
            $this->request->remove('password_confirmation');
        }
    }

    protected function userId(): ?int
    {
        return $this->route('user')?->id;
    }

    protected function isUpdating(): bool
    {
        return $this->isMethod('PUT') || $this->isMethod('PATCH');
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'This email has already been used.',
            'password.min' => 'The password must be at least 8 characters.',
            'password.letters' => 'The password must contain at least one letter.',
            'password.numbers' => 'The password must contain at least one number.',
            'custom_role_id.exists' => 'Select a permission profile that matches the selected portal role.',
        ];
    }
}
