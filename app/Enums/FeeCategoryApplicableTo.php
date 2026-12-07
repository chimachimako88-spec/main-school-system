<?php

namespace App\Enums;

enum FeeCategoryApplicableTo: string
{
    case AllStudents = 'all students';
    case PrimaryStudents = 'primary students';
    case JuniorSecondary = 'junior secondary';
    case SeniorSecondary = 'senior secondary';
    case TransportUsers = 'transport users';

    public function label(): string
    {
        return match ($this) {
            self::AllStudents => 'All Students',
            self::PrimaryStudents => 'Primary Students',
            self::JuniorSecondary => 'Junior Secondary',
            self::SeniorSecondary => 'Senior Secondary',
            self::TransportUsers => 'Transport Users',
        };
    }
}
