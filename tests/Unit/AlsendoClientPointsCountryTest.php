<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\Tests\Unit;

use AlsendoOne\SDK\AlsendoClient;
use AlsendoOne\SDK\Http\HttpClientInterface;
use AlsendoOne\SDK\Http\Response;
use PHPUnit\Framework\TestCase;

class AlsendoClientPointsCountryTest extends TestCase
{
    public function testWithoutACountryCodeTheApiPicksTheMarketCountry(): void
    {
        $this->assertSame([], $this->requestSentBy(static fn (AlsendoClient $client) => $client->getPoints('SAMEDAY')));
    }

    public function testAGivenCountryCodeIsSent(): void
    {
        $this->assertSame(
            ['country_code' => 'PL', 'subtype' => 'PARCEL_LOCKER'],
            $this->requestSentBy(static fn (AlsendoClient $client) => $client->getPoints('INPOST', 'PL', 'PARCEL_LOCKER'))
        );
    }

    /**
     * @param callable(AlsendoClient): mixed $call
     * @return array<string, mixed>
     */
    private function requestSentBy(callable $call): array
    {
        $sent = null;
        $httpClient = $this->createMock(HttpClientInterface::class);
        $httpClient->expects($this->once())
            ->method('post')
            ->willReturnCallback(function (string $url, array $params) use (&$sent) {
                $sent = json_decode($params['request'], true);

                return new Response(200, (string) json_encode(['status' => 200, 'message' => 'OK', 'response' => ['points' => []]]));
            });

        $call(new AlsendoClient('id', 'secret', $httpClient, 'https://api.example.com/api/v2/'));

        return $sent;
    }
}
