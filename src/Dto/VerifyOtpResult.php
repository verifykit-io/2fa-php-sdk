<?php

declare(strict_types=1);

namespace VerifyKit2FA\Dto;

/**
 * Result of verifying an OTP code
 */
final readonly class VerifyOtpResult
{
    public function __construct(
        public bool $valid,
        public string $requestId,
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
            valid: $data['valid'] ?? false,
            requestId: $data['request_id'] ?? '',
            message: $data['message'] ?? ''
        );
    }
}
