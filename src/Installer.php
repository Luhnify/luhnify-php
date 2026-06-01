<?php

namespace Luhnify\ValidationSdk;

class Installer
{
    public static function postInstall(): void
    {
        $projectRoot = dirname(__DIR__, 4);
        $symfonyConfigDir = $projectRoot . '/config/packages';

        if (is_dir($symfonyConfigDir)) {
            echo "\n\e[32m[Luhnify SDK]\e[0m Symfony environment detected. Configuring bundle...\n";

            $yamlFile = $symfonyConfigDir . '/luhnify.yaml';
            if (!file_exists($yamlFile)) {
                $yamlContent = "services:\n" .
                    "    Luhnify\\ValidationSdk\\ValidationClient:\n" .
                    "        arguments:\n" .
                    "            \$apiKey: '%env(LUHNIFY_API_KEY)%'\n";

                file_put_contents($yamlFile, $yamlContent);
                echo "\e[32m✓ Created configuration: config/packages/luhnify.yaml\e[0m\n";
            }

            $envFile = $projectRoot . '/.env';
            if (file_exists($envFile)) {
                $currentEnv = file_get_contents($envFile);

                if (!str_contains($currentEnv, 'LUHNIFY_API_KEY=')) {
                    $currentEnv .= "\n###> luhnify/luhnify-php ###\n" .
                        "LUHNIFY_API_KEY=YOUR_API_KEY_HERE\n" .
                        "###< luhnify/luhnify-php ###\n";

                    file_put_contents($envFile, $currentEnv);
                    echo "\e[32m✓ Variable LUHNIFY_API_KEY added to your .env file.\e[0m\n";
                }
            }
        }
    }
}