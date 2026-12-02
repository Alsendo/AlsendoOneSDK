<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class Dictionary
{
    /** @var Service[] */
    private array $services;
    /** @var ServiceOption[] */
    private array $options;
    /** @var DictionaryType[] */
    private array $packageTypes;
    /** @var string[] */
    private array $pointTypes;
    /** @var DictionaryType[] */
    private array $pickupTypes;
    /** @var DictionaryType[] */
    private array $unitTypes;

    /**
     * @param Service[] $services
     * @param ServiceOption[] $options
     * @param DictionaryType[] $packageTypes
     * @param string[] $pointTypes
     * @param DictionaryType[] $pickupTypes
     * @param DictionaryType[] $unitTypes
     */
    private function __construct(
        array $services,
        array $options,
        array $packageTypes,
        array $pointTypes,
        array $pickupTypes,
        array $unitTypes
    ) {
        $this->services = $services;
        $this->options = $options;
        $this->packageTypes = $packageTypes;
        $this->pointTypes = $pointTypes;
        $this->pickupTypes = $pickupTypes;
        $this->unitTypes = $unitTypes;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            array_map([Service::class, 'fromArray'], array_values((array) ($data['services'] ?? []))),
            array_map([ServiceOption::class, 'fromArray'], array_values((array) ($data['options'] ?? []))),
            array_map([DictionaryType::class, 'fromArray'], array_values((array) ($data['package_types'] ?? []))),
            array_map('strval', array_values((array) ($data['point_types'] ?? []))),
            array_map([DictionaryType::class, 'fromArray'], array_values((array) ($data['pickup_types'] ?? []))),
            array_map([DictionaryType::class, 'fromArray'], array_values((array) ($data['unit_types'] ?? [])))
        );
    }

    /**
     * @return Service[]
     */
    public function getServices(): array
    {
        return $this->services;
    }

    /**
     * @return ServiceOption[]
     */
    public function getOptions(): array
    {
        return $this->options;
    }

    /**
     * @return DictionaryType[]
     */
    public function getPackageTypes(): array
    {
        return $this->packageTypes;
    }

    /**
     * @return string[]
     */
    public function getPointTypes(): array
    {
        return $this->pointTypes;
    }

    /**
     * @return DictionaryType[]
     */
    public function getPickupTypes(): array
    {
        return $this->pickupTypes;
    }

    /**
     * @return DictionaryType[]
     */
    public function getUnitTypes(): array
    {
        return $this->unitTypes;
    }
}
