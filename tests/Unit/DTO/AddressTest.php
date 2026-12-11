<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Tests\Unit\DTO;

use AlsendoOne\SDK\DTO\Address;
use PHPUnit\Framework\TestCase;

class AddressTest extends TestCase
{
    public function testToArraySerializesAllWireFields(): void
    {
        $address = new Address(
            'Point Receiver',
            null,
            'point@example.com',
            '600300400',
            'Dluga 15',
            null,
            '80-831',
            'Gdansk',
            'PL',
            'ADA01M',      // foreign_address_id — target pickup point
            null,
            null,
            'ORLEN'        // foreign_address_subtype — destination network brand
        );

        $data = $address->toArray();

        $this->assertSame('ADA01M', $data['foreign_address_id']);
        $this->assertSame('ORLEN', $data['foreign_address_subtype']);
        $this->assertArrayNotHasKey('contact_person', $data);
        $this->assertArrayNotHasKey('state_code', $data);
        $this->assertArrayNotHasKey('is_residential', $data);
    }

    public function testFromArrayRoundTripsNewFields(): void
    {
        $address = Address::fromArray([
            'name' => 'US Receiver',
            'state_code' => 'CA',
            'is_residential' => true,
            'foreign_address_subtype' => 'PACKETA',
        ]);

        $this->assertSame('CA', $address->getStateCode());
        $this->assertTrue($address->getIsResidential());
        $this->assertSame('PACKETA', $address->getForeignAddressSubtype());
    }

    public function testRomanianBlockEntranceAndFloorRoundTrip(): void
    {
        $data = [
            'name' => 'Ion Popescu',
            'line1' => 'Strada Exemplu 2',
            'postal_code' => '400001',
            'city' => 'Cluj-Napoca',
            'country_code' => 'RO',
            'state_code' => 'CJ',
            'block' => 'B4',
            'entrance' => '2',
            'floor' => '7',
        ];

        $address = Address::fromArray($data);

        $this->assertSame('B4', $address->getBlock());
        $this->assertSame('2', $address->getEntrance());
        $this->assertSame('7', $address->getFloor());
        $this->assertSame($data, $address->toArray());
    }

    public function testBlockEntranceAndFloorAreLeftOutWhenNotSet(): void
    {
        $data = (new Address('Jan Kowalski'))->toArray();

        $this->assertArrayNotHasKey('block', $data);
        $this->assertArrayNotHasKey('entrance', $data);
        $this->assertArrayNotHasKey('floor', $data);
    }

    public function testSettersFillBlockEntranceAndFloor(): void
    {
        $address = (new Address('Ion Popescu', null, null, null, 'Strada Exemplu 2', null, '400001', 'Cluj-Napoca', 'RO'))
            ->setBlock('B4')
            ->setEntrance('2')
            ->setFloor('7');

        $data = $address->toArray();

        $this->assertSame('B4', $data['block']);
        $this->assertSame('2', $data['entrance']);
        $this->assertSame('7', $data['floor']);
        $this->assertArrayNotHasKey('foreign_address_subtype', $data);
    }
}
