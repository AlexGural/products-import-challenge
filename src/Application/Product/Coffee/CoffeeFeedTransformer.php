<?php

declare(strict_types=1);

namespace App\Application\Product\Coffee;

use App\Application\Product\Coffee\Dto\CoffeeFeedDto;
use App\Application\Product\Coffee\Dto\CoffeeTastingScoreDto;
use App\Application\Product\Coffee\Exception\FeedValidationException;
use App\Domain\Product\Feed\FeedTransformerInterface;
use App\Domain\Product\Model\ProductVariant;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final readonly class CoffeeFeedTransformer implements FeedTransformerInterface
{
    public function __construct(
        private SerializerInterface $serializer,
        private ValidatorInterface $validator,
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     */
    #[\Override]
    public function supports(array $payload): bool
    {
        if (!isset($payload['sku'], $payload['name'], $payload['variants'])) {
            return false;
        }

        return is_array($payload['variants']) && [] !== $payload['variants'];
    }

    /**
     * @param array<string, mixed> $payload
     *
     * @return list<ProductVariant>
     */
    #[\Override]
    public function transform(array $payload): array
    {
        $dto = $this->serializer->denormalize($payload, CoffeeFeedDto::class);

        $violations = $this->validator->validate($dto);
        if ($violations->count() > 0) {
            throw new FeedValidationException((string) $violations);
        }

        return $this->mapToVariants($dto);
    }

    /**
     * @return list<ProductVariant>
     */
    private function mapToVariants(CoffeeFeedDto $dto): array
    {
        $origin = $dto->getOrigin();
        $roast = $dto->getRoast();
        $tasting = $dto->getTastingScore() ?? new CoffeeTastingScoreDto();
        $flavorNotes = implode(', ', $dto->getFlavorNotes());
        $tags = implode(', ', $dto->getTags());

        $variants = [];
        foreach ($dto->getVariants() as $variantDto) {

            $variants[] = new ProductVariant(
                sku: $dto->getSku(),
                name: $dto->getName(),
                flavorNotes: $flavorNotes,
                tags: $tags,
                inStock: $dto->isInStock(),
                size: $variantDto->getSize(),
                grind: $variantDto->getGrind(),
                priceEur: $variantDto->getPriceEur(),
                stock: $variantDto->getStock(),
                skuVariant: $variantDto->getSkuVariant(),
                description: $dto->getDescription(),
                originCountry: $origin?->getCountry(),
                originRegion: $origin?->getRegion(),
                originFarm: $origin?->getFarm(),
                originAltitudeM: $origin?->getAltitudeM(),
                originProcess: $origin?->getProcess(),
                roastLevel: $roast?->getLevel(),
                roastRoastedOn: $roast?->getRoastedOn(),
                roastRoaster: $roast?->getRoaster(),
                acidity: $tasting->getAcidity(),
                body: $tasting->getBody(),
                sweetness: $tasting->getSweetness(),
                aroma: $tasting->getAroma(),
                bitterness: $tasting->getBitterness(),
            );
        }

        return $variants;
    }
}
