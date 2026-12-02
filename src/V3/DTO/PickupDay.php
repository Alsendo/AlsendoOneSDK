<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class PickupDay
{
    private string $date;
    /** @var PickupWindow[] */
    private array $services;

    /**
     * @param PickupWindow[] $services
     */
    private function __construct(string $date, array $services)
    {
        $this->date = $date;
        $this->services = $services;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['date'] ?? ''),
            array_map([PickupWindow::class, 'fromArray'], array_values((array) ($data['services'] ?? [])))
        );
    }

    public function getDate(): string
    {
        return $this->date;
    }

    /**
     * @return PickupWindow[]
     */
    public function getServices(): array
    {
        return $this->services;
    }
}
