<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Tests\Unit\DTO\Request;

use AlsendoOne\SDK\DTO\Request\LocalitySearchRequest;
use PHPUnit\Framework\TestCase;

class LocalitySearchRequestTest extends TestCase
{
    public function testSearchByPostalCodeAloneSendsOnlyThePostalCode(): void
    {
        $this->assertSame(
            ['postal_code' => '420001'],
            LocalitySearchRequest::create()->setPostalCode('420001')->toArray()
        );
    }

    public function testToArraySendsEveryFilterThatIsSet(): void
    {
        $this->assertSame(
            ['search' => 'bucur', 'postal_code' => '010061', 'limit' => 50],
            LocalitySearchRequest::create('bucur', '010061', 50)->toArray()
        );
    }
}
