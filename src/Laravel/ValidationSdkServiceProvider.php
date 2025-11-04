<?php

namespace Bello\ValidationSdk\Laravel;

use Illuminate\Support\ServiceProvider;
use Bello\ValidationSdk\ValidationClient;

class ValidationSdkServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ValidationClient::class, function ($app) {
            $apiKey = config('services.formlex.key') ?? env('FORMLEX_API_KEY');

            return new ValidationClient($apiKey);
        });

        $this->app->alias(ValidationClient::class, 'formlex.validation');
    }
}
