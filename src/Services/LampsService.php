<?php

declare(strict_types=1);

namespace Fitment\Services;

use Fitment\Model\ApiResponse;

/**
 * Service for working with the Automotive Lamps Fitment API (/v1/lamps).
 */
class LampsService extends AbstractService
{
    protected string $prefix = '/v1/lamps';

    /**
     * Get API metadata and list of automotive lamps endpoints.
     */
    public function info(): ApiResponse
    {
        return $this->get($this->prefix);
    }

    /**
     * List available vehicle kinds (1=Car, 2=Truck/Bus, 3=Motorcycle) with aggregate counts.
     */
    public function vehicleKinds(): ApiResponse
    {
        return $this->get($this->prefix . '/vehicle-kinds');
    }

    /**
     * List lamp installation positions (grouped and flat).
     *
     * @param int|null $posId Optional position group ID filter
     * @param string|null $query Optional search filter
     */
    public function positions(?int $posId = null, ?string $query = null): ApiResponse
    {
        return $this->get($this->prefix . '/positions', [
            'pos_id' => $posId,
            'q'      => $query,
        ]);
    }

    /**
     * List light technologies (halogen, LED, xenon, etc.).
     */
    public function technologies(): ApiResponse
    {
        return $this->get($this->prefix . '/technologies');
    }

    /**
     * List vehicle brands for a given vehicle kind (default 1 = Car).
     *
     * @param int|string $kindId Vehicle kind ID (1, 2, 3) or alias (car, truck, moto)
     * @param string|null $query Search by brand name
     * @param int $page Page number (1-based)
     * @param int $limit Items per page
     * @param array<string, mixed> $extra Extra query parameters
     */
    public function brands($kindId = 1, ?string $query = null, int $page = 1, int $limit = 50, array $extra = []): ApiResponse
    {
        $params = array_merge($extra, [
            'kind_id' => $kindId,
            'q'       => $query,
            'page'    => $page,
            'limit'   => $limit,
        ]);
        return $this->get($this->prefix . '/brands', $params);
    }

    /**
     * Get vehicle brand details by ID or exact name for the specified kind_id.
     *
     * @param int|string $brandId
     * @param int|string $kindId
     */
    public function brand($brandId, $kindId = 1): ApiResponse
    {
        return $this->get($this->prefix . '/brands/' . urlencode((string)$brandId), [
            'kind_id' => $kindId,
        ]);
    }

    /**
     * List models for a brand and vehicle kind.
     *
     * @param int|string $brandId
     * @param int|string $kindId
     * @param string|null $query Search by model name
     * @param int $page
     * @param int $limit
     * @param array<string, mixed> $extra
     */
    public function models(
        $brandId,
        $kindId = 1,
        ?string $query = null,
        int $page = 1,
        int $limit = 50,
        array $extra = []
    ): ApiResponse {
        $params = array_merge($extra, [
            'kind_id' => $kindId,
            'q'       => $query,
            'page'    => $page,
            'limit'   => $limit,
        ]);
        return $this->get($this->prefix . '/brands/' . urlencode((string)$brandId) . '/models', $params);
    }

    /**
     * Get model details by model ID.
     *
     * @param int|string $modelId
     */
    public function model($modelId): ApiResponse
    {
        return $this->get($this->prefix . '/models/' . urlencode((string)$modelId));
    }

    /**
     * List vehicle modifications (cars) for a model.
     *
     * @param int|string $modelId
     * @param array<string, mixed> $filters Optional: year, year_from, year_to, q
     * @param int $page
     * @param int $limit
     */
    public function modifications($modelId, array $filters = [], int $page = 1, int $limit = 50): ApiResponse
    {
        $params = array_merge($filters, [
            'page'  => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/models/' . urlencode((string)$modelId) . '/modifications', $params);
    }

    /**
     * Get full vehicle metadata and compatible lamps grouped by position (car_id).
     *
     * @param int|string $modificationId
     * @param array<string, mixed> $filters Optional: use_id, pos_id, technology_id, ece_code
     */
    public function modification($modificationId, array $filters = []): ApiResponse
    {
        return $this->get($this->prefix . '/modifications/' . urlencode((string)$modificationId), $filters);
    }

    /**
     * Get compatible lamps only for a modification ID (car_id).
     *
     * @param int|string $modificationId
     * @param array<string, mixed> $filters Optional: use_id, pos_id, technology_id, ece_code
     */
    public function lamps($modificationId, array $filters = []): ApiResponse
    {
        return $this->get($this->prefix . '/modifications/' . urlencode((string)$modificationId) . '/lamps', $filters);
    }

    /**
     * Search vehicle modifications.
     *
     * @param array<string, mixed> $filters kind_id, brand, brand_id, model, model_id, modification, year, year_from, year_to, q
     * @param int $page
     * @param int $limit
     */
    public function search(array $filters, int $page = 1, int $limit = 50): ApiResponse
    {
        $params = array_merge($filters, [
            'page'  => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/search', $params);
    }

    /**
     * Reverse lookup: find compatible vehicles by lamp criteria (ece_code, technology_id, use_id, pos_id).
     *
     * @param array<string, mixed> $filters
     * @param int $page
     * @param int $limit
     */
    public function searchByLamp(array $filters, int $page = 1, int $limit = 50): ApiResponse
    {
        $params = array_merge($filters, [
            'page'  => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/by-lamp', $params);
    }
}
