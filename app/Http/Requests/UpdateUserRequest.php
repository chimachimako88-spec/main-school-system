<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine whether the user is authorized to make this request.
     *
     * Keep admin authorization enforced by your route middleware.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules for updating a user.
     *
     * The password is optional when updating an existing account.
     */
    public function rules(): array
    {
        $user = $this->route('user');
        $targetRole = UserRole::tryFrom((string) $this->input('role')) ?? $user->role;

        return [
            // Personal information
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
                'max:20',
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // Login information
            'username' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($user),
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
            ],

            // Leave blank to keep the existing password
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            // Account permissions and status
            'role' => [
                Rule::enum(UserRole::class),
            ],
            'custom_role_id' => [
                'nullable',
                'integer',
                Rule::prohibitedIf($targetRole === UserRole::Admin),
                Rule::exists('roles', 'id')->where('base_role', $targetRole->value),
            ],
            'status' => [
                Rule::enum(UserStatus::class),
            ],
            'status_change_reason' => [
                Rule::requiredIf(
                    fn (): bool => $this->filled('status')
                        && $this->input('status') !== $user->status->value
                ),
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'The first name is required.',
            'first_name.max' => 'The first name cannot exceed 100 characters.',

            'last_name.required' => 'The last name is required.',
            'last_name.max' => 'The last name cannot exceed 100 characters.',

            'phone_number.max' => 'The phone number cannot exceed 20 characters.',

            'photo.image' => 'The uploaded file must be an image.',
            'photo.mimes' => 'The photo must be JPG, JPEG, PNG, or WEBP.',
            'photo.max' => 'The photo cannot exceed 2 MB.',

            'username.unique' => 'This username is already in use.',
            'username.max' => 'The username cannot exceed 50 characters.',

            'email.required' => 'The email address is required.',
            'email.email' => 'Enter a valid email address.',
            'email.unique' => 'This email address is already registered.',

            'password.min' => 'The password must contain at least 8 characters.',
            'password.confirmed' => 'The password confirmation does not match.',

            'role.enum' => 'Please select a valid user role.',
            'custom_role_id.exists' => "Select a permission profile that matches the user's portal role.",

            'status.enum' => 'Please select a valid account status.',
            'status_change_reason.required' => 'Provide a reason for changing this account status.',
            'status_change_reason.max' => 'The status-change reason cannot exceed 1000 characters.',
        ];
    }

    /**
     * Customize attribute names in validation messages.
     */
    public function attributes(): array
    {
        return [
            'first_name' => 'first name',
            'last_name' => 'last name',
            'phone_number' => 'phone number',
            'photo' => 'profile photo',
            'username' => 'username',
            'email' => 'email address',
            'password' => 'password',
            'role' => 'user role',
            'custom_role_id' => 'custom permission profile',
            'status' => 'account status',
        ];
    }
}
