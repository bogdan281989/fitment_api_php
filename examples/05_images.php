<?php

declare(strict_types=1);

require_once __DIR__ . '/../autoload.php';

use Fitment\FitmentClient;

$client = FitmentClient::demo();

// 1. Search tire photo by brand and model
$image = $client->images()->search('Michelin', 'Pilot Sport 4', 'tire');
echo "Tire photo search result:" . PHP_EOL;
echo "Brand: " . ($image['brand'] ?? 'Unknown') . PHP_EOL;
echo "Model: " . ($image['model'] ?? 'Unknown') . PHP_EOL;
echo "Image URL: " . ($image['image_url'] ?? 'Not found') . PHP_EOL;

// 2. Search wheel / disk photo
$diskImage = $client->images()->search('OZ Racing', 'Superturismo GT', 'disk');
echo "Disk Image URL: " . ($diskImage['image_url'] ?? 'Not found') . PHP_EOL;
