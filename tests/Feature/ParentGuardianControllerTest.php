<?php

namespace Tests\Feature;

use App\Enums\Gender;
use App\Enums\ParentGuardianOccupation;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\ParentGuardian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParentGuardianControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_guardian_email_comes_from_linked_user_when_not_submitted(): void
    {
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => UserRole::Admin,
            'status' => UserStatus::Active,
        ]);

        $parent = User::create([
            'first_name' => 'Taylor',
            'last_name' => 'Parent',
            'email' => 'taylor@example.com',
            'date_of_birth' => '2000-01-02',
            'password' => 'password',
            'role' => UserRole::Parent,
            'status' => UserStatus::Active,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.parents.store'), [
                'user_id' => $parent->id,
                'first_name' => $parent->first_name,
                'last_name' => $parent->last_name,
                'gender' => Gender::cases()[0]->value,
                'phone_number' => '+1234567890',
                'occupation' => ParentGuardianOccupation::cases()[0]->value,
                'city' => 'Springfield',
                'state' => 'Illinois',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.parents.show', 1));

        $parentGuardian = ParentGuardian::query()
            ->where('user_id', $parent->id)
            ->firstOrFail();

        $this->assertSame($parent->email, $parentGuardian->email);
        $this->assertSame('2000-01-02', $parentGuardian->date_of_birth->toDateString());
    }
}
