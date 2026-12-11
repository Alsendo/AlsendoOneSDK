<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\DTO\Request;

/**
 * Customer registration payload for the customer_register/ endpoint.
 *
 * Note: the endpoint is partner-gated — the calling application needs the
 * "register via API" privilege granted by Apaczka. The new account belongs to
 * the partner's market: a Romanian (Ecolet) partner registers Romanian
 * customers.
 */
class CustomerRegisterRequest
{
    private ?string $login = null;
    private ?string $email = null;
    private ?string $password = null;
    private ?string $phone = null;
    private ?string $nip = null;
    private ?string $companyName = null;
    private ?string $promoCode = null;
    private ?string $codBankAccountNumber = null;
    private ?bool $isVatPayer = null;

    public static function create(): self
    {
        return new self();
    }

    /**
     * Login — must be a valid e-mail address.
     */
    public function setLogin(?string $login): self
    {
        $this->login = $login;

        return $this;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Password — more than 6 characters required by the API.
     */
    public function setPassword(?string $password): self
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Phone — more than 8 characters required by the API.
     */
    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    /**
     * Tax number of the company in the partner's market: the NIP in Poland,
     * the CUI in Romania (with or without the "RO" prefix). When present the
     * customer is registered as a company. Same field as {@see setTaxId()}.
     */
    public function setNip(?string $nip): self
    {
        $this->nip = $nip;

        return $this;
    }

    /**
     * Tax number of the company in the partner's market (CUI in Romania,
     * NIP in Poland); sent in the same field as {@see setNip()}.
     */
    public function setTaxId(?string $taxId): self
    {
        return $this->setNip($taxId);
    }

    /**
     * Whether the company is a VAT payer (Romanian "platitor de TVA"). Left
     * unset, the API takes it from the company registry when it can.
     */
    public function setIsVatPayer(?bool $isVatPayer): self
    {
        $this->isVatPayer = $isVatPayer;

        return $this;
    }

    public function setCompanyName(?string $companyName): self
    {
        $this->companyName = $companyName;

        return $this;
    }

    public function setPromoCode(?string $promoCode): self
    {
        $this->promoCode = $promoCode;

        return $this;
    }

    /**
     * Bank account for COD payouts — an IBAN of the partner's market, e.g. a
     * Romanian IBAN for a Romanian customer.
     */
    public function setCodBankAccountNumber(?string $codBankAccountNumber): self
    {
        $this->codBankAccountNumber = $codBankAccountNumber;

        return $this;
    }

    /**
     * @return array<string, string|bool>
     */
    public function toArray(): array
    {
        return array_filter([
            'login' => $this->login,
            'email' => $this->email,
            'password' => $this->password,
            'phone' => $this->phone,
            'nip' => $this->nip,
            'company_name' => $this->companyName,
            'promo_code' => $this->promoCode,
            'cod_bank_account_number' => $this->codBankAccountNumber,
            'is_vat_payer' => $this->isVatPayer,
        ], static function ($value): bool {
            return $value !== null;
        });
    }
}
