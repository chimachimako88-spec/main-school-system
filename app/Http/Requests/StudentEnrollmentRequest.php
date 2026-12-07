<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\AdmissionStatus;
use App\Enums\UserRole;
use App\Models\Admission;
use App\Models\SchoolClass;
use App\Models\StudentEnrollment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StudentEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->user()->role === UserRole::Admin;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT')
            || $this->isMethod('PATCH');

        $enrollment = $this->route('student_enrollment')
            ?? $this->route('studentEnrollment');

        $enrollmentId = is_object($enrollment)
            ? $enrollment->getKey()
            : $enrollment;

        return [
            /*
            |--------------------------------------------------------------------------
            | Enrollment Information
            |--------------------------------------------------------------------------
            */

            'admission_id' => [
                ...($isUpdate ? ['sometimes', 'required'] : ['required']),
                'integer',
                'exists:admissions,id',
            ],

            /*
            |--------------------------------------------------------------------------
            | Academic Information
            |--------------------------------------------------------------------------
            */

            'academic_year_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:academic_years,id',
            ],

            'school_class_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:school_classes,id',
            ],

            'section' => [
                'nullable',
                'string',
                'max:50',
            ],

            'enrollment_date' => [
                $isUpdate ? 'sometimes' : 'required',
                'date',
            ],

            /*
            |--------------------------------------------------------------------------
            | Enrollment Status
            |--------------------------------------------------------------------------
            */

            'status' => [
                'prohibited',
            ],

            /*
            |--------------------------------------------------------------------------
            | Previous School
            |--------------------------------------------------------------------------
            */

            'previous_school' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | Parent / Guardian
            |--------------------------------------------------------------------------
            */

            'parent_guardian_id' => [
                'nullable',
                'integer',
                'exists:parent_guardians,id',
            ],

            'parent_name' => [
                $isUpdate ? 'prohibited' : 'nullable',
                'string',
                'max:150',
            ],

            'parent_phone' => [
                $isUpdate ? 'prohibited' : 'nullable',
                'string',
                'max:30',
            ],

            'parent_email' => [
                $isUpdate ? 'prohibited' : 'nullable',
                'email:rfc',
                'max:255',
            ],

            'relationship' => [
                $isUpdate ? 'prohibited' : 'nullable',
                'in:father,mother,guardian,other',
            ],

            /*
            |--------------------------------------------------------------------------
            | Additional Notes
            |--------------------------------------------------------------------------
            */

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    public function after(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $enrollment = $this->route('student_enrollment')
            ?? $this->route('studentEnrollment');
        $enrollmentId = is_object($enrollment)
            ? $enrollment->getKey()
            : $enrollment;

        return [
            function (Validator $validator) use ($isUpdate, $enrollmentId): void {
                $academicYearId = $this->input('academic_year_id');
                $schoolClassId = $this->input('school_class_id');

                if ($academicYearId && $schoolClassId) {
                    $schoolClass = SchoolClass::query()
                        ->find($schoolClassId);

                    if (
                        $schoolClass
                        && (int) $schoolClass->academic_year_id !== (int) $academicYearId
                    ) {
                        $validator->errors()->add(
                            'school_class_id',
                            'The selected class does not belong to the selected academic year.'
                        );
                    }
                }

                $admissionId = $this->input('admission_id');
                if (! $admissionId) {
                    return;
                }

                $admission = Admission::query()->find($admissionId);
                if (! $admission) {
                    return;
                }

                $enrollment = $isUpdate
                    ? StudentEnrollment::query()->find($enrollmentId)
                    : null;
                $isSameAdmission = $enrollment !== null
                    && (int) $enrollment->admission_id === (int) $admissionId;

                if (! $isSameAdmission && $admission->status !== AdmissionStatus::Pending) {
                    $validator->errors()->add(
                        'admission_id',
                        'Only pending admission applications can be enrolled.'
                    );
                }

                if (
                    ! $isSameAdmission
                    && $academicYearId
                    && (int) $admission->academic_year_id !== (int) $academicYearId
                ) {
                    $validator->errors()->add(
                        'academic_year_id',
                        'The academic year must match the selected admission application.'
                    );
                }

                if ($academicYearId) {
                    $duplicateEnrollment = StudentEnrollment::query()
                        ->where('admission_id', $admissionId)
                        ->where('academic_year_id', $academicYearId)
                        ->when(
                            $isUpdate && $enrollmentId,
                            fn ($query) => $query->where('id', '!=', $enrollmentId)
                        )
                        ->exists();

                    if ($duplicateEnrollment) {
                        $validator->errors()->add(
                            'admission_id',
                            'This applicant already has an enrollment for the selected academic year.'
                        );
                    }
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'admission_id.required' => 'Select a pending admission applicant.',
            'admission_id.exists' => 'The selected admission record does not exist.',

            'academic_year_id.required' => 'Please select an academic year.',

            'academic_year_id.exists' => 'The selected academic year does not exist.',

            'school_class_id.required' => 'Please select a school class.',

            'school_class_id.exists' => 'The selected school class does not exist.',

            'enrollment_date.required' => 'Please select the enrollment date.',

            'enrollment_date.date' => 'Please enter a valid enrollment date.',

            'parent_guardian_id.exists' => 'The selected parent or guardian does not exist.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('parent_email')) {
            $this->merge([
                'parent_email' => strtolower(trim($this->input('parent_email'))),
            ]);
        }

        if ($this->filled('relationship')) {
            $this->merge([
                'relationship' => strtolower(trim($this->input('relationship'))),
            ]);
        }
    }
}
