<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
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
        Gate::policy(\App\Models\User::class, \App\Policies\UserPolicy::class);
        Gate::policy(\App\Models\Document::class, \App\Policies\DocumentPolicy::class);

        // Keep 'view-admin' as a general gate for menu access, but use constants
        Gate::define('view-admin', function ($user) {
            return $user->isSuperuser() || $user->isAdmin();
        });

        // 'superuser' gate
        Gate::define('superuser', function ($user) {
            return $user->isSuperuser();
        });
    }
}
