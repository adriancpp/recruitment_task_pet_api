<?php

namespace App\Exceptions;

use Exception;

class PetstoreApiException extends Exception
{
    public function __construct(
        string $message = '',
        private int $statusCode = 0,
        private array $responseBody = []
    ) {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getResponseBody(): array
    {
        return $this->responseBody;
    }

    public function getUserMessage(): string
    {
        return match ($this->statusCode) {
            400 => 'Invalid request.',
            404 => 'Pet not found.',
            405 => 'Invalid input.',
            default => $this->statusCode >= 500
                ? 'Petstore API is temporarily unavailable. Please try again later.'
                : $this->getMessage(),
        };
    }
}
