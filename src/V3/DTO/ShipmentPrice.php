<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class ShipmentPrice
{
    private ?int $price;
    private ?int $priceGross;
    private ?string $currency;

    private function __construct(?int $price, ?int $priceGross, ?string $currency)
    {
        $this->price = $price;
        $this->priceGross = $priceGross;
        $this->currency = $currency;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            self::nullableInt($data['price'] ?? null),
            self::nullableInt($data['price_gross'] ?? null),
            self::nullableString($data['currency'] ?? null)
        );
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function getPriceGross(): ?int
    {
        return $this->priceGross;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    /**
     * @param mixed $value
     */
    private static function nullableInt($value): ?int
    {
        return $value === null ? null : (int) $value;
    }

    /**
     * @param mixed $value
     */
    private static function nullableString($value): ?string
    {
        return $value === null ? null : (string) $value;
    }
}
