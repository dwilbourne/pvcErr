<?php

declare(strict_types=1);

namespace pvcTests\err\unit_tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use pvc\err\metadata\RetryPolicy;

#[CoversClass(RetryPolicy::class)]
class RetryPolicyTest extends TestCase
{
    public static function shouldRetryDataProvider(): array
    {
        return [
            [RetryPolicy::None, false],
            [RetryPolicy::Immediate, true],
            [RetryPolicy::Backoff, true],
        ];
    }

    public static function delaySecondsDataProvider(): array
    {
        return [
            [RetryPolicy::None, 1, 0],
            [RetryPolicy::None, 5, 0],
            [RetryPolicy::Immediate, 1, 0],
            [RetryPolicy::Immediate, 10, 0],
            [RetryPolicy::Backoff, 1, 1], // 2^(1-1) = 1
            [RetryPolicy::Backoff, 2, 2], // 2^(2-1) = 2
            [RetryPolicy::Backoff, 3, 4], // 2^(3-1) = 4
            [RetryPolicy::Backoff, 4, 8], // 2^(4-1) = 8
            [RetryPolicy::Backoff, 9, 256], // 2^(9-1) = 256
            [RetryPolicy::Backoff, 10, 300], // 2^(10-1) = 512, capped at 300
        ];
    }

    #[DataProvider('shouldRetryDataProvider')]
    public function testShouldRetry(RetryPolicy $policy, bool $expected): void
    {
        $this->assertEquals($expected, $policy->shouldRetry());
    }

    #[DataProvider('delaySecondsDataProvider')]
    public function testDelaySeconds(
        RetryPolicy $policy,
        int $attempt,
        int $expectedDelay
    ): void {
        $this->assertEquals($expectedDelay, $policy->delaySeconds($attempt));
    }
}
