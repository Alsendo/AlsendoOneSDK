<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\DTO\Response;

/**
 * A county (state) of the customer's market, returned by
 * {@see \AlsendoOne\SDK\AlsendoClient::getStates()}.
 */
class State
{
    private ?string $stateCode;
    private string $stateName;

    private function __construct(?string $stateCode, string $stateName)
    {
        $this->stateCode = $stateCode;
        $this->stateName = $stateName;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['state_code']) ? (string) $data['state_code'] : null,
            (string) ($data['state_name'] ?? '')
        );
    }

    /**
     * Code to put into the order address `state_code`; null for a region
     * without an official code.
     */
    public function getStateCode(): ?string
    {
        return $this->stateCode;
    }

    public function getStateName(): string
    {
        return $this->stateName;
    }
}
