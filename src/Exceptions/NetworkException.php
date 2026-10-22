<?php

declare(strict_types=1);

namespace Fitment\Exceptions;

use RuntimeException;
use Throwable;

/**
 * Thrown when an HTTP request fails at network level (connection timeout, DNS failure, SSL error, etc.).
 */
class NetworkException extends RuntimeException implements FitmentException
{
    /**
     * @param string $message
     * @param int $code
     * @param Throwable|null $previous
     */
    public function __construct(string $message, int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
