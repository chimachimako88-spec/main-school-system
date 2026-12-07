<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\SubjectResultStatus;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubjectResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only administrators can manage subject results.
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
            | Student, Subject and Exam
            |--------------------------------------------------------------------------
            */

            'student_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:students,id',
            ],

            'subject_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:subjects,id',
            ],

            'exam_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:exams,id',
            ],

            /*
            |--------------------------------------------------------------------------
            | Scores
            |--------------------------------------------------------------------------
            */

            'ca_score' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'min:0',
                'max:100',
            ],

            'exam_score' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'min:0',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Grade Information
            |--------------------------------------------------------------------------
            */

            'grade' => [
                'nullable',
                'string',
                'max:10',
            ],

            'grade_point' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],

            'remark' => [
                'nullable',
                'string',
                'max:1000',
            ],

            /*
            |--------------------------------------------------------------------------
            | Result Status
            |--------------------------------------------------------------------------
            */

            'status' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(SubjectResultStatus::class),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Please select a student.',

            'student_id.exists' => 'The selected student does not exist.',

            'subject_id.required' => 'Please select a subject.',

            'subject_id.exists' => 'The selected subject does not exist.',

            'exam_id.required' => 'Please select an examination.',

            'exam_id.exists' => 'The selected examination does not exist.',

            'ca_score.required' => 'Please enter the continuous assessment score.',

            'ca_score.integer' => 'The continuous assessment score must be a whole number.',

            'ca_score.min' => 'The continuous assessment score cannot be negative.',

            'ca_score.max' => 'The continuous assessment score cannot exceed 100.',

            'exam_score.required' => 'Please enter the examination score.',

            'exam_score.integer' => 'The examination score must be a whole number.',

            'exam_score.min' => 'The examination score cannot be negative.',

            'exam_score.max' => 'The examination score cannot exceed 100.',

            'grade.max' => 'The grade cannot exceed 10 characters.',

            'grade_point.integer' => 'The grade point must be a whole number.',

            'grade_point.min' => 'The grade point cannot be negative.',

            'grade_point.max' => 'The grade point cannot exceed 100.',

            'status.required' => 'Please select the result status.',

            'status.enum' => 'Please select a valid result status.',
        ];
    }
}
