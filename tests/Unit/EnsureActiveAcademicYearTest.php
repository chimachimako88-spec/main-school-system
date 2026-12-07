<?php

namespace Tests\Unit;

use App\Http\Middleware\EnsureActiveAcademicYear;
use App\Models\AcademicYear;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class EnsureActiveAcademicYearTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('students');
        Schema::dropIfExists('school_classes');
        Schema::dropIfExists('academic_years');

        Schema::create('academic_years', function (Blueprint $table): void {
            $table->id();
            $table->date('start_date');
            $table->date('end_date');
        });

        Schema::create('school_classes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_year_id');
        });

        Schema::create('students', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_year_id');
            $table->foreignId('school_class_id')->nullable();
        });

        Carbon::setTestNow('2026-03-15');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        Schema::dropIfExists('students');
        Schema::dropIfExists('school_classes');
        Schema::dropIfExists('academic_years');

        parent::tearDown();
    }

    public function test_active_year_scope_includes_both_boundary_dates(): void
    {
        $activeId = $this->createYear('2026-03-15', '2026-03-15');
        $this->createYear('2025-03-01', '2026-03-14');
        $this->createYear('2026-03-16', '2027-03-01');

        $this->assertSame([$activeId], AcademicYear::active()->pluck('id')->all());
    }

    public function test_creation_accepts_only_the_date_active_year(): void
    {
        $activeId = $this->createYear('2026-01-01', '2026-12-31');
        $inactiveId = $this->createYear('2025-01-01', '2025-12-31');

        $response = $this->submit(['academic_year_id' => $activeId]);
        $this->assertSame('ok', $response->getContent());

        try {
            $this->submit(['academic_year_id' => $inactiveId]);
            $this->fail('An inactive academic year should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('academic_year_id', $exception->errors());
        }
    }

    public function test_creation_requires_exactly_one_date_active_year(): void
    {
        $this->createYear('2025-01-01', '2025-12-31');

        try {
            $this->submit(['academic_year_id' => 1]);
            $this->fail('Creation should be rejected when no academic year is active.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString(
                'No academic year is active today',
                $exception->errors()['academic_year_id'][0],
            );
        }

        $this->createYear('2026-01-01', '2026-12-31');
        $this->createYear('2026-03-01', '2026-04-01');

        try {
            $this->submit(['academic_year_id' => 2]);
            $this->fail('Creation should be rejected when multiple academic years are active.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString(
                'Multiple academic years are active today',
                $exception->errors()['academic_year_id'][0],
            );
        }
    }

    public function test_creation_rejects_a_class_from_an_inactive_year(): void
    {
        $this->createYear('2026-01-01', '2026-12-31');
        $inactiveId = $this->createYear('2025-01-01', '2025-12-31');
        $classId = DB::table('school_classes')->insertGetId([
            'academic_year_id' => $inactiveId,
        ]);

        try {
            $this->submit(['school_class_id' => $classId]);
            $this->fail('A class from an inactive academic year should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('school_class_id', $exception->errors());
        }
    }

    public function test_creation_rejects_mixed_academic_year_students(): void
    {
        $activeId = $this->createYear('2026-01-01', '2026-12-31');
        $inactiveId = $this->createYear('2025-01-01', '2025-12-31');
        $activeStudentId = DB::table('students')->insertGetId([
            'academic_year_id' => $activeId,
            'school_class_id' => null,
        ]);
        $inactiveStudentId = DB::table('students')->insertGetId([
            'academic_year_id' => $inactiveId,
            'school_class_id' => null,
        ]);

        try {
            $this->submit(['student_ids' => [$inactiveStudentId, $activeStudentId]]);
            $this->fail('Students from different academic years should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('student_ids', $exception->errors());
        }
    }

    private function createYear(string $startDate, string $endDate): int
    {
        return DB::table('academic_years')->insertGetId([
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
    }

    private function submit(array $input): Response
    {
        $request = Request::create('/create', 'POST', $input);

        return (new EnsureActiveAcademicYear)->handle(
            $request,
            static fn (): Response => new Response('ok'),
        );
    }
}
