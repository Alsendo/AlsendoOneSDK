<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\DTO\Response;

/**
 * A street returned by {@see \AlsendoOne\SDK\AlsendoClient::searchStreets()}.
 */
class Street
{
    private string $street;
    /** @var StreetPostalCode[] */
    private array $postalCodes;

    /**
     * @param StreetPostalCode[] $postalCodes
     */
    private function __construct(string $street, array $postalCodes)
    {
        $this->street = $street;
        $this->postalCodes = $postalCodes;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['street'] ?? ''),
            array_values(array_map(
                fn (array $postalCode) => StreetPostalCode::fromArray($postalCode),
                $data['postal_codes'] ?? []
            ))
        );
    }

    /**
     * Street name; empty for a locality without street data, whose postal codes
     * then belong to the whole locality.
     */
    public function getStreet(): string
    {
        return $this->street;
    }

    /**
     * @return StreetPostalCode[]
     */
    public function getPostalCodes(): array
    {
        return $this->postalCodes;
    }
}
