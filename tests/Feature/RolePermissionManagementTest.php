<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolePermissionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_the_live_role_permission_overview(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'role-overview-admin@example.com');

        $this->actingAs($admin)
            ->get(route('admin.role-permissions.index'))
            ->assertOk()
            ->assertSeeText('Roles and permissions')
            ->assertSeeText('Administrator access is protected')
            ->assertSee(route('admin.role-permissions.edit', 'teacher'), false);
    }

    public function test_admin_can_grant_and_revoke_permissions_for_a_role(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'role-admin@example.com');
        $teacher = $this->createUser(UserRole::Teacher, 'role-teacher@example.com');

        $this->actingAs($admin)
            ->put(route('admin.role-permissions.update', 'teacher'), [
                'permissions' => ['results.view'],
            ])
            ->assertRedirect(route('admin.role-permissions.edit', 'teacher'));

        $this->assertTrue($teacher->fresh()->hasPermission('results.view'));
        $this->assertFalse($teacher->fresh()->hasPermission('assignments.manage'));

        $this->actingAs($admin)
            ->put(route('admin.role-permissions.update', 'teacher'), [])
            ->assertRedirect(route('admin.role-permissions.edit', 'teacher'));

        $this->assertFalse($teacher->fresh()->hasPermission('results.view'));
        $this->assertTrue($teacher->fresh()->hasPermission('dashboard.view'));
        $this->assertDatabaseMissing('role_permissions', [
            'role' => 'teacher',
            'permission' => 'results.view',
        ]);
        $this->assertDatabaseHas('role_permissions', [
            'role' => 'teacher',
            'permission' => 'dashboard.view',
        ]);
    }

    public function test_admin_role_permissions_are_protected_and_non_admins_cannot_manage_roles(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'protected-admin@example.com');
        $teacher = $this->createUser(UserRole::Teacher, 'protected-teacher@example.com');

        $this->actingAs($admin)
            ->get(route('admin.role-permissions.edit', 'admin'))
            ->assertNotFound();

        $this->actingAs($teacher)
            ->get(route('admin.role-permissions.index'))
            ->assertForbidden();
    }

    private function createUser(UserRole $role, string $email): User
    {
        return User::create([
            'first_name' => 'Permission',
            'last_name' => 'Test',
            'email' => $email,
            'username' => str_replace(['@', '.'], '-', $email),
            'password' => 'Password123',
            'role' => $role,
            'status' => UserStatus::Active,
        ]);
    }
}
