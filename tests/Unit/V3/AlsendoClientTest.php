<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Tests\Unit\V3;

use AlsendoOne\SDK\V3\AlsendoClient;
use AlsendoOne\SDK\V3\Auth\StaticTokenProvider;
use AlsendoOne\SDK\V3\Exception\ApiException;
use AlsendoOne\SDK\V3\Exception\AuthenticationException;
use AlsendoOne\SDK\V3\Exception\NotFoundException;
use AlsendoOne\SDK\V3\Exception\ValidationException;
use AlsendoOne\SDK\V3\Http\HttpClientInterface;
use AlsendoOne\SDK\V3\Http\Request;
use AlsendoOne\SDK\V3\Http\Response;
use PHPUnit\Framework\TestCase;

class AlsendoClientTest extends TestCase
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

        $this->client = new AlsendoClient(new StaticTokenProvider('token-123'), $httpClient, 'https://api.example.com/api/v3');
    }

    public function testGetOrder(): void
    {
        $this->respond(200, $this->orderJson());

        $order = $this->client->getOrder(467840212);

        $this->assertSame('GET', $this->sent[0]->getMethod());
        $this->assertSame('https://api.example.com/api/v3/order/467840212', $this->sent[0]->getUrl());
        $this->assertSame('Bearer token-123', $this->sent[0]->getHeaders()['Authorization']);
        $this->assertNull($this->sent[0]->getBody());

        $this->assertSame(467840212, $order->getId());
        $this->assertSame('DPD Classic', $order->getServiceName());
        $this->assertSame('SELF', $order->getPickup() !== null ? $order->getPickup()->getType() : null);
        $this->assertNull($order->getPickupNumber());
        $this->assertCount(1, $order->getShipments());
        $this->assertSame(1.5, $order->getShipments()[0]->getWeight());
        $this->assertFalse($order->getShipments()[0]->isNstd());
        $this->assertSame('Jan Kowalski', $order->getReceiver()->getContactPerson());
        $this->assertSame(1500, $order->getPriceGross());
        $this->assertNull($order->getCod());
        $this->assertNull($order->getDeclaredValue());
    }

    public function testRequestSendsJsonBodyAndQuery(): void
    {
        $this->client->request('post', 'order/valuation', ['page' => 2], ['order' => ['service_id' => 21]]);

        $request = $this->sent[0];
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('https://api.example.com/api/v3/order/valuation?page=2', $request->getUrl());
        $this->assertSame('application/json', $request->getHeaders()['Content-Type']);
        $this->assertSame('{"order":{"service_id":21}}', $request->getBody());
    }

    public function testErrorResponsesThrowTypedExceptions(): void
    {
        $cases = [
            400 => ValidationException::class,
            401 => AuthenticationException::class,
            403 => AuthenticationException::class,
            404 => NotFoundException::class,
            503 => ApiException::class,
        ];

        foreach ($cases as $status => $expectedClass) {
            $this->respond($status, '{"code":"SOME_CODE","message":"Something failed.","errors":{"order.service_id":["Required."]}}');

            try {
                $this->client->getOrder(1);
                $this->fail('Exception expected for HTTP ' . $status);
            } catch (ApiException $e) {
                $this->assertSame($expectedClass, get_class($e));
                $this->assertSame($status, $e->getStatusCode());
                $this->assertSame('SOME_CODE', $e->getErrorCode());
                $this->assertSame('Something failed.', $e->getMessage());
                $this->assertSame(['order.service_id' => ['Required.']], $e->getErrors());
            }
        }
    }

    public function testErrorWithoutJsonBodyKeepsABodySnippet(): void
    {
        $this->respond(502, '<html>Bad Gateway</html>');

        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('Unexpected API response (HTTP 502): <html>Bad Gateway</html>');

        $this->client->getOrder(1);
    }

    private function respond(int $status, string $body): void
    {
        $this->nextResponse = new Response($status, ['Content-Type' => 'application/json'], $body);
    }

    private function orderJson(): string
    {
        $address = static function (string $name): array {
            return [
                'name' => $name, 'contact_person' => 'Jan Kowalski', 'email' => null, 'phone' => '500600700',
                'line1' => 'Ulica 1', 'line2' => null, 'postal_code' => '00-001', 'state_code' => null,
                'city' => 'Warszawa', 'country_code' => 'PL', 'foreign_address_id' => null,
                'block' => null, 'entrance' => null, 'floor' => null,
            ];
        };

        return (string) json_encode([
            'id' => 467840212,
            'supplier' => 'DPD',
            'service_id' => 65,
            'service_name' => 'DPD Classic',
            'waybill_number' => '0000000012345',
            'pickup' => ['type' => 'SELF', 'date' => null, 'time_from' => null, 'time_to' => null, 'address_id' => null],
            'pickup_number' => null,
            'tracking_url' => 'https://www.apaczka.pl/sledzenie-przesylek/?numer=0000000012345',
            'status' => 'NEW',
            'shipments' => [[
                'shipment_type_code' => 'PACZKA', 'weight' => 1.5, 'weight_billable' => 2, 'length' => 30,
                'width' => 20, 'height' => 10, 'content' => null, 'comment' => null, 'waybill_number' => null,
                'is_nstd' => false, 'price' => 1220, 'price_vat' => 280, 'price_gross' => 1500, 'currency' => 'PLN',
            ]],
            'content' => 'Books',
            'comment' => null,
            'sender' => $address('Sender'),
            'receiver' => $address('Receiver'),
            'created' => '2026-12-01T10:00:00+01:00',
            'delivered' => null,
            'price' => 1220,
            'price_vat' => 280,
            'price_gross' => 1500,
            'currency' => 'PLN',
            'cod' => null,
            'declared_value' => null,
            'external_id' => null,
        ]);
    }
}
