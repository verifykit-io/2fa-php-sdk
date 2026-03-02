<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use VerifyKit2FA\VerifyKit2FA;

/**
 * Basic 2FA Usage Example
 *
 * This example demonstrates how to send and verify OTP codes.
 */

// Initialize the client with your API key
$client = new VerifyKit2FA(
    apiKey: $_ENV['VERIFYKIT_API_KEY'] ?? 'vk_test_your_api_key_here'
);

try {
    // Step 1: Send an OTP code to the user's email
    echo "=== Sending OTP Code ===\n\n";

    $sendResult = $client->sendOtp(
        'user@example.com',
        appName: 'MyApp' // Optional: brand the verification email
    );

    echo "OTP Sent!\n";
    echo "Request ID: {$sendResult->requestId}\n";
    echo "Expires in: {$sendResult->expiresIn}s\n";
    echo "Message: {$sendResult->message}\n";

    // Step 2: Verify the code entered by the user
    // In a real app, you'd collect this from user input
    $userCode = '847293';
    echo "\n=== Verifying Code: {$userCode} ===\n\n";

    $verifyResult = $client->verifyOtp($sendResult->requestId, $userCode);

    if ($verifyResult->valid) {
        echo "User verified successfully!\n";
    } else {
        echo "Invalid code: {$verifyResult->message}\n";
    }

} catch (\Exception $e) {
    echo "Error: {$e->getMessage()}\n";
    if ($e instanceof \VerifyKit2FA\Exception\VerifyKit2FAException) {
        echo "Error Code: {$e->errorCode}\n";
        echo "Status Code: {$e->statusCode}\n";
    }
}
