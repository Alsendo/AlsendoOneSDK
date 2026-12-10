<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\DTO\Response;

/**
 * A locality returned by {@see \AlsendoOne\SDK\AlsendoClient::searchLocalities()}.
 *
 * A city split into districts (e.g. Bucharest and its sectors) is listed once
 * per district; {@see getArea()} tells them apart.
 */
class Locality
{
    private string $city;
    private ?string $stateCode;
    private ?string $stateName;
    private string $area;
    private ?string $postalCode;
    private int $postalCodeCount;
    private bool $hasStreets;

    private function __construct(
        string $city,
        ?string $stateCode,
        ?string $stateName,
        string $area,
        ?string $postalCode,
        int $postalCodeCount,
        bool $hasStreets
    ) {
        $this->city = $city;
        $this->stateCode = $stateCode;
        $this->stateName = $stateName;
        $this->area = $area;
        $this->postalCode = $postalCode;
        $this->postalCodeCount = $postalCodeCount;
        $this->hasStreets = $hasStreets;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['city'] ?? ''),
            isset($data['state_code']) ? (string) $data['state_code'] : null,
            isset($data['state_name']) ? (string) $data['state_name'] : null,
            (string) ($data['area'] ?? ''),
            isset($data['postal_code']) ? (string) $data['postal_code'] : null,
            (int) ($data['postal_code_count'] ?? 0),
            (bool) ($data['has_streets'] ?? false)
        );
    }

    public function getCity(): string
    {
        return $this->city;
    }

    /**
     * County code to put into the order address `state_code` (e.g. "B" for Bucharest);
     * null for a region without an official code.
     */
    public function getStateCode(): ?string
    {
        return $this->stateCode;
    }

    public function getStateName(): ?string
    {
        return $this->stateName;
    }

    /**
     * Commune or district, e.g. "Sectorul 1" in Bucharest.
     */
    public function getArea(): string
    {
        return $this->area;
    }

    /**
     * The postal code when the locality has exactly one, otherwise null —
     * look it up per street with {@see \AlsendoOne\SDK\AlsendoClient::searchStreets()}.
     */
    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function getPostalCodeCount(): int
    {
        return $this->postalCodeCount;
    }

    /**
     * Whether street-level data exists for the locality. Without it,
     * {@see \AlsendoOne\SDK\AlsendoClient::searchStreets()} called with neither
     * a search phrase nor a postal code returns a single entry with an empty
     * street name carrying the locality's postal codes; with either of them it
     * returns an empty list.
     */
    public function hasStreets(): bool
    {
        return $this->hasStreets;
    }
}
