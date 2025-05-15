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
        // Itt regisztrálhatsz később pl. migrációkat, configokat, stb.
    }

    /**
     * Szolgáltatások regisztrálása.
     */
    public function register(): void
    {
        // Későbbi bind-ek, helper-ek, config merge, stb.
    }
}
