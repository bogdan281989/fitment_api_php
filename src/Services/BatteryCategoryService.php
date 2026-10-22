<?php

declare(strict_types=1);

namespace Fitment\Services;

use Fitment\Model\ApiResponse;

/**
 * Scoped service for battery fitment operations within a specific transport type (cars, moto, truck, boat).
 */
class BatteryCategoryService
{
    private BatteriesService $batteriesService;
    private string $type;

    public function __construct(BatteriesService $batteriesService, string $type)
    {
        $this->batteriesService = $batteriesService;
        $this->type = $type;
    }

    public function getType(): string
    {
        return $this->type;
    }

    /**
     * List brands for this transport type.
     *
     * @param string|null $query
     * @param int $page
     * @param int $limit
     * @param array<string, mixed> $extra
     */
    public function brands(?string $query = null, int $page = 1, int $limit = 50, array $extra = []): ApiResponse
    {
        return $this->batteriesService->brands($this->type, $query, $page, $limit, $extra);
    }

    /**
     * Get brand details.
     *
     * @param int|string $brandId
     */
    public function brand($brandId): ApiResponse
    {
        return $this->batteriesService->brand($this->type, $brandId);
    }

    /**
     * List models for a brand.
     *
     * @param int|string $brandId
     * @param string|null $query
     * @param int $page
     * @param int $limit
     * @param array<string, mixed> $extra
     */
    public function models($brandId, ?string $query = null, int $page = 1, int $limit = 50, array $extra = []): ApiResponse
    {
        return $this->batteriesService->models($this->type, $brandId, $query, $page, $limit, $extra);
    }

    /**
     * Get model details.
     *
     * @param int|string $modelId
     */
    public function model($modelId): ApiResponse
    {
        return $this->batteriesService->model($this->type, $modelId);
    }

    /**
     * List modifications with battery specs and size variants.
     *
     * @param int|string $modelId
     * @param int $page
     * @param int $limit
     * @param array<string, mixed> $extra
     */
    public function modifications($modelId, int $page = 1, int $limit = 50, array $extra = []): ApiResponse
    {
        return $this->batteriesService->modifications($this->type, $modelId, $page, $limit, $extra);
    }

    /**
     * Get full battery fitment card for a modification.
     *
     * @param int|string $modificationId
     */
    public function modification($modificationId): ApiResponse
    {
        return $this->batteriesService->modification($this->type, $modificationId);
    }

    /**
     * Search batteries for this transport type.
     *
     * @param array<string, mixed> $criteria (brand, brand_id, model, model_id, modification, capacity, polarity)
     * @param int $page
     * @param int $limit
     */
    public function search(array $criteria = [], int $page = 1, int $limit = 50): ApiResponse
    {
        return $this->batteriesService->search($this->type, $criteria, $page, $limit);
    }
}
