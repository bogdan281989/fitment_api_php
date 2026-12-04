<?php

declare(strict_types=1);

namespace Fitment\Tests\Unit;

use Fitment\FitmentClient;
use Fitment\Http\MockHttpClient;

class MotoTiresServiceTest
{
    public function testBrandsRequest(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson([
            'items' => [
                ['id' => 1, 'make_key' => 'aprilia', 'name' => 'Aprilia', 'models_count' => 114],
                ['id' => 3, 'make_key' => 'bmw', 'name' => 'BMW', 'models_count' => 268],
            ],
            'page' => 1,
            'limit' => 20,
            'total_items' => 2,
            'total_pages' => 1,
        ]);

        $client = new FitmentClient('key', $mock);
        $res = $client->motoTires()->brands('bm', 1, 20);

        $req = $mock->getLastRequest();
        assert($req !== null, 'Request sent');
        assert(strpos($req->getUrl(), '/v1/moto-tires/brands') !== false, 'URL contains /v1/moto-tires/brands');
        assert(strpos($req->getUrl(), 'q=bm') !== false, 'Query param q=bm present');
        assert(strpos($req->getUrl(), 'page=1') !== false, 'Query param page=1 present');
        assert(strpos($req->getUrl(), 'limit=20') !== false, 'Query param limit=20 present');
        assert(count($res['items']) === 2, 'Two items returned');
    }

    public function testModificationAndFitmentByYear(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson([
            'id' => 509,
            'motorcycle' => [
                'brand' => ['id' => 1, 'make_key' => 'aprilia', 'name' => 'Aprilia'],
                'model' => ['id' => 2, 'name' => 'Tuono V4 1100'],
                'year'  => 2025,
            ],
            'tires' => [
                'front' => [['size' => '120/70R17', 'axle' => 'front']],
                'rear'  => [['size' => '200/55R17', 'axle' => 'rear']],
            ],
            'total_sizes' => 2,
        ]);

        $client = new FitmentClient('key', $mock);
        $res = $client->motoTires()->modification(509);

        $req = $mock->getLastRequest();
        assert(strpos($req->getUrl(), '/v1/moto-tires/modifications/509') !== false, 'URL matches moto modification endpoint');
        assert($res->get('motorcycle.brand.name') === 'Aprilia', 'Dot notation access to motorcycle brand');
        assert($res->get('total_sizes') === 2, 'Total sizes is 2');

        $mock->queueJson(['id' => 509, 'total_sizes' => 2]);
        $client->motoTires()->fitmentByYear(2, 2025);
        $req2 = $mock->getLastRequest();
        assert(strpos($req2->getUrl(), '/v1/moto-tires/models/2/years/2025') !== false, 'URL matches fitmentByYear endpoint');
    }

    public function testSearchBySize(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson(['items' => [], 'total_items' => 0]);

        $client = new FitmentClient('key', $mock);
        $client->motoTires()->searchBySize([
            'size' => '120/70R17',
            'axle' => 'front',
        ]);

        $req = $mock->getLastRequest();
        assert(strpos($req->getUrl(), '/v1/moto-tires/by-size') !== false, 'URL is /v1/moto-tires/by-size');
        assert(strpos($req->getUrl(), 'axle=front') !== false, 'axle=front present');
    }
}
