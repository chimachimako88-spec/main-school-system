<?php

namespace App\Enums;

enum Audience: string
{
    case Everyone = 'everyone';
    case Students = 'students';
    case Teachers = 'teachers';
    case Parents = 'parents';
    case Staff = 'staff';

    public function label(): string
    {
        return match ($this) {
            self::Everyone => 'Everyone',
            self::Students => 'Students',
            self::Teachers => 'Teachers',
            self::Parents => 'Parents',
            self::Staff => 'Staff',
        };
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
