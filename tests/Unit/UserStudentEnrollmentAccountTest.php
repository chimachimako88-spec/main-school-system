<?php

namespace Tests\Unit;

use App\Http\Controllers\UserController;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class UserStudentEnrollmentAccountTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('student_enrollments');
        Schema::dropIfExists('students');
        Schema::dropIfExists('admissions');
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

        Schema::create('admissions', function (Blueprint $table): void {
            $table->id();
            $table->string('status');
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->foreignId('student_enrollment_id')->nullable();
            $table->string('username')->nullable();
            $table->timestamps();
        });

        Schema::create('student_enrollments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('admission_id')->nullable();
            $table->foreignId('user_id')->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('student_enrollments');
        Schema::dropIfExists('students');
        Schema::dropIfExists('admissions');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_store_links_a_student_account_to_its_selected_enrollment(): void
    {
        $admissionId = DB::table('admissions')->insertGetId([
            'status' => 'approved',
        ]);
        $enrollmentId = DB::table('student_enrollments')->insertGetId([
            'admission_id' => $admissionId,
            'status' => 'active',
        ]);

        $request = Mockery::mock(StoreUserRequest::class);
        $request->shouldReceive('validated')->once()->andReturn([
            'first_name' => 'Amina',
            'last_name' => 'Khan',
            'email' => 'amina@example.test',
            'password' => 'secret123',
            'role' => 'student',
            'status' => 'active',
            'student_enrollment_id' => $enrollmentId,
        ]);
        $request->shouldReceive('hasFile')->with('photo')->once()->andReturnFalse();

        app(UserController::class)->store($request);

        $this->assertSame(
            1,
            DB::table('student_enrollments')
                ->where('id', $enrollmentId)
                ->whereNotNull('user_id')
                ->count()
        );
        $this->assertSame(
            'student',
            DB::table('users')
                ->where('id', DB::table('student_enrollments')
                    ->where('id', $enrollmentId)
                    ->value('user_id'))
                ->value('role')
        );
    }
}
