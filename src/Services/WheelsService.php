<?php

declare(strict_types=1);

namespace Fitment\Services;

/**
 * Service for working with Wheels API mirror (/v1/wheels).
 *
 * Provides dedicated access to wheel & tire fitment through the /v1/wheels alias.
 */
class WheelsService extends TiresService
{
    protected string $prefix = '/v1/wheels';
}
