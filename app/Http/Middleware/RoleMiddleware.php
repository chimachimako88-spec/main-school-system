<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Usage: ->middleware('role:admin')  or  ->middleware('role:admin,accountant')
     * Valid roles: admin, accountant, staff, teacher, parent, student
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Not logged in
        if (! $user) {
            return redirect()->route('login');
        }

        // Turn the route parameters ("teacher") into UserRole cases.
        // Unknown names are dropped, so a typo in a route can never grant access.
        $allowed = array_filter(array_map(
            fn (string $role) => UserRole::tryFrom(strtolower(trim($role))),
            $roles
        ));

        // $user->role is already a UserRole enum (cast on the User model)
        if (! $user->hasAnyRole(...$allowed)) {
            abort(403, 'You are not permitted to access this page.');
        }

        return $next($request);
    }
}
