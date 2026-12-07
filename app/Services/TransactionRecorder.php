<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\TransactionMethod;
use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use App\Models\Payment;
use App\Models\Transaction;
use BackedEnum;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Builds a Transaction from a Payment, so the payment is the single source
 * of truth for who paid, how much, how, when and with what result.
 */
class TransactionRecorder
{
    /**
     * Create (or refresh) the transaction that belongs to a payment.
     *
     * @param  array<string, mixed>  $extra  user input; only type/description/notes are used
     */
    public function recordForPayment(Payment $payment, array $extra = []): Transaction
    {
        $transaction = Transaction::firstOrNew(['payment_id' => $payment->id]);

        return $this->fillFromPayment($transaction, $payment, $extra);
    }

    /**
     * Copy the payment's details onto a transaction and save it.
     * Facts from the payment always win over anything typed in a form.
     *
     * @param  array<string, mixed>  $extra
     */
    public function fillFromPayment(Transaction $transaction, Payment $payment, array $extra = []): Transaction
    {
        $payment->loadMissing(['student', 'invoice']);

        $editable = array_filter(
            Arr::only($extra, ['type', 'description', 'notes']),
            fn ($value) => filled($value)
        );

        $attributes = array_merge(
            $this->defaults($payment),
            $editable,
            $this->facts($payment),
            // A transaction that already has an id keeps it.
            $transaction->exists && filled($transaction->transaction_id)
                ? ['transaction_id' => $transaction->transaction_id]
                : []
        );

        // Ignore anything the transactions table does not have.
        $attributes = Arr::only($attributes, Schema::getColumnListing($transaction->getTable()));

        $transaction->forceFill($attributes)->save();

        return $transaction;
    }

    /**
     * Plain values for the create form to auto-fill (enums become strings).
     *
     * @return array<string, mixed>
     */
    public function preview(Payment $payment): array
    {
        $payment->loadMissing(['student', 'invoice']);

        $data = array_merge($this->defaults($payment), $this->facts($payment));

        foreach ($data as $key => $value) {
            if ($value instanceof BackedEnum) {
                $data[$key] = $value->value;
            } elseif ($value instanceof Carbon) {
                $data[$key] = $value->toDateString();
            }
        }

        $data['student_name'] = $payment->student
            ? trim($payment->student->first_name.' '.$payment->student->last_name)
            : null;

        return $data;
    }

    /**
     * Values that come straight from the payment.
     *
     * @return array<string, mixed>
     */
    private function facts(Payment $payment): array
    {
        $date = $payment->paid_at ?? $payment->payment_date ?? now();

        return [
            'payment_id' => $payment->id,
            'student_id' => $payment->student_id,
            'invoice_id' => $payment->invoice_id,
            'amount' => $payment->amount,
            'transaction_id' => filled($payment->reference)
                ? $payment->reference
                : 'TXN-'.Str::upper(Str::random(12)),
            'method' => $this->matchEnum(
                TransactionMethod::class,
                array_merge([$this->value($payment->payment_method)], $this->methodSynonyms($payment))
            ),
            'status' => $this->matchEnum(
                TransactionStatus::class,
                array_merge([$this->value($payment->status)], $this->statusSynonyms($payment))
            ),
            'transaction_date' => Carbon::parse($date),
        ];
    }

    /**
     * Sensible starting values the user may still change.
     *
     * @return array<string, mixed>
     */
    private function defaults(Payment $payment): array
    {
        return [
            'type' => $this->matchEnum(
                TransactionType::class,
                ['payment', 'fee_payment', 'fees', 'income', 'credit']
            ),
            'description' => $payment->description
                ?: 'Payment for invoice #'.($payment->invoice->invoice_number ?? $payment->invoice_id ?? 'N/A'),
        ];
    }

    /**
     * First enum case whose value is in the candidate list, or null.
     *
     * @param  class-string<BackedEnum>  $enum
     * @param  array<int, string|null>  $candidates
     */
    private function matchEnum(string $enum, array $candidates): ?BackedEnum
    {
        foreach ($candidates as $candidate) {
            if ($candidate === null || $candidate === '') {
                continue;
            }

            $case = $enum::tryFrom($candidate);

            if ($case !== null) {
                return $case;
            }
        }

        return null;
    }

    /** @return array<int, string> */
    private function statusSynonyms(Payment $payment): array
    {
        return match ($this->value($payment->status)) {
            'completed' => ['completed', 'success', 'successful', 'paid'],
            'failed' => ['failed', 'unsuccessful'],
            'pending' => ['pending', 'processing'],
            default => [],
        };
    }

    /** @return array<int, string> */
    private function methodSynonyms(Payment $payment): array
    {
        return match ($this->value($payment->payment_method)) {
            'paystack' => ['paystack', 'online', 'card'],
            default => [],
        };
    }

    private function value(mixed $attribute): ?string
    {
        return $attribute instanceof BackedEnum ? (string) $attribute->value : ($attribute === null ? null : (string) $attribute);
    }
}
