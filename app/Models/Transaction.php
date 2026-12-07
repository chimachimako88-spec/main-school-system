<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TransactionMethod;
use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'invoice_id',
        'payment_id',
        'description',
        'type',
        'amount',
        'method',
        'transaction_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => TransactionType::class,
            'method' => TransactionMethod::class,
            'status' => TransactionStatus::class,
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // transaction_id is NOT NULL and unique, so insert with a throwaway value,
        // then derive the real reference (TXN-2026-00125) from the auto-increment id.
        static::creating(function (Transaction $transaction) {
            $transaction->transaction_id = (string) Str::uuid();
        });

        static::created(function (Transaction $transaction) {
            $year = ($transaction->transaction_date ?? now())->format('Y');

            $transaction->updateQuietly([
                'transaction_id' => sprintf('TXN-%s-%05d', $year, $transaction->id),
            ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** Null for transactions not tied to a student. */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeWithStatus(Builder $query, TransactionStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    /** Only transactions that count as real money movement. */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', TransactionStatus::Completed);
    }

    public function scopeCredits(Builder $query): Builder
    {
        return $query->where('type', TransactionType::Credit);
    }

    public function scopeDebits(Builder $query): Builder
    {
        return $query->where('type', TransactionType::Debit);
    }

    public function scopeForStudent(Builder $query, int $studentId): Builder
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeBetweenDates(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('transaction_date', [$from, $to]);
    }

    public function scopeNewestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('transaction_date')->orderByDesc('id');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isCredit(): bool
    {
        return $this->type === TransactionType::Credit;
    }

    public function isDebit(): bool
    {
        return $this->type === TransactionType::Debit;
    }

    public function isCompleted(): bool
    {
        return $this->status === TransactionStatus::Completed;
    }

    /** Positive for credits, negative for debits, e.g. for running balances. */
    public function signedAmount(): string
    {
        return $this->isDebit()
            ? '-'.$this->amount
            : (string) $this->amount;
    }
}
