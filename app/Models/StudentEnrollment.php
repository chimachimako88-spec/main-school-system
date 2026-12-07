<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\StudentEnrollmentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StudentEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'enrollment_no',
        'admission_id',
        'user_id',
        'academic_year_id',
        'school_class_id',
        'section',
        'enrollment_date',
        'status',
        'previous_school',
        'parent_guardian_id',
        'notes',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'enrollment_date' => 'date',
            'academic_year_id' => 'integer',
            'school_class_id' => 'integer',
            'admission_id' => 'integer',
            'user_id' => 'integer',
            'parent_guardian_id' => 'integer',
            'status' => StudentEnrollmentStatus::class,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Admission associated with this enrollment.
     */
    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Academic year for this enrollment.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Class assigned to this enrollment.
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    /**
     * Parent or guardian associated with the enrollment.
     */
    public function parentGuardian(): BelongsTo
    {
        return $this->belongsTo(ParentGuardian::class);
    }

    /**
     * Student created from this enrollment.
     */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class, 'student_enrollment_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Filter enrollments by status.
     */
    public function scopeWithStatus(
        Builder $query,
        StudentEnrollmentStatus $status
    ): Builder {
        return $query->where('status', $status->value);
    }

    /**
     * Get active enrollments.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where(
            'status',
            StudentEnrollmentStatus::Active->value
        );
    }

    /**
     * Get pending enrollments.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where(
            'status',
            StudentEnrollmentStatus::Pending->value
        );
    }

    /**
     * Filter enrollments by academic year.
     */
    public function scopeInAcademicYear(
        Builder $query,
        int $academicYearId
    ): Builder {
        return $query->where('academic_year_id', $academicYearId);
    }

    /**
     * Filter enrollments by class.
     */
    public function scopeInClass(
        Builder $query,
        int $schoolClassId
    ): Builder {
        return $query->where('school_class_id', $schoolClassId);
    }

    /**
     * Get enrollments that have not yet been linked to a student.
     */
    public function scopeWithoutStudent(Builder $query): Builder
    {
        return $query->whereDoesntHave('student');
    }

    /**
     * Get enrollments that already have a linked student.
     */
    public function scopeWithStudent(Builder $query): Builder
    {
        return $query->whereHas('student');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether this enrollment is active.
     */
    public function isActive(): bool
    {
        return $this->status === StudentEnrollmentStatus::Active;
    }

    /**
     * Determine whether this enrollment is pending.
     */
    public function isPending(): bool
    {
        return $this->status === StudentEnrollmentStatus::Pending;
    }

    /**
     * Determine whether this enrollment is cancelled.
     */
    public function isCancelled(): bool
    {
        return $this->status === StudentEnrollmentStatus::Cancelled;
    }

    /**
     * Determine whether a student is linked to this enrollment.
     */
    public function hasStudent(): bool
    {
        return $this->student()->exists();
    }

    /**
     * Determine whether the enrollment has a class assigned.
     */
    public function hasClassAssigned(): bool
    {
        return $this->school_class_id !== null;
    }

    /**
     * Get the assigned class name, if available.
     */
    public function getAssignedClassNameAttribute(): ?string
    {
        return $this->schoolClass?->class_name;
    }
}
