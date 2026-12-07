<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\UpdatePasswordRequest;
use App\Http\Requests\AuthRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login
    |--------------------------------------------------------------------------
    */

    /**
     * Display the login page.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate the user and redirect to the appropriate dashboard.
     */
    public function login(AuthRequest $request): RedirectResponse
    {
        // Validate credentials, apply rate limiting, and check account status.
        $request->authenticate();

        // Prevent session fixation after authentication.
        $request->session()->regenerate();

        /** @var User $user */
        $user = $request->user();

        // Do not redirect a parent to an inappropriate profile-edit destination.
        $intendedUrl = (string) $request->session()->get('url.intended', '');

        $intendedPath = $intendedUrl !== ''
            ? parse_url($intendedUrl, PHP_URL_PATH)
            : null;

        $profileEditPath = Route::has('profile.edit')
            ? parse_url(route('profile.edit', [], false), PHP_URL_PATH)
            : null;

        if (
            $user->role === UserRole::Parent
            && $profileEditPath !== null
            && $intendedPath === $profileEditPath
        ) {
            $request->session()->forget('url.intended');
        }

        return redirect()->intended($this->dashboardUrl($user));
    }

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    /**
     * Log out the authenticated user and invalidate the session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'You have been logged out successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Forgot Password
    |--------------------------------------------------------------------------
    */

    /**
     * Display the forgot-password page.
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send a password-reset link to the supplied email address.
     */
    public function sendResetLink(
        ForgotPasswordRequest $request
    ): RedirectResponse {
        $identifier = $request->validated('identifier');
        $email = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? $identifier
            : User::query()
                ->where('role', UserRole::Student->value)
                ->where(function ($query) use ($identifier): void {
                    $normalizedIdentifier = Str::lower($identifier);

                    $query->whereRaw('LOWER(username) = ?', [$normalizedIdentifier])
                        ->orWhereHas('student', fn ($students) => $students
                            ->whereRaw('LOWER(student_no) = ?', [$normalizedIdentifier])
                            ->orWhereRaw('LOWER(username) = ?', [$normalizedIdentifier]));
                })
                ->value('email');

        if (! $email) {
            return back()->with(
                'status',
                'If the email or student number is registered, a password reset link has been sent to the linked email address.'
            );
        }

        $status = Password::sendResetLink(['email' => $email]);

        // Keep the response generic to avoid revealing registered accounts.
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'status',
                'If the email or student number is registered, a password reset link has been sent to the linked email address.'
            );
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withInput($request->only('identifier'))
                ->withErrors([
                    'identifier' => 'Please wait before requesting another password reset link.',
                ]);
        }

        return back()
            ->withInput($request->only('identifier'))
            ->withErrors([
                'identifier' => 'Unable to process the password reset request. Please try again.',
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Reset Password
    |--------------------------------------------------------------------------
    */

    /**
     * Display the password-reset form.
     */
    public function showResetPassword(
        Request $request,
        string $token
    ): View {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    /**
     * Reset the user's password using a valid reset token.
     */
    public function resetPassword(
        ResetPasswordRequest $request
    ): RedirectResponse {
        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function (User $user, string $password): void {
                $user->forceFill([
                    // The User model's hashed cast hashes this password.
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => __($status),
                ]);
        }

        return redirect()
            ->route('login')
            ->with(
                'status',
                'Your password has been reset successfully. You can now log in.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Change Password
    |--------------------------------------------------------------------------
    */

    /**
     * Display the change-password page for an authenticated user.
     */
    public function showUpdatePassword(): View
    {
        $user = request()->user();

        return view('auth.update-password', [
            'layout' => match ($user->role->value) {
                'admin' => 'layouts.admin',
                'accountant' => 'layouts.accountants',
                'staff' => 'layouts.staff',
                'teacher' => 'layouts.teacher',
                'student' => 'layouts.student',
                'parent' => 'layouts.parent',
                default => 'layouts.admin',
            },
        ]);
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(
        UpdatePasswordRequest $request
    ): RedirectResponse {
        $user = $request->user();

        $user->forceFill([
            // The User model's hashed cast hashes the new password.
            'password' => $request->validated('password'),
            'remember_token' => Str::random(60),
        ])->save();

        return back()->with(
            'status',
            'Your password has been updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard Redirection
    |--------------------------------------------------------------------------
    */

    /**
     * Determine the dashboard URL for the authenticated user's role.
     */
    private function dashboardUrl(User $user): string
    {
        $role = $user->role;

        // Support both enum-cast roles and string roles.
        $roleValue = $role instanceof UserRole
            ? $role->value
            : (string) $role;

        $routeName = $roleValue.'.dashboard';

        if (Route::has($routeName)) {
            return route($routeName);
        }

        if (Route::has('dashboard')) {
            return route('dashboard');
        }

        // Safe fallback if no dashboard route is configured.
        return route('login');
    }
}
