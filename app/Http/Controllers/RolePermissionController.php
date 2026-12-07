<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\RolePermission;
use App\Support\RolePermissionCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RolePermissionController extends Controller
{
    public function index(): View
    {
        $permissionCounts = RolePermission::query()
            ->selectRaw('role, COUNT(*) as permission_count')
            ->groupBy('role')
            ->pluck('permission_count', 'role');

        $systemRoles = collect(UserRole::cases())->map(fn (UserRole $role): array => [
            'key' => $role->value,
            'label' => $role->label(),
            'base_role' => null,
            'is_custom' => false,
            'protected' => $role === UserRole::Admin,
            'permission_count' => (int) $permissionCounts->get($role->value, 0),
            'available_count' => count(RolePermissionCatalog::forRole($role)),
            'user_count' => null,
        ]);
        $customRoles = Role::query()
            ->where('base_role', '!=', UserRole::Admin->value)
            ->withCount('users')
            ->orderBy('name')
            ->get()
            ->map(fn (Role $role): array => [
                'key' => $role->slug,
                'label' => $role->name,
                'base_role' => $role->base_role,
                'is_custom' => true,
                'protected' => false,
                'permission_count' => (int) $permissionCounts->get($role->slug, 0),
                'available_count' => count(RolePermissionCatalog::forRole($role->base_role)),
                'user_count' => $role->users_count,
            ]);
        $roles = $systemRoles->concat($customRoles);

        return view('admin.rolePermission.index', [
            'roles' => $roles,
            'permissionCount' => count(RolePermissionCatalog::permissions()),
        ]);
    }

    public function edit(string $role): View
    {
        $role = $this->resolveRole($role);

        return view('admin.role-permissions.edit', [
            'roleLabel' => $role['label'],
            'roleKey' => $role['key'],
            'baseRoleLabel' => $role['base_role']->label(),
            'groups' => $this->permissionGroups($role['base_role']),
            'assignedPermissions' => RolePermission::query()
                ->where('role', $role['key'])
                ->pluck('permission')
                ->all(),
        ]);
    }

    public function update(Request $request, string $role): RedirectResponse
    {
        $role = $this->resolveRole($role);

        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'required',
                'string',
                'distinct',
                Rule::in(array_keys(RolePermissionCatalog::forRole($role['base_role']))),
            ],
        ]);

        $permissions = array_values(array_unique([
            ...($validated['permissions'] ?? []),
            'dashboard.view',
        ]));

        DB::transaction(function () use ($role, $permissions): void {
            if ($role['is_custom']) {
                Role::query()->where('slug', $role['key'])->lockForUpdate()->firstOrFail();
            }

            RolePermission::query()
                ->where('role', $role['key'])
                ->delete();

            if ($permissions === []) {
                return;
            }

            $now = now();
            RolePermission::query()->insert(array_map(
                fn (string $permission): array => [
                    'role' => $role['key'],
                    'permission' => $permission,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                $permissions
            ));
        });

        return redirect()
            ->route('admin.role-permissions.edit', $role['key'])
            ->with('success', $role['label'].' permissions updated successfully.');
    }

    /**
     * @return array<string, array<string, array{label: string, description: string}>>
     */
    private function permissionGroups(UserRole $role): array
    {
        $groups = [
            'Portal access' => ['dashboard.view', 'search.use', 'notifications.view'],
            'Academic' => [
                'academic.view', 'students.view', 'attendance.view', 'attendance.manage',
                'assignments.view', 'assignments.manage', 'results.view', 'results.manage',
                'report-cards.view', 'exams.view', 'exams.manage', 'timetable.view',
            ],
            'Finance' => [
                'finance.view', 'finance.manage', 'invoices.view', 'invoices.manage',
                'payments.view', 'payments.manage', 'transactions.view',
            ],
            'School operations' => [
                'leaves.manage', 'announcements.view', 'announcements.manage',
            ],
        ];
        $catalog = RolePermissionCatalog::forRole($role);

        return collect($groups)->mapWithKeys(fn (array $keys, string $group): array => [
            $group => collect($keys)
                ->filter(fn (string $key): bool => array_key_exists($key, $catalog))
                ->mapWithKeys(fn (string $key): array => [$key => $catalog[$key]])
                ->all(),
        ])->filter(fn (array $permissions): bool => $permissions !== [])->all();
    }

    private function resolveRole(string $role): array
    {
        $systemRole = UserRole::tryFrom($role);
        if ($systemRole !== null) {
            abort_if($systemRole === UserRole::Admin, 404);

            return [
                'key' => $systemRole->value,
                'label' => $systemRole->label(),
                'base_role' => $systemRole,
                'is_custom' => false,
            ];
        }

        $customRole = Role::query()->where('slug', $role)->firstOrFail();
        abort_if($customRole->base_role === UserRole::Admin, 404);

        return [
            'key' => $customRole->slug,
            'label' => $customRole->name,
            'base_role' => $customRole->base_role,
            'is_custom' => true,
        ];
    }
}
