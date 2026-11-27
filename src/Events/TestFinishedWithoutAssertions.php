<?php
declare(strict_types=1);

namespace MyTester\Events;

use MyTester\Job;

/**
 * Triggers when execution of a test finished but it did not execute any assertions
 *
 * @author Jakub Konečný
 */
final readonly class TestFinishedWithoutAssertions
{
    public function __construct(public Job $test)
    {
    }
}
