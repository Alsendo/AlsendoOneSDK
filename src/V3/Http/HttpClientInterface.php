<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\Http;

use AlsendoOne\SDK\Exception\ConnectionException;

interface HttpClientInterface
{
    /**
     * @throws ConnectionException
     */
    public function send(Request $request): Response;
}
