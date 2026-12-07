<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ExamStatus;
use App\Enums\Term;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Exam extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'academic_year_id',
        'term',
        'status',
        'start_date',
        'end_date',
        'instructions',
    ];

    protected function casts(): array
    {
        return [
            'term' => Term::class,
            'status' => ExamStatus::class,
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // exam_code is NOT NULL and unique, so insert with a throwaway value,
        // then derive the real reference (EXM-0001) from the auto-increment id.
        static::creating(function (Exam $exam) {
            $exam->exam_code = (string) Str::uuid();
        });

        static::created(function (Exam $exam) {
            $exam->updateQuietly([
                'exam_code' => sprintf('EXM-%04d', $exam->id),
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

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'exam_subjects')
            ->withPivot(['id', 'exam_date', 'start_time', 'end_time', 'max_marks', 'pass_marks'])
            ->withTimestamps();
    }

    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'exam_classes')
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('start_date', '>=', today())
            ->orderBy('start_date');
    }

    public function scopeWithStatus(Builder $query, ExamStatus $status): Builder
    {
        return $query->where('status', $status);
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

    public function isOngoing(): bool
    {
        return today()->betweenIncluded($this->start_date, $this->end_date);
    }

    public function isPast(): bool
    {
        return $this->end_date->isBefore(today());
    }
}
