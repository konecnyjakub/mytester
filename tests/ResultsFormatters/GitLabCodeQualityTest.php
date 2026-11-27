<?php
declare(strict_types=1);

namespace MyTester\ResultsFormatters;

use Konecnyjakub\EventDispatcher\AutoListenerProvider;
use Konecnyjakub\EventDispatcher\EventDispatcher;
use MyTester\Attributes\Group;
use MyTester\Attributes\TestSuite;
use MyTester\JobEvents;
use MyTester\TestCase;

/**
 * Test suite for class GitLabCodeQuality
 *
 * @author Jakub Konečný
 */
#[TestSuite("Results formatter GitLabCodeQuality")]
#[Group("resultsFormatters")]
final class GitLabCodeQualityTest extends TestCase
{
    public function testRender(): void
    {
        $outputFormatter = new GitLabCodeQuality();
        $listener = new AutoListenerProvider();
        $listener->addSubscriber($outputFormatter);
        $listener->addSubscriber(new JobEvents());
        $eventDispatcher = new EventDispatcher($listener);
        $testCase1 = new TestCaseOne();
        $testCase1->eventDispatcher = $eventDispatcher;
        $testCase1->run();
        $testCase2 = new TestCaseTwo();
        $testCase2->eventDispatcher = $eventDispatcher;
        $testCase2->run();
        $testCase3 = new TestCaseThree();
        $testCase3->eventDispatcher = $eventDispatcher;
        $testCase3->run();
        $result = $outputFormatter->render();
        $result = (string) preg_replace('/"fingerprint":"[a-zA-Z0-9]+"/', '"fingerprint":"xyz"', $result);
        $result = str_replace(
            "tests//ResultsFormatters//",
            "tests/ResultsFormatters/",
            $result
        ); // this is necessary on Windows
        $this->assertMatchesFile(__DIR__ . "/codequality_output.json", $result);
    }

    public function testGetOutputFileName(): void
    {
        $outputFormatter = new GitLabCodeQuality();
        $this->assertSame("/var/project/gl-code-quality-mytester.json", $outputFormatter->getOutputFileName("/var/project"));
        $this->assertSame("/var/project/sub1/gl-code-quality-mytester.json", $outputFormatter->getOutputFileName("/var/project/sub1"));
        $outputFormatter->setOutputFileName("cq.json");
        $this->assertSame("/var/project/cq.json", $outputFormatter->getOutputFileName("/var/project"));
        $this->assertSame(
            "/var/project/sub1/cq.json",
            $outputFormatter->getOutputFileName("/var/project/sub1")
        );
    }
}
