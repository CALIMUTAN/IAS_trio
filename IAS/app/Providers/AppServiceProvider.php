<?php

namespace App\Providers;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Password::defaults(function () {
            $rule = Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols();

            return $this->app->isProduction()
                ? $rule->uncompromised()
                : $rule;
        });

        // ---- Login activity (shown on the "Login activity" tab) ----

        Event::listen(Login::class, fn (Login $e) =>
            ActivityLog::recordAuth('Login', $e->user->id, 'Signed in as '.$e->user->email));

        Event::listen(Logout::class, fn (Logout $e) => $e->user
            ? ActivityLog::recordAuth('Logout', $e->user->id)
            : null);

        Event::listen(Failed::class, fn (Failed $e) =>
            ActivityLog::recordAuth('Failed login', $e->user?->id, 'Email tried: '.($e->credentials['email'] ?? 'unknown')));

        Event::listen(Lockout::class, fn (Lockout $e) =>
            ActivityLog::recordAuth('Lockout', null, 'Too many attempts for: '.$e->request->input('email')));
    }
}