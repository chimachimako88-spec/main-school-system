<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\NotificationPriority;
use App\Enums\NotificationType;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use App\Notifications\SchoolNotification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class SystemIncidentNotificationService
{
    public function notifyAdmins(Throwable $exception): void
    {
        if (! $this->isUnexpectedServerFailure($exception)) {
            return;
        }

        $fingerprint = hash('sha256', implode('|', [
            $exception::class,
            $exception->getFile(),
            (string) $exception->getLine(),
        ]));

        if (! Cache::add(
            'system-incident:'.$fingerprint,
            true,
            now()->addMinutes(10)
        )) {
            return;
        }

        $reference = substr($fingerprint, 0, 12);
        $sentCount = 0;

        User::query()
            ->where('role', UserRole::Admin->value)
            ->where('status', UserStatus::Active->value)
            ->orderBy('id')
            ->chunkById(100, function ($administrators) use (&$sentCount, $reference): void {
                foreach ($administrators as $administrator) {
                    $administrator->notify(new SchoolNotification(
                        title: 'System issue detected',
                        message: "The application encountered an unexpected server error. Please try again later. Reference: {$reference}.",
                        type: NotificationType::System->value,
                        priority: NotificationPriority::Urgent->value,
                    ));

                    $sentCount++;
                }
            });

        if ($sentCount === 0) {
            Log::warning('A system incident could not be sent because no active administrator accounts exist.', [
                'incident_reference' => $reference,
            ]);
        }
    }

    private function isUnexpectedServerFailure(Throwable $exception): bool
    {
        if ($exception instanceof HttpResponseException) {
            return $exception->getResponse()->getStatusCode() >= 500;
        }

        if (
            $exception instanceof ValidationException
            || $exception instanceof AuthenticationException
            || $exception instanceof AuthorizationException
            || $exception instanceof ModelNotFoundException
        ) {
            return false;
        }

        return ! $exception instanceof HttpExceptionInterface
            || $exception->getStatusCode() >= 500;
    }
}
