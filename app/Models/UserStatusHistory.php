<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserStatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'user_name',
        'changed_by',
        'from_status',
        'to_status',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => UserStatus::class,
            'to_status' => UserStatus::class,
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
