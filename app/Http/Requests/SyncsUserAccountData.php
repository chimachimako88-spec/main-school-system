<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\User;

trait SyncsUserAccountData
{
    protected function syncUserAccountData(): void
    {
        if (! $this->filled('user_id')) {
            return;
        }

        $user = User::query()->find($this->input('user_id'));

        if ($user === null) {
            return;
        }

        $gender = $user->gender;

        $identity = [
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'gender' => $gender instanceof \BackedEnum ? $gender->value : $gender,
            'date_of_birth' => $user->date_of_birth?->format('Y-m-d'),
            'email' => $user->email,
            'phone_number' => $user->phone_number,
        ];

        $this->merge(array_filter(
            $identity,
            static fn ($value) => $value !== null && $value !== ''
        ));
    }
}
