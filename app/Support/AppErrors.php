<?php

namespace App\Support;

use App\Exceptions\AppException;
use Throwable;

final class AppErrors {
    public static function invalidCredentials(
        ?Throwable $previous = null
    ): AppException {
        return new AppException(
            message: 'Invalid credentials',
            errorCode: 'INVALID_CREDENTIALS',
            status: 401,
            previous: $previous,
        );
    }
}
