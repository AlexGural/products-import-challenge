<?php

declare(strict_types=1);

namespace App\Domain\Product\Repository;

use App\Domain\Product\Model\ProductVariant;

interface ProductRepositoryInterface
{
    /**
     * @param list<ProductVariant> $variants
     */
    public function saveBatch(array $variants): void;
}
