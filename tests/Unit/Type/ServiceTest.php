<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Tests\Unit\Type;

use AlsendoOne\SDK\Type\Service;
use PHPUnit\Framework\TestCase;

class ServiceTest extends TestCase
{
    private const RO_SERVICE_IDS = [
        209, 212, 213, 214, 215, 216, 217, 218, 219, 221, 222, 223, 224, 225, 226, 227, 228, 229,
        232, 233, 234, 235, 236, 237, 238, 239,
    ];

    public function testEveryRomanianServiceIsKnown(): void
    {
        foreach (self::RO_SERVICE_IDS as $id) {
            $this->assertNotNull(Service::tryFrom($id), sprintf('Service %d is missing', $id));
        }
    }

    public function testRomanianServicesCarryTheirApiCodeAndCarrier(): void
    {
        $sameday = Service::from(Service::SamedayRomaniaNextDay);

        $this->assertSame(217, $sameday->value);
        $this->assertSame('SAMEDAY_RO_D2D', $sameday->code());
        $this->assertSame('SAMEDAY', $sameday->supplier());
        $this->assertSame('Sameday Romania NextDay', $sameday->label());
    }

    public function testServiceCodesAreUnique(): void
    {
        $codes = array_map(static fn (Service $service): string => $service->code(), Service::cases());

        $this->assertSame(array_values(array_unique($codes)), $codes);
    }

    public function testLabelsAreInEnglish(): void
    {
        foreach (Service::cases() as $service) {
            $this->assertDoesNotMatchRegularExpression(
                '/[ąćęłńóśźżĄĆĘŁŃÓŚŹŻ]|\b(Drzwi|Punkt|Kurier|Magazyn|Automat|zagranica|Zagranica|Europa|Palety|do \d)\b/u',
                $service->label(),
                sprintf('Service %d has a Polish label', $service->value)
            );
        }
    }
}
