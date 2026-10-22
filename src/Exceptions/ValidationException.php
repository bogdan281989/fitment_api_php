<?php

declare(strict_types=1);

namespace Fitment\Exceptions;

use Throwable;

/**
 * Thrown when API returns 400 Bad Request due to validation or parameter errors.
 */
class ValidationException extends FitmentApiException
{
    /** @var array<string, mixed> */
    protected array $errors = [];

    /**
     * @param string $message
     * @param int $statusCode
     * @param string $responseBody
     * @param array<string, mixed>|null $responseData
     * @param array<string, string|string[]> $responseHeaders
     * @param array<string, mixed> $errors
     * @param Throwable|null $previous
     */
    public function __construct(
        string $message,
        int $statusCode = 400,
        string $responseBody = '',
        ?array $responseData = null,
        array $responseHeaders = [],
        array $errors = [],
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $statusCode, $responseBody, $responseData, $responseHeaders, $previous);
        $this->errors = $errors;
    }

    /**
     * @return array<string, mixed>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
