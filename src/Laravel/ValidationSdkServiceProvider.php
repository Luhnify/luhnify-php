<?php

namespace Luhnify\ValidationSdk\Laravel;

use Illuminate\Support\ServiceProvider;
use Luhnify\ValidationSdk\ValidationClient;

class ValidationSdkServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ValidationClient::class, function ($app) {
            $apiKey = config('services.luhnify.key') ?? env('LUHNIFY_API_KEY');

            return new ValidationClient($apiKey);
        });

        $this->app->alias(ValidationClient::class, 'luhnify.validation');
    }
}
