<?php

namespace App\Providers;

use App\Support\RoleAccess;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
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
        Paginator::useBootstrapFive();

        Gate::define('access-module', function ($user, string $module): bool {
            return $user->canAccessModule($module);
        });

        Blade::if('role', function (...$roles) {
            $user = auth()->user();

            return $user && $user->hasAnyRole($roles);
        });

        Blade::if('module', function (string $module) {
            $user = auth()->user();

            return $user && $user->canAccessModule($module);
        });
    }
}
