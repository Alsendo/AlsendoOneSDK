<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\Auth;

interface TokenProviderInterface
{
    public function getAccessToken(): string;
}
