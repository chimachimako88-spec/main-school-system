<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SubjectLevel;
use App\Enums\SubjectStatus;
use App\Enums\SubjectType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'category',
        'level',
        'type',
        'pass_mark',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'level' => SubjectLevel::class,
            'type' => SubjectType::class,
            'status' => SubjectStatus::class,
            'pass_mark' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function exams(): BelongsToMany
    {
        return $this->belongsToMany(Exam::class, 'exam_subjects')
            ->withPivot(['id', 'exam_date', 'start_time', 'end_time', 'max_marks', 'pass_marks'])
            ->withTimestamps();
    }

    public function schoolClasses(): BelongsToMany
    {
        return $this->belongsToMany(
            SchoolClass::class,
            'school_class_subject',
            'subject_id',
            'school_class_id'
        );
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', SubjectStatus::Active);
    }

    public function scopeWithStatus(Builder $query, SubjectStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeOfLevel(Builder $query, SubjectLevel $level): Builder
    {
        return $query->where('level', $level);
    }

    public function scopeOfType(Builder $query, SubjectType $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeCompulsory(Builder $query): Builder
    {
        return $query->where('type', SubjectType::Compulsory);
    }

    public function scopeSelective(Builder $query): Builder
    {
        return $query->where('type', SubjectType::Selective);
    }

    public function scopeInCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if ($term === null || trim($term) === '') {
            return $query;
        }

        $like = '%'.trim($term).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('name', 'like', $like)
                ->orWhere('code', 'like', $like)
                ->orWhere('category', 'like', $like);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === SubjectStatus::Active;
    }

    public function isCompulsory(): bool
    {
        return $this->type === SubjectType::Compulsory;
    }
}
