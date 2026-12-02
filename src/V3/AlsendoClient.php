<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3;

use AlsendoOne\SDK\V3\Auth\TokenProviderInterface;
use AlsendoOne\SDK\V3\DTO\Order;
use AlsendoOne\SDK\V3\Exception\ApiException;
use AlsendoOne\SDK\V3\Http\GuzzleHttpClient;
use AlsendoOne\SDK\V3\Http\HttpClientInterface;
use AlsendoOne\SDK\V3\Http\Request;
use AlsendoOne\SDK\V3\Http\Response;

final class AlsendoClient implements AlsendoClientInterface
{
    public const BASE_URL = 'https://www.apaczka.pl/api/v3/';

    private TokenProviderInterface $tokenProvider;
    private HttpClientInterface $httpClient;
    private string $baseUrl;

    public function __construct(
        TokenProviderInterface $tokenProvider,
        ?HttpClientInterface $httpClient = null,
        string $baseUrl = self::BASE_URL
    ) {
        $this->tokenProvider = $tokenProvider;
        $this->httpClient = $httpClient ?? new GuzzleHttpClient();
        $this->baseUrl = rtrim($baseUrl, '/') . '/';
    }

    public function getOrder(int $orderId): Order
    {
        return Order::fromArray($this->request('GET', sprintf('order/%d', $orderId))->toArray());
    }

    public function request(string $method, string $path, array $query = [], ?array $body = null): Response
    {
        $url = $this->baseUrl . ltrim($path, '/');
        if ($query !== []) {
            $url .= '?' . http_build_query($query);
        }

        $headers = [
            'Authorization' => 'Bearer ' . $this->tokenProvider->getAccessToken(),
            'Accept' => 'application/json',
        ];
        $json = null;
        if ($body !== null) {
            $headers['Content-Type'] = 'application/json';
            $json = json_encode((object) $body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        }

        $response = $this->httpClient->send(new Request($method, $url, $headers, $json));
        if (!$response->isSuccessful()) {
            throw ApiException::fromResponse($response);
        }

        return $response;
    }

    public function getHttpClient(): HttpClientInterface
    {
        return $this->httpClient;
    }
}
