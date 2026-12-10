<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\DTO\Response;

class StreetPostalCode
{
    private string $postalCode;
    private string $houseNumbers;
    private string $area;

    private function __construct(string $postalCode, string $houseNumbers, string $area)
    {
        $this->postalCode = $postalCode;
        $this->houseNumbers = $houseNumbers;
        $this->area = $area;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['postal_code'] ?? ''),
            (string) ($data['house_numbers'] ?? ''),
            (string) ($data['area'] ?? '')
        );
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    /**
     * House number ranges the code covers, as the source spells them
     * (e.g. "29-37", "3-T; 2-T"); empty when the code covers the whole street.
     */
    public function getHouseNumbers(): string
    {
        return $this->houseNumbers;
    }

    public function getArea(): string
    {
        return $this->area;
    }
}
