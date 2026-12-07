<?php

namespace App\Enums;

enum EventStatus: string
{
    case Draft = 'draft';
    case Upcoming = 'upcoming';
    case Ongoing = 'ongoing';
    case PostPoned = 'postponed';
    case Cancelled = 'cancelled';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Upcoming => 'Upcoming',
            self::Ongoing => 'Ongoing',
            self::PostPoned => 'Postponed',
            self::Cancelled => 'Cancelled',
            self::Completed => 'Completed',
        };
    }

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

    public function isUpcoming(): bool
    {
        return $this === self::Upcoming;
    }

    public function isOngoing(): bool
    {
        return $this === self::Ongoing;
    }

    public function isPostponed(): bool
    {
        return $this === self::PostPoned;
    }

    public function isCancelled(): bool
    {
        return $this === self::Cancelled;
    }
}
