<?php

namespace ArvinPass\Laravel;

use Illuminate\Support\ServiceProvider;
use ArvinPass\Client;

class ArvinPassServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/arvinpass.php', 'arvinpass');

        $this->app->singleton(Client::class, function ($app) {
            $config = $app['config']['arvinpass'];

            return new Client(
                $config['api_key'],
                $config['base_url'],
                (bool) $config['verify_ssl']
            );
        });

        $this->app->alias(Client::class, 'arvinpass');
    }

    public function boot()
    {
        $this->publishes([
            __DIR__.'/../config/arvinpass.php' => config_path('arvinpass.php'),
        ], 'config');
    }
}
