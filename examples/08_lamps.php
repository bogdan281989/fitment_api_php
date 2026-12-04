<?php

declare(strict_types=1);

require_once __DIR__ . '/../autoload.php';

use Fitment\FitmentClient;

$client = FitmentClient::demo();

echo "=== Automotive Lamps API Demo ===\n\n";

// 1. List vehicle kinds
$kinds = $client->lamps()->vehicleKinds();
foreach ($kinds['items'] as $k) {
    echo sprintf("Kind #%d: %s (%d brands, %d modifications)\n", $k['id'], $k['name'], $k['brands_count'], $k['modifications_count']);
}

// 2. List passenger car brands (kind_id = 1)
$brands = $client->lamps()->brands(1);
echo "\nDemo car brands (" . count($brands['items']) . "):\n";
foreach ($brands['items'] as $b) {
    echo sprintf(" - #%d %s (%d models)\n", $b['id'], $b['name'], $b['models_count']);
}

if (!empty($brands['items'])) {
    $brand = $brands['items'][0];
    $models = $client->lamps()->models($brand['id'], 1);
    if (!empty($models['items'])) {
        $model = $models['items'][0];
        echo "\nSelected model: {$model['name']} (ID: {$model['id']})\n";

        $mods = $client->lamps()->modifications($model['id']);
        if (!empty($mods['items'])) {
            $mod = $mods['items'][0];
            echo "Selected modification: {$mod['full_name']} (ID: {$mod['id']})\n";

            // Full lamp fitment grouped by position
            $fitment = $client->lamps()->modification($mod['id']);
            echo "Compatible lamps count: {$fitment['lamps_count']}\n";
            foreach ($fitment->get('positions', []) as $group) {
                echo " [{$group['pos_name']}]\n";
                foreach ($group['uses'] as $use) {
                    $labels = array_map(static fn($l) => $l['ece_code'] . ' (' . $l['technology'] . ')', $use['lamps']);
                    echo "   - {$use['use_name']}: " . implode(', ', $labels) . "\n";
                }
            }
        }
    }
}

// 3. Reverse lookup: vehicles using H7 lamps
$reverse = $client->lamps()->searchByLamp(['ece_code' => 'H7']);
echo "\nVehicles compatible with H7 lamps: " . $reverse['total_items'] . "\n";
