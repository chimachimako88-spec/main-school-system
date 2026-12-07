<?php

declare(strict_types=1);

namespace App\Enums;

enum NotificationRecipient: string
{
    case Students = 'students';
    case Parents = 'parents';
    case Teachers = 'teachers';
    case Staff = 'staff';
    case All = 'all';

    public function label(): string
    {
        return match ($this) {
            self::Students => 'Students',
            self::Parents => 'Parents',
            self::Teachers => 'Teachers',
            self::Staff => 'Staff',
            self::All => 'Everyone',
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
