<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Tests\Unit\DTO\Request;

use AlsendoOne\SDK\DTO\Request\OrderRequest;
use AlsendoOne\SDK\Type\Service;
use PHPUnit\Framework\TestCase;

class OrderRequestTest extends TestCase
{
    public function testSetServiceSendsTheServiceId(): void
    {
        $request = OrderRequest::create()->setService(Service::from(Service::SamedayRomaniaNextDay));

        $this->assertSame(217, $request->toArray()['service_id']);
    }

    public function testSetServiceIdSendsAnIdTheServiceClassDoesNotKnow(): void
    {
        $request = OrderRequest::create()->setServiceId(999);

        $this->assertSame(999, $request->toArray()['service_id']);
    }

    public function testTheLastServiceSetWins(): void
    {
        $request = OrderRequest::create()
            ->setServiceId(999)
            ->setService(Service::from(Service::DpdCourier));

        $this->assertSame(Service::DpdCourier, $request->toArray()['service_id']);
    }

    public function testClearingTheServiceDropsTheServiceId(): void
    {
        $request = OrderRequest::create()->setServiceId(999)->setService(null);

        $this->assertArrayNotHasKey('service_id', $request->toArray());
    }
}
