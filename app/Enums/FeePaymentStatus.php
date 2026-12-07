<?php

declare(strict_types=1);

namespace App\Enums;

enum FeePaymentStatus: string
{
    case Pending = 'pending';
    case PartiallyPaid = 'partially_paid';
    case Paid = 'paid';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::PartiallyPaid => 'Partially Paid',
            self::Paid => 'Paid',
        };
    }

    public function isPending(): bool
    {
        return $this === self::Pending;
    }

    public function isPartiallyPaid(): bool
    {
        return $this === self::PartiallyPaid;
    }

    public function isPaid(): bool
    {
        return $this === self::Paid;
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
