<?php

declare(strict_types=1);

namespace VerifyKit2FA\Exception;

class RateLimitException extends VerifyKit2FAException
{
    public ?int $retryAfter = null;

    public function __construct(
        string $message = 'Rate limit exceeded',
        ?string $code = null,
        ?int $statusCode = 429,
        ?int $retryAfter = null
    ) {
        parent::__construct($message, $code, $statusCode);
        $this->retryAfter = $retryAfter;
    }
}
