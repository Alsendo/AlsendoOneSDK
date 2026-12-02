<?php

declare(strict_types=1);

namespace AlsendoOne\SDK\V3\Exception;

use AlsendoOne\SDK\Exception\AlsendoException;
use AlsendoOne\SDK\V3\Http\Response;

class ApiException extends AlsendoException
{
    private Response $response;
    private string $errorCode;
    /** @var array<string, string[]> */
    private array $errors;

    /**
     * @param array<string, string[]> $errors
     */
    final public function __construct(Response $response, string $errorCode, string $message, array $errors)
    {
        parent::__construct($message, $response->getStatusCode());
        $this->response = $response;
        $this->errorCode = $errorCode;
        $this->errors = $errors;
    }

    public static function fromResponse(Response $response): self
    {
        $data = $response->toArray();
        $errorCode = is_string($data['code'] ?? null) ? $data['code'] : '';
        $message = is_string($data['message'] ?? null) ? $data['message'] : '';
        if ($message === '') {
            $message = sprintf(
                'Unexpected API response (HTTP %d): %s',
                $response->getStatusCode(),
                substr(trim($response->getBody()), 0, 200)
            );
        }

        $errors = [];
        foreach (is_array($data['errors'] ?? null) ? $data['errors'] : [] as $field => $messages) {
            $errors[(string) $field] = array_map('strval', (array) $messages);
        }

        $class = self::classFor($response->getStatusCode());

        return new $class($response, $errorCode, $message, $errors);
    }

    public function getStatusCode(): int
    {
        return $this->response->getStatusCode();
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /**
     * @return array<string, string[]>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getResponse(): Response
    {
        return $this->response;
    }

    /**
     * @return class-string<self>
     */
    private static function classFor(int $statusCode): string
    {
        switch ($statusCode) {
            case 400:
                return ValidationException::class;
            case 401:
            case 403:
                return AuthenticationException::class;
            case 404:
                return NotFoundException::class;
            default:
                return self::class;
        }
    }
}
