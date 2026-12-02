<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class OrderShipment
{
    private string $shipmentTypeCode;
    private ?float $weight;
    private ?float $weightBillable;
    private ?float $length;
    private ?float $width;
    private ?float $height;
    private ?string $content;
    private ?string $comment;
    private ?string $waybillNumber;
    private bool $isNstd;
    private ?int $price;
    private ?int $priceVat;
    private ?int $priceGross;
    private string $currency;

    private function __construct(
        string $shipmentTypeCode,
        ?float $weight,
        ?float $weightBillable,
        ?float $length,
        ?float $width,
        ?float $height,
        ?string $content,
        ?string $comment,
        ?string $waybillNumber,
        bool $isNstd,
        ?int $price,
        ?int $priceVat,
        ?int $priceGross,
        string $currency
    ) {
        $this->shipmentTypeCode = $shipmentTypeCode;
        $this->weight = $weight;
        $this->weightBillable = $weightBillable;
        $this->length = $length;
        $this->width = $width;
        $this->height = $height;
        $this->content = $content;
        $this->comment = $comment;
        $this->waybillNumber = $waybillNumber;
        $this->isNstd = $isNstd;
        $this->price = $price;
        $this->priceVat = $priceVat;
        $this->priceGross = $priceGross;
        $this->currency = $currency;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['shipment_type_code'] ?? ''),
            self::nullableFloat($data['weight'] ?? null),
            self::nullableFloat($data['weight_billable'] ?? null),
            self::nullableFloat($data['length'] ?? null),
            self::nullableFloat($data['width'] ?? null),
            self::nullableFloat($data['height'] ?? null),
            self::nullableString($data['content'] ?? null),
            self::nullableString($data['comment'] ?? null),
            self::nullableString($data['waybill_number'] ?? null),
            (bool) ($data['is_nstd'] ?? false),
            self::nullableInt($data['price'] ?? null),
            self::nullableInt($data['price_vat'] ?? null),
            self::nullableInt($data['price_gross'] ?? null),
            (string) ($data['currency'] ?? '')
        );
    }

    public function getShipmentTypeCode(): string
    {
        return $this->shipmentTypeCode;
    }

    public function getWeight(): ?float
    {
        return $this->weight;
    }

    public function getWeightBillable(): ?float
    {
        return $this->weightBillable;
    }

    public function getLength(): ?float
    {
        return $this->length;
    }

    public function getWidth(): ?float
    {
        return $this->width;
    }

    public function getHeight(): ?float
    {
        return $this->height;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function getWaybillNumber(): ?string
    {
        return $this->waybillNumber;
    }

    public function isNstd(): bool
    {
        return $this->isNstd;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function getPriceVat(): ?int
    {
        return $this->priceVat;
    }

    public function getPriceGross(): ?int
    {
        return $this->priceGross;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    /**
     * @param mixed $value
     */
    private static function nullableFloat($value): ?float
    {
        return $value === null ? null : (float) $value;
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
