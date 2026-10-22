<?php

declare(strict_types=1);

require_once __DIR__ . '/../autoload.php';

use Fitment\FitmentClient;

$client = FitmentClient::demo();

// 1. List supported transport types
$transportTypes = $client->batteries()->transportTypes();
echo "Supported transport types:" . PHP_EOL;
foreach ($transportTypes['items'] as $type) {
    echo " - {$type['type']} ({$type['label']}): {$type['brands_count']} brands" . PHP_EOL;
}

// 2. Using scoped helper for passenger cars
$carBrands = $client->batteries()->cars()->brands('BMW');
echo "Found " . count($carBrands['items']) . " BMW battery match in cars." . PHP_EOL;

// 3. Search batteries for motorcycles by capacity
$motoBatteries = $client->batteries()->moto()->search([
    'capacity' => 12,
]);
echo "Motorcycle batteries around 12 Ah: " . count($motoBatteries['items']) . PHP_EOL;
