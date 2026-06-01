<?php

namespace Luhnify\ValidationSdk\Console;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'luhnify:install';
    protected $description = 'Configure the Luhnify SDK variables and environment';

    public function handle()
    {
        $this->info('Initializing Luhnify SDK configuration...');

        $apiKey = $this->secret('Please enter your Luhnify API Key (X-API-Key):');

        if ($apiKey) {
            $this->writeApiKeyToEnv($apiKey);
            $this->info('✓ LUHNIFY_API_KEY successfully added to your .env file.');
        }

        $this->call('vendor:publish', [
            '--provider' => "Luhnify\ValidationSdk\LuhnifyServiceProvider",
            '--tag' => "luhnify-config"
        ]);

        $this->info('🚀 Luhnify SDK is fully installed and ready to roll!');
    }

    protected function writeApiKeyToEnv(string $key)
    {
        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $currentEnv = file_get_contents($envPath);

            if (str_contains($currentEnv, 'LUHNIFY_API_KEY=')) {
                $currentEnv = preg_replace('/LUHNIFY_API_KEY=.*/', 'LUHNIFY_API_KEY=' . $key, $currentEnv);
            } else {
                $currentEnv .= "\nLUHNIFY_API_KEY=" . $key . "\n";
            }

            file_put_contents($envPath, $currentEnv);
        }
    }
}