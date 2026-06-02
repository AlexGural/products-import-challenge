<?php

declare(strict_types=1);

namespace App\Application\Product\Coffee\Dto;

use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CoffeeRoastDto
{
    public function __construct(
        #[Assert\NotBlank]
        public mixed $level = '',
        #[SerializedName('roasted_on')]
        public mixed $roastedOn = null,
        public mixed $roaster = null,
    ) {
    }

    public function getLevel(): string
    {
        return (string) $this->level;
    }

    public function getRoastedOn(): ?string
    {
        if (null === $this->roastedOn) {
            return null;
        }

        return is_scalar($this->roastedOn) ? (string) $this->roastedOn : null;
    }

    public function getRoaster(): ?string
    {
        if (null === $this->roaster) {
            return null;
        }

        return is_scalar($this->roaster) ? (string) $this->roaster : null;
    }
}
