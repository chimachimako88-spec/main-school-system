<?php

declare(strict_types=1);

namespace App\Enums;

enum AcademicYearStatus: string
{
    case Upcoming = 'upcoming';
    case Active = 'active';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Upcoming => 'Upcoming Academic Year',
            self::Active => 'Active Academic Year',
            self::Closed => 'Closed Academic Year',
        };
    }

    public function isUpcoming(): bool
    {
        return $this === self::Upcoming;
    }

    public function isActive(): bool
    {
        return $this === self::Active;
    }

    public function isClosed(): bool
    {
        return $this === self::Closed;
    }

    /**
     * Options for selects/dropdowns: ['upcoming' => 'Upcoming Academic Year', ...]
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
}
