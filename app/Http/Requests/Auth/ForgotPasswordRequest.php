<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    /**
     * Allow guests to request a password reset link.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validate the forgot-password form.
     */
    public function rules(): array
    {
        return [
            'identifier' => [
                'required',
                'string',
                'max:255',
            ],
        ];
    }

    /**
     * Normalize the email address or student number before validation.
     */
    protected function prepareForValidation(): void
    {
        $identifier = $this->input('identifier');

        if (is_string($identifier)) {
            $identifier = trim($identifier);
            $this->merge([
                'identifier' => filter_var($identifier, FILTER_VALIDATE_EMAIL)
                    ? strtolower($identifier)
                    : $identifier,
            ]);
        }
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'identifier.required' => 'Please enter your email address or student number.',
            'identifier.string' => 'The email address or student number must be text.',
            'identifier.max' => 'The email address or student number must not exceed 255 characters.',
        ];
    }

    /**
     * Human-readable validation attributes.
     */
    public function attributes(): array
    {
        return [
            'identifier' => 'email address or student number',
        ];
    }
}
