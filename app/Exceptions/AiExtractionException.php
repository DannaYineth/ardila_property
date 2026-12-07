<?php

namespace App\Exceptions;

use RuntimeException;

class AiExtractionException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly string $provider = 'unknown',
        public readonly string $errorCode = 'provider_error',
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, 503, $previous);
    }
}
