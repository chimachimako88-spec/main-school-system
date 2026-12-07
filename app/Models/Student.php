<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Gender;
use App\Enums\StudentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'student_no',
        'admission_id',
        'student_enrollment_id',
        'photo',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'place_of_birth',
        'email',
        'phone_number',
        'country_of_origin',
        'username',
        'address',
        'city',
        'state',
        'academic_year_id',
        'school_class_id',
        'section',
        'status',
        'admission_date',
        'previous_school',
        'parent_guardian_id',
        'relation_with_guardian',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'status' => StudentStatus::class,
            'date_of_birth' => 'date',
            'admission_date' => 'date',
            'academic_year_id' => 'integer',
            'school_class_id' => 'integer',
            'student_enrollment_id' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(
            StudentEnrollment::class,
            'student_enrollment_id'
        );
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(
            StudentEnrollment::class,
            'admission_id',
            'admission_id'
        );
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function parentGuardian(): BelongsTo
    {
        return $this->belongsTo(ParentGuardian::class);
    }

    public function fees(): HasMany
    {
        return $this->hasMany(Fee::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function reportCards(): HasMany
    {
        return $this->hasMany(ReportCard::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    protected function fullName(): Attribute
    {
        return Attribute::get(
            fn (): string => trim(
                "{$this->first_name} {$this->last_name}"
            )
        );
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(
            fn (): ?string => filled($this->photo)
                ? url('storage/'.ltrim($this->photo, '/'))
                : null
        );
    }

    protected function age(): Attribute
    {
        return Attribute::get(
            fn (): ?int => $this->date_of_birth?->age
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', StudentStatus::Active);
    }

    public function scopeWithStatus(
        Builder $query,
        StudentStatus $status
    ): Builder {
        return $query->where('status', $status);
    }

    public function scopeInClass(
        Builder $query,
        int $schoolClassId
    ): Builder {
        return $query->where('school_class_id', $schoolClassId);
    }

    public function scopeInAcademicYear(
        Builder $query,
        int $academicYearId
    ): Builder {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function scopeSearch(
        Builder $query,
        ?string $term
    ): Builder {
        if ($term === null || trim($term) === '') {
            return $query;
        }

        $like = '%'.trim($term).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('first_name', 'like', $like)
                ->orWhere('last_name', 'like', $like)
                ->orWhere('student_no', 'like', $like)
                ->orWhere('username', 'like', $like)
                ->orWhere('email', 'like', $like);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === StudentStatus::Active;
    }

    public function isSuspended(): bool
    {
        return $this->status === StudentStatus::Suspended;
    }
}
