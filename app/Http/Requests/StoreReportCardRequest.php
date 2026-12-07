<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ReportCardConduct;
use App\Enums\Term;
use App\Enums\UserRole;
use App\Models\ReportCard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreReportCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && in_array(
            $this->user()->role,
            [UserRole::Admin, UserRole::Teacher],
            true
        );
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT')
            || $this->isMethod('PATCH');

        $reportCard = $this->route('report_card') ?? $this->route('reportCard');

        $reportCardId = is_object($reportCard)
            ? $reportCard->getKey()
            : $reportCard;

        return [
            'student_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:students,id',
            ],

            'school_class_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:school_classes,id',
            ],

            'academic_year_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:academic_years,id',
            ],

            'term' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(Term::class),
            ],

            'teacher_id' => [
                'nullable',
                'integer',
                'exists:teachers,id',
            ],

            'published_at' => [
                'sometimes',
                'nullable',
                'date',
            ],

            'days_present' => [
                'sometimes',
                'nullable',
                'integer',
                'min:0',
                'lte:days_total',
            ],

            'days_total' => [
                'sometimes',
                'nullable',
                'integer',
                'min:0',
            ],

            'conduct' => [
                'sometimes',
                'nullable',
                Rule::enum(ReportCardConduct::class),
            ],

            'teacher_remark' => [
                'sometimes',
                'nullable',
                'string',
                'max:2000',
            ],

            'head_remark' => [
                'sometimes',
                'nullable',
                'string',
                'max:2000',
            ],

            'subject_result_ids' => [
                'sometimes',
                'array',
            ],

            'subject_result_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:subject_results,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Please select a student.',

            'student_id.exists' => 'The selected student does not exist.',

            'school_class_id.required' => 'Please select a class.',

            'school_class_id.exists' => 'The selected class does not exist.',

            'academic_year_id.required' => 'Please select an academic year.',

            'academic_year_id.exists' => 'The selected academic year does not exist.',

            'term.required' => 'Please select an academic term.',

            'term.enum' => 'The selected academic term is invalid.',

            'teacher_id.exists' => 'The selected teacher does not exist.',

            'days_present.integer' => 'Days present must be a whole number.',

            'days_present.min' => 'Days present cannot be negative.',

            'days_present.lte' => 'Days present cannot exceed the total number of days.',

            'days_total.integer' => 'Total days must be a whole number.',

            'days_total.min' => 'Total days cannot be negative.',

            'conduct.enum' => 'The selected conduct rating is invalid.',

            'teacher_remark.max' => 'The teacher remark cannot exceed 2000 characters.',

            'head_remark.max' => 'The head remark cannot exceed 2000 characters.',

            'subject_result_ids.array' => 'Subject results must be submitted as a list.',

            'subject_result_ids.*.exists' => 'One or more selected subject results do not exist.',

            'subject_result_ids.*.distinct' => 'A subject result cannot be selected more than once.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $reportCard = $this->route('report_card') ?? $this->route('reportCard');
                $studentId = $this->input(
                    'student_id',
                    is_object($reportCard) ? $reportCard->student_id : null
                );
                $academicYearId = $this->input(
                    'academic_year_id',
                    is_object($reportCard) ? $reportCard->academic_year_id : null
                );
                $term = Term::tryFrom((string) $this->input(
                    'term',
                    is_object($reportCard) ? $reportCard->term?->value : null
                ));

                if (
                    $studentId !== null
                    && $academicYearId !== null
                    && $term !== null
                    && ReportCard::existsFor(
                        (int) $studentId,
                        (int) $academicYearId,
                        $term,
                        is_object($reportCard) ? (int) $reportCard->getKey() : null
                    )
                ) {
                    $validator->errors()->add(
                        'student_id',
                        'A report card already exists for this student, academic year, and term.'
                    );
                }
            },
        ];
    }
}
