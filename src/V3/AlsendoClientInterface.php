<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3;

use AlsendoOne\SDK\V3\DTO\Dictionary;
use AlsendoOne\SDK\V3\DTO\Document;
use AlsendoOne\SDK\V3\DTO\Order;
use AlsendoOne\SDK\V3\DTO\OrderSummary;
use AlsendoOne\SDK\V3\DTO\PickupHours;
use AlsendoOne\SDK\V3\DTO\Point;
use AlsendoOne\SDK\V3\DTO\ServicePrice;
use AlsendoOne\SDK\V3\DTO\Tracking;
use AlsendoOne\SDK\V3\Http\Response;

interface AlsendoClientInterface
{
    /**
     * @param array<string, mixed> $order
     */
    public function createOrder(array $order, ?string $system = null): OrderSummary;

    /**
     * @return OrderSummary[]
     */
    public function getOrders(int $page = 1, int $limit = 10): array;

    /**
     * @param array<string, mixed> $order
     * @return ServicePrice[]
     */
    public function valuateOrder(array $order, bool $full = false): array;

    public function getOrder(int $orderId): Order;

    public function getDispatchCode(int $orderId): ?string;

    public function cancelOrder(int $orderId): void;

    public function getTracking(string $waybillNumber): Tracking;

    public function getDictionary(): Dictionary;

    /**
     * @return Point[]
     */
    public function getPoints(string $type, ?string $countryCode = null, ?string $subtype = null): array;

    public function getPickupHours(string $postalCode, ?int $serviceId = null): PickupHours;

    public function orderPickup(int $orderId, string $date, string $timeFrom, string $timeTo): ?string;

    /**
     * @param int[] $orderIds
     */
    public function batchPickup(array $orderIds, string $date, string $timeFrom, string $timeTo): ?string;

    public function getWaybill(int $orderId): Document;

    /**
     * @param int[] $orderIds
     */
    public function getTurnIn(array $orderIds): Document;

    /**
     * @param array<string, scalar> $query
     * @param array<string, mixed>|null $body
     */
    public function request(string $method, string $path, array $query = [], ?array $body = null): Response;
}
