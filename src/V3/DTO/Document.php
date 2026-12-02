<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\DTO;

use AlsendoOne\SDK\V3\Http\Response;

final class Document
{
    private string $content;
    private string $contentType;
    private ?string $filename;

    private function __construct(string $content, string $contentType, ?string $filename)
    {
        $this->content = $content;
        $this->contentType = $contentType;
        $this->filename = $filename;
    }

    public static function fromResponse(Response $response): self
    {
        $contentType = trim(explode(';', (string) $response->getHeader('Content-Type'))[0]);
        $filename = null;
        if (preg_match('/filename\*?=(?:UTF-8\'\')?"?([^";]+)"?/i', (string) $response->getHeader('Content-Disposition'), $matches) === 1) {
            $filename = rawurldecode($matches[1]);
        }

        return new self($response->getBody(), $contentType !== '' ? $contentType : 'application/octet-stream', $filename);
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getContentType(): string
    {
        return $this->contentType;
    }

    public function getFilename(): ?string
    {
        return $this->filename;
    }

    public function saveTo(string $path): void
    {
        if (file_put_contents($path, $this->content) === false) {
            throw new \RuntimeException(sprintf('Cannot write the document to "%s".', $path));
        }
    }
}
