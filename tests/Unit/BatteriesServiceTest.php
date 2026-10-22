<?php

declare(strict_types=1);

namespace Fitment\Tests\Unit;

use Fitment\FitmentClient;
use Fitment\Http\MockHttpClient;
use InvalidArgumentException;

class BatteriesServiceTest
{
    public function testTransportTypes(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson([
            'count' => 4,
            'items' => [
                ['type' => 'cars', 'label' => 'Легкові авто'],
                ['type' => 'moto', 'label' => 'Мотоцикли'],
                ['type' => 'truck', 'label' => 'Вантажні авто'],
                ['type' => 'boat', 'label' => 'Човни'],
            ],
        ]);

        $client = new FitmentClient('key', $mock);
        $res = $client->batteries()->transportTypes();

        $req = $mock->getLastRequest();
        assert(strpos($req->getUrl(), '/v1/batteries/transport-types') !== false, 'URL matches transport-types');
        assert(count($res['items']) === 4, '4 transport types');
    }

    public function testScopedCarsService(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson(['items' => []]);

        $client = new FitmentClient('key', $mock);
        $client->batteries()->cars()->brands('BMW');

        $req = $mock->getLastRequest();
        assert(strpos($req->getUrl(), '/v1/batteries/cars/brands') !== false, 'URL is /v1/batteries/cars/brands');
        assert(strpos($req->getUrl(), 'q=BMW') !== false, 'q=BMW');
    }

    public function testInvalidTypeThrowsException(): void
    {
        $mock = new MockHttpClient();
        $client = new FitmentClient('key', $mock);

        $caught = false;
        try {
            $client->batteries()->brands('airplanes');
        } catch (InvalidArgumentException $e) {
            $caught = true;
            assert(strpos($e->getMessage(), 'Unsupported battery transport type') !== false, 'Exception message');
        }
        assert($caught, 'InvalidArgumentException thrown');
    }
}
