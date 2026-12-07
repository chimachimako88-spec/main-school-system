<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Gender;
use App\Enums\TeacherEmploymentType;
use App\Enums\UserStatus;
use App\Http\Requests\TeacherRequest;
use App\Models\Staff;
use App\Models\Teacher;
use App\Models\User;
use App\Support\IdentifierGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TeacherController extends Controller
{
    /**
     * Display all teachers.
     */
    public function index(): View
    {
        $teachers = Teacher::query()
            ->search(request('search'))
            ->when(
                request('status'),
                fn ($query, $status) => $query->where('status', $status)
            )
            ->when(
                request('department'),
                fn ($query, $department) => $query->where(
                    'department',
                    $department
                )
            )
            ->when(
                request('employment_type'),
                fn ($query, $type) => $query->where(
                    'employment_type',
                    $type
                )
            )
            ->with(['user', 'staff', 'classes.academicYear'])
            ->withCount(['reportCards', 'classes'])
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginateForIndex(15)
            ->withQueryString();

        return view('admin.teachers.index', [
            'teachers' => $teachers,
            'statuses' => UserStatus::cases(),
            'employmentTypes' => TeacherEmploymentType::cases(),

            'departments' => Teacher::query()
                ->whereNotNull('department')
                ->where('department', '<>', '')
                ->distinct()
                ->orderBy('department')
                ->pluck('department'),
        ]);
    }

    /**
     * Show the teacher creation form.
     */
    public function create(): View
    {
        return view(
            'admin.teachers.create',
            $this->formData()
        );
    }

    /**
     * Store a new teacher.
     */
    public function store(TeacherRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['employment_number'] = IdentifierGenerator::random(
            new Teacher,
            'employment_number',
            'TCHBJS',
            5
        );

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('teachers', 'public');
        }

        try {
            DB::transaction(function () use ($data): void {
                $staff = Staff::query()->firstOrCreate(
                    ['user_id' => $data['user_id']],
                    [
                        'photo' => $data['photo'] ?? null,
                        'first_name' => $data['first_name'],
                        'last_name' => $data['last_name'],
                        'gender' => $data['gender'],
                        'date_of_birth' => $data['date_of_birth'],
                        'email' => $data['email'],
                        'phone_number' => $data['phone_number'],
                        'alternative_number' => $data['alt_number'] ?? null,
                        'address' => $data['address'] ?? null,
                        'city' => $data['city'],
                        'state' => $data['state'],
                        'qualification' => $data['qualification'],
                        'specialisition' => $data['specialization'] ?? null,
                        'department' => $data['department'],
                        'position' => $data['position'],
                        'employment_type' => $data['employment_type'],
                        'status' => $data['status'],
                        'notes' => $data['note'] ?? null,
                    ]
                );

                $teacherData = $data;
                $teacherData['staff_id'] = $staff->id;
                Teacher::create($teacherData);
            });
        } catch (\Throwable $exception) {
            if (! empty($data['photo'])) {
                Storage::disk('public')->delete($data['photo']);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Teacher created successfully.');
    }

    /**
     * Display one teacher and their assigned classes.
     */
    public function show(Teacher $teacher): View
    {
        $teacher->load([
            'user',
            'staff',
            'reportCards',
            'classes.academicYear',
            'classes.subjects',
            'classes.students',
            'classes.enrollments.student',
        ]);

        return view(
            'admin.teachers.show',
            compact('teacher')
        );
    }

    /**
     * Show the teacher editing form.
     */
    public function edit(Teacher $teacher): View
    {
        return view(
            'admin.teachers.edit',
            array_merge(
                ['teacher' => $teacher],
                $this->formData($teacher)
            )
        );
    }

    /**
     * Update a teacher.
     */
    public function update(
        TeacherRequest $request,
        Teacher $teacher
    ): RedirectResponse {
        $data = $request->validated();
        $oldPhoto = $teacher->photo;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('teachers', 'public');
        }

        try {
            DB::transaction(function () use ($teacher, $data) {
                $teacher->update($data);
            });
        } catch (\Throwable $exception) {
            if (
                ! empty($data['photo'])
                && $data['photo'] !== $oldPhoto
            ) {
                Storage::disk('public')->delete($data['photo']);
            }

            throw $exception;
        }

        if (
            isset($data['photo'])
            && $oldPhoto
            && $oldPhoto !== $data['photo']
        ) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Teacher updated successfully.');
    }

    /**
     * Delete a teacher only when no records depend on them.
     */
    public function destroy(Teacher $teacher): RedirectResponse
    {
        if ($teacher->classes()->exists()) {
            return back()->with(
                'error',
                'This teacher is assigned to one or more classes. '
                .'Reassign those classes before deleting the teacher.'
            );
        }

        if ($teacher->reportCards()->exists()) {
            return back()->with(
                'error',
                'This teacher is linked to report cards and cannot be deleted.'
            );
        }

        $photo = $teacher->photo;

        DB::transaction(function () use ($teacher) {
            // Delete the teacher profile, not the linked user account.
            $teacher->delete();
        });

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Teacher deleted successfully.');
    }

    /**
     * Prepare data for teacher creation and editing forms.
     */
    private function formData(?Teacher $teacher = null): array
    {
        $linkedUserIds = Teacher::query()
            ->whereNotNull('user_id')
            ->when(
                $teacher,
                fn ($query) => $query->where(
                    'id',
                    '<>',
                    $teacher->id
                )
            )
            ->pluck('user_id');

        $usersQuery = User::query()
            ->where('role', 'teacher')
            ->where('status', UserStatus::Active->value)
            ->where(function ($query) use ($linkedUserIds, $teacher) {
                $query->whereNotIn('id', $linkedUserIds);

                if ($teacher?->user_id) {
                    $query->orWhere('id', $teacher->user_id);
                }
            })
            ->orderBy('first_name')
            ->orderBy('last_name');

        return [
            'users' => $usersQuery->get(),

            'staffMembers' => Staff::query()
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get(),

            'genders' => Gender::cases(),
            'employmentTypes' => TeacherEmploymentType::cases(),
            'statuses' => UserStatus::cases(),
        ];
    }
}
