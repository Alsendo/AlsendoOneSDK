<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class PickupHours
{
    private string $postalCode;
    /** @var PickupDay[] */
    private array $hours;

    /**
     * @param PickupDay[] $hours
     */
    private function __construct(string $postalCode, array $hours)
    {
        $this->postalCode = $postalCode;
        $this->hours = $hours;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['postal_code'] ?? ''),
            array_map([PickupDay::class, 'fromArray'], array_values((array) ($data['hours'] ?? [])))
        );
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    /**
     * @return PickupDay[]
     */
    public function getHours(): array
    {
        return $this->hours;
    }
}
