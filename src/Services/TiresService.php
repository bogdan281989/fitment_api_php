<?php

declare(strict_types=1);

namespace Fitment\Services;

use Fitment\Model\ApiResponse;

/**
 * Service for working with Tires & Wheels API (/v1/tires).
 */
class TiresService extends AbstractService
{
    protected string $prefix = '/v1/tires';

    /**
     * Get API metadata and list of tires endpoints.
     */
    public function info(): ApiResponse
    {
        return $this->get($this->prefix);
    }

    /**
     * List car brands.
     *
     * @param string|null $query Search by brand name
     * @param int $page Page number (1-based)
     * @param int $limit Items per page
     * @param array<string, mixed> $extra Extra query parameters
     */
    public function brands(?string $query = null, int $page = 1, int $limit = 50, array $extra = []): ApiResponse
    {
        $params = array_merge($extra, [
            'q' => $query,
            'page' => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/brands', $params);
    }

    /**
     * Get brand details by ID.
     *
     * @param int|string $brandId
     */
    public function brand($brandId): ApiResponse
    {
        return $this->get($this->prefix . '/brands/' . urlencode((string)$brandId));
    }

    /**
     * List car models for a specific brand.
     *
     * @param int|string $brandId
     * @param string|null $query Search by model name
     * @param int $page Page number (1-based)
     * @param int $limit Items per page
     * @param array<string, mixed> $extra Extra query parameters
     */
    public function models($brandId, ?string $query = null, int $page = 1, int $limit = 50, array $extra = []): ApiResponse
    {
        $params = array_merge($extra, [
            'q' => $query,
            'page' => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/brands/' . urlencode((string)$brandId) . '/models', $params);
    }

    /**
     * Get model details by ID.
     *
     * @param int|string $modelId
     */
    public function model($modelId): ApiResponse
    {
        return $this->get($this->prefix . '/models/' . urlencode((string)$modelId));
    }

    /**
     * List production years for a model.
     *
     * @param int|string $modelId
     */
    public function years($modelId): ApiResponse
    {
        return $this->get($this->prefix . '/models/' . urlencode((string)$modelId) . '/years');
    }

    /**
     * List vehicle modifications for a specific model year.
     *
     * @param int|string $modelId
     * @param int|string $year
     * @param int $page
     * @param int $limit
     */
    public function modificationsByYear($modelId, $year, int $page = 1, int $limit = 50): ApiResponse
    {
        $params = [
            'page' => $page,
            'limit' => $limit,
        ];
        return $this->get(
            $this->prefix . '/models/' . urlencode((string)$modelId) . '/years/' . urlencode((string)$year) . '/modifications',
            $params
        );
    }

    /**
     * List vehicle modifications for a model, optionally filtered by year.
     *
     * @param int|string $modelId
     * @param int|string|null $year
     * @param int $page
     * @param int $limit
     */
    public function modifications($modelId, $year = null, int $page = 1, int $limit = 50): ApiResponse
    {
        $params = [
            'year' => $year,
            'page' => $page,
            'limit' => $limit,
        ];
        return $this->get($this->prefix . '/models/' . urlencode((string)$modelId) . '/modifications', $params);
    }

    /**
     * Get full modification fitment card (car info, bolt pattern, factory & tuning tires, factory & tuning wheels).
     *
     * @param int|string $modificationId
     */
    public function modification($modificationId): ApiResponse
    {
        return $this->get($this->prefix . '/modifications/' . urlencode((string)$modificationId));
    }

    /**
     * Alias for modification() by kit_id.
     *
     * @param int|string $kitId
     */
    public function kit($kitId): ApiResponse
    {
        return $this->get($this->prefix . '/kits/' . urlencode((string)$kitId));
    }

    /**
     * Get only tire fitment options (factory and tuning) for a vehicle modification.
     *
     * @param int|string $modificationId
     */
    public function tiresByModification($modificationId): ApiResponse
    {
        return $this->get($this->prefix . '/modifications/' . urlencode((string)$modificationId) . '/tires');
    }

    /**
     * Get only tire fitment options for a kit ID.
     *
     * @param int|string $kitId
     */
    public function tiresByKit($kitId): ApiResponse
    {
        return $this->get($this->prefix . '/kits/' . urlencode((string)$kitId) . '/tires');
    }

    /**
     * Get only wheel / rim fitment options (factory and tuning) for a vehicle modification.
     *
     * @param int|string $modificationId
     */
    public function wheelsByModification($modificationId): ApiResponse
    {
        return $this->get($this->prefix . '/modifications/' . urlencode((string)$modificationId) . '/wheels');
    }

    /**
     * Get only wheel / rim fitment options for a kit ID.
     *
     * @param int|string $kitId
     */
    public function wheelsByKit($kitId): ApiResponse
    {
        return $this->get($this->prefix . '/kits/' . urlencode((string)$kitId) . '/wheels');
    }

    /**
     * Search vehicle modifications and fitment.
     *
     * @param array<string, mixed> $criteria (brand, model, year, modification, pcd, bolt_count, etc.)
     * @param int $page
     * @param int $limit
     */
    public function search(array $criteria = [], int $page = 1, int $limit = 50): ApiResponse
    {
        $params = array_merge($criteria, [
            'page' => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/search', $params);
    }

    /**
     * Reverse fitment search: Find compatible vehicles by tire size.
     *
     * @param array<string, mixed> $params (width, height, diameter, size e.g. "205/55R16", is_stock)
     * @param int $page
     * @param int $limit
     */
    public function searchBySize(array $params = [], int $page = 1, int $limit = 50): ApiResponse
    {
        $queryParams = array_merge($params, [
            'page' => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/by-size', $queryParams);
    }

    /**
     * Reverse fitment search: Find compatible vehicles by wheel / disk parameters.
     *
     * @param array<string, mixed> $params (diameter, drilling e.g. "5x112", pcd, bolt_count, width, et, dia, is_stock)
     * @param int $page
     * @param int $limit
     */
    public function searchByWheelSize(array $params = [], int $page = 1, int $limit = 50): ApiResponse
    {
        $queryParams = array_merge($params, [
            'page' => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/by-wheel-size', $queryParams);
    }
}
