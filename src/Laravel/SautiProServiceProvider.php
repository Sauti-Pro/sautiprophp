<?php

namespace SautiPro\Laravel;

use Illuminate\Support\ServiceProvider;
use SautiPro\Client;

class SautiProServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/sautipro.php', 'sautipro');

        $this->app->singleton(Client::class, fn ($app) => new Client(
            (string) $app['config']->get('sautipro.key'),
            $app['config']->get('sautipro.url'),
            (int) $app['config']->get('sautipro.timeout', 30),
        ));
        $this->app->alias(Client::class, 'sautipro');
    }

    public function boot(): void
    {
        $this->publishes([__DIR__ . '/../../config/sautipro.php' => config_path('sautipro.php')], 'sautipro-config');
    }
}
