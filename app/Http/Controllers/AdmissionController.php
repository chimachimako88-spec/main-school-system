<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AdmissionStatus;
use App\Enums\StudentEnrollmentStatus;
use App\Http\Requests\StoreAdmissionRequest;
use App\Http\Requests\UpdateAdmissionRequest;
use App\Models\AcademicYear;
use App\Models\Admission;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Admissions: record and review applicants.
 * Protect the routes with: ['auth.active', 'role:admin,staff']
 */
class AdmissionController extends Controller
{
    public function index(Request $request): View
    {
        $status = AdmissionStatus::tryFrom((string) $request->query('status'));
        $academicYearId = $request->integer('academic_year_id') ?: null;
        $schoolClassId = $request->integer('school_class_id') ?: null;
        $search = trim((string) $request->query('search'));

        $admissions = Admission::query()
            ->with(['academicYear', 'schoolClass', 'latestEnrollment'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($academicYearId, fn ($q, $id) => $q->where('academic_year_id', $id))
            ->when($schoolClassId, fn ($q, $id) => $q->where('school_class_id', $id))
            ->when($search !== '', function ($q) use ($search) {
                $like = "%{$search}%";

                $q->where(function ($q) use ($like) {
                    $q->where('first_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('admission_number', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->latest('admission_date')
            ->latest('id')
            ->paginateForIndex(1000)
            ->withQueryString();

        return view('admin.admissions.index', [
            'admissions' => $admissions,
            'statuses' => AdmissionStatus::cases(),
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'schoolClasses' => SchoolClass::orderBy('id')->get(),
            'filters' => [
                'search' => $search,
                'status' => $status?->value,
                'academic_year_id' => $academicYearId,
                'school_class_id' => $schoolClassId,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.admissions.create', $this->formData());
    }

    public function store(StoreAdmissionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = AdmissionStatus::Pending;

        $admission = DB::transaction(function () use ($data) {
            $autoNumber = blank($data['admission_number'] ?? null);

            // The number needs the row id, so insert with a throwaway value first
            if ($autoNumber) {
                $data['admission_number'] = (string) Str::uuid();
            }

            $admission = Admission::create($data);

            if ($autoNumber) {
                $year = ($admission->admission_date ?? now())->format('Y');

                $admission->updateQuietly([
                    'admission_number' => sprintf('ADM-%s-%05d', $year, $admission->id),
                ]);
            }

            return $admission;
        });

        return redirect()
            ->route('admin.admissions.index')
            ->with('status', "Admission for {$admission->full_name} has been received and is pending enrollment review.");
    }

    public function show(Admission $admission): View
    {
        $admission->load([
            'academicYear',
            'schoolClass',
            'latestEnrollment.academicYear',
            'latestEnrollment.schoolClass',
        ]);

        return view('admin.admissions.show', ['admission' => $admission]);
    }

    public function edit(Admission $admission): View
    {
        return view('admin.admissions.edit', ['admission' => $admission] + $this->formData());
    }

    public function update(UpdateAdmissionRequest $request, Admission $admission): RedirectResponse
    {
        $data = $request->validated();

        // Keep the existing number when the field is left empty
        if (blank($data['admission_number'] ?? null)) {
            unset($data['admission_number']);
        }

        DB::transaction(function () use ($admission, $data): void {
            $admission->update($data);

            $student = Student::query()
                ->where('admission_id', $admission->id)
                ->first();

            if ($student === null) {
                return;
            }

            $student->update([
                'school_class_id' => $admission->school_class_id,
                'academic_year_id' => $admission->academic_year_id,
                'section' => $admission->section,
            ]);

            $enrollment = StudentEnrollment::query()
                ->where('admission_id', $admission->id)
                ->where('academic_year_id', $admission->academic_year_id)
                ->first();

            if ($enrollment !== null) {
                $enrollment->update([
                    'school_class_id' => $admission->school_class_id,
                    'section' => $admission->section,
                ]);

                $student->update([
                    'student_enrollment_id' => $enrollment->id,
                ]);
            }
        });

        return redirect()
            ->route('admin.admissions.show', $admission)
            ->with('status', "Admission for {$admission->full_name} has been updated.");
    }

    /**
     * Reject a pending application.
     */
    public function reject(Admission $admission): RedirectResponse
    {
        $rejected = DB::transaction(function () use ($admission): bool {
            $lockedAdmission = Admission::query()
                ->whereKey($admission->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedAdmission->status !== AdmissionStatus::Pending) {
                return false;
            }

            $lockedAdmission->update(['status' => AdmissionStatus::Rejected]);
            $lockedAdmission->enrollments()
                ->where('status', StudentEnrollmentStatus::Pending->value)
                ->get()
                ->each(
                    fn (StudentEnrollment $enrollment) => $enrollment->update([
                        'status' => StudentEnrollmentStatus::Cancelled,
                    ])
                );

            return true;
        });

        if (! $rejected) {
            return back()->withErrors([
                'admission' => 'Only pending admissions can be rejected.',
            ]);
        }

        return redirect()
            ->route('admin.admissions.index')
            ->with('status', "Admission for {$admission->full_name} has been rejected.");
    }

    public function destroy(Admission $admission): RedirectResponse
    {
        // Approved admissions are a record of a student being accepted, so they stay
        if ($admission->status === AdmissionStatus::Approved) {
            return back()->withErrors([
                'admission' => 'An approved admission cannot be deleted.',
            ]);
        }

        if ($admission->enrollments()->exists()) {
            return back()->withErrors([
                'admission' => 'An admission linked to an enrollment cannot be deleted.',
            ]);
        }

        $admission->delete();

        return redirect()
            ->route('admin.admissions.index')
            ->with('status', 'The admission has been deleted.');
    }

    /**
     * Data for the create and edit forms.
     */
    private function formData(): array
    {
        return [
            'statuses' => AdmissionStatus::cases(),
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'currentAcademicYear' => AcademicYear::current()->first(),
            'schoolClasses' => SchoolClass::orderBy('id')->get(),
        ];
    }
}
