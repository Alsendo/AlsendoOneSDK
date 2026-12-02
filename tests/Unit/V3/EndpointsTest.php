<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Tests\Unit\V3;

use AlsendoOne\SDK\V3\AlsendoClient;
use AlsendoOne\SDK\V3\Auth\StaticTokenProvider;
use AlsendoOne\SDK\V3\Http\HttpClientInterface;
use AlsendoOne\SDK\V3\Http\Request;
use AlsendoOne\SDK\V3\Http\Response;
use PHPUnit\Framework\TestCase;

class EndpointsTest extends TestCase
{
    /** @var Request[] */
    private array $sent = [];
    private Response $nextResponse;
    private AlsendoClient $client;

    protected function setUp(): void
    {
        $this->nextResponse = new Response(200, [], '{}');
        $httpClient = $this->createMock(HttpClientInterface::class);
        $httpClient->method('send')->willReturnCallback(function (Request $request): Response {
            $this->sent[] = $request;

            return $this->nextResponse;
        });

        $this->client = new AlsendoClient(new StaticTokenProvider('t'), $httpClient, 'https://api.example.com/api/v3/');
    }

    public function testCreateOrder(): void
    {
        $this->respondJson(201, ['id' => 5, 'status' => 'NEW', 'shipments_count' => 2, 'receiver' => ['city' => 'Warszawa']]);

        $summary = $this->client->createOrder(['service_id' => 21], 'my-shop');

        $this->assertRequest('POST', 'order', ['order' => ['service_id' => 21], 'system' => 'my-shop']);
        $this->assertSame(5, $summary->getId());
        $this->assertSame(2, $summary->getShipmentsCount());
        $this->assertSame('Warszawa', $summary->getReceiver()->getCity());
    }

    public function testCreateOrderWithoutSystem(): void
    {
        $this->client->createOrder(['service_id' => 21]);

        $this->assertRequest('POST', 'order', ['order' => ['service_id' => 21]]);
    }

    public function testGetOrders(): void
    {
        $this->respondJson(200, ['orders' => [['id' => 1], ['id' => 2]]]);

        $orders = $this->client->getOrders(2, 25);

        $this->assertRequest('GET', 'order?page=2&limit=25');
        $this->assertSame([1, 2], [$orders[0]->getId(), $orders[1]->getId()]);
    }

    public function testValuateOrder(): void
    {
        $this->respondJson(200, ['prices' => [[
            'service_id' => 65, 'price' => 992, 'price_gross' => 1220, 'currency' => 'PLN',
            'options' => [['option_id' => 19, 'name' => 'Cash on delivery', 'price' => 300, 'price_gross' => 369, 'currency' => 'PLN']],
            'shipments' => [['price' => 692, 'price_gross' => 851, 'currency' => 'PLN']],
        ]]]);

        $prices = $this->client->valuateOrder(['service_id' => 65], true);

        $this->assertRequest('POST', 'order/valuation', ['order' => ['service_id' => 65], 'full' => true]);
        $this->assertSame(1220, $prices[0]->getPriceGross());
        $this->assertSame(19, $prices[0]->getOptions()[0]->getOptionId());
        $this->assertSame(851, $prices[0]->getShipments()[0]->getPriceGross());
    }

    public function testValuationWithoutFullHasNoBreakdown(): void
    {
        $this->respondJson(200, ['prices' => [['service_id' => 65, 'price' => 992, 'price_gross' => 1220, 'currency' => 'PLN']]]);

        $prices = $this->client->valuateOrder([]);

        $this->assertRequest('POST', 'order/valuation', ['order' => new \stdClass(), 'full' => false]);
        $this->assertSame([], $prices[0]->getOptions());
    }

    public function testGetDispatchCode(): void
    {
        $this->respondJson(200, ['order_id' => 7, 'dispatch_code' => 'ABC123']);

        $this->assertSame('ABC123', $this->client->getDispatchCode(7));
        $this->assertRequest('GET', 'order/7/dispatch-code');
    }

    public function testDispatchCodeCanBeNull(): void
    {
        $this->respondJson(200, ['order_id' => 7, 'dispatch_code' => null]);

        $this->assertNull($this->client->getDispatchCode(7));
    }

    public function testCancelOrder(): void
    {
        $this->nextResponse = new Response(204, [], '');

        $this->client->cancelOrder(7);

        $this->assertRequest('POST', 'order/7/cancel');
    }

    public function testGetTracking(): void
    {
        $this->respondJson(200, ['service' => 'DPD Classic', 'events' => [[
            'status' => 'DELIVERED', 'status_original' => 'Doręczona', 'description' => 'Delivered',
            'place' => 'Warszawa', 'updated_at' => '2026-12-01T10:00:00Z',
        ]]]);

        $tracking = $this->client->getTracking('WB 1/2');

        $this->assertRequest('GET', 'tracking/WB%201%2F2');
        $this->assertSame('DPD Classic', $tracking->getService());
        $this->assertSame('DELIVERED', $tracking->getEvents()[0]->getStatus());
        $this->assertSame('2026-12-01T10:00:00Z', $tracking->getEvents()[0]->getUpdatedAt());
    }

