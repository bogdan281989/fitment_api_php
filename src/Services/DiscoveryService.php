<?php

declare(strict_types=1);

namespace Fitment\Services;

use Fitment\Model\ApiResponse;

/**
 * Service for public API discovery endpoints (no authentication required).
 */
class DiscoveryService extends AbstractService
{
    /**
     * Root discovery endpoint.
     */
    public function root(): ApiResponse
    {
        return $this->get('/');
    }

    /**
     * V1 version discovery endpoint.
     */
    public function v1(): ApiResponse
    {
        return $this->get('/v1');
    }

    /**
     * Inspect current API key status, permitted modules, and live quota (/v1/me).
     */
    public function me(): ApiResponse
    {
        return $this->get('/v1/me');
    }

    /**
     * Download the OpenAPI 3.0 JSON specification.
     */
    public function openapi(): ApiResponse
    {
        return $this->get('/openapi.json');
    }

    /**
     * Get the ReDoc / Swagger documentation URL.
     */
    public function docsUrl(): string
    {
        return $this->client->getConfig()->getBaseUrl() . '/docs';
    }
}
