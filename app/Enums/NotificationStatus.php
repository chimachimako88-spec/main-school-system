<?php

declare(strict_types=1);

namespace App\Enums;

enum NotificationStatus: string
{
    case Draft = 'draft';
    case Sent = 'sent';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Sent => 'Sent',
            self::Failed => 'Failed',
        };
    }

    public function isDraft(): bool
    {
        return $this === self::Draft;
    }

    public function isSent(): bool
    {
        return $this === self::Sent;
    }

    public function isFailed(): bool
    {
        return $this === self::Failed;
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
