<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Tests\Unit\DTO\Request;

use AlsendoOne\SDK\DTO\Request\CustomerRegisterRequest;
use PHPUnit\Framework\TestCase;

class CustomerRegisterRequestTest extends TestCase
{
    public function testSendsARomanianCompanyWithItsCuiVatStatusAndIban(): void
    {
        $request = CustomerRegisterRequest::create()
            ->setCompanyName('Example SRL')
            ->setTaxId('RO12345678')
            ->setIsVatPayer(false)
            ->setCodBankAccountNumber('RO49AAAA1B31007593840000');

        $this->assertSame([
            'nip' => 'RO12345678',
            'company_name' => 'Example SRL',
            'cod_bank_account_number' => 'RO49AAAA1B31007593840000',
            'is_vat_payer' => false,
        ], $request->toArray());
    }

    public function testTaxIdAndNipSetTheSameField(): void
    {
        $request = CustomerRegisterRequest::create()->setNip('5260250274')->setTaxId('RO12345678');

        $this->assertSame(['nip' => 'RO12345678'], $request->toArray());
    }

    public function testVatStatusIsLeftOutWhenNotSet(): void
    {
        $this->assertArrayNotHasKey('is_vat_payer', CustomerRegisterRequest::create()->setNip('5260250274')->toArray());
    }
}
