<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'attendance_date',
        'academic_year_id',
        'school_class_id',
        'subject_id',
        'teacher_id',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
        ];
    }

    /**
     * Academic year associated with this attendance.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    /**
     * Class associated with this attendance.
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    /**
     * Subject associated with this attendance, if using subject_id.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    /**
     * Teacher who recorded the attendance.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    /**
     * Individual student attendance records.
     */
    public function records(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class, 'attendance_id');
    }

    /**
     * Alternative relationship name for existing code.
     */
    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class, 'attendance_id');
    }

    /**
     * Scope attendance to a particular class.
     */
    public function scopeForClass(
        Builder $query,
        int $schoolClassId
    ): Builder {
        return $query->where('school_class_id', $schoolClassId);
    }

    /**
     * Scope attendance to a particular date.
     */
    public function scopeOnDate(
        Builder $query,
        $date
    ): Builder {
        return $query->whereDate('attendance_date', $date);
    }

    /**
     * Scope attendance that is not linked to a subject ID.
     */
    public function scopeWholeDay(Builder $query): Builder
    {
        return $query->whereNull('subject_id');
    }
}
