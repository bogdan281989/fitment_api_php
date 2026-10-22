<?php

declare(strict_types=1);

namespace Fitment\Services;

use Fitment\Model\ApiResponse;

/**
 * Service for working with Windshield Wipers API (/v1/wipers).
 */
class WipersService extends AbstractService
{
    protected string $prefix = '/v1/wipers';

    /**
     * Get API metadata and list of wipers endpoints.
     */
    public function info(): ApiResponse
    {
        return $this->get($this->prefix);
    }

    /**
     * List wiper car brands.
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
     * List wiper models for a brand.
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
     * List wiper modifications / generations for a model.
     *
     * @param int|string $modelId
     * @param int $page
     * @param int $limit
     * @param array<string, mixed> $extra
     */
    public function modifications($modelId, int $page = 1, int $limit = 50, array $extra = []): ApiResponse
    {
        $params = array_merge($extra, [
            'page' => $page,
            'limit' => $limit,
        ]);
        return $this->get($this->prefix . '/models/' . urlencode((string)$modelId) . '/modifications', $params);
    }

    /**
     * Get full wiper fitment card for a modification (driver length, passenger length, rear length, mount type).
     *
     * @param int|string $modificationId
     */
    public function modification($modificationId): ApiResponse
    {
        return $this->get($this->prefix . '/modifications/' . urlencode((string)$modificationId));
    }

    /**
     * Search wipers by criteria.
     *
     * @param array<string, mixed> $criteria (brand, model, modification, mount_type)
     * @param int $limit Items limit (default 100)
     * @param int $offset Offset (default 0)
     */
    public function search(array $criteria = [], int $limit = 100, int $offset = 0): ApiResponse
    {
        $params = array_merge($criteria, [
            'limit' => $limit,
            'offset' => $offset,
        ]);
        return $this->get($this->prefix . '/search', $params);
    }
}
