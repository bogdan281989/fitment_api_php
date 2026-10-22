<?php

declare(strict_types=1);

namespace Fitment\Http;

use Fitment\Exceptions\NetworkException;
use Throwable;

/**
 * Adapter allowing any PSR-18 ClientInterface & PSR-17 RequestFactoryInterface
 * to be used with the Fitment SDK.
 */
class Psr18HttpClient implements HttpClientInterface
{
    /** @var object Psr\Http\Client\ClientInterface */
    private $client;

    /** @var object Psr\Http\Message\RequestFactoryInterface */
    private $requestFactory;

    /** @var object|null Psr\Http\Message\StreamFactoryInterface */
    private $streamFactory;

    /**
     * @param object $client PSR-18 ClientInterface
     * @param object $requestFactory PSR-17 RequestFactoryInterface
     * @param object|null $streamFactory PSR-17 StreamFactoryInterface
     */
    public function __construct($client, $requestFactory, $streamFactory = null)
    {
        $this->client = $client;
        $this->requestFactory = $requestFactory;
        $this->streamFactory = $streamFactory;
    }

    /**
     * @inheritDoc
     */
    public function send(Request $request): Response
    {
        try {
            $psrRequest = $this->requestFactory->createRequest($request->getMethod(), $request->getUrl());

            foreach ($request->getHeaders() as $name => $value) {
                $psrRequest = $psrRequest->withHeader($name, $value);
            }

            $body = $request->getBody();
            if ($body !== null && $this->streamFactory !== null) {
                $stream = $this->streamFactory->createStream($body);
                $psrRequest = $psrRequest->withBody($stream);
            }

            $psrResponse = $this->client->sendRequest($psrRequest);

            $statusCode = $psrResponse->getStatusCode();
            $headers = $psrResponse->getHeaders();
            $responseBody = (string)$psrResponse->getBody();

            return new Response($statusCode, $headers, $responseBody);
        } catch (Throwable $e) {
            throw new NetworkException('PSR-18 request failed: ' . $e->getMessage(), (int)$e->getCode(), $e);
        }
    }
}
