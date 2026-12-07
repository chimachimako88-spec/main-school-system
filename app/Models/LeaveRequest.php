<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LeavePriority;
use App\Enums\LeaveStatus;
use App\Enums\LeaveType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $table = 'leaves';

    // days is derived from start_date and end_date, so it is not mass assignable.
    protected $fillable = [
        'user_id',
        'leave_type',
        'start_date',
        'end_date',
        'priority',
        'status',
        'reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'leave_type' => LeaveType::class,
            'priority' => LeavePriority::class,
            'status' => LeaveStatus::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'days' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Calendar days, inclusive of both the start and end date.
        static::saving(function (LeaveRequest $leave) {
            if ($leave->start_date && $leave->end_date) {
                $leave->days = (int) abs(
                    $leave->start_date->copy()->startOfDay()
                        ->diffInDays($leave->end_date->copy()->startOfDay())
                ) + 1;
            }
        });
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

    public function histories(): HasMany
    {
        return $this->hasMany(LeaveHistory::class, 'leave_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeWithStatus(Builder $query, LeaveStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', LeaveStatus::Pending);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', LeaveStatus::Approved);
    }

    public function scopeOfType(Builder $query, LeaveType $type): Builder
    {
        return $query->where('leave_type', $type);
    }

    /** Approved leave that includes today. */
    public function scopeOngoing(Builder $query): Builder
    {
        return $query->approved()
            ->where('start_date', '<=', today())
            ->where('end_date', '>=', today());
    }

    /** Requests whose dates overlap the given range (inclusive). */
    public function scopeOverlapping(Builder $query, string $from, string $to): Builder
    {
        return $query->where('start_date', '<=', $to)
            ->where('end_date', '>=', $from);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isPending(): bool
    {
        return $this->status === LeaveStatus::Pending;
    }

    public function isApproved(): bool
    {
        return $this->status === LeaveStatus::Approved;
    }

    /** Only pending requests, or approved ones that have not started, can be cancelled. */
    public function canBeCancelled(): bool
    {
        return $this->isPending()
            || ($this->isApproved() && $this->start_date->isAfter(today()));
    }
}
