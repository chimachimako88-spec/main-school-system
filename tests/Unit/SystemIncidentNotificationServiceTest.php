<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use App\Services\SystemIncidentNotificationService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

class SystemIncidentNotificationServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('notifications');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role');
            $table->string('status');
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_unexpected_incidents_notify_only_active_admins_and_suppress_duplicates(): void
    {
        $firstAdmin = $this->createUser(UserRole::Admin, UserStatus::Active, 'admin-one');
        $secondAdmin = $this->createUser(UserRole::Admin, UserStatus::Active, 'admin-two');
        $this->createUser(UserRole::Admin, UserStatus::Suspended, 'suspended-admin');
        $this->createUser(UserRole::Student, UserStatus::Active, 'active-student');

        $exception = new RuntimeException('Sensitive database details must not be sent.');
        $service = app(SystemIncidentNotificationService::class);

        $service->notifyAdmins($exception);
        $service->notifyAdmins($exception);

        $this->assertDatabaseCount('notifications', 2);

        foreach ([$firstAdmin, $secondAdmin] as $administrator) {
            $notification = $administrator->notifications()->firstOrFail();

            $this->assertSame('System issue detected', $notification->data['title']);
            $this->assertSame('system', $notification->data['type']);
            $this->assertStringContainsString('Reference:', $notification->data['message']);
            $this->assertStringNotContainsString('Sensitive database details', $notification->data['message']);
        }
    }

    public function test_expected_validation_and_not_found_errors_do_not_notify_admins(): void
    {
        $this->createUser(UserRole::Admin, UserStatus::Active, 'active-admin');
        $service = app(SystemIncidentNotificationService::class);

        $service->notifyAdmins(ValidationException::withMessages([
            'email' => 'The email is invalid.',
        ]));
        $service->notifyAdmins(new NotFoundHttpException);
        $service->notifyAdmins(new HttpException(403));
        $service->notifyAdmins(new HttpResponseException(new Response(status: 403)));

        $this->assertDatabaseCount('notifications', 0);

        $service->notifyAdmins(new HttpException(500, 'Internal exception details.'));

        $this->assertDatabaseCount('notifications', 1);
        $notification = User::query()->where('role', UserRole::Admin->value)->firstOrFail()
            ->notifications()->firstOrFail();
        $this->assertStringNotContainsString('Internal exception details', $notification->data['message']);
    }

    public function test_exception_responses_alert_admins_only_for_server_errors(): void
    {
        $this->createUser(UserRole::Admin, UserStatus::Active, 'active-admin');

        Route::get('/_test/unexpected-system-error', static function () {
            throw new RuntimeException('Internal details must not be sent.');
        });
        Route::get('/_test/not-found', static function () {
            abort(404);
        });

        $this->get('/_test/unexpected-system-error')->assertStatus(500);
        $this->assertDatabaseCount('notifications', 1);

        $this->get('/_test/not-found')->assertNotFound();
        $this->assertDatabaseCount('notifications', 1);
    }

    private function createUser(UserRole $role, UserStatus $status, string $suffix): User
    {
        $id = DB::table('users')->insertGetId([
            'first_name' => $suffix,
            'last_name' => 'User',
            'email' => $suffix.'@example.test',
            'password' => 'hashed-password',
            'role' => $role->value,
            'status' => $status->value,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return User::query()->findOrFail($id);
    }
}
