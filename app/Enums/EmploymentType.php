<?php

declare(strict_types=1);

namespace App\Enums;

enum EmploymentType: string
{
    // Values match the staffs migration's enum column exactly.
    case FullTime = 'full time';
    case PartTime = 'part time';
    case Contract = 'contract';
    case Temporary = 'temporary';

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
