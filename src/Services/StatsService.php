<?php

declare(strict_types=1);

namespace Fitment\Services;

use Fitment\Model\ApiResponse;

/**
 * Service for accessing aggregate database statistics (/v1/_stats).
 */
class StatsService extends AbstractService
{
    /**
     * Get aggregate statistics (brands, models, modifications counts across categories).
     */
    public function get(): ApiResponse
    {
        return $this->get('/v1/_stats');
    }
}
