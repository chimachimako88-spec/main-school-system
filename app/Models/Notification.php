<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationPriority;
use App\Enums\NotificationRecipient;
use App\Enums\NotificationStatus;
use App\Enums\NotificationType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'school_notifications';

    protected $fillable = [
        'type',
        'priority',
        'title',
        'message',
        'recipient',
        'in_app',
        'email_delivery',
        'sms_delivery',
        'status',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => NotificationType::class,
            'priority' => NotificationPriority::class,
            'recipient' => NotificationRecipient::class,
            'status' => NotificationStatus::class,
            'in_app' => 'boolean',
            'email_delivery' => 'boolean',
            'sms_delivery' => 'boolean',
            'sent_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeWithStatus(Builder $query, NotificationStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', NotificationStatus::Draft);
    }

    public function scopeSent(Builder $query): Builder
    {
        return $query->where('status', NotificationStatus::Sent);
    }

    public function scopeOfType(Builder $query, NotificationType $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeUrgent(Builder $query): Builder
    {
        return $query->where('priority', NotificationPriority::Urgent);
    }

    /** Notifications meant for a group, including those sent to everyone. */
    public function scopeForRecipient(Builder $query, NotificationRecipient $recipient): Builder
    {
        return $query->whereIn('recipient', [$recipient, NotificationRecipient::All]);
    }

    public function scopeNewestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('sent_at')->orderByDesc('created_at');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isDraft(): bool
    {
        return $this->status === NotificationStatus::Draft;
    }

    public function isSent(): bool
    {
        return $this->status === NotificationStatus::Sent;
    }

    public function isUrgent(): bool
    {
        return $this->priority === NotificationPriority::Urgent;
    }

    /**
     * Delivery channels switched on for this notification,
     * e.g. ['in_app', 'email'].
     *
     * @return array<int, string>
     */
    public function channels(): array
    {
        return array_values(array_filter([
            $this->in_app ? 'in_app' : null,
            $this->email_delivery ? 'email' : null,
            $this->sms_delivery ? 'sms' : null,
        ]));
    }

    /** Only drafts that have at least one channel can be sent. */
    public function canBeSent(): bool
    {
        return $this->isDraft() && $this->channels() !== [];
    }

    public function markAsSent(): bool
    {
        return $this->update([
            'status' => NotificationStatus::Sent,
            'sent_at' => now(),
        ]);
    }

    public function markAsFailed(): bool
    {
        return $this->update(['status' => NotificationStatus::Failed]);
    }
}
