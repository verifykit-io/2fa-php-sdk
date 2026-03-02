<?php

declare(strict_types=1);

use VerifyKit2FA\Dto\SendOtpResult;
use VerifyKit2FA\Dto\VerifyOtpResult;

test('SendOtpResult can be created from array', function () {
    $data = [
        'request_id' => '2fa_abc123',
        'expires_in' => 600,
        'message' => 'Verification code sent',
    ];

    $result = SendOtpResult::fromArray($data);

    expect($result->requestId)->toBe('2fa_abc123');
    expect($result->expiresIn)->toBe(600);
    expect($result->message)->toBe('Verification code sent');
    expect($result->code)->toBeNull();
});

test('SendOtpResult includes code when delivery is api', function () {
    $data = [
        'request_id' => '2fa_abc123',
        'expires_in' => 600,
        'message' => 'Verification code generated',
        'code' => '847293',
    ];

    $result = SendOtpResult::fromArray($data);

    expect($result->code)->toBe('847293');
});

test('SendOtpResult handles missing fields with defaults', function () {
    $result = SendOtpResult::fromArray([]);

    expect($result->requestId)->toBe('');
    expect($result->expiresIn)->toBe(600);
    expect($result->message)->toBe('');
    expect($result->code)->toBeNull();
});

test('VerifyOtpResult can be created from array', function () {
    $data = [
        'valid' => true,
        'request_id' => '2fa_abc123',
        'message' => 'Code verified',
    ];

    $result = VerifyOtpResult::fromArray($data);

    expect($result->valid)->toBeTrue();
    expect($result->requestId)->toBe('2fa_abc123');
    expect($result->message)->toBe('Code verified');
});

test('VerifyOtpResult handles invalid code', function () {
    $data = [
        'valid' => false,
        'request_id' => '2fa_abc123',
        'message' => 'Invalid or expired code',
    ];

    $result = VerifyOtpResult::fromArray($data);

    expect($result->valid)->toBeFalse();
});

test('VerifyOtpResult handles missing fields with defaults', function () {
    $result = VerifyOtpResult::fromArray([]);

    expect($result->valid)->toBeFalse();
    expect($result->requestId)->toBe('');
    expect($result->message)->toBe('');
});
