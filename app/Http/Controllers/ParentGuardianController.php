<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Gender;
use App\Enums\ParentGuardianOccupation;
use App\Enums\ParentGuardianStatus;
use App\Enums\UserRole;
use App\Http\Requests\ParentGuardianRequest;
use App\Models\ParentGuardian;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ParentGuardianController extends Controller
{
    /**
     * Display parent/guardian records with search and filters.
     */
    public function index(Request $request): View
    {
        $this->authorizeManager();

        $query = ParentGuardian::with('user')
            ->search($request->input('search'))
            ->latest('id');

        if ($request->filled('status')) {
            $status = ParentGuardianStatus::tryFrom(
                $request->input('status')
            );

            if ($status !== null) {
                $query->withStatus($status);
            }
        }

        if ($request->filled('gender')) {
            $gender = Gender::tryFrom($request->input('gender'));

            if ($gender !== null) {
                $query->where('gender', $gender);
            }
        }

        $parentGuardians = $query
            ->paginateForIndex(15)
            ->withQueryString();

        return view('admin.parents.index', [
            'parentGuardians' => $parentGuardians,
            'statuses' => ParentGuardianStatus::cases(),
            'genders' => Gender::cases(),
        ]);
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        $this->authorizeManager();

        return view('admin.parents.create', [
            'users' => $this->availableUsers(),
            'genders' => Gender::cases(),
            'occupations' => ParentGuardianOccupation::cases(),
            'statuses' => ParentGuardianStatus::cases(),
        ]);
    }

    /**
     * Store a new parent/guardian.
     */
    public function store(
        ParentGuardianRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('parent-guardians', 'public');
        }

        $parentGuardian = ParentGuardian::create($data);

        return redirect()
            ->route('admin.parents.show', $parentGuardian)
            ->with('success', 'Parent/guardian created successfully.');
    }

    /**
     * Display one parent/guardian.
     */
    public function show(ParentGuardian $parentGuardian): View
    {
        $this->authorizeManager();

        $parentGuardian->load('user');

        return view(
            'admin.parents.show',
            compact('parentGuardian')
        );
    }

    /**
     * Show the edit form.
     */
    public function edit(ParentGuardian $parentGuardian): View
    {
        $this->authorizeManager();

        return view('admin.parents.edit', [
            'parentGuardian' => $parentGuardian->load('user'),
            'users' => $this->availableUsers($parentGuardian),
            'genders' => Gender::cases(),
            'occupations' => ParentGuardianOccupation::cases(),
            'statuses' => ParentGuardianStatus::cases(),
        ]);
    }

    /**
     * Update a parent/guardian.
     */
    public function update(
        ParentGuardianRequest $request,
        ParentGuardian $parentGuardian
    ): RedirectResponse {
        $data = $request->validated();
        $oldPhoto = $parentGuardian->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')
                ->store('parent-guardians', 'public');

            $data['photo'] = $newPhoto;
        }

        try {
            $parentGuardian->update($data);
        } catch (\Throwable $exception) {
            // Remove the newly uploaded file if the database update fails.
            if ($newPhoto !== null) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $exception;
        }

        // Remove the old photo only after the update succeeds.
        if (
            $newPhoto !== null
            && $oldPhoto !== null
            && $oldPhoto !== $newPhoto
        ) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('admin.parents.show', $parentGuardian)
            ->with('success', 'Parent/guardian updated successfully.');
    }

    /**
     * Delete a parent/guardian record and its stored photo.
     */
    public function destroy(
        ParentGuardian $parentGuardian
    ): RedirectResponse {
        $this->authorizeManager();

        $photo = $parentGuardian->photo;

        $parentGuardian->delete();

        if ($photo !== null) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('admin.parents.index')
            ->with('success', 'Parent/guardian deleted successfully.');
    }

    /**
     * Return eligible user accounts for the form dropdown.
     */
    private function availableUsers(
        ?ParentGuardian $parentGuardian = null
    ) {
        return User::query()
            ->where('role', UserRole::Parent->value)
            ->where(function ($query) use ($parentGuardian) {
                $query->whereDoesntHave('parentGuardian');

                if ($parentGuardian !== null) {
                    $query->orWhere('id', $parentGuardian->user_id);
                }
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();
    }

    /**
     * Restrict management to administrators, as required by the admin routes.
     */
    private function authorizeManager(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(UserRole::Admin) ?? false,
            403,
            'You are not authorized to manage parent/guardian records.'
        );
    }
}
