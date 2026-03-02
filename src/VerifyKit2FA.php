<?php

declare(strict_types=1);

namespace VerifyKit2FA;

use VerifyKit2FA\Dto\SendOtpResult;
use VerifyKit2FA\Dto\VerifyOtpResult;
use VerifyKit2FA\Exception\AuthenticationException;
use VerifyKit2FA\Exception\NetworkException;
use VerifyKit2FA\Exception\RateLimitException;
use VerifyKit2FA\Exception\ValidationException;
use VerifyKit2FA\Exception\VerifyKit2FAException;

/**
 * VerifyKit 2FA Client
 *
 * Send and verify OTP codes via email for two-factor authentication.
 * Requires a Growth, Pro, or Unlimited plan.
 *
 * @example
 * ```php
 * use VerifyKit2FA\VerifyKit2FA;
 *
 * $client = new VerifyKit2FA(apiKey: $_ENV['VERIFYKIT_API_KEY']);
 *
 * // Send an OTP code
 * $result = $client->sendOtp('user@example.com');
 * $requestId = $result->requestId;
 *
 * // Verify the code
 * $verification = $client->verifyOtp($requestId, '123456');
 * if ($verification->valid) {
 *     echo 'User verified!';
 * }
 * ```
 */
final class VerifyKit2FA
{
    private const VERSION = '1.0.0';
    private const DEFAULT_BASE_URL = 'https://api.verifykit.io';
    private const DEFAULT_TIMEOUT = 30;
    private const DEFAULT_MAX_RETRIES = 3;

    /**
     * @param string $apiKey Your VerifyKit API key (required)
     * @param string $baseUrl Base URL for the API
     * @param int $timeout Request timeout in seconds
     * @param int $maxRetries Maximum retry attempts
     * @param bool $debug Enable debug logging
     * @param array<string, string> $headers Custom headers
     */
    public function __construct(
        private readonly string $apiKey,
        private readonly string $baseUrl = self::DEFAULT_BASE_URL,
        private readonly int $timeout = self::DEFAULT_TIMEOUT,
        private readonly int $maxRetries = self::DEFAULT_MAX_RETRIES,
        private readonly bool $debug = false,
        private readonly array $headers = []
    ) {
        $this->validateConfig();
    }

    /**
     * Send a 2FA OTP verification code to an email address
     *
     * @param string $email The email address to send the code to
     * @param string|null $appName Your app name to display in the verification email (max 50 chars)
     * @param string $delivery Delivery mode: "email" (default) sends via VerifyKit, "api" returns the code in the response
     * @return SendOtpResult
     * @throws ValidationException If the email format is invalid
     * @throws AuthenticationException If the API key is invalid
     * @throws RateLimitException If rate limit is exceeded
     */
    public function sendOtp(string $email, ?string $appName = null, string $delivery = 'email'): SendOtpResult
    {
        if (empty($email)) {
            throw new ValidationException('Email is required', 'INVALID_EMAIL');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new ValidationException('Invalid email format', 'INVALID_EMAIL_FORMAT');
        }

        if (!in_array($delivery, ['email', 'api'], true)) {
            throw new ValidationException('Delivery must be "email" or "api"', 'INVALID_DELIVERY');
        }

        $body = ['email' => $email];
        if ($appName !== null && $appName !== '') {
            $body['app_name'] = $appName;
        }
        if ($delivery !== 'email') {
            $body['delivery'] = $delivery;
        }

        $response = $this->request('POST', '/v1/2fa/send', $body);

        return SendOtpResult::fromArray($response);
    }

    /**
     * Verify a 2FA OTP code
     *
     * @param string $requestId The request_id from sendOtp
     * @param string $code The 6-digit code entered by the user
     * @return VerifyOtpResult
     * @throws ValidationException If parameters are invalid
     * @throws AuthenticationException If the API key is invalid
     */
    public function verifyOtp(string $requestId, string $code): VerifyOtpResult
    {
        if (empty($requestId)) {
            throw new ValidationException('Request ID is required', 'INVALID_REQUEST_ID');
        }

        if (strlen($code) !== 6) {
            throw new ValidationException('Code must be exactly 6 characters', 'INVALID_CODE');
        }

        $response = $this->request('POST', '/v1/2fa/verify', [
            'request_id' => $requestId,
            'code' => $code,
        ]);

        return VerifyOtpResult::fromArray($response);
    }

