<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementFeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_portal_can_open_its_announcement_feed(): void
    {
        foreach (UserRole::cases() as $index => $role) {
            $user = User::create([
                'first_name' => 'Announcement',
                'last_name' => $role->label(),
                'email' => "announcement-{$index}@example.com",
                'username' => "announcement-{$index}",
                'password' => 'CurrentPassword123',
                'role' => $role,
                'status' => UserStatus::Active,
            ]);

            $this->actingAs($user)
                ->get(route('announcements.feed'))
                ->assertOk()
                ->assertViewIs('announcements.feed')
                ->assertSee('Announcements')
                ->assertSee(strtolower($role->label()));
        }
    }
}
