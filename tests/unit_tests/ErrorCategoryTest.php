<?php

declare(strict_types=1);

namespace pvcTests\err\unit_tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\LogLevel;
use pvc\err\metadata\ErrorCategory;
use pvc\err\metadata\RetryPolicy;

#[CoversClass(ErrorCategory::class)]
class ErrorCategoryTest extends TestCase
{
    public static function categoryDataProvider(): array
    {
        return [
            [
                ErrorCategory::Authentication,
                401,
                LogLevel::WARNING,
                true,
                false,
                'authentication_error',
                RetryPolicy::None
            ],
            [
                ErrorCategory::Authorization,
                403,
                LogLevel::WARNING,
                true,
                false,
                'authorization_error',
                RetryPolicy::None
            ],
            [
                ErrorCategory::Conflict,
                409,
                LogLevel::WARNING,
                true,
                false,
                'conflict',
                RetryPolicy::None
            ],
            [
                ErrorCategory::DomainLogic,
                422,
                LogLevel::INFO,
                true,
                false,
                'domain_rule_violation',
                RetryPolicy::None
            ],
            [
                ErrorCategory::ExternalService,
                502,
                LogLevel::ERROR,
                false,
                true,
                'external_service_error',
                RetryPolicy::Backoff
            ],
            [
                ErrorCategory::NotFound,
                404,
                LogLevel::INFO,
                true,
                false,
                'not_found',
                RetryPolicy::None
            ],
            [
                ErrorCategory::RateLimit,
                429,
                LogLevel::WARNING,
                true,
                true,
                'rate_limit_exceeded',
                RetryPolicy::Backoff
            ],
            [
                ErrorCategory::System,
                500,
                LogLevel::ERROR,
                false,
                false,
                'system_error',
                RetryPolicy::None
            ],
            [
                ErrorCategory::Validation,
                422,
                LogLevel::INFO,
                true,
                false,
                'validation_error',
                RetryPolicy::None
            ],
        ];
    }

    #[DataProvider('categoryDataProvider')]
    public function testHttpStatusCode(
        ErrorCategory $category,
        int $expectedStatus,
        string $logLevel,
        bool $safe,
        bool $retryable,
        string $slug,
        RetryPolicy $retryPolicy
    ): void {
        $this->assertEquals($expectedStatus, $category->httpStatusCode());
    }

    #[DataProvider('categoryDataProvider')]
    public function testLogLevel(
        ErrorCategory $category,
        int $status,
        string $expectedLogLevel,
        bool $safe,
        bool $retryable,
        string $slug,
        RetryPolicy $retryPolicy
    ): void {
        $this->assertEquals($expectedLogLevel, $category->logLevel());
    }

    #[DataProvider('categoryDataProvider')]
    public function testIsClientError(
        ErrorCategory $category,
        int $status,
        string $logLevel,
        bool $safe,
        bool $retryable,
        string $slug,
        RetryPolicy $retryPolicy
    ): void {
        $this->assertEquals($status < 500, $category->isClientError());
    }

    #[DataProvider('categoryDataProvider')]
    public function testIsSafeToExposeMessage(
        ErrorCategory $category,
        int $status,
        string $logLevel,
        bool $expectedSafe,
        bool $retryable,
        string $slug,
        RetryPolicy $retryPolicy
    ): void {
        $this->assertEquals($expectedSafe, $category->isSafeToExposeMessage());
    }

    #[DataProvider('categoryDataProvider')]
    public function testIsRetryable(
        ErrorCategory $category,
        int $status,
        string $logLevel,
        bool $safe,
        bool $expectedRetryable,
        string $slug,
        RetryPolicy $retryPolicy
    ): void {
        $this->assertEquals($expectedRetryable, $category->isRetryable());
    }

    #[DataProvider('categoryDataProvider')]
    public function testSlug(
        ErrorCategory $category,
        int $status,
        string $logLevel,
        bool $safe,
        bool $retryable,
        string $expectedSlug,
        RetryPolicy $retryPolicy
    ): void {
        $this->assertEquals($expectedSlug, $category->slug());
    }

    #[DataProvider('categoryDataProvider')]
    public function testDefaultRetryPolicy(
        ErrorCategory $category,
        int $status,
        string $logLevel,
        bool $safe,
        bool $retryable,
        string $slug,
        RetryPolicy $expectedPolicy
    ): void {
        $this->assertEquals($expectedPolicy, $category->defaultRetryPolicy());
    }
}
