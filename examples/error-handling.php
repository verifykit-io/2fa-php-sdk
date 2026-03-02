<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use VerifyKit2FA\VerifyKit2FA;
use VerifyKit2FA\Exception\ValidationException;
use VerifyKit2FA\Exception\AuthenticationException;
use VerifyKit2FA\Exception\ForbiddenException;
use VerifyKit2FA\Exception\RateLimitException;
use VerifyKit2FA\Exception\NetworkException;
use VerifyKit2FA\Exception\ServerException;
use VerifyKit2FA\Exception\VerifyKit2FAException;

/**
 * Error Handling Example
 *
 * This example demonstrates comprehensive error handling for all
 * possible error scenarios when using the 2FA SDK.
 */

echo "=== VerifyKit 2FA PHP SDK Error Handling Examples ===\n\n";

// Example 1: Configuration errors
echo "1. Configuration Errors\n";
echo "------------------------\n";

try {
    $client = new VerifyKit2FA(apiKey: ''); // Empty API key
} catch (VerifyKit2FAException $e) {
    echo "Caught configuration error: {$e->getMessage()}\n";
}

try {
    $client = new VerifyKit2FA(apiKey: 'invalid_key'); // Invalid format
} catch (VerifyKit2FAException $e) {
    echo "Caught configuration error: {$e->getMessage()}\n";
}

echo "\n";

// Example 2: Validation errors
echo "2. Validation Errors\n";
echo "--------------------\n";

$client = new VerifyKit2FA(
    apiKey: $_ENV['VERIFYKIT_API_KEY'] ?? 'vk_test_your_api_key_here'
);

try {
    $client->sendOtp(''); // Empty email
} catch (ValidationException $e) {
    echo "Caught validation error: {$e->getMessage()}\n";
}

try {
    $client->sendOtp('not-an-email'); // Invalid format
} catch (ValidationException $e) {
    echo "Caught validation error: {$e->getMessage()}\n";
}

try {
    $client->verifyOtp('', '123456'); // Empty request ID
} catch (ValidationException $e) {
    echo "Caught validation error: {$e->getMessage()}\n";
}

try {
    $client->verifyOtp('req_123', '12'); // Code too short
} catch (ValidationException $e) {
    echo "Caught validation error: {$e->getMessage()}\n";
}

echo "\n";

// Example 3: Comprehensive error handling
echo "3. Comprehensive Error Handling\n";
echo "-------------------------------\n";

function sendOtpWithErrorHandling(VerifyKit2FA $client, string $email): void
{
    try {
        $result = $client->sendOtp($email);
        echo "OTP sent successfully to: {$email}\n";
        echo "  Request ID: {$result->requestId}\n";

    } catch (ValidationException $e) {
        echo "Validation error: {$e->getMessage()}\n";

    } catch (AuthenticationException $e) {
        echo "Authentication error: {$e->getMessage()}\n";
        echo "  Please check your API key\n";

    } catch (ForbiddenException $e) {
        echo "Forbidden: {$e->getMessage()}\n";
        echo "  2FA requires a Growth, Pro, or Unlimited plan\n";

    } catch (RateLimitException $e) {
        echo "Rate limit exceeded: {$e->getMessage()}\n";
        if ($e->retryAfter) {
            echo "  Retry after: {$e->retryAfter} seconds\n";
        }

    } catch (NetworkException $e) {
        echo "Network error: {$e->getMessage()}\n";
        echo "  Check your internet connection\n";

    } catch (ServerException $e) {
        echo "Server error: {$e->getMessage()}\n";
        echo "  Status code: {$e->statusCode}\n";
        if ($e->requestId) {
            echo "  Request ID: {$e->requestId}\n";
        }

    } catch (VerifyKit2FAException $e) {
        echo "VerifyKit error: {$e->getMessage()}\n";
        echo "  Error code: {$e->errorCode}\n";
        if ($e->requestId) {
            echo "  Request ID: {$e->requestId}\n";
        }

    } catch (\Exception $e) {
        echo "Unknown error: {$e->getMessage()}\n";
        echo "  Type: " . get_class($e) . "\n";
    }
}

// Test with valid email
sendOtpWithErrorHandling($client, 'valid@example.com');
echo "\n";

// Test with invalid email
sendOtpWithErrorHandling($client, 'invalid-email');
echo "\n";

echo "=== Error Handling Complete ===\n";
