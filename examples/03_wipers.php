<?php

declare(strict_types=1);

require_once __DIR__ . '/../autoload.php';

use Fitment\FitmentClient;

$client = FitmentClient::demo();

// 1. Search wipers by car brand & model
$results = $client->wipers()->search([
    'brand' => 'Audi',
    'model' => 'A4',
]);

echo "Found " . count($results['items']) . " wiper match(es):" . PHP_EOL;
foreach ($results['items'] as $item) {
    echo "Vehicle: {$item['brand']} {$item['model']} ({$item['modification']})" . PHP_EOL;
    echo "Mount type: " . ($item['fitment']['mount_type'] ?? 'Standard') . PHP_EOL;
    echo "Driver wiper: " . ($item['fitment']['driver_length'] ?? '-') . " mm" . PHP_EOL;
    echo "Passenger wiper: " . ($item['fitment']['passenger_length'] ?? '-') . " mm" . PHP_EOL;
    echo "Rear wiper: " . ($item['fitment']['rear_length'] ?? 'None') . PHP_EOL;
}
