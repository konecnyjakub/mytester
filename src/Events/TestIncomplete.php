<?php
declare(strict_types=1);

namespace MyTester\Events;

use MyTester\Job;

/**
 * Triggers when execution of a test finished but it is marked as incomplete
 *
 * @author Jakub Konečný
 */
final readonly class TestIncomplete
{
    public function __construct(public Job $test)
    {
    }
}
