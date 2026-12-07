<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Requests\StoreAccountantRequest;
use App\Http\Requests\UpdateAccountantRequest;
use App\Models\Accountant;
use App\Models\User;
use App\Support\IdentifierGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Admin area: manage accountant profiles.
 * Protect the routes with: ['auth.active', 'role:admin']
 */
class AccountantController extends Controller
{
    public function index(Request $request): View
    {
        $status = UserStatus::tryFrom((string) $request->query('status'));
        $department = Department::tryFrom((string) $request->query('department'));
        $search = trim((string) $request->query('search'));

        $accountants = Accountant::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($department, fn ($q) => $q->inDepartment($department))
            ->when($search !== '', function ($q) use ($search) {
                $like = "%{$search}%";

                $q->where(function ($q) use ($like) {
                    $q->where('first_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('position', 'like', $like);
                });
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginateForIndex(15)
            ->withQueryString();

        return view('admin.accountants.index', [
            'accountants' => $accountants,
            'statuses' => UserStatus::cases(),
            'departments' => Department::cases(),
            'filters' => [
                'search' => $search,
                'status' => $status?->value,
                'department' => $department?->value,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.accountants.create', [
            'statuses' => UserStatus::cases(),
            'departments' => Department::cases(),
            'users' => $this->availableUsers(),
        ]);
    }

    public function store(StoreAccountantRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['accountant_no'] = IdentifierGenerator::random(
            new Accountant,
            'accountant_no',
            'ACCBJS',
            5
        );

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('accountants/photos', 'public');
        }

        $accountant = Accountant::create($data);

        return redirect()
            ->route('admin.accountants.show', $accountant)
            ->with('status', "{$accountant->full_name} has been added as an accountant.");
    }

    public function show(Accountant $accountant): View
    {
        $accountant->load('user');

        return view('admin.accountants.show', ['accountant' => $accountant]);
    }

    public function edit(Accountant $accountant): View
    {
        return view('admin.accountants.edit', [
            'accountant' => $accountant,
            'statuses' => UserStatus::cases(),
            'departments' => Department::cases(),
            'users' => $this->availableUsers($accountant),
        ]);
    }

    public function update(UpdateAccountantRequest $request, Accountant $accountant): RedirectResponse
    {
        $data = $request->validated();

        $oldPhoto = $accountant->photo;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('accountants/photos', 'public');
        } else {
            unset($data['photo']);
        }

        $accountant->update($data);

        // Remove the old file only after the update has succeeded
        if (isset($data['photo']) && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('admin.accountants.show', $accountant)
            ->with('status', "{$accountant->full_name} has been updated.");
    }

    /**
     * Deletes the profile only. The linked login account is kept,
     * so an admin can deactivate or remove it separately in Users.
     */
    public function destroy(Accountant $accountant): RedirectResponse
    {
        $this->deletePhoto($accountant);

        $accountant->delete();

        return redirect()
            ->route('admin.accountants.index')
            ->with('status', 'The accountant profile has been deleted.');
    }

    /**
     * Accountant login accounts that don't have a profile yet
     * (plus the one already linked to this profile, when editing).
     */
    private function availableUsers(?Accountant $current = null)
    {
        return User::query()
            ->role(UserRole::Accountant)
            ->where(function ($q) use ($current) {
                $q->doesntHave('accountant');

                if ($current?->user_id) {
                    $q->orWhere('id', $current->user_id);
                }
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();
    }

    private function deletePhoto(Accountant $accountant): void
    {
        if ($accountant->photo) {
            Storage::disk('public')->delete($accountant->photo);
        }
    }
}
