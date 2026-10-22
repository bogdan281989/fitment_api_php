<?php

declare(strict_types=1);

namespace Fitment\Http;

use Fitment\Exceptions\NetworkException;

/**
 * Fallback HTTP client using PHP stream wrappers (file_get_contents).
 * Useful when ext-curl is not enabled.
 */
class StreamHttpClient implements HttpClientInterface
{
    private int $timeout;
    private bool $sslVerify;
    private ?string $proxy;

    /**
     * @param array<string, mixed> $options
     */
    public function __construct(array $options = [])
    {
        $this->timeout = isset($options['timeout']) ? (int)$options['timeout'] : 30;
        $this->sslVerify = isset($options['ssl_verify']) ? (bool)$options['ssl_verify'] : true;
        $this->proxy = isset($options['proxy']) && $options['proxy'] !== '' ? (string)$options['proxy'] : null;
    }

    /**
     * @inheritDoc
     */
    public function send(Request $request): Response
    {
        $headers = [];
        foreach ($request->getHeaders() as $name => $value) {
            $headers[] = $name . ': ' . $value;
        }

        $httpContext = [
            'method' => $request->getMethod(),
            'header' => implode("\r\n", $headers),
            'timeout' => $this->timeout,
            'ignore_errors' => true,
        ];

        if ($request->getBody() !== null) {
            $httpContext['content'] = $request->getBody();
        }

        if ($this->proxy !== null) {
            $httpContext['proxy'] = $this->proxy;
            $httpContext['request_fulluri'] = true;
        }

        $sslContext = [
            'verify_peer' => $this->sslVerify,
            'verify_peer_name' => $this->sslVerify,
        ];

        $context = stream_context_create([
            'http' => $httpContext,
            'ssl' => $sslContext,
        ]);

        $level = error_reporting(0);
        $rawResponse = file_get_contents($request->getUrl(), false, $context);
        $headersList = isset($http_response_header) ? $http_response_header : [];
        error_reporting($level);

        if ($rawResponse === false && empty($headersList)) {
            $lastError = error_get_last();
            $msg = $lastError !== null ? $lastError['message'] : 'Failed to open stream';
            throw new NetworkException('Stream HTTP request failed: ' . $msg);
        }

        $statusCode = 0;
        $parsedHeaders = [];
        foreach ($headersList as $line) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#i', $line, $matches)) {
                $statusCode = (int)$matches[1];
                continue;
            }

            $parts = explode(':', $line, 2);
            if (count($parts) === 2) {
                $name = strtolower(trim($parts[0]));
                $value = trim($parts[1]);
                if (isset($parsedHeaders[$name])) {
                    if (is_array($parsedHeaders[$name])) {
                        $parsedHeaders[$name][] = $value;
                    } else {
                        $parsedHeaders[$name] = [$parsedHeaders[$name], $value];
                    }
                } else {
                    $parsedHeaders[$name] = $value;
                }
            }
        }

        return new Response($statusCode, $parsedHeaders, (string)$rawResponse);
    }
}
