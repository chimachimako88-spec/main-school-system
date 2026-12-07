<?php

namespace App\Models;

use App\Enums\ExpenseCategoryStatus;
use App\Enums\ExpenseStructurePeriod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpenseStructure extends Model
{
    protected $fillable = [
        'name',
        'expense_category_id',
        'period',
        'budget',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'period' => ExpenseStructurePeriod::class,
            'status' => ExpenseCategoryStatus::class,
            'budget' => 'decimal:2',
        ];
    }

    public function expenseCategory(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class);
    }
}
