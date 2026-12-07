<?php

namespace App\Http\Middleware;

use App\Models\UserActivity;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Monitors who does what: logs user, role, route, method, IP, status
 * and duration for every request. Never logs passwords or request bodies.
 *
 * Usage: ->middleware('monitor')
 * Logs go to the "activity" channel (see config/logging.php below).
 */
class MonitorActivity
{
    /** Requests slower than this (ms) are logged as warnings. */
    private const SLOW_MS = 1000;

    /** Skip noisy, non-interesting requests. */
    private const IGNORED_PATHS = ['up', 'livewire/*', 'build/*', 'favicon.ico'];

    public function handle(Request $request, Closure $next): Response
    {
        $request->attributes->set('monitor_start', microtime(true));
        $user = $request->user();
        $request->attributes->set('monitor_user_id', $user?->getKey());
        $request->attributes->set('monitor_username', $user?->username);
        $request->attributes->set('monitor_role', $user?->role?->value);

        return $next($request);
    }

    /**
     * Runs after the response has been sent, so it doesn't slow the user down.
     */
    public function terminate(Request $request, Response $response): void
    {
        if ($request->is(...self::IGNORED_PATHS)) {
            return;
        }

        $userId = $request->attributes->get('monitor_user_id');
        $start = $request->attributes->get('monitor_start', microtime(true));
        $durationMs = (int) round((microtime(true) - $start) * 1000);
        $status = $response->getStatusCode();

        if ($userId !== null) {
            UserActivity::query()->create([
                'user_id' => $userId,
                'route_name' => $request->route()?->getName(),
                'method' => $request->method(),
                'path' => $request->path(),
                'status_code' => $status,
                'accessed_at' => now(),
            ]);
        }

        $context = [
            'user_id' => $userId,
            'username' => $request->attributes->get('monitor_username'),
            'role' => $request->attributes->get('monitor_role'),
            'method' => $request->method(),
            'url' => $request->path(),
            'route' => $request->route()?->getName(),
            'status' => $status,
            'duration_ms' => $durationMs,
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ];

        $logger = Log::channel('activity');

        match (true) {
            $status >= 500 => $logger->error('Server error', $context),
            in_array($status, [401, 403], true) => $logger->warning('Access denied', $context),
            $durationMs >= self::SLOW_MS => $logger->warning('Slow request', $context),
            default => $logger->info('Request', $context),
        };
    }
}
