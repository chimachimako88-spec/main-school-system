<?php

namespace App\Enums;

enum paymentMethod: string
{
    case Cash = 'cash';
    case BankTransfer = 'bank_transafer';
    case Card = 'card';
    case Cheque = 'cheque';
    case Paystack = 'paystack';

    public function label(): string
    {
        return match ($this) {
            self::Cash => 'Cash',
            self::BankTransfer => 'Bank Transfer',
            self::Card => 'Card',
            self::Cheque => 'Cheque',
            self::Paystack => 'Paystack',

        };
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    public function isCash(): bool
    {
        return $this === self::Cash;
    }

    public function isBankTransfer(): bool
    {
        return $this === self::BankTransfer;
    }

    public function isCard(): bool
    {
        return $this === self::Card;
    }

    public function isCheque(): bool
    {
        return $this === self::Cheque;
    }

    public function isPaystack(): bool
    {
        return $this === self::Paystack;
    }
}
