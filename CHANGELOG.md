# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-11-15

### Added
- Initial release of the VerifyKit 2FA PHP SDK
- Send OTP codes with `sendOtp()` method
- Verify OTP codes with `verifyOtp()` method
- Automatic retry logic with exponential backoff
- Rate limit handling with automatic retries
- Comprehensive exception classes for error handling:
  - `VerifyKit2FAException` - Base exception class
  - `ValidationException` - Validation errors
  - `AuthenticationException` - Authentication errors
  - `ForbiddenException` - Plan restriction errors
  - `RateLimitException` - Rate limit errors
  - `NotFoundException` - Not found errors
  - `ServerException` - Server errors
  - `NetworkException` - Network errors
  - `TimeoutException` - Timeout errors
  - `ConfigurationException` - Configuration errors
- Response DTOs with readonly properties:
  - `SendOtpResult` - OTP send result
  - `VerifyOtpResult` - OTP verification result
- Configuration options:
  - Custom base URL
  - Request timeout
  - Maximum retries
  - Debug logging
  - Custom headers
- Comprehensive test suite using Pest PHP
- Example files demonstrating common use cases
- Full documentation in README.md
- PHP 7.4+ support with PHP 8.0+ features
- PSR-4 autoloading
- Packagist/Composer support

### Features
- Send OTP codes via email or get them via API response
- Custom app name branding for verification emails
- SHA-256 hashed, single-use codes
- 10-minute auto-expiry, max 5 verification attempts
- Configurable timeout, retries, and headers

[1.0.0]: https://github.com/verifykit/verifykit/releases/tag/2fa-php-v1.0.0
