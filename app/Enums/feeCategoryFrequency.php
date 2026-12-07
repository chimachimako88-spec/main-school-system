<?php

declare(strict_types=1);

namespace App\Enums;

enum FeeCategoryFrequency: string
{
    case OneTime = 'one_time';
    case Termly = 'termly';
    case Annually = 'annually';
    case Monthly = 'monthly';

    public function label(): string
    {
        return match ($this) {
            self::OneTime => 'One-time',
            self::Termly => 'Termly',
            self::Annually => 'Annually',
            self::Monthly => 'Monthly',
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
