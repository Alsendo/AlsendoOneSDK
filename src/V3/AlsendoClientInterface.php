<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3;

use AlsendoOne\SDK\Exception\ConnectionException;
use AlsendoOne\SDK\V3\DTO\Order;
use AlsendoOne\SDK\V3\Exception\ApiException;
use AlsendoOne\SDK\V3\Http\Response;

interface AlsendoClientInterface
{
    /**
     * @throws ApiException
     * @throws ConnectionException
     */
    public function getOrder(int $orderId): Order;

    /**
     * @param array<string, scalar> $query
     * @param array<string, mixed>|null $body
     * @throws ApiException
     * @throws ConnectionException
     */
    public function request(string $method, string $path, array $query = [], ?array $body = null): Response;
}
