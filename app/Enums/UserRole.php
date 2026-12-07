<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Accountant = 'accountant';
    case Staff = 'staff';
    case Teacher = 'teacher';
    case Parent = 'parent';
    case Student = 'student';

    /**
     * Get a readable label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Accountant => 'Accountant',
            self::Staff => 'Staff',
            self::Teacher => 'Teacher',
            self::Parent => 'Parent',
            self::Student => 'Student',
        };
    }

    /**
     * Get all roles as [value => label], handy for dropdowns.
     *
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

    /**
     * Determine if this is a management role.
     */
    public function isManagement(): bool
    {
        return in_array($this, [
            self::Admin,
            self::Accountant,
        ], true);
    }

    /**
     * Determine if this role belongs to an employee of the school.
     */
    public function isEmployee(): bool
    {
        return in_array($this, [
            self::Admin,
            self::Accountant,
            self::Staff,
            self::Teacher,
        ], true);
    }
}
