<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\SchoolClassStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SchoolClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && in_array(
                $this->user()->role,
                ['admin'],
                true
            );
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT')
            || $this->isMethod('PATCH');

        $schoolClass = $this->route('schoolClass');

        $schoolClassId = is_object($schoolClass)
            ? $schoolClass->getKey()
            : $schoolClass;

        return [
            'class_name' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],

            'code' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:50',
                Rule::unique('school_classes', 'code')
                    ->ignore($schoolClassId),
            ],

            'level' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:50',
            ],

            'section' => [
                'nullable',
                'string',
                'max:50',
            ],

            'room' => [
                'nullable',
                'string',
                'max:100',
            ],

            'capacity' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'min:1',
                'max:1000',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'status' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(SchoolClassStatus::class),
            ],

            'academic_year_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:academic_years,id',
            ],

            'teacher_id' => [
                'nullable',
                'integer',
                'exists:teachers,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'class_name.required' => 'Please enter the class name.',

            'class_name.max' => 'The class name cannot exceed 100 characters.',

            'code.required' => 'Please enter the class code.',

            'code.unique' => 'This class code is already in use.',

            'level.required' => 'Please select or enter the class level.',

            'capacity.required' => 'Please enter the class capacity.',

            'capacity.integer' => 'The class capacity must be a whole number.',

            'capacity.min' => 'The class capacity must be at least one.',

            'capacity.max' => 'The class capacity cannot exceed 1000 students.',

            'status.required' => 'Please select the class status.',

            'status.enum' => 'The selected class status is invalid.',

            'academic_year_id.required' => 'Please select an academic year.',

            'academic_year_id.exists' => 'The selected academic year does not exist.',

            'teacher_id.exists' => 'The selected teacher does not exist.',
        ];
    }
}
