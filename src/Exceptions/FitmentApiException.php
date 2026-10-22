<?php

declare(strict_types=1);

namespace Fitment\Exceptions;

use RuntimeException;
use Throwable;

/**
 * Base exception for API responses returning an HTTP error status code (4xx, 5xx).
 */
class FitmentApiException extends RuntimeException implements FitmentException
{
    protected int $statusCode;
    protected string $responseBody;
    /** @var array<string, mixed>|null */
    protected ?array $responseData = null;
    /** @var array<string, string|string[]> */
    protected array $responseHeaders = [];

    /**
     * @param string $message
     * @param int $statusCode
     * @param string $responseBody
     * @param array<string, mixed>|null $responseData
     * @param array<string, string|string[]> $responseHeaders
     * @param Throwable|null $previous
     */
    public function __construct(
        string $message,
        int $statusCode = 0,
        string $responseBody = '',
        ?array $responseData = null,
        array $responseHeaders = [],
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $statusCode, $previous);
        $this->statusCode = $statusCode;
        $this->responseBody = $responseBody;
        $this->responseData = $responseData;
        $this->responseHeaders = $responseHeaders;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getResponseBody(): string
    {
        return $this->responseBody;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getResponseData(): ?array
    {
        return $this->responseData;
    }

    /**
     * @return array<string, string|string[]>
     */
    public function getResponseHeaders(): array
    {
        return $this->responseHeaders;
    }
}
