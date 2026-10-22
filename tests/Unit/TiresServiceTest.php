<?php

declare(strict_types=1);

namespace Fitment\Tests\Unit;

use Fitment\FitmentClient;
use Fitment\Http\MockHttpClient;

class TiresServiceTest
{
    public function testBrandsRequest(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson([
            'items' => [
                ['id' => 1, 'name' => 'Audi'],
                ['id' => 2, 'name' => 'BMW'],
            ],
            'page' => 1,
            'limit' => 20,
            'total_items' => 2,
            'total_pages' => 1,
        ]);

        $client = new FitmentClient('key', $mock);
        $res = $client->tires()->brands('Au', 1, 20);

        $req = $mock->getLastRequest();
        assert($req !== null, 'Request sent');
        assert(strpos($req->getUrl(), '/v1/tires/brands') !== false, 'URL contains /v1/tires/brands');
        assert(strpos($req->getUrl(), 'q=Au') !== false, 'Query param q=Au present');
        assert(strpos($req->getUrl(), 'page=1') !== false, 'Query param page=1 present');
        assert(strpos($req->getUrl(), 'limit=20') !== false, 'Query param limit=20 present');

        assert(count($res['items']) === 2, 'Two items returned');
        assert($res->getPage() === 1, 'Page is 1');
        assert($res->getTotalPages() === 1, 'Total pages is 1');
        assert($res->hasNextPage() === false, 'Has no next page');
    }

    public function testModificationFitmentCard(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson([
            'id' => 105,
            'car' => [
                'brand' => ['id' => 1, 'name' => 'Audi'],
                'model' => ['id' => 15, 'name' => 'Q7'],
                'year' => 2023,
            ],
            'wheel_specs' => [
                'drilling' => '5x112',
                'pcd' => 112.0,
                'dia' => 66.5,
            ],
            'tires' => [
                'factory' => [
                    ['size' => '255/55 R19', 'is_stock' => true],
                ],
            ],
        ]);

        $client = new FitmentClient('key', $mock);
        $res = $client->tires()->modification(105);

        $req = $mock->getLastRequest();
        assert(strpos($req->getUrl(), '/v1/tires/modifications/105') !== false, 'URL matches modification endpoint');
        assert($res->get('car.brand.name') === 'Audi', 'Dot notation access to car brand');
        assert($res->get('wheel_specs.drilling') === '5x112', 'Dot notation access to drilling');
    }

    public function testSearchBySize(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson(['items' => [], 'total_items' => 0]);

        $client = new FitmentClient('key', $mock);
        $client->tires()->searchBySize([
            'width' => 205,
            'height' => 55,
            'diameter' => 16,
            'is_stock' => true,
        ]);

        $req = $mock->getLastRequest();
        assert(strpos($req->getUrl(), '/v1/tires/by-size') !== false, 'URL is /by-size');
        assert(strpos($req->getUrl(), 'width=205') !== false, 'width is 205');
        assert(strpos($req->getUrl(), 'is_stock=1') !== false, 'is_stock is 1');
    }
}
