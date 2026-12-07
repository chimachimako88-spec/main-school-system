<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\SubjectResultStatus;
use App\Http\Requests\SubjectResultRequest;
use App\Models\Exam;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SubjectResult;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SubjectResultController extends Controller
{
    public function index(): View
    {
        $results = SubjectResult::with([
            'student',
            'subject',
            'exam',
        ])
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('student_no', 'like', "%{$search}%");
                    })
                        ->orWhereHas('subject', function ($subjectQuery) use ($search) {
                            $subjectQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        });
                });
            })
            ->when(
                request('student_id'),
                fn ($query, $studentId) => $query->where('student_id', $studentId)
            )
            ->when(
                request('subject_id'),
                fn ($query, $subjectId) => $query->where('subject_id', $subjectId)
            )
            ->when(
                request('exam_id'),
                fn ($query, $examId) => $query->where('exam_id', $examId)
            )
            ->when(
                request('status'),
                fn ($query, $status) => $query->where('status', $status)
            )
            ->latest()
            ->paginateForIndex(15)
            ->withQueryString();

        return view('admin.subject-results.index', [
            'results' => $results,
            'students' => Student::orderBy('last_name')
                ->orderBy('first_name')
                ->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'exams' => Exam::orderBy('id', 'desc')->get(),
            'statuses' => SubjectResultStatus::cases(),
        ]);
    }

    public function create(): View
    {
        return view('admin.subject-results.create', $this->formData());
    }

    public function store(SubjectResultRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->ensureResultIsNotDuplicated($data);

        SubjectResult::create($data);

        return redirect()
            ->route('admin.subject-results.index')
            ->with('success', 'Subject result created successfully.');
    }

    public function show(SubjectResult $subject_result): View
    {
        $subject_result->load([
            'student',
            'subject',
            'exam',
            'reportCards',
        ]);

        return view(
            'admin.subject-results.show',
            ['result' => $subject_result]
        );
    }

    public function edit(SubjectResult $subject_result): View
    {
        if ($subject_result->isPublished()) {
            return redirect()
                ->route('admin.subject-results.show', $subject_result)
                ->with(
                    'error',
                    'Published results cannot be edited. Unpublish the result first using an authorized workflow.'
                );
        }

        return view(
            'admin.subject-results.edit',
            array_merge(
                ['result' => $subject_result],
                $this->formData()
            )
        );
    }

    public function update(
        SubjectResultRequest $request,
        SubjectResult $subject_result
    ): RedirectResponse {
        if ($subject_result->isPublished()) {
            return back()->with(
                'error',
                'Published results cannot be edited.'
            );
        }

        $data = $request->validated();

        $this->ensureResultIsNotDuplicated(
            $data,
            $subject_result->id
        );

        $subject_result->update($data);

        return redirect()
            ->route('admin.subject-results.index')
            ->with('success', 'Subject result updated successfully.');
    }

    public function destroy(
        SubjectResult $subject_result
    ): RedirectResponse {
        if ($subject_result->isPublished()) {
            return back()->with(
                'error',
                'Published results cannot be deleted.'
            );
        }

        if ($subject_result->reportCards()->exists()) {
            return back()->with(
                'error',
                'This result is attached to a report card and cannot be deleted.'
            );
        }

        DB::transaction(function () use ($subject_result) {
            $subject_result->delete();
        });

        return redirect()
            ->route('admin.subject-results.index')
            ->with('success', 'Subject result deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'students' => Student::orderBy('last_name')
                ->orderBy('first_name')
                ->get(),

            'subjects' => Subject::active()
                ->orderBy('name')
                ->get(),

            'exams' => Exam::orderBy('id', 'desc')->get(),

            'statuses' => SubjectResultStatus::cases(),
        ];
    }

    private function ensureResultIsNotDuplicated(
        array $data,
        ?int $ignoreId = null
    ): void {
        $query = SubjectResult::query()
            ->where('student_id', $data['student_id'])
            ->where('subject_id', $data['subject_id'])
            ->where('exam_id', $data['exam_id']);

        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'subject_id' => 'A result already exists for this student, subject, and exam.',
            ]);
        }
    }
}
