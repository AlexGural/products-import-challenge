<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'products')]
class ProductEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(name: 'created_at', type: 'datetime_immutable')]
    public ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'updated_at', type: 'datetime_immutable')]
    public ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: 'sku_variant', length: 64, unique: true)]
    public string $skuVariant = '' {
        get => $this->skuVariant;
        set(string $value) => $this->skuVariant = $value;
    }

    #[ORM\Column(length: 64)]
    public string $sku = '' {
        get => $this->sku;
        set(string $value) => $this->sku = $value;
    }

    #[ORM\Column(length: 255)]
    public string $name = '' {
        get => $this->name;
        set(string $value) => $this->name = $value;
    }

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $description = null {
        get => $this->description;
        set(?string $value) => $this->description = $value;
    }

    #[ORM\Column(name: 'origin_country', length: 128, nullable: true)]
    public ?string $originCountry = null {
        get => $this->originCountry;
        set(?string $value) => $this->originCountry = $value;
    }

    #[ORM\Column(name: 'origin_region', length: 128, nullable: true)]
    public ?string $originRegion = null {
        get => $this->originRegion;
        set(?string $value) => $this->originRegion = $value;
    }

    #[ORM\Column(name: 'origin_farm', length: 255, nullable: true)]
    public ?string $originFarm = null {
        get => $this->originFarm;
        set(?string $value) => $this->originFarm = $value;
    }

    #[ORM\Column(name: 'origin_altitude_m', nullable: true)]
    public ?int $originAltitudeM = null {
        get => $this->originAltitudeM;
        set(?int $value) => $this->originAltitudeM = $value;
    }

    #[ORM\Column(name: 'origin_process', length: 64, nullable: true)]
    public ?string $originProcess = null {
        get => $this->originProcess;
        set(?string $value) => $this->originProcess = $value;
    }

    #[ORM\Column(name: 'roast_level', length: 64, nullable: true)]
    public ?string $roastLevel = null {
        get => $this->roastLevel;
        set(?string $value) => $this->roastLevel = $value;
    }

    #[ORM\Column(name: 'roast_roasted_on', length: 32, nullable: true)]
    public ?string $roastRoastedOn = null {
        get => $this->roastRoastedOn;
        set(?string $value) => $this->roastRoastedOn = $value;
    }

    #[ORM\Column(name: 'roast_roaster', length: 128, nullable: true)]
    public ?string $roastRoaster = null {
        get => $this->roastRoaster;
        set(?string $value) => $this->roastRoaster = $value;
    }

    #[ORM\Column(name: 'flavor_notes', type: 'text', nullable: true)]
    public ?string $flavorNotes = null {
        get => $this->flavorNotes;
        set(?string $value) => $this->flavorNotes = $value;
    }

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $tags = null {
        get => $this->tags;
        set(?string $value) => $this->tags = $value;
    }

    #[ORM\Column(nullable: true)]
    public ?int $acidity = null {
        get => $this->acidity;
        set(?int $value) => $this->acidity = $value;
    }

    #[ORM\Column(nullable: true)]
    public ?int $body = null {
        get => $this->body;
        set(?int $value) => $this->body = $value;
    }

    #[ORM\Column(nullable: true)]
    public ?int $sweetness = null {
        get => $this->sweetness;
        set(?int $value) => $this->sweetness = $value;
    }

    #[ORM\Column(nullable: true)]
    public ?int $aroma = null {
        get => $this->aroma;
        set(?int $value) => $this->aroma = $value;
    }

    #[ORM\Column(nullable: true)]
    public ?int $bitterness = null {
        get => $this->bitterness;
        set(?int $value) => $this->bitterness = $value;
    }

    #[ORM\Column(name: 'in_stock')]
    public bool $inStock = false {
        get => $this->inStock;
        set(bool $value) => $this->inStock = $value;
    }

    #[ORM\Column(length: 32, nullable: true)]
    public ?string $size = null {
        get => $this->size;
        set(?string $value) => $this->size = $value;
    }

    #[ORM\Column(length: 64, nullable: true)]
    public ?string $grind = null {
        get => $this->grind;
        set(?string $value) => $this->grind = $value;
    }

    #[ORM\Column(name: 'price_eur')]
    public float $priceEur = 0.0 {
        get => $this->priceEur;
        set(float $value) => $this->priceEur = $value;
    }

    #[ORM\Column]
    public int $stock = 0 {
        get => $this->stock;
        set(int $value) => $this->stock = $value;
    }
}
