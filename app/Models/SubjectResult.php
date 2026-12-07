<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SubjectResultStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SubjectResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'exam_id',
        'ca_score',
        'exam_score',
        'grade',
        'grade_point',
        'remark',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'student_id' => 'integer',
            'subject_id' => 'integer',
            'exam_id' => 'integer',
            'ca_score' => 'integer',
            'exam_score' => 'integer',
            'total_score' => 'integer',
            'grade_point' => 'integer',
            'status' => SubjectResultStatus::class,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Model Booting
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        static::saving(function (SubjectResult $result): void {
            $caScore = (int) ($result->ca_score ?? 0);
            $examScore = (int) ($result->exam_score ?? 0);

            // Calculate total score.
            $result->total_score = $caScore + $examScore;

            $score = (int) $result->total_score;

            // Calculate grade.
            $result->grade = $result->calculateGrade($score);

            // Calculate grade point using an example 5-point scale.
            $result->grade_point = match (true) {
                $score >= 80 => 5,
                $score >= 70 => 4,
                $score >= 60 => 3,
                $score >= 50 => 2,
                $score >= 40 => 1,
                default => 0,
            };

            // Generate remark automatically.
            $result->remark = match (true) {
                $score >= 80 => 'Excellent',
                $score >= 70 => 'Very Good',
                $score >= 60 => 'Good',
                $score >= 50 => 'Credit',
                $score >= 40 => 'Pass',
                default => 'Fail',
            };
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function reportCards(): BelongsToMany
    {
        return $this->belongsToMany(
            ReportCard::class,
            'report_card_results',
            'subject_result_id',
            'report_card_id'
        )->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeWithStatus(
        Builder $query,
        SubjectResultStatus $status
    ): Builder {
        return $query->where('status', $status);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', SubjectResultStatus::Published);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', SubjectResultStatus::Draft);
    }

    public function scopeForStudent(
        Builder $query,
        int $studentId
    ): Builder {
        return $query->where('student_id', $studentId);
    }

    public function scopeForExam(
        Builder $query,
        int $examId
    ): Builder {
        return $query->where('exam_id', $examId);
    }

    public function scopeForSubject(
        Builder $query,
        int $subjectId
    ): Builder {
        return $query->where('subject_id', $subjectId);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    public function calculateGrade(?int $score = null): string
    {
        $score ??= (int) ($this->total_score ?? 0);

        return match (true) {
            $score >= 80 => 'A',
            $score >= 70 => 'B',
            $score >= 60 => 'C',
            $score >= 50 => 'D',
            $score >= 40 => 'E',
            default => 'F',
        };
    }

    public function isPublished(): bool
    {
        return $this->status === SubjectResultStatus::Published;
    }

    public function hasPassed(): bool
    {
        $passMark = $this->subject?->pass_mark;

        return $passMark !== null
            && (int) $this->total_score >= (int) $passMark;
    }
}
