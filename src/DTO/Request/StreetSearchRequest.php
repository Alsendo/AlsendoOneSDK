<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\DTO\Request;

use AlsendoOne\SDK\DTO\Response\Locality;
use InvalidArgumentException;

/**
 * Parameters of {@see \AlsendoOne\SDK\AlsendoClient::searchStreets()}.
 *
 * The city and its county are required; build them from a search result
 * with {@see fromLocality()}. Without a search phrase the API lists the
 * streets of the locality alphabetically.
 */
class StreetSearchRequest
{
    private string $city;
    private string $stateCode;
    private ?string $area;
    private ?string $search;
    private ?string $postalCode;
    private ?int $limit;

    /**
     * @param string $stateCode County code (e.g. "B") or county name
     */
    public function __construct(
        string $city,
        string $stateCode,
        ?string $area = null,
        ?string $search = null,
        ?string $postalCode = null,
        ?int $limit = null
    ) {
        $this->city = $city;
        $this->stateCode = $stateCode;
        $this->area = $area;
        $this->search = $search;
        $this->postalCode = $postalCode;
        $this->limit = $limit;
    }

    /**
     * @param string $stateCode County code (e.g. "B") or county name
     */
    public static function create(string $city, string $stateCode): self
    {
        return new self($city, $stateCode);
    }

    /**
     * Streets of a locality returned by
     * {@see \AlsendoOne\SDK\AlsendoClient::searchLocalities()}, keeping its
     * district so a Bucharest sector is not mixed with the others. A county
     * without a code is sent by name.
     *
     * @throws InvalidArgumentException when the locality has no county, which the street search requires
     */
    public static function fromLocality(Locality $locality): self
    {
        $county = $locality->getStateCode() ?? $locality->getStateName();
        if ($county === null || $county === '') {
            throw new InvalidArgumentException(sprintf(
                'Locality "%s" has no county, which the street search requires.',
                $locality->getCity()
            ));
        }

        $area = $locality->getArea();

        return new self($locality->getCity(), $county, $area !== '' ? $area : null);
    }

    public function setCity(string $city): self
    {
        $this->city = $city;

        return $this;
    }

    /**
     * @param string $stateCode County code (e.g. "B") or county name
     */
    public function setStateCode(string $stateCode): self
    {
        $this->stateCode = $stateCode;

        return $this;
    }

    /**
     * Commune or district, e.g. "Sectorul 1".
     */
    public function setArea(?string $area): self
    {
        $this->area = $area;

        return $this;
    }

    /**
     * Street name phrase, at least 3 characters; every word has to match.
     */
    public function setSearch(?string $search): self
    {
        $this->search = $search;

        return $this;
    }

    public function setPostalCode(?string $postalCode): self
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    /**
     * Maximum number of streets, 1–100; the API defaults to 20.
     */
    public function setLimit(?int $limit): self
    {
        $this->limit = $limit;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'city' => $this->city,
            'state_code' => $this->stateCode,
            'area' => $this->area,
            'search' => $this->search,
            'postal_code' => $this->postalCode,
            'limit' => $this->limit,
        ], static function ($value): bool {
            return $value !== null;
        });
    }
}
