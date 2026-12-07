<?php

declare(strict_types=1);

namespace App\Enums;

enum Currency: string
{
    case NGN = 'NGN';
    case USD = 'USD';
    case GBP = 'GBP';

    public function label(): string
    {
        return match ($this) {
            self::NGN => 'Nigerian Naira (₦)',
            self::USD => 'US Dollar ($)',
            self::GBP => 'British Pound (£)',
        };
    }

    public function symbol(): string
    {
        return match ($this) {
            self::NGN => '₦',
            self::USD => '$',
            self::GBP => '£',
        };
    }

    /**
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
