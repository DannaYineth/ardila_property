<?php

namespace App\Exceptions;

use RuntimeException;

class ConcurrencyConflictException extends RuntimeException
{
    public function __construct(
        public readonly int $currentVersion,
        string $message = 'La propiedad fue modificada por otro usuario mientras la editabas. Recarga para ver la versión más reciente.'
    ) {
        parent::__construct($message, 409);
    }
}
