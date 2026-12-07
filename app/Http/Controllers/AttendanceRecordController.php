<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceRecordRequest;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceRecordController extends Controller
{
    /**
     * Display attendance records.
     */
    public function index(Request $request): View
    {
        $attendanceRecords = AttendanceRecord::with([
            'attendance.schoolClass',
            'attendance.academicYear',
            'attendance.subject',
            'student',
        ])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = trim((string) $request->query('search'));
                $like = '%'.$search.'%';

                $query->where(function ($matches) use ($like, $search): void {
                    $matches->whereHas('student', fn ($student) => $student
                        ->where('first_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('student_no', 'like', $like)
                        ->orWhere('email', 'like', $like))
                        ->orWhere('remarks', 'like', $like)
                        ->orWhereHas('attendance', fn ($attendance) => $attendance
                            ->where('attendance_date', 'like', $like)
                            ->orWhereHas('schoolClass', fn ($schoolClass) => $schoolClass
                                ->where('class_name', 'like', $like)));

                    if (ctype_digit($search)) {
                        $matches->orWhereKey((int) $search);
                    }
                });
            })
            ->latest()
            ->paginateForIndex(15);

        return view(
            'admin.attendance-record.index',
            compact('attendanceRecords')
        );
    }

    /**
     * Show the form for creating an attendance record.
     */
    public function create(): View
    {
        return view('admin.attendance-record.create', [
            'academicYears' => AcademicYear::orderByDesc('id')->get(),

            'schoolClasses' => SchoolClass::orderBy('class_name')->get(),

            'subjects' => Subject::with('assignments:id,subject_id,school_class_id')
                ->orderBy('name')
                ->get(),

            'attendances' => Attendance::with('schoolClass')
                ->latest('attendance_date')
                ->get(),

            'students' => Student::orderBy('first_name')->get(),
        ]);
    }

    /**
     * Store a new attendance record.
     */
    public function store(
        AttendanceRecordRequest $request
    ): RedirectResponse {
        AttendanceRecord::create($request->validated());

        return redirect()
            ->route('admin.attendance-records.index')
            ->with('success', 'Attendance record created successfully.');
    }

    /**
     * Display a specific attendance record.
     */
    public function show(AttendanceRecord $attendanceRecord): View
    {
        $attendanceRecord->load([
            'attendance.schoolClass',
            'attendance.academicYear',
            'attendance.subject',
            'student',
        ]);

        return view(
            'admin.attendance-record.show',
            compact('attendanceRecord')
        );
    }

    /**
     * Show the edit form.
     */
    public function edit(AttendanceRecord $attendanceRecord): View
    {
        return view('admin.attendance-record.edit', [
            'attendanceRecord' => $attendanceRecord,

            'attendances' => Attendance::with('schoolClass')
                ->latest('attendance_date')
                ->get(),

            'students' => Student::orderBy('first_name')->get(),
        ]);
    }

    /**
     * Update an attendance record.
     */
    public function update(
        AttendanceRecordRequest $request,
        AttendanceRecord $attendanceRecord
    ): RedirectResponse {
        $attendanceRecord->update($request->validated());

        return redirect()
            ->route('admin.attendance-records.index')
            ->with('success', 'Attendance record updated successfully.');
    }

    /**
     * Delete an attendance record.
     */
    public function destroy(
        AttendanceRecord $attendanceRecord
    ): RedirectResponse {
        $attendanceRecord->delete();

        return redirect()
            ->route('admin.attendance-records.index')
            ->with('success', 'Attendance record deleted successfully.');
    }
}
