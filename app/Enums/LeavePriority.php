<?php

declare(strict_types=1);

namespace App\Enums;

enum LeavePriority: string
{
    // Values match the leave_requests migration's enum column exactly.
    case Low = 'Low';
    case Medium = 'Medium';
    case High = 'High';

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
