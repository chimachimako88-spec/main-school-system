<?php

namespace App\Enums;

enum AnnouncementStatus: string
{
    case Draft = 'draft';
    case Pending = 'pending';
    case Rejected = 'rejected';
    case Scheduled = 'scheduled';
    case Published = 'published';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Pending => 'Pending',
            self::Rejected => 'Rejected',
            self::Scheduled => 'Scheduled',
            self::Published => 'Published',
            self::Expired => 'Expired',
        };
    }

    /**
     * Get all statuses as [value => label], handy for dropdowns.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    public function isDraft(): bool
    {
        return $this === self::Draft;
    }

    public function isPending(): bool
    {
        return $this === self::Pending;
    }

    public function isRejected(): bool
    {
        return $this === self::Rejected;
    }

    public function isScheduled(): bool
    {
        return $this === self::Scheduled;
    }

    public function isPublished(): bool
    {
        return $this === self::Published;
    }

    public function isExpired(): bool
    {
        return $this === self::Expired;
    }
}
