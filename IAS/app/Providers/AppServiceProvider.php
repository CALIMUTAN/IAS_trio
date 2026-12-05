<?php

namespace App\Providers;

use App\Models\AuditLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(Login::class, function (Login $event) {
            AuditLog::create([
                'user_id'     => $event->user->id,
                'action'      => 'login',
                'description' => 'Logged in',
                'ip_address'  => request()->ip(),
            ]);
        });
    }
}