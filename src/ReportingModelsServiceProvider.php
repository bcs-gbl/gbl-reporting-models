<?php

namespace Gbl\ReportingModels;

use Illuminate\Support\ServiceProvider;

class ReportingModelsServiceProvider extends ServiceProvider
{
    /**
     * A csomag inicializálása.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/reportingmodels.php' => config_path('reportingmodels.php'),
        ], 'reportingmodels-config');

        $this->publishes([
            __DIR__.'/../database/migrations/' => database_path('migrations'),
        ], 'reportingmodels-migrations');

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    /**
     * Szolgáltatások regisztrálása.
     */
    public function register(): void
    {
        // Későbbi bind-ek, helper-ek, config merge, stb.
    }
}
