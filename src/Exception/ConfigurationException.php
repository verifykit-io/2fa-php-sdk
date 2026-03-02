<?php

declare(strict_types=1);

namespace VerifyKit2FA\Exception;

/**
 * Invalid configuration error
 */
class ConfigurationException extends VerifyKit2FAException
{
    public function __construct(
        string $message,
        ?string $code = 'INVALID_CONFIG',
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, null, $previous);
    }
}
