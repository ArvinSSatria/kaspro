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
        \App\Models\Company::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\User::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Outlet::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Warehouse::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Role::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Setting::observe(\App\Observers\AuditLogObserver::class);
    }
}
