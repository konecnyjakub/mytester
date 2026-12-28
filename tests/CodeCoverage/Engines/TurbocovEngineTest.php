<?php
declare(strict_types=1);

namespace MyTester\CodeCoverage\Engines;

use MyTester\Attributes\Group;
use MyTester\Attributes\RequiresPhpExtension;
use MyTester\Attributes\TestSuite;
use MyTester\TestCase;

/**
 * Test suite for class TurbocovEngine
 *
 * @author Jakub Konečný
 */
#[TestSuite("turbocov engine")]
#[Group("codeCoverage")]
#[Group("codeCoverageEngines")]
final class TurbocovEngineTest extends TestCase
{
    public function testGetName(): void
    {
        $engine = new TurbocovEngine();
        $this->assertSame("turbocov", $engine->getName());
    }

    #[RequiresPhpExtension("turbocov")]
    public function testIsAvailable(): void
    {
        $engine = new TurbocovEngine();
        $this->assertTrue($engine->isAvailable());
    }
}
