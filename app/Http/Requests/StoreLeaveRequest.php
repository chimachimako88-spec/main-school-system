<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\LeavePriority;
use App\Enums\LeaveType;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(
            UserRole::Admin,
            UserRole::Accountant,
            UserRole::Staff,
            UserRole::Teacher,
        ) ?? false;
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'prohibited',
            ],

            'leave_type' => [
                'required',
                Rule::enum(LeaveType::class),
            ],

            'start_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],

            'priority' => [
                'required',
                Rule::enum(LeavePriority::class),
            ],

            'status' => [
                'prohibited',
            ],

            'reason' => [
                'required',
                'string',
                'max:2000',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'leave_type.required' => 'Please select a leave type.',
            'leave_type.enum' => 'The selected leave type is invalid.',

            'start_date.required' => 'Please select a start date.',
            'start_date.after_or_equal' => 'The start date cannot be in the past.',

            'end_date.required' => 'Please select an end date.',
            'end_date.after_or_equal' => 'The end date must be on or after the start date.',

            'priority.required' => 'Please select a leave priority.',
            'priority.enum' => 'The selected leave priority is invalid.',

            'status.prohibited' => 'Leave status is assigned by the system.',

            'reason.required' => 'Please provide a reason for your leave.',
            'reason.max' => 'The reason cannot exceed 2000 characters.',

            'notes.max' => 'The notes cannot exceed 2000 characters.',
        ];
    }
}
