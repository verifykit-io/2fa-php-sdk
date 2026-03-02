<?php

declare(strict_types=1);

namespace VerifyKit2FA\Exception;

/**
 * Request timeout error
 */
class TimeoutException extends VerifyKit2FAException
{
    public ?int $timeout = null;

    public function __construct(
        string $message = 'Request timeout',
        ?int $timeout = null,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, 'TIMEOUT', null, $previous);
        $this->timeout = $timeout;
    }
}
