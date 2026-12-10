<?php

declare(strict_types=1);

namespace AlsendoOne\SDK;

use AlsendoOne\SDK\DTO\Request\LocalitySearchRequest;
use AlsendoOne\SDK\DTO\Request\StreetSearchRequest;
use AlsendoOne\SDK\DTO\Response\Locality;
use AlsendoOne\SDK\DTO\Response\State;
use AlsendoOne\SDK\DTO\Response\Street;
use AlsendoOne\SDK\Exception\ApiException;

/**
 * Locality, street and county lookups of the Apaczka API v2, implemented by
 * {@see AlsendoClient}. Kept apart from {@see AlsendoClientInterface} so that
 * classes implementing that interface keep working.
 */
interface LocationLookupInterface
{
    /**
     * @return Locality[]
     * @throws ApiException
     */
    public function searchLocalities(LocalitySearchRequest $request): array;

    /**
     * @return Street[]
     * @throws ApiException
     */
    public function searchStreets(StreetSearchRequest $request): array;

    /**
     * @return State[]
     * @throws ApiException
     */
    public function getStates(): array;
}
