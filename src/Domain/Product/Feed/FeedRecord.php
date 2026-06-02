<?php

declare(strict_types=1);

namespace App\Domain\Product\Feed;

final readonly class FeedRecord
{
    /**
     * @param array<string, mixed>|null $payload
     */
    private function __construct(
        private int $lineNumber,
        private ?array $payload,
        private ?string $parseError,
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function success(int $lineNumber, array $payload): self
    {
        return new self($lineNumber, $payload, null);
    }

    public static function parseFailure(int $lineNumber, string $reason): self
    {
        return new self($lineNumber, null, $reason);
    }

    public function lineNumber(): int
    {
        return $this->lineNumber;
    }

    public function parseError(): ?string
    {
        return $this->parseError;
    }

    public function hasParseError(): bool
    {
        return null !== $this->parseError;
    }

    /**
     * @return array<string, mixed>
     */
    public function getPayload(): array
    {
        return $this->payload;
    }
}
