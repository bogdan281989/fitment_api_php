<?php

declare(strict_types=1);

namespace Fitment\Services;

use Fitment\Model\ApiResponse;
use InvalidArgumentException;

/**
 * Service for working with Batteries API (/v1/batteries).
 */
class BatteriesService extends AbstractService
{
    public const TYPE_CARS = 'cars';
    public const TYPE_MOTO = 'moto';
    public const TYPE_TRUCK = 'truck';
    public const TYPE_BOAT = 'boat';

    public const SUPPORTED_TYPES = [
        self::TYPE_CARS,
        self::TYPE_MOTO,
        self::TYPE_TRUCK,
        self::TYPE_BOAT,
    ];

    protected string $prefix = '/v1/batteries';

    /**
     * Get API metadata and list of batteries endpoints.
     */
    public function info(): ApiResponse
    {
        return $this->get($this->prefix);
    }

    /**
     * Get list of supported transport types with catalog counts.
     */
    public function transportTypes(): ApiResponse
    {
        return $this->get($this->prefix . '/transport-types');
    }

    /**
     * Scoped category helper for passenger cars.
     */
    public function cars(): BatteryCategoryService
    {
        return new BatteryCategoryService($this, self::TYPE_CARS);
    }

    /**
     * Scoped category helper for motorcycles / scooters.
     */
    public function moto(): BatteryCategoryService
    {
        return new BatteryCategoryService($this, self::TYPE_MOTO);
    }

    /**
     * Scoped category helper for commercial trucks.
     */
    public function truck(): BatteryCategoryService
    {
        return new BatteryCategoryService($this, self::TYPE_TRUCK);
    }

    /**
     * Scoped category helper for boats / marine vessels.
     */
    public function boat(): BatteryCategoryService
    {
        return new BatteryCategoryService($this, self::TYPE_BOAT);
    }

    /**
     * List brands for a transport type.
     *
     * @param string $type Transport type ('cars', 'moto', 'truck', 'boat')
     * @param string|null $query Search by brand name
     * @param int $page Page number (1-based)
     * @param int $limit Items per page
     * @param array<string, mixed> $extra Extra parameters
     */
    public function brands(
        string $type,
        ?string $query = null,
        int $page = 1,
        int $limit = 50,
        array $extra = []
    ): ApiResponse {
        $this->assertValidType($type);
        $params = array_merge($extra, [
            'q' => $query,
            'page' => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/' . urlencode($type) . '/brands', $params);
    }

    /**
     * Get brand details.
     *
     * @param string $type
     * @param int|string $brandId
     */
    public function brand(string $type, $brandId): ApiResponse
    {
        $this->assertValidType($type);
        return $this->get($this->prefix . '/' . urlencode($type) . '/brands/' . urlencode((string)$brandId));
    }

    /**
     * List models for a brand.
     *
     * @param string $type
     * @param int|string $brandId
     * @param string|null $query
     * @param int $page
     * @param int $limit
     * @param array<string, mixed> $extra
     */
    public function models(
        string $type,
        $brandId,
        ?string $query = null,
        int $page = 1,
        int $limit = 50,
        array $extra = []
    ): ApiResponse {
        $this->assertValidType($type);
        $params = array_merge($extra, [
            'q' => $query,
            'page' => $page,
            'limit' => $limit,
        ]);
        return $this->get(
            $this->prefix . '/' . urlencode($type) . '/brands/' . urlencode((string)$brandId) . '/models',
            $params
        );
    }

    /**
     * Get model details.
     *
     * @param string $type
     * @param int|string $modelId
     */
    public function model(string $type, $modelId): ApiResponse
    {
        $this->assertValidType($type);
        return $this->get($this->prefix . '/' . urlencode($type) . '/models/' . urlencode((string)$modelId));
    }

    /**
     * List modifications for a model with attached specs and sizes.
     *
     * @param string $type
     * @param int|string $modelId
     * @param int $page
     * @param int $limit
     * @param array<string, mixed> $extra
     */
    public function modifications(
        string $type,
        $modelId,
        int $page = 1,
        int $limit = 50,
        array $extra = []
    ): ApiResponse {
        $this->assertValidType($type);
        $params = array_merge($extra, [
            'page' => $page,
            'limit' => $limit,
        ]);
        return $this->get(
            $this->prefix . '/' . urlencode($type) . '/models/' . urlencode((string)$modelId) . '/modifications',
            $params
        );
    }

    /**
     * Get full battery fitment card for a modification.
     *
     * @param string $type
     * @param int|string $modificationId
     */
    public function modification(string $type, $modificationId): ApiResponse
    {
        $this->assertValidType($type);
        return $this->get(
            $this->prefix . '/' . urlencode($type) . '/modifications/' . urlencode((string)$modificationId)
        );
    }

    /**
     * Search batteries by brand, model, capacity range, polarity, etc.
     *
     * @param string $type
     * @param array<string, mixed> $criteria (brand, brand_id, model, model_id, modification, capacity, polarity)
     * @param int $page
     * @param int $limit
     */
    public function search(string $type, array $criteria = [], int $page = 1, int $limit = 50): ApiResponse
    {
        $this->assertValidType($type);
        $params = array_merge($criteria, [
            'page' => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/' . urlencode($type) . '/search', $params);
    }

    private function assertValidType(string $type): void
    {
        $normalized = strtolower(trim($type));
        if (!in_array($normalized, self::SUPPORTED_TYPES, true)) {
            throw new InvalidArgumentException(sprintf(
                'Unsupported battery transport type "%s". Allowed types: %s',
                $type,
                implode(', ', self::SUPPORTED_TYPES)
            ));
        }
    }
}
