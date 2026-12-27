<?php
declare(strict_types=1);

namespace MyTester\ResultsFormatters;

use Konecnyjakub\EventDispatcher\DummyEventDispatcher;
use MyTester\Attributes\Group;
use MyTester\Attributes\TestSuite;
use MyTester\ConsoleColors;
use MyTester\Events\TestSuiteFinished;
use MyTester\Events\TestsFinished;
use MyTester\Events\TestsStarted;
use MyTester\TestCase;

/**
 * Test suite for class GitHubActions
 *
 * @author Jakub Konečný
 */
#[TestSuite("Results formatter GitHubActions")]
#[Group("resultsFormatters")]
final class GitHubActionsTest extends TestCase
{
    public function testRender(): void
    {
        $outputFormatter = new GitHubActions();
        $outputFormatter->reportTestsStarted(new TestsStarted([]));
        $testCase1 = new TestCaseOne();
        $testCase1->eventDispatcher = new DummyEventDispatcher();
        $testCase1->run();
        $outputFormatter->reportTestCaseFinished(new TestSuiteFinished($testCase1));
        $testCase2 = new TestCaseTwo();
        $testCase2->eventDispatcher = new DummyEventDispatcher();
        $testCase2->run();
        $outputFormatter->reportTestCaseFinished(new TestSuiteFinished($testCase2));
        $testCase3 = new TestCaseThree();
        $testCase3->eventDispatcher = new DummyEventDispatcher();
        $testCase3->run();
        $outputFormatter->reportTestCaseFinished(new TestSuiteFinished($testCase3));
        $outputFormatter->reportTestsFinished(new TestsFinished([]));
        $result = $outputFormatter->render();
        $result = str_replace(
            "D%3A\a\mytester\mytester\\tests\ResultsFormatters\\",
            "tests/ResultsFormatters/",
            $result
        ); // this is necessary on Windows
        $this->assertMatchesFile(__DIR__ . "/github_output.txt", $result);
    }

    public function testGetOutputFileName(): void
    {
        $outputFormatter = new GitHubActions();
        $this->assertSame("php://output", $outputFormatter->getOutputFileName("/var/project"));
        $this->assertSame("php://output", $outputFormatter->getOutputFileName("/var/project/sub1"));
    }
}
