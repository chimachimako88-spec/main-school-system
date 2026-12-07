<?php

declare(strict_types=1);

namespace App\Enums;

enum TransactionMethod: string
{
    // Values match the transactions migration's enum column exactly.
    case Cash = 'Cash';
    case BankTransfer = 'Bank Transfer';
    case Card = 'Card';
    case Paystack = 'Paystack';

    public function label(): string
    {
        return $this->value;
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
