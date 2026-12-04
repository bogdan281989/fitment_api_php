# Fitment API PHP SDK

[![PHP Version](https://img.shields.io/badge/php-%3E%3D7.4%20%7C%208.x-8892BF.svg)](https://php.net)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

Official PHP client library (SDK) for connecting to **[Fitment API](https://fitment-api.com)** in applications running on **PHP 7.4, 8.0, 8.1, 8.2, 8.3, 8.4+**.

The library provides an intuitive, object-oriented interface for fast integration of automotive fitment and catalog data:
- 🚗 **Tires & Wheels** (`/v1/tires`): step-by-step vehicle fitment selection, factory and tuning tire/wheel sizes, bolt pattern specifications (PCD, DIA, ET offset, bolts), and reverse vehicle lookup by tire size or wheel drilling.
- 🏍️ **Motorcycle Tires** (`/v1/moto-tires`): dedicated motorcycle tire fitment across 90+ brands (front & rear wheel sizes in metric, inch, alpha, and flotation designations with precomputed metric equivalents) and reverse motorcycle lookup by tire size.
- 🌧️ **Windshield Wipers** (`/v1/wipers`): vehicle wiper lookup, driver and passenger blade lengths (mm), rear wiper blades, and wiper arm mount types (Push Button, Hook, Pinch Tab, Side Pin, etc.).
- 🔋 **Batteries** (`/v1/batteries`): full fitment specs across 4 isolated transport types: passenger cars (`cars`), motorcycles/scooters (`moto`), commercial trucks (`truck`), and boats/marine (`boat`); capacity range (Ah), terminal polarity, and exact casing dimensions (L × W × H in mm).
- 🖼️ **Product Images** (`/v1/images`): studio product photographs of tires and wheels matched by brand and model.
- 📊 **Statistics & Discovery**: aggregate catalog counts, OpenAPI 3.0 JSON specification, and health checks.

---

## ⚡ Key Features

- **Wide PHP Compatibility:** Works seamlessly on **PHP 7.4** up to the latest **PHP 8.4+** (strict types, zero deprecation warnings on PHP 8.1–8.4).
- **Zero Required External Dependencies:** Runs out of the box on plain PHP using the built-in, high-performance `CurlHttpClient`, with an automatic fallback to `StreamHttpClient` (`file_get_contents` / stream contexts) if cURL is disabled.
- **PSR-18 / PSR-17 Compatible:** Allows you to plug in any PSR-18 HTTP client (e.g. Guzzle, Symfony HttpClient) via the included `Psr18HttpClient` adapter.
- **Instant Demo Mode:** Supports immediate testing without an account or credit card via `FitmentClient::demo()`.
- **Developer-Friendly Responses:** The `ApiResponse` class supports array syntax (`$res['items']`), dot notation access (`$res->get('car.brand.name')`), `foreach` iteration, `Countable`, and `jsonSerialize()`.
- **Automatic Pagination:** The `Paginator` utility allows seamless iteration across all result pages in a single loop.
- **Rate Limit Tracking:** Direct access to server rate limit headers (`X-RateLimit-Limit`, `X-RateLimit-Remaining`, `X-RateLimit-Reset`, `X-Demo-Mode`).
- **Configurable Network Retry:** Automatic retry with backoff delay for transient network connection failures.
- **Expressive Exception Hierarchy:** Granular exceptions for `401/403` authentication, `429` rate limits, `404` not found, `400` validation, `5xx` server, and network errors.

---

## 📦 Installation

### Option 1. Via Composer (Recommended)

```bash
composer require bogdan281989/fitment-sdk
```

### Option 2. Without Composer (Standalone)

If you are using a project without Composer (e.g., a WordPress plugin, OpenCart module, or custom legacy application), simply include the standalone autoloader:

```php
require_once __DIR__ . '/fitment-sdk/autoload.php';
```

---

## 🚀 Quick Start

### 1. Free Demo Mode (No registration required)

```php
<?php

use Fitment\FitmentClient;

// Initialize client with the public demo key
$client = FitmentClient::demo();

// Fetch car brands for tires
$brands = $client->tires()->brands();

foreach ($brands['items'] as $brand) {
    echo $brand['name'] . PHP_EOL;
}
```

### 2. Production Mode (Live API Key)

```php
<?php

use Fitment\FitmentClient;
use Fitment\Config;

// Initialize with your live API key
$client = new FitmentClient('fit_live_your_actual_api_key');

// Or with advanced options:
$client = new FitmentClient([
    'api_key'        => 'fit_live_your_actual_api_key',
    'base_url'       => 'https://api.fitment-api.com', // Default
    'timeout'        => 15,                           // Request timeout in seconds
    'auth_method'    => Config::AUTH_METHOD_BEARER,   // Or Config::AUTH_METHOD_X_API_TOKEN
    'retry_attempts' => 2,                            // Auto-retry on transient network errors
    'retry_delay_ms' => 500,                          // Delay between retries
]);
```

---

## 📖 Usage by Service

### 🚗 1. Tires & Wheels (`$client->tires()`)

Tires and wheels share a unified fitment dataset under `/v1/tires`.

#### Step-by-Step Vehicle Fitment Selection:
```php
// 1. Find brand
$brands = $client->tires()->brands('Audi');
$brandId = $brands['items'][0]['id'];

// 2. Select model
$models = $client->tires()->models($brandId, 'A4');
$modelId = $models['items'][0]['id'];

// 3. Get production years
$years = $client->tires()->years($modelId);
$year = $years['items'][0]['year'];

// 4. Get modifications for the selected year
$modifications = $client->tires()->modificationsByYear($modelId, $year);
$modId = $modifications['items'][0]['id'];

// 5. Full fitment card (bolt pattern, factory/tuning tires, wheels)
$fitment = $client->tires()->modification($modId);

echo "Car: " . $fitment->get('car.brand.name') . " " . $fitment->get('car.model.name') . PHP_EOL;
echo "Bolt Pattern: " . $fitment->get('wheel_specs.drilling') . " (DIA: " . $fitment->get('wheel_specs.dia') . ")\n";

// Iterate through OEM factory tire sizes
foreach ($fitment->get('tires.factory') as $tire) {
    echo "Factory tire: " . $tire['size'] . PHP_EOL;
}
```

#### Reverse Fitment: Find Vehicles by Tire Size
```php
// Find all vehicles compatible with tire size 205/55 R16
$vehicles = $client->tires()->searchBySize([
    'width'    => 205,
    'height'   => 55,
    'diameter' => 16,
    'is_stock' => true,
]);

echo "Matching vehicles: " . $vehicles['total_items'] . PHP_EOL;
```

#### Reverse Fitment: Find Vehicles by Wheel / Rim Parameters
```php
// Find vehicles matching bolt pattern 5x112 and 18-inch diameter
$vehicles = $client->tires()->searchByWheelSize([
    'drilling' => '5x112',
    'diameter' => 18,
]);
```

---

### 🏍️ 1.5. Motorcycle Tires (`$client->motoTires()`)

Dedicated motorcycle tire fitment section (`/v1/moto-tires`, scope `moto_tires`), independent from passenger car tires:

```php
// 1. Find motorcycle brand (by name or slug)
$brands = $client->motoTires()->brands('BMW');
$brandId = $brands['items'][0]['id'];

// 2. Select motorcycle model
$models = $client->motoTires()->models($brandId, 'S1000RR');
$modelId = $models['items'][0]['id'];

// 3. Get production years (or call fitmentByYear directly)
$years = $client->motoTires()->years($modelId);
$modId = $years['items'][0]['id'];

// 4. Full front & rear tire fitment card
$fitment = $client->motoTires()->modification($modId);
foreach ($fitment->get('tires.front') as $front) {
    echo "Front tire: {$front['size']} ({$front['size_system']})" . PHP_EOL;
}
foreach ($fitment->get('tires.rear') as $rear) {
    echo "Rear tire: {$rear['size']} ({$rear['size_system']})" . PHP_EOL;
}

// 5. Reverse lookup: find motorcycles by tire size (metric, inch, alpha, flotation)
$bikes = $client->motoTires()->searchBySize([
    'size' => '120/70R17',
    'axle' => 'front',
]);
```

---

### 💡 1.6. Automotive Lamps (`$client->lamps()`)

Cascading automotive lamp fitment (`/v1/lamps`, scope `lamps`) supporting Cars (`kind_id=1`), Trucks/Buses (`kind_id=2`), and Motorcycles (`kind_id=3`):

```php
// 1. List vehicle kinds and passenger car brands (kind_id = 1)
$kinds = $client->lamps()->vehicleKinds();
$brands = $client->lamps()->brands(1, 'AUDI');
$brandId = $brands['items'][0]['id'];

// 2. List models and modifications (with optional year filter)
$models = $client->lamps()->models($brandId, 1, 'A4');
$modelId = $models['items'][0]['id'];
$mods = $client->lamps()->modifications($modelId, ['year' => 2012]);
$carId = $mods['items'][0]['id'];

// 3. Get full lamp fitment grouped by position + flat list
$fitment = $client->lamps()->modification($carId);
foreach ($fitment->get('positions', []) as $group) {
    echo "[{$group['pos_name']}]" . PHP_EOL;
    foreach ($group['uses'] as $use) {
        echo "  - {$use['use_name']} (" . count($use['lamps']) . " lamps)" . PHP_EOL;
    }
}

// 4. Reverse lookup: find vehicles compatible with H7 lamps
$vehicles = $client->lamps()->searchByLamp([
    'ece_code' => 'H7',
    'brand'    => 'AUDI',
]);
```

---

### 🌧️ 2. Windshield Wipers (`$client->wipers()`)

```php
// Quick search for wipers by car brand & model
$search = $client->wipers()->search([
    'brand' => 'BMW',
    'model' => 'X5',
]);

foreach ($search['items'] as $item) {
    echo "Vehicle: {$item['brand']} {$item['model']} ({$item['modification']})" . PHP_EOL;
    echo "Mount type: " . $item['fitment']['mount_type'] . PHP_EOL;
    echo "Driver wiper: " . $item['fitment']['driver_length'] . " мм" . PHP_EOL;
    echo "Passenger wiper: " . $item['fitment']['passenger_length'] . " мм" . PHP_EOL;
    echo "Rear wiper: " . ($item['fitment']['rear_length'] ?? 'None') . PHP_EOL;
}
```

---

### 🔋 3. Batteries (`$client->batteries()`)

Supports 4 transport types: `cars`, `moto`, `truck`, `boat`.

```php
// List available transport categories
$types = $client->batteries()->transportTypes();

// Scoped category helper: Passenger cars
$carBrands = $client->batteries()->cars()->brands('Toyota');

// Scoped category helper: Motorcycles search
$motoBatteries = $client->batteries()->moto()->search([
    'capacity' => 12,
    'polarity' => 'L+',
]);

// Full battery card by modification ID
$battery = $client->batteries()->cars()->modification(501);

echo "Capacity: " . $battery->get('battery.specs.capacity') . " Ah\n";
echo "Polarity: " . $battery->get('battery.specs.polarity') . "\n";

foreach ($battery->get('battery.sizes') as $size) {
    echo "Dimensions: {$size['length']}x{$size['width']}x{$size['height']} mm (OEM: " . ($size['is_main'] ? 'Yes' : 'No') . ")\n";
}
```

---

### 🖼️ 4. Product Images Catalog (`$client->images()`)

```php
// Find photograph of a tire
$tirePhoto = $client->images()->search('Continental', 'PremiumContact 6', 'tire');
echo "Tire Photo URL: " . $tirePhoto['image_url'] . PHP_EOL;

// Find photograph of a wheel rim
$wheelPhoto = $client->images()->search('BBS', 'CH-R', 'disk');
echo "Wheel Photo URL: " . $wheelPhoto['image_url'] . PHP_EOL;
```

---

### 🔄 5. Automatic Pagination (`Paginator`)

Instead of writing manual loops to manage `page` and `total_pages`, use `Paginator` to stream results across pages:

```php
$paginator = $client->paginate(function (int $page) use ($client) {
    return $client->tires()->brands(null, $page, 50);
});

// Automatically requests subsequent pages as you iterate
foreach ($paginator as $brand) {
    echo $brand['name'] . PHP_EOL;
}

// Or collect all items across all pages into a flat array:
$allBrands = $paginator->all();
```

---

### ⏱️ 6. Working with Rate Limits

```php
$res = $client->tires()->brands();

$rateLimit = $client->getLastRateLimit();
if ($rateLimit !== null) {
    echo "Daily Limit: " . ($rateLimit->getLimit() ?? 'unlimited') . PHP_EOL;
    echo "Remaining Requests: " . $rateLimit->getRemaining() . PHP_EOL;
    echo "Resets at: " . $rateLimit->getResetDateTime()->format('Y-m-d H:i:s T') . PHP_EOL;
    echo "Is Demo Mode: " . ($rateLimit->isDemo() ? 'Yes' : 'No') . PHP_EOL;
}
```

---

### 🛡️ 7. Error & Exception Handling

All SDK exceptions implement `Fitment\Exceptions\FitmentException`:

```php
use Fitment\Exceptions\AuthenticationException;
use Fitment\Exceptions\RateLimitExceededException;
use Fitment\Exceptions\NotFoundException;
use Fitment\Exceptions\ValidationException;
use Fitment\Exceptions\ServerException;
use Fitment\Exceptions\NetworkException;

try {
    $client->tires()->modification(999999);
} catch (AuthenticationException $e) {
    // 401 Unauthorized or 403 Forbidden
    echo "Auth error [{$e->getStatusCode()}]: " . $e->getMessage();
} catch (RateLimitExceededException $e) {
    // 429 Too Many Requests
    echo "Rate limit exceeded! Limit: {$e->getRateLimit()}, resets at: {$e->getRateLimitReset()}";
} catch (NotFoundException $e) {
    // 404 Not Found
    echo "Resource not found: " . $e->getMessage();
} catch (ValidationException $e) {
    // 400 Bad Request
    echo "Validation error: " . $e->getMessage();
    print_r($e->getErrors());
} catch (ServerException $e) {
    // 500 or 503 Internal Server Error
    echo "Fitment API server error: " . $e->getMessage();
} catch (NetworkException $e) {
    // Connection timeout, DNS failure, cURL error
    echo "Network failure: " . $e->getMessage();
}
```

---

## 🧪 Running Tests

The SDK includes a comprehensive test suite. You can run the tests using the standalone runner (no PHPUnit or Composer required):

```bash
php tests/run_tests.php
```

Or using PHPUnit:

```bash
./vendor/bin/phpunit
```

---

## 📄 License

This library is licensed under the [MIT License](LICENSE).
