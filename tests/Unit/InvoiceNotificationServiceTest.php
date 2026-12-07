<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Invoice;
use App\Models\ParentGuardian;
use App\Models\Student;
use App\Models\User;
use App\Services\InvoiceNotificationService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class InvoiceNotificationServiceTest extends TestCase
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

    public function test_invoice_creation_notifies_admin_student_and_linked_parent(): void
    {
        $admin = $this->createUser(UserRole::Admin, 'invoice-admin');
        $studentUser = $this->createUser(UserRole::Student, 'invoice-student');
        $parentUser = $this->createUser(UserRole::Parent, 'invoice-parent');

        $guardian = new ParentGuardian;
        $guardian->setRelation('user', $parentUser);

        $student = new Student;
        $student->forceFill([
            'id' => 12,
            'first_name' => 'Nana',
            'last_name' => 'Learner',
            'parent_guardian_id' => 8,
        ]);
        $student->setRelation('user', $studentUser);
        $student->setRelation('parentGuardian', $guardian);

        $invoice = new Invoice;
        $invoice->forceFill([
            'id' => 41,
            'student_id' => $student->id,
            'invoice_number' => 'INV-2026-00041',
            'total_amount' => '150.00',
            'due_date' => today()->addMonth(),
        ]);
        $invoice->setRelation('student', $student);

        app(InvoiceNotificationService::class)->notifyCreated($invoice);

        $this->assertDatabaseCount('notifications', 3);

        foreach ([
            [$admin, 'for Nana Learner'],
            [$studentUser, 'for you'],
            [$parentUser, 'for Nana Learner'],
        ] as [$recipient, $expectedMessage]) {
            $notification = $recipient->notifications()->firstOrFail();

            $this->assertSame('New invoice created', $notification->data['title']);
            $this->assertSame('invoice', $notification->data['type']);
            $this->assertStringContainsString('INV-2026-00041', $notification->data['message']);
            $this->assertStringContainsString($expectedMessage, $notification->data['message']);
            $this->assertStringContainsString('150.00', $notification->data['message']);
        }
    }

    private function createUser(UserRole $role, string $suffix): User
    {
        $id = DB::table('users')->insertGetId([
            'first_name' => $suffix,
            'last_name' => 'User',
            'email' => $suffix.'@example.test',
            'password' => 'hashed-password',
            'role' => $role->value,
            'status' => UserStatus::Active->value,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return User::query()->findOrFail($id);
    }
}
