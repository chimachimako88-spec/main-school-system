<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceReportRequest;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\AttendanceReport;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AttendanceReportController extends Controller
{
    /**
     * Display all attendance reports.
     */
    public function index(): View
    {
        $attendanceReports = AttendanceReport::with([
            'academicYear',
            'schoolClass',
        ])
            ->latest()
            ->paginateForIndex(15);

        return view(
            'admin.attendanceReport.index',
            compact('attendanceReports')
        );
    }

    /**
     * Show the form for creating an attendance report.
     */
    public function create(): View
    {
        return view('admin.attendanceReport.create', [
            'academicYears' => AcademicYear::orderByDesc('id')->get(),
            'schoolClasses' => SchoolClass::orderBy('class_name')->get(),
        ]);
    }

    /**
     * Store a new attendance report.
     */
    public function store(
        AttendanceReportRequest $request
    ): RedirectResponse {
        AttendanceReport::create($request->validated());

        return redirect()
            ->route('admin.attendanceReport.index')
            ->with('success', 'Attendance report created successfully.');
    }

    /**
     * Display a specific attendance report.
     */
    public function show(AttendanceReport $attendanceReport): View
    {
        $attendanceReport->load([
            'academicYear',
            'schoolClass',
        ]);

        $attendanceSessions = Attendance::query()
            ->with(['records.student.enrollment'])
            ->where('academic_year_id', $attendanceReport->academic_year_id)
            ->where('school_class_id', $attendanceReport->school_class_id)
            ->whereBetween('attendance_date', [
                $attendanceReport->start_date,
                $attendanceReport->end_date,
            ])
            ->orderBy('attendance_date')
            ->get();

        $attendanceRecords = $attendanceSessions
            ->flatMap(fn (Attendance $attendance) => $attendance->records)
            ->filter(function ($record) use ($attendanceReport): bool {
                if (! $attendanceReport->section) {
                    return true;
                }

                $studentSection = $record->student?->section
                    ?? $record->student?->enrollment?->section;

                return (string) $studentSection === (string) $attendanceReport->section;
            })
            ->values();

        $statusOf = static function ($record): string {
            $status = $record->status;

            return strtolower($status instanceof \BackedEnum ? $status->value : (string) $status);
        };

        $studentAttendance = $attendanceRecords
            ->groupBy('student_id')
            ->map(function ($records) use ($statusOf): array {
                $student = $records->first()->student;
                $present = $records->filter(fn ($record) => $statusOf($record) === 'present')->count();
                $absent = $records->filter(fn ($record) => $statusOf($record) === 'absent')->count();
                $late = $records->filter(fn ($record) => $statusOf($record) === 'late')->count();
                $excused = $records->filter(fn ($record) => $statusOf($record) === 'excused')->count();
                $total = $records->count();

                return [
                    'student' => $student,
                    'present' => $present,
                    'absent' => $absent,
                    'late' => $late,
                    'excused' => $excused,
                    'total' => $total,
                    'rate' => $total > 0 ? round((($present + $late) / $total) * 100, 1) : 0,
                ];
            })
            ->sortBy(fn (array $summary) => strtolower(
                trim(($summary['student']?->last_name ?? '').' '.($summary['student']?->first_name ?? ''))
            ))
            ->values();

        $totalStudents = $studentAttendance->count();
        $totalPresent = $attendanceRecords->filter(fn ($record) => $statusOf($record) === 'present')->count();
        $totalAbsent = $attendanceRecords->filter(fn ($record) => $statusOf($record) === 'absent')->count();
        $totalLate = $attendanceRecords->filter(fn ($record) => $statusOf($record) === 'late')->count();
        $totalExcused = $attendanceRecords->filter(fn ($record) => $statusOf($record) === 'excused')->count();
        $totalMarked = $attendanceRecords->count();
        $attendanceRate = $totalMarked > 0
            ? round((($totalPresent + $totalLate) / $totalMarked) * 100, 1)
            : 0;

        return view(
            'admin.attendanceReport.show',
            compact(
                'attendanceReport',
                'attendanceSessions',
                'studentAttendance',
                'totalStudents',
                'totalPresent',
                'totalAbsent',
                'totalLate',
                'totalExcused',
                'attendanceRate'
            )
        );
    }

    /**
     * Show the form for editing an attendance report.
     */
    public function edit(AttendanceReport $attendanceReport): View
    {
        return view('admin.attendanceReport.edit', [
            'attendanceReport' => $attendanceReport,
            'academicYears' => AcademicYear::orderByDesc('id')->get(),
            'schoolClasses' => SchoolClass::orderBy('class_name')->get(),
        ]);
    }

    /**
     * Update an existing attendance report.
     */
    public function update(
        AttendanceReportRequest $request,
        AttendanceReport $attendanceReport
    ): RedirectResponse {
        $attendanceReport->update($request->validated());

        return redirect()
            ->route('admin.attendanceReport.index')
            ->with('success', 'Attendance report updated successfully.');
    }

    /**
     * Delete an attendance report.
     */
    public function destroy(
        AttendanceReport $attendanceReport
    ): RedirectResponse {
        $attendanceReport->delete();

        return redirect()
            ->route('admin.attendanceReport.index')
            ->with('success', 'Attendance report deleted successfully.');
    }
}
