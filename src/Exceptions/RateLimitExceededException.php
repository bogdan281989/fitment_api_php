<?php

declare(strict_types=1);

namespace Fitment\Exceptions;

use Throwable;

/**
 * Thrown when HTTP status 429 Too Many Requests is received.
 */
class RateLimitExceededException extends FitmentApiException
{
    protected ?int $rateLimit = null;
    protected ?int $rateLimitRemaining = null;
    protected ?int $rateLimitReset = null;
    protected bool $isDemo = false;

    /**
     * @param string $message
     * @param int $statusCode
     * @param string $responseBody
     * @param array<string, mixed>|null $responseData
     * @param array<string, string|string[]> $responseHeaders
     * @param int|null $limit
     * @param int|null $remaining
     * @param int|null $reset
     * @param bool $isDemo
     * @param Throwable|null $previous
     */
    public function __construct(
        string $message,
        int $statusCode = 429,
        string $responseBody = '',
        ?array $responseData = null,
        array $responseHeaders = [],
        ?int $limit = null,
        ?int $remaining = null,
        ?int $reset = null,
        bool $isDemo = false,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $statusCode, $responseBody, $responseData, $responseHeaders, $previous);
        $this->rateLimit = $limit;
        $this->rateLimitRemaining = $remaining;
        $this->rateLimitReset = $reset;
        $this->isDemo = $isDemo;
    }

    public function getRateLimit(): ?int
    {
        return $this->rateLimit;
    }

    public function getRateLimitRemaining(): ?int
    {
        return $this->rateLimitRemaining;
    }

    public function getRateLimitReset(): ?int
    {
        return $this->rateLimitReset;
    }

    public function isDemo(): bool
    {
        return $this->isDemo;
    }
}
