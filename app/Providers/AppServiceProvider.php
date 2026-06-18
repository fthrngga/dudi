<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Http\ViewComposers\DashboardComposer;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('dashboard.index', DashboardComposer::class);

        View::composer('*', function ($view) {
            try {
                $view->with('settings', Setting::allSettings());
            } catch (\Exception $e) {
                $view->with('settings', []);
            }
        });
    }
}
