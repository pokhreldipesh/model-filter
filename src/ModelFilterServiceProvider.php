<?php

namespace Dipeshpokhrel\ModelFilter;

use Illuminate\Support\ServiceProvider;

class ModelFilterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/model-filter.php', 'model-filter'
        );
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/model-filter.php' => config_path('model-filter.php'),
            ], 'model-filter-config');
        }
    }
}
