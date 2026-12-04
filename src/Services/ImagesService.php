<?php

declare(strict_types=1);

namespace Fitment\Services;

use Fitment\Model\ApiResponse;

/**
 * Service for working with Product Images API (/v1/images) for tires and wheels.
 */
class ImagesService extends AbstractService
{
    public const TYPE_TIRE = 'tire';
    public const TYPE_DISK = 'disk';

    protected string $prefix = '/v1/images';

    /**
     * Get API metadata and list of image endpoints.
     */
    public function info(): ApiResponse
    {
        return $this->get($this->prefix);
    }

    /**
     * List available brands with product photos.
     *
     * @param string|null $type 'tire' or 'disk'
     * @param string|null $query Search by brand name
     * @param int $page Page number (1-based)
     * @param int $limit Items per page
     */
    public function brands(?string $type = null, ?string $query = null, int $page = 1, int $limit = 100): ApiResponse
    {
        $params = [
            'type' => $type,
            'q' => $query,
            'page' => $page,
            'limit' => $limit,
        ];
        return $this->get($this->prefix . '/brands', $params);
    }

    /**
     * List product models for a brand.
     *
     * @param string $brand Brand name
     * @param string|null $type 'tire' or 'disk'
     * @param string|null $query Search by model name
     * @param int $page
     * @param int $limit
     */
    public function models(
        string $brand,
        ?string $type = null,
        ?string $query = null,
        int $page = 1,
        int $limit = 100
    ): ApiResponse {
        $params = [
            'type' => $type,
            'q' => $query,
            'page' => $page,
            'limit' => $limit,
        ];
        return $this->get($this->prefix . '/brands/' . rawurlencode($brand) . '/models', $params);
    }

    /**
     * Search for the best matching product image by brand and model.
     *
     * @param string $brand
     * @param string $model
     * @param string|null $type 'tire' or 'disk'
     */
    public function search(string $brand, string $model, ?string $type = null): ApiResponse
    {
        $params = [
            'brand' => $brand,
            'model' => $model,
            'type' => $type,
        ];
        return $this->get($this->prefix . '/search', $params);
    }

    /**
     * Batch product image lookup (up to 50 items per request) via POST /v1/images/batch.
     *
     * @param array<int, array{brand: string, model: string, type?: string|null}> $items
     */
    public function batch(array $items): ApiResponse
    {
        return $this->post($this->prefix . '/batch', ['items' => array_values($items)]);
    }

    /**
     * @deprecated Use search() instead.
     *
     * @param string $brand
     * @param string $model
     * @param string|null $type
     */
    public function find(string $brand, string $model, ?string $type = null): ApiResponse
    {
        $params = [
            'brand' => $brand,
            'model' => $model,
            'type' => $type,
        ];
        return $this->get($this->prefix . '/find', $params);
    }

    /**
     * List image records with filtering and pagination.
     *
     * @param array<string, mixed> $criteria (brand, model, type, extension, min_width, min_height, q)
     * @param int $page
     * @param int $limit
     */
    public function products(array $criteria = [], int $page = 1, int $limit = 50): ApiResponse
    {
        $params = array_merge($criteria, [
            'page' => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/products', $params);
    }

    /**
     * Get a specific product image record by ID.
     *
     * @param int|string $id
     */
    public function product($id): ApiResponse
    {
        return $this->get($this->prefix . '/' . urlencode((string)$id));
    }
}
