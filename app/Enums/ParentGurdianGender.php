<?php

declare(strict_types=1);

namespace App\Enums;

enum Gender: string
{
    // Values match the migration's enum column exactly.
    case Male = 'Male';
    case Female = 'Female';

    public function label(): string
    {
        return $this->value;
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
