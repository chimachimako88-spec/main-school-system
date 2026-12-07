<?php

declare(strict_types=1);

namespace App\Http\Controllers\Concerns;

use App\Models\Payment;
use BackedEnum;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

/**
 * Role and redirect logic shared by PaymentController and
 * PaystackPaymentController, so both apply the same rules.
 *
 * The methods are private: each controller that uses this trait gets its own
 * private copy, and nothing outside the controller can call them.
 */
trait ResolvesPaymentAccess
{
    /**
     * Role of a user as a plain string.
     */
    private function roleOf(Authenticatable $user): string
    {
        return $user->role instanceof BackedEnum ? (string) $user->role->value : (string) $user->role;
    }

    /**
     * Role of the signed-in user as a plain string ('' when signed out).
     */
    private function currentRole(): string
    {
        $user = auth()->user();

        return $user ? $this->roleOf($user) : '';
    }

    /**
     * True when the user is the parent/guardian of the given student.
     */
    private function isGuardianOf(?Authenticatable $user, ?object $student): bool
    {
        if ($user === null || $student === null) {
            return false;
        }

        // Adjust to your parent/guardian relationship if it is named differently.
        $guardian = method_exists($student, 'parentGuardian') ? $student->parentGuardian : null;

        return $guardian !== null && (
            (int) ($guardian->user_id ?? 0) === (int) $user->getAuthIdentifier()
            || strcasecmp((string) ($guardian->email ?? ''), (string) $user->email) === 0
        );
    }

    /**
     * Name of the route where this role views a payment, or null when the
     * role has no such page or the route is not defined.
     */
    private function paymentRoute(string $role): ?string
    {
        $routeName = match ($role) {
            'admin', 'accountant' => 'admin.payments.show',
            'parent' => 'parent.payments.show',
            default => null,
        };

        return ($routeName !== null && Route::has($routeName)) ? $routeName : null;
    }

    /**
     * Redirect to the page where this role can view the payment, or null
     * when no such page exists (the caller then falls back to the dashboard).
     */
    private function paymentView(string $role, Payment $payment): ?RedirectResponse
    {
        $routeName = $this->paymentRoute($role);

        return $routeName !== null
            ? redirect()->route($routeName, $payment)
            : null;
    }
}
