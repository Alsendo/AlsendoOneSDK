<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class PickupWindow
{
    private ?string $service;
    private ?string $timeFrom;
    private ?string $timeTo;

    private function __construct(?string $service, ?string $timeFrom, ?string $timeTo)
    {
        $this->service = $service;
        $this->timeFrom = $timeFrom;
        $this->timeTo = $timeTo;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            self::nullableString($data['service'] ?? null),
            self::nullableString($data['time_from'] ?? null),
            self::nullableString($data['time_to'] ?? null)
        );
    }

    public function getService(): ?string
    {
        return $this->service;
    }

    public function getTimeFrom(): ?string
    {
        return $this->timeFrom;
    }

    public function getTimeTo(): ?string
    {
        return $this->timeTo;
    }

    /**
     * @param mixed $value
     */
    private static function nullableString($value): ?string
    {
        return $value === null ? null : (string) $value;
    }
}