    private function validateConfig(): void
    {
        if (empty($this->apiKey)) {
            throw new \VerifyKit2FA\Exception\VerifyKit2FAException('API key is required', 'INVALID_CONFIG');
        }

        if (!str_starts_with($this->apiKey, 'vk_live_') && !str_starts_with($this->apiKey, 'vk_test_')) {
            throw new \VerifyKit2FA\Exception\VerifyKit2FAException(
                'Invalid API key format. API key must start with vk_live_ or vk_test_',
                'INVALID_CONFIG'
            );
        }
    }

    /**
     * @param string $method HTTP method
     * @param string $path API path
     * @param array<string, mixed> $body Request body
     * @param int $attempt Current attempt number
     * @return array<string, mixed>
     * @throws VerifyKit2FAException
     */
    private function request(string $method, string $path, array $body, int $attempt = 0): array
    {
        $url = $this->baseUrl . $path;

        $this->log("Request {$method} {$path}", ['attempt' => $attempt + 1]);

        $headers = array_merge([
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->apiKey,
            'User-Agent' => 'verifykit-2fa-php-sdk/' . self::VERSION,
        ], $this->headers);

        $headerString = $this->buildHeaderString($headers);

        $options = [
            'http' => [
                'method' => $method,
                'header' => $headerString,
                'content' => json_encode($body),
                'timeout' => $this->timeout,
                'ignore_errors' => true,
            ],
        ];

        $context = stream_context_create($options);

        try {
            $response = @file_get_contents($url, false, $context);

            if ($response === false) {
                throw new NetworkException('Network request failed');
            }

            /** @var string[] $http_response_header */
            $httpResponseHeader = isset($http_response_header) ? $http_response_header : [];
            $statusCode = $this->getStatusCodeFromHeaders($httpResponseHeader);

            if ($statusCode >= 400) {
                return $this->handleErrorResponse($response, $statusCode, $attempt, $method, $path, $body);
            }

            $data = json_decode($response, true);

            if (!is_array($data)) {
                throw new NetworkException('Invalid JSON response');
            }

            return $data;
        } catch (NetworkException $e) {
            if ($attempt < $this->maxRetries) {
                $delay = (int) (1000 * (2 ** $attempt));
                $this->log("Error, retrying in {$delay}ms...", ['error' => $e->getMessage()]);
                usleep($delay * 1000);
                return $this->request($method, $path, $body, $attempt + 1);
            }

            throw $e;
        }
    }

    /**
     * @return array<string, mixed>
     * @throws VerifyKit2FAException
     */
    private function handleErrorResponse(
        string $response,
        int $statusCode,
        int $attempt,
        string $method,
        string $path,
        array $body
    ): array {
        $errorData = json_decode($response, true);

        if (!is_array($errorData)) {
            $errorData = [
                'error' => 'Unknown Error',
                'message' => 'An unknown error occurred',
            ];
        }

        // Rate limit - auto retry
        if ($statusCode === 429 && $attempt < $this->maxRetries) {
            $delay = (int) (1000 * (2 ** $attempt));
            $this->log("Rate limited, retrying in {$delay}ms...");
            usleep($delay * 1000);
            return $this->request($method, $path, $body, $attempt + 1);
        }

        // Server errors - auto retry
        if ($statusCode >= 500 && $attempt < $this->maxRetries) {
            $delay = (int) (1000 * (2 ** $attempt));
            $this->log("Server error, retrying in {$delay}ms...");
            usleep($delay * 1000);
            return $this->request($method, $path, $body, $attempt + 1);
        }

        throw VerifyKit2FAException::fromApiError($errorData, $statusCode);
    }

    /**
     * @param array<string, string> $headers
     */
    private function buildHeaderString(array $headers): string
    {
        $lines = [];
        foreach ($headers as $key => $value) {
            $lines[] = "{$key}: {$value}";
        }
        return implode("\r\n", $lines);
    }

    /**
     * @param string[] $headerLines
     */
    private function getStatusCodeFromHeaders(array $headerLines): int
    {
        if (empty($headerLines)) {
            return 500;
        }

        if (preg_match('/HTTP\/\d\.\d\s+(\d+)/', $headerLines[0], $matches)) {
            return (int) $matches[1];
        }

        return 500;
    }

    /**
     * @param array<string, mixed> $context
     */
    private function log(string $message, array $context = []): void
    {
        if (!$this->debug) {
            return;
        }

        $contextStr = empty($context) ? '' : ' ' . json_encode($context);
        error_log("[VerifyKit2FA] {$message}{$contextStr}");
    }
}
