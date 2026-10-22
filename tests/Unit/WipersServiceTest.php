<?php

declare(strict_types=1);

namespace Fitment\Tests\Unit;

use Fitment\FitmentClient;
use Fitment\Http\MockHttpClient;

class WipersServiceTest
{
    public function testWipersSearch(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson([
            'filters' => ['brand' => 'Audi', 'model' => 'A4'],
            'items' => [
                [
                    'id' => 501,
                    'brand' => 'Audi',
                    'model' => 'A4 B8',
                    'modification' => '2007-2015',
                    'fitment' => [
                        'mount_type' => 'Push Button 19mm',
                        'driver_length' => '600',
                        'passenger_length' => '530',
                    ],
                ],
            ],
        ]);

        $client = new FitmentClient('key', $mock);
        $res = $client->wipers()->search(['brand' => 'Audi', 'model' => 'A4']);

        $req = $mock->getLastRequest();
        assert(strpos($req->getUrl(), '/v1/wipers/search') !== false, 'URL is /v1/wipers/search');
        assert(strpos($req->getUrl(), 'brand=Audi') !== false, 'brand=Audi');

        assert(count($res['items']) === 1, '1 item returned');
        assert($res->get('items.0.fitment.driver_length') === '600', 'Driver wiper length is 600');
    }
}
