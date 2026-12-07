<?php

namespace Tests\Feature;

use App\Enums\LeavePriority;
use App\Enums\LeaveStatus;
use App\Enums\LeaveType;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_accountant_staff_and_teacher_can_submit_requests_for_themselves(): void
    {
        foreach ([
            UserRole::Admin,
            UserRole::Accountant,
            UserRole::Staff,
            UserRole::Teacher,
        ] as $role) {
            $user = $this->createUser($role);

            $this->actingAs($user)
                ->get(route($role->value.'.leaves.index'))
                ->assertOk();
            $this->get(route($role->value.'.leaves.create'))->assertOk();

            $response = $this->actingAs($user)->post(route($role->value.'.leaves.store'), $this->validLeaveData());

            $leaveRequest = LeaveRequest::where('user_id', $user->id)->firstOrFail();
            if ($role === UserRole::Teacher) {
                $this->get(route('teacher.leaves.index'))
                    ->assertOk()
                    ->assertSee(route('teacher.leaves.create'), false);
            }
            $response->assertRedirect(route($role->value.'.leaves.show', $leaveRequest));
            $this->get(route($role->value.'.leaves.show', $leaveRequest))->assertOk();
            $this->get(route($role->value.'.leaves.edit', $leaveRequest))->assertOk();
            $this->get(route($role->value.'.leave-history.index'))->assertOk();
            $this->assertDatabaseHas('leave_histories', [
                'leave_id' => $leaveRequest->id,
                'user_id' => $user->id,
                'performed_by' => $user->id,
                'action' => 'submitted',
                'from_status' => null,
                'to_status' => LeaveStatus::Pending->value,
                'days' => 2,
            ]);
        }
    }

    public function test_requester_cannot_submit_a_leave_for_another_user(): void
    {
        $staff = $this->createUser(UserRole::Staff);
        $otherUser = $this->createUser(UserRole::Teacher);

        $this->actingAs($staff)
            ->post(route('staff.leaves.store'), $this->validLeaveData() + [
                'user_id' => $otherUser->id,
            ])
            ->assertSessionHasErrors('user_id');

        $this->assertDatabaseCount('leaves', 0);
    }

    public function test_only_an_admin_can_approve_a_leave_request_and_the_decision_is_recorded(): void
    {
        $staff = $this->createUser(UserRole::Staff);
        $leaveRequest = $this->createLeaveRequest($staff);

        $this->actingAs($staff)
            ->post(route('admin.leaves.approve', $leaveRequest))
            ->assertForbidden();

        $admin = $this->createUser(UserRole::Admin);
        $this->actingAs($admin)
            ->post(route('admin.leaves.approve', $leaveRequest))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('leaves', [
            'id' => $leaveRequest->id,
            'status' => LeaveStatus::Approved->value,
        ]);
        $this->assertDatabaseHas('leave_histories', [
            'leave_id' => $leaveRequest->id,
            'user_id' => $staff->id,
            'performed_by' => $admin->id,
            'action' => 'approved',
            'from_status' => LeaveStatus::Pending->value,
            'to_status' => LeaveStatus::Approved->value,
        ]);
    }

    public function test_admin_leave_navigation_shows_pending_teacher_requests(): void
    {
        $admin = $this->createUser(UserRole::Admin);
        $teacher = $this->createUser(UserRole::Teacher);
        $this->createLeaveRequest($teacher);

        $this->actingAs($admin)
            ->get(route('admin.leaves.index'))
            ->assertOk()
            ->assertSee('1 pending leave requests')
            ->assertSee('class="leave-notification-count"', false);
    }

    public function test_approved_leave_count_shows_for_leave_requesters_until_they_open_leave_list(): void
    {
        $admin = $this->createUser(UserRole::Admin);

        foreach ([UserRole::Accountant, UserRole::Teacher, UserRole::Staff] as $role) {
            $requester = $this->createUser($role);
            $leaveRequest = $this->createLeaveRequest($requester);

            $this->actingAs($admin)
                ->post(route('admin.leaves.approve', $leaveRequest))
                ->assertSessionHas('success');

            $notification = $requester->notifications()->firstOrFail();
            $this->assertNull($notification->read_at);

            $this->actingAs($requester)
                ->get(route($role->value.'.leaves.create'))
                ->assertOk()
                ->assertSee('aria-label="1 new leave decision"', false)
                ->assertSee('class="leave-notification-count"', false);

            $this->get(route($role->value.'.leaves.index'))->assertOk();
            $this->assertNotNull($notification->fresh()->read_at);
        }
    }

    public function test_rejected_leave_count_shows_until_the_requester_opens_the_leave_list(): void
    {
        $admin = $this->createUser(UserRole::Admin);

        foreach ([UserRole::Accountant, UserRole::Teacher, UserRole::Staff] as $role) {
            $requester = $this->createUser($role);
            $leaveRequest = $this->createLeaveRequest($requester);

            $this->actingAs($admin)
                ->post(route('admin.leaves.reject', $leaveRequest))
                ->assertSessionHas('success');

            $notification = $requester->notifications()->firstOrFail();
            $this->assertSame(\App\Notifications\LeaveRejectedNotification::class, $notification->type);
            $this->assertNull($notification->read_at);

            $this->actingAs($requester)
                ->get(route($role->value.'.leaves.create'))
                ->assertOk()
                ->assertSee('aria-label="1 new leave decision"', false)
                ->assertSee('class="leave-notification-count"', false);

            $this->get(route($role->value.'.leaves.index'))->assertOk();
            $this->assertNotNull($notification->fresh()->read_at);
        }
    }

    public function test_request_updates_and_cancellation_are_audited_with_snapshots(): void
    {
        $staff = $this->createUser(UserRole::Staff);
        $leaveRequest = $this->createLeaveRequest($staff);
        $updatedStartDate = now()->addDays(3)->toDateString();

        $this->actingAs($staff)
            ->put(route('staff.leaves.update', $leaveRequest), [
                'leave_type' => LeaveType::Sick->value,
                'start_date' => $updatedStartDate,
                'end_date' => now()->addDays(4)->toDateString(),
                'priority' => LeavePriority::High->value,
                'reason' => 'Updated medical leave request.',
            ])
            ->assertRedirect(route('staff.leaves.show', $leaveRequest));

        $this->assertDatabaseHas('leave_histories', [
            'leave_id' => $leaveRequest->id,
            'user_id' => $staff->id,
            'performed_by' => $staff->id,
            'action' => 'updated',
            'from_status' => LeaveStatus::Pending->value,
            'to_status' => LeaveStatus::Pending->value,
            'leave_type' => LeaveType::Sick->value,
            'start_date' => $updatedStartDate.' 00:00:00',
            'days' => 2,
        ]);

        $this->post(route('staff.leaves.cancel', $leaveRequest))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('leave_histories', [
            'leave_id' => $leaveRequest->id,
            'user_id' => $staff->id,
            'performed_by' => $staff->id,
            'action' => 'cancelled',
            'from_status' => LeaveStatus::Pending->value,
            'to_status' => LeaveStatus::Cancelled->value,
        ]);
    }

    public function test_employee_history_is_limited_to_their_own_requests(): void
    {
        $staff = $this->createUser(UserRole::Staff);
        $teacher = $this->createUser(UserRole::Teacher);
        $this->createLeaveRequest($staff);
        $this->createLeaveRequest($teacher);

        $this->actingAs($staff)
            ->get(route('staff.leave-history.index'))
            ->assertOk()
            ->assertSee($staff->email)
            ->assertDontSee($teacher->email);
    }

    public function test_non_employee_roles_cannot_access_employee_leave_routes(): void
    {
        $student = $this->createUser(UserRole::Student);

        $this->actingAs($student)
            ->get('/staff/leaves')
            ->assertForbidden();
    }

    private function createUser(UserRole $role): User
    {
        static $userNumber = 0;
        $userNumber++;

        return User::create([
            'first_name' => ucfirst($role->value),
            'last_name' => 'User',
            'email' => "{$role->value}{$userNumber}@example.test",
            'password' => 'password',
            'role' => $role,
            'status' => UserStatus::Active,
        ]);
    }

    private function validLeaveData(): array
    {
        return [
            'leave_type' => LeaveType::Annual->value,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'priority' => LeavePriority::Medium->value,
            'reason' => 'Personal leave request.',
        ];
    }

    private function createLeaveRequest(User $user): LeaveRequest
    {
        $response = $this->actingAs($user)
            ->post(route($user->role->value.'.leaves.store'), $this->validLeaveData());
        $response->assertRedirect();

        return LeaveRequest::where('user_id', $user->id)->firstOrFail();
    }
}
