<?php

declare(strict_types=1);

namespace App\Application\Product\Coffee\Dto;

use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CoffeeOriginDto
{
    public function __construct(
        #[Assert\NotBlank]
        public mixed $country = '',
        #[Assert\NotBlank]
        public mixed $region = '',
        public mixed $farm = null,
        #[SerializedName('altitude_m')]
        public mixed $altitudeM = null,
        public mixed $process = null,
    ) {
    }

    public function getCountry(): string
    {
        return (string) $this->country;
    }

    public function getRegion(): string
    {
        return (string) $this->region;
    }

    public function getFarm(): ?string
    {
        if (null === $this->farm) {
            return null;
        }

        return is_scalar($this->farm) ? (string) $this->farm : null;
    }

    public function getAltitudeM(): ?int
    {
        if (null === $this->altitudeM) {
            return null;
        }

        return is_numeric($this->altitudeM) ? (int) $this->altitudeM : null;
    }

    public function getProcess(): ?string
    {
        if (null === $this->process) {
            return null;
        }

        return is_scalar($this->process) ? (string) $this->process : null;
    }

}
