<?php

declare(strict_types=1);

namespace App\Application\Product\Coffee\Dto;

use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CoffeeVariantDto
{
    public function __construct(
        #[Assert\NotBlank]
        public mixed $size = '',
        #[Assert\NotBlank]
        public mixed $grind = '',
        #[Assert\NotBlank]
        #[SerializedName('sku_variant')]
        public mixed $skuVariant = '',
        #[SerializedName('price_eur')]
        #[Assert\GreaterThanOrEqual(0)]
        public mixed $priceEur = 0.0,
        #[Assert\GreaterThanOrEqual(0)]
        public mixed $stock = 0,
    ) {
    }

    public function getSize(): string
    {
        return (string) $this->size;
    }

    public function getGrind(): string
    {
        return (string) $this->grind;
    }

    public function getSkuVariant(): string
    {
        return (string) $this->skuVariant;
    }

    public function getPriceEur(): float
    {
        return (float) $this->priceEur;
    }

    public function getStock(): int
    {
        return (int) $this->stock;
    }
}
