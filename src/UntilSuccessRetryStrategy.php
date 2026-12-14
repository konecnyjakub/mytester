<?php
declare(strict_types=1);

namespace MyTester;

final readonly class UntilSuccessRetryStrategy implements RetryStrategy
{
    public function __construct(public int $maxRetries)
    {
    }

    public function shouldRetry(int $currentAttemptNumber, JobResult $currentAttemptResult): bool
    {
        if ($currentAttemptNumber >= $this->maxRetries) {
            return false;
        } elseif ($currentAttemptResult === JobResult::FAILED) {
            return true;
        }
        return false;
    }
}
