<?php

declare(strict_types=1);

namespace App\Enums;

enum Department: string
{
    case Administration = 'administration';
    case Accounts = 'accounts';
    case HumanResources = 'human_resources';
    case Admissions = 'admissions';
    case Library = 'library';
    case Ict = 'ict';
    case Health = 'health';
    case Security = 'security';
    case Maintenance = 'maintenance';
    case Transport = 'transport';
    case Catering = 'catering';
    case Other = 'other';

    /**
     * Text shown to people in forms and tables.
     */
    public function label(): string
    {
        return match ($this) {
            self::Administration => 'Administration',
            self::Accounts => 'Accounts',
            self::HumanResources => 'Human Resources',
            self::Admissions => 'Admissions',
            self::Library => 'Library',
            self::Ict => 'ICT',
            self::Health => 'Health / Sick Bay',
            self::Security => 'Security',
            self::Maintenance => 'Maintenance',
            self::Transport => 'Transport',
            self::Catering => 'Catering',
            self::Other => 'Other',
        };
    }

    /**
     * Values for validation, e.g. Rule::in(StaffDepartment::values()).
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
