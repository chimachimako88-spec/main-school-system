<?php

declare(strict_types=1);

namespace App\Enums;

enum ReportCardConduct: string
{
    // Values match the report_cards migration's enum column exactly.
    case Excellent = 'Excellent';
    case Good = 'Good';
    case Fair = 'Fair';
    case NeedsImprovement = 'Needs improvement';

    public function label(): string
    {
        return match ($this) {
            self::Excellent => 'Excellent',
            self::Good => 'Good',
            self::Fair => 'Fair',
            self::NeedsImprovement => 'Needs Improvement',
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
