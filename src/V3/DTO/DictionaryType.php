<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

final class DictionaryType
{
    private string $type;
    private string $description;

    private function __construct(string $type, string $description)
    {
        $this->type = $type;
        $this->description = $description;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['type'] ?? ''),
            (string) ($data['description'] ?? '')
        );
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}
