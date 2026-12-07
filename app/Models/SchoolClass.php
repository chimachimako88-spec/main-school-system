<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SchoolClassStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    use HasFactory;

    public const CLASS_NAMES = [
        '12thGrade',
        '11thgrade',
        '10thgrade',
        '9thgrade',
        '8thgrade',
        '7thgrade',
    ];

    protected $fillable = [
        'class_name',
        'code',
        'level',
        'section',
        'room',
        'capacity',
        'description',
        'status',
        'academic_year_id',
        'teacher_id',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'academic_year_id' => 'integer',
            'teacher_id' => 'integer',
            'status' => SchoolClassStatus::class,
        ];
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

    /**
     * The teacher responsible for this class.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Student records whose current class_id matches this class.
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'school_class_id');
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(
            Subject::class,
            'school_class_subject',
            'school_class_id',
            'subject_id'
        );
    }

    /**
     * Enrollment records for this class.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(
            StudentEnrollment::class,
            'school_class_id'
        );
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function attendanceReports(): HasMany
    {
        return $this->hasMany(AttendanceReport::class);
    }

    public function feeStructures(): HasMany
    {
        return $this->hasMany(FeeStructure::class);
    }

    public function exams(): BelongsToMany
    {
        return $this->belongsToMany(Exam::class, 'exam_classes')
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', SchoolClassStatus::Active);
    }

    public function scopeInAcademicYear(
        Builder $query,
        int $academicYearId
    ): Builder {
        return $query->where('academic_year_id', $academicYearId);
    }
}
