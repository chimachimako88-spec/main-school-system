<?php

namespace App\Models;

use App\Enums\AdmissionStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Admission extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'admission_number',
        'academic_year_id',
        'admission_date',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'email',
        'phone_number',
        'country_of_origin',
        'place_of_birth',
        'state_of_origin',
        'address',
        'school_class_id',
        'section',
        'status',
        'relationship',
        'parent_name',
        'parent_phone',
        'parent_email',
        'previous_school',
        'note',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'admission_date' => 'date',
            'date_of_birth' => 'date',
            'phone_number' => 'encrypted',
            'status' => AdmissionStatus::class,
        ];
    }

    /**
     * Get the academic year of this admission.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Get the class the applicant is admitted into.
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function latestEnrollment(): HasOne
    {
        return $this->hasOne(StudentEnrollment::class)->latestOfMany();
    }

    /**
     * Get the applicant's full name.
     */
    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->first_name} {$this->last_name}"));
    }

    /**
     * Scope a query to pending admissions.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', AdmissionStatus::Pending);
    }

    /**
     * Scope a query to approved admissions.
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', AdmissionStatus::Approved);
    }

    /**
     * Scope a query to rejected admissions.
     */
    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', AdmissionStatus::Rejected);
    }
}
