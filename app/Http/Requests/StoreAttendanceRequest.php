<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\AttendanceRecordStatus;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(
            UserRole::Admin,
            UserRole::Teacher,
            UserRole::Staff,
        ) ?? false;
    }

    public function rules(): array
    {
        $allowedStatuses = array_map(
            fn (AttendanceRecordStatus $status) => $status->value,
            AttendanceRecordStatus::cases()
        );

        return [
            'attendance_date' => [
                'required',
                'date',
                'before_or_equal:today',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($this->duplicateExists($value)) {
                        $fail(
                            'Attendance has already been taken for this class, subject and date.'
                        );
                    }
                },
            ],

            'academic_year_id' => [
                'required',
                'integer',
                Rule::exists('academic_years', 'id'),
            ],

            'school_class_id' => [
                'required',
                'integer',
                Rule::exists('school_classes', 'id'),
            ],

            'subject_id' => [
                'nullable',
                'integer',
                Rule::exists('subjects', 'id'),
            ],

            'records' => [
                'required',
                'array',
                'min:1',
            ],

            'records.*.student_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('students', 'id'),
            ],

            'records.*.status' => [
                'required',
                'string',
                Rule::in($allowedStatuses),
            ],

            'records.*.remarks' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'attendance_date' => 'attendance date',
            'academic_year_id' => 'academic year',
            'school_class_id' => 'class',
            'subject_id' => 'subject',
            'records' => 'student attendance records',
            'records.*.student_id' => 'student',
            'records.*.status' => 'attendance status',
            'records.*.remarks' => 'student remarks',
        ];
    }

    public function messages(): array
    {
        return [
            'attendance_date.before_or_equal' => 'Attendance cannot be taken for a future date.',

            'records.required' => 'Select a class with students before saving attendance.',

            'records.min' => 'At least one student attendance record is required.',

            'records.*.student_id.distinct' => 'A student appears more than once in the attendance list.',

            'records.*.status.required' => 'Please select an attendance status for every student.',

            'records.*.status.in' => 'Please select a valid attendance status.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('subject_id') === '') {
            $this->merge([
                'subject_id' => null,
            ]);
        }
    }

    private function duplicateExists(mixed $date): bool
    {
        $attendance = $this->route('attendance');

        $ignoreId = is_object($attendance)
            ? $attendance->getKey()
            : $attendance;

        return DB::table('attendances')
            ->whereDate('attendance_date', $date)
            ->where(
                'school_class_id',
                $this->input('school_class_id')
            )
            ->when(
                $this->filled('subject_id'),
                fn ($query) => $query->where(
                    'subject_id',
                    $this->input('subject_id')
                ),
                fn ($query) => $query->whereNull('subject_id')
            )
            ->when(
                $ignoreId,
                fn ($query) => $query->where('id', '!=', $ignoreId)
            )
            ->exists();
    }
}
