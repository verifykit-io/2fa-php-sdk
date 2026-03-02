<?php

declare(strict_types=1);

namespace VerifyKit2FA\Dto;

/**
 * Result of sending an OTP verification code
 */
final readonly class SendOtpResult
{
    /**
     * @param string $requestId Unique request ID to use when verifying
     * @param int $expiresIn Seconds until the code expires
     * @param string $message Status message
     * @param string|null $code The OTP code (only present when delivery is "api")
     */
    public function __construct(
        public string $requestId,
        public int $expiresIn,
        public string $message,
        public ?string $code = null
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
            message: $data['message'] ?? '',
            code: $data['code'] ?? null
        );
    }
}
