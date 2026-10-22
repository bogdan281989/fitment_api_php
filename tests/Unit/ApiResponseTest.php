<?php

declare(strict_types=1);

namespace Fitment\Tests\Unit;

use Fitment\Model\ApiResponse;
use Fitment\Model\RateLimit;

class ApiResponseTest
{
    public function testArrayAccessAndDotNotation(): void
    {
        $payload = [
            'id' => 123,
            'car' => [
                'brand' => ['id' => 1, 'name' => 'Audi'],
                'model' => ['name' => 'A6'],
            ],
            'items' => ['item1', 'item2'],
        ];

        $response = new ApiResponse($payload, 200, ['content-type' => 'application/json'], new RateLimit(100, 99, 1700000000, true));

        assert($response['id'] === 123, 'ArrayAccess on top-level key');
        assert($response->get('car.brand.name') === 'Audi', 'Dot notation getter works');
        assert($response->get('car.model.name') === 'A6', 'Dot notation getter works for model');
        assert($response->get('non.existent.path', 'fallback') === 'fallback', 'Default value fallback');
        assert(count($response) === 2, 'Countable reflects items count');
        assert($response->getRateLimit()->isDemo() === true, 'Rate limit demo check');
    }
}
