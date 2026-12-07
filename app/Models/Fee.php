<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FeePaymentStatus;
use App\Enums\Term;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fee extends Model
{
    use HasFactory;

    // total_amount, balance and status are derived (see recalculate()),
    // so they are intentionally not mass assignable.
    protected $fillable = [
        'student_id',
        'school_class_id',
        'academic_year_id',
        'term',
        'subtotal',
        'discount',
        'amount_paid',
        'due_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'term' => Term::class,
            'status' => FeePaymentStatus::class,
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'balance' => 'decimal:2',
            'due_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // Keep total, balance and status consistent on every save.
        static::saving(function (Fee $fee) {
            $fee->recalculate();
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

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeWithStatus(Builder $query, FeePaymentStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->where('status', '!=', FeePaymentStatus::Paid);
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->unpaid()
            ->whereNotNull('due_date')
            ->where('due_date', '<', today());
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

    /**
     * Derive total_amount, balance and status from subtotal, discount
     * and amount_paid. Works in whole kobo to avoid float rounding errors.
     */
    public function recalculate(): static
    {
        $subtotal = $this->toMinorUnits($this->subtotal);
        $discount = $this->toMinorUnits($this->discount);
        $paid = $this->toMinorUnits($this->amount_paid);

        $total = max(0, $subtotal - $discount);
        $balance = max(0, $total - $paid);

        $this->total_amount = $this->fromMinorUnits($total);
        $this->balance = $this->fromMinorUnits($balance);

        $this->status = match (true) {
            $total > 0 && $balance === 0 => FeePaymentStatus::Paid,
            $paid > 0 => FeePaymentStatus::PartiallyPaid,
            default => FeePaymentStatus::Pending,
        };

        return $this;
    }

    public function isPaid(): bool
    {
        return $this->status === FeePaymentStatus::Paid;
    }

    public function isOverdue(): bool
    {
        return ! $this->isPaid()
            && $this->due_date !== null
            && $this->due_date->isBefore(today());
    }

    private function toMinorUnits(mixed $amount): int
    {
        return (int) round(((float) ($amount ?? 0)) * 100);
    }

    private function fromMinorUnits(int $amount): string
    {
        return number_format($amount / 100, 2, '.', '');
    }
}
