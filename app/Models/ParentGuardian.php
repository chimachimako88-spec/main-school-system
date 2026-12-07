<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Gender;
use App\Enums\ParentGuardianOccupation;
use App\Enums\ParentGuardianStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParentGuardian extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'photo',
        'email',
        'phone_number',
        'alternative_number',
        'occupation',
        'status',
        'address',
        'city',
        'state',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'date_of_birth' => 'date',
            'occupation' => ParentGuardianOccupation::class,
            'status' => ParentGuardianStatus::class,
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
        return Attribute::get(
            fn () => $this->photo
                ? url('storage/'.ltrim($this->photo, '/'))
                : null
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', ParentGuardianStatus::Active);
    }

    public function scopeWithStatus(Builder $query, ParentGuardianStatus $status): Builder
    {
        return $query->where('status', $status);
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
                ->orWhere('phone_number', 'like', $like);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === ParentGuardianStatus::Active;
    }
}
