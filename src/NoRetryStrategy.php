<?php
declare(strict_types=1);

namespace MyTester;

final readonly class NoRetryStrategy implements RetryStrategy
{
    public function shouldRetry(int $currentAttemptNumber, JobResult $currentAttemptResult): bool
    {
        return false;
    }
}
