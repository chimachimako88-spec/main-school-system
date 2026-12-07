<?php

namespace Tests\Unit;

use App\Http\Controllers\ReportCardController;
use App\Http\Requests\PublishReportCardsRequest;
use App\Http\Requests\StoreReportCardRequest;
use App\Http\Requests\UpdateReportCardPublicationRequest;
use App\Models\ReportCard;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Mockery;
use Tests\TestCase;

class ReportCardPublishingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('report_card_results');
        Schema::dropIfExists('report_cards');
        Schema::dropIfExists('subject_results');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('students');
        Schema::dropIfExists('school_classes');
        Schema::dropIfExists('academic_years');

        Schema::create('report_cards', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('school_class_id');
            $table->unsignedBigInteger('academic_year_id');
            $table->string('term');
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->date('published_at')->nullable();
            $table->unsignedInteger('days_present')->nullable();
            $table->unsignedInteger('days_total')->nullable();
            $table->string('conduct')->nullable();
            $table->text('teacher_remark')->nullable();
            $table->text('head_remark')->nullable();
            $table->timestamps();
        });

        Schema::create('academic_years', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->nullable();
            $table->date('start_date');
            $table->date('end_date');
        });

        Schema::create('school_classes', function (Blueprint $table): void {
            $table->id();
            $table->string('class_name');
            $table->unsignedBigInteger('academic_year_id');
        });

        Schema::create('students', function (Blueprint $table): void {
            $table->id();
            $table->string('first_name')->nullable();
        });

        Schema::create('teachers', function (Blueprint $table): void {
            $table->id();
        });

        Schema::create('subject_results', function (Blueprint $table): void {
            $table->id();
        });

        Schema::create('report_card_results', function (Blueprint $table): void {
            $table->unsignedBigInteger('report_card_id');
            $table->unsignedBigInteger('subject_result_id');
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('report_card_results');
        Schema::dropIfExists('report_cards');
        Schema::dropIfExists('subject_results');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('students');
        Schema::dropIfExists('school_classes');
        Schema::dropIfExists('academic_years');

        parent::tearDown();
    }

    public function test_new_report_cards_are_saved_as_drafts(): void
    {
        $request = Mockery::mock(StoreReportCardRequest::class);
        $request->shouldReceive('validated')->once()->andReturn([
            'student_id' => 10,
            'school_class_id' => 20,
            'academic_year_id' => 30,
            'term' => 'first_term',
            'published_at' => today()->addDays(3)->toDateString(),
            'subject_result_ids' => [],
        ]);

        app(ReportCardController::class)->store($request);

        $reportCard = ReportCard::query()->firstOrFail();

        $this->assertNull($reportCard->published_at);
        $this->assertSame('draft', $reportCard->publicationStatus());
    }

    public function test_report_card_changes_invalidate_the_shared_index_summary_cache(): void
    {
        $cacheKey = ReportCard::indexSummaryCacheKey(2);
        Cache::put($cacheKey, ['publishedReportCards' => 0], now()->addMinute());

        $reportCard = ReportCard::query()->create([
            'student_id' => 10,
            'school_class_id' => 20,
            'academic_year_id' => 2,
            'term' => 'first_term',
        ]);

        $this->assertFalse(Cache::has($cacheKey));

        Cache::put($cacheKey, ['publishedReportCards' => 1], now()->addMinute());
        $reportCard->delete();

        $this->assertFalse(Cache::has($cacheKey));
    }

    public function test_individual_publication_can_be_scheduled(): void
    {
        $reportCardId = $this->createReportCard(10, 20, 'first_term', null);
        $publishedAt = today()->addDays(4)->toDateString();

        $request = Mockery::mock(UpdateReportCardPublicationRequest::class);
        $request->shouldReceive('validated')->with('published_at')->once()->andReturn($publishedAt);

        app(ReportCardController::class)->updatePublication(
            $request,
            ReportCard::query()->findOrFail($reportCardId)
        );

        $reportCard = ReportCard::query()->findOrFail($reportCardId);

        $this->assertSame($publishedAt, $reportCard->published_at->toDateString());
        $this->assertSame('scheduled', $reportCard->publicationStatus());
    }

    public function test_class_publication_updates_only_unpublished_reports_in_that_class_year_and_term(): void
    {
        $date = today()->addDays(5)->toDateString();
        $draftId = $this->createReportCard(10, 20, 'first_term', null, 2);
        $scheduledId = $this->createReportCard(11, 20, 'first_term', today()->addDay()->toDateString(), 2);
        $publishedId = $this->createReportCard(12, 20, 'first_term', today()->subDay()->toDateString(), 2);
        $otherClassId = $this->createReportCard(13, 21, 'first_term', null, 2);
        $otherTermId = $this->createReportCard(14, 20, 'second_term', null, 2);

        $this->publish(['scope' => 'class', 'academic_year_id' => 2, 'term' => 'first_term', 'school_class_id' => 20, 'published_at' => $date]);

        $this->assertPublishedAt($draftId, $date);
        $this->assertPublishedAt($scheduledId, $date);
        $this->assertPublishedAt($publishedId, today()->subDay()->toDateString());
        $this->assertPublishedAt($otherClassId, null);
        $this->assertPublishedAt($otherTermId, null);
    }

    public function test_general_publication_updates_all_classes_for_only_the_selected_year_and_term(): void
    {
        $date = today()->addDays(6)->toDateString();
        $firstClassId = $this->createReportCard(10, 20, 'second_term', null, 3);
        $secondClassId = $this->createReportCard(11, 21, 'second_term', null, 3);
        $otherYearId = $this->createReportCard(12, 20, 'second_term', null, 4);
        $otherTermId = $this->createReportCard(13, 20, 'third_term', null, 3);

        $this->publish(['scope' => 'general', 'academic_year_id' => 3, 'term' => 'second_term', 'published_at' => $date]);

        $this->assertPublishedAt($firstClassId, $date);
        $this->assertPublishedAt($secondClassId, $date);
        $this->assertPublishedAt($otherYearId, null);
        $this->assertPublishedAt($otherTermId, null);
    }

    public function test_index_only_exposes_classes_for_the_active_academic_year(): void
    {
        $activeYearId = $this->createAcademicYear(today()->subDay()->toDateString(), today()->addDay()->toDateString());
        $inactiveYearId = $this->createAcademicYear(today()->subYear()->subDay()->toDateString(), today()->subYear()->addDay()->toDateString());
        $activeClassId = DB::table('school_classes')->insertGetId([
            'class_name' => 'Current Class',
            'academic_year_id' => $activeYearId,
        ]);
        DB::table('school_classes')->insert([
            'class_name' => 'Old Class',
            'academic_year_id' => $inactiveYearId,
        ]);
        $activeStudentId = DB::table('students')->insertGetId(['first_name' => 'Current']);
        $inactiveStudentId = DB::table('students')->insertGetId(['first_name' => 'Former']);
        $activeReportCardId = $this->createReportCard(
            $activeStudentId,
            $activeClassId,
            'first_term',
            null,
            $activeYearId
        );
        $this->createReportCard(
            $inactiveStudentId,
            DB::table('school_classes')->where('academic_year_id', $inactiveYearId)->value('id'),
            'first_term',
            null,
            $inactiveYearId
        );

        $view = app(ReportCardController::class)->index(Request::create('/admin/report-cards', 'GET'));

        $this->assertSame(
            [$activeReportCardId],
            $view->getData()['reportCards']->getCollection()->modelKeys()
        );
        $this->assertSame(
            [$activeClassId],
            $view->getData()['schoolClasses']->modelKeys()
        );
        $this->assertSame(
            $activeYearId,
            (int) $view->getData()['activeAcademicYear']->id
        );
    }

    public function test_bulk_publishing_rejects_an_inactive_academic_year(): void
    {
        $this->createAcademicYear(today()->subDay()->toDateString(), today()->addDay()->toDateString());
        $inactiveYearId = $this->createAcademicYear(today()->subYear()->subDay()->toDateString(), today()->subYear()->addDay()->toDateString());

        $validator = $this->publishValidator([
            'scope' => 'general',
            'academic_year_id' => $inactiveYearId,
            'term' => 'first_term',
            'published_at' => today()->toDateString(),
        ]);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('academic_year_id', $validator->errors()->toArray());
    }

    public function test_duplicate_student_year_and_term_is_returned_as_validation_error(): void
    {
        $academicYearId = $this->createAcademicYear(today()->subDay()->toDateString(), today()->addDay()->toDateString());
        $studentId = DB::table('students')->insertGetId(['first_name' => 'Current']);
        $classId = DB::table('school_classes')->insertGetId([
            'class_name' => 'Current Class',
            'academic_year_id' => $academicYearId,
        ]);
        $this->createReportCard($studentId, $classId, 'first_term', null, $academicYearId);

        $validator = $this->storeReportCardValidator([
            'student_id' => $studentId,
            'school_class_id' => $classId,
            'academic_year_id' => $academicYearId,
            'term' => 'first_term',
            'subject_result_ids' => [],
        ]);

        $this->assertTrue($validator->fails());
        $this->assertSame(
            'A report card already exists for this student, academic year, and term.',
            $validator->errors()->first('student_id')
        );
    }

    private function publish(array $data): void
    {
        $request = Mockery::mock(PublishReportCardsRequest::class);
        $request->shouldReceive('validated')->once()->andReturn($data);

        app(ReportCardController::class)->publishBulk($request);
    }

    private function createAcademicYear(string $startDate, string $endDate): int
    {
        return DB::table('academic_years')->insertGetId([
            'name' => 'Test year',
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
    }

    private function publishValidator(array $data): \Illuminate\Validation\Validator
    {
        $request = PublishReportCardsRequest::createFromBase(
            Request::create('/admin/report-cards/publication/bulk', 'PATCH', $data)
        );

        $validator = Validator::make($request->all(), $request->rules());
        $validator->after($request->after());

        return $validator;
    }

    private function storeReportCardValidator(array $data): \Illuminate\Validation\Validator
    {
        $request = StoreReportCardRequest::createFromBase(
            Request::create('/admin/report-cards', 'POST', $data)
        );

        $validator = Validator::make($request->all(), $request->rules());
        $validator->after($request->after());

        return $validator;
    }

    private function createReportCard(
        int $studentId,
        int $classId,
        string $term,
        ?string $publishedAt,
        int $academicYearId = 2
    ): int {
        return DB::table('report_cards')->insertGetId([
            'student_id' => $studentId,
            'school_class_id' => $classId,
            'academic_year_id' => $academicYearId,
            'term' => $term,
            'published_at' => $publishedAt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function assertPublishedAt(int $reportCardId, ?string $publishedAt): void
    {
        $actual = DB::table('report_cards')
            ->where('id', $reportCardId)
            ->value('published_at');

        $this->assertSame(
            $publishedAt,
            $actual === null ? null : substr((string) $actual, 0, 10)
        );
    }
}
