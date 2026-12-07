<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountantExpenseRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_accountant_expense_index_uses_the_accountant_view(): void
    {
        $accountant = User::create([
            'first_name' => 'Alex',
            'last_name' => 'Accountant',
            'email' => 'accountant@example.com',
            'password' => 'password',
            'role' => UserRole::Accountant,
            'status' => UserStatus::Active,
        ]);

        $this->actingAs($accountant)
            ->get(route('accountant.expenses.index'))
            ->assertOk()
            ->assertViewIs('accountant.expenses.index');
    }

    public function test_accountant_cannot_access_academic_or_administration_resources(): void
    {
        $accountant = User::create([
            'first_name' => 'Alex',
            'last_name' => 'Accountant',
            'email' => 'accountant@example.com',
            'password' => 'password',
            'role' => UserRole::Accountant,
            'status' => UserStatus::Active,
        ]);

        $this->actingAs($accountant)
            ->get('/accountant/students')
            ->assertNotFound();

        $this->get('/accountant/subjects')
            ->assertNotFound();

        $this->get('/accountant/report-cards')
            ->assertNotFound();
    }
}
