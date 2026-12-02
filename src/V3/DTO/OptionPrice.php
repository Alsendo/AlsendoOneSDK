<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class OptionPrice
{
    private int $optionId;
    private ?string $name;
    private ?int $price;
    private ?int $priceGross;
    private ?string $currency;

    private function __construct(
        int $optionId,
        ?string $name,
        ?int $price,
        ?int $priceGross,
        ?string $currency
    ) {
        $this->optionId = $optionId;
        $this->name = $name;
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
            (int) ($data['option_id'] ?? 0),
            self::nullableString($data['name'] ?? null),
            self::nullableInt($data['price'] ?? null),
            self::nullableInt($data['price_gross'] ?? null),
            self::nullableString($data['currency'] ?? null)
        );
    }

    public function getOptionId(): int
    {
        return $this->optionId;
    }

    public function getName(): ?string
    {
        return $this->name;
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
