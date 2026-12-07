<?php

declare(strict_types=1);

namespace App\Enums;

enum NotificationType: string
{
    case Announcement = 'announcement';
    case Academic = 'academic';
    case Attendance = 'attendance';
    case Payment = 'payment';
    case Invoice = 'invoice';
    case System = 'system';

    public function label(): string
    {
        return match ($this) {
            self::Announcement => 'Announcement',
            self::Academic => 'Academic',
            self::Attendance => 'Attendance',
            self::Payment => 'Payment',
            self::Invoice => 'Invoice',
            self::System => 'System',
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
