<?php

declare(strict_types=1);

namespace Fitment\Model;

use ArrayAccess;
use ArrayIterator;
use Countable;
use IteratorAggregate;
use JsonSerializable;
use ReturnTypeWillChange;
use Traversable;

/**
 * Standard response object representing API result payload, metadata and rate limits.
 */
class ApiResponse implements ArrayAccess, Countable, IteratorAggregate, JsonSerializable
{
    /** @var array<string, mixed> */
    protected array $data;
    protected int $statusCode;
    /** @var array<string, string|string[]> */
    protected array $headers;
    protected ?RateLimit $rateLimit;

    /**
     * @param array<string, mixed> $data
     * @param int $statusCode
     * @param array<string, string|string[]> $headers
     * @param RateLimit|null $rateLimit
     */
    public function __construct(
        array $data = [],
        int $statusCode = 200,
        array $headers = [],
        ?RateLimit $rateLimit = null
    ) {
        $this->data = $data;
        $this->statusCode = $statusCode;
        $this->headers = $headers;
        $this->rateLimit = $rateLimit;
    }

    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->data;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function isSuccess(): bool
    {
        return $this->statusCode >= 200 && $this->statusCode < 300;
    }

    /**
     * @return array<string, string|string[]>
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function getHeader(string $name): ?string
    {
        $target = strtolower($name);
        foreach ($this->headers as $k => $v) {
            if (strtolower((string)$k) === $target) {
                return is_array($v) ? implode(', ', $v) : (string)$v;
            }
        }
        return null;
    }

    public function getRateLimit(): ?RateLimit
    {
        return $this->rateLimit;
    }

    /**
     * Retrieve a value from data using dot notation (e.g. 'car.brand.name').
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        if (array_key_exists($key, $this->data)) {
            return $this->data[$key];
        }

        $segments = explode('.', $key);
        $current = $this->data;

        foreach ($segments as $segment) {
            if (is_array($current) && array_key_exists($segment, $current)) {
                $current = $current[$segment];
            } else {
                return $default;
            }
        }

        return $current;
    }

    /**
     * Convenience helper for list responses containing 'items'.
     *
     * @return array<int, mixed>
     */
    public function getItems(): array
    {
        $items = $this->get('items');
        return is_array($items) ? $items : [];
    }

    public function getPage(): ?int
    {
        $page = $this->get('page');
        return $page !== null ? (int)$page : null;
    }

    public function getLimit(): ?int
    {
        $limit = $this->get('limit');
        return $limit !== null ? (int)$limit : null;
    }

    public function getTotalItems(): ?int
    {
        $total = $this->get('total_items');
        return $total !== null ? (int)$total : null;
    }

    public function getTotalPages(): ?int
    {
        $pages = $this->get('total_pages');
        return $pages !== null ? (int)$pages : null;
    }

    public function hasNextPage(): bool
    {
        $page = $this->getPage();
        $totalPages = $this->getTotalPages();
        if ($page === null || $totalPages === null) {
            return false;
        }
        return $page < $totalPages;
    }

    public function getNextPage(): ?int
    {
        return $this->hasNextPage() ? ($this->getPage() + 1) : null;
    }

    /**
     * Magic property getter.
     *
     * @param string $name
     * @return mixed
     */
    public function __get(string $name)
    {
        return $this->get($name);
    }

    public function __isset(string $name): bool
    {
        return $this->get($name) !== null;
    }

    // --- ArrayAccess implementation ---

    #[ReturnTypeWillChange]
    public function offsetExists($offset): bool
    {
        return isset($this->data[$offset]);
    }

    #[ReturnTypeWillChange]
    public function offsetGet($offset)
    {
        return isset($this->data[$offset]) ? $this->data[$offset] : null;
    }

    #[ReturnTypeWillChange]
    public function offsetSet($offset, $value): void
    {
        if ($offset === null) {
            $this->data[] = $value;
        } else {
            $this->data[$offset] = $value;
        }
    }

    #[ReturnTypeWillChange]
    public function offsetUnset($offset): void
    {
        unset($this->data[$offset]);
    }

    // --- Countable implementation ---

    public function count(): int
    {
        if (isset($this->data['items']) && is_array($this->data['items'])) {
            return count($this->data['items']);
        }
        if (isset($this->data['count']) && is_numeric($this->data['count'])) {
            return (int)$this->data['count'];
        }
        return count($this->data);
    }

    // --- IteratorAggregate implementation ---

    public function getIterator(): Traversable
    {
        if (isset($this->data['items']) && is_array($this->data['items'])) {
            return new ArrayIterator($this->data['items']);
        }
        return new ArrayIterator($this->data);
    }

    // --- JsonSerializable implementation ---

    #[ReturnTypeWillChange]
    public function jsonSerialize()
    {
        return $this->data;
    }
}
