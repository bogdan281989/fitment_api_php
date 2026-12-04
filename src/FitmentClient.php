<?php

declare(strict_types=1);

namespace Fitment;

use Fitment\Exceptions\AuthenticationException;
use Fitment\Exceptions\FitmentApiException;
use Fitment\Exceptions\NetworkException;
use Fitment\Exceptions\NotFoundException;
use Fitment\Exceptions\RateLimitExceededException;
use Fitment\Exceptions\ServerException;
use Fitment\Exceptions\ValidationException;
use Fitment\Http\CurlHttpClient;
use Fitment\Http\HttpClientInterface;
use Fitment\Http\Request;
use Fitment\Http\Response;
use Fitment\Http\StreamHttpClient;
use Fitment\Model\ApiResponse;
use Fitment\Model\Paginator;
use Fitment\Model\RateLimit;
use Fitment\Services\BatteriesService;
use Fitment\Services\DiscoveryService;
use Fitment\Services\ImagesService;
use Fitment\Services\LampsService;
use Fitment\Services\MotoTiresService;
use Fitment\Services\StatsService;
use Fitment\Services\TiresService;
use Fitment\Services\WipersService;
use InvalidArgumentException;

/**
 * Main client for interacting with the Fitment API.
 */
class FitmentClient
{
    private Config $config;
    private HttpClientInterface $httpClient;
    private ?RateLimit $lastRateLimit = null;
    private ?ApiResponse $lastResponse = null;

    private ?TiresService $tires = null;
    private ?MotoTiresService $motoTires = null;
    private ?WipersService $wipers = null;
    private ?BatteriesService $batteries = null;
    private ?LampsService $lamps = null;
    private ?ImagesService $images = null;
    private ?StatsService $stats = null;
    private ?DiscoveryService $discovery = null;

    /**
     * @param Config|string|array<string, mixed>|null $configOrApiKey
     * @param HttpClientInterface|null $httpClient Custom HTTP transport
     */
    public function __construct($configOrApiKey = null, ?HttpClientInterface $httpClient = null)
    {
        if ($configOrApiKey instanceof Config) {
            $this->config = $configOrApiKey;
        } elseif (is_string($configOrApiKey)) {
            $this->config = new Config(['api_key' => $configOrApiKey]);
        } elseif (is_array($configOrApiKey)) {
            $this->config = new Config($configOrApiKey);
        } elseif ($configOrApiKey === null) {
            $this->config = new Config();
        } else {
            throw new InvalidArgumentException(
                'First argument must be an instance of Fitment\\Config, a string API key, an array of options, or null.'
            );
        }

        if ($httpClient !== null) {
            $this->httpClient = $httpClient;
        } else {
            $transportOptions = [
                'timeout' => $this->config->getTimeout(),
                'connect_timeout' => $this->config->getConnectTimeout(),
                'ssl_verify' => $this->config->isSslVerify(),
                'proxy' => $this->config->getProxy(),
            ];

            if (extension_loaded('curl')) {
                $this->httpClient = new CurlHttpClient($transportOptions);
            } else {
                $this->httpClient = new StreamHttpClient($transportOptions);
            }
        }
    }

    /**
     * Create a preconfigured client operating in free demo mode.
     */
    public static function demo(string $baseUrl = Config::DEFAULT_BASE_URL): self
    {
        return new self(Config::demo($baseUrl));
    }

    public function tires(): TiresService
    {
        if ($this->tires === null) {
            $this->tires = new TiresService($this);
        }
        return $this->tires;
    }

    public function motoTires(): MotoTiresService
    {
        if ($this->motoTires === null) {
            $this->motoTires = new MotoTiresService($this);
        }
        return $this->motoTires;
    }

    public function wipers(): WipersService
    {
        if ($this->wipers === null) {
            $this->wipers = new WipersService($this);
        }
        return $this->wipers;
    }

    public function batteries(): BatteriesService
    {
        if ($this->batteries === null) {
            $this->batteries = new BatteriesService($this);
        }
        return $this->batteries;
    }

    public function lamps(): LampsService
    {
        if ($this->lamps === null) {
            $this->lamps = new LampsService($this);
        }
        return $this->lamps;
    }

    public function images(): ImagesService
    {
        if ($this->images === null) {
            $this->images = new ImagesService($this);
        }
        return $this->images;
    }

    public function stats(): StatsService
    {
        if ($this->stats === null) {
            $this->stats = new StatsService($this);
        }
        return $this->stats;
    }

    public function discovery(): DiscoveryService
    {
        if ($this->discovery === null) {
            $this->discovery = new DiscoveryService($this);
        }
        return $this->discovery;
    }

    /**
     * Inspect current API key status, allowed modules, and live quota (GET /v1/me).
     */
    public function me(): ApiResponse
    {
        return $this->discovery()->me();
    }

    /**
     * Helper to auto-paginate through list endpoints.
     *
     * @param callable $fetcher Callback: function(int $page): ApiResponse
     * @param int $startPage
     * @param int|null $maxPages
     */
    public function paginate(callable $fetcher, int $startPage = 1, ?int $maxPages = null): Paginator
    {
        return new Paginator($fetcher, $startPage, $maxPages);
    }

