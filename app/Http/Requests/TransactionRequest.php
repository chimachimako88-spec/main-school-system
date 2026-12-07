<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\TransactionMethod;
use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT')
            || $this->isMethod('PATCH');

        return [
            'student_id' => [
                'nullable',
                'integer',
                'exists:students,id',
            ],

            'invoice_id' => [
                'nullable',
                'integer',
                'exists:invoices,id',
            ],

            'payment_id' => [
                'nullable',
                'integer',
                'exists:payments,id',
            ],

            'description' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:255',
            ],

            'type' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(TransactionType::class),
            ],

            'amount' => [
                $isUpdate ? 'sometimes' : 'required',
                'numeric',
                'min:0.01',
                'max:999999999.99',
            ],

            'method' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(TransactionMethod::class),
            ],

            'transaction_date' => [
                $isUpdate ? 'sometimes' : 'required',
                'date',
            ],

            'status' => [
                $isUpdate ? 'sometimes' : 'required',
                Rule::enum(TransactionStatus::class),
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
            'student_id.exists' => 'The selected student does not exist.',

            'invoice_id.exists' => 'The selected invoice does not exist.',

            'payment_id.exists' => 'The selected payment does not exist.',

            'description.required' => 'Please enter the transaction description.',

            'type.required' => 'Please select a transaction type.',

            'type.enum' => 'The selected transaction type is invalid.',

            'amount.required' => 'Please enter the transaction amount.',

            'amount.numeric' => 'The transaction amount must be a number.',

            'amount.min' => 'The transaction amount must be greater than zero.',

            'method.required' => 'Please select a transaction method.',

            'method.enum' => 'The selected transaction method is invalid.',

            'transaction_date.required' => 'Please select the transaction date.',

            'transaction_date.date' => 'Please enter a valid transaction date.',

            'status.required' => 'Please select the transaction status.',

            'status.enum' => 'The selected transaction status is invalid.',
        ];
    }
}
