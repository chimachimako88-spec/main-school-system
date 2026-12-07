<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Attendance;
use App\Models\ParentGuardian;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParentAttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $parent = ParentGuardian::where('user_id', auth()->id())->first();

        abort_if($parent === null, 403, 'No parent profile is linked to your account.');

        $children = Student::with('schoolClass')
            ->where('parent_guardian_id', $parent->id)
            ->orderBy('first_name')
            ->get();

        $childIds = $children->pluck('id');

        $query = AttendanceRecord::with(['student.schoolClass', 'attendance'])
            ->whereIn('student_id', $childIds);

        // The child filter only accepts this parent's own children.
        if ($request->filled('student_id') && $childIds->contains($request->integer('student_id'))) {
            $query->where('student_id', $request->integer('student_id'));
        }

        $status = strtolower($request->string('status')->toString());

        if (in_array($status, ['present', 'absent', 'late', 'excused'], true)) {
            $query->whereRaw('LOWER(status) = ?', [$status]);
        }

        if ($request->filled('from_date')) {
            $query->whereHas('attendance', fn ($attendance) => $attendance
                ->whereDate('attendance_date', '>=', $request->input('from_date')));
        }

        if ($request->filled('to_date')) {
            $query->whereHas('attendance', fn ($attendance) => $attendance
                ->whereDate('attendance_date', '<=', $request->input('to_date')));
        }

        // Counts for everything that matches the filters, not just this page.
        $count = fn (string $s) => (clone $query)->whereRaw('LOWER(status) = ?', [$s])->count();

        $present = $count('present');
        $absent = $count('absent');
        $late = $count('late');
        $counted = $present + $absent + $late;

        return view('parent.attendances.index', [
            'records' => $query
                ->orderByDesc(Attendance::select('attendance_date')
                    ->whereColumn('attendances.id', 'attendance_records.attendance_id'))
                ->paginateForIndex(20)
                ->withQueryString(),
            'children' => $children,
            'presentCount' => $present,
            'absentCount' => $absent,
            'lateCount' => $late,
            // Late still counts as attended.
            'attendanceRate' => $counted > 0 ? round(($present + $late) / $counted * 100, 1) : 0,
        ]);
    }
}
