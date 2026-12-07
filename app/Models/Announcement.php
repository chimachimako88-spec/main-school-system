<?php

namespace App\Models;

use App\Enums\AnnouncementStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'created_by',
        'title',
        'audience',
        'priority',
        'publish_date',
        'expiry_date',
        'message',
        'channels',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'publish_date' => 'date',
            'expiry_date' => 'date',
            'channels' => 'array',
            'status' => AnnouncementStatus::class,
        ];
    }

    /**
     * Get the user who created this announcement.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope a query to a given status.
     */
    public function scopeWithStatus(Builder $query, AnnouncementStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->withStatus(AnnouncementStatus::Draft);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->withStatus(AnnouncementStatus::Pending);
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->withStatus(AnnouncementStatus::Rejected);
    }

    public function scopeScheduled(Builder $query): Builder
    {
        return $query->withStatus(AnnouncementStatus::Scheduled);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->withStatus(AnnouncementStatus::Published);
    }

    /**
     * Scope a query to announcements for a given audience (plus "all").
     */
    public function scopeForAudience(Builder $query, string $audience): Builder
    {
        return $query->whereIn('audience', ['all', $audience]);
    }

    /**
     * Scope a query to announcements that should be visible right now:
     * published, already started, and not yet past their expiry date.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->published()
            ->where(function (Builder $query) {
                $query->whereNull('publish_date')
                    ->orWhereDate('publish_date', '<=', today());
            })
            ->where(function (Builder $query) {
                $query->whereNull('expiry_date')
                    ->orWhereDate('expiry_date', '>=', today());
            });
    }

    /**
     * Determine if the announcement is published.
     */
    public function isPublished(): bool
    {
        return $this->status?->isPublished() ?? false;
    }

    /**
     * Determine if the announcement has expired, either by status
     * or because its expiry date has passed.
     */
    public function isExpired(): bool
    {
        if ($this->status?->isExpired()) {
            return true;
        }

        return $this->expiry_date !== null
            && $this->expiry_date->endOfDay()->isPast();
    }

    /**
     * Determine if the announcement is visible right now.
     */
    public function isActive(): bool
    {
        return $this->isPublished()
            && ! $this->isExpired()
            && ($this->publish_date === null || $this->publish_date->startOfDay()->isPast());
    }
}
