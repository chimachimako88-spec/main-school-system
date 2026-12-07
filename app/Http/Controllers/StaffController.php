<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Enums\EmploymentType;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Requests\StaffRequest;
use App\Models\Staff;
use App\Models\User;
use App\Support\IdentifierGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StaffController extends Controller
{
    /**
     * List and filter staff members.
     */
    public function index(Request $request): View
    {
        $staffMembers = Staff::query()
            ->with('user')
            ->search($request->input('search'))
            ->when(
                Department::tryFrom((string) $request->input('department')),
                fn ($query, Department $department) => $query->where('department', $department)
            )
            ->when(
                Gender::tryFrom((string) $request->input('gender')),
                fn ($query, Gender $gender) => $query->where('gender', $gender)
            )
            ->when(
                $request->filled('employment_type'),
                fn ($query) => $query->where(
                    'employment_type',
                    $request->input('employment_type')
                )
            )
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where(
                    'status',
                    $request->input('status')
                )
            )
            ->latest('id')
            ->paginateForIndex(15)
            ->withQueryString();

        return view('admin.staff.index', [
            'staffMembers' => $staffMembers,
            'departments' => Department::cases(),
            'employmentTypes' => EmploymentType::cases(),
            'statuses' => UserStatus::cases(),
            'genders' => Gender::cases(),
            'stats' => [
                'total' => Staff::count(),
                'active' => Staff::where('status', UserStatus::Active)->count(),
                'male' => Staff::where('gender', Gender::Male)->count(),
                'female' => Staff::where('gender', Gender::Female)->count(),
            ],
        ]);
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        return view('admin.staff.create', $this->formData());
    }

    /**
     * Store a staff member.
     */
    public function store(StaffRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['staff_no'] = IdentifierGenerator::random(
            new Staff,
            'staff_no',
            'STFBJS',
            5
        );

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('staff-photos', 'public');
        }

        Staff::create($data);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member created successfully.');
    }

    /**
     * Display one staff member.
     */
    public function show(Staff $staff): View
    {
        $staff->load('user');

        return view('admin.staff.show', compact('staff'));
    }

    /**
     * Show the edit form.
     */
    public function edit(Staff $staff): View
    {
        return view(
            'admin.staff.edit',
            array_merge(
                $this->formData($staff),
                ['staff' => $staff]
            )
        );
    }

    /**
     * Update a staff member.
     */
    public function update(
        StaffRequest $request,
        Staff $staff
    ): RedirectResponse {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')
                ->store('staff-photos', 'public');

            if ($staff->photo) {
                Storage::disk('public')->delete($staff->photo);
            }

            $data['photo'] = $newPhoto;
        }

        $staff->update($data);

        return redirect()
            ->route('admin.staff.show', $staff)
            ->with('success', 'Staff member updated successfully.');
    }

    /**
     * Delete a staff profile and its stored photo.
     * The linked user account is not deleted.
     */
    public function destroy(Staff $staff): RedirectResponse
    {
        $photo = $staff->photo;

        $staff->delete();

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff profile deleted successfully.');
    }

    /**
     * Data shared by create and edit forms.
     */
    private function formData(?Staff $current = null): array
    {
        return [
            // Staff login accounts without a profile yet (plus the one linked to this profile, when editing)
            'users' => User::query()
                ->role(UserRole::Staff)
                ->where(function ($query) use ($current) {
                    $query->doesntHave('staff');

                    if ($current?->user_id) {
                        $query->orWhere('id', $current->user_id);
                    }
                })
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get(),

            'genders' => Gender::cases(),
            'departments' => Department::cases(),
            'employmentTypes' => EmploymentType::cases(),
            'statuses' => UserStatus::cases(),
        ];
    }
}
