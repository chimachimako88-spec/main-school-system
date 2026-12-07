<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AdmissionStatus;
use App\Enums\Gender;
use App\Enums\StudentStatus;
use App\Http\Requests\StudentRequest;
use App\Models\AcademicYear;
use App\Models\ParentGuardian;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use App\Support\IdentifierGenerator;
use App\Support\UsernameGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Display and filter students.
     */
    public function index(Request $request): View
    {
        $students = Student::query()
            ->with([
                'user',
                'academicYear',
                'schoolClass.teacher',
                'parentGuardian',
                'enrollment',
            ])
            ->search($request->input('search'))
            ->when(
                $request->filled('academic_year_id'),
                fn (Builder $query) => $query->inAcademicYear(
                    $request->integer('academic_year_id')
                )
            )
            ->when(
                $request->filled('school_class_id'),
                fn (Builder $query) => $query->inClass(
                    $request->integer('school_class_id')
                )
            )
            ->when(
                $request->filled('status'),
                fn (Builder $query) => $query->where(
                    'status',
                    $request->input('status')
                )
            )
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginateForIndex(100)
            ->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'academicYears' => AcademicYear::orderByDesc('id')->get(),
            'schoolClasses' => SchoolClass::with('teacher')
                ->orderBy('class_name')
                ->get(),
            'statuses' => StudentStatus::cases(),
        ]);
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        return view('admin.students.create', $this->formData());
    }

    /**
     * Store a student and synchronize their class assignment.
     */
    public function store(StudentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        do {
            $studentNumber = IdentifierGenerator::random(
                new Student,
                'student_no',
                'STU',
                8
            );
        } while (
            Student::query()->where('student_no', $studentNumber)->exists()
            || User::query()->where('username', $studentNumber)->exists()
        );

        $data['student_no'] = $studentNumber;
        $linkedUser = isset($data['user_id'])
            ? User::query()->findOrFail($data['user_id'])
            : null;
        $data['username'] = $linkedUser !== null
            && UsernameGenerator::matchesName(
                (string) $linkedUser->username,
                $data['first_name'],
                $data['last_name'],
            )
            && ! Student::query()->where('username', $linkedUser->username)->exists()
                ? $linkedUser->username
                : UsernameGenerator::forName($data['first_name'], $data['last_name']);

        $data = $this->synchronizeClassAssignment($data);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('student-photos', 'public');
        }

        DB::transaction(function () use ($data, $linkedUser): void {
            $student = Student::create($data);

            if ($linkedUser !== null && $linkedUser->username !== $student->username) {
                $linkedUser->update(['username' => $student->username]);
            }

            $this->synchronizeEnrollmentAssignment($student);
        });

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student created and class assignment saved successfully.');
    }

    /**
     * Display a student.
     */
    public function show(Student $student): View
    {
        $student->load([
            'user',
            'admission',
            'enrollment.academicYear',
            'enrollment.schoolClass.teacher',
            'academicYear',
            'schoolClass.teacher',
            'parentGuardian',
            'fees',
            'invoices',
            'payments',
            'reportCards',
        ]);

        return view('admin.students.show', compact('student'));
    }

    /**
     * Show the edit form.
     */
    public function edit(Student $student): View
    {
        return view('admin.students.edit', array_merge(
            $this->formData($student),
            ['student' => $student]
        ));
    }

    /**
     * Update a student and synchronize their class assignment.
     */
    public function update(
        StudentRequest $request,
        Student $student
    ): RedirectResponse {
        $data = $request->validated();

        // Never change a generated student number during an update.
        unset($data['student_no'], $data['username']);
        $linkedUser = isset($data['user_id'])
            ? User::query()->findOrFail($data['user_id'])
            : null;
        $linkedUserUsernameIsAvailable = $linkedUser !== null
            && UsernameGenerator::matchesName(
                (string) $linkedUser->username,
                $data['first_name'] ?? $student->first_name,
                $data['last_name'] ?? $student->last_name,
            )
            && ! Student::query()
                ->where('username', $linkedUser->username)
                ->where($student->getKeyName(), '!=', $student->getKey())
                ->exists();
        $data['username'] = $linkedUser !== null
            && $linkedUserUsernameIsAvailable
                ? $linkedUser->username
                : ($linkedUser !== null
                    ? UsernameGenerator::forName(
                        $data['first_name'] ?? $student->first_name,
                        $data['last_name'] ?? $student->last_name,
                    )
                    : $student->username);

        $data = $this->synchronizeClassAssignment($data);

        $oldPhoto = $student->photo;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('student-photos', 'public');
        }

        DB::transaction(function () use ($student, $data, $linkedUser): void {
            $student->update($data);

            if ($linkedUser !== null && $linkedUser->username !== $student->username) {
                $linkedUser->update(['username' => $student->username]);
            }

            $this->synchronizeEnrollmentAssignment($student);
        });

        if ($request->hasFile('photo') && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('admin.students.show', $student)
            ->with('success', 'Student and class assignment updated successfully.');
    }

    /**
     * Delete a student only when dependent records permit deletion.
     */
    public function destroy(Student $student): RedirectResponse
    {
        $hasRelatedRecords =
            $student->fees()->exists()
            || $student->invoices()->exists()
            || $student->payments()->exists()
            || $student->reportCards()->exists();

        if ($hasRelatedRecords) {
            return redirect()
                ->route('admin.students.index')
                ->with(
                    'error',
                    'This student cannot be deleted because financial or report-card records are linked to the student.'
                );
        }

        $photo = $student->photo;

        DB::transaction(function () use ($student): void {
            $student->delete();
        });

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Class Assignment
    |--------------------------------------------------------------------------
    */

    /**
     * Keep the student's class, academic year, section and enrollment
     * consistent when an enrollment or class is selected.
     *
     * Existing enrollment records are reused; this method does not create
     * new enrollment records.
     */
    private function synchronizeClassAssignment(array $data): array
    {
        if (! empty($data['student_enrollment_id'])) {
            $enrollment = StudentEnrollment::query()
                ->with('schoolClass')
                ->findOrFail($data['student_enrollment_id']);

            if (! $enrollment->schoolClass) {
                throw ValidationException::withMessages([
                    'student_enrollment_id' => 'The selected enrollment does not have an assigned class.',
                ]);
            }

            $data['admission_id'] = $enrollment->admission_id;
            $data['school_class_id'] = $enrollment->school_class_id;
            $data['academic_year_id'] = $enrollment->academic_year_id;
            $data['section'] = $enrollment->section;

            if ($enrollment->parent_guardian_id) {
                $data['parent_guardian_id'] =
                    $enrollment->parent_guardian_id;
            }

            return $data;
        }

        if (! empty($data['school_class_id'])) {
            $schoolClass = SchoolClass::query()
                ->findOrFail($data['school_class_id']);

            if (
                ! empty($data['academic_year_id'])
                && (int) $data['academic_year_id']
                    !== (int) $schoolClass->academic_year_id
            ) {
                throw ValidationException::withMessages([
                    'academic_year_id' => 'The selected academic year does not match the selected class.',
                ]);
            }

            // Use the academic year associated with the selected class.
            $data['academic_year_id'] = $schoolClass->academic_year_id;

            // Use the class section when no section was submitted.
            if (empty($data['section'])) {
                $data['section'] = $schoolClass->section;
            }
        }

        return $data;
    }

    /**
     * Keep an existing enrollment aligned with the student's class assignment.
     */
    private function synchronizeEnrollmentAssignment(Student $student): void
    {
        $enrollment = null;

        if ($student->admission_id !== null && $student->academic_year_id !== null) {
            $enrollment = StudentEnrollment::query()
                ->where('admission_id', $student->admission_id)
                ->where('academic_year_id', $student->academic_year_id)
                ->first();
        }

        if ($enrollment === null) {
            $currentEnrollment = $student->enrollment;

            if (
                $currentEnrollment !== null
                && (int) $currentEnrollment->academic_year_id
                    === (int) $student->academic_year_id
            ) {
                $enrollment = $currentEnrollment;
            }
        }

        if ($enrollment === null) {
            return;
        }

        $enrollment->update([
            'school_class_id' => $student->school_class_id,
            'academic_year_id' => $student->academic_year_id,
            'section' => $student->section,
        ]);

        if ($student->student_enrollment_id !== $enrollment->id) {
            $student->update([
                'student_enrollment_id' => $enrollment->id,
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Form Data
    |--------------------------------------------------------------------------
    */

    /**
     * Data shared by the create and edit forms.
     */
    private function formData(?Student $student = null): array
    {
        $linkedUserIds = Student::query()
            ->whereNotNull('user_id')
            ->when(
                $student,
                fn (Builder $query) => $query->where(
                    'id',
                    '!=',
                    $student->id
                )
            )
            ->select('user_id');

        $usersQuery = User::query()
            ->where('role', 'student')
            ->with([
                'studentEnrollments' => fn ($query) => $query
                    ->active()
                    ->whereHas(
                        'admission',
                        fn (Builder $admissionQuery) => $admissionQuery
                            ->where('status', AdmissionStatus::Approved->value)
                    )
                    ->with('admission')
                    ->orderByDesc('id'),
            ])
            ->where(function (Builder $query) use (
                $linkedUserIds,
                $student
            ): void {
                $query->whereNotIn('id', $linkedUserIds);

                if ($student?->user_id) {
                    $query->orWhere('id', $student->user_id);
                }
            })
            ->orderBy('first_name');

        return [
            'users' => $usersQuery->get(),

            'academicYears' => AcademicYear::orderByDesc('id')
                ->get(),

            'schoolClasses' => SchoolClass::with([
                'academicYear',
                'teacher',
            ])
                ->orderBy('class_name')
                ->get(),

            'enrollments' => StudentEnrollment::with([
                'academicYear',
                'schoolClass',
                'parentGuardian',
            ])
                ->orderByDesc('id')
                ->get(),

            'parentGuardians' => ParentGuardian::orderBy('first_name')
                ->get(),

            'genders' => Gender::cases(),
            'statuses' => StudentStatus::cases(),
        ];
    }
}
