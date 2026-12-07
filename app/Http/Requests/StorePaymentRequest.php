<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && in_array($this->user()->role, [UserRole::Admin, UserRole::Accountant], true);
    }

    public function rules(): array
    {
        return [
            'student_id' => [
                'required',
                'integer',
                'exists:students,id',
            ],

            'invoice_id' => [
                'nullable',
                'integer',
                Rule::exists('invoices', 'id'),
            ],

            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
                'max:9999999999.99',
            ],

            'payment_date' => [
                'required',
                'date',
            ],

            'payment_method' => [
                'required',
                Rule::enum(PaymentMethod::class),
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'status' => [
                'prohibited',
            ],

            'reference' => [
                'prohibited',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Please select a student.',
            'student_id.exists' => 'The selected student does not exist.',
            'invoice_id.exists' => 'The selected invoice does not exist.',
            'amount.required' => 'Please enter the payment amount.',
            'amount.numeric' => 'The amount must be numeric.',
            'amount.gt' => 'The amount must be greater than zero.',
            'amount.decimal' => 'The amount must have no more than two decimal places.',
            'payment_date.required' => 'Please select the payment date.',
            'payment_method.required' => 'Please select a payment method.',
            'payment_method.enum' => 'The selected payment method is invalid.',
            'status.prohibited' => 'Payment status is managed by the system.',
            'reference.prohibited' => 'Payment reference is generated automatically.',
        ];
    }
}
