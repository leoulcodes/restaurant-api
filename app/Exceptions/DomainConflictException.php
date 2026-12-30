<?php

namespace App\Exceptions;

use RuntimeException;

class DomainConflictException extends RuntimeException
{
    public function __construct(
        public readonly string $code,
        string $message,
    ) {
        parent::__construct($message);
    }
}
