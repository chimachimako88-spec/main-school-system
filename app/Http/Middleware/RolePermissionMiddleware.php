<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Support\RolePermissionCatalog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RolePermissionMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        if ($user->isAdmin()) {
            return $next($request);
        }

        $role = $user->role;
        abort_unless($role instanceof UserRole, 403);

        $permission = RolePermissionCatalog::forRoute(
            $role,
            $request->route()?->getName(),
            $request->method()
        );

        abort_if($permission === null, 403, 'No permission is configured for this route.');
        abort_unless($user->hasPermission($permission), 403, 'You do not have permission to access this feature.');

        return $next($request);
    }
}
