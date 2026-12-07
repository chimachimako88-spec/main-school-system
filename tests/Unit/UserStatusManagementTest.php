<?php

namespace Tests\Unit;

use App\Http\Controllers\UserController;
use App\Http\Requests\ChangeUserStatusRequest;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Mockery;
use Tests\TestCase;

class UserStatusManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('user_status_histories');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('username');
            $table->string('password');
            $table->string('role');
            $table->string('status');
            $table->timestamps();
        });

        Schema::create('user_status_histories', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name');
            $table->unsignedBigInteger('changed_by')->nullable();
            $table->string('from_status', 20);
            $table->string('to_status', 20);
            $table->text('reason');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('user_status_histories');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_status_change_updates_the_account_and_records_its_reason(): void
    {
        $adminId = $this->createUser('Admin', 'One', 'admin', 'active');
        $targetId = $this->createUser('Student', 'One', 'student', 'active');
        $admin = User::query()->findOrFail($adminId);
        $target = User::query()->findOrFail($targetId);

        $request = Mockery::mock(ChangeUserStatusRequest::class);
        $request->shouldReceive('validated')->once()->andReturn([
            'status' => 'suspended',
            'reason' => 'Account is under disciplinary review.',
        ]);
        $request->shouldReceive('user')->andReturn($admin);

        app(UserController::class)->changeStatus($request, $target);

        $this->assertSame(
            'suspended',
            DB::table('users')->where('id', $targetId)->value('status')
        );
        $this->assertDatabaseHas('user_status_histories', [
            'user_id' => $targetId,
            'user_name' => 'Student One',
            'changed_by' => $adminId,
            'from_status' => 'active',
            'to_status' => 'suspended',
            'reason' => 'Account is under disciplinary review.',
        ]);
    }

    public function test_status_change_without_a_reason_is_rejected_without_updating_the_account(): void
    {
        $adminId = $this->createUser('Admin', 'One', 'admin', 'active');
        $targetId = $this->createUser('Student', 'One', 'student', 'active');
        $admin = User::query()->findOrFail($adminId);
        $target = User::query()->findOrFail($targetId);

        $request = Mockery::mock(ChangeUserStatusRequest::class);
        $request->shouldReceive('validated')->once()->andReturn([
            'status' => 'inactive',
            'reason' => '',
        ]);
        $request->shouldReceive('user')->andReturn($admin);

        try {
            app(UserController::class)->changeStatus($request, $target);
            $this->fail('A status change without a reason should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('status_change_reason', $exception->errors());
        }

        $this->assertSame(
            'active',
            DB::table('users')->where('id', $targetId)->value('status')
        );
        $this->assertSame(0, DB::table('user_status_histories')->count());
    }

    private function createUser(
        string $firstName,
        string $lastName,
        string $role,
        string $status
    ): int {
        return DB::table('users')->insertGetId([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => strtolower($firstName).'.'.$role.'@example.test',
            'username' => strtolower($firstName).$role,
            'password' => 'hashed-password',
            'role' => $role,
            'status' => $status,
        ]);
    }
}
