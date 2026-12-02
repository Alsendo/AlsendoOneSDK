<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class Tracking
{
    /** @var TrackingEvent[] */
    private array $events;
    private ?string $service;

    /**
     * @param TrackingEvent[] $events
     */
    private function __construct(array $events, ?string $service)
    {
        $this->events = $events;
        $this->service = $service;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            array_map([TrackingEvent::class, 'fromArray'], array_values((array) ($data['events'] ?? []))),
            self::nullableString($data['service'] ?? null)
        );
    }

    /**
     * @return TrackingEvent[]
     */
    public function getEvents(): array
    {
        return $this->events;
    }

    public function getService(): ?string
    {
        return $this->service;
    }

    /**
     * @param mixed $value
     */
    private static function nullableString($value): ?string
    {
        return $value === null ? null : (string) $value;
    }
}
