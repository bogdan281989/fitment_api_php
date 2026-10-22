<?php

declare(strict_types=1);

namespace Fitment\Http;

/**
 * Immutable HTTP request representation.
 */
class Request
{
    private string $method;
    private string $url;
    /** @var array<string, string> */
    private array $headers;
    private ?string $body;

    /**
     * @param string $method
     * @param string $url
     * @param array<string, string> $headers
     * @param string|null $body
     */
    public function __construct(string $method, string $url, array $headers = [], ?string $body = null)
    {
        $this->method = strtoupper($method);
        $this->url = $url;
        $this->headers = $headers;
        $this->body = $body;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    /**
     * @return array<string, string>
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function getHeader(string $name): ?string
    {
        $target = strtolower($name);
        foreach ($this->headers as $k => $v) {
            if (strtolower((string)$k) === $target) {
                return (string)$v;
            }
        }
        return null;
    }

    public function getBody(): ?string
    {
        return $this->body;
    }

    /**
     * Return a new instance with added/replaced header.
     */
    public function withHeader(string $name, string $value): self
    {
        $headers = $this->headers;
        $headers[$name] = $value;
        return new self($this->method, $this->url, $headers, $this->body);
    }
}
