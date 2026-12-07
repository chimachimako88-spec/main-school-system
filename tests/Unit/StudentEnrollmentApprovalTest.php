<?php

namespace Tests\Unit;

use App\Http\Controllers\StudentEnrollmentController;
use App\Models\StudentEnrollment;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StudentEnrollmentApprovalTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('student_enrollments');
        Schema::dropIfExists('admissions');

        Schema::create('admissions', function (Blueprint $table): void {
            $table->id();
            $table->string('status');
            $table->timestamps();
        });

        Schema::create('student_enrollments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('admission_id')->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('student_enrollments');
        Schema::dropIfExists('admissions');

        parent::tearDown();
    }

    public function test_approving_enrollment_updates_its_admission_atomically(): void
    {
        $admissionId = DB::table('admissions')->insertGetId([
            'status' => 'pending',
        ]);
        $enrollmentId = DB::table('student_enrollments')->insertGetId([
            'admission_id' => $admissionId,
            'status' => 'pending',
        ]);

        app(StudentEnrollmentController::class)->approve(
            StudentEnrollment::query()->findOrFail($enrollmentId)
        );

        $this->assertSame('active', DB::table('student_enrollments')->where('id', $enrollmentId)->value('status'));
        $this->assertSame('approved', DB::table('admissions')->where('id', $admissionId)->value('status'));
    }

    public function test_rejecting_enrollment_updates_its_admission(): void
    {
        $admissionId = DB::table('admissions')->insertGetId([
            'status' => 'pending',
        ]);
        $enrollmentId = DB::table('student_enrollments')->insertGetId([
            'admission_id' => $admissionId,
            'status' => 'pending',
        ]);

        app(StudentEnrollmentController::class)->reject(
            StudentEnrollment::query()->findOrFail($enrollmentId)
        );

        $this->assertSame('cancelled', DB::table('student_enrollments')->where('id', $enrollmentId)->value('status'));
        $this->assertSame('rejected', DB::table('admissions')->where('id', $admissionId)->value('status'));
    }
}
