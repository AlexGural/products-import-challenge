<?php

declare(strict_types=1);

namespace App\Domain\Product\Model;

final readonly class ProductVariant
{
    public function __construct(
        public string $sku,
        public string $name,
        public string $flavorNotes,
        public string $tags,
        public bool $inStock,
        public string $size,
        public string $grind,
        public float $priceEur,
        public int $stock,
        public string $skuVariant,
        public ?string $description = null,
        public ?string $originCountry = null,
        public ?string $originRegion = null,
        public ?string $originFarm = null,
        public ?int $originAltitudeM = null,
        public ?string $originProcess = null,
        public ?string $roastLevel = null,
        public ?string $roastRoastedOn = null,
        public ?string $roastRoaster = null,
        public ?int $acidity = null,
        public ?int $body = null,
        public ?int $sweetness = null,
        public ?int $aroma = null,
        public ?int $bitterness = null,
    ) {
    }
}
