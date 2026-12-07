<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AdmissionStatus;
use App\Enums\StudentEnrollmentStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Requests\ChangeUserStatusRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Role;
use App\Models\StudentEnrollment;
use App\Models\User;
use App\Models\UserActivity;
use App\Models\UserStatusHistory;
use App\Support\UsernameGenerator;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class UserController extends Controller
{
    private const ONLINE_WINDOW_MINUTES = 5;

    /**
     * Display users with search, role and status filters.
     */
    public function index(Request $request): View
    {
        $roleFilter = trim((string) $request->query('role', ''));
        $role = UserRole::tryFrom($roleFilter);
        $customRole = $role === null && $roleFilter !== ''
            ? Role::query()->where('slug', $roleFilter)->first()
            : null;

        $status = UserStatus::tryFrom(
            (string) $request->query('status', '')
        );

        $search = trim(
            (string) $request->query('search', '')
        );
        $presence = $request->query('presence');
        $presence = in_array($presence, ['online', 'offline'], true) ? $presence : null;

        $onlineSince = now()->subMinutes(self::ONLINE_WINDOW_MINUTES);
        $onlineUserIds = UserActivity::query()
            ->where('accessed_at', '>=', $onlineSince)
            ->select('user_id')
            ->distinct();

        // Fetch and paginate users using the selected filters.
        $users = User::query()
            ->with('customRole')
            ->when(
                $role !== null,
                fn ($query) => $query->where('role', $role->value)->whereNull('custom_role_id')
            )
            ->when(
                $customRole !== null,
                fn ($query) => $query->where('custom_role_id', $customRole->id)
            )
            ->when(
                $roleFilter !== '' && $role === null && $customRole === null,
                fn ($query) => $query->whereRaw('1 = 0')
            )
            ->when(
                $status !== null,
                fn ($query) => $query->where('status', $status->value)
            )
            ->when(
                $presence === 'online',
                fn ($query) => $query->whereIn('id', $onlineUserIds)
            )
            ->when(
                $presence === 'offline',
                fn ($query) => $query->whereNotIn('id', $onlineUserIds)
            )
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';

                $query->where(function ($query) use ($like, $search) {
                    $query->where('first_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('username', 'like', $like)
                        ->orWhere('phone_number', 'like', $like);

                    if (ctype_digit($search)) {
                        $query->orWhereKey((int) $search);
                    }
                });
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginateForIndex(1000)
            ->withQueryString();

        $pageUserIds = $users->getCollection()->modelKeys();
        $lastActivityByUser = $pageUserIds === []
            ? collect()
            : UserActivity::query()
                ->whereIn('user_id', $pageUserIds)
                ->selectRaw('user_id, MAX(accessed_at) as last_seen_at')
                ->groupBy('user_id')
                ->pluck('last_seen_at', 'user_id');

        $users->getCollection()->each(function (User $user) use ($lastActivityByUser): void {
            $user->setAttribute('last_seen_at', $lastActivityByUser->get($user->id));
        });

        // Keep the dashboard totals to one aggregate query.
        $userCounts = User::query()
            ->selectRaw('COUNT(*) as total_users')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as active_users', [UserStatus::Active->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as inactive_users', [UserStatus::Inactive->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as suspended_users', [UserStatus::Suspended->value])
            ->first();
        $onlineUsers = User::query()
            ->whereIn('id', clone $onlineUserIds)
            ->count();
        $roleOptions = collect(UserRole::cases())
            ->map(fn (UserRole $role): array => [
                'key' => $role->value,
                'label' => $role->label(),
            ])
            ->concat(
                Role::query()
                    ->where('base_role', '!=', UserRole::Admin->value)
                    ->orderBy('name')
                    ->get()
                    ->map(fn (Role $role): array => [
                        'key' => $role->slug,
                        'label' => $role->name,
                    ])
            );

        // Supply all data required by the Blade view.
        return view('admin.users.index', [
            'users' => $users,
            'totalUsers' => (int) $userCounts->total_users,
            'activeUsers' => (int) $userCounts->active_users,
            'inactiveUsers' => (int) $userCounts->inactive_users,
            'suspendedUsers' => (int) $userCounts->suspended_users,
            'onlineUsers' => $onlineUsers,
            'offlineUsers' => max(0, (int) $userCounts->total_users - $onlineUsers),
            'onlineWindowMinutes' => self::ONLINE_WINDOW_MINUTES,
            'roleOptions' => $roleOptions,
            'statuses' => UserStatus::cases(),
            'filters' => [
                'search' => $search,
                'role' => $roleFilter,
                'status' => $status?->value,
                'presence' => $presence,
            ],
        ]);
    }

    /**
     * Show the create-user form.
     */
    public function create(): View
    {
        $studentEnrollments = StudentEnrollment::query()
            ->active()
            ->with(['admission.academicYear', 'admission.schoolClass'])
            ->whereHas('admission', function ($query): void {
                $query->approved()
                    ->whereDoesntHave('students.user')
                    ->where(function ($query): void {
                        $query->whereNull('admissions.email')
                            ->orWhereNotIn(
                                'admissions.email',
                                User::query()
                                    ->whereNotNull('email')
                                    ->select('email')
                            );
                    });
            })
            ->whereNull('user_id')
            ->orderByDesc('id')
            ->get();
        $selectedStudentEnrollmentId = request()->integer('student_enrollment_id')
            ?: ((int) old('student_enrollment_id') ?: null);

        if (! $studentEnrollments->contains('id', $selectedStudentEnrollmentId)) {
            $selectedStudentEnrollmentId = null;
        }

        return view('admin.users.create', [
            'roles' => UserRole::cases(),
            'customRoles' => Role::query()
                ->where('base_role', '!=', UserRole::Admin->value)
                ->orderBy('name')
                ->get(),
            'statuses' => UserStatus::cases(),
            'studentEnrollments' => $studentEnrollments,
            'selectedStudentEnrollmentId' => $selectedStudentEnrollmentId,
            'defaultRole' => $selectedStudentEnrollmentId ? UserRole::Student->value : null,
        ]);
    }

    /**
     * Store a new user.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $studentEnrollmentId = $data['student_enrollment_id'] ?? null;
        unset($data['student_enrollment_id']);

        $data['username'] = UsernameGenerator::forName(
            $data['first_name'],
            $data['last_name'],
        );
        $photo = null;

        try {
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo')
                    ->store('users/photos', 'public');

                if ($photo === false) {
                    return back()
                        ->withInput($request->except('password'))
                        ->withErrors([
                            'photo' => 'The photo could not be uploaded.',
                        ]);
                }

                $data['photo'] = $photo;
            }

            $user = DB::transaction(function () use ($data, $studentEnrollmentId): User {
                $enrollment = null;

                if ($studentEnrollmentId !== null) {
                    if ($data['role'] !== UserRole::Student->value) {
                        throw ValidationException::withMessages([
                            'student_enrollment_id' => 'An approved enrollment can only be linked to a student account.',
                        ]);
                    }

                    $enrollment = StudentEnrollment::query()
                        ->whereKey($studentEnrollmentId)
                        ->lockForUpdate()
                        ->first();

                    $admission = $enrollment?->admission()
                        ->lockForUpdate()
                        ->first();

                    $student = $enrollment?->student()
                        ->lockForUpdate()
                        ->first();

                    if (
                        $enrollment === null
                        || $enrollment->status !== StudentEnrollmentStatus::Active
                        || $enrollment->user_id !== null
                        || $admission?->status !== AdmissionStatus::Approved
                        || $student?->user_id !== null
                    ) {
                        throw ValidationException::withMessages([
                            'student_enrollment_id' => 'This enrollment is no longer available for a student account.',
                        ]);
                    }
                }

                $user = User::create($data);

                if ($enrollment !== null) {
                    $enrollment->update(['user_id' => $user->id]);
                    $student?->update(['user_id' => $user->id]);
                }

                return $user;
            });
        } catch (Throwable $exception) {
            if ($photo !== null) {
                Storage::disk('public')->delete($photo);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.users.index')
            ->with(
                'status',
                "{$user->full_name} has been created successfully."
            );
    }

    /**
     * Display a user's details and associated profiles.
     */
    public function show(User $user): View
    {
        $user->load([
            'accountant',
            'staff',
            'teacher',
            'parentGuardian',
            'student',
            'customRole',
        ]);
        $logins = $user->logins()
            ->latest('logged_in_at')
            ->paginate(25, ['*'], 'login_page');
        $activities = $user->activities()
            ->latest('accessed_at')
            ->paginate(25, ['*'], 'activity_page');
        $statusHistory = $user->statusHistories()
            ->with('changedBy')
            ->latest('created_at')
            ->paginate(25, ['*'], 'status_history_page');

        return view('admin.users.show', [
            'user' => $user,
            'logins' => $logins,
            'activities' => $activities,
            'statusHistory' => $statusHistory,
        ]);
    }

    /**
     * Show the edit-user form.
     */
    public function edit(User $user): View
    {
        $user->load('customRole');

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => UserRole::cases(),
            'customRoles' => Role::query()
                ->where('base_role', $user->role->value)
                ->where('base_role', '!=', UserRole::Admin->value)
                ->orderBy('name')
                ->get(),
            'statuses' => UserStatus::cases(),
        ]);
    }

    /**
     * Update an existing user.
     */
    public function update(
        UpdateUserRequest $request,
        User $user
    ): RedirectResponse {
        $data = $request->validated();

        // Preserve the existing password when no new password is supplied.
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Prevent users from changing their own role or status.
        if ($request->user()->is($user)) {
            unset(
                $data['role'],
                $data['custom_role_id'],
                $data['status'],
                $data['status_change_reason']
            );
        } elseif (
            isset($data['role'])
            && $data['role'] !== $user->role->value
            && ! array_key_exists('custom_role_id', $data)
        ) {
            $data['custom_role_id'] = null;
        }

        $newStatus = isset($data['status'])
            ? UserStatus::from($data['status'])
            : null;
        $statusChangeReason = $data['status_change_reason'] ?? null;
        unset($data['status'], $data['status_change_reason']);

        $oldPhoto = $user->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')
                ->store('users/photos', 'public');

            if ($newPhoto === false) {
                return back()
                    ->withInput($request->except('password'))
                    ->withErrors([
                        'photo' => 'The photo could not be uploaded.',
                    ]);
            }

            $data['photo'] = $newPhoto;
        } else {
            unset($data['photo']);
        }

        try {
            DB::transaction(function () use (
                $data,
                $newStatus,
                $statusChangeReason,
                $request,
                $user
            ): void {
                $lockedUser = User::query()
                    ->whereKey($user->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($newStatus !== null) {
                    $this->recordStatusChange(
                        $lockedUser,
                        $newStatus,
                        $statusChangeReason,
                        $request->user()->id
                    );
                }

                $lockedUser->update($data);
            });
            $user->refresh();
        } catch (Throwable $exception) {
            if ($newPhoto !== null) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $exception;
        }

        // Delete the previous photo after the database update succeeds.
        if ($newPhoto !== null && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('admin.users.show', $user)
            ->with(
                'status',
                "{$user->full_name} has been updated successfully."
            );
    }

    /**
     * Change a user's status from the user table with a required audit reason.
     */
    public function changeStatus(
        ChangeUserStatusRequest $request,
        User $user
    ): RedirectResponse {
        if ($request->user()->is($user)) {
            return back()->withErrors([
                'status' => 'You cannot change your own account status.',
            ]);
        }

        $data = $request->validated();
        $newStatus = UserStatus::from($data['status']);

        $changed = DB::transaction(function () use (
            $request,
            $user,
            $newStatus,
            $data
        ): bool {
            $lockedUser = User::query()
                ->whereKey($user->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            return $this->recordStatusChange(
                $lockedUser,
                $newStatus,
                $data['reason'],
                $request->user()->id
            );
        });

        if (! $changed) {
            return back()->with(
                'status',
                "{$user->full_name} already has the selected status."
            );
        }

        return back()->with(
            'success',
            "{$user->full_name}'s status is now {$newStatus->label()}."
        );
    }

    /**
     * Persist a status change and its audit record in the current transaction.
     */
    private function recordStatusChange(
        User $user,
        UserStatus $newStatus,
        ?string $reason,
        int $changedBy
    ): bool {
        $oldStatus = $user->status;

        if ($oldStatus === $newStatus) {
            return false;
        }

        if (blank($reason)) {
            throw ValidationException::withMessages([
                'status_change_reason' => 'Provide a reason for changing this account status.',
            ]);
        }

        if (
            $user->role === UserRole::Admin
            && $oldStatus === UserStatus::Active
            && $newStatus !== UserStatus::Active
            && ! User::query()
                ->where('role', UserRole::Admin->value)
                ->where('status', UserStatus::Active->value)
                ->where('id', '!=', $user->getKey())
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'status' => 'At least one active administrator must remain in the system.',
            ]);
        }

        $user->update(['status' => $newStatus]);

        UserStatusHistory::query()->create([
            'user_id' => $user->getKey(),
            'user_name' => $user->full_name,
            'changed_by' => $changedBy,
            'from_status' => $oldStatus,
            'to_status' => $newStatus,
            'reason' => trim($reason),
        ]);

        return true;
    }

    /**
     * Delete a user, preventing self-deletion.
     */
    public function destroy(
        Request $request,
        User $user
    ): RedirectResponse {
        if ($request->user()->is($user)) {
            return back()->withErrors([
                'user' => 'You cannot delete your own account.',
            ]);
        }

        $photo = $user->photo;

        try {
            DB::transaction(function () use ($user): void {
                $user->delete();
            });
        } catch (QueryException $exception) {
            return back()->withErrors([
                'user' => 'This user cannot be deleted because related records may depend on the account. Deactivate the account instead.',
            ]);
        }

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'The user has been deleted successfully.');
    }

    /**
     * Delete selected non-admin accounts as one atomic operation.
     */
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'users' => ['required', 'array', 'min:1', 'max:500'],
            'users.*' => ['required', 'integer', 'distinct', 'exists:users,id'],
        ]);
        $userIds = array_map('intval', $validated['users']);
        $allowedRoles = [
            UserRole::Accountant->value,
            UserRole::Staff->value,
            UserRole::Teacher->value,
            UserRole::Student->value,
            UserRole::Parent->value,
        ];

        try {
            $photos = DB::transaction(function () use ($request, $userIds, $allowedRoles): array {
                $users = User::query()
                    ->whereKey($userIds)
                    ->whereIn('role', $allowedRoles)
                    ->lockForUpdate()
                    ->get();

                if ($users->count() !== count($userIds)) {
                    throw ValidationException::withMessages([
                        'users' => 'Only selected student, accountant, staff, teacher, and parent accounts can be deleted.',
                    ]);
                }

                if ($users->contains(fn (User $user): bool => $request->user()->is($user))) {
                    throw ValidationException::withMessages([
                        'users' => 'You cannot delete your own account.',
                    ]);
                }

                $photos = [];

                foreach ($users as $user) {
                    if (! $user->delete()) {
                        throw new RuntimeException('A selected account could not be deleted.');
                    }

                    if ($user->photo) {
                        $photos[] = $user->photo;
                    }
                }

                return $photos;
            });
        } catch (QueryException) {
            return back()->withErrors([
                'users' => 'The selected accounts could not be deleted because related records may depend on them. Deactivate those accounts instead.',
            ]);
        }

        if ($photos !== []) {
            Storage::disk('public')->delete($photos);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', count($userIds).' selected account(s) have been deleted successfully.');
    }
}
