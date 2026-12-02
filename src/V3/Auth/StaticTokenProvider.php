<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\Auth;

final class StaticTokenProvider implements TokenProviderInterface
{
    private string $accessToken;

    public function __construct(string $accessToken)
    {
        $this->accessToken = $accessToken;
    }

    public function getAccessToken(): string
    {
        return $this->accessToken;
    }
}
