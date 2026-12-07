<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\SubjectLevel;
use App\Enums\SubjectStatus;
use App\Enums\SubjectType;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only administrators can manage subjects.
        return $this->user() !== null
            && $this->user()->role === UserRole::Admin;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT')
            || $this->isMethod('PATCH');

        $subject = $this->route('subject');

        $subjectId = is_object($subject)
            ? $subject->getKey()
            : $subject;

        return [
            /*
            |--------------------------------------------------------------------------
            | Subject Information
            |--------------------------------------------------------------------------
            */

            'name' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:150',
            ],

            'code' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:50',
                Rule::unique('subjects', 'code')
                    ->ignore($subjectId),
            ],

            'category' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Subject Classification
            |--------------------------------------------------------------------------
            */

            'level' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(SubjectLevel::class),
            ],

            'type' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(SubjectType::class),
            ],

            /*
            |--------------------------------------------------------------------------
            | Assessment
            |--------------------------------------------------------------------------
            */

            'pass_mark' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'min:0',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            'status' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(SubjectStatus::class),
            ],

            /*
            |--------------------------------------------------------------------------
            | Description
            |--------------------------------------------------------------------------
            */

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter the subject name.',

            'name.max' => 'The subject name cannot exceed 150 characters.',

            'code.required' => 'Please enter the subject code.',

            'code.unique' => 'This subject code already exists.',

            'category.max' => 'The subject category cannot exceed 100 characters.',

            'level.required' => 'Please select the subject level.',

            'level.enum' => 'Please select a valid subject level.',

            'type.required' => 'Please select the subject type.',

            'type.enum' => 'Please select a valid subject type.',

            'pass_mark.required' => 'Please enter the subject pass mark.',

            'pass_mark.integer' => 'The pass mark must be a whole number.',

            'pass_mark.min' => 'The pass mark cannot be less than 0.',

            'pass_mark.max' => 'The pass mark cannot exceed 100.',

            'status.required' => 'Please select the subject status.',

            'status.enum' => 'Please select a valid subject status.',
        ];
    }
}
