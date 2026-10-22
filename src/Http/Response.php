<?php

declare(strict_types=1);

namespace Fitment\Http;

/**
 * HTTP response representation.
 */
class Response
{
    private int $statusCode;
    /** @var array<string, string|string[]> */
    private array $headers;
    private string $body;
    /** @var array<string, mixed>|null */
    private ?array $decodedJson = null;
    private bool $jsonParsed = false;

    /**
     * @param int $statusCode
     * @param array<string, string|string[]> $headers
     * @param string $body
     */
    public function __construct(int $statusCode, array $headers = [], string $body = '')
    {
        $this->statusCode = $statusCode;
        $this->headers = $headers;
        $this->body = $body;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function isSuccess(): bool
    {
        return $this->statusCode >= 200 && $this->statusCode < 300;
    }

    /**
     * @return array<string, string|string[]>
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * Case-insensitive header lookup.
     *
     * @param string $name
     * @return string|null
     */
    public function getHeader(string $name): ?string
    {
        $target = strtolower($name);
        foreach ($this->headers as $k => $v) {
            if (strtolower((string)$k) === $target) {
                return is_array($v) ? implode(', ', $v) : (string)$v;
            }
        }
        return null;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    /**
     * Decode the response body as JSON.
     *
     * @return array<string, mixed>|null
     */
    public function json(): ?array
    {
        if ($this->jsonParsed) {
            return $this->decodedJson;
        }

        $this->jsonParsed = true;
        if (trim($this->body) === '') {
            $this->decodedJson = null;
            return null;
        }

        $decoded = json_decode($this->body, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $this->decodedJson = $decoded;
        } else {
            $this->decodedJson = null;
        }

        return $this->decodedJson;
    }
}
