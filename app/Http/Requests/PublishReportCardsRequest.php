<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Term;
use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\SchoolClass;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PublishReportCardsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::Admin;
    }

    public function rules(): array
    {
        return [
            'scope' => ['required', Rule::in(['class', 'general'])],
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'term' => ['required', Rule::enum(Term::class)],
            'school_class_id' => [
                Rule::requiredIf($this->input('scope') === 'class'),
                Rule::prohibitedIf($this->input('scope') === 'general'),
                'nullable',
                'integer',
                'exists:school_classes,id',
            ],
            'published_at' => ['required', 'date', 'after_or_equal:today'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $activeYears = AcademicYear::active()
                    ->limit(2)
                    ->get(['id']);

                if ($activeYears->count() !== 1) {
                    $validator->errors()->add(
                        'academic_year_id',
                        'Publishing requires exactly one academic year to be active today.'
                    );

                    return;
                }

                $activeYearId = (int) $activeYears->first()->id;

                if ($this->integer('academic_year_id') !== $activeYearId) {
                    $validator->errors()->add(
                        'academic_year_id',
                        'Only the academic year active today can be used for publishing.'
                    );
                }

                if ($this->input('scope') !== 'class') {
                    return;
                }

                $schoolClass = SchoolClass::query()
                    ->find($this->integer('school_class_id'));

                if (
                    $schoolClass !== null
                    && (int) $schoolClass->academic_year_id !== $activeYearId
                ) {
                    $validator->errors()->add(
                        'school_class_id',
                        'The selected class does not belong to the academic year active today.'
                    );
                }
            },
        ];
    }
}
