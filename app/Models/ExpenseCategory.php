<?php

namespace App\Models;

use App\Enums\ExpenseCategoryStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExpenseCategory extends Model
{
    protected $fillable = [
        'name',
        'status',
        'description',
    ];

    protected $attributes = [
        'status' => 'active',
    ];

    protected function casts(): array
    {
        return [
            'status' => ExpenseCategoryStatus::class,
        ];
    }

    public function expenseStructures(): HasMany
    {
        return $this->hasMany(ExpenseStructure::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
