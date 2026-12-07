<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    /**
     * Only authenticated users may change their passwords.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Validate the current and new passwords.
     */
    public function rules(): array
    {
        return [
            'current_password' => [
                'required',
                'string',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                'different:current_password',
                Password::min(8)
                    ->letters()
                    ->numbers(),
            ],
        ];
    }

    /**
     * Human-readable validation attributes.
     */
    public function attributes(): array
    {
        return [
            'current_password' => 'current password',
            'password' => 'new password',
            'password_confirmation' => 'password confirmation',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'current_password.required' => 'Please enter your current password.',

            'current_password.current_password' => 'The current password is incorrect.',

            'password.required' => 'Please enter a new password.',

            'password.confirmed' => 'The password confirmation does not match.',

            'password.different' => 'The new password must be different from your current password.',
        ];
    }
}
