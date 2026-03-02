<?php

declare(strict_types=1);

use VerifyKit2FA\Exception\ValidationException;
use VerifyKit2FA\Exception\VerifyKit2FAException;
use VerifyKit2FA\VerifyKit2FA;

test('constructor validates api key is required', function () {
    new VerifyKit2FA(apiKey: '');
})->throws(VerifyKit2FAException::class, 'API key is required');

test('constructor validates api key format', function () {
    new VerifyKit2FA(apiKey: 'invalid_key');
})->throws(VerifyKit2FAException::class, 'Invalid API key format');

test('constructor accepts valid live api key', function () {
    $client = new VerifyKit2FA(apiKey: 'vk_live_12345678901234567890123456789012');
    expect($client)->toBeInstanceOf(VerifyKit2FA::class);
});

test('constructor accepts valid test api key', function () {
    $client = new VerifyKit2FA(apiKey: 'vk_test_12345678901234567890123456789012');
    expect($client)->toBeInstanceOf(VerifyKit2FA::class);
});

test('sendOtp throws error for empty email', function () {
    $client = new VerifyKit2FA(apiKey: getTestApiKey());
    $client->sendOtp('');
})->throws(ValidationException::class, 'Email is required');

test('sendOtp throws error for invalid email format', function () {
    $client = new VerifyKit2FA(apiKey: getTestApiKey());
    $client->sendOtp('not-an-email');
})->throws(ValidationException::class, 'Invalid email format');

test('sendOtp throws error for invalid delivery mode', function () {
    $client = new VerifyKit2FA(apiKey: getTestApiKey());
    $client->sendOtp('test@example.com', delivery: 'sms');
})->throws(ValidationException::class, 'Delivery must be "email" or "api"');

test('verifyOtp throws error for empty request id', function () {
    $client = new VerifyKit2FA(apiKey: getTestApiKey());
    $client->verifyOtp('', '123456');
})->throws(ValidationException::class, 'Request ID is required');

test('verifyOtp throws error for invalid code length', function () {
    $client = new VerifyKit2FA(apiKey: getTestApiKey());
    $client->verifyOtp('req_123', '12');
})->throws(ValidationException::class, 'Code must be exactly 6 characters');
