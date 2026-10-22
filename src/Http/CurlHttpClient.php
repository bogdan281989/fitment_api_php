<?php

declare(strict_types=1);

namespace Fitment\Http;

use Fitment\Exceptions\NetworkException;

/**
 * Standard cURL HTTP client transport.
 */
class CurlHttpClient implements HttpClientInterface
{
    private int $timeout;
    private int $connectTimeout;
    private bool $sslVerify;
    private ?string $proxy;
    private bool $followRedirects;
    private int $maxRedirects;
    /** @var array<int, mixed> */
    private array $customCurlOptions;

    /**
     * @param array<string, mixed> $options
     */
    public function __construct(array $options = [])
    {
        $this->timeout = isset($options['timeout']) ? (int)$options['timeout'] : 30;
        $this->connectTimeout = isset($options['connect_timeout']) ? (int)$options['connect_timeout'] : 10;
        $this->sslVerify = isset($options['ssl_verify']) ? (bool)$options['ssl_verify'] : true;
        $this->proxy = isset($options['proxy']) && $options['proxy'] !== '' ? (string)$options['proxy'] : null;
        $this->followRedirects = isset($options['follow_redirects']) ? (bool)$options['follow_redirects'] : true;
        $this->maxRedirects = isset($options['max_redirects']) ? (int)$options['max_redirects'] : 5;
        $this->customCurlOptions = isset($options['curl_options']) && is_array($options['curl_options'])
            ? $options['curl_options']
            : [];
    }

    /**
     * @inheritDoc
     */
    public function send(Request $request): Response
    {
        if (!extension_loaded('curl')) {
            throw new NetworkException('The cURL PHP extension is required to use CurlHttpClient.');
        }

        $ch = curl_init();
        if ($ch === false) {
            throw new NetworkException('Failed to initialize cURL handle.');
        }

        $headers = [];
        foreach ($request->getHeaders() as $name => $value) {
            $headers[] = $name . ': ' . $value;
        }

        $curlOptions = [
            CURLOPT_URL => $request->getUrl(),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => $this->connectTimeout,
            CURLOPT_SSL_VERIFYPEER => $this->sslVerify,
            CURLOPT_SSL_VERIFYHOST => $this->sslVerify ? 2 : 0,
            CURLOPT_HTTPHEADER => $headers,
        ];

        if ($this->proxy !== null) {
            $curlOptions[CURLOPT_PROXY] = $this->proxy;
        }

        if ($this->followRedirects) {
            $curlOptions[CURLOPT_FOLLOWLOCATION] = true;
            $curlOptions[CURLOPT_MAXREDIRS] = $this->maxRedirects;
        }

        $method = $request->getMethod();
        if ($method === 'GET') {
            $curlOptions[CURLOPT_HTTPGET] = true;
        } elseif ($method === 'POST') {
            $curlOptions[CURLOPT_POST] = true;
            $body = $request->getBody();
            if ($body !== null) {
                $curlOptions[CURLOPT_POSTFIELDS] = $body;
            }
        } elseif ($method === 'HEAD') {
            $curlOptions[CURLOPT_NOBODY] = true;
        } else {
            $curlOptions[CURLOPT_CUSTOMREQUEST] = $method;
            $body = $request->getBody();
            if ($body !== null) {
                $curlOptions[CURLOPT_POSTFIELDS] = $body;
            }
        }

        // Apply custom curl options if any
        foreach ($this->customCurlOptions as $opt => $val) {
            $curlOptions[$opt] = $val;
        }

        curl_setopt_array($ch, $curlOptions);

        $rawResponse = curl_exec($ch);
        if ($rawResponse === false) {
            $errno = curl_errno($ch);
            $error = curl_error($ch);
            curl_close($ch);
            throw new NetworkException(sprintf('cURL error [%d]: %s', $errno, $error), $errno);
        }

        $statusCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = (int)curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        $rawHeaders = substr((string)$rawResponse, 0, $headerSize);
        $body = substr((string)$rawResponse, $headerSize);

        $parsedHeaders = $this->parseHeaders($rawHeaders);

        return new Response($statusCode, $parsedHeaders, (string)$body);
    }

    /**
     * @param string $rawHeaders
     * @return array<string, string|string[]>
     */
    private function parseHeaders(string $rawHeaders): array
    {
        $headers = [];
        $lines = explode("\r\n", $rawHeaders);

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || stripos($trimmed, 'HTTP/') === 0) {
                continue;
            }

            $parts = explode(':', $trimmed, 2);
            if (count($parts) === 2) {
                $name = strtolower(trim($parts[0]));
                $value = trim($parts[1]);

                if (isset($headers[$name])) {
                    if (is_array($headers[$name])) {
                        $headers[$name][] = $value;
                    } else {
                        $headers[$name] = [$headers[$name], $value];
                    }
                } else {
                    $headers[$name] = $value;
                }
            }
        }

        return $headers;
    }
}
