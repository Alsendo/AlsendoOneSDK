<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class Service
{
    private int $serviceId;
    private string $name;
    private ?string $deliveryTime;
    private string $supplier;
    private bool $domestic;
    private int $pickupCourier;
    private bool $doorToDoor;
    private bool $doorToPoint;
    private bool $pointToPoint;
    private bool $pointToDoor;

    private function __construct(
        int $serviceId,
        string $name,
        ?string $deliveryTime,
        string $supplier,
        bool $domestic,
        int $pickupCourier,
        bool $doorToDoor,
        bool $doorToPoint,
        bool $pointToPoint,
        bool $pointToDoor
    ) {
        $this->serviceId = $serviceId;
        $this->name = $name;
        $this->deliveryTime = $deliveryTime;
        $this->supplier = $supplier;
        $this->domestic = $domestic;
        $this->pickupCourier = $pickupCourier;
        $this->doorToDoor = $doorToDoor;
        $this->doorToPoint = $doorToPoint;
        $this->pointToPoint = $pointToPoint;
        $this->pointToDoor = $pointToDoor;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (int) ($data['service_id'] ?? 0),
            (string) ($data['name'] ?? ''),
            self::nullableString($data['delivery_time'] ?? null),
            (string) ($data['supplier'] ?? ''),
            (bool) ($data['domestic'] ?? false),
            (int) ($data['pickup_courier'] ?? 0),
            (bool) ($data['door_to_door'] ?? false),
            (bool) ($data['door_to_point'] ?? false),
            (bool) ($data['point_to_point'] ?? false),
            (bool) ($data['point_to_door'] ?? false)
        );
    }

    public function getServiceId(): int
    {
        return $this->serviceId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDeliveryTime(): ?string
    {
        return $this->deliveryTime;
    }

    public function getSupplier(): string
    {
        return $this->supplier;
    }

    public function isDomestic(): bool
    {
        return $this->domestic;
    }

    public function getPickupCourier(): int
    {
        return $this->pickupCourier;
    }

    public function isDoorToDoor(): bool
    {
        return $this->doorToDoor;
    }

    public function isDoorToPoint(): bool
    {
        return $this->doorToPoint;
    }

    public function isPointToPoint(): bool
    {
        return $this->pointToPoint;
    }

    public function isPointToDoor(): bool
    {
        return $this->pointToDoor;
    }

    /**
     * @param mixed $value
     */
    private static function nullableString($value): ?string
    {
        return $value === null ? null : (string) $value;
    }
}
