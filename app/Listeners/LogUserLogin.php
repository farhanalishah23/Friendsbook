<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Cache;

class LogUserLogin
{
    public function handle(Login $event): void
    {
        Cache::put('user-is-online-' . $event->user->id, true, now()->addMinutes(10));
    }
}
