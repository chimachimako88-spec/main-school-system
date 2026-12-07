<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TimetableController extends Controller
{
    /**
     * Display all timetable lessons.
     */
    public function index(): View
    {
        $timetables = Timetable::query()
            ->with([
                'schoolClass',
                'subject',
                'teacher',
            ])
            ->orderByRaw("
                CASE day_of_week
                    WHEN 'Monday' THEN 1
                    WHEN 'Tuesday' THEN 2
                    WHEN 'Wednesday' THEN 3
                    WHEN 'Thursday' THEN 4
                    WHEN 'Friday' THEN 5
                    WHEN 'Saturday' THEN 6
                    WHEN 'Sunday' THEN 7
                    ELSE 8
                END
            ")
            ->orderBy('start_time')
            ->paginate(20)
            ->withQueryString();

        return view('admin.timetable.index', compact('timetables'));
    }

    /**
     * Show the form for creating a timetable lesson.
     */
    public function create(): View
    {
        $timetable = new Timetable;

        return view(
            'admin.timetable.form',
            $this->formData($timetable)
        );
    }

    /**
     * Store a newly created timetable lesson.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        // Ensure the selected subject belongs to the selected class.
        $this->ensureSubjectIsAssigned($data);

        // Prevent timetable scheduling conflicts.
        $this->ensureNoScheduleConflict($data);

        Timetable::create($data);

        return redirect()
            ->route('admin.timetables.index')
            ->with('success', 'Timetable lesson created successfully.');
    }

    /**
     * Display a specific timetable lesson.
     */
    public function show(Timetable $timetable): View
    {
        $timetable->load([
            'schoolClass',
            'subject',
            'teacher',
        ]);

        return view('admin.timetable.show', compact('timetable'));
    }

    /**
     * Show the form for editing a timetable lesson.
     */
    public function edit(Timetable $timetable): View
    {
        $timetable->load([
            'schoolClass',
            'subject',
            'teacher',
        ]);

        return view(
            'admin.timetable.form',
            $this->formData($timetable)
        );
    }

    /**
     * Update an existing timetable lesson.
     */
    public function update(
        Request $request,
        Timetable $timetable
    ): RedirectResponse {
        $data = $this->validatedData($request);

        // Ensure the subject is assigned to the selected class.
        $this->ensureSubjectIsAssigned($data);

        // Ignore the current lesson when checking conflicts.
        $this->ensureNoScheduleConflict($data, $timetable);

        $timetable->update($data);

        return redirect()
            ->route('admin.timetables.show', $timetable)
            ->with('success', 'Timetable lesson updated successfully.');
    }

    /**
     * Delete a timetable lesson.
     */
    public function destroy(Timetable $timetable): RedirectResponse
    {
        $timetable->delete();

        return redirect()
            ->route('admin.timetables.index')
            ->with('success', 'Timetable lesson deleted successfully.');
    }

    /**
     * Validate timetable form data.
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'school_class_id' => [
                'required',
                'integer',
                'exists:school_classes,id',
            ],

            'subject_id' => [
                'required',
                'integer',
                'exists:subjects,id',
            ],

            'teacher_id' => [
                'nullable',
                'integer',
                'exists:teachers,id',
            ],

            'day_of_week' => [
                'required',
                'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            ],

            'start_time' => [
                'required',
                'date_format:H:i',
            ],

            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],

            'room' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);
    }

    /**
     * Ensure the selected subject is assigned to the selected class.
     */
    private function ensureSubjectIsAssigned(array $data): void
    {
        $assigned = SchoolClass::query()
            ->findOrFail($data['school_class_id'])
            ->subjects()
            ->whereKey($data['subject_id'])
            ->exists();

        if (! $assigned) {
            throw ValidationException::withMessages([
                'subject_id' => 'The selected subject is not assigned to this class. Please choose an assigned subject.',
            ]);
        }
    }

    /**
     * Prevent overlapping lessons for the same class,
     * teacher, or classroom on the same day.
     */
    private function ensureNoScheduleConflict(
        array $data,
        ?Timetable $except = null
    ): void {
        $conflicts = Timetable::query()
            ->where('day_of_week', $data['day_of_week'])

            // Check overlapping lesson times.
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])

            // Ignore the current lesson during updates.
            ->when(
                $except !== null,
                fn (Builder $query) => $query->where(
                    'id',
                    '!=',
                    $except->id
                )
            )

            ->where(function (Builder $query) use ($data) {

                // Same class cannot have two lessons simultaneously.
                $query->where(
                    'school_class_id',
                    $data['school_class_id']
                );

                // Same teacher cannot teach two lessons simultaneously.
                if (! empty($data['teacher_id'])) {
                    $query->orWhere(
                        'teacher_id',
                        $data['teacher_id']
                    );
                }

                // Same classroom cannot host two lessons simultaneously.
                if (! empty($data['room'])) {
                    $query->orWhere('room', $data['room']);
                }
            })
            ->exists();

        if ($conflicts) {
            throw ValidationException::withMessages([
                'start_time' => 'There is already a timetable lesson for this class, teacher, or classroom during the selected time.',
            ]);
        }
    }

    /**
     * Prepare data required by the create and edit forms.
     */
    private function formData(Timetable $timetable): array
    {
        return [
            'timetable' => $timetable,

            'schoolClasses' => SchoolClass::query()
                ->with('subjects')
                ->orderBy('class_name')
                ->get(),

            'subjects' => Subject::query()
                ->with('schoolClasses')
                ->orderBy('name')
                ->get(),

            'teachers' => Teacher::query()
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get(),

            'days' => [
                'Monday',
                'Tuesday',
                'Wednesday',
                'Thursday',
                'Friday',
                'Saturday',
                'Sunday',
            ],
        ];
    }
}
