<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FeeCategoryFrequency;
use App\Enums\FeeCategoryStatus;
use App\Enums\FeeType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class FeeCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'frequency',
        'applicable_to',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'type' => FeeType::class,
            'frequency' => FeeCategoryFrequency::class,
            'status' => FeeCategoryStatus::class,
        ];
    }

    protected static function booted(): void
    {
        // category_no is NOT NULL and unique, so insert with a throwaway value,
        // then derive the real number (FEE-001) from the auto-increment id.
        static::creating(function (FeeCategory $category) {
            $category->category_no = (string) Str::uuid();
        });

        static::created(function (FeeCategory $category) {
            $category->updateQuietly([
                'category_no' => sprintf('FEE-%03d', $category->id),
            ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', FeeCategoryStatus::Active);
    }

    public function scopeMandatory(Builder $query): Builder
    {
        return $query->where('type', FeeType::Mandatory);
    }

    public function scopeOptional(Builder $query): Builder
    {
        return $query->where('type', FeeType::Optional);
    }

    public function scopeWithFrequency(Builder $query, FeeFrequency $frequency): Builder
    {
        return $query->where('frequency', $frequency);
    }

    public function feeStructures(): HasMany
    {
        return $this->hasMany(FeeStructure::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === FeeCategoryStatus::Active;
    }

    public function isMandatory(): bool
    {
        return $this->type === FeeType::Mandatory;
    }
}
