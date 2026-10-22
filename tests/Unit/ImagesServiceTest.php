<?php

declare(strict_types=1);

namespace Fitment\Tests\Unit;

use Fitment\FitmentClient;
use Fitment\Http\MockHttpClient;

class ImagesServiceTest
{
    public function testImageSearch(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson([
            'brand' => 'Michelin',
            'model' => 'Pilot Sport 4',
            'image_url' => 'https://example.com/assets/gallery/michelin/pilot-sport-4.webp',
        ]);

        $client = new FitmentClient('key', $mock);
        $res = $client->images()->search('Michelin', 'Pilot Sport 4', 'tire');

        $req = $mock->getLastRequest();
        assert(strpos($req->getUrl(), '/v1/images/search') !== false, 'URL matches /v1/images/search');
        assert(strpos($req->getUrl(), 'brand=Michelin') !== false, 'brand=Michelin');
        assert(strpos($req->getUrl(), 'type=tire') !== false, 'type=tire');
        assert($res['brand'] === 'Michelin', 'Brand matches in response');
        assert(strpos($res['image_url'], 'pilot-sport-4.webp') !== false, 'Image URL matches');
    }
}
