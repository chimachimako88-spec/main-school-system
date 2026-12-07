<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\ParentGuardian;
use App\Models\Student;
use App\Models\SubjectResult;
use BackedEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class ParentChildController extends Controller
{
    public function index(): View
    {
        $students = $this->ownChildren()->with('schoolClass')->orderBy('first_name')->get();
        $ids = $students->pluck('id');

        $results = SubjectResult::whereIn('student_id', $ids)->get()->groupBy('student_id');
        $attendance = AttendanceRecord::whereIn('student_id', $ids)->get()->groupBy('student_id');

        $children = $students->map(function ($student) use ($results, $attendance) {
            $scores = $results->get($student->id, collect())->pluck('score')->filter(fn ($s) => is_numeric($s));

            $records = $attendance->get($student->id, collect());
            $status = fn ($r) => strtolower((string) $r->getRawOriginal('status'));
            $present = $records->filter(fn ($r) => $status($r) === 'present')->count();
            $absent = $records->filter(fn ($r) => $status($r) === 'absent')->count();

            $gender = $student->gender instanceof BackedEnum ? $student->gender->value : $student->gender;
            $state = $student->status instanceof BackedEnum ? $student->status->value : ($student->status ?? 'Active');

            return [
                'student' => $student,
                'average' => $scores->isNotEmpty() ? round((float) $scores->avg(), 1) : 0,
                'attendance' => ($present + $absent) > 0 ? round($present / ($present + $absent) * 100, 1) : 0,
                'gender' => $gender ? ucfirst((string) $gender) : '—',
                'status' => ucfirst((string) $state),
            ];
        });

        return view('parent.children.children', [
            'children' => $children,
            'classes' => $students->map(fn ($s) => $s->schoolClass?->name)->filter()->unique()->sort()->values(),
            'averageAttendance' => $children->isNotEmpty() ? round($children->avg('attendance'), 1) : 0,
        ]);
    }

    public function show(int $student): View
    {
        // Only finds the student if they belong to this parent; otherwise 404.
        $child = $this->ownChildren()->with('schoolClass')->findOrFail($student);

        return view('parent.children.show', ['child' => $child]);
    }

    /**
     * Query limited to the signed-in parent's own children.
     */
    private function ownChildren(): Builder
    {
        $parent = ParentGuardian::where('user_id', auth()->id())->first();

        abort_if($parent === null, 403, 'No parent profile is linked to your account.');

        return Student::where('parent_guardian_id', $parent->id);
    }
}
