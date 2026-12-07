<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AdmissionStatus;
use App\Enums\StudentEnrollmentStatus;
use App\Http\Requests\StudentEnrollmentRequest;
use App\Models\AcademicYear;
use App\Models\Admission;
use App\Models\ParentGuardian;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentEnrollmentController extends Controller
{
    public function index(): View
    {
        $enrollments = StudentEnrollment::query()
            ->with([
                'admission.students.user',
                'academicYear',
                'schoolClass.teacher',
                'parentGuardian',
                'student.user',
                'user',
            ])
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query
                        ->where('enrollment_no', 'like', "%{$search}%")
                        ->orWhere('previous_school', 'like', "%{$search}%");
                });
            })
            ->when(
                request('academic_year_id'),
                fn ($query, $yearId) => $query->where(
                    'academic_year_id',
                    $yearId
                )
            )
            ->when(
                request('school_class_id'),
                fn ($query, $classId) => $query->where(
                    'school_class_id',
                    $classId
                )
            )
            ->when(
                request('admission_id'),
                fn ($query, $admissionId) => $query->where(
                    'admission_id',
                    $admissionId
                )
            )
            ->when(
                request('status'),
                fn ($query, $status) => $query->where('status', $status)
            )
            ->latest()
            ->paginateForIndex(100)
            ->withQueryString();

        return view('admin.studentEnrollment.index', [
            'enrollments' => $enrollments,

            'academicYears' => AcademicYear::query()
                ->orderByDesc('id')
                ->get(),

            'classes' => SchoolClass::query()
                ->with(['academicYear', 'teacher'])
                ->orderBy('class_name')
                ->get(),

            'statuses' => StudentEnrollmentStatus::cases(),
        ]);
    }

    public function create(): View
    {
        $formData = $this->formData();
        $activeYears = AcademicYear::active()->limit(2)->get();
        $admissions = $activeYears->count() === 1
            ? Admission::query()
                ->with(['schoolClass', 'academicYear'])
                ->pending()
                ->where('academic_year_id', $activeYears->first()->id)
                ->whereDoesntHave('enrollments')
                ->orderByDesc('id')
                ->get()
            : collect();
        $selectedAdmissionId = request()->integer('admission_id') ?: null;

        if ($selectedAdmissionId && ! $admissions->contains('id', $selectedAdmissionId)) {
            $selectedAdmissionId = null;
        }

        $selectedAdmission = $admissions->firstWhere('id', $selectedAdmissionId);

        return view('admin.studentEnrollment.create', array_merge($formData, [
            'admissions' => $admissions,
            'selectedAdmissionId' => $selectedAdmissionId,
            'selectedAdmission' => $selectedAdmission,
        ]));
    }

    public function store(
        StudentEnrollmentRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $parentDetails = array_intersect_key($data, array_flip([
                'parent_name',
                'parent_phone',
                'parent_email',
                'relationship',
            ]));

            $admission = Admission::query()
                ->whereKey($data['admission_id'])
                ->lockForUpdate()
                ->first();

            if ($admission === null || $admission->status !== AdmissionStatus::Pending) {
                throw ValidationException::withMessages([
                    'admission_id' => 'Only pending admission applications can be enrolled.',
                ]);
            }

            if ($parentDetails !== []) {
                $admission->update($parentDetails);
            }

            unset(
                $data['parent_name'],
                $data['parent_phone'],
                $data['parent_email'],
                $data['relationship'],
            );

            $data['status'] = StudentEnrollmentStatus::Pending;
            $data['enrollment_no'] = $this->generateEnrollmentNumber();

            $enrollment = StudentEnrollment::create($data);
            $this->synchronizeStudentAssignment($enrollment);
        });

        return redirect()
            ->route('admin.studentEnrollment.index')
            ->with('success', 'Enrollment submitted for approval. The linked admission will be approved after this enrollment is approved.');
    }

    public function approve(StudentEnrollment $student_enrollment): RedirectResponse
    {
        $approved = DB::transaction(function () use ($student_enrollment): bool {
            $enrollment = StudentEnrollment::query()
                ->whereKey($student_enrollment->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (! $enrollment->isPending()) {
                return false;
            }

            $admission = $enrollment->admission_id
                ? Admission::query()
                    ->whereKey($enrollment->admission_id)
                    ->lockForUpdate()
                    ->first()
                : null;

            if ($admission?->status === AdmissionStatus::Rejected) {
                return false;
            }

            $enrollment->update([
                'status' => StudentEnrollmentStatus::Active,
            ]);

            if ($admission?->status === AdmissionStatus::Pending) {
                $admission->update([
                    'status' => AdmissionStatus::Approved,
                ]);
            }

            return true;
        });

        if (! $approved) {
            return back()->with('error', 'Only a pending enrollment with a non-rejected admission can be approved.');
        }

        return redirect()
            ->route('admin.studentEnrollment.index')
            ->with('success', 'Enrollment approved and the admission status updated.');
    }

    public function reject(StudentEnrollment $student_enrollment): RedirectResponse
    {
        $rejected = DB::transaction(function () use ($student_enrollment): bool {
            $enrollment = StudentEnrollment::query()
                ->whereKey($student_enrollment->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (! $enrollment->isPending()) {
                return false;
            }

            $admission = $enrollment->admission_id
                ? Admission::query()
                    ->whereKey($enrollment->admission_id)
                    ->lockForUpdate()
                    ->first()
                : null;

            if ($admission?->status === AdmissionStatus::Approved) {
                return false;
            }

            $enrollment->update([
                'status' => StudentEnrollmentStatus::Cancelled,
            ]);

            if ($admission?->status === AdmissionStatus::Pending) {
                $admission->update([
                    'status' => AdmissionStatus::Rejected,
                ]);
            }

            return true;
        });

        if (! $rejected) {
            return back()->with('error', 'Only a pending enrollment with a non-approved admission can be rejected.');
        }

        return redirect()
            ->route('admin.studentEnrollment.index')
            ->with('success', 'Enrollment rejected and the admission status updated.');
    }

    public function show(
        StudentEnrollment $student_enrollment
    ): View {
        $student_enrollment->load([
            'admission',
            'academicYear',
            'schoolClass.teacher',
            'parentGuardian',
            'student',
        ]);

        return view('admin.studentEnrollment.show', [
            'enrollment' => $student_enrollment,
        ]);
    }

    public function edit(
        StudentEnrollment $student_enrollment
    ): View {
        $student_enrollment->load([
            'admission',
            'academicYear',
            'schoolClass.teacher',
            'parentGuardian',
            'student',
        ]);

        return view(
            'admin.studentEnrollment.edit',
            array_merge(
                [
                    'enrollment' => $student_enrollment,
                ],
                $this->formData()
            )
        );
    }

    public function update(
        StudentEnrollmentRequest $request,
        StudentEnrollment $student_enrollment
    ): RedirectResponse {
        $data = $request->validated();

        // The enrollment number must remain unchanged during an update.
        unset($data['enrollment_no']);

        DB::transaction(function () use ($student_enrollment, $data): void {
            $student_enrollment->update($data);
            $this->synchronizeStudentAssignment($student_enrollment);
        });

        return redirect()
            ->route('admin.studentEnrollment.index')
            ->with('success', 'Student enrollment updated successfully.');
    }

    public function destroy(
        StudentEnrollment $student_enrollment
    ): RedirectResponse {
        if ($student_enrollment->student()->exists()) {
            return back()->with(
                'error',
                'This enrollment is linked to a student record and cannot be deleted.'
            );
        }

        if (! $student_enrollment->isPending()) {
            return back()->with(
                'error',
                'Only pending enrollments without a linked student can be deleted.'
            );
        }

        $student_enrollment->delete();

        return redirect()
            ->route('admin.studentEnrollment.index')
            ->with('success', 'Student enrollment deleted successfully.');
    }

    /**
     * Keep a linked student in the class assigned to their enrollment.
     */
    private function synchronizeStudentAssignment(
        StudentEnrollment $enrollment
    ): void {
        $student = Student::query()
            ->where('student_enrollment_id', $enrollment->id)
            ->first();

        if ($student === null && $enrollment->admission_id !== null) {
            $student = Student::query()
                ->where('admission_id', $enrollment->admission_id)
                ->first();
        }

        if ($student === null) {
            return;
        }

        $student->update([
            'student_enrollment_id' => $enrollment->id,
            'school_class_id' => $enrollment->school_class_id,
            'academic_year_id' => $enrollment->academic_year_id,
            'section' => $enrollment->section,
        ]);
    }

    /**
     * Generate an enrollment number such as ENR-2026-001.
     */
    private function generateEnrollmentNumber(): string
    {
        $year = now()->format('Y');
        $prefix = "ENR-{$year}-";

        $lastEnrollmentNumber = StudentEnrollment::query()
            ->where('enrollment_no', 'like', $prefix.'%')
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('enrollment_no');

        $nextNumber = 1;

        if (
            $lastEnrollmentNumber !== null
            && preg_match(
                '/^ENR-\d{4}-(\d+)$/',
                $lastEnrollmentNumber,
                $matches
            ) === 1
        ) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $prefix.str_pad(
            (string) $nextNumber,
            3,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * Data required by the create and edit enrollment forms.
     */
    private function formData(): array
    {
        return [
            'admissions' => Admission::query()
                ->orderByDesc('id')
                ->get(),

            'academicYears' => AcademicYear::query()
                ->orderByDesc('id')
                ->get(),

            'classes' => SchoolClass::query()
                ->with(['academicYear', 'teacher'])
                ->orderBy('class_name')
                ->get(),

            'guardians' => ParentGuardian::query()
                ->orderByDesc('id')
                ->get(),

            'statuses' => StudentEnrollmentStatus::cases(),
        ];
    }
}
