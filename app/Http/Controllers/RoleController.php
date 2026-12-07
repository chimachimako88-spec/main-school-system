<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\RolePermission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function create(): View
    {
        return view('admin.roles.create', [
            'baseRoles' => $this->baseRoles(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:1000'],
            'base_role' => ['required', Rule::in(array_keys($this->baseRoles()))],
        ]);

        $slug = Str::slug($validated['name']);
        if ($slug === '' || UserRole::tryFrom($slug) !== null || Role::query()->where('slug', $slug)->exists()) {
            throw ValidationException::withMessages([
                'name' => 'Choose a name that produces a unique role identifier.',
            ]);
        }

        $role = Role::query()->create([
            'slug' => $slug,
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'base_role' => $validated['base_role'],
        ]);

        return redirect()
            ->route('admin.role-permissions.edit', $role->slug)
            ->with('success', 'Custom role created. Choose its permissions to finish setup.');
    }

    public function edit(Role $role): View
    {
        return view('admin.roles.edit', [
            'role' => $role,
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $role->update([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('admin.role-permissions.index')
            ->with('success', $role->name.' was updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        DB::transaction(function () use ($role): void {
            $lockedRole = Role::query()
                ->whereKey($role->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRole->users()->exists()) {
                throw ValidationException::withMessages([
                    'role' => 'This role is assigned to users. Reassign them before deleting it.',
                ]);
            }

            RolePermission::query()->where('role', $lockedRole->slug)->delete();
            $lockedRole->delete();
        });

        return redirect()
            ->route('admin.role-permissions.index')
            ->with('success', $role->name.' was deleted successfully.');
    }

    /**
     * @return array<string, string>
     */
    private function baseRoles(): array
    {
        return collect(UserRole::cases())
            ->reject(fn (UserRole $role): bool => $role === UserRole::Admin)
            ->mapWithKeys(fn (UserRole $role): array => [$role->value => $role->label()])
            ->all();
    }
}
