<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\DTO\Request;

/**
 * Parameters of {@see \AlsendoOne\SDK\AlsendoClient::searchLocalities()}.
 *
 * Give a search phrase (at least 3 characters of the place name), a postal
 * code, or both. The phrase may name the county after a comma
 * ("Bucu, Ialomita") to narrow down places sharing a name.
 */
class LocalitySearchRequest
{
    private ?string $search;
    private ?string $postalCode;
    private ?int $limit;

    public function __construct(?string $search = null, ?string $postalCode = null, ?int $limit = null)
    {
        $this->search = $search;
        $this->postalCode = $postalCode;
        $this->limit = $limit;
    }

    public static function create(?string $search = null, ?string $postalCode = null, ?int $limit = null): self
    {
        return new self($search, $postalCode, $limit);
    }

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
     * Maximum number of results, 1–100; the API defaults to 20.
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
            'search' => $this->search,
            'postal_code' => $this->postalCode,
            'limit' => $this->limit,
        ], static function ($value): bool {
            return $value !== null;
        });
    }
}
