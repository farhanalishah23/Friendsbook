<?php

namespace App\Providers;

use App\Services\SettingsService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::defaults(['locale' => App::getLocale()]);

        app()->singleton('settings', function () {
            return new SettingsService();
        });
    }
}
