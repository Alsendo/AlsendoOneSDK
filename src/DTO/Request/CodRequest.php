<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\DTO\Request;

class CodRequest
{
    private int $amount;
    private ?string $currency;
    private ?string $bankAccount;
    private ?int $bankAccountId;
    private ?string $countryCode = null;
    private ?string $swiftBic = null;
    private ?string $bankName = null;

    public function __construct(
        int $amount,
        ?string $currency = null,
        ?string $bankAccount = null,
        ?int $bankAccountId = null
    ) {
        $this->amount = $amount;
        $this->currency = $currency;
        $this->bankAccount = $bankAccount;
        $this->bankAccountId = $bankAccountId;
    }

    public static function create(
        int $amount,
        ?string $currency = null,
        ?string $bankAccount = null,
        ?int $bankAccountId = null
    ): self {
        return new self($amount, $currency, $bankAccount, $bankAccountId);
    }

    public function setAmount(int $amount): self
    {
        $this->amount = $amount;

        return $this;
    }

    public function setCurrency(?string $currency): self
    {
        $this->currency = $currency;

        return $this;
    }

    /**
     * Bank account number for the COD payout.
     */
    public function setBankAccount(?string $bankAccount): self
    {
        $this->bankAccount = $bankAccount;

        return $this;
    }

    /**
     * Id of a bank account stored in the customer panel (alternative to a raw account number).
     */
    public function setBankAccountId(?int $bankAccountId): self
    {
        $this->bankAccountId = $bankAccountId;

        return $this;
    }

    /**
     * Country of the payout bank account (ISO 3166-1 alpha-2), e.g. "RO".
     * Goes with {@see setBankAccount()} when that account is outside Poland.
     * Without a bank account the API pays out to the account's default COD
     * bank account and fills the country, SWIFT/BIC and bank name itself.
     */
    public function setCountryCode(?string $countryCode): self
    {
        $this->countryCode = $countryCode;

        return $this;
    }

    /**
     * SWIFT/BIC of the payout bank given with {@see setBankAccount()};
     * required with the account country for some COD currencies.
     */
    public function setSwiftBic(?string $swiftBic): self
    {
        $this->swiftBic = $swiftBic;

        return $this;
    }

    /**
     * Name of the payout bank; required together with the SWIFT/BIC.
     */
    public function setBankName(?string $bankName): self
    {
        $this->bankName = $bankName;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'amount' => $this->amount,
            'currency' => $this->currency,
            'bankaccount' => $this->bankAccount,
            'bankaccount_id' => $this->bankAccountId,
            'country_code' => $this->countryCode,
            'swift_bic' => $this->swiftBic,
            'bank_name' => $this->bankName,
        ], static function ($value): bool {
            return $value !== null;
        });
    }
}
