<?php

declare(strict_types=1);

require_once __DIR__ . '/../autoload.php';

use Fitment\FitmentClient;

$client = FitmentClient::demo();

// 1. Get brands
$brands = $client->tires()->brands('Audi');
echo "Found " . count($brands['items']) . " brand(s):" . PHP_EOL;
foreach ($brands['items'] as $brand) {
    echo " - [{$brand['id']}] {$brand['name']}" . PHP_EOL;
}

// 2. Select a brand and get models
$audiBrandId = $brands['items'][0]['id'] ?? 1;
$models = $client->tires()->models($audiBrandId, 'A4');
echo "Models for brand ID {$audiBrandId}:" . PHP_EOL;
foreach ($models['items'] as $model) {
    echo " - [{$model['id']}] {$model['name']}" . PHP_EOL;
}

// 3. Get production years
$modelId = $models['items'][0]['id'] ?? 12;
$years = $client->tires()->years($modelId);
echo "Available production years:" . PHP_EOL;
foreach ($years['items'] as $year) {
    echo " - Year: {$year['year']} (modifications: {$year['kits_count']})" . PHP_EOL;
}

// 4. Reverse fitment search by tire size: 205/55 R16
$vehicles = $client->tires()->searchBySize([
    'width' => 205,
    'height' => 55,
    'diameter' => 16,
    'is_stock' => true,
]);
echo "Vehicles matching 205/55 R16: " . ($vehicles['total_items'] ?? count($vehicles['items'])) . PHP_EOL;

// 5. Reverse fitment search by wheel / disk drilling: 5x112, 17 inch
$wheelsSearch = $client->wheels()->searchByWheelSize([
    'drilling' => '5x112',
    'diameter' => 17,
]);
echo "Vehicles matching 5x112 R17: " . ($wheelsSearch['total_items'] ?? count($wheelsSearch['items'])) . PHP_EOL;
