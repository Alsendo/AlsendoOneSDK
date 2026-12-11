<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Tests\Unit\DTO\Request;

use AlsendoOne\SDK\DTO\Request\CodRequest;
use PHPUnit\Framework\TestCase;

class CodRequestTest extends TestCase
{
    public function testSendsTheForeignAccountFields(): void
    {
        $cod = CodRequest::create(10000, 'RON', 'RO49AAAA1B31007593840000')
            ->setCountryCode('RO')
            ->setSwiftBic('RNCBROBU')
            ->setBankName('BCR');

        $this->assertSame([
            'amount' => 10000,
            'currency' => 'RON',
            'bankaccount' => 'RO49AAAA1B31007593840000',
            'country_code' => 'RO',
            'swift_bic' => 'RNCBROBU',
            'bank_name' => 'BCR',
        ], $cod->toArray());
    }

    public function testLeavesTheForeignAccountFieldsOutWhenNotSet(): void
    {
        $this->assertSame(['amount' => 10000, 'currency' => 'PLN'], CodRequest::create(10000, 'PLN')->toArray());
    }
}
