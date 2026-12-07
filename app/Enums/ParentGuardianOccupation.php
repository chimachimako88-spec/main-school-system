<?php

declare(strict_types=1);

namespace App\Enums;

enum ParentGuardianOccupation: string
{
    // Values match the parent_guardians migration's enum column exactly,
    // including its inconsistent casing ('Civil servant' vs 'SelfEmployed').
    case Employed = 'employed';
    case CivilServant = 'civil servant';
    case SelfEmployed = 'self employed';
    case Student = 'student';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Employed => 'Employed',
            self::CivilServant => 'Civil Servant',
            self::SelfEmployed => 'Self-employed',
            self::Student => 'Student',
            self::Other => 'Other',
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
