<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class UserDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_bulk_delete_selected_non_admin_accounts_and_their_photos(): void
    {
        Storage::fake('public');

        $admin = $this->createUser(UserRole::Admin, 'Admin');
        $selectedUsers = collect([
            UserRole::Student,
            UserRole::Accountant,
            UserRole::Staff,
            UserRole::Teacher,
            UserRole::Parent,
        ])->map(function (UserRole $role, int $index): User {
            $user = $this->createUser($role, 'Selected'.$index);
            $user->update(['photo' => "users/photos/selected-{$index}.jpg"]);
            Storage::disk('public')->put($user->photo, 'photo');

            return $user;
        });

        $response = $this->actingAs($admin)->delete(route('admin.users.bulk-destroy'), [
            'users' => $selectedUsers->pluck('id')->all(),
        ]);

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status', '5 selected account(s) have been deleted successfully.');

        foreach ($selectedUsers as $user) {
            $this->assertDatabaseMissing('users', ['id' => $user->id]);
            Storage::disk('public')->assertMissing($user->photo);
        }

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_bulk_delete_rejects_admin_accounts_without_deleting_valid_selected_accounts(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'Admin');
        $student = $this->createUser(UserRole::Student, 'SelectedStudent');

        $this->actingAs($admin)
            ->delete(route('admin.users.bulk-destroy'), [
                'users' => [$student->id, $admin->id],
            ])
            ->assertSessionHasErrors('users');

        $this->assertDatabaseHas('users', ['id' => $student->id]);
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_user_can_delete_only_their_own_notification(): void
    {
        $owner = $this->createUser(UserRole::Staff, 'NotificationOwner');
        $otherUser = $this->createUser(UserRole::Teacher, 'OtherRecipient');
        $ownedNotification = $this->createNotification($owner);
        $otherNotification = $this->createNotification($otherUser);

        $this->actingAs($owner)
            ->delete(route('staff.notify.destroy', ['id' => $ownedNotification]))
            ->assertRedirect()
            ->assertSessionHas('success', 'Notification deleted successfully.');

        $this->assertDatabaseMissing('notifications', ['id' => $ownedNotification]);
        $this->assertDatabaseHas('notifications', ['id' => $otherNotification]);
    }

    public function test_user_cannot_delete_another_users_notification(): void
    {
        $owner = $this->createUser(UserRole::Student, 'StudentRecipient');
        $otherUser = $this->createUser(UserRole::Parent, 'ParentRecipient');
        $otherNotification = $this->createNotification($otherUser);

        $this->actingAs($owner)
            ->delete(route('student.notify.destroy', ['id' => $otherNotification]))
            ->assertNotFound();

        $this->assertDatabaseHas('notifications', ['id' => $otherNotification]);
    }

    public function test_each_portal_inbox_exposes_delete_action_for_its_unread_notifications(): void
    {
        foreach (UserRole::cases() as $index => $role) {
            $user = $this->createUser($role, 'InboxRecipient'.$index);
            $notification = $this->createNotification($user);
            $routePrefix = $role->value;

            $this->actingAs($user)
                ->get(route($routePrefix.'.notify.index'))
                ->assertOk()
                ->assertSee('class="notify-bell"', false)
                ->assertSee('class="notify-count" aria-hidden="true">1</span>', false)
                ->assertSee(route($routePrefix.'.notify.index'), false)
                ->assertSee(route($routePrefix.'.notify.destroy', ['id' => $notification]), false)
                ->assertSee('Delete');
        }
    }

    private function createUser(UserRole $role, string $name): User
    {
        return User::create([
            'first_name' => $name,
            'last_name' => 'User',
            'email' => strtolower($name).'@example.test',
            'password' => 'password',
            'role' => $role,
            'status' => UserStatus::Active,
        ]);
    }

    private function createNotification(User $user): string
    {
        $id = (string) Str::uuid();
        $now = now();

        DB::table('notifications')->insert([
            'id' => $id,
            'type' => 'test',
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'data' => json_encode([
                'title' => 'Test notification',
                'message' => 'Notification content',
            ], JSON_THROW_ON_ERROR),
            'read_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return $id;
    }
}
