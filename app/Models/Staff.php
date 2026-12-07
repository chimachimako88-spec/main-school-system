<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\EmploymentType;
use App\Enums\Gender;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Staff extends Model
{
    use HasFactory;

    // "staff" is uncountable in Laravel's pluralizer, so the default table
    // name would be "staff". The migration uses "staffs", so say so explicitly.
    protected $table = 'staffs';

    protected $fillable = [
        'user_id',
        'staff_no',
        'photo',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'country_of_origin',
        'email',
        'phone_number',
        'alternative_number',
        'address',
        'city',
        'state',
        'qualification',
        'specialisition', // spelling matches the migration column
        'department',
        'position',
        'employment_type',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'employment_type' => EmploymentType::class,
            'status' => UserStatus::class,
            'date_of_birth' => 'date',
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

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /** "Ada Okafor" */
    protected function fullName(): Attribute
    {
        return Attribute::get(
            fn () => trim("{$this->first_name} {$this->last_name}")
        );
    }

    /** Public URL for the stored photo, or null when none was uploaded. */
    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => filled($this->photo)
                ? url('storage/'.ltrim($this->photo, '/'))
                : null,
        );
    }

    /** Age in whole years, or null when no date of birth is recorded. */
    protected function age(): Attribute
    {
        return Attribute::get(
            fn () => $this->date_of_birth?->age
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', UserStatus::Active);
    }

    public function scopeWithStatus(Builder $query, UserStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeInDepartment(Builder $query, string $department): Builder
    {
        return $query->where('department', $department);
    }

    public function scopeOfEmploymentType(Builder $query, EmploymentType $type): Builder
    {
        return $query->where('employment_type', $type);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if ($term === null || trim($term) === '') {
            return $query;
        }

        $like = '%'.trim($term).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('first_name', 'like', $like)
                ->orWhere('last_name', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('phone_number', 'like', $like)
                ->orWhere('position', 'like', $like)
                ->orWhere('department', 'like', $like);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === UserStatus::Active;
    }
}
