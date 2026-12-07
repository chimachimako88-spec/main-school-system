<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountPreferencesTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_theme_and_password_settings_work_for_every_portal(): void
    {
        foreach (UserRole::cases() as $index => $role) {
            $user = User::create([
                'first_name' => 'Portal',
                'last_name' => $role->label(),
                'email' => "portal-{$index}@example.com",
                'username' => "portal-{$index}",
                'password' => 'CurrentPassword123',
                'role' => $role,
                'status' => UserStatus::Active,
            ]);

            $this->actingAs($user)
                ->get(route('profile.show'))
                ->assertOk()
                ->assertViewIs('profile.show')
                ->assertSee($user->full_name)
                ->assertSee($user->email)
                ->assertSee($user->role_label)
                ->assertSee(route('profile.edit'), false);

            $this->get(route('profile.edit'))
                ->assertOk()
                ->assertViewIs('profile.edit')
                ->assertSee(asset('admin/profile/edit.css'), false);

            $this->get(route('account.settings.edit'))
                ->assertOk()
                ->assertSee('data-portal-theme="light"', false);

            $this->put(route('account.settings.update'), [
                'theme_preference' => 'dark',
            ])->assertRedirect(route('account.settings.edit'));

            $this->get(route('account.settings.edit'))
                ->assertOk()
                ->assertSee('data-portal-theme="dark"', false);

            $this->get(route('account.password.edit'))
                ->assertOk()
                ->assertViewIs('auth.update-password');

            $this->from(route('account.password.edit'))
                ->put(route('account.password.update'), [
                    'current_password' => 'CurrentPassword123',
                    'password' => 'NewPassword456',
                    'password_confirmation' => 'NewPassword456',
                ])
                ->assertRedirect(route('account.password.edit'));

            $this->assertTrue(Hash::check(
                'NewPassword456',
                $user->fresh()->password
            ));
        }
    }
}
