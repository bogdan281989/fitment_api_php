<?php

declare(strict_types=1);

require_once __DIR__ . '/../autoload.php';

use Fitment\FitmentClient;

$client = FitmentClient::demo();

echo "=== Motorcycle Tires API Demo ===\n\n";

// 1. List motorcycle brands
$brands = $client->motoTires()->brands();
echo "Demo motorcycle brands (" . count($brands['items']) . "):\n";
foreach ($brands['items'] as $b) {
    echo sprintf(" - #%d %s (%s) — %d models\n", $b['id'], $b['name'], $b['make_key'], $b['models_count']);
}

// 2. Fetch models for Aprilia (id = 1)
$models = $client->motoTires()->models(1, 'Tuono');
if (!empty($models['items'])) {
    $model = $models['items'][0];
    echo "\nSelected model: {$model['name']} (ID: {$model['id']})\n";

    // 3. List years
    $years = $client->motoTires()->years($model['id']);
    if (!empty($years['items'])) {
        $yearRow = $years['items'][0];
        echo "Latest year: {$yearRow['year']} (modification_id: {$yearRow['id']})\n";

        // 4. Full front & rear tire fitment card
        $fitment = $client->motoTires()->modification($yearRow['id']);
        foreach ($fitment->get('tires.front', []) as $front) {
            echo " Front tire: {$front['size']} (metric: " . ($front['metric_size'] ?? '—') . ")\n";
        }
        foreach ($fitment->get('tires.rear', []) as $rear) {
            echo " Rear tire:  {$rear['size']} (metric: " . ($rear['metric_size'] ?? '—') . ")\n";
        }
    }
}

// 5. Reverse lookup by motorcycle tire size
$reverse = $client->motoTires()->searchBySize([
    'size' => '120/70R17',
    'axle' => 'front',
]);
echo "\nMotorcycles matching 120/70R17 front: " . $reverse['total_items'] . "\n";
