<?php

declare(strict_types=1);

namespace Fitment\Exceptions;

/**
 * Thrown when the API returns 5xx HTTP response (e.g. 500 Internal Server Error, 503 Service Unavailable).
 */
class ServerException extends FitmentApiException
{
}
