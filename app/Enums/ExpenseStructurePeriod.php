<?php

namespace App\Enums;

enum ExpenseStructurePeriod: string
{
    case Monthly = 'monthly';
    case Quarterly = 'quarterly';
    case Termly = 'termly';
    case Yearly = 'yearly';
    case OneTime = 'one_time';

    public function label(): string
    {
        return match ($this) {
            self::Monthly => 'Monthly',
            self::Quarterly => 'Quarterly',
            self::Termly => 'Termly',
            self::Yearly => 'Yearly',
            self::OneTime => 'One Time',
        };
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->value; // Use the value as the label
        }

        return $options;
    }

    public function isMonthly(): bool
    {
        return $this === self::Monthly;
    }

    public function isQuarterly(): bool
    {
        return $this === self::Quarterly;
    }

    public function isTermly(): bool
    {
        return $this === self::Termly;
    }

    public function isYearly(): bool
    {
        return $this === self::Yearly;
    }

    public function isOneTime(): bool
    {
        return $this === self::OneTime;
    }
}
