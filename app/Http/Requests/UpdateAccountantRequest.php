<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Department;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAccountantRequest extends FormRequest
{
    /**
     * Only an admin may change an accountant profile.
     * Same rules as StoreAccountantRequest, but the unique checks ignore
     * the accountant being edited, so saving without changing the email works.
     */
    public function authorize(): bool
    {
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
            // Only an accountant login account can be linked, and each one only once
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::Accountant->value),
                Rule::unique('accountants', 'user_id')->ignore($this->accountantId()),
            ],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'gender' => ['nullable', Rule::enum(Gender::class)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'date_of_birth' => ['nullable', 'date', 'before:-18 years'],
            'country_of_origin' => ['nullable', 'string', 'max:100'],
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique('accountants', 'email')->ignore($this->accountantId()),
            ],
            'phone_number' => ['nullable', 'string', 'regex:/^\+?[0-9\s\-]{7,20}$/'],
            'alt_number' => ['nullable', 'string', 'regex:/^\+?[0-9\s\-]{7,20}$/', 'different:phone_number'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'department' => ['nullable', Rule::enum(Department::class)],
            'position' => ['required', 'string', 'max:100'],
            'qualification' => ['nullable', 'string', 'max:150'],
            'specialization' => ['nullable', 'string', 'max:150'],
            'status' => ['required', Rule::enum(UserStatus::class)],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'first_name' => 'first name',
            'last_name' => 'last name',
            'date_of_birth' => 'date of birth',
            'country_of_origin' => 'country of origin',
            'phone_number' => 'phone number',
            'alt_number' => 'alternative number',
            'user_id' => 'user account',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_of_birth.before' => 'The accountant must be at least 18 years old.',
            'alt_number.different' => 'The alternative number must be different from the phone number.',
            'user_id.unique' => 'This user account already has an accountant profile.',
            'user_id.exists' => 'The selected user account must be an accountant login account.',
            'department.required' => 'Please select a department.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('email')) {
            $this->merge(['email' => strtolower(trim((string) $this->input('email')))]);
        }
    }

    protected function accountantId(): ?int
    {
        $accountant = $this->route('accountant');

        return is_object($accountant) ? $accountant->getKey() : null;
    }
}
