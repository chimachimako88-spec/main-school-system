<?php

declare(strict_types=1);

namespace App\Enums;

enum LeaveType: string
{
    // Values match the leave_requests migration's enum column exactly.
    case Annual = 'Annual Leave';
    case Sick = 'Sick Leave';
    case Maternity = 'Maternity Leave';
    case Paternity = 'Paternity Leave';
    case Emergency = 'Emergency Leave';
    case Study = 'Study Leave';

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
