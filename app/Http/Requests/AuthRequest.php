<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthRequest extends FormRequest
{
    /**
     * Maximum failed login attempts.
     */
    private const MAX_ATTEMPTS = 5;

    /**
     * Rate-limit decay period in seconds.
     */
    private const DECAY_SECONDS = 60;

    /**
     * Allow guests to submit the login form.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Login validation rules.
     */
    public function rules(): array
    {
        return [
            'identifier' => [
                'required',
                'string',
                'max:255',
            ],

            'password' => [
                'required',
                'string',
            ],

            'remember' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    /**
     * Human-readable validation attributes.
     */
    public function attributes(): array
    {
        return [
            'identifier' => 'email address or student number',
            'password' => 'password',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'identifier.required' => 'Please enter your email address or student number.',
            'identifier.max' => 'The email address or student number must not exceed 255 characters.',
            'password.required' => 'Please enter your password.',
        ];
    }

    /**
     * Normalize input before validation.
     */
    protected function prepareForValidation(): void
    {
        $identifier = $this->input('identifier');
        $identifier = is_string($identifier) ? trim($identifier) : $identifier;

        $this->merge([
            'identifier' => is_string($identifier) && filter_var($identifier, FILTER_VALIDATE_EMAIL)
                ? Str::lower($identifier)
                : $identifier,
            'remember' => $this->boolean('remember'),
        ]);
    }

    /**
     * Authenticate the user.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $identifier = $this->validated('identifier');
        $userId = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? User::query()
                ->where('email', $identifier)
                ->where('role', '!=', UserRole::Student->value)
                ->value('id')
            : User::query()
                ->where('role', UserRole::Student->value)
                ->where(function ($query) use ($identifier): void {
                    $normalizedIdentifier = Str::lower($identifier);

                    $query->whereRaw('LOWER(username) = ?', [$normalizedIdentifier])
                        ->orWhereHas('student', fn ($students) => $students
                            ->whereRaw('LOWER(student_no) = ?', [$normalizedIdentifier])
                            ->orWhereRaw('LOWER(username) = ?', [$normalizedIdentifier]));
                })
                ->value('id');

        $authenticated = $userId !== null && Auth::attempt(
            [
                'id' => $userId,
                'password' => $this->validated('password'),
            ],
            $this->boolean('remember')
        );

        if (! $authenticated) {
            RateLimiter::hit(
                $this->throttleKey(),
                self::DECAY_SECONDS
            );

            throw ValidationException::withMessages([
                'identifier' => 'These credentials do not match our records.',
            ]);
        }

        $user = Auth::user();

        if (! $user instanceof User || ! $user->isActive()) {
            Auth::logout();

            // Do not leave a rejected login authenticated in the session.
            $this->session()->regenerateToken();

            throw ValidationException::withMessages([
                'identifier' => 'Your account is not active. Please contact the school administration.',
            ]);
        }

        $loggedInAt = now();
        DB::transaction(function () use ($user, $loggedInAt): void {
            $user->logins()->create(['logged_in_at' => $loggedInAt]);
            $user->last_login_at = $loggedInAt;
            $user->save();
        });

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Reject requests that have exceeded the login attempt limit.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        $key = $this->throttleKey();

        if (! RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($key);

        $minutes = (int) ceil($seconds / 60);

        $message = $minutes > 1
            ? "Too many login attempts. Please try again in {$minutes} minutes."
            : "Too many login attempts. Please try again in {$seconds} seconds.";

        throw ValidationException::withMessages([
            'identifier' => $message,
        ]);
    }

    /**
     * Build a rate-limit key using the login identifier and IP.
     */
    public function throttleKey(): string
    {
        $identifier = trim((string) $this->input('identifier'));
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $identifier = Str::lower($identifier);
        }

        return Str::transliterate($identifier.'|'.$this->ip());
    }
}
