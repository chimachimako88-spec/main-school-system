<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assignment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'academic_year_id',
        'subject_id',
        'school_class_id',
        'teacher_id',
        'total_marks',
        'assigned_date',
        'due_date',
        'instructions',
        'attachment',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_marks' => 'integer',
            'assigned_date' => 'date',
            'due_date' => 'date',
        ];
    }

    /**
     * Get the academic year this assignment belongs to.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Get the subject this assignment belongs to.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the class this assignment was given to.
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    /**
     * Get the teacher who issued this assignment (may be null if removed).
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Scope a query to assignments for a given class.
     */
    public function scopeForClass(Builder $query, int $schoolClassId): Builder
    {
        return $query->where('school_class_id', $schoolClassId);
    }

    /**
     * Scope a query to assignments that are still open (due today or later).
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('due_date', '>=', today());
    }

    /**
     * Scope a query to assignments past their due date.
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->whereDate('due_date', '<', today());
    }

    /**
     * Determine if the assignment is past its due date.
     * An assignment is still open for the whole of its due day.
     */
    public function isOverdue(): bool
    {
        return $this->due_date->copy()->endOfDay()->isPast();
    }
}
