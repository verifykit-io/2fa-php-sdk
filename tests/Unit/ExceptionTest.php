<?php

declare(strict_types=1);

use VerifyKit2FA\Exception\AuthenticationException;
use VerifyKit2FA\Exception\ConfigurationException;
use VerifyKit2FA\Exception\ForbiddenException;
use VerifyKit2FA\Exception\NetworkException;
use VerifyKit2FA\Exception\NotFoundException;
use VerifyKit2FA\Exception\RateLimitException;
use VerifyKit2FA\Exception\ServerException;
use VerifyKit2FA\Exception\TimeoutException;
use VerifyKit2FA\Exception\ValidationException;
use VerifyKit2FA\Exception\VerifyKit2FAException;

test('VerifyKit2FAException can be created', function () {
    $exception = new VerifyKit2FAException('Test error', 'TEST_ERROR', 400);

    expect($exception)->toBeInstanceOf(VerifyKit2FAException::class);
    expect($exception->getMessage())->toBe('Test error');
    expect($exception->errorCode)->toBe('TEST_ERROR');
    expect($exception->statusCode)->toBe(400);
});

test('VerifyKit2FAException can be created from API error', function () {
    $response = [
        'error' => 'TEST_ERROR',
        'message' => 'Test error message',
        'requestId' => 'req_123',
    ];

    $exception = VerifyKit2FAException::fromApiError($response, 400);

    expect($exception)->toBeInstanceOf(ValidationException::class);
    expect($exception->getMessage())->toBe('Test error message');
    expect($exception->requestId)->toBe('req_123');
});

test('fromApiError maps 401 to AuthenticationException', function () {
    $response = ['error' => 'Unauthorized', 'message' => 'Invalid key'];
    $exception = VerifyKit2FAException::fromApiError($response, 401);

    expect($exception)->toBeInstanceOf(AuthenticationException::class);
});

test('fromApiError maps 403 to ForbiddenException', function () {
    $response = ['error' => 'Forbidden', 'message' => '2FA not available'];
    $exception = VerifyKit2FAException::fromApiError($response, 403);

    expect($exception)->toBeInstanceOf(ForbiddenException::class);
});

test('fromApiError maps 404 to NotFoundException', function () {
    $response = ['error' => 'Not Found', 'message' => 'Resource not found'];
    $exception = VerifyKit2FAException::fromApiError($response, 404);

    expect($exception)->toBeInstanceOf(NotFoundException::class);
});

test('fromApiError maps 429 to RateLimitException', function () {
    $response = ['error' => 'Rate Limited', 'message' => 'Too many requests'];
    $exception = VerifyKit2FAException::fromApiError($response, 429);

    expect($exception)->toBeInstanceOf(RateLimitException::class);
});

test('fromApiError maps 500 to ServerException', function () {
    $response = ['error' => 'Server Error', 'message' => 'Internal error'];
    $exception = VerifyKit2FAException::fromApiError($response, 500);

    expect($exception)->toBeInstanceOf(ServerException::class);
});

test('AuthenticationException has correct status code', function () {
    $exception = new AuthenticationException();

    expect($exception->statusCode)->toBe(401);
});

test('ForbiddenException has correct status code', function () {
    $exception = new ForbiddenException();

    expect($exception->statusCode)->toBe(403);
});

test('RateLimitException stores retry information', function () {
    $exception = new RateLimitException(
        message: 'Rate limit exceeded',
        retryAfter: 60
    );

    expect($exception->statusCode)->toBe(429);
    expect($exception->retryAfter)->toBe(60);
});

test('ServerException has correct status code', function () {
    $exception = new ServerException();

    expect($exception->statusCode)->toBe(500);
});

test('NetworkException has correct code', function () {
    $exception = new NetworkException();

    expect($exception->errorCode)->toBe('NETWORK_ERROR');
});

test('TimeoutException stores timeout value', function () {
    $exception = new TimeoutException(timeout: 30);

    expect($exception->errorCode)->toBe('TIMEOUT');
    expect($exception->timeout)->toBe(30);
});

test('ConfigurationException has correct code', function () {
    $exception = new ConfigurationException('Invalid config');

    expect($exception->errorCode)->toBe('INVALID_CONFIG');
});

test('NotFoundException has correct status code', function () {
    $exception = new NotFoundException();

    expect($exception->statusCode)->toBe(404);
    expect($exception->getMessage())->toBe('Resource not found');
});
