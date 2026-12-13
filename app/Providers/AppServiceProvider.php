<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
        // Gunakan Bootstrap untuk styling pagination
        Paginator::useBootstrap();

        // Atau gunakan view custom kita
        // Paginator::defaultView('vendor.pagination.modern');
        // Paginator::defaultSimpleView('vendor.pagination.simple-modern');
    }
}
