<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Cache;

class LogUserLogout
{
    public function handle(Logout $event): void
    {
        Cache::forget('user-is-online-' . $event->user->id);
    }
}
