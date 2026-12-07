<?php

declare(strict_types=1);

namespace App\Enums;

enum SubjectLevel: string
{
    // Values match the subjects migration's enum column exactly.
    case Elementary = 'Elementary';
    case JuniorHigh = 'Junior High';
    case SeniorHigh = 'Senior High';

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
