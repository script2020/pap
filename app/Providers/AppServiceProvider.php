<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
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
        // Paginação com Bootstrap 5
        Paginator::useBootstrapFive();

        // (opcional) evitar erro de key length em MySQL antigos
        Schema::defaultStringLength(191);
    }
}
