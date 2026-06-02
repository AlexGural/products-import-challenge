<?php

declare(strict_types=1);

namespace App\Application\Product\Coffee\Dto;

final readonly class CoffeeTastingScoreDto
{
    public function __construct(
        public mixed $acidity = null,
        public mixed $body = null,
        public mixed $sweetness = null,
        public mixed $aroma = null,
        public mixed $bitterness = null,
    ) {
    }

    public function getAcidity(): ?int
    {
        if (null === $this->acidity) {
            return null;
        }

        return is_numeric($this->acidity) ? (int) $this->acidity : null;
    }

    public function getBody(): ?int
    {
        if (null === $this->body) {
            return null;
        }

        return is_numeric($this->body) ? (int) $this->body : null;
    }

    public function getSweetness(): ?int
    {
        if (null === $this->sweetness) {
            return null;
        }

        return is_numeric($this->sweetness) ? (int) $this->sweetness : null;
    }

    public function getAroma(): ?int
    {
        if (null === $this->aroma) {
            return null;
        }

        return is_numeric($this->aroma) ? (int) $this->aroma : null;
    }

    public function getBitterness(): ?int
    {
        if (null === $this->bitterness) {
            return null;
        }

        return is_numeric($this->bitterness) ? (int) $this->bitterness : null;
    }
}
