<?php
declare(strict_types=1);

namespace MyTester;

use MyTester\Attributes\Group;
use MyTester\Attributes\TestSuite;

/**
 * Test suite for class UntilFailureRetryStrategy
 *
 * @author Jakub Konečný
 */
#[TestSuite("UntilFailureRetryStrategy")]
#[Group("retryStrategies")]
final class UntilFailureRetryStrategyTest extends TestCase
{
    public function testShouldRetry(): void
    {
        $this->assertFalse((new UntilFailureRetryStrategy(0))->shouldRetry(1, JobResult::PASSED));
        $this->assertFalse((new UntilFailureRetryStrategy(0))->shouldRetry(1, JobResult::WARNING));
        $this->assertFalse((new UntilFailureRetryStrategy(0))->shouldRetry(1, JobResult::FAILED));
        $this->assertFalse((new UntilFailureRetryStrategy(0))->shouldRetry(1, JobResult::SKIPPED));
        $this->assertTrue((new UntilFailureRetryStrategy(2))->shouldRetry(1, JobResult::PASSED));
        $this->assertTrue((new UntilFailureRetryStrategy(2))->shouldRetry(1, JobResult::WARNING));
        $this->assertFalse((new UntilFailureRetryStrategy(2))->shouldRetry(1, JobResult::FAILED));
        $this->assertFalse((new UntilFailureRetryStrategy(2))->shouldRetry(1, JobResult::SKIPPED));
        $this->assertFalse((new UntilFailureRetryStrategy(2))->shouldRetry(2, JobResult::PASSED));
        $this->assertFalse((new UntilFailureRetryStrategy(2))->shouldRetry(2, JobResult::WARNING));
        $this->assertFalse((new UntilFailureRetryStrategy(2))->shouldRetry(2, JobResult::FAILED));
        $this->assertFalse((new UntilFailureRetryStrategy(2))->shouldRetry(2, JobResult::SKIPPED));
    }
}
