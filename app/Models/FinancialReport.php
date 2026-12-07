<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'report_type',
        'academic_year_id',
        'start_date',
        'end_date',
        'status',
        'currency',
        'total_income',
        'total_expenses',
        'outstanding_fees',
        'invoice_count',
        'net_balance',
        'summary',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'total_income' => 'decimal:2',
            'total_expenses' => 'decimal:2',
            'outstanding_fees' => 'decimal:2',
            'net_balance' => 'decimal:2',
            'invoice_count' => 'integer',
        ];
    }

    /**
     * Academic year covered by this report.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * User who created this report.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
