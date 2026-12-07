<?php

declare(strict_types=1);

namespace App\Enums;

enum MailDriver: string
{
    case Smtp = 'smtp';
    case Mail = 'mail';

    public function label(): string
    {
        return match ($this) {
            self::Smtp => 'SMTP',
            self::Mail => 'PHP Mail',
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
