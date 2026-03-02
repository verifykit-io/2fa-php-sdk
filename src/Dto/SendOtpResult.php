<?php

declare(strict_types=1);

namespace VerifyKit2FA\Dto;

/**
 * Result of sending an OTP verification code
 */
final readonly class SendOtpResult
{
    public function __construct(
        public string $requestId,
        public int $expiresIn,
        public string $message
    ) {
    }

    /**
     * Create from array response
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            requestId: $data['request_id'] ?? '',
            expiresIn: $data['expires_in'] ?? 600,
            message: $data['message'] ?? ''
        );
    }
}
