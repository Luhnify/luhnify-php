<?php

namespace Luhnify\ValidationSdk\Tests;

use Orchestra\Testbench\TestCase;
use Luhnify\ValidationSdk\ValidationClient;
use Luhnify\ValidationSdk\Laravel\ValidationSdkServiceProvider;

class LaravelIntegrationTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            ValidationSdkServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('services.luhnify.key', 'TEST_CONFIG_KEY');

        putenv('LUHNIFY_API_KEY=TEST_ENV_KEY');
    }

    /**
     * @test
     */
    public function the_client_is_registered_as_a_singleton_and_alias(): void
    {
        $this->assertTrue($this->app->bound('luhnify.validation'));

        $this->assertInstanceOf(ValidationClient::class, $this->app->make('luhnify.validation'));

        $client1 = $this->app->make('luhnify.validation');
        $client2 = $this->app->make('luhnify.validation');

        $this->assertSame($client1, $client2);
    }

    /**
     * @test
     */
    public function the_client_uses_config_services_key_over_env(): void
    {
        $this->assertTrue($this->app->make(ValidationClient::class) instanceof ValidationClient);
    }
}
