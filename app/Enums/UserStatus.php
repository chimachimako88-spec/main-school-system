<?php

namespace App\Enums;

enum UserStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Suspended = 'suspended';

    /**
     * Get a readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active Account',
            self::Inactive => 'Inactive Account',
            self::Suspended => 'Suspended Account',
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

    public function isActive(): bool
    {
        return $this === self::Active;
    }

    public function isInactive(): bool
    {
        return $this === self::Inactive;
    }

    public function isSuspended(): bool
    {
        return $this === self::Suspended;
    }
}
