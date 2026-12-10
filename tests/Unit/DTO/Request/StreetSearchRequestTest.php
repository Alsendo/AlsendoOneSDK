<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Tests\Unit\DTO\Request;

use AlsendoOne\SDK\DTO\Request\StreetSearchRequest;
use AlsendoOne\SDK\DTO\Response\Locality;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class StreetSearchRequestTest extends TestCase
{
    public function testFromLocalityKeepsTheCountyCodeAndTheDistrict(): void
    {
        $locality = Locality::fromArray([
            'city' => 'Bucuresti',
            'state_code' => 'B',
            'state_name' => 'Bucuresti',
            'area' => 'Sectorul 1',
        ]);

        $this->assertSame(
            ['city' => 'Bucuresti', 'state_code' => 'B', 'area' => 'Sectorul 1'],
            StreetSearchRequest::fromLocality($locality)->toArray()
        );
    }

    public function testFromLocalitySendsTheCountyName_WhenTheCountyHasNoCode(): void
    {
        $locality = Locality::fromArray([
            'city' => 'Regensburg',
            'state_code' => null,
            'state_name' => 'Bayern',
            'area' => '',
        ]);

        $this->assertSame(
            ['city' => 'Regensburg', 'state_code' => 'Bayern'],
            StreetSearchRequest::fromLocality($locality)->toArray()
        );
    }

    public function testFromLocalityRejectsALocalityWithoutACounty(): void
    {
        $locality = Locality::fromArray(['city' => 'Nowhere', 'state_code' => null, 'state_name' => null]);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Nowhere');

        StreetSearchRequest::fromLocality($locality);
    }

    public function testToArraySendsEveryFilterThatIsSet(): void
    {
        $request = StreetSearchRequest::create('Bucuresti', 'B')
            ->setArea('Sectorul 1')
            ->setSearch('victoriei')
            ->setPostalCode('010061')
            ->setLimit(50);

        $this->assertSame([
            'city' => 'Bucuresti',
            'state_code' => 'B',
            'area' => 'Sectorul 1',
            'search' => 'victoriei',
            'postal_code' => '010061',
            'limit' => 50,
        ], $request->toArray());
    }

    public function testToArrayLeavesOutTheFiltersThatAreNotSet(): void
    {
        $this->assertSame(
            ['city' => 'Bucuresti', 'state_code' => 'B'],
            StreetSearchRequest::create('Bucuresti', 'B')->toArray()
        );
    }
}
