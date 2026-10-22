<?php

declare(strict_types=1);

namespace Fitment\Tests\Unit;

use Fitment\FitmentClient;
use Fitment\Http\MockHttpClient;

class WheelsServiceTest
{
    public function testWheelsPrefixRouting(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson(['items' => []]);

        $client = new FitmentClient('key', $mock);
        $client->wheels()->brands();

        $req = $mock->getLastRequest();
        assert($req !== null, 'Request sent');
        assert(strpos($req->getUrl(), '/v1/wheels/brands') !== false, 'URL must use /v1/wheels prefix');
    }

    public function testWheelsSearchBySize(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson(['items' => []]);

        $client = new FitmentClient('key', $mock);
        $client->wheels()->searchByWheelSize([
            'drilling' => '5x112',
            'diameter' => 18,
        ]);

        $req = $mock->getLastRequest();
        assert($req !== null, 'Request sent');
        assert(strpos($req->getUrl(), '/v1/wheels/by-wheel-size') !== false, 'URL is /v1/wheels/by-wheel-size');
        assert(strpos($req->getUrl(), 'drilling=5x112') !== false, 'drilling is present');
    }
}
