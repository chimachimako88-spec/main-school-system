<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class UsernameGenerator
{
    public static function forName(string $firstName, string $lastName): string
    {
        $base = self::baseName($firstName, $lastName);
        $firstSuffix = random_int(10, 99);

        for ($attempt = 0; $attempt < 90; $attempt++) {
            $suffix = 10 + (($firstSuffix - 10 + $attempt) % 90);
            $username = $base.sprintf('%02d', $suffix);

            if (
                ! User::query()->where('username', $username)->exists()
                && ! Student::query()->where('username', $username)->exists()
            ) {
                return $username;
            }
        }

        throw ValidationException::withMessages([
            'first_name' => 'A unique username could not be generated for this name. Please contact an administrator.',
        ]);
    }

    public static function matchesName(
        string $username,
        string $firstName,
        string $lastName,
    ): bool {
        return preg_match(
            '/^'.preg_quote(self::baseName($firstName, $lastName), '/').'\d{2}$/',
            $username,
        ) === 1;
    }

    private static function baseName(string $firstName, string $lastName): string
    {
        $name = Str::slug($firstName.' '.$lastName, '');

        return Str::substr($name !== '' ? $name : 'user', 0, 48);
    }
}
