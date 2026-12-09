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
        $this->app->bind(
            \App\Services\Routing\RoutingServiceInterface::class,
            \App\Services\Routing\Providers\NullRoutingProvider::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Pagination\Paginator::defaultView('vendor.pagination.tripmate-admin');
        \Illuminate\Pagination\Paginator::defaultSimpleView('vendor.pagination.tripmate-admin');
    }
}
