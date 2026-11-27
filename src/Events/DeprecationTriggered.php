<?php
declare(strict_types=1);

namespace MyTester\Events;

use MyTester\Job;

/**
 * Triggers when a deprecation is triggered in a test
 *
 * @author Jakub Konečný
 */
final readonly class DeprecationTriggered
{
    public function __construct(
        public string $message,
        public string $fileName,
        public int $fileLine,
        public ?Job $source = null
    ) {
    }
}
