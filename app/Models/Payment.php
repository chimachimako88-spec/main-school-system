<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'paid_by_user_id',
        'invoice_id',
        'amount',
        'payment_date',
        'payment_method',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
            'paid_at' => 'datetime',
            'notification_sent_at' => 'datetime',
            'payment_method' => PaymentMethod::class,
            'status' => PaymentStatus::class,
        ];
    }

    protected static function booted(): void
    {
        // Assign a temporary unique reference before inserting.
        static::creating(function (Payment $payment): void {
            $payment->reference = (string) Str::uuid();
        });

        // Generate the final formatted payment reference.
        static::created(function (Payment $payment): void {

            // Get the invoice associated with this payment.
            $payment->loadMissing('invoice');

            $invoiceNumber = $payment->invoice?->invoice_number;

            // Extract the last four digits of the invoice number.
            $invoiceDigits = preg_replace('/\D/', '', (string) $invoiceNumber);

            $invoiceSuffix = str_pad(
                substr($invoiceDigits, -4),
                4,
                '0',
                STR_PAD_LEFT
            );

            // Use payment date for the date portion.
            $date = $payment->payment_date ?? now();

            // Use creation time for the time portion.
            $time = $payment->created_at ?? now();

            // Format date and time.
            $reference = sprintf(
                'PAY%s%s%s%s%s%sBJHS',
                $date->format('m'),
                $date->format('y'),
                $date->format('d'),
                $time->format('gi'),
                $invoiceSuffix,
                $payment->getKey()
            );

            // Save the final reference without triggering model events.
            $payment->forceFill([
                'reference' => $reference,
            ])->saveQuietly();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** Null when the payment was recorded without an invoice. */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by_user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeWithStatus(Builder $query, PaymentStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    /** Only payments that count as money received. */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', PaymentStatus::Completed);
    }

    public function scopeForStudent(Builder $query, int $studentId): Builder
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeForInvoice(Builder $query, int $invoiceId): Builder
    {
        return $query->where('invoice_id', $invoiceId);
    }

    public function scopeBetweenDates(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('payment_date', [$from, $to]);
    }

    public function scopeNewestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('payment_date')->orderByDesc('id');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isCompleted(): bool
    {
        return $this->status === PaymentStatus::Completed;
    }

    public function isPending(): bool
    {
        return $this->status === PaymentStatus::Pending;
    }

    public function hasInvoice(): bool
    {
        return $this->invoice_id !== null;
    }
}
