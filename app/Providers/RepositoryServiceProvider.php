<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Repositories\Contracts\VehicleRepositoryInterface::class,
            \App\Repositories\VehicleRepository::class
        );
        $this->app->bind(
            \App\Repositories\Contracts\ServiceRecordRepositoryInterface::class,
            \App\Repositories\ServiceRecordRepository::class
        );
        $this->app->bind(
            \App\Repositories\Contracts\MlLogRepositoryInterface::class,
            \App\Repositories\MlLogRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
