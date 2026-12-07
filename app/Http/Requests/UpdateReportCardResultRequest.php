<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReportCardResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && in_array($this->user()->role, ['admin', 'teacher'], true);
    }

    public function rules(): array
    {
        $record = $this->route('reportCardResult');

        $recordId = is_object($record)
            ? $record->getKey()
            : $record;

        $reportCardId = $this->input(
            'report_card_id',
            $record?->report_card_id
        );

        return [
            'report_card_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:report_cards,id',
            ],

            'subject_result_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:subject_results,id',
                Rule::unique('report_card_results', 'subject_result_id')
                    ->where(
                        fn ($query) => $query->where(
                            'report_card_id',
                            $reportCardId
                        )
                    )
                    ->ignore($recordId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'report_card_id.exists' => 'The selected report card does not exist.',

            'subject_result_id.exists' => 'The selected subject result does not exist.',

            'subject_result_id.unique' => 'This subject result is already linked to the selected report card.',
        ];
    }
}
