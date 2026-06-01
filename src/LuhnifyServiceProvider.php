<?php

namespace Luhnify\ValidationSdk;

use Illuminate\Support\ServiceProvider;

class LuhnifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/luhnify.php', 'services.luhnify');

        $this->app->singleton(ValidationClient::class, function ($app) {
            $apiKey = config('services.luhnify.key');

            return new ValidationClient($apiKey);
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/luhnify.php' => config_path('luhnify.php'),
            ], 'luhnify-config');

            $this->commands([
                Console\InstallCommand::class,
            ]);
        }
    }
}