<?php

declare(strict_types=1);

namespace Fitment\Model;

use Generator;
use IteratorAggregate;
use Traversable;

/**
 * Auto-pagination generator for paginated Fitment API endpoints.
 */
class Paginator implements IteratorAggregate
{
    /** @var callable */
    private $fetcher;
    private int $startPage;
    private ?int $maxPages;

    /**
     * @param callable $fetcher Callback with signature: function(int $page): ApiResponse
     * @param int $startPage
     * @param int|null $maxPages
     */
    public function __construct(callable $fetcher, int $startPage = 1, ?int $maxPages = null)
    {
        $this->fetcher = $fetcher;
        $this->startPage = max(1, $startPage);
        $this->maxPages = $maxPages !== null ? max(1, $maxPages) : null;
    }

    /**
     * Iterate across items through all available pages.
     *
     * @return Generator<int, mixed>
     */
    public function getIterator(): Traversable
    {
        $page = $this->startPage;
        $pagesFetched = 0;

        while (true) {
            if ($this->maxPages !== null && $pagesFetched >= $this->maxPages) {
                break;
            }

            /** @var ApiResponse $response */
            $response = ($this->fetcher)($page);
            $pagesFetched++;

            $items = $response->getItems();
            if (empty($items)) {
                break;
            }

            foreach ($items as $item) {
                yield $item;
            }

            if (!$response->hasNextPage()) {
                break;
            }

            $page++;
        }
    }

    /**
     * Fetch all items across pages into a single flat array.
     *
     * @return array<int, mixed>
     */
    public function all(): array
    {
        $result = [];
        foreach ($this as $item) {
            $result[] = $item;
        }
        return $result;
    }
}
