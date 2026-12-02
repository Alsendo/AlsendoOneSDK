<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class OrderPickup
{
    private ?string $type;
    private ?string $date;
    private ?string $timeFrom;
    private ?string $timeTo;
    private ?string $addressId;

    private function __construct(
        ?string $type,
        ?string $date,
        ?string $timeFrom,
        ?string $timeTo,
        ?string $addressId
    ) {
        $this->type = $type;
        $this->date = $date;
        $this->timeFrom = $timeFrom;
        $this->timeTo = $timeTo;
        $this->addressId = $addressId;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            self::nullableString($data['type'] ?? null),
            self::nullableString($data['date'] ?? null),
            self::nullableString($data['time_from'] ?? null),
            self::nullableString($data['time_to'] ?? null),
            self::nullableString($data['address_id'] ?? null)
        );
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getDate(): ?string
    {
        return $this->date;
    }

    public function getTimeFrom(): ?string
    {
        return $this->timeFrom;
    }

    public function getTimeTo(): ?string
    {
        return $this->timeTo;
    }

    public function getAddressId(): ?string
    {
        return $this->addressId;
    }

    /**
     * @param mixed $value
     */
    private static function nullableString($value): ?string
    {
        return $value === null ? null : (string) $value;
    }
}
