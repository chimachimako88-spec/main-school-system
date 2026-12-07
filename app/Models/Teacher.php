<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\EmploymentType;
use App\Enums\Gender;
use App\Enums\TeacherEmploymentType;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'staff_id',
        'employment_number',
        'join_date',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'email',
        'photo',
        'phone_number',
        'country_of_origin',
        'alt_number',
        'address',
        'state',
        'city',
        'qualification',
        'specialization',
        'department',
        'position',
        'employment_type',
        'monthly_salary',
        'status',
        'note',
    ];

    /**
     * Hide sensitive salary information from JSON and array output.
     */
    protected $hidden = [
        'monthly_salary',
    ];

    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'employment_type' => EmploymentType::class,
            'status' => UserStatus::class,
            'join_date' => 'date',
            'date_of_birth' => 'date',
            'monthly_salary' => 'decimal:2',
            'user_id' => 'integer',
            'staff_id' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * User account belonging to this teacher.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Staff record associated with this teacher.
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Classes where this teacher is the designated class teacher.
     *
     * Uses school_classes.teacher_id.
     */
    public function classes(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'teacher_id');
    }

    /**
     * Alias for classes(), useful in assignment-related code.
     */
    public function assignedClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'teacher_id');
    }

    /**
     * Report cards supervised by this teacher.
     */
    public function reportCards(): HasMany
    {
        return $this->hasMany(ReportCard::class, 'teacher_id');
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
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Retrieve active teachers.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', UserStatus::Active->value);
    }

    /**
     * Filter teachers by status.
     */
    public function scopeWithStatus(
        Builder $query,
        UserStatus $status
    ): Builder {
        return $query->where('status', $status->value);
    }

    /**
     * Filter teachers by department.
     */
    public function scopeInDepartment(
        Builder $query,
        string $department
    ): Builder {
        return $query->where('department', $department);
    }

    /**
     * Filter teachers by employment type.
     */
    public function scopeOfEmploymentType(
        Builder $query,
        TeacherEmploymentType $type
    ): Builder {
        return $query->where(
            'employment_type',
            $type->value
        );
    }

    /**
     * Search teachers by name, employment number, email,
     * phone number, or department.
     */
    public function scopeSearch(
        Builder $query,
        ?string $term
    ): Builder {
        if ($term === null || trim($term) === '') {
            return $query;
        }

        $like = '%'.trim($term).'%';

        return $query->where(function (Builder $query) use ($like) {
            $query->where('first_name', 'like', $like)
                ->orWhere('last_name', 'like', $like)
                ->orWhere('employment_number', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('phone_number', 'like', $like)
                ->orWhere('department', 'like', $like);
        });
    }

    /**
     * Retrieve teachers who have at least one assigned class.
     */
    public function scopeWithAssignedClasses(Builder $query): Builder
    {
        return $query->whereHas('classes');
    }

    /**
     * Retrieve teachers who have no assigned classes.
     */
    public function scopeWithoutAssignedClasses(Builder $query): Builder
    {
        return $query->whereDoesntHave('classes');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === UserStatus::Active;
    }

    public function isSuspended(): bool
    {
        return $this->status === UserStatus::Suspended;
    }

    /**
     * Check whether this teacher has any assigned classes.
     */
    public function hasAssignedClasses(): bool
    {
        return $this->classes()->exists();
    }

    /**
     * Count classes assigned to this teacher.
     */
    public function assignedClassesCount(): int
    {
        return $this->classes()->count();
    }
}