    /**
     * Send an HTTP request to the API with authentication and error handling.
     *
     * @param string $method
     * @param string $path
     * @param array<string, mixed> $queryParams
     * @param array<string, mixed>|string|null $body
     * @return ApiResponse
     *
     * @throws AuthenticationException
     * @throws RateLimitExceededException
     * @throws NotFoundException
     * @throws ValidationException
     * @throws ServerException
     * @throws NetworkException
     * @throws FitmentApiException
     */
    public function request(string $method, string $path, array $queryParams = [], $body = null): ApiResponse
    {
        $url = $this->buildUrl($path, $queryParams);
        $headers = $this->config->getDefaultHeaders();

        // Apply Authentication
        $apiKey = $this->config->getApiKey();
        if ($apiKey !== null && $apiKey !== '') {
            if ($this->config->getAuthMethod() === Config::AUTH_METHOD_X_API_TOKEN) {
                $headers['X-Api-Token'] = $apiKey;
            } else {
                $headers['Authorization'] = 'Bearer ' . $apiKey;
            }
        }

        // Apply Body
        $encodedBody = null;
        if ($body !== null) {
            if (is_array($body)) {
                $encodedBody = (string)json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $headers['Content-Type'] = 'application/json; charset=utf-8';
            } else {
                $encodedBody = (string)$body;
            }
        }

        $request = new Request($method, $url, $headers, $encodedBody);

        $response = $this->sendWithRetry($request);
        $data = $response->json();
        if (!is_array($data)) {
            $data = [];
        }

        $rateLimit = RateLimit::fromHeaders($response->getHeaders(), $data);
        $this->lastRateLimit = $rateLimit;

        $apiResponse = new ApiResponse($data, $response->getStatusCode(), $response->getHeaders(), $rateLimit);
        $this->lastResponse = $apiResponse;

        if (!$response->isSuccess()) {
            $this->handleErrorResponse($response, $data, $rateLimit);
        }

        return $apiResponse;
    }

    public function getLastRateLimit(): ?RateLimit
    {
        return $this->lastRateLimit;
    }

    public function getLastResponse(): ?ApiResponse
    {
        return $this->lastResponse;
    }

    public function getConfig(): Config
    {
        return $this->config;
    }

    public function getHttpClient(): HttpClientInterface
    {
        return $this->httpClient;
    }

    /**
     * @param Request $request
     * @return Response
     * @throws NetworkException
     */
    private function sendWithRetry(Request $request): Response
    {
        $maxAttempts = 1 + $this->config->getRetryAttempts();
        $attempt = 0;
        $delayMs = $this->config->getRetryDelayMs();

        while (true) {
            $attempt++;
            try {
                return $this->httpClient->send($request);
            } catch (NetworkException $e) {
                if ($attempt >= $maxAttempts) {
                    throw $e;
                }
                if ($delayMs > 0) {
                    usleep($delayMs * 1000);
                }
            }
        }
    }

    /**
     * @param Response $response
     * @param array<string, mixed> $data
     * @param RateLimit $rateLimit
     * @throws FitmentApiException
     */
    private function handleErrorResponse(Response $response, array $data, RateLimit $rateLimit): void
    {
        $status = $response->getStatusCode();
        $rawBody = $response->getBody();
        $headers = $response->getHeaders();

        // Extract message from typical error structures:
        // { "error": { "code": 404, "message": "..." } } OR { "error": "..." }
        $message = 'API request failed with HTTP status ' . $status;
        $validationErrors = [];

        if (isset($data['error'])) {
            if (is_array($data['error'])) {
                if (isset($data['error']['message']) && is_string($data['error']['message'])) {
                    $message = $data['error']['message'];
                }
                if (isset($data['error']['errors']) && is_array($data['error']['errors'])) {
                    $validationErrors = $data['error']['errors'];
                }
            } elseif (is_string($data['error'])) {
                $message = $data['error'];
            }
        } elseif (isset($data['message']) && is_string($data['message'])) {
            $message = $data['message'];
        }

        if ($status === 401 || $status === 403) {
            throw new AuthenticationException($message, $status, $rawBody, $data, $headers);
        }

        if ($status === 429) {
            throw new RateLimitExceededException(
                $message,
                $status,
                $rawBody,
                $data,
                $headers,
                $rateLimit->getLimit(),
                $rateLimit->getRemaining(),
                $rateLimit->getResetTimestamp(),
                $rateLimit->isDemo()
            );
        }

        if ($status === 404) {
            throw new NotFoundException($message, $status, $rawBody, $data, $headers);
        }

        if ($status === 400 || $status === 422) {
            throw new ValidationException($message, $status, $rawBody, $data, $headers, $validationErrors);
        }

        if ($status >= 500) {
            throw new ServerException($message, $status, $rawBody, $data, $headers);
        }

        throw new FitmentApiException($message, $status, $rawBody, $data, $headers);
    }

    /**
     * @param string $path
     * @param array<string, mixed> $queryParams
     * @return string
     */
    private function buildUrl(string $path, array $queryParams): string
    {
        $baseUrl = $this->config->getBaseUrl();
        $cleanPath = '/' . ltrim($path, '/');
        $url = $baseUrl . $cleanPath;

        if (!empty($queryParams)) {
            $queryString = http_build_query($queryParams, '', '&', PHP_QUERY_RFC3986);
            if ($queryString !== '') {
                $separator = (strpos($url, '?') === false) ? '?' : '&';
                $url .= $separator . $queryString;
            }
        }

        return $url;
    }
}
