<?php

namespace App\Enums;

enum EventCategory: string
{
    case Academic = 'academic';
    case Meeting = 'meeting';
    case Sports = 'sports';
    case Cultural = 'cultural';
    case Holiday = 'holiday';

    public function label(): string
    {
        return match ($this) {
            self::Academic => 'Academic',
            self::Meeting => 'Meeting',
            self::Sports => 'Sports',
            self::Cultural => 'Cultural',
            self::Holiday => 'Holiday',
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

    public function isAcademic(): bool
    {
        return $this === self::Academic;
    }

    public function isMeeting(): bool
    {
        return $this === self::Meeting;
    }

    public function isSports(): bool
    {
        return $this === self::Sports;
    }

    public function isCultural(): bool
    {
        return $this === self::Cultural;
    }

    public function isHoliday(): bool
    {
        return $this === self::Holiday;
    }
}
