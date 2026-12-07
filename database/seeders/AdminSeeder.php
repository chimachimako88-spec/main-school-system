<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Creates the first admin account.
 *
 * Run:  php artisan db:seed --class=AdminSeeder
 * Safe to run again: the account is matched on its email, so it is updated, not duplicated.
 *
 * Set your own details in .env before running:
 *   ADMIN_EMAIL=you@yourschool.com
 *   ADMIN_PASSWORD=a-strong-password
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => (string) env('ADMIN_EMAIL', 'mainadmin@school.com')],
            [
                'first_name' => 'System',
                'last_name' => 'Admin',
                'username' => 'admin',
                'password' => Hash::make((string) env('ADMIN_PASSWORD', 'Password123')),
                'role' => UserRole::Admin,
                'status' => UserStatus::Active,
                'date_of_birth' => '1990-01-01', // Add this line with a valid date
                'gender' => 'male',
            ]
        );
    }
}
