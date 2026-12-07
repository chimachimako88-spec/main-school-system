<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'base_role',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'base_role' => UserRole::class,
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'custom_role_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
