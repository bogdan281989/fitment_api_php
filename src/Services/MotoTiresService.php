<?php

declare(strict_types=1);

namespace Fitment\Services;

use Fitment\Model\ApiResponse;

/**
 * Service for working with the dedicated Motorcycle Tires API (/v1/moto-tires).
 */
class MotoTiresService extends AbstractService
{
    protected string $prefix = '/v1/moto-tires';

    /**
     * Get API metadata and list of motorcycle tires endpoints.
     */
    public function info(): ApiResponse
    {
        return $this->get($this->prefix);
    }

    /**
     * List motorcycle brands.
     *
     * @param string|null $query Search by brand name or make_key
     * @param int $page Page number (1-based)
     * @param int $limit Items per page
     * @param array<string, mixed> $extra Extra query parameters
     */
    public function brands(?string $query = null, int $page = 1, int $limit = 50, array $extra = []): ApiResponse
    {
        $params = array_merge($extra, [
            'q'     => $query,
            'page'  => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/brands', $params);
    }

    /**
     * Get motorcycle brand details by numeric ID, make_key slug, or name.
     *
     * @param int|string $brandId
     */
    public function brand($brandId): ApiResponse
    {
        return $this->get($this->prefix . '/brands/' . urlencode((string)$brandId));
    }

    /**
     * List motorcycle models for a specific brand.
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
            'q'     => $query,
            'page'  => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/brands/' . urlencode((string)$brandId) . '/models', $params);
    }

    /**
     * Get motorcycle model details by numeric ID or name.
     *
     * @param int|string $modelId
     */
    public function model($modelId): ApiResponse
    {
        return $this->get($this->prefix . '/models/' . urlencode((string)$modelId));
    }

    /**
     * List production years for a motorcycle model.
     *
     * @param int|string $modelId
     */
    public function years($modelId): ApiResponse
    {
        return $this->get($this->prefix . '/models/' . urlencode((string)$modelId) . '/years');
    }

    /**
     * Get full motorcycle tire fitment directly by model ID and production year.
     *
     * @param int|string $modelId
     * @param int|string $year
     */
    public function fitmentByYear($modelId, $year): ApiResponse
    {
        return $this->get(
            $this->prefix . '/models/' . urlencode((string)$modelId) . '/years/' . urlencode((string)$year)
        );
    }

    /**
     * List model-year modifications for a specific model and year.
     *
     * @param int|string $modelId
     * @param int|string $year
     * @param int $page
     * @param int $limit
     */
    public function modificationsByYear($modelId, $year, int $page = 1, int $limit = 50): ApiResponse
    {
        $params = [
            'page'  => $page,
            'limit' => $limit,
        ];
        return $this->get(
            $this->prefix . '/models/' . urlencode((string)$modelId) . '/years/' . urlencode((string)$year) . '/modifications',
            $params
        );
    }

    /**
     * List model-year modifications for a motorcycle model, optionally filtered by year.
     *
     * @param int|string $modelId
     * @param int|string|null $year
     * @param int $page
     * @param int $limit
     */
    public function modifications($modelId, $year = null, int $page = 1, int $limit = 50): ApiResponse
    {
        $params = [
            'year'  => $year,
            'page'  => $page,
            'limit' => $limit,
        ];
        return $this->get($this->prefix . '/models/' . urlencode((string)$modelId) . '/modifications', $params);
    }

    /**
     * Get full motorcycle tire fitment card by modification (model_year) ID.
     *
     * @param int|string $modificationId
     */
    public function modification($modificationId): ApiResponse
    {
        return $this->get($this->prefix . '/modifications/' . urlencode((string)$modificationId));
    }

    /**
     * Alias for modification() by model_year_id.
     *
     * @param int|string $modelYearId
     */
    public function modelYear($modelYearId): ApiResponse
    {
        return $this->get($this->prefix . '/model-years/' . urlencode((string)$modelYearId));
    }

    /**
     * Get front and rear tire sizes for a motorcycle modification.
     *
     * @param int|string $modificationId
     */
    public function tiresByModification($modificationId): ApiResponse
    {
        return $this->get($this->prefix . '/modifications/' . urlencode((string)$modificationId) . '/tires');
    }

    /**
     * Alias for tiresByModification() by model_year_id.
     *
     * @param int|string $modelYearId
     */
    public function tiresByModelYear($modelYearId): ApiResponse
    {
        return $this->get($this->prefix . '/model-years/' . urlencode((string)$modelYearId) . '/tires');
    }

    /**
     * Search motorcycles by brand, model, year, year_from, year_to, or free-text query.
     *
     * @param array<string, mixed> $criteria
     * @param int $page
     * @param int $limit
     */
    public function search(array $criteria = [], int $page = 1, int $limit = 50): ApiResponse
    {
        $params = array_merge($criteria, [
            'page'  => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/search', $params);
    }

    /**
     * Reverse fitment search: find compatible motorcycles by tire size or dimensions.
     *
     * @param array<string, mixed> $params (size e.g. "120/70R17", width, profile, diameter, axle, size_system, construction, include_converted)
     * @param int $page
     * @param int $limit
     */
    public function searchBySize(array $params = [], int $page = 1, int $limit = 50): ApiResponse
    {
        $queryParams = array_merge($params, [
            'page'  => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/by-size', $queryParams);
    }
}
