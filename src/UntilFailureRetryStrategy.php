<?php
declare(strict_types=1);

namespace MyTester;

final readonly class UntilFailureRetryStrategy implements RetryStrategy
{
    public function __construct(public int $maxRetries)
    {
    }

    public function shouldRetry(int $currentAttemptNumber, JobResult $currentAttemptResult): bool
    {
        if ($currentAttemptNumber >= $this->maxRetries) {
            return false;
        } elseif (in_array($currentAttemptResult, [JobResult::PASSED, JobResult::WARNING,], true)) {
            return true;
        }
        return false;
    }
}
