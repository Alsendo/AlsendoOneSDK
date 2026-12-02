<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class TrackingEvent
{
    private string $status;
    private ?string $statusOriginal;
    private ?string $description;
    private ?string $place;
    private ?string $updatedAt;

    private function __construct(
        string $status,
        ?string $statusOriginal,
        ?string $description,
        ?string $place,
        ?string $updatedAt
    ) {
        $this->status = $status;
        $this->statusOriginal = $statusOriginal;
        $this->description = $description;
        $this->place = $place;
        $this->updatedAt = $updatedAt;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['status'] ?? ''),
            self::nullableString($data['status_original'] ?? null),
            self::nullableString($data['description'] ?? null),
            self::nullableString($data['place'] ?? null),
            self::nullableString($data['updated_at'] ?? null)
        );
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getStatusOriginal(): ?string
    {
        return $this->statusOriginal;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPlace(): ?string
    {
        return $this->place;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }

    /**
     * @param mixed $value
     */
    private static function nullableString($value): ?string
    {
        return $value === null ? null : (string) $value;
    }
}
