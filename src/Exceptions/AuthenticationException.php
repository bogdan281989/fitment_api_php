<?php

declare(strict_types=1);

namespace Fitment\Exceptions;

/**
 * Thrown when API returns 401 Unauthorized or 403 Forbidden (invalid key, deactivated key, demo restrictions, etc.).
 */
class AuthenticationException extends FitmentApiException
{
}
