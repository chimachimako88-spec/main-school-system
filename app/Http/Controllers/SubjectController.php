<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\SubjectLevel;
use App\Enums\SubjectStatus;
use App\Enums\SubjectType;
use App\Http\Requests\SubjectRequest;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubjectController extends Controller
{
    /**
     * Display subjects and apply filters.
     */
    public function index(Request $request): View
    {
        $query = Subject::query()
            ->withCount('exams');

        if ($request->filled('level')) {
            $query->where('level', $request->input('level'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $subjects = $query
            ->orderBy('name')
            ->paginateForIndex(15)
            ->withQueryString();

        $categories = Subject::query()
            ->whereNotNull('category')
            ->where('category', '<>', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view($this->subjectView('index'), [
            'subjects' => $subjects,
            'levels' => SubjectLevel::cases(),
            'types' => SubjectType::cases(),
            'statuses' => SubjectStatus::cases(),
            'categories' => $categories,
        ]);
    }

    /**
     * Show the form for creating a subject.
     */
    public function create(): View
    {
        return view(
            $this->subjectView('create'),
            $this->formData()
        );
    }

    /**
     * Store a new subject.
     */
    public function store(
        SubjectRequest $request
    ): RedirectResponse {
        Subject::create($request->validated());

        return redirect()
            ->route($this->subjectRoute('index'))
            ->with('success', 'Subject created successfully.');
    }

    /**
     * Display a single subject.
     */
    public function show(Subject $subject): View
    {
        $subject->load('exams');

        return view(
            $this->subjectView('show'),
            compact('subject')
        );
    }

    /**
     * Show the form for editing a subject.
     */
    public function edit(Subject $subject): View
    {
        return view(
            $this->subjectView('edit'),
            array_merge(
                ['subject' => $subject],
                $this->formData()
            )
        );
    }

    /**
     * Update an existing subject.
     */
    public function update(
        SubjectRequest $request,
        Subject $subject
    ): RedirectResponse {
        $subject->update($request->validated());

        return redirect()
            ->route($this->subjectRoute('index'))
            ->with('success', 'Subject updated successfully.');
    }

    /**
     * Delete a subject if it is not linked to exams.
     */
    public function destroy(
        Subject $subject
    ): RedirectResponse {
        if ($subject->exams()->exists()) {
            return redirect()
                ->route($this->subjectRoute('index'))
                ->with(
                    'error',
                    'This subject is linked to exams and cannot be deleted.'
                );
        }

        $subject->delete();

        return redirect()
            ->route($this->subjectRoute('index'))
            ->with('success', 'Subject deleted successfully.');
    }

    /**
     * Data shared by create and edit forms.
     */
    private function formData(): array
    {
        return [
            'levels' => SubjectLevel::cases(),
            'types' => SubjectType::cases(),
            'statuses' => SubjectStatus::cases(),
        ];
    }

    /**
     * Resolve the Blade view directory.
     */
    private function subjectView(string $page): string
    {
        $area = match (true) {
            request()->routeIs('admin.*') => 'admin',
            request()->routeIs('teacher.*') => 'student',
            request()->routeIs('student.*') => 'student',
            request()->routeIs('accountant.*') => 'accountant',
            default => 'student',
        };

        return "{$area}.subjects.{$page}";
    }

    /**
     * Resolve the named route.
     */
    private function subjectRoute(string $action): string
    {
        $area = match (true) {
            request()->routeIs('teacher.*') => 'teacher',
            request()->routeIs('admin.*') => 'admin',
            request()->routeIs('accountant.*') => 'accountant',
            default => 'student',
        };

        return "{$area}.subjects.{$action}";
    }
}
