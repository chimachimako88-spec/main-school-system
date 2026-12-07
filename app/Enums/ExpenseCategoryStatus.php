<?php

namespace App\Enums;

enum ExpenseCategoryStatus: string
{
    case Active = 'active';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Expired => 'Expired',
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

    public function isActive(): bool
    {
        return $this === self::Active;
    }

    public function isExpired(): bool
    {
        return $this === self::Expired;
    }
}
