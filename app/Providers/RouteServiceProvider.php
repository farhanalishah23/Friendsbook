<?php

namespace App\Providers;

use App\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\PreventSeller;
use Illuminate\Cache\RateLimiting\Limit;
use App\Http\Middleware\LanguageMiddleware;
use Illuminate\Support\Facades\RateLimiter;
use App\Http\Middleware\RedirectIfAuthenticated;
use Spatie\Permission\Middleware\RoleMiddleware;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Called before routes are registered.
     */
    public function boot(): void
    {
        // Register custom middleware aliases here
        // Route::aliasMiddleware('role', RoleMiddleware::class);
        // Route::aliasMiddleware('auth', Authenticate::class);
        // Route::aliasMiddleware('guest', RedirectIfAuthenticated::class);
        // Route::aliasMiddleware('prevent.seller', PreventSeller::class);
        // Route::aliasMiddleware('setLocale', LanguageMiddleware::class);

        $this->routes(function () {
            // Web routes
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // API routes
            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));
        });

        RateLimiter::for('review-submission', function ($request) {
            return Limit::perMinute(1)->by($request->ip()); // 1 review per minute per IP
        });
    }
}
