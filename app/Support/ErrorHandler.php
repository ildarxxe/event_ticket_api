<?php

namespace App\Support;

use App\Exceptions\AppException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class ErrorHandler {
    public function define(Throwable $e): AppException
    {
        return match (true) {
            $e instanceof AppException => $e,

            $e instanceof ModelNotFoundException =>
            new AppException(
                message: 'Resource not found',
                errorCode: 'RESOURCE_NOT_FOUND',
                status: 404,
                previous: $e,
            ),

            $e instanceof QueryException =>
            new AppException(
                message: 'Query error',
                errorCode: 'QUERY_ERROR',
                status: 500,
                previous: $e,
            ),

            $e instanceof ValidationException =>
            new AppException(
                message: 'Validation failed',
                errorCode: 'VALIDATION_ERROR',
                status: 422,
                data: $e->errors(),
                previous: $e,
            ),

            $e instanceof AuthenticationException =>
            new AppException(
                message: 'Unauthenticated',
                errorCode: 'UNAUTHENTICATED',
                status: 401,
                previous: $e,
            ),

            $e instanceof AuthorizationException =>
            new AppException(
                message: 'Forbidden',
                errorCode: 'FORBIDDEN',
                status: 403,
                previous: $e,
            ),

            $e instanceof HttpExceptionInterface =>
            new AppException(
                message: $e->getMessage() ?: 'HTTP error',
                errorCode: 'HTTP_ERROR',
                status: $e->getStatuserrorCode(),
                previous: $e,
            ),

            default =>
            new AppException(
                message: 'Internal server error',
                errorCode: 'INTERNAL_ERROR',
                status: 500,
                data: ["exception" => $e->getMessage()],
                previous: $e,
            ),
        };
    }
}
