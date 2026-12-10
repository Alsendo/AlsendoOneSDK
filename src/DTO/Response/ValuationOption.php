<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\DTO\Response;

class ValuationOption
{
    private int $optionId;
    private string $name;
    private int $price;
    private int $priceGross;
    private ?string $currency;

    private function __construct(
        int $optionId,
        string $name,
        int $price,
        int $priceGross,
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
            (string) ($data['name'] ?? ''),
            (int) ($data['price'] ?? 0),
            (int) ($data['price_gross'] ?? 0),
            isset($data['currency']) ? (string) $data['currency'] : null
        );
    }

    public function getOptionId(): int
    {
        return $this->optionId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Net price in minor units of {@see getCurrency()} (hundredths, e.g. 1650 = 16.50).
     */
    public function getPrice(): int
    {
        return $this->price;
    }

    /**
     * Gross price in minor units of {@see getCurrency()} (hundredths).
     */
    public function getPriceGross(): int
    {
        return $this->priceGross;
    }

    /**
     * Currency of the prices (ISO 4217, e.g. "PLN" or "RON") — the currency
     * of the account's market. Null when the API response carries none.
     */
    public function getCurrency(): ?string
    {
        return $this->currency;
    }
}
