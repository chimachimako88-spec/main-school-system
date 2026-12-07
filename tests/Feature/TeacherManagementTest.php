<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\Gender;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_portal_linked_teacher_profile(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'Admin');
        $teacherUser = $this->createUser(UserRole::Teacher, 'Jordan');

        $this->actingAs($admin)
            ->get(route('admin.teachers.create'))
            ->assertOk()
            ->assertSee('name="user_id"', false)
            ->assertSee('name="qualification"', false)
            ->assertSee('required', false);

        $this->actingAs($admin)
            ->post(route('admin.teachers.store'), [
                'user_id' => $teacherUser->id,
                'first_name' => $teacherUser->first_name,
                'last_name' => $teacherUser->last_name,
                'gender' => Gender::Female->value,
                'date_of_birth' => '1990-01-01',
                'email' => $teacherUser->email,
                'phone_number' => '08000000000',
                'state' => 'Lagos',
                'city' => 'Lagos',
                'qualification' => 'B.Ed',
                'department' => 'Mathematics',
                'position' => 'Teacher',
                'join_date' => today()->toDateString(),
                'employment_type' => 'full time',
                'status' => UserStatus::Active->value,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.teachers.index'));

        $teacher = Teacher::query()->where('user_id', $teacherUser->id)->firstOrFail();

        $this->assertDatabaseHas('staffs', [
            'id' => $teacher->staff_id,
            'user_id' => $teacherUser->id,
            'email' => $teacherUser->email,
        ]);
        $this->assertSame(1, Teacher::query()->where('user_id', $teacherUser->id)->count());
    }

    private function createUser(UserRole $role, string $firstName): User
    {
        $email = strtolower($firstName).'-'.strtolower($role->value).'@example.com';

        return User::create([
            'first_name' => $firstName,
            'last_name' => 'User',
            'gender' => Gender::Female,
            'date_of_birth' => '1990-01-01',
            'email' => $email,
            'username' => str_replace(['@', '.'], '-', $email),
            'phone_number' => '08000000000',
            'password' => 'Password123',
            'role' => $role,
            'status' => UserStatus::Active,
        ]);
    }
}
