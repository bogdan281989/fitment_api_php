<?php

declare(strict_types=1);

require_once __DIR__ . '/../autoload.php';

use Fitment\FitmentClient;

// 1. Initialize client using the public Demo Key (or pass your live key)
$client = FitmentClient::demo();

// Or for production:
// $client = new FitmentClient('fit_live_your_actual_api_key');

// 2. Fetch API Discovery info
$info = $client->discovery()->v1();
echo "Fitment API Version: " . $info['version'] . PHP_EOL;

// 3. Inspect Rate Limit headers returned by the server
$rateLimit = $client->getLastRateLimit();
if ($rateLimit !== null) {
    echo "Rate Limit: " . ($rateLimit->getLimit() ?? 'unlimited') . PHP_EOL;
    echo "Remaining:  " . ($rateLimit->getRemaining() ?? 'unknown') . PHP_EOL;
    echo "Is Demo:    " . ($rateLimit->isDemo() ? 'yes' : 'no') . PHP_EOL;
}
