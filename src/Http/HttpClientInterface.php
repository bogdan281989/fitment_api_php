<?php

declare(strict_types=1);

namespace Fitment\Http;

use Fitment\Exceptions\NetworkException;

/**
 * Interface for HTTP client transports.
 */
interface HttpClientInterface
{
    /**
     * Send an HTTP request and return the response.
     *
     * @param Request $request
     * @return Response
     * @throws NetworkException
     */
    public function send(Request $request): Response;
}
