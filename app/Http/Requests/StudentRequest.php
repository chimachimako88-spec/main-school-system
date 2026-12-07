<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Gender;
use App\Enums\StudentStatus;
use App\Enums\UserRole;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StudentRequest extends FormRequest
{
    use SyncsUserAccountData;

    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->user()->role === UserRole::Admin;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT')
            || $this->isMethod('PATCH');

        $student = $this->route('student');

        $studentId = $student instanceof Student
            ? $student->getKey()
            : $student;

        return [
            /*
            |--------------------------------------------------------------------------
            | User Account
            |--------------------------------------------------------------------------
            */

            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', UserRole::Student->value),
                Rule::unique('students', 'user_id')
                    ->ignore($studentId),
            ],

            /*
            |--------------------------------------------------------------------------
            | Student Identification
            |--------------------------------------------------------------------------
            */

            'admission_id' => [
                'nullable',
                'integer',
                'exists:admissions,id',
            ],

            'student_enrollment_id' => [
                'nullable',
                'integer',
                'exists:student_enrollments,id',
            ],

            /*
            |--------------------------------------------------------------------------
            | Personal Information
            |--------------------------------------------------------------------------
            */

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'first_name' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],

            'last_name' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],

            'gender' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(Gender::class),
            ],

            'date_of_birth' => [
                'nullable',
                'date',
                'before:today',
            ],

            'place_of_birth' => [
                'nullable',
                'string',
                'max:150',
            ],

            'country_of_origin' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Contact Information
            |--------------------------------------------------------------------------
            */

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('students', 'email')
                    ->ignore($studentId),
            ],

            'phone_number' => [
                'nullable',
                'string',
                'max:30',
            ],

            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'city' => [
                'nullable',
                'string',
                'max:100',
            ],

            'state' => [
                'nullable',
                'string',
                'max:100',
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

            'status' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(StudentStatus::class),
            ],

            'admission_date' => [
                'nullable',
                'date',
            ],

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

            'relation_with_guardian' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Additional Notes
            |--------------------------------------------------------------------------
            */

            'note' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    /**
     * Validate that the selected class, academic year and enrollment agree.
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $student = $this->route('student');

                $student = $student instanceof Student
                    ? $student
                    : null;

                $enrollmentId = $this->input('student_enrollment_id');

                $classId = $this->input(
                    'school_class_id',
                    $student?->school_class_id
                );

                $academicYearId = $this->input(
                    'academic_year_id',
                    $student?->academic_year_id
                );

                /*
                |--------------------------------------------------------------------------
                | Validate class and academic year
                |--------------------------------------------------------------------------
                */

                $schoolClass = null;

                if ($classId !== null && $classId !== '') {
                    $schoolClass = SchoolClass::find($classId);

                    if (
                        $schoolClass
                        && $academicYearId !== null
                        && $academicYearId !== ''
                        && (int) $schoolClass->academic_year_id
                            !== (int) $academicYearId
                    ) {
                        $validator->errors()->add(
                            'school_class_id',
                            'The selected class does not belong to the selected academic year.'
                        );
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Validate enrollment consistency
                |--------------------------------------------------------------------------
                */

                if ($enrollmentId === null || $enrollmentId === '') {
                    return;
                }

                $enrollment = StudentEnrollment::find($enrollmentId);

                if (! $enrollment) {
                    return;
                }

                $userId = $this->input('user_id');

                if (
                    $enrollment->user_id !== null
                    && (int) $enrollment->user_id !== (int) $userId
                ) {
                    $validator->errors()->add(
                        'user_id',
                        'The selected enrollment is linked to a different student account.'
                    );
                }

                $admissionId = $this->input('admission_id');

                if (
                    $admissionId !== null
                    && $admissionId !== ''
                    && $enrollment->admission_id !== null
                    && (int) $enrollment->admission_id !== (int) $admissionId
                ) {
                    $validator->errors()->add(
                        'student_enrollment_id',
                        'The selected enrollment belongs to a different admission.'
                    );
                }

                if (
                    $classId !== null
                    && $classId !== ''
                    && (int) $enrollment->school_class_id
                        !== (int) $classId
                ) {
                    $validator->errors()->add(
                        'student_enrollment_id',
                        'The selected enrollment belongs to a different class.'
                    );
                }

                if (
                    $academicYearId !== null
                    && $academicYearId !== ''
                    && (int) $enrollment->academic_year_id
                        !== (int) $academicYearId
                ) {
                    $validator->errors()->add(
                        'student_enrollment_id',
                        'The selected enrollment belongs to a different academic year.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.exists' => 'The selected user account does not exist.',

            'user_id.unique' => 'This user account is already linked to another student.',

            'admission_id.exists' => 'The selected admission record does not exist.',

            'student_enrollment_id.exists' => 'The selected student enrollment does not exist.',

            'photo.image' => 'The uploaded photo must be a valid image.',

            'photo.mimes' => 'The photo must be JPG, JPEG, PNG, or WEBP.',

            'photo.max' => 'The photo cannot exceed 2 MB.',

            'first_name.required' => 'Please enter the student first name.',

            'last_name.required' => 'Please enter the student last name.',

            'gender.required' => 'Please select the student gender.',

            'gender.enum' => 'Please select a valid gender.',

            'date_of_birth.before' => 'The date of birth must be before today.',

            'email.email' => 'Please enter a valid email address.',

            'email.unique' => 'This email address already exists for another student.',

            'academic_year_id.required' => 'Please select an academic year.',

            'academic_year_id.exists' => 'The selected academic year does not exist.',

            'school_class_id.required' => 'Please select a school class.',

            'school_class_id.exists' => 'The selected school class does not exist.',

            'status.required' => 'Please select the student status.',

            'status.enum' => 'Please select a valid student status.',

            'parent_guardian_id.exists' => 'The selected parent or guardian does not exist.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->syncUserAccountData();
    }
}
