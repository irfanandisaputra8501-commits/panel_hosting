<?php

namespace App\Providers;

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
        $settings = \App\Models\Setting::first();
        if ($settings) {
            config(['app.name' => $settings->site_name]);
        }
        \Illuminate\Support\Facades\View::share('siteSetting', $settings);
    }
}
