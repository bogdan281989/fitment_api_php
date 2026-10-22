<?php

declare(strict_types=1);

namespace Fitment\Http;

use RuntimeException;

/**
 * Mock HTTP client for testing without actual network calls.
 */
class MockHttpClient implements HttpClientInterface
{
    /** @var Response[] */
    private array $queue = [];

    /** @var Request[] */
    private array $recordedRequests = [];

    /** @var callable|null */
    private $handler = null;

    /**
     * @param Response[] $queue
     */
    public function __construct(array $queue = [])
    {
        $this->queue = $queue;
    }

    /**
     * Queue a mock response.
     */
    public function queueResponse(Response $response): self
    {
        $this->queue[] = $response;
        return $this;
    }

    /**
     * Queue a JSON response helper.
     *
     * @param array<string, mixed> $data
     * @param int $statusCode
     * @param array<string, string|string[]> $headers
     */
    public function queueJson(array $data, int $statusCode = 200, array $headers = []): self
    {
        $headers['content-type'] = 'application/json; charset=utf-8';
        $body = (string)json_encode($data);
        return $this->queueResponse(new Response($statusCode, $headers, $body));
    }

    /**
     * Set a custom callback to handle requests: function(Request $request): Response
     */
    public function setHandler(?callable $handler): self
    {
        $this->handler = $handler;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function send(Request $request): Response
    {
        $this->recordedRequests[] = $request;

        if ($this->handler !== null) {
            return ($this->handler)($request);
        }

        if (empty($this->queue)) {
            throw new RuntimeException('MockHttpClient queue is empty. No response queued for request to: ' . $request->getUrl());
        }

        return array_shift($this->queue);
    }

    /**
     * @return Request[]
     */
    public function getRecordedRequests(): array
    {
        return $this->recordedRequests;
    }

    public function getLastRequest(): ?Request
    {
        if (empty($this->recordedRequests)) {
            return null;
        }
        return $this->recordedRequests[count($this->recordedRequests) - 1];
    }

    public function reset(): void
    {
        $this->queue = [];
        $this->recordedRequests = [];
        $this->handler = null;
    }
}
