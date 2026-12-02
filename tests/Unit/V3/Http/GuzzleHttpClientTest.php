<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Tests\Unit\V3\Http;

use AlsendoOne\SDK\Exception\ConnectionException;
use AlsendoOne\SDK\V3\Http\GuzzleHttpClient;
use AlsendoOne\SDK\V3\Http\Request;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request as Psr7Request;
use GuzzleHttp\Psr7\Response as Psr7Response;
use PHPUnit\Framework\TestCase;

class GuzzleHttpClientTest extends TestCase
{
    public function testSendsMethodHeadersAndBody(): void
    {
        $history = [];
        $client = $this->createClient([new Psr7Response(201, ['Content-Type' => 'application/json'], '{"id":1}')], $history);

        $response = $client->send(new Request('POST', 'https://api.example.com/api/v3/order', ['Authorization' => 'Bearer t'], '{"a":1}'));

        $sent = $history[0]['request'];
        $this->assertSame('POST', $sent->getMethod());
        $this->assertSame('Bearer t', $sent->getHeaderLine('Authorization'));
        $this->assertSame('{"a":1}', (string) $sent->getBody());
        $this->assertSame(201, $response->getStatusCode());
        $this->assertSame('application/json', $response->getHeader('content-type'));
        $this->assertSame(['id' => 1], $response->toArray());
    }

    public function testReturnsErrorStatusesInsteadOfThrowing(): void
    {
        $history = [];
        $client = $this->createClient([new Psr7Response(404, [], '{"code":"ORDER_NOT_FOUND"}')], $history);

        $response = $client->send(new Request('GET', 'https://api.example.com/api/v3/order/1'));

        $this->assertSame(404, $response->getStatusCode());
        $this->assertFalse($response->isSuccessful());
    }

    public function testKeepsBinaryBody(): void
    {
        $history = [];
        $client = $this->createClient([new Psr7Response(200, ['Content-Type' => 'application/pdf'], "%PDF-1.4\x00\xff")], $history);

        $response = $client->send(new Request('GET', 'https://api.example.com/api/v3/order/1/waybill'));

        $this->assertSame("%PDF-1.4\x00\xff", $response->getBody());
    }

    public function testWrapsNetworkFailures(): void
    {
        $history = [];
        $client = $this->createClient([new ConnectException('timeout', new Psr7Request('GET', 'x'))], $history);

        $this->expectException(ConnectionException::class);

        $client->send(new Request('GET', 'https://api.example.com/api/v3/order/1'));
    }

    /**
     * @param array<int, mixed> $queue
     * @param array<int, array{request: \Psr\Http\Message\RequestInterface}> $history
     */
    private function createClient(array $queue, array &$history): GuzzleHttpClient
    {
        $stack = HandlerStack::create(new MockHandler($queue));
        $stack->push(Middleware::history($history));

        return new GuzzleHttpClient(['handler' => $stack]);
    }
}
