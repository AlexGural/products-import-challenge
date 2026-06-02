<?php

declare(strict_types=1);

namespace App\Domain\Product\Feed;

use App\Domain\Product\Model\ProductVariant;

interface FeedTransformerInterface
{
    /**
     * @param array<string, mixed> $payload
     */
    public function supports(array $payload): bool;

    /**
     * @param array<string, mixed> $payload
     *
     * @return list<ProductVariant>
     */
    public function transform(array $payload): array;
}
