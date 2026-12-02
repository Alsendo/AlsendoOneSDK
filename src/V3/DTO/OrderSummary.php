<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class OrderSummary
{
    private int $id;
    private ?string $supplier;
    private int $serviceId;
    private ?string $serviceName;
    private ?string $waybillNumber;
    private ?string $pickupNumber;
    private ?string $trackingUrl;
    private string $status;
    private int $shipmentsCount;
    private ?string $content;
    private ?string $comment;
    private OrderAddress $receiver;
    private ?string $created;
    private ?string $delivered;
    private ?string $externalId;

    private function __construct(
        int $id,
        ?string $supplier,
        int $serviceId,
        ?string $serviceName,
        ?string $waybillNumber,
        ?string $pickupNumber,
        ?string $trackingUrl,
        string $status,
        int $shipmentsCount,
        ?string $content,
        ?string $comment,
        OrderAddress $receiver,
        ?string $created,
        ?string $delivered,
        ?string $externalId
    ) {
        $this->id = $id;
        $this->supplier = $supplier;
        $this->serviceId = $serviceId;
        $this->serviceName = $serviceName;
        $this->waybillNumber = $waybillNumber;
        $this->pickupNumber = $pickupNumber;
        $this->trackingUrl = $trackingUrl;
        $this->status = $status;
        $this->shipmentsCount = $shipmentsCount;
        $this->content = $content;
        $this->comment = $comment;
        $this->receiver = $receiver;
        $this->created = $created;
        $this->delivered = $delivered;
        $this->externalId = $externalId;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (int) ($data['id'] ?? 0),
            self::nullableString($data['supplier'] ?? null),
            (int) ($data['service_id'] ?? 0),
            self::nullableString($data['service_name'] ?? null),
            self::nullableString($data['waybill_number'] ?? null),
            self::nullableString($data['pickup_number'] ?? null),
            self::nullableString($data['tracking_url'] ?? null),
            (string) ($data['status'] ?? ''),
            (int) ($data['shipments_count'] ?? 0),
            self::nullableString($data['content'] ?? null),
            self::nullableString($data['comment'] ?? null),
            OrderAddress::fromArray($data['receiver'] ?? []),
            self::nullableString($data['created'] ?? null),
            self::nullableString($data['delivered'] ?? null),
            self::nullableString($data['external_id'] ?? null)
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getSupplier(): ?string
    {
        return $this->supplier;
    }

    public function getServiceId(): int
    {
        return $this->serviceId;
    }

    public function getServiceName(): ?string
    {
        return $this->serviceName;
    }

    public function getWaybillNumber(): ?string
    {
        return $this->waybillNumber;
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

    public function getShipmentsCount(): int
    {
        return $this->shipmentsCount;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getComment(): ?string
    {
        return $this->comment;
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

    public function getExternalId(): ?string
    {
        return $this->externalId;
    }

    /**
     * @param mixed $value
     */
    private static function nullableString($value): ?string
    {
        return $value === null ? null : (string) $value;
    }
}
