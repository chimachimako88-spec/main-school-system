<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Auth\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the authenticated user's profile overview.
     */
    public function show(): View
    {
        $user = auth()->user();

        return view('profile.show', [
            'user' => $user,
            'layout' => $this->layoutForRole($user->role->value),
        ]);
    }

    /**
     * Display the authenticated user's profile editor.
     */
    public function edit(): View
    {
        $user = auth()->user();

        return view('profile.edit', [
            'user' => $user,
            'layout' => $this->layoutForRole($user->role->value),
        ]);
    }

    /**
     * Update the authenticated user's profile.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validated();

        $oldPhoto = $user->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')
                ->store('profile-photos', 'public');

            $validated['photo'] = $newPhoto;
        }

        try {
            DB::transaction(function () use ($user, $validated): void {
                $user->fill($validated);
                $user->save();
            });
        } catch (\Throwable $exception) {
            // Remove the newly uploaded file if saving fails.
            if ($newPhoto !== null) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $exception;
        }

        // Delete the previous photo only after the database update succeeds.
        if (
            $newPhoto !== null &&
            filled($oldPhoto) &&
            $oldPhoto !== $newPhoto
        ) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('profile.show')
            ->with('success', 'Your profile has been updated successfully.');
    }

    private function layoutForRole(string $role): string
    {
        return match ($role) {
            'admin' => 'layouts.admin',
            'accountant' => 'layouts.accountants',
            'staff' => 'layouts.staff',
            'teacher' => 'layouts.teacher',
            'student' => 'layouts.student',
            'parent' => 'layouts.parent',
            default => 'layouts.admin',
        };
    }
}
