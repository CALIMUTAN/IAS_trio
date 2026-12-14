<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Hash;

class LoginRequest extends FormRequest
{
    /** Failed attempts allowed before the lock starts. */
    private const MAX_ATTEMPTS = 5;

    /** How long the lock lasts, in seconds. */
    private const LOCK_SECONDS = 60;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
   public function authenticate(): void
    {
        // Blocks the request right away if the account is currently locked
        $this->ensureIsNotRateLimited();

        // Check if the account is suspended
        $user = User::where('email', $this->input('email'))->first();

        if (
            $user &&
            $user->is_suspended &&
            Hash::check($this->input('password'), $user->password)
        ) {
            ActivityLog::recordAuth(
                'Login denied',
                $user->id,
                'Login attempt denied because the account is suspended.'
            );

            throw ValidationException::withMessages([
                'email' => 'Your account has been suspended. Please contact your administrator.',
            ]);
        }

        if (! Auth::attempt(
            [
                'email' => $this->input('email'),
                'password' => $this->input('password'),
                'is_suspended' => false,
            ],
            $this->boolean('remember')
        )) {
            // Count this failure (counter expires after 5 minutes of no failures)
            RateLimiter::hit($this->throttleKey(), 300);

            if (RateLimiter::attempts($this->throttleKey()) >= self::MAX_ATTEMPTS) {
                // Start a fresh, full 60-second lock and reset the failure counter
                RateLimiter::clear($this->throttleKey());
                RateLimiter::hit($this->lockKey(), self::LOCK_SECONDS);

                // Throws the lockout message
                $this->ensureIsNotRateLimited();
            }

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not locked out.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->lockKey(), 1)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->lockKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Key that counts failed attempts (per email and IP).
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }

    /**
     * Key that holds the active lock (per email and IP).
     */
    protected function lockKey(): string
    {
        return $this->throttleKey().'|lock';
    }
}