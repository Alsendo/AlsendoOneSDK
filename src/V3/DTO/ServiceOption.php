<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class ServiceOption
{
    private int $optionId;
    private string $type;
    private string $name;
    private string $description;

    private function __construct(
        int $optionId,
        string $type,
        string $name,
        string $description
    ) {
        $this->optionId = $optionId;
        $this->type = $type;
        $this->name = $name;
        $this->description = $description;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (int) ($data['option_id'] ?? 0),
            (string) ($data['type'] ?? ''),
            (string) ($data['name'] ?? ''),
            (string) ($data['description'] ?? '')
        );
    }

    public function getOptionId(): int
    {
        return $this->optionId;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}
