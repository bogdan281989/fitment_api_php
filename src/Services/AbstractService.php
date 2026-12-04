<?php

declare(strict_types=1);

namespace Fitment\Services;

use Fitment\FitmentClient;
use Fitment\Model\ApiResponse;

/**
 * Base service class providing HTTP communication helpers for API categories.
 */
abstract class AbstractService
{
    protected FitmentClient $client;

    public function __construct(FitmentClient $client)
    {
        $this->client = $client;
    }

    /**
     * @param string $method
     * @param string $path
     * @param array<string, mixed> $queryParams
     * @param array<string, mixed>|string|null $body
     * @return ApiResponse
     */
    protected function request(string $method, string $path, array $queryParams = [], $body = null): ApiResponse
    {
        return $this->client->request($method, $path, $this->cleanParams($queryParams), $body);
    }

    /**
     * @param string $path
     * @param array<string, mixed> $queryParams
     * @return ApiResponse
     */
    protected function get(string $path, array $queryParams = []): ApiResponse
    {
        return $this->request('GET', $path, $queryParams);
    }

    /**
     * @param string $path
     * @param array<string, mixed> $body
     * @param array<string, mixed> $queryParams
     * @return ApiResponse
     */
    protected function post(string $path, array $body = [], array $queryParams = []): ApiResponse
    {
        return $this->request('POST', $path, $queryParams, $body);
    }

    /**
     * Filter out null values from parameter arrays and convert booleans to 1/0 where appropriate.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    protected function cleanParams(array $params): array
    {
        $clean = [];
        foreach ($params as $key => $value) {
            if ($value === null) {
                continue;
            }
            if (is_bool($value)) {
                $clean[$key] = $value ? 1 : 0;
            } else {
                $clean[$key] = $value;
            }
        }
        return $clean;
    }
}
