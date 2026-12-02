<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class OrderCod
{
    /** @var int|float|string */
    private $amount;
    private ?string $currency;

    /**
     * @param int|float|string $amount
     */
    private function __construct($amount, ?string $currency)
    {
        $this->amount = $amount;
        $this->currency = $currency;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $amount = $data['amount'] ?? 0;

        return new self(
            is_int($amount) || is_float($amount) ? $amount : (string) $amount,
            isset($data['currency']) ? (string) $data['currency'] : null
        );
    }

    /**
     * @return int|float|string
     */
    public function getAmount()
    {
        return $this->amount;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }
}
