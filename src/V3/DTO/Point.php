<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class Point
{
    private ?string $type;
    private ?string $subtype;
    private ?string $name;
    private ?string $foreignAddressId;
    private PointAddress $address;
    private ?string $imageUrl;
    /** @var mixed */
    private $openHours;
    private bool $optionCod;
    private bool $optionSend;
    private bool $optionDeliver;
    private ?string $additionalInfo;

    /**
     * @param mixed $openHours
     */
    private function __construct(
        ?string $type,
        ?string $subtype,
        ?string $name,
        ?string $foreignAddressId,
        PointAddress $address,
        ?string $imageUrl,
        $openHours,
        bool $optionCod,
        bool $optionSend,
        bool $optionDeliver,
        ?string $additionalInfo
    ) {
        $this->type = $type;
        $this->subtype = $subtype;
        $this->name = $name;
        $this->foreignAddressId = $foreignAddressId;
        $this->address = $address;
        $this->imageUrl = $imageUrl;
        $this->openHours = $openHours;
        $this->optionCod = $optionCod;
        $this->optionSend = $optionSend;
        $this->optionDeliver = $optionDeliver;
        $this->additionalInfo = $additionalInfo;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            self::nullableString($data['type'] ?? null),
            self::nullableString($data['subtype'] ?? null),
            self::nullableString($data['name'] ?? null),
            self::nullableString($data['foreign_address_id'] ?? null),
            PointAddress::fromArray($data['address'] ?? []),
            self::nullableString($data['image_url'] ?? null),
            $data['open_hours'] ?? null,
            (bool) ($data['option_cod'] ?? false),
            (bool) ($data['option_send'] ?? false),
            (bool) ($data['option_deliver'] ?? false),
            self::nullableString($data['additional_info'] ?? null)
        );
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getSubtype(): ?string
    {
        return $this->subtype;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getForeignAddressId(): ?string
    {
        return $this->foreignAddressId;
    }

    public function getAddress(): PointAddress
    {
        return $this->address;
    }

    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }

    /**
     * @return mixed
     */
    public function getOpenHours()
    {
        return $this->openHours;
    }

    public function isOptionCod(): bool
    {
        return $this->optionCod;
    }

    public function isOptionSend(): bool
    {
        return $this->optionSend;
    }

    public function isOptionDeliver(): bool
    {
        return $this->optionDeliver;
    }

    public function getAdditionalInfo(): ?string
    {
        return $this->additionalInfo;
    }

    /**
     * @param mixed $value
     */
    private static function nullableString($value): ?string
    {
        return $value === null ? null : (string) $value;
    }
}
