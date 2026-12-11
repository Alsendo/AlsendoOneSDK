<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\DTO;

class Address
{
    private ?string $name;
    private ?string $contactPerson;
    private ?string $email;
    private ?string $phone;
    private ?string $line1;
    private ?string $line2;
    private ?string $postalCode;
    private ?string $city;
    private ?string $countryCode;
    private ?string $foreignAddressId;
    private ?string $stateCode;
    private ?bool $isResidential;
    private ?string $foreignAddressSubtype;
    private ?string $block;
    private ?string $entrance;
    private ?string $floor;

    public function __construct(
        ?string $name = null,
        ?string $contactPerson = null,
        ?string $email = null,
        ?string $phone = null,
        ?string $line1 = null,
        ?string $line2 = null,
        ?string $postalCode = null,
        ?string $city = null,
        ?string $countryCode = null,
        ?string $foreignAddressId = null,
        ?string $stateCode = null,
        ?bool $isResidential = null,
        ?string $foreignAddressSubtype = null,
        ?string $block = null,
        ?string $entrance = null,
        ?string $floor = null
    ) {
        $this->name = $name;
        $this->contactPerson = $contactPerson;
        $this->email = $email;
        $this->phone = $phone;
        $this->line1 = $line1;
        $this->line2 = $line2;
        $this->postalCode = $postalCode;
        $this->city = $city;
        $this->countryCode = $countryCode;
        $this->foreignAddressId = $foreignAddressId;
        $this->stateCode = $stateCode;
        $this->isResidential = $isResidential;
        $this->foreignAddressSubtype = $foreignAddressSubtype;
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
            isset($data['name']) ? (string) $data['name'] : null,
            isset($data['contact_person']) ? (string) $data['contact_person'] : null,
            isset($data['email']) ? (string) $data['email'] : null,
            isset($data['phone']) ? (string) $data['phone'] : null,
            isset($data['line1']) ? (string) $data['line1'] : null,
            isset($data['line2']) ? (string) $data['line2'] : null,
            isset($data['postal_code']) ? (string) $data['postal_code'] : null,
            isset($data['city']) ? (string) $data['city'] : null,
            isset($data['country_code']) ? (string) $data['country_code'] : null,
            isset($data['foreign_address_id']) ? (string) $data['foreign_address_id'] : null,
            isset($data['state_code']) ? (string) $data['state_code'] : null,
            isset($data['is_residential']) ? (bool) $data['is_residential'] : null,
            isset($data['foreign_address_subtype']) ? (string) $data['foreign_address_subtype'] : null,
            isset($data['block']) ? (string) $data['block'] : null,
            isset($data['entrance']) ? (string) $data['entrance'] : null,
            isset($data['floor']) ? (string) $data['floor'] : null
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'contact_person' => $this->contactPerson,
            'email' => $this->email,
            'phone' => $this->phone,
            'line1' => $this->line1,
            'line2' => $this->line2,
            'postal_code' => $this->postalCode,
            'city' => $this->city,
            'country_code' => $this->countryCode,
            'foreign_address_id' => $this->foreignAddressId,
            'state_code' => $this->stateCode,
            'is_residential' => $this->isResidential,
            'foreign_address_subtype' => $this->foreignAddressSubtype,
            'block' => $this->block,
            'entrance' => $this->entrance,
            'floor' => $this->floor,
        ], static function ($value): bool {
            return $value !== null;
        });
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

    /**
     * State/region code (max 10 chars): the county (județ) code for Romania,
     * e.g. "CJ" or "B" for Bucharest, and required by some other destinations,
     * e.g. the US. {@see \AlsendoOne\SDK\AlsendoClient::getStates()} lists the codes.
     */
    public function getStateCode(): ?string
    {
        return $this->stateCode;
    }

    public function getIsResidential(): ?bool
    {
        return $this->isResidential;
    }

    /**
     * Destination point network/brand — used on the receiver address of
     * linehaul services (CBL/Packeta point-to-point) to pick the target
     * pickup-point network.
     */
    public function getForeignAddressSubtype(): ?string
    {
        return $this->foreignAddressSubtype;
    }

    /**
     * Block of flats (Romanian "bloc"), e.g. "B4".
     */
    public function setBlock(?string $block): self
    {
        $this->block = $block;

        return $this;
    }

    /**
     * Staircase entrance (Romanian "scara"), e.g. "2".
     */
    public function setEntrance(?string $entrance): self
    {
        $this->entrance = $entrance;

        return $this;
    }

    /**
     * Floor (Romanian "etaj"), e.g. "7".
     */
    public function setFloor(?string $floor): self
    {
        $this->floor = $floor;

        return $this;
    }

    /**
     * Block of flats (Romanian "bloc"), e.g. "B4".
     */
    public function getBlock(): ?string
    {
        return $this->block;
    }

    /**
     * Staircase entrance (Romanian "scara"), e.g. "2".
     */
    public function getEntrance(): ?string
    {
        return $this->entrance;
    }

    /**
     * Floor (Romanian "etaj"), e.g. "7".
     */
    public function getFloor(): ?string
    {
        return $this->floor;
    }
}
