<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Currency;
use App\Enums\MailDriver;
use App\Enums\MailEncryption;
use App\Enums\Theme;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only administrators can update school settings.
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
            | School Information
            |--------------------------------------------------------------------------
            */

            'school_name' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:255',
            ],

            'school_code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('settings', 'school_code')
                    ->ignore($this->route('setting')),
            ],

            'school_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'school_phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'school_address' => [
                'nullable',
                'string',
                'max:1000',
            ],

            /*
            |--------------------------------------------------------------------------
            | Academic Year
            |--------------------------------------------------------------------------
            */

            'academic_year_id' => [
                'nullable',
                'integer',
                'exists:academic_years,id',
            ],

            /*
            |--------------------------------------------------------------------------
            | Currency
            |--------------------------------------------------------------------------
            */

            'currency' => [
                'nullable',
                Rule::enum(Currency::class),
            ],

            /*
            |--------------------------------------------------------------------------
            | Mail Configuration
            |--------------------------------------------------------------------------
            */

            'mail_driver' => [
                'nullable',
                Rule::enum(MailDriver::class),
            ],

            'mail_host' => [
                'nullable',
                'string',
                'max:255',
            ],

            'mail_port' => [
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],

            'mail_username' => [
                'nullable',
                'string',
                'max:255',
            ],

            'mail_password' => [
                'nullable',
                'string',
                'max:500',
            ],

            'mail_encryption' => [
                'nullable',
                Rule::enum(MailEncryption::class),
            ],

            /*
            |--------------------------------------------------------------------------
            | Appearance
            |--------------------------------------------------------------------------
            */

            'default_theme' => [
                'nullable',
                Rule::enum(Theme::class),
            ],

            'compact_sidebar' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'school_name.required' => 'Please enter the school name.',

            'school_name.max' => 'The school name cannot exceed 255 characters.',

            'school_code.unique' => 'This school code has already been used.',

            'school_email.email' => 'Please enter a valid school email address.',

            'academic_year_id.exists' => 'The selected academic year does not exist.',

            'currency.enum' => 'Please select a valid currency.',

            'mail_driver.enum' => 'Please select a valid mail driver.',

            'mail_port.integer' => 'The mail port must be a whole number.',

            'mail_port.min' => 'The mail port must be at least 1.',

            'mail_port.max' => 'The mail port cannot exceed 65535.',

            'mail_encryption.enum' => 'Please select a valid mail encryption option.',

            'default_theme.enum' => 'Please select a valid theme.',

            'compact_sidebar.boolean' => 'The compact sidebar setting must be true or false.',
        ];
    }
}
