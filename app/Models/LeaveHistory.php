<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LeaveStatus;
use App\Enums\LeaveType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'leave_id',
        'user_id',
        'performed_by',
        'action',
        'from_status',
        'to_status',
        'leave_type',
        'start_date',
        'end_date',
        'days',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => LeaveStatus::class,
            'to_status' => LeaveStatus::class,
            'leave_type' => LeaveType::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'days' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function leaveRequest(): BelongsTo
    {
        return $this->belongsTo(LeaveRequest::class, 'leave_id');
    }

    /** The staff member the leave is for. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Whoever made the change (null if their account was deleted). */
    public function performer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeNewestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('created_at')->orderByDesc('id');
    }

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeWithToStatus(Builder $query, LeaveStatus $status): Builder
    {
        return $query->where('to_status', $status);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    /** True for the first entry, when a request was submitted. */
    public function isInitial(): bool
    {
        return $this->from_status === null;
    }
}
