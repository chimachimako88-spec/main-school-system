<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Enums\Term;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Invoice extends Model
{
    use HasFactory;

    protected $attributes = [
        'status' => InvoiceStatus::Pending->value,
    ];

    // total_amount is derived (subtotal - discount), so it is not mass assignable.
    protected $fillable = [
        'student_id',
        'academic_year_id',
        'term',
        'invoice_date',
        'due_date',
        'subtotal',
        'discount',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'term' => Term::class,
            'status' => InvoiceStatus::class,
            'invoice_date' => 'date',
            'due_date' => 'date',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        // Keep total_amount consistent on every save, in whole kobo.
        static::saving(function (Invoice $invoice) {
            $subtotal = (int) round(((float) ($invoice->subtotal ?? 0)) * 100);
            $discount = (int) round(((float) ($invoice->discount ?? 0)) * 100);

            $invoice->total_amount = number_format(
                max(0, $subtotal - $discount) / 100,
                2,
                '.',
                ''
            );
        });

        // invoice_number is NOT NULL and unique, so insert with a throwaway value,
        // then derive the real number (INV-2026-00001) from the auto-increment id.
        static::creating(function (Invoice $invoice): void {
            // Temporary unique value required by the database.
            $invoice->invoice_number = (string) Str::uuid();
        });

        static::created(function (Invoice $invoice): void {
            $year = $invoice->invoice_date
                ? $invoice->invoice_date->format('Y')
                : now()->format('Y');

            $invoiceNumber = sprintf(
                'INV-%s-%05d',
                $year,
                $invoice->id
            );

            $invoice->forceFill([
                'invoice_number' => $invoiceNumber,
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

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function completedPayments(): HasMany
    {
        return $this->payments()->where('status', PaymentStatus::Completed);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeWithStatus(Builder $query, InvoiceStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    /** Invoices still waiting on money (not paid, not cancelled). */
    public function scopeOutstanding(Builder $query): Builder
    {
        return $query->whereIn('status', [
            InvoiceStatus::Pending,
            InvoiceStatus::PartiallyPaid,
            InvoiceStatus::Overdue,
        ]);
    }

    /** Outstanding invoices whose due date has passed. */
    public function scopePastDue(Builder $query): Builder
    {
        return $query->outstanding()->where('due_date', '<', today());
    }

    public function scopeForTerm(Builder $query, int $academicYearId, Term $term): Builder
    {
        return $query->where('academic_year_id', $academicYearId)
            ->where('term', $term);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isPaid(): bool
    {
        return $this->status === InvoiceStatus::Paid;
    }

    public function isCancelled(): bool
    {
        return $this->status === InvoiceStatus::Cancelled;
    }

    /** Computed from the due date, so it is always accurate without a scheduled job. */
    public function isOverdue(): bool
    {
        return $this->status->isOutstanding()
            && $this->due_date->isBefore(today());
    }

    /**
     * Recalculate the invoice status from completed payments only.
     */
    public function refreshPaymentStatus(): static
    {
        if (! $this->exists) {
            return $this;
        }

        $invoice = static::query()
            ->whereKey($this->getKey())
            ->lockForUpdate()
            ->firstOrFail();

        $paidMinorUnits = (int) round(
            (float) $invoice->completedPayments()->sum('amount') * 100
        );
        $totalMinorUnits = (int) round(
            (float) $invoice->total_amount * 100
        );

        $status = match (true) {
            $paidMinorUnits <= 0 => InvoiceStatus::Pending,
            $paidMinorUnits >= $totalMinorUnits => InvoiceStatus::Paid,
            default => InvoiceStatus::PartiallyPaid,
        };

        if ($invoice->status !== $status) {
            $invoice->forceFill(['status' => $status])->save();
        }

        return $invoice;
    }
}
