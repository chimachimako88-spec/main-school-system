<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssignmentRequest;
use App\Models\AcademicYear;
use App\Models\Assignment;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    /**
     * Display all assignments.
     */
    public function index(Request $request): View
    {
        $assignments = Assignment::with([
            'academicYear',
            'subject',
            'schoolClass',
            'teacher',
        ])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = trim((string) $request->query('search'));
                $like = '%'.$search.'%';

                $query->where(function ($matches) use ($like, $search): void {
                    $matches->where('title', 'like', $like)
                        ->orWhere('instructions', 'like', $like)
                        ->orWhereHas('subject', fn ($subject) => $subject->where('name', 'like', $like)
                            ->orWhere('code', 'like', $like))
                        ->orWhereHas('schoolClass', fn ($schoolClass) => $schoolClass->where('class_name', 'like', $like)
                            ->orWhere('code', 'like', $like));

                    if (ctype_digit($search)) {
                        $matches->orWhereKey((int) $search);
                    }
                });
            })
            ->latest()
            ->paginateForIndex(15);

        return view($this->assignmentView('index'), compact('assignments'));
    }

    /**
     * Show the form for creating an assignment.
     */
    public function create(): View
    {
        return view($this->assignmentView('create'), [
            'academicYears' => AcademicYear::all(),
            'subjects' => Subject::all(),
            'schoolClasses' => SchoolClass::all(),
            'teachers' => Teacher::all(),
        ]);
    }

    /**
     * Store a new assignment.
     */
    public function store(StoreAssignmentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')
                ->store('assignments', 'public');
        }

        Assignment::create($data);

        return redirect()
            ->route('admin.assignments.index')
            ->with('success', 'Assignment created successfully.');
    }

    /**
     * Display a specific assignment.
     */
    public function show(Assignment $assignment): View
    {
        $assignment->load([
            'academicYear',
            'subject',
            'schoolClass',
            'teacher',
        ]);

        return view($this->assignmentView('show'), compact('assignment'));
    }

    /**
     * Show the form for editing an assignment.
     */
    public function edit(Assignment $assignment): View
    {
        return view('admin.assignments.edit', [
            'assignment' => $assignment,
            'academicYears' => AcademicYear::all(),
            'subjects' => Subject::all(),
            'schoolClasses' => SchoolClass::all(),
            'teachers' => Teacher::all(),
        ]);
    }

    /**
     * Update an existing assignment.
     */
    public function update(
        StoreAssignmentRequest $request,
        Assignment $assignment
    ): RedirectResponse {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            if ($assignment->attachment) {
                Storage::disk('public')->delete($assignment->attachment);
            }

            $data['attachment'] = $request->file('attachment')
                ->store('assignments', 'public');
        }

        $assignment->update($data);

        return redirect()
            ->route('admin.assignments.index')
            ->with('success', 'Assignment updated successfully.');
    }

    /**
     * Delete an assignment.
     */
    public function destroy(Assignment $assignment): RedirectResponse
    {
        if ($assignment->attachment) {
            Storage::disk('public')->delete($assignment->attachment);
        }

        $assignment->delete();

        return redirect()
            ->route('admin.assignments.index')
            ->with('success', 'Assignment deleted successfully.');
    }

    private function assignmentView(string $page): string
    {
        $area = match (true) {
            request()->routeIs('teacher.*') => 'teacher',
            request()->routeIs('student.*') => 'student',
            request()->routeIs('parent.*') => 'parent',
            default => 'admin',
        };

        return "{$area}.assignments.{$page}";
    }

    private function assignmentRoute(string $action): string
    {
        $area = match (true) {
            request()->routeIs('teacher.*') => 'teacher',
            request()->routeIs('student.*') => 'student',
            request()->routeIs('parent.*') => 'parent',
            default => 'admin',
        };

        return "{$area}.assignments.{$action}";
    }
}
