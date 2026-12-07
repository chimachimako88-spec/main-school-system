<?php

declare(strict_types=1);

namespace App\Enums;

enum SubjectStatus: string
{
    // Values match the subjects migration's enum column exactly.
    case Active = 'Active';
    case Inactive = 'Inactive';

    public function label(): string
    {
        return $this->value;
    }

    public function isActive(): bool
    {
        return $this === self::Active;
    }

    public function isInactive(): bool
    {
        return $this === self::Inactive;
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
