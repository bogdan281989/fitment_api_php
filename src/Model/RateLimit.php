<?php

declare(strict_types=1);

namespace Fitment\Model;

use DateTimeImmutable;
use DateTimeZone;

/**
 * Representation of API Rate Limit headers.
 */
class RateLimit
{
    private ?int $limit;
    private ?int $remaining;
    private ?int $resetTimestamp;
    private bool $isDemo;

    public function __construct(
        ?int $limit = null,
        ?int $remaining = null,
        ?int $resetTimestamp = null,
        bool $isDemo = false
    ) {
        $this->limit = $limit;
        $this->remaining = $remaining;
        $this->resetTimestamp = $resetTimestamp;
        $this->isDemo = $isDemo;
    }

    /**
     * @param array<string, string|string[]> $headers
     * @param array<string, mixed>|null $body
     * @return self
     */
    public static function fromHeaders(array $headers, ?array $body = null): self
    {
        $limit = null;
        $remaining = null;
        $reset = null;
        $isDemo = false;

        foreach ($headers as $key => $val) {
            $lower = strtolower((string)$key);
            $strVal = is_array($val) ? (string)reset($val) : (string)$val;

            if ($lower === 'x-ratelimit-limit') {
                $limit = (int)$strVal;
            } elseif ($lower === 'x-ratelimit-remaining') {
                $remaining = (int)$strVal;
            } elseif ($lower === 'x-ratelimit-reset') {
                $reset = (int)$strVal;
            } elseif ($lower === 'x-demo-mode') {
                $isDemo = ($strVal === '1' || strtolower($strVal) === 'true');
            }
        }

        if (!$isDemo && is_array($body) && !empty($body['demo_mode'])) {
            $isDemo = true;
        }

        return new self($limit, $remaining, $reset, $isDemo);
    }

    public function getLimit(): ?int
    {
        return $this->limit;
    }

    public function getRemaining(): ?int
    {
        return $this->remaining;
    }

    public function getResetTimestamp(): ?int
    {
        return $this->resetTimestamp;
    }

    public function getResetDateTime(): ?DateTimeImmutable
    {
        if ($this->resetTimestamp === null) {
            return null;
        }
        return (new DateTimeImmutable('@' . $this->resetTimestamp))->setTimezone(new DateTimeZone('UTC'));
    }

    public function isDemo(): bool
    {
        return $this->isDemo;
    }

    public function toArray(): array
    {
        return [
            'limit' => $this->limit,
            'remaining' => $this->remaining,
            'reset' => $this->resetTimestamp,
            'is_demo' => $this->isDemo,
        ];
    }
}
