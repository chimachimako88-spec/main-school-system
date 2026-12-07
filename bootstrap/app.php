<?php

use App\Services\SystemIncidentNotificationService;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\EnsureActiveAcademicYear;
use App\Http\Middleware\MonitorActivity;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\RolePermissionMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // 1. Register your aliases
        $middleware->alias([
            'auth.active' => AuthMiddleware::class,
            'monitor' => MonitorActivity::class,
            'role' => RoleMiddleware::class,
            'role.permission' => RolePermissionMiddleware::class,
        ]);
        $middleware->appendToGroup('web', EnsureActiveAcademicYear::class);

        // 2. Register your CSRF exclusions here (inside the builder block)
        $middleware->validateCsrfTokens(except: [
            'webhooks/paystack',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (
            Response $response,
            \Throwable $exception,
            Request $request
        ): Response {
            if ($response->getStatusCode() < 500) {
                return $response;
            }

            try {
                app(SystemIncidentNotificationService::class)->notifyAdmins($exception);
            } catch (\Throwable $notificationError) {
                Log::critical('An automatic system incident notification could not be sent.', [
                    'notification_error' => $notificationError,
                    'original_exception' => $exception::class,
                    'request_path' => $request->path(),
                ]);
            }

            return $response;
        });
    })
    ->create(); // This must always be at the very end of the chain
