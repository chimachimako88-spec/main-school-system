<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && in_array($this->user()->role, ['admin', 'accountant'], true);
    }

    public function rules(): array
    {
        return [
            'student_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:students,id',
            ],

            'invoice_id' => [
                'sometimes',
                'nullable',
                'integer',
                Rule::exists('invoices', 'id'),
            ],

            'amount' => [
                'sometimes',
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
                'max:9999999999.99',
            ],

            'payment_date' => [
                'sometimes',
                'required',
                'date',
            ],

            'payment_method' => [
                'sometimes',
                'required',
                Rule::enum(PaymentMethod::class),
            ],

            'description' => [
                'sometimes',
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
            'student_id.exists' => 'The selected student does not exist.',
            'invoice_id.exists' => 'The selected invoice does not exist.',
            'amount.gt' => 'The amount must be greater than zero.',
            'amount.decimal' => 'The amount must have no more than two decimal places.',
            'payment_method.enum' => 'The selected payment method is invalid.',
            'status.prohibited' => 'Payment status is managed by the system.',
            'reference.prohibited' => 'Payment reference is generated automatically.',
        ];
    }
}
