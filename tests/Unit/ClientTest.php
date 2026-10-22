<?php

declare(strict_types=1);

namespace Fitment\Tests\Unit;

use Fitment\Config;
use Fitment\Exceptions\AuthenticationException;
use Fitment\Exceptions\NotFoundException;
use Fitment\Exceptions\RateLimitExceededException;
use Fitment\Exceptions\ValidationException;
use Fitment\FitmentClient;
use Fitment\Http\MockHttpClient;
use Fitment\Http\Response;

class ClientTest
{
    public function testDemoInitialization(): void
    {
        $client = FitmentClient::demo();
        assert($client->getConfig()->getApiKey() === 'fitment_demo_key', 'Demo key must be fitment_demo_key');
        assert($client->getConfig()->getBaseUrl() === Config::DEFAULT_BASE_URL, 'Default base URL match');
    }

    public function testBearerAuthHeader(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson(['status' => 'ok']);

        $client = new FitmentClient([
            'api_key' => 'secret_token_123',
            'auth_method' => 'bearer',
        ], $mock);

        $client->request('GET', '/v1/test');
        $lastRequest = $mock->getLastRequest();

        assert($lastRequest !== null, 'Request must be sent');
        assert($lastRequest->getHeader('Authorization') === 'Bearer secret_token_123', 'Authorization header matches');
    }

    public function testXApiTokenHeader(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson(['status' => 'ok']);

        $client = new FitmentClient([
            'api_key' => 'custom_token_456',
            'auth_method' => 'x-api-token',
        ], $mock);

        $client->request('GET', '/v1/test');
        $lastRequest = $mock->getLastRequest();

        assert($lastRequest !== null, 'Request must be sent');
        assert($lastRequest->getHeader('X-Api-Token') === 'custom_token_456', 'X-Api-Token header matches');
    }

    public function testRateLimitParsing(): void
    {
        $mock = new MockHttpClient();
        $mock->queueResponse(new Response(200, [
            'x-ratelimit-limit' => '1000',
            'x-ratelimit-remaining' => '950',
            'x-ratelimit-reset' => '1700000000',
            'x-demo-mode' => '1',
        ], '{"items":[]}'));

        $client = new FitmentClient('test_key', $mock);
        $res = $client->request('GET', '/v1/test');

        $rl = $client->getLastRateLimit();
        assert($rl !== null, 'Rate limit should be parsed');
        assert($rl->getLimit() === 1000, 'Limit is 1000');
        assert($rl->getRemaining() === 950, 'Remaining is 950');
        assert($rl->getResetTimestamp() === 1700000000, 'Reset timestamp matches');
        assert($rl->isDemo() === true, 'Is demo mode');
    }

    public function testAuthenticationExceptionOn401(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson(['error' => ['message' => 'Unauthorized: API key required']], 401);

        $client = new FitmentClient('bad_key', $mock);

        $caught = false;
        try {
            $client->request('GET', '/v1/wipers');
        } catch (AuthenticationException $e) {
            $caught = true;
            assert($e->getStatusCode() === 401, 'Status code is 401');
            assert(strpos($e->getMessage(), 'Unauthorized') !== false, 'Message contains Unauthorized');
        }
        assert($caught, 'AuthenticationException must be thrown');
    }

    public function testRateLimitExceededExceptionOn429(): void
    {
        $mock = new MockHttpClient();
        $mock->queueResponse(new Response(429, [
            'x-ratelimit-limit' => '100',
            'x-ratelimit-remaining' => '0',
            'x-ratelimit-reset' => '1700003600',
            'x-demo-mode' => '1',
        ], '{"error":{"message":"Demo rate limit exceeded"}}'));

        $client = new FitmentClient('demo_key', $mock);

        $caught = false;
        try {
            $client->request('GET', '/v1/tires/brands');
        } catch (RateLimitExceededException $e) {
            $caught = true;
            assert($e->getStatusCode() === 429, 'Status code is 429');
            assert($e->getRateLimit() === 100, 'Rate limit is 100');
            assert($e->getRateLimitRemaining() === 0, 'Remaining is 0');
            assert($e->isDemo() === true, 'Is demo');
        }
        assert($caught, 'RateLimitExceededException must be thrown');
    }

    public function testNotFoundExceptionOn404(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson(['error' => ['message' => 'Modification not found']], 404);

        $client = new FitmentClient('key', $mock);

        $caught = false;
        try {
            $client->tires()->modification(99999);
        } catch (NotFoundException $e) {
            $caught = true;
            assert($e->getStatusCode() === 404, 'Status code is 404');
        }
        assert($caught, 'NotFoundException must be thrown');
    }

    public function testValidationExceptionOn400(): void
    {
        $mock = new MockHttpClient();
        $mock->queueJson(['error' => ['message' => 'Invalid parameters', 'errors' => ['year' => 'Required']]], 400);

        $client = new FitmentClient('key', $mock);

        $caught = false;
        try {
            $client->tires()->search([]);
        } catch (ValidationException $e) {
            $caught = true;
            assert($e->getStatusCode() === 400, 'Status code is 400');
            assert(isset($e->getErrors()['year']), 'Validation errors contains year');
        }
        assert($caught, 'ValidationException must be thrown');
    }
}
