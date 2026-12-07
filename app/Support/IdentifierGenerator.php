<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

final class IdentifierGenerator
{
    public static function random(Model $model, string $column, string $prefix, int $digits): string
    {
        if ($digits < 1) {
            throw new InvalidArgumentException('Identifier digit count must be positive.');
        }

        $maximum = (10 ** $digits) - 1;

        do {
            $number = $prefix.str_pad(
                (string) random_int(0, $maximum),
                $digits,
                '0',
                STR_PAD_LEFT
            );
        } while ($model->newQuery()->where($column, $number)->exists());

        return $number;
    }
}
