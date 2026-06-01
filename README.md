# Luhnify SDK for PHP

[![Latest Stable Version](https://img.shields.io/badge/stable-v1.0.0-blue.svg)](https://github.com/Luhnify/luhnify-php)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

The official PHP SDK to integrate the **Luhnify** API natively into any PHP, Laravel, or Symfony project. Validate official identity documents (DNI, NIE, Passports, etc.) fast, securely, and with centralized infrastructure.

---

## 🚀 1. Base Installation

Add the package to your project using Composer:

```bash
composer require luhnify/luhnify-php
```

---

## 📦 2. Environment Configuration

Depending on your application's architecture, choose your project type below to complete the setup in a single step:

### 🔹 Option A: If you are using Laravel (Automatic)

The SDK features *Package Autodiscovery*, meaning Laravel will automatically detect the package without requiring you to register Service Providers manually.

1. **Run the installation wizard:**
   Execute the following Artisan command in your terminal:

```bash
php artisan luhnify:install
```

2. **What this command does for you:**
    - Securely prompts you for your private Luhnify API Key (`X-API-Key`) in the console.
    - **Automatically injects** the `LUHNIFY_API_KEY=your_key` variable at the end of your `.env` file.
    - Publishes the framework configuration file to `config/luhnify.php`.
    - Registers the client as a `singleton` in the service container, ready for Dependency Injection.

---

### 🔹 Option B: If you are using Symfony (Automatic Script)

Thanks to the built-in installer hooked into Composer's lifecycle, the SDK auto-configures itself upon download without requiring manual YAML service mapping.

1. **Check your project files:**
   After running `composer require`, the SDK will automatically create two things in your project:
    - A global configuration file at `config/packages/luhnify.yaml`.
    - An environment variable block at the bottom of your `.env` file.

2. **Add your API Key:**
   Open your `.env` file and replace the placeholder value with your real credential:

```env
# .env
###> luhnify/luhnify-php ###
LUHNIFY_API_KEY=your_real_luhnify_api_key_here
###< luhnify/luhnify-php ###
```

That's it! Symfony's Autowiring now automatically knows how to instantiate and inject the client into your controllers using this variable.

---

### 🔹 Option C: Native PHP / Vanilla PHP (Manual)

If you are not using a framework or are working on a custom legacy setup, initialization is performed explicitly at your application's entry point.

1. **Require the Composer Autoload** at the top of your script.

2. **Instantiate the client manually:**

```php
<?php
require_once __DIR__ . '/vendor/autoload.php';

use Luhnify\ValidationSdk\ValidationClient;

// It is highly recommended to read the key from system environment variables
$apiKey = getenv('LUHNIFY_API_KEY') ?: 'your_direct_api_key_here';

$luhnify = new ValidationClient($apiKey);
```

---

## ⚡ 3. Quick Usage Example

Once configured, performing a document validation is exactly the same across all environments:

```php
use Luhnify\ValidationSdk\ValidationPayload;
use Luhnify\ValidationSdk\LuhnifyException;

// 1. Prepare the document data you want to validate
$payload = new ValidationPayload([
    'country_code'    => 'es',
    'document_type'   => 'dni',
    'document_number' => '12345678Z'
]);

try {
    // 2. Execute validation against the official API
    $result = $luhnify->ValidateDocument($payload);

    if ($result->valid) {
        echo "Success: The document is valid.";
    } else {
        echo "Warning: The document did not pass validation rules.";
    }

} catch (LuhnifyException $e) {
    echo "Luhnify API Error ({$e->getStatusCode()}): " . $e->getMessage();
} catch (\Exception $e) {
    echo "Unexpected system error: " . $e->getMessage();
}
```

---

## 🔒 Security

- Never hardcode your `LUHNIFY_API_KEY` directly into version-controlled files. Always utilize `.env` files.
- All requests are securely performed over HTTPS targeting `https://api.luhnify.com/v1`.

---

## 📄 License

This SDK is distributed under the **MIT License**. See the [LICENSE](LICENSE) file for more information.