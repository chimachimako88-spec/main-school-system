<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportCardRequest;
use App\Http\Requests\PublishReportCardsRequest;
use App\Http\Requests\UpdateReportCardPublicationRequest;
use App\Enums\Term;
use App\Models\AcademicYear;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\SubjectResult;
use App\Models\Teacher;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportCardController extends Controller
{
    /**
     * Display all report cards.
     */
    public function index(Request $request): View
    {
        $activeYears = AcademicYear::active()
            ->limit(2)
            ->get();
        $activeAcademicYear = $activeYears->count() === 1
            ? $activeYears->first()
            : null;
        $schoolClasses = $activeAcademicYear === null
            ? collect()
            : SchoolClass::query()
                ->inAcademicYear((int) $activeAcademicYear->id)
                ->orderBy('class_name')
                ->get();

        $query = ReportCard::query()->with([
            'student',
            'schoolClass',
            'academicYear',
            'teacher',
        ]);

        if ($activeAcademicYear === null) {
            $query->whereRaw('1 = 0');
        } else {
            $query->forAcademicYear((int) $activeAcademicYear->id);
        }

        if ($request->filled('student_id')) {
            $query->forStudent($request->integer('student_id'));
        }

        if ($request->filled('school_class_id')) {
            $query->forClass($request->integer('school_class_id'));
        }

        if ($request->filled('academic_year_id')) {
            $query->forAcademicYear($request->integer('academic_year_id'));
        }

        if ($request->filled('term')) {
            $query->where('term', $request->input('term'));
        }

        if ($request->input('publication') === 'published') {
            $query->published();
        } elseif ($request->input('publication') === 'draft') {
            $query->draft();
        } elseif ($request->input('publication') === 'scheduled') {
            $query->scheduled();
        } elseif ($request->input('publication') === 'unpublished') {
            $query->unpublished();
        }

        $reportCards = $query
            ->latest('id')
            ->paginateForIndex(15)
            ->withQueryString();

        $summary = $activeAcademicYear === null
            ? [
                'publishedReportCards' => 0,
                'pendingReportCards' => 0,
                'classesWithReports' => 0,
            ]
            : Cache::remember(
                ReportCard::indexSummaryCacheKey((int) $activeAcademicYear->id),
                now()->addMinute(),
                function () use ($activeAcademicYear): array {
                    $academicYearId = (int) $activeAcademicYear->id;

                    return [
                        'publishedReportCards' => ReportCard::forAcademicYear($academicYearId)
                            ->published()
                            ->count(),
                        'pendingReportCards' => ReportCard::forAcademicYear($academicYearId)
                            ->unpublished()
                            ->count(),
                        'classesWithReports' => ReportCard::forAcademicYear($academicYearId)
                            ->distinct('school_class_id')
                            ->count('school_class_id'),
                    ];
                }
            );

        $publishedReportCards = $summary['publishedReportCards'];
        $pendingReportCards = $summary['pendingReportCards'];
        $classesWithReports = $summary['classesWithReports'];

        return view('admin.report-cards.index', compact(
            'reportCards',
            'activeAcademicYear',
            'schoolClasses',
            'publishedReportCards',
            'pendingReportCards',
            'classesWithReports',
        ));
    }

    /**
     * Show the create report card form.
     */
    public function create(): View
    {
        return view(
            'admin.report-cards.create',
            $this->formData()
        );
    }

    /**
     * Store a new report card.
     */
    public function store(StoreReportCardRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['published_at'] = null;

        $subjectResultIds = $data['subject_result_ids'] ?? [];

        unset($data['subject_result_ids']);

        try {
            DB::transaction(function () use ($data, $subjectResultIds): void {
                $reportCard = ReportCard::create($data);
                $reportCard->subjectResults()->sync($subjectResultIds);
            });
        } catch (UniqueConstraintViolationException $exception) {
            if (! $this->isDuplicateReportCardConstraint($exception)) {
                throw $exception;
            }

            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => 'A report card already exists for this student, academic year, and term.',
                ]);
        }

        return redirect()
            ->route('admin.report-cards.index')
            ->with('success', 'Report card created as a draft.');
    }

    /**
     * Display an individual report card.
     */
    public function show(ReportCard $report_card): View
    {
        $report_card->load([
            'student',
            'schoolClass',
            'academicYear',
            'teacher',
            'subjectResults',
        ]);

        return view('admin.report-cards.show', [
            'reportCard' => $report_card,
        ]);
    }

    /**
     * Show the edit report card form.
     */
    public function edit(ReportCard $report_card): View
    {
        $report_card->load([
            'student',
            'schoolClass',
            'academicYear',
            'teacher',
            'subjectResults',
        ]);

        return view(
            'admin.report-cards.edit',
            array_merge(
                $this->formData(),
                ['reportCard' => $report_card]
            )
        );
    }

    /**
     * Update an existing report card.
     */
    public function update(
        StoreReportCardRequest $request,
        ReportCard $report_card
    ): RedirectResponse {

        $data = $request->validated();

        $subjectResultIds = $data['subject_result_ids'] ?? [];

        unset($data['subject_result_ids']);

        DB::transaction(function () use (
            $report_card,
            $data,
            $subjectResultIds
        ): void {

            // Update report card details and publication status.
            $report_card->update($data);

            // Synchronize the selected subject results.
            $report_card->subjectResults()->sync($subjectResultIds);

            // Refresh the model after saving.
            $report_card->refresh();

        });

        return redirect()
            ->route('admin.report-cards.show', $report_card)
            ->with('success', 'Report card updated successfully.');
    }

    public function updatePublication(
        UpdateReportCardPublicationRequest $request,
        ReportCard $report_card
    ): RedirectResponse {
        $publishedAt = $request->validated('published_at');

        DB::transaction(function () use ($report_card, $publishedAt): void {
            $lockedReportCard = ReportCard::query()
                ->whereKey($report_card->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $lockedReportCard->update(['published_at' => $publishedAt]);
        });

        $report_card->refresh();
        $publication = $report_card->publicationStatus() === 'published'
            ? 'published'
            : 'scheduled';

        return back()->with(
            'success',
            "The report card is {$publication} for {$report_card->published_at->format('d M Y')}."
        );
    }

    public function publishBulk(PublishReportCardsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $count = DB::transaction(function () use ($data): int {
            $reportCards = ReportCard::query()
                ->forTerm(
                    (int) $data['academic_year_id'],
                    Term::from($data['term'])
                )
                ->unpublished()
                ->when(
                    $data['scope'] === 'class',
                    fn ($query) => $query->forClass((int) $data['school_class_id'])
                )
                ->lockForUpdate()
                ->get();

            $reportCards->each(
                fn (ReportCard $reportCard) => $reportCard->update([
                    'published_at' => $data['published_at'],
                ])
            );

            return $reportCards->count();
        });

        if ($count === 0) {
            return back()->with(
                'error',
                'No draft or scheduled report cards matched. Already published report cards were left unchanged.'
            );
        }

        $target = $data['scope'] === 'class'
            ? 'report cards for the selected class'
            : 'report cards for all classes';
        $dateMessage = $data['published_at'] === today()->format('Y-m-d')
            ? 'published today'
            : 'scheduled for '.$data['published_at'];

        return back()->with(
            'success',
            $count.' '.$target.' '.$dateMessage.'.'
        );
    }

    /**
     * Delete a report card and detach its subject results.
     */
    public function destroy(ReportCard $report_card): RedirectResponse
    {
        DB::transaction(function () use ($report_card): void {

            $report_card->subjectResults()->detach();

            $report_card->delete();

        });

        return redirect()
            ->route('admin.report-cards.index')
            ->with('success', 'Report card deleted successfully.');
    }

    /**
     * Shared data for create and edit forms.
     */
    private function formData(): array
    {
        /*
        |--------------------------------------------------------------------------
        | Academic Years
        |--------------------------------------------------------------------------
        */

        $academicYears = AcademicYear::query()
            ->orderByDesc('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | School Classes
        |--------------------------------------------------------------------------
        */

        $schoolClasses = SchoolClass::query()
            ->orderBy('class_name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Students
        |--------------------------------------------------------------------------
        |
        | The Blade uses:
        | - id
        | - first_name
        | - last_name
        | - school_class_id
        | - admission_no
        | - photo
        | - gender
        | - date_of_birth
        |
        | admission_no is a temporary attribute. It does not
        | require an admission_no database column.
        */

        $students = Student::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $students->each(function (Student $student): void {

            $student->setAttribute(
                'admission_no',
                $student->student_no
                    ?? $student->admission_id
                    ?? 'ID '.$student->id
            );

        });

        $existingReportCards = ReportCard::query()
            ->whereIn('student_id', $students->modelKeys())
            ->get(['student_id', 'academic_year_id', 'term'])
            ->map(fn (ReportCard $reportCard): array => [
                'student_id' => (string) $reportCard->student_id,
                'academic_year_id' => (string) $reportCard->academic_year_id,
                'term' => $reportCard->term instanceof Term
                    ? $reportCard->term->value
                    : (string) $reportCard->term,
            ])
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Teachers
        |--------------------------------------------------------------------------
        */

        $teachers = Teacher::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Subject Results
        |--------------------------------------------------------------------------
        */

        $subjectResultQuery = SubjectResult::query();

        if (method_exists(SubjectResult::class, 'subject')) {
            $subjectResultQuery->with('subject');
        }

        $subjectResults = $subjectResultQuery
            ->orderBy('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Return Form Data
        |--------------------------------------------------------------------------
        */

        return [
            'academicYears' => $academicYears,
            'schoolClasses' => $schoolClasses,
            'students' => $students,
            'existingReportCards' => $existingReportCards,
            'teachers' => $teachers,
            'subjectResults' => $subjectResults,
        ];
    }

    private function isDuplicateReportCardConstraint(
        UniqueConstraintViolationException $exception
    ): bool {
        $message = $exception->getMessage();

        return str_contains(
            $message,
            'report_cards_student_id_academic_year_id_term_unique'
        ) || str_contains(
            $message,
            'report_cards.student_id, report_cards.academic_year_id, report_cards.term'
        );
    }
}
