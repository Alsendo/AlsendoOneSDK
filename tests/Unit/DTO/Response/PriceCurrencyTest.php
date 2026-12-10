<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Tests\Unit\DTO\Response;

use AlsendoOne\SDK\DTO\Response\Order;
use AlsendoOne\SDK\DTO\Response\ValuationPrice;
use PHPUnit\Framework\TestCase;

class PriceCurrencyTest extends TestCase
{
    public function testValuationPriceCarriesTheCurrencyOfItsPriceAndItsParts(): void
    {
        $price = ValuationPrice::fromArray(217, [
            'price' => 1650,
            'price_gross' => 2030,
            'currency' => 'RON',
            'options' => [['option_id' => 19, 'name' => 'COD', 'price' => 300, 'price_gross' => 369, 'currency' => 'RON']],
            'shipments' => [['price' => 1650, 'price_gross' => 2030, 'currency' => 'RON']],
        ]);

        $this->assertSame('RON', $price->getCurrency());
        $this->assertSame('RON', $price->getOptions()[0]->getCurrency());
        $this->assertSame('RON', $price->getShipments()[0]->getCurrency());
    }

    public function testValuationPriceWithoutACurrencyKeyHasNone(): void
    {
        $this->assertNull(ValuationPrice::fromArray(21, ['price' => 1500, 'price_gross' => 1845])->getCurrency());
    }

    public function testOrderCarriesTheCurrencyOfItsPricesAndShipments(): void
    {
        $order = Order::fromArray([
            'id' => 1,
            'service_id' => 217,
            'price' => 1650,
            'price_gross' => 2030,
            'currency' => 'RON',
            'shipments' => [['price' => 1650, 'price_gross' => 2030, 'currency' => 'RON']],
        ]);

        $this->assertSame('RON', $order->getCurrency());
        $this->assertSame('RON', $order->getShipments()[0]->getCurrency());
    }
}
