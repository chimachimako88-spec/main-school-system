<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Department;
use App\Enums\Gender;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Accountant extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'accountant_no',
        'first_name',
        'last_name',
        'gender',
        'photo',
        'date_of_birth',
        'country_of_origin',
        'email',
        'phone_number',
        'alt_number',
        'address',
        'city',
        'state',
        'department',
        'position',
        'qualification',
        'specialization',
        'status',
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
            'date_of_birth' => 'date',
            'phone_number' => 'encrypted',
            'alt_number' => 'encrypted',
            'gender' => Gender::class,
            'department' => Department::class,
            'status' => UserStatus::class,
        ];
    }

    /**
     * Get the user account associated with this accountant.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the accountant's full name.
     */
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn () => "{$this->first_name} {$this->last_name}",
        );
    }

    /**
     * Scope a query to only include active accountants.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', UserStatus::Active);
    }

    /**
     * Scope a query to a single department.
     */
    public function scopeInDepartment(Builder $query, Department $department): Builder
    {
        return $query->where('department', $department);
    }

    /**
     * Determine if the accountant is active.
     */
    public function isActive(): bool
    {
        return $this->status === UserStatus::Active;
    }
}
