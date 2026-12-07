<?php

namespace App\Enums;

enum Term: string
{
    case FirstTerm = 'first_term';
    case SecondTerm = 'second_term';
    case ThirdTerm = 'third_term';

    public function label(): string
    {
        return match ($this) {
            self::FirstTerm => 'First Term',
            self::SecondTerm => 'Second Term',
            self::ThirdTerm => 'Third Term',
        };
    }

    public function isFirstTerm(): bool
    {
        return $this === self::FirstTerm;
    }

    public function isSecondTerm(): bool
    {
        return $this === self::SecondTerm;
    }

    public function isThirdTerm(): bool
    {
        return $this === self::ThirdTerm;
    }
}
