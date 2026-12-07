<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomRoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_usernames_are_generated_from_the_users_name(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'username-generator-admin@example.com');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'first_name' => 'Jane',
                'last_name' => 'Doe',
                'gender' => 'female',
                'date_of_birth' => '1998-06-15',
                'email' => 'jane.doe@example.com',
                'password' => 'Password123',
                'password_confirmation' => 'Password123',
                'role' => UserRole::Teacher->value,
                'status' => UserStatus::Active->value,
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'jane.doe@example.com')->firstOrFail();

        $this->assertMatchesRegularExpression('/^janedoe\d{2}$/', $user->username);
        $this->assertSame('1998-06-15', $user->date_of_birth?->format('Y-m-d'));
    }

    public function test_admin_can_create_a_custom_role_and_assign_it_to_a_matching_portal_user(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'custom-role-admin@example.com');

        $this->actingAs($admin)
            ->post(route('admin.roles.store'), [
                'name' => 'Senior Teacher',
                'description' => 'A teacher with selected additional access.',
                'base_role' => UserRole::Teacher->value,
            ])
            ->assertRedirect(route('admin.role-permissions.edit', 'senior-teacher'));

        $role = Role::query()->where('slug', 'senior-teacher')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.role-permissions.update', $role->slug), [
                'permissions' => ['results.view'],
            ])
            ->assertRedirect(route('admin.role-permissions.edit', $role->slug));

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'first_name' => 'Custom',
                'last_name' => 'Teacher',
                'gender' => 'female',
                'email' => 'custom-teacher@example.com',
                'username' => 'custom-teacher',
                'password' => 'Password123',
                'password_confirmation' => 'Password123',
                'role' => UserRole::Teacher->value,
                'custom_role_id' => $role->id,
                'status' => UserStatus::Active->value,
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'custom-teacher@example.com')->firstOrFail();

        $this->assertSame(UserRole::Teacher, $user->role);
        $this->assertSame($role->id, $user->custom_role_id);
        $this->assertSame('Senior Teacher', $user->role_label);
        $this->assertTrue($user->hasPermission('results.view'));
        $this->assertFalse($user->hasPermission('assignments.manage'));

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'username' => $user->username,
                'custom_role_id' => null,
            ])
            ->assertRedirect(route('admin.users.show', $user));

        $user->refresh();
        $this->assertNull($user->custom_role_id);
        $this->assertTrue($user->hasPermission('assignments.manage'));
    }

    public function test_custom_role_permissions_cannot_exceed_its_base_portal_scope(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'custom-role-scope-admin@example.com');
        $role = Role::query()->create([
            'slug' => 'class-observer',
            'name' => 'Class Observer',
            'base_role' => UserRole::Teacher,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.role-permissions.update', $role->slug), [
                'permissions' => ['finance.manage'],
            ])
            ->assertSessionHasErrors('permissions.0');

        $this->assertDatabaseMissing('role_permissions', [
            'role' => $role->slug,
            'permission' => 'finance.manage',
        ]);
    }

    public function test_custom_roles_cannot_use_admin_scope_or_a_system_role_identifier(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'custom-role-protection-admin@example.com');

        $this->actingAs($admin)
            ->post(route('admin.roles.store'), [
                'name' => 'Protected Administrator Profile',
                'base_role' => UserRole::Admin->value,
            ])
            ->assertSessionHasErrors('base_role');

        $this->actingAs($admin)
            ->post(route('admin.roles.store'), [
                'name' => 'Teacher',
                'base_role' => UserRole::Teacher->value,
            ])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('roles', ['slug' => 'teacher']);
    }

    public function test_custom_role_cannot_be_assigned_to_a_different_base_portal(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'custom-role-mismatch-admin@example.com');
        $role = Role::query()->create([
            'slug' => 'teacher-aide',
            'name' => 'Teacher Aide',
            'base_role' => UserRole::Teacher,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'first_name' => 'Invalid',
                'last_name' => 'Assignment',
                'gender' => 'female',
                'email' => 'invalid-assignment@example.com',
                'username' => 'invalid-assignment',
                'password' => 'Password123',
                'password_confirmation' => 'Password123',
                'role' => UserRole::Staff->value,
                'custom_role_id' => $role->id,
                'status' => UserStatus::Active->value,
            ])
            ->assertSessionHasErrors('custom_role_id');

        $this->assertDatabaseMissing('users', [
            'email' => 'invalid-assignment@example.com',
        ]);
    }

    public function test_assigned_custom_role_cannot_be_deleted(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'custom-role-delete-admin@example.com');
        $role = Role::query()->create([
            'slug' => 'learning-support',
            'name' => 'Learning Support',
            'base_role' => UserRole::Teacher,
        ]);
        $this->createUser(UserRole::Teacher, 'custom-role-assigned@example.com')
            ->update(['custom_role_id' => $role->id]);

        $this->actingAs($admin)
            ->delete(route('admin.roles.destroy', $role->slug))
            ->assertSessionHasErrors('role');

        $this->assertDatabaseHas('roles', ['id' => $role->id]);
    }

    private function createUser(UserRole $role, string $email): User
    {
        return User::query()->create([
            'first_name' => 'Role',
            'last_name' => 'Admin',
            'email' => $email,
            'username' => str_replace(['@', '.'], '-', $email),
            'password' => 'Password123',
            'role' => $role,
            'status' => UserStatus::Active,
        ]);
    }
}
