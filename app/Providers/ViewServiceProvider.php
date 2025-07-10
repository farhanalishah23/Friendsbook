<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            // Site settings
            if (Schema::hasTable('site_settings')) {
                View::share('siteSettings', \App\Models\SiteSetting::pluck('value', 'key'));
            }

            $view->with('isUser', auth()->check() && auth()->user()->hasRole('user'));
            $view->with([
                'currentUserIsAdmin' => auth()->user()?->hasRole('admin'),
                'currentUserIsUser' => auth()->user()?->hasRole('user'),
            ]);

            // Notifications
            $notifications = [];
            $unreadCount = 0;
            if (Auth::check()) {
                $notifications = Auth::user()->notifications()->latest()->take(5)->get();
                $unreadCount = Auth::user()->notifications()->whereNull('read_at')->count();
            }
            $view->with([
                'topBarNotifications' => $notifications,
                'unreadNotificationsCount' => $unreadCount,
            ]);

            // $countriesResponse = Http::get(config('services.countriesnow.countries_url'));
            // $countries = $countriesResponse->json()['data'] ?? [];

            // $view->with('countries', $countries);
        });
    }
}
