<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class ServicePrice
{
    private int $serviceId;
    private ?int $price;
    private ?int $priceGross;
    private ?string $currency;
    /** @var OptionPrice[] */
    private array $options;
    /** @var ShipmentPrice[] */
    private array $shipments;

    /**
     * @param OptionPrice[] $options
     * @param ShipmentPrice[] $shipments
     */
    private function __construct(
        int $serviceId,
        ?int $price,
        ?int $priceGross,
        ?string $currency,
        array $options,
        array $shipments
    ) {
        $this->serviceId = $serviceId;
        $this->price = $price;
        $this->priceGross = $priceGross;
        $this->currency = $currency;
        $this->options = $options;
        $this->shipments = $shipments;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (int) ($data['service_id'] ?? 0),
            self::nullableInt($data['price'] ?? null),
            self::nullableInt($data['price_gross'] ?? null),
            self::nullableString($data['currency'] ?? null),
            array_map([OptionPrice::class, 'fromArray'], array_values((array) ($data['options'] ?? []))),
            array_map([ShipmentPrice::class, 'fromArray'], array_values((array) ($data['shipments'] ?? [])))
        );
    }

    public function getServiceId(): int
    {
        return $this->serviceId;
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
     * @return OptionPrice[]
     */
    public function getOptions(): array
    {
        return $this->options;
    }

    /**
     * @return ShipmentPrice[]
     */
    public function getShipments(): array
    {
        return $this->shipments;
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
