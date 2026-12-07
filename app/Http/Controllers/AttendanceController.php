<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AttendanceRecordStatus;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Display attendance records.
     */
    public function index(Request $request): View
    {
        $attendances = Attendance::with([
            'schoolClass',
            'academicYear',
            'records.student',
        ])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = trim((string) $request->query('search'));
                $like = '%'.$search.'%';

                $query->where(function ($matches) use ($like, $search): void {
                    $matches->whereHas('schoolClass', fn ($schoolClass) => $schoolClass
                        ->where('class_name', 'like', $like)
                        ->orWhere('code', 'like', $like))
                        ->orWhereHas('academicYear', fn ($year) => $year->where('name', 'like', $like))
                        ->orWhereHas('subject', fn ($subject) => $subject
                            ->where('name', 'like', $like)
                            ->orWhere('code', 'like', $like))
                        ->orWhere('attendance_date', 'like', $like);

                    if (ctype_digit($search)) {
                        $matches->orWhereKey((int) $search);
                    }
                });
            })
            ->latest('attendance_date')
            ->paginateForIndex(15);

        return view('admin.attendances.index', compact('attendances'));
    }

    /**
     * Show the create attendance form.
     */
    public function create(): View
    {
        return view('admin.attendances.create', $this->formData());
    }

    /**
     * Save attendance and student records.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'attendance_date' => ['required', 'date', 'before_or_equal:today'],
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'records' => ['required', 'array', 'min:1'],
            'records.*.student_id' => ['required', 'integer', 'distinct'],
            'records.*.status' => ['required', 'string'],
            'records.*.remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->validateStatuses($validated['records']);

        $studentIds = collect($validated['records'])
            ->pluck('student_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $enrolledStudentIds = $this->studentsForClass(
            (int) $validated['school_class_id'],
            (int) $validated['academic_year_id']
        )
            ->pluck('id')
            ->map(fn ($id) => (int) $id);

        if ($studentIds->diff($enrolledStudentIds)->isNotEmpty()) {
            throw ValidationException::withMessages([
                'records' => 'One or more students do not belong to the selected class and academic year.',
            ]);
        }

        DB::transaction(function () use ($validated, $studentIds): void {
            $attendance = Attendance::create([
                'academic_year_id' => $validated['academic_year_id'],
                'school_class_id' => $validated['school_class_id'],
                'attendance_date' => $validated['attendance_date'],
                'subject_id' => $validated['subject_id'] ?? null,
            ]);

            foreach ($studentIds as $studentId) {
                $record = collect($validated['records'])->first(
                    fn ($item) => (int) $item['student_id'] === $studentId
                );

                AttendanceRecord::create([
                    'attendance_id' => $attendance->id,
                    'student_id' => $studentId,
                    'status' => $record['status'],
                    'remarks' => $record['remarks'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('admin.attendances.index')
            ->with('success', 'Attendance recorded successfully.');
    }

    /**
     * Display an attendance record.
     */
    public function show(Attendance $attendance): View
    {
        $attendance->load([
            'schoolClass',
            'academicYear',
            'records.student',
        ]);

        return view('admin.attendances.show', compact('attendance'));
    }

    /**
     * Show the edit attendance form.
     */
    public function edit(Attendance $attendance): View
    {
        $academicYears = AcademicYear::orderByDesc('id')->get();

        $schoolClasses = SchoolClass::orderBy('class_name')->get();

        $subjects = Subject::orderBy('name')->get();

        $students = Student::query()
            ->leftJoin(
                'student_enrollments',
                'students.student_enrollment_id',
                '=',
                'student_enrollments.id'
            )
            ->select('students.*')
            ->selectRaw(
                'COALESCE(students.school_class_id, student_enrollments.school_class_id)
            as attendance_class_id'
            )
            ->selectRaw(
                'COALESCE(students.academic_year_id, student_enrollments.academic_year_id)
            as attendance_academic_year_id'
            )
            ->orderBy('students.last_name')
            ->orderBy('students.first_name')
            ->get();

        $attendance->load([
            'attendanceRecords.student',
        ]);

        return view('admin.attendances.edit', compact(
            'attendance',
            'academicYears',
            'schoolClasses',
            'subjects',
            'students'
        ));
    }

    /**
     * Update attendance and its student records.
     */
    public function update(
        Request $request,
        Attendance $attendance
    ): RedirectResponse {
        $validated = $request->validate([
            'attendance_date' => ['required', 'date', 'before_or_equal:today'],
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'records' => ['required', 'array', 'min:1'],
            'records.*.student_id' => ['required', 'integer', 'distinct'],
            'records.*.status' => ['required', 'string'],
            'records.*.remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->validateStatuses($validated['records']);

        $studentIds = collect($validated['records'])
            ->pluck('student_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $enrolledStudentIds = $this->studentsForClass(
            (int) $validated['school_class_id'],
            (int) $validated['academic_year_id']
        )
            ->pluck('id')
            ->map(fn ($id) => (int) $id);

        if ($studentIds->diff($enrolledStudentIds)->isNotEmpty()) {
            throw ValidationException::withMessages([
                'records' => 'One or more students do not belong to the selected class and academic year.',
            ]);
        }

        DB::transaction(function () use (
            $attendance,
            $validated,
            $studentIds,
        ): void {
            $attendance->update([
                'academic_year_id' => $validated['academic_year_id'],
                'school_class_id' => $validated['school_class_id'],
                'attendance_date' => $validated['attendance_date'],
                'subject_id' => $validated['subject_id'] ?? null,
            ]);

            $attendance->records()->delete();

            foreach ($studentIds as $studentId) {
                $record = collect($validated['records'])->first(
                    fn ($item) => (int) $item['student_id'] === $studentId
                );

                AttendanceRecord::create([
                    'attendance_id' => $attendance->id,
                    'student_id' => $studentId,
                    'status' => $record['status'],
                    'remarks' => $record['remarks'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('admin.attendances.index')
            ->with('success', 'Attendance updated successfully.');
    }

    /**
     * Delete attendance and its student records.
     */
    public function destroy(Attendance $attendance): RedirectResponse
    {
        DB::transaction(function () use ($attendance): void {
            $attendance->records()->delete();
            $attendance->delete();
        });

        return redirect()
            ->route('admin.attendances.index')
            ->with('success', 'Attendance deleted successfully.');
    }

    /**
     * Data required by the create/edit forms.
     */
    private function formData(): array
    {
        return [
            'academicYears' => AcademicYear::query()
                ->orderByDesc('id')
                ->get(),

            'classes' => SchoolClass::query()
                ->orderBy('class_name')
                ->get(),

            'subjects' => Subject::query()
                ->orderBy('name')
                ->get(),

            'students' => $this->allEnrolledStudents(),
        ];
    }

    /**
     * Retrieve students with their enrollment class and academic year.
     */
    private function allEnrolledStudents()
    {
        return Student::query()
            ->leftJoin(
                'student_enrollments',
                'students.student_enrollment_id',
                '=',
                'student_enrollments.id'
            )
            ->select([
                'students.*',
            ])
            ->selectRaw(
                'COALESCE(students.school_class_id, student_enrollments.school_class_id) as attendance_class_id'
            )
            ->selectRaw(
                'COALESCE(students.academic_year_id, student_enrollments.academic_year_id) as attendance_academic_year_id'
            )
            ->orderBy('students.last_name')
            ->orderBy('students.first_name')
            ->get();
    }

    /**
     * Retrieve students enrolled in a particular class and academic year.
     */
    private function studentsForClass(int $classId, int $academicYearId)
    {
        return Student::query()
            ->leftJoin(
                'student_enrollments',
                'students.student_enrollment_id',
                '=',
                'student_enrollments.id'
            )
            ->whereRaw(
                'COALESCE(students.school_class_id, student_enrollments.school_class_id) = ?',
                [$classId]
            )
            ->whereRaw(
                'COALESCE(students.academic_year_id, student_enrollments.academic_year_id) = ?',
                [$academicYearId]
            )
            ->select([
                'students.*',
            ])
            ->selectRaw(
                'COALESCE(students.school_class_id, student_enrollments.school_class_id) as attendance_class_id'
            )
            ->selectRaw(
                'COALESCE(students.academic_year_id, student_enrollments.academic_year_id) as attendance_academic_year_id'
            )
            ->orderBy('students.last_name')
            ->orderBy('students.first_name')
            ->get();
    }

    /**
     * Validate submitted attendance statuses against the enum.
     */
    private function validateStatuses(array $records): void
    {
        $allowedStatuses = array_map(
            fn (AttendanceRecordStatus $status) => $status->value,
            AttendanceRecordStatus::cases()
        );

        $errors = [];

        foreach ($records as $key => $record) {
            if (! in_array($record['status'] ?? null, $allowedStatuses, true)) {
                $errors["records.{$key}.status"] =
                    'Select a valid attendance status.';
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }
}
