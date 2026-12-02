<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3;

use AlsendoOne\SDK\V3\Auth\TokenProviderInterface;
use AlsendoOne\SDK\V3\DTO\Dictionary;
use AlsendoOne\SDK\V3\DTO\Document;
use AlsendoOne\SDK\V3\DTO\Order;
use AlsendoOne\SDK\V3\DTO\OrderSummary;
use AlsendoOne\SDK\V3\DTO\PickupHours;
use AlsendoOne\SDK\V3\DTO\Point;
use AlsendoOne\SDK\V3\DTO\ServicePrice;
use AlsendoOne\SDK\V3\DTO\Tracking;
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

    public function createOrder(array $order, ?string $system = null): OrderSummary
    {
        $body = ['order' => (object) $order];
        if ($system !== null) {
            $body['system'] = $system;
        }

        return OrderSummary::fromArray($this->request('POST', 'order', [], $body)->toArray());
    }

    public function getOrders(int $page = 1, int $limit = 10): array
    {
        $data = $this->request('GET', 'order', ['page' => $page, 'limit' => $limit])->toArray();

        return array_map([OrderSummary::class, 'fromArray'], array_values((array) ($data['orders'] ?? [])));
    }

    public function valuateOrder(array $order, bool $full = false): array
    {
        $data = $this->request('POST', 'order/valuation', [], ['order' => (object) $order, 'full' => $full])->toArray();

        return array_map([ServicePrice::class, 'fromArray'], array_values((array) ($data['prices'] ?? [])));
    }

    public function getOrder(int $orderId): Order
    {
        return Order::fromArray($this->request('GET', sprintf('order/%d', $orderId))->toArray());
    }

    public function getDispatchCode(int $orderId): ?string
    {
        $code = $this->request('GET', sprintf('order/%d/dispatch-code', $orderId))->toArray()['dispatch_code'] ?? null;

        return $code === null ? null : (string) $code;
    }

    public function cancelOrder(int $orderId): void
    {
        $this->request('POST', sprintf('order/%d/cancel', $orderId));
    }

    public function getTracking(string $waybillNumber): Tracking
    {
        return Tracking::fromArray($this->request('GET', 'tracking/' . rawurlencode($waybillNumber))->toArray());
    }

    public function getDictionary(): Dictionary
    {
        return Dictionary::fromArray($this->request('GET', 'dictionary')->toArray());
    }

    public function getPoints(string $type, ?string $countryCode = null, ?string $subtype = null): array
    {
        $query = array_filter(['country_code' => $countryCode, 'subtype' => $subtype], static fn (?string $value): bool => $value !== null);
        $data = $this->request('GET', 'point/' . rawurlencode($type), $query)->toArray();

        return array_map([Point::class, 'fromArray'], array_values((array) ($data['points'] ?? [])));
    }

    public function getPickupHours(string $postalCode, ?int $serviceId = null): PickupHours
    {
        $query = ['postal_code' => $postalCode];
        if ($serviceId !== null) {
            $query['service_id'] = $serviceId;
        }

        return PickupHours::fromArray($this->request('GET', 'pickup/hours', $query)->toArray());
    }

    public function orderPickup(int $orderId, string $date, string $timeFrom, string $timeTo): ?string
    {
        $body = ['date' => $date, 'time_from' => $timeFrom, 'time_to' => $timeTo];

        return $this->pickupNumber($this->request('POST', sprintf('order/%d/pickup', $orderId), [], $body));
    }

    public function batchPickup(array $orderIds, string $date, string $timeFrom, string $timeTo): ?string
    {
        $body = ['order_ids' => array_values($orderIds), 'date' => $date, 'time_from' => $timeFrom, 'time_to' => $timeTo];

        return $this->pickupNumber($this->request('POST', 'pickup/batch', [], $body));
    }

    public function getWaybill(int $orderId): Document
    {
        return Document::fromResponse($this->request('GET', sprintf('order/%d/waybill', $orderId)));
    }

    public function getTurnIn(array $orderIds): Document
    {
        return Document::fromResponse($this->request('POST', 'turn-in', [], ['order_ids' => array_values($orderIds)]));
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

    private function pickupNumber(Response $response): ?string
    {
        $number = $response->toArray()['pickup_number'] ?? null;

        return $number === null ? null : (string) $number;
    }
}
