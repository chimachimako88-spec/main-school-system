<?php

declare(strict_types=1);

namespace App\Enums;

enum FeeType: string
{
    case Mandatory = 'mandatory';
    case Optional = 'optional';

    public function label(): string
    {
        return match ($this) {
            self::Mandatory => 'Mandatory',
            self::Optional => 'Optional',
        };
    }

    public function isMandatory(): bool
    {
        return $this === self::Mandatory;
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
