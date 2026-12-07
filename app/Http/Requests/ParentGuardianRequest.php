<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Gender;
use App\Enums\ParentGuardianOccupation;
use App\Enums\ParentGuardianStatus;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates creating and updating a ParentGuardian profile.
 * Works for both store and update routes: /parent-guardians/{parent_guardian}
 */
class ParentGuardianRequest extends FormRequest
{
    use SyncsUserAccountData;

    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(UserRole::Admin, UserRole::Staff) ?? false;
    }

    public function rules(): array
    {
        $parent = $this->route('parent_guardian');
        $parentId = is_object($parent) ? $parent->getKey() : $parent;

        return [
            // Linked login account (one profile per user)
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::Parent->value),
                Rule::unique('parent_guardians', 'user_id')->ignore($parentId),
            ],

            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'gender' => ['required', Rule::enum(Gender::class)],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique('parent_guardians', 'email')->ignore($parentId),
            ],
            // Phone numbers can't be checked for uniqueness if stored encrypted
            'phone_number' => ['required', 'string', 'regex:/^\+?[0-9\s\-]{7,20}$/'],
            'alternative_number' => ['nullable', 'string', 'regex:/^\+?[0-9\s\-]{7,20}$/', 'different:phone_number'],

            'occupation' => ['required', Rule::enum(ParentGuardianOccupation::class)],
            // Defaults to Active (see prepareForValidation) when not sent
            'status' => ['required', Rule::enum(ParentGuardianStatus::class)],

            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id' => 'user account',
            'first_name' => 'first name',
            'last_name' => 'last name',
            'phone_number' => 'phone number',
            'alternative_number' => 'alternative number',
            'date_of_birth' => 'date of birth',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.unique' => 'This user account already has a parent/guardian profile.',
            'alternative_number.different' => 'The alternative number must be different from the phone number.',
            'date_of_birth.before' => 'The date of birth must be before today.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->syncUserAccountData();

        if ($this->filled('email')) {
            $this->merge(['email' => strtolower(trim($this->input('email')))]);
        }

        if (! $this->filled('status')) {
            $this->merge(['status' => ParentGuardianStatus::Active->value]);
        }
    }
}
