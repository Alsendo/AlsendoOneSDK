<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class Order
{
    private int $id;
    private string $supplier;
    private int $serviceId;
    private string $serviceName;
    private ?string $waybillNumber;
    private ?OrderPickup $pickup;
    private ?string $pickupNumber;
    private ?string $trackingUrl;
    private string $status;
    /** @var OrderShipment[] */
    private array $shipments;
    private ?string $content;
    private ?string $comment;
    private OrderAddress $sender;
    private OrderAddress $receiver;
    private ?string $created;
    private ?string $delivered;
    private ?int $price;
    private ?int $priceVat;
    private ?int $priceGross;
    private string $currency;
    private ?OrderCod $cod;
    private ?int $declaredValue;
    private ?string $externalId;

    /**
     * @param OrderShipment[] $shipments
     */
    private function __construct(
        int $id,
        string $supplier,
        int $serviceId,
        string $serviceName,
        ?string $waybillNumber,
        ?OrderPickup $pickup,
        ?string $pickupNumber,
        ?string $trackingUrl,
        string $status,
        array $shipments,
        ?string $content,
        ?string $comment,
        OrderAddress $sender,
        OrderAddress $receiver,
        ?string $created,
        ?string $delivered,
        ?int $price,
        ?int $priceVat,
        ?int $priceGross,
        string $currency,
        ?OrderCod $cod,
        ?int $declaredValue,
        ?string $externalId
    ) {
        $this->id = $id;
        $this->supplier = $supplier;
        $this->serviceId = $serviceId;
        $this->serviceName = $serviceName;
        $this->waybillNumber = $waybillNumber;
        $this->pickup = $pickup;
        $this->pickupNumber = $pickupNumber;
        $this->trackingUrl = $trackingUrl;
        $this->status = $status;
        $this->shipments = $shipments;
        $this->content = $content;
        $this->comment = $comment;
        $this->sender = $sender;
        $this->receiver = $receiver;
        $this->created = $created;
        $this->delivered = $delivered;
        $this->price = $price;
        $this->priceVat = $priceVat;
        $this->priceGross = $priceGross;
        $this->currency = $currency;
        $this->cod = $cod;
        $this->declaredValue = $declaredValue;
        $this->externalId = $externalId;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (int) ($data['id'] ?? 0),
            (string) ($data['supplier'] ?? ''),
            (int) ($data['service_id'] ?? 0),
            (string) ($data['service_name'] ?? ''),
            self::nullableString($data['waybill_number'] ?? null),
            isset($data['pickup']) ? OrderPickup::fromArray($data['pickup']) : null,
            self::nullableString($data['pickup_number'] ?? null),
            self::nullableString($data['tracking_url'] ?? null),
            (string) ($data['status'] ?? ''),
            array_map([OrderShipment::class, 'fromArray'], array_values((array) ($data['shipments'] ?? []))),
            self::nullableString($data['content'] ?? null),
            self::nullableString($data['comment'] ?? null),
            OrderAddress::fromArray($data['sender'] ?? []),
            OrderAddress::fromArray($data['receiver'] ?? []),
            self::nullableString($data['created'] ?? null),
            self::nullableString($data['delivered'] ?? null),
            self::nullableInt($data['price'] ?? null),
            self::nullableInt($data['price_vat'] ?? null),
            self::nullableInt($data['price_gross'] ?? null),
            (string) ($data['currency'] ?? ''),
            isset($data['cod']) ? OrderCod::fromArray($data['cod']) : null,
            self::nullableInt($data['declared_value'] ?? null),
            self::nullableString($data['external_id'] ?? null)
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getSupplier(): string
    {
        return $this->supplier;
    }

    public function getServiceId(): int
    {
        return $this->serviceId;
    }

    public function getServiceName(): string
    {
        return $this->serviceName;
    }

    public function getWaybillNumber(): ?string
    {
        return $this->waybillNumber;
    }

    public function getPickup(): ?OrderPickup
    {
        return $this->pickup;
    }

    public function getPickupNumber(): ?string
    {
        return $this->pickupNumber;
    }

    public function getTrackingUrl(): ?string
    {
        return $this->trackingUrl;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * @return OrderShipment[]
     */
    public function getShipments(): array
    {
        return $this->shipments;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function getSender(): OrderAddress
    {
        return $this->sender;
    }

    public function getReceiver(): OrderAddress
    {
        return $this->receiver;
    }

    public function getCreated(): ?string
    {
        return $this->created;
    }

    public function getDelivered(): ?string
    {
        return $this->delivered;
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

    public function getCod(): ?OrderCod
    {
        return $this->cod;
    }

    public function getDeclaredValue(): ?int
    {
        return $this->declaredValue;
    }

    public function getExternalId(): ?string
    {
        return $this->externalId;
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
