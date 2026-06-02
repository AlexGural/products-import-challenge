<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Mapper;

use App\Domain\Product\Model\ProductVariant;

final class ProductPersistenceMapper
{
    /** @var list<string> */
    private const array COLUMN_NAMES = [
        'sku_variant',
        'sku',
        'name',
        'description',
        'origin_country',
        'origin_region',
        'origin_farm',
        'origin_altitude_m',
        'origin_process',
        'roast_level',
        'roast_roasted_on',
        'roast_roaster',
        'flavor_notes',
        'tags',
        'acidity',
        'body',
        'sweetness',
        'aroma',
        'bitterness',
        'in_stock',
        'size',
        'grind',
        'price_eur',
        'stock',
        'created_at',
        'updated_at',
    ];

    /** @var list<string> */
    private const array UPSERT_UPDATE_COLUMNS = [
        'name',
        'description',
        'origin_country',
        'origin_region',
        'origin_farm',
        'origin_altitude_m',
        'origin_process',
        'roast_level',
        'roast_roasted_on',
        'roast_roaster',
        'flavor_notes',
        'tags',
        'acidity',
        'body',
        'sweetness',
        'aroma',
        'bitterness',
        'in_stock',
        'size',
        'grind',
        'price_eur',
        'stock',
        'updated_at',
    ];

    /**
     * @return list<string>
     */
    public function getColumnNames(): array
    {
        return self::COLUMN_NAMES;
    }

    /**
     * @return list<string>
     */
    public function getUpsertUpdateColumnNames(): array
    {
        return self::UPSERT_UPDATE_COLUMNS;
    }

    /**
     * @return array<string, mixed>
     */
    public function toInsertRow(ProductVariant $variant, \DateTimeImmutable $timestamp): array
    {
        return [
            'sku_variant' => $variant->skuVariant,
            'sku' => $variant->sku,
            'name' => $variant->name,
            'description' => $variant->description,
            'origin_country' => $variant->originCountry,
            'origin_region' => $variant->originRegion,
            'origin_farm' => $variant->originFarm,
            'origin_altitude_m' => $variant->originAltitudeM,
            'origin_process' => $variant->originProcess,
            'roast_level' => $variant->roastLevel,
            'roast_roasted_on' => $variant->roastRoastedOn,
            'roast_roaster' => $variant->roastRoaster,
            'flavor_notes' => $variant->flavorNotes,
            'tags' => $variant->tags,
            'acidity' => $variant->acidity,
            'body' => $variant->body,
            'sweetness' => $variant->sweetness,
            'aroma' => $variant->aroma,
            'bitterness' => $variant->bitterness,
            'in_stock' => $variant->inStock ? 1 : 0,
            'size' => $variant->size,
            'grind' => $variant->grind,
            'price_eur' => $variant->priceEur,
            'stock' => $variant->stock,
            'created_at' => \DateTime::createFromImmutable($timestamp),
            'updated_at' => \DateTime::createFromImmutable($timestamp),
        ];
    }

    public function columnType(string $column): string
    {
        return match ($column) {
            'origin_altitude_m', 'acidity', 'body', 'sweetness', 'aroma', 'bitterness', 'in_stock', 'stock' => 'integer',
            'price_eur' => 'float',
            'created_at', 'updated_at' => 'datetime',
            default => 'string',
        };
    }
}
