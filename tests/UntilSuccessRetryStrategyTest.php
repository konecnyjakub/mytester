<?php
declare(strict_types=1);

namespace MyTester;

use MyTester\Attributes\Group;
use MyTester\Attributes\TestSuite;

/**
 * Test suite for class UntilSuccessRetryStrategy
 *
 * @author Jakub Konečný
 */
#[TestSuite("UntilSuccessRetryStrategy")]
#[Group("retryStrategies")]
final class UntilSuccessRetryStrategyTest extends TestCase
{
    public function testShouldRetry(): void
    {
        $this->assertFalse((new UntilSuccessRetryStrategy(0))->shouldRetry(1, JobResult::PASSED));
        $this->assertFalse((new UntilSuccessRetryStrategy(0))->shouldRetry(1, JobResult::WARNING));
        $this->assertFalse((new UntilSuccessRetryStrategy(0))->shouldRetry(1, JobResult::FAILED));
        $this->assertFalse((new UntilSuccessRetryStrategy(0))->shouldRetry(1, JobResult::SKIPPED));
        $this->assertFalse((new UntilSuccessRetryStrategy(2))->shouldRetry(1, JobResult::PASSED));
        $this->assertFalse((new UntilSuccessRetryStrategy(2))->shouldRetry(1, JobResult::WARNING));
        $this->assertTrue((new UntilSuccessRetryStrategy(2))->shouldRetry(1, JobResult::FAILED));
        $this->assertFalse((new UntilSuccessRetryStrategy(2))->shouldRetry(1, JobResult::SKIPPED));
        $this->assertFalse((new UntilSuccessRetryStrategy(2))->shouldRetry(2, JobResult::PASSED));
        $this->assertFalse((new UntilSuccessRetryStrategy(2))->shouldRetry(2, JobResult::WARNING));
        $this->assertFalse((new UntilSuccessRetryStrategy(2))->shouldRetry(2, JobResult::FAILED));
        $this->assertFalse((new UntilSuccessRetryStrategy(2))->shouldRetry(2, JobResult::SKIPPED));
    }
}
