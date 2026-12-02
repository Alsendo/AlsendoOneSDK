<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class OrderAddress
{
    private ?string $name;
    private ?string $contactPerson;
    private ?string $email;
    private ?string $phone;
    private ?string $line1;
    private ?string $line2;
    private ?string $postalCode;
    private ?string $stateCode;
    private ?string $city;
    private ?string $countryCode;
    private ?string $foreignAddressId;
    private ?string $block;
    private ?string $entrance;
    private ?string $floor;

    private function __construct(
        ?string $name,
        ?string $contactPerson,
        ?string $email,
        ?string $phone,
        ?string $line1,
        ?string $line2,
        ?string $postalCode,
        ?string $stateCode,
        ?string $city,
        ?string $countryCode,
        ?string $foreignAddressId,
        ?string $block,
        ?string $entrance,
        ?string $floor
    ) {
        $this->name = $name;
        $this->contactPerson = $contactPerson;
        $this->email = $email;
        $this->phone = $phone;
        $this->line1 = $line1;
        $this->line2 = $line2;
        $this->postalCode = $postalCode;
        $this->stateCode = $stateCode;
        $this->city = $city;
        $this->countryCode = $countryCode;
        $this->foreignAddressId = $foreignAddressId;
        $this->block = $block;
        $this->entrance = $entrance;
        $this->floor = $floor;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            self::nullableString($data['name'] ?? null),
            self::nullableString($data['contact_person'] ?? null),
            self::nullableString($data['email'] ?? null),
            self::nullableString($data['phone'] ?? null),
            self::nullableString($data['line1'] ?? null),
            self::nullableString($data['line2'] ?? null),
            self::nullableString($data['postal_code'] ?? null),
            self::nullableString($data['state_code'] ?? null),
            self::nullableString($data['city'] ?? null),
            self::nullableString($data['country_code'] ?? null),
            self::nullableString($data['foreign_address_id'] ?? null),
            self::nullableString($data['block'] ?? null),
            self::nullableString($data['entrance'] ?? null),
            self::nullableString($data['floor'] ?? null)
        );
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getContactPerson(): ?string
    {
        return $this->contactPerson;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getLine1(): ?string
    {
        return $this->line1;
    }

    public function getLine2(): ?string
    {
        return $this->line2;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function getStateCode(): ?string
    {
        return $this->stateCode;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function getCountryCode(): ?string
    {
        return $this->countryCode;
    }

    public function getForeignAddressId(): ?string
    {
        return $this->foreignAddressId;
    }

    public function getBlock(): ?string
    {
        return $this->block;
    }

    public function getEntrance(): ?string
    {
        return $this->entrance;
    }

    public function getFloor(): ?string
    {
        return $this->floor;
    }

    /**
     * @param mixed $value
     */
    private static function nullableString($value): ?string
    {
        return $value === null ? null : (string) $value;
    }
}
