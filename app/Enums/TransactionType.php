<?php

declare(strict_types=1);

namespace App\Enums;

enum TransactionType: string
{
    // Values match the transactions migration's enum column exactly.
    case Credit = 'Credit';
    case Debit = 'Debit';

    public function label(): string
    {
        return $this->value;
    }

    public function isCredit(): bool
    {
        return $this === self::Credit;
    }

    public function isDebit(): bool
    {
        return $this === self::Debit;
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
