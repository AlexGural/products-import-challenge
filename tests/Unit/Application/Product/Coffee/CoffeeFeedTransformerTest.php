<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Product\Coffee;

use App\Application\Product\Coffee\CoffeeFeedTransformer;
use App\Application\Product\Coffee\Exception\FeedValidationException;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class CoffeeFeedTransformerTest extends KernelTestCase
{
    private CoffeeFeedTransformer $transformer;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = static::getContainer();

        $this->transformer = new CoffeeFeedTransformer(
            $container->get(SerializerInterface::class),
            $container->get(ValidatorInterface::class),
        );
    }

    public function testSupportsPayload(): void
    {
        self::assertTrue($this->transformer->supports([
            'sku' => 'BEAN-0455',
            'name' => 'Python Pour-Over',
            'variants' => [['size' => '250g']],
        ]));

        self::assertFalse($this->transformer->supports([
            'sku' => 'BEAN-0455',
            'name' => 'Flat only',
        ]));
    }

    public function testTransformIntoProductVariants(): void
    {
        $payload = [
            'sku' => 'BEAN-0455',
            'name' => 'Python Pour-Over',
            'origin' => ['country' => 'Peru', 'region' => 'Cajamarca'],
            'roast' => ['level' => 'medium-dark'],
            'flavor_notes' => ['earthy', 'dark chocolate'],
            'tags' => ['battle-tested', 'filter-friendly'],
            'in_stock' => true,
            'variants' => [
                [
                    'size' => '250g',
                    'grind' => 'turkish',
                    'price_eur' => 15.56,
                    'stock' => 191,
                    'sku_variant' => 'BEAN-0455-250g-TUR',
                ],
                [
                    'size' => '500g',
                    'grind' => 'filter',
                    'price_eur' => 25.71,
                    'stock' => 165,
                    'sku_variant' => 'BEAN-0455-500g-FIL',
                ],
            ],
        ];

        $variants = $this->transformer->transform($payload);

        self::assertCount(2, $variants);
        self::assertSame('BEAN-0455', $variants[0]->sku);
        self::assertSame('Python Pour-Over', $variants[0]->name);
        self::assertSame('Peru', $variants[0]->originCountry);
        self::assertSame('Cajamarca', $variants[0]->originRegion);
        self::assertSame('medium-dark', $variants[0]->roastLevel);
        self::assertSame('earthy, dark chocolate', $variants[0]->flavorNotes);
        self::assertSame('battle-tested, filter-friendly', $variants[0]->tags);
        self::assertTrue($variants[0]->inStock);
        self::assertSame('250g', $variants[0]->size);
        self::assertSame('turkish', $variants[0]->grind);
        self::assertSame(15.56, $variants[0]->priceEur);
        self::assertSame(191, $variants[0]->stock);
        self::assertSame('BEAN-0455-250g-TUR', $variants[0]->skuVariant);
        self::assertSame('500g', $variants[1]->size);
        self::assertSame('BEAN-0455-500g-FIL', $variants[1]->skuVariant);
    }

    public function testTransformAllowsMissingOriginAndRoast(): void
    {
        $payload = [
            'sku' => 'BEAN-0001',
            'name' => 'Minimal Coffee',
            'in_stock' => true,
            'variants' => [
                [
                    'size' => '250g',
                    'grind' => 'filter',
                    'price_eur' => 10.0,
                    'stock' => 5,
                    'sku_variant' => 'BEAN-0001-250g-FIL',
                ],
            ],
        ];

        $variants = $this->transformer->transform($payload);

        self::assertCount(1, $variants);
        self::assertNull($variants[0]->originCountry);
        self::assertNull($variants[0]->roastLevel);
    }

    public function testTransformThrowsWhenVariantIsNotObject(): void
    {
        $payload = [
            'sku' => 'BEAN-0001',
            'name' => 'Broken Coffee',
            'in_stock' => true,
            'variants' => ['not-an-object'],
        ];

        $this->expectException(FeedValidationException::class);

        $this->transformer->transform($payload);
    }
}
