<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\PayU\PayuService;

class PayuServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        // Publish configuration file
        $this->publishes([
            __DIR__.'/../../config/payu.php' => config_path('payu.php'),
        ], 'config');

        // Load routes
        if (!$this->app->routesAreCached()) {
            require __DIR__.'/../Http/routes/payu.php';
        }

        // Load views
        $this->loadViewsFrom(__DIR__.'/../../resources/views/payu', 'payu');

        // Publish views
        $this->publishes([
            __DIR__.'/../../resources/views/payu' => resource_path('views/vendor/payu'),
        ], 'views');
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        // Merge configuration
        $this->mergeConfigFrom(
            __DIR__.'/../../config/payu.php', 'payu'
        );

        // Register PayU service as singleton
        $this->app->singleton('payu', function ($app) {
            return new PayuService();
        });

        // Register facade alias
        $this->app->booting(function() {
            $loader = \Illuminate\Foundation\AliasLoader::getInstance();
            $loader->alias('PayU', \App\Facades\PayU::class);
        });
    }
}
