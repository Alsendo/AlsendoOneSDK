<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class PointAddress
{
    private ?string $line1;
    private ?string $line2;
    private ?string $street;
    private ?string $houseNumber;
    private ?string $flatNumber;
    private ?string $postalCode;
    private ?string $city;
    private ?string $stateCode;
    private ?string $countryCode;
    private ?float $longitude;
    private ?float $latitude;

    private function __construct(
        ?string $line1,
        ?string $line2,
        ?string $street,
        ?string $houseNumber,
        ?string $flatNumber,
        ?string $postalCode,
        ?string $city,
        ?string $stateCode,
        ?string $countryCode,
        ?float $longitude,
        ?float $latitude
    ) {
        $this->line1 = $line1;
        $this->line2 = $line2;
        $this->street = $street;
        $this->houseNumber = $houseNumber;
        $this->flatNumber = $flatNumber;
        $this->postalCode = $postalCode;
        $this->city = $city;
        $this->stateCode = $stateCode;
        $this->countryCode = $countryCode;
        $this->longitude = $longitude;
        $this->latitude = $latitude;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            self::nullableString($data['line1'] ?? null),
            self::nullableString($data['line2'] ?? null),
            self::nullableString($data['street'] ?? null),
            self::nullableString($data['house_number'] ?? null),
            self::nullableString($data['flat_number'] ?? null),
            self::nullableString($data['postal_code'] ?? null),
            self::nullableString($data['city'] ?? null),
            self::nullableString($data['state_code'] ?? null),
            self::nullableString($data['country_code'] ?? null),
            self::nullableFloat($data['longitude'] ?? null),
            self::nullableFloat($data['latitude'] ?? null)
        );
    }

    public function getLine1(): ?string
    {
        return $this->line1;
    }

    public function getLine2(): ?string
    {
        return $this->line2;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function getHouseNumber(): ?string
    {
        return $this->houseNumber;
    }

    public function getFlatNumber(): ?string
    {
        return $this->flatNumber;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function getStateCode(): ?string
    {
        return $this->stateCode;
    }

    public function getCountryCode(): ?string
    {
        return $this->countryCode;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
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
    private static function nullableString($value): ?string
    {
        return $value === null ? null : (string) $value;
    }
}
