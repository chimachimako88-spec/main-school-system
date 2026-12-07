<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountSettingsController extends Controller
{
    public function edit(Request $request): View
    {
        return view('account.settings', [
            'user' => $request->user(),
            'layout' => $this->layoutForRole($request->user()->role->value),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'theme_preference' => ['required', 'in:light,dark'],
        ]);

        $request->user()->forceFill($validated)->save();

        return redirect()
            ->route('account.settings.edit')
            ->with('status', 'Your portal appearance has been saved.');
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
