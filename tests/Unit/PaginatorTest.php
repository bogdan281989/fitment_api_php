<?php

declare(strict_types=1);

namespace Fitment\Tests\Unit;

use Fitment\Model\ApiResponse;
use Fitment\Model\Paginator;

class PaginatorTest
{
    public function testAutoPaginationAcrossPages(): void
    {
        $mockPages = [
            1 => new ApiResponse([
                'page' => 1,
                'total_pages' => 3,
                'items' => ['A', 'B'],
            ]),
            2 => new ApiResponse([
                'page' => 2,
                'total_pages' => 3,
                'items' => ['C', 'D'],
            ]),
            3 => new ApiResponse([
                'page' => 3,
                'total_pages' => 3,
                'items' => ['E'],
            ]),
        ];

        $calls = [];
        $paginator = new Paginator(function (int $page) use ($mockPages, &$calls): ApiResponse {
            $calls[] = $page;
            return $mockPages[$page];
        });

        $items = $paginator->all();

        assert($calls === [1, 2, 3], 'Fetcher called for pages 1, 2, 3');
        assert($items === ['A', 'B', 'C', 'D', 'E'], 'All items collected');
    }
}
