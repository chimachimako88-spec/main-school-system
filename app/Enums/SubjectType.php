<?php

declare(strict_types=1);

namespace App\Enums;

enum SubjectType: string
{
    // Values match the subjects migration's enum column exactly.
    case Compulsory = 'Compulsory';
    case Selective = 'Selective';

    public function label(): string
    {
        return $this->value;
    }

    public function isCompulsory(): bool
    {
        return $this === self::Compulsory;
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
