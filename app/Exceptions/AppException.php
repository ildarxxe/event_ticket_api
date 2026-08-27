<?php

namespace App\Exceptions;

use Psy\Exception\RuntimeException;

final class AppException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly string $errorCode,
        public readonly int $status,
        public readonly array $data = [],
        ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
