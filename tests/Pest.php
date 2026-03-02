<?php

declare(strict_types=1);

use VerifyKit2FA\Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
*/

uses(TestCase::class)->in('Unit');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
*/

function getTestApiKey(): string
{
    return 'vk_test_12345678901234567890123456789012';
}

function getMockSendOtpResponse(): array
{
    return [
        'request_id' => '2fa_abc123',
        'expires_in' => 600,
        'message' => 'Verification code sent',
    ];
}

function getMockVerifyOtpResponse(): array
{
    return [
        'valid' => true,
        'request_id' => '2fa_abc123',
        'message' => 'Code verified',
    ];
}
