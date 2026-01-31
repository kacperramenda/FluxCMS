<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use App\Models\Settings;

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
        //
        if ($this->app->environment('local')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Share settings globally with all views
        View::composer('*', function ($view) {
            $view->with('settings', Settings::get());
        });

        // Share settings with Inertia
        \Inertia\Inertia::share([
            'settings' => fn() => Settings::get(),
        ]);
    }
}