    public function testGetDictionary(): void
    {
        $this->respondJson(200, [
            'services' => [[
                'service_id' => 21, 'name' => 'Pocztex', 'delivery_time' => null, 'supplier' => 'POCZTA', 'domestic' => true,
                'pickup_courier' => 1, 'door_to_door' => true, 'door_to_point' => false, 'point_to_point' => false, 'point_to_door' => false,
            ]],
            'options' => [['option_id' => 19, 'type' => 'COD', 'name' => 'COD', 'description' => 'Cash on delivery']],
            'package_types' => [['type' => 'PACZKA', 'description' => 'Parcel']],
            'point_types' => ['INPOST', 'DPD'],
            'pickup_types' => [['type' => 'COURIER', 'description' => 'Courier']],
            'unit_types' => [],
        ]);

        $dictionary = $this->client->getDictionary();

        $this->assertRequest('GET', 'dictionary');
        $this->assertSame('Pocztex', $dictionary->getServices()[0]->getName());
        $this->assertTrue($dictionary->getServices()[0]->isDomestic());
        $this->assertSame(1, $dictionary->getServices()[0]->getPickupCourier());
        $this->assertSame('COD', $dictionary->getOptions()[0]->getType());
        $this->assertSame(['INPOST', 'DPD'], $dictionary->getPointTypes());
        $this->assertSame('Parcel', $dictionary->getPackageTypes()[0]->getDescription());
        $this->assertSame([], $dictionary->getUnitTypes());
    }

    public function testGetPoints(): void
    {
        $this->respondJson(200, ['points' => [[
            'type' => 'INPOST', 'subtype' => 'parcel_locker', 'name' => 'WAW01', 'foreign_address_id' => 'WAW01',
            'address' => ['line1' => 'Marszalkowska 1', 'city' => 'Warszawa', 'longitude' => 21.01, 'latitude' => 52.23],
            'image_url' => null, 'open_hours' => ['monday' => '24h'], 'option_cod' => true, 'option_send' => true,
            'option_deliver' => false, 'additional_info' => null,
        ]]]);

        $points = $this->client->getPoints('INPOST', 'PL', 'parcel_locker');

        $this->assertRequest('GET', 'point/INPOST?country_code=PL&subtype=parcel_locker');
        $this->assertSame('WAW01', $points[0]->getForeignAddressId());
        $this->assertSame(52.23, $points[0]->getAddress()->getLatitude());
        $this->assertSame(['monday' => '24h'], $points[0]->getOpenHours());
        $this->assertTrue($points[0]->isOptionCod());
        $this->assertFalse($points[0]->isOptionDeliver());
    }

    public function testGetPointsWithoutFilters(): void
    {
        $this->respondJson(200, ['points' => []]);

        $this->assertSame([], $this->client->getPoints('DPD'));
        $this->assertRequest('GET', 'point/DPD');
    }

    public function testGetPickupHours(): void
    {
        $this->respondJson(200, ['postal_code' => '00-001', 'hours' => [[
            'date' => '2026-12-03', 'services' => [['service' => 'DPD', 'time_from' => '09:00', 'time_to' => '16:00']],
        ]]]);

        $hours = $this->client->getPickupHours('00-001', 65);

        $this->assertRequest('GET', 'pickup/hours?postal_code=00-001&service_id=65');
        $this->assertSame('2026-12-03', $hours->getHours()[0]->getDate());
        $this->assertSame('16:00', $hours->getHours()[0]->getServices()[0]->getTimeTo());
    }

    public function testOrderPickup(): void
    {
        $this->respondJson(200, ['pickup_number' => 'P-1']);

        $this->assertSame('P-1', $this->client->orderPickup(7, '2026-12-03', '09:00', '16:00'));
        $this->assertRequest('POST', 'order/7/pickup', ['date' => '2026-12-03', 'time_from' => '09:00', 'time_to' => '16:00']);
    }

    public function testBatchPickup(): void
    {
        $this->respondJson(200, ['pickup_number' => null]);

        $this->assertNull($this->client->batchPickup([7, 8], '2026-12-03', '09:00', '16:00'));
        $this->assertRequest('POST', 'pickup/batch', ['order_ids' => [7, 8], 'date' => '2026-12-03', 'time_from' => '09:00', 'time_to' => '16:00']);
    }

    public function testGetWaybill(): void
    {
        $this->nextResponse = new Response(200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename=waybill-7.pdf',
        ], '%PDF-1.4');

        $document = $this->client->getWaybill(7);

        $this->assertRequest('GET', 'order/7/waybill');
        $this->assertSame('%PDF-1.4', $document->getContent());
        $this->assertSame('application/pdf', $document->getContentType());
        $this->assertSame('waybill-7.pdf', $document->getFilename());
    }

    public function testGetTurnIn(): void
    {
        $this->nextResponse = new Response(200, [
            'Content-Type' => 'application/pdf; charset=binary',
            'Content-Disposition' => 'attachment; filename="turn-in.pdf"',
        ], '%PDF-1.4');

        $document = $this->client->getTurnIn([7, 8]);

        $this->assertRequest('POST', 'turn-in', ['order_ids' => [7, 8]]);
        $this->assertSame('application/pdf', $document->getContentType());
        $this->assertSame('turn-in.pdf', $document->getFilename());

        $path = (string) tempnam(sys_get_temp_dir(), 'sdk');
        $document->saveTo($path);
        $this->assertSame('%PDF-1.4', file_get_contents($path));
        unlink($path);
    }

    /**
     * @param array<string, mixed> $data
     */
    private function respondJson(int $status, array $data): void
    {
        $this->nextResponse = new Response($status, ['Content-Type' => 'application/json'], (string) json_encode($data));
    }

    /**
     * @param array<string, mixed>|null $body
     */
    private function assertRequest(string $method, string $path, ?array $body = null): void
    {
        $this->assertCount(1, $this->sent);
        $this->assertSame($method, $this->sent[0]->getMethod());
        $this->assertSame('https://api.example.com/api/v3/' . $path, $this->sent[0]->getUrl());
        $this->assertSame($body === null ? null : json_encode($body), $this->sent[0]->getBody());
    }
}
