<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\DTO\Response;

use AlsendoOne\SDK\Type\Service;

class ValuationPrice
{
    private int $serviceId;
    private ?Service $service;
    private int $price;
    private int $priceGross;
    private ?string $currency;
    /** @var ValuationOption[] */
    private array $options;
    /** @var ValuationShipment[] */
    private array $shipments;

    /**
     * @param ValuationOption[] $options
     * @param ValuationShipment[] $shipments
     */
    private function __construct(
        int $serviceId,
        ?Service $service,
        int $price,
        int $priceGross,
        array $options,
        array $shipments,
        ?string $currency
    ) {
        $this->serviceId = $serviceId;
        $this->service = $service;
        $this->price = $price;
        $this->priceGross = $priceGross;
        $this->options = $options;
        $this->shipments = $shipments;
        $this->currency = $currency;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(int $serviceId, array $data): self
    {
        $options = [];
        if (isset($data['options']) && is_array($data['options'])) {
            foreach ($data['options'] as $option) {
                $options[] = ValuationOption::fromArray($option);
            }
        }

        $shipments = [];
        if (isset($data['shipments']) && is_array($data['shipments'])) {
            foreach ($data['shipments'] as $shipment) {
                $shipments[] = ValuationShipment::fromArray($shipment);
            }
        }

        return new self(
            $serviceId,
            Service::tryFrom($serviceId),
            (int) ($data['price'] ?? 0),
            (int) ($data['price_gross'] ?? 0),
            $options,
            $shipments,
            isset($data['currency']) ? (string) $data['currency'] : null
        );
    }

    /**
     * Raw service id as returned by the API.
     */
    public function getServiceId(): int
    {
        return $this->serviceId;
    }

    /**
     * Typed service enum, or null when the API returns a service id
     * not (yet) known to {@see Service}.
     */
    public function getService(): ?Service
    {
        return $this->service;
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
     * @return ValuationOption[]
     */
    public function getOptions(): array
    {
        return $this->options;
    }

    /**
     * @return ValuationShipment[]
     */
    public function getShipments(): array
    {
        return $this->shipments;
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
