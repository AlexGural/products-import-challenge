<?php

declare(strict_types=1);

namespace App\Application\Product\Coffee\Dto;

use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CoffeeFeedDto
{
    public function __construct(
        #[Assert\NotBlank]
        public mixed $sku = '',
        #[Assert\NotBlank]
        public mixed $name = '',
        /** @var list<CoffeeVariantDto> */
        #[Assert\Valid]
        #[Assert\Count(min: 1)]
        public mixed $variants = [],
        #[Assert\Valid]
        /** @var CoffeeOriginDto|null */
        public mixed $origin = null,
        #[Assert\Valid]
        /** @var CoffeeRoastDto|null */
        public mixed $roast = null,
        /** @var list<string> */
        #[SerializedName('flavor_notes')]
        public mixed $flavorNotes = [],
        /** @var list<string> */
        public mixed $tags = [],
        #[Assert\Valid]
        #[SerializedName('tasting_score')]
        /** @var CoffeeTastingScoreDto|null */
        public mixed $tastingScore = null,
        #[SerializedName('in_stock')]
        public mixed $inStock = false,
        public mixed $description = null,
    ) {
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getVariants(): array
    {
        return $this->variants;
    }

    public function getOrigin(): ?CoffeeOriginDto
    {
        return $this->origin;
    }

    public function getRoast(): ?CoffeeRoastDto
    {
        return $this->roast;
    }

    public function getFlavorNotes(): array
    {
        return $this->flavorNotes;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function getTastingScore(): ?CoffeeTastingScoreDto
    {
        return $this->tastingScore;
    }

    public function isInStock(): bool
    {
        $value = filter_var($this->inStock, FILTER_VALIDATE_BOOLEAN);

        return $value ?? false;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
}
