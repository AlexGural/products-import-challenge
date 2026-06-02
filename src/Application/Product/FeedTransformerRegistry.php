<?php

declare(strict_types=1);

namespace App\Application\Product;

use App\Domain\Product\Feed\FeedTransformerInterface;

final readonly class FeedTransformerRegistry
{
    /**
     * @param iterable<FeedTransformerInterface> $transformers
     */
    public function __construct(
        private iterable $transformers,
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function resolve(array $payload): ?FeedTransformerInterface
    {
        foreach ($this->transformers as $transformer) {
            if ($transformer->supports($payload)) {
                return $transformer;
            }
        }

        return null;
    }
}
