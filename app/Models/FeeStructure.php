<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FeeStructureStatus;
use App\Enums\Term;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class FeeStructure extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id',
        'term',
        'school_class_id',
        'fee_category_id',
        'amount',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'term' => Term::class,
            'amount' => 'decimal:2',
            'status' => FeeStructureStatus::class,
        ];
    }

    protected static function booted(): void
    {
        // structure_id is NOT NULL and unique, so insert with a throwaway value,
        // then derive the real reference (FS-001) from the auto-increment id.
        static::creating(function (FeeStructure $structure) {
            $structure->structure_id = (string) Str::uuid();
        });

        static::created(function (FeeStructure $structure) {
            $structure->updateQuietly([
                'structure_id' => sprintf('FS-%03d', $structure->id),
            ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function feeCategory(): BelongsTo
    {
        return $this->belongsTo(FeeCategory::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', FeeStructureStatus::Active);
    }

    public function scopeForTerm(Builder $query, int $academicYearId, Term $term): Builder
    {
        return $query->where('academic_year_id', $academicYearId)
            ->where('term', $term);
    }

    public function scopeForClass(Builder $query, int $schoolClassId): Builder
    {
        return $query->where('school_class_id', $schoolClassId);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === FeeStructureStatus::Active;
    }
}
