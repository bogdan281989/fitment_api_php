<?php

declare(strict_types=1);

namespace Fitment;

use InvalidArgumentException;

/**
 * Configuration options for FitmentClient.
 */
class Config
{
    public const DEFAULT_BASE_URL = 'https://api.fitment-api.com';
    public const DEMO_KEY = 'fitment_demo_key';

    public const AUTH_METHOD_BEARER = 'bearer';
    public const AUTH_METHOD_X_API_TOKEN = 'x-api-token';

    private ?string $apiKey;
    private string $baseUrl;
    private string $authMethod;
    private int $timeout;
    private int $connectTimeout;
    private bool $sslVerify;
    private ?string $proxy;
    private int $retryAttempts;
    private int $retryDelayMs;
    /** @var array<string, string> */
    private array $defaultHeaders;

    /**
     * @param array<string, mixed> $options
     */
    public function __construct(array $options = [])
    {
        $this->apiKey = isset($options['api_key']) ? trim((string)$options['api_key']) : null;
        if (isset($options['token']) && $this->apiKey === null) {
            $this->apiKey = trim((string)$options['token']);
        }

        $rawBaseUrl = isset($options['base_url']) ? trim((string)$options['base_url']) : self::DEFAULT_BASE_URL;
        $this->baseUrl = rtrim($rawBaseUrl, '/');
        if ($this->baseUrl === '') {
            $this->baseUrl = self::DEFAULT_BASE_URL;
        }

        $authMethod = isset($options['auth_method']) ? strtolower(trim((string)$options['auth_method'])) : self::AUTH_METHOD_BEARER;
        if (!in_array($authMethod, [self::AUTH_METHOD_BEARER, self::AUTH_METHOD_X_API_TOKEN], true)) {
            throw new InvalidArgumentException(sprintf(
                'Invalid auth_method "%s". Supported methods: "%s", "%s".',
                $authMethod,
                self::AUTH_METHOD_BEARER,
                self::AUTH_METHOD_X_API_TOKEN
            ));
        }
        $this->authMethod = $authMethod;

        $this->timeout = isset($options['timeout']) ? max(1, (int)$options['timeout']) : 30;
        $this->connectTimeout = isset($options['connect_timeout']) ? max(1, (int)$options['connect_timeout']) : 10;
        $this->sslVerify = isset($options['ssl_verify']) ? (bool)$options['ssl_verify'] : true;
        $this->proxy = isset($options['proxy']) && $options['proxy'] !== '' ? (string)$options['proxy'] : null;
        $this->retryAttempts = isset($options['retry_attempts']) ? max(0, (int)$options['retry_attempts']) : 0;
        $this->retryDelayMs = isset($options['retry_delay_ms']) ? max(0, (int)$options['retry_delay_ms']) : 500;

        $headers = [
            'Accept' => 'application/json',
            'User-Agent' => 'Fitment-PHP-SDK/1.0 (+https://fitment-api.com)',
        ];
        if (isset($options['headers']) && is_array($options['headers'])) {
            foreach ($options['headers'] as $name => $value) {
                $headers[(string)$name] = (string)$value;
            }
        }
        $this->defaultHeaders = $headers;
    }

    public static function demo(string $baseUrl = self::DEFAULT_BASE_URL): self
    {
        return new self([
            'api_key' => self::DEMO_KEY,
            'base_url' => $baseUrl,
        ]);
    }

    public function getApiKey(): ?string
    {
        return $this->apiKey;
    }

    public function withApiKey(string $apiKey): self
    {
        $clone = clone $this;
        $clone->apiKey = trim($apiKey);
        return $clone;
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getAuthMethod(): string
    {
        return $this->authMethod;
    }

    public function getTimeout(): int
    {
        return $this->timeout;
    }

    public function getConnectTimeout(): int
    {
        return $this->connectTimeout;
    }

    public function isSslVerify(): bool
    {
        return $this->sslVerify;
    }

    public function getProxy(): ?string
    {
        return $this->proxy;
    }

    public function getRetryAttempts(): int
    {
        return $this->retryAttempts;
    }

    public function getRetryDelayMs(): int
    {
        return $this->retryDelayMs;
    }

    /**
     * @return array<string, string>
     */
    public function getDefaultHeaders(): array
    {
        return $this->defaultHeaders;
    }
}
