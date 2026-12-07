<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Makes sure the visitor is logged in AND that their account is still active.
 *
 * Laravel's built-in `auth` middleware only checks for a login. This one also
 * logs out users who were suspended or deactivated while they were signed in.
 *
 * Usage: ->middleware('auth.active')   (see registration below)
 * Put it BEFORE the `role:` middleware: ['auth.active', 'role:admin']
 */
class AuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // 1. Not logged in
        if (! $user) {
            return $this->deny($request, 'Please log in to continue.', remember: true);
        }

        // 2. Logged in, but the account is inactive or suspended
        if (! $user->isActive()) {
            Auth::guard()->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $this->deny($request, 'Your account is not active. Please contact the school administration.');
        }

        return $next($request);
    }

    /**
     * Send JSON clients a 401, and browsers back to the login page.
     */
    private function deny(Request $request, string $message, bool $remember = false): Response
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 401);
        }

        // Remember the page they wanted so login can send them back to it
        if ($remember && $request->isMethod('GET')) {
            $request->session()->put('url.intended', $request->fullUrl());
        }

        return redirect()->route('login')->withErrors(['email' => $message]);
    }
}
