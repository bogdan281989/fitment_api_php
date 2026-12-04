<?php

declare(strict_types=1);

namespace Fitment\Tests\Unit;

use Fitment\FitmentClient;
use Fitment\Http\MockHttpClient;

class LampsServiceTest
{
    public function testBrandsRequest(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson([
            'items' => [
                ['id' => 5, 'name' => 'AUDI', 'models_count' => 84],
                ['id' => 16, 'name' => 'BMW', 'models_count' => 96],
            ],
            'page' => 1,
            'limit' => 20,
            'total_items' => 2,
            'total_pages' => 1,
            'kind_id' => 1,
        ]);

        $client = new FitmentClient('key', $mock);
        $res = $client->lamps()->brands(1, 'au', 1, 20);

        $req = $mock->getLastRequest();
        assert($req !== null, 'Request sent');
        assert(strpos($req->getUrl(), '/v1/lamps/brands') !== false, 'URL contains /v1/lamps/brands');
        assert(strpos($req->getUrl(), 'kind_id=1') !== false, 'Query param kind_id=1 present');
        assert(strpos($req->getUrl(), 'q=au') !== false, 'Query param q=au present');
        assert(count($res['items']) === 2, 'Two items returned');
    }

    public function testModificationLookup(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson([
            'id' => 50123,
            'vehicle_kind' => ['id' => 1, 'name' => 'Car'],
            'brand' => ['id' => 5, 'name' => 'AUDI'],
            'model' => ['id' => 1024, 'name' => 'A4 (8K2, B8)'],
            'lamps_count' => 1,
            'positions' => [
                [
                    'pos_id' => 1,
                    'pos_name' => 'Front headlights',
                    'uses' => [
                        [
                            'use_id' => 10,
                            'use_name' => 'Low beam',
                            'lamps' => [
                                ['ece_code' => 'H7', 'technology' => 'Halogen'],
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $client = new FitmentClient('key', $mock);
        $res = $client->lamps()->modification(50123, ['ece_code' => 'H7']);

        $req = $mock->getLastRequest();
        assert(strpos($req->getUrl(), '/v1/lamps/modifications/50123') !== false, 'URL matches lamps modification endpoint');
        assert(strpos($req->getUrl(), 'ece_code=H7') !== false, 'Query param ece_code=H7 present');
        assert($res->get('brand.name') === 'AUDI', 'Dot notation access to brand');
        assert($res->get('lamps_count') === 1, 'Lamps count is 1');
    }

    public function testSearchByLamp(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson(['items' => [], 'total_items' => 0]);

        $client = new FitmentClient('key', $mock);
        $client->lamps()->searchByLamp([
            'ece_code' => 'H7',
            'brand'    => 'AUDI',
        ]);

        $req = $mock->getLastRequest();
        assert(strpos($req->getUrl(), '/v1/lamps/by-lamp') !== false, 'URL is /v1/lamps/by-lamp');
        assert(strpos($req->getUrl(), 'ece_code=H7') !== false, 'ece_code=H7 present');
    }
}
