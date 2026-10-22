<?php

declare(strict_types=1);

require_once __DIR__ . '/../autoload.php';

use Fitment\Exceptions\AuthenticationException;
use Fitment\Exceptions\NotFoundException;
use Fitment\Exceptions\RateLimitExceededException;
use Fitment\Exceptions\ValidationException;
use Fitment\FitmentClient;

$client = new FitmentClient('invalid_or_sample_key');

// 1. Exception handling demonstration
try {
    $client->tires()->brand(999999);
} catch (AuthenticationException $e) {
    echo "Auth error [{$e->getStatusCode()}]: {$e->getMessage()}" . PHP_EOL;
} catch (RateLimitExceededException $e) {
    echo "Rate limit reached! Limit: {$e->getRateLimit()}, remaining: {$e->getRateLimitRemaining()}" . PHP_EOL;
    echo "Resets at: " . ($e->getRateLimitReset() ?? 'unknown') . PHP_EOL;
} catch (NotFoundException $e) {
    echo "Not found [404]: {$e->getMessage()}" . PHP_EOL;
} catch (ValidationException $e) {
    echo "Validation error [400]: {$e->getMessage()}" . PHP_EOL;
    print_r($e->getErrors());
} catch (\Throwable $e) {
    echo "General error: {$e->getMessage()}" . PHP_EOL;
}

// 2. Auto-paginator demonstration (iterates across multiple pages seamlessly)
$demoClient = FitmentClient::demo();

// Limit to first 2 pages for demonstration
$paginator = $demoClient->paginate(function (int $page) use ($demoClient) {
    return $demoClient->tires()->brands(null, $page, 10);
}, 1, 2);

echo PHP_EOL . "Iterating through brands using Paginator:" . PHP_EOL;
foreach ($paginator as $brand) {
    echo " - {$brand['name']}" . PHP_EOL;
}
