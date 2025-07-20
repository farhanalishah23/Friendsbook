<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Broadcast::routes([
            'middleware' => ['auth:user'], // 👈 change 'auth' → 'auth:user'
        ]);

        require base_path('routes/channels.php');
    }
}
