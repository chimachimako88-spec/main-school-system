<?php

declare(strict_types=1);

namespace App\Enums;

enum TeacherEmploymentType: string
{
    // Values match the teachers migration's enum column exactly.
    // (EmploymentType, used by staff, also has 'Temporary'; this column does not.)
    case FullTime = 'full time';
    case PartTime = 'part time';
    case Contract = 'contract';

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
