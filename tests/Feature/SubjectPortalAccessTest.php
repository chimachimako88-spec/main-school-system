<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectPortalAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_subjects_route_renders_admin_portal(): void
    {
        $admin = $this->createUser(UserRole::Admin);

        $this->actingAs($admin)
            ->get(route('admin.subjects.index'))
            ->assertOk()
            ->assertViewIs('admin.subjects.index')
            ->assertSee(route('admin.subjects.index'), false)
            ->assertDontSee(route('student.subjects.index'), false);
    }

    public function test_non_admin_cannot_open_admin_subjects_route(): void
    {
        $student = $this->createUser(UserRole::Student);

        $this->actingAs($student)
            ->get(route('admin.subjects.index'))
            ->assertForbidden();
    }

    private function createUser(UserRole $role): User
    {
        return User::create([
            'first_name' => 'Portal',
            'last_name' => 'User',
            'email' => "{$role->value}@example.com",
            'username' => "{$role->value}-user",
            'password' => 'Password123',
            'role' => $role,
            'status' => UserStatus::Active,
        ]);
    }
}
