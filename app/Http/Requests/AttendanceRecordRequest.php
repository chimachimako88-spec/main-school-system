<?php

namespace App\Http\Requests;

use App\Enums\AttendanceRecordStatus;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates the per-student marks for one Attendance sheet.
 * Route example: POST/PUT /attendances/{attendance}/records
 *
 * Expected input:
 *   records[0][student_id] = 12
 *   records[0][status]     = (an AttendanceRecordStatus value)
 *   records[0][remarks]    = "Arrived late"   (optional)
 */
class AttendanceRecordRequest extends FormRequest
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
        return [
            'records' => ['required', 'array', 'min:1'],
            'records.*.student_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('students', 'id'),
            ],
            'records.*.status' => ['required', Rule::enum(AttendanceRecordStatus::class)],
            'records.*.remarks' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'records' => 'attendance records',
            'records.*.student_id' => 'student',
            'records.*.status' => 'attendance status',
            'records.*.remarks' => 'remarks',
        ];
    }

    public function messages(): array
    {
        return [
            'records.required' => 'Mark attendance for at least one student.',
            'records.min' => 'Mark attendance for at least one student.',
            'records.*.student_id.distinct' => 'A student appears more than once in the list.',
            'records.*.status.required' => 'Select a status for every student.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Trim remarks and turn empty strings into null
        $records = collect($this->input('records', []))
            ->map(function ($record) {
                if (is_array($record) && array_key_exists('remarks', $record)) {
                    $remarks = trim((string) $record['remarks']);
                    $record['remarks'] = $remarks === '' ? null : $remarks;
                }

                return $record;
            })
            ->all();

        $this->merge(['records' => $records]);
    }
}
