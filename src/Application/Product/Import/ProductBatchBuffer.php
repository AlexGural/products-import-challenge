<?php

declare(strict_types=1);

namespace App\Application\Product\Import;

use App\Domain\Product\Model\ProductVariant;

final class ProductBatchBuffer
{
    /** @var list<ProductVariant> */
    private array $variants = [];

    private int $parentProductCount = 0;

    /**
     * @param list<ProductVariant> $variants
     */
    public function addVariants(array $variants): void
    {
        foreach ($variants as $variant) {
            $this->variants[] = $variant;
        }

        ++$this->parentProductCount;
    }

    public function isFull(int $maxParentProducts): bool
    {
        return $this->parentProductCount >= $maxParentProducts;
    }

    public function isEmpty(): bool
    {
        return [] === $this->variants;
    }

    public function variantCount(): int
    {
        return count($this->variants);
    }

    /**
     * @return list<ProductVariant>
     */
    public function getVariants(): array
    {
        return $this->variants;
    }

    public function clear(): void
    {
        $this->variants = [];
        $this->parentProductCount = 0;
    }
}
